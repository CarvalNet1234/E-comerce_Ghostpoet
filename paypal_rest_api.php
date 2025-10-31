<?php
/**
 * PayPal REST API Integration
 * Sistema completo de integração com PayPal usando REST API
 */

require_once 'config/database.php';
require_once 'paypal_config.php';
require_once 'user_functions.php';

class PayPalREST {
    private $client_id;
    private $client_secret;
    private $mode;
    private $access_token = null;
    
    public function __construct() {
        $this->client_id = PAYPAL_CLIENT_ID;
        $this->client_secret = PAYPAL_CLIENT_SECRET;
        $this->mode = PAYPAL_MODE;
    }
    
    /**
     * Obter Access Token do PayPal
     */
    private function getAccessToken() {
        if ($this->access_token !== null) {
            return $this->access_token;
        }
        
        $base_url = ($this->mode === 'sandbox') 
            ? 'https://api.sandbox.paypal.com' 
            : 'https://api.paypal.com';
        
        $url = $base_url . '/v1/oauth2/token';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_USERPWD, $this->client_id . ':' . $this->client_secret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Accept-Language: en_US'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            $data = json_decode($response, true);
            if (isset($data['access_token'])) {
                $this->access_token = $data['access_token'];
                error_log("PayPal Access Token obtained successfully");
                return $this->access_token;
            }
        }
        
        error_log("Error obtaining PayPal access token: HTTP $http_code - $response");
        throw new Exception('Erro ao obter access token do PayPal');
    }
    
    /**
     * Criar ordem de pagamento
     */
    public function createOrder($amount, $currency, $description, $return_url, $cancel_url, $custom_data = null) {
        $access_token = $this->getAccessToken();
        
        $base_url = ($this->mode === 'sandbox') 
            ? 'https://api.sandbox.paypal.com' 
            : 'https://api.paypal.com';
        
        $url = $base_url . '/v2/checkout/orders';
        
        $order_data = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' => $custom_data ?? uniqid('ORDER_', true),
                    'description' => $description,
                    'amount' => [
                        'currency_code' => $currency,
                        'value' => number_format($amount, 2, '.', '')
                    ]
                ]
            ],
            'application_context' => [
                'brand_name' => 'Ghost Poet',
                'locale' => 'pt-PT',
                'landing_page' => 'BILLING',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'PAY_NOW',
                'return_url' => $return_url,
                'cancel_url' => $cancel_url
            ]
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($order_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $access_token,
            'Prefer: return=representation'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        error_log("PayPal Create Order - HTTP $http_code: $response");
        
        if ($http_code === 201) {
            $data = json_decode($response, true);
            
            // Buscar URL de aprovação
            $approve_url = null;
            if (isset($data['links'])) {
                foreach ($data['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        $approve_url = $link['href'];
                        break;
                    }
                }
            }
            
            return [
                'success' => true,
                'order_id' => $data['id'],
                'approve_url' => $approve_url
            ];
        }
        
        throw new Exception('Erro ao criar ordem no PayPal: ' . $response);
    }
    
    /**
     * Capturar pagamento
     */
    public function captureOrder($order_id) {
        $access_token = $this->getAccessToken();
        
        $base_url = ($this->mode === 'sandbox') 
            ? 'https://api.sandbox.paypal.com' 
            : 'https://api.paypal.com';
        
        $url = $base_url . '/v2/checkout/orders/' . $order_id . '/capture';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $access_token,
            'Prefer: return=representation'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        error_log("PayPal Capture Order - HTTP $http_code: $response");
        
        if ($http_code === 201) {
            $data = json_decode($response, true);
            
            // Extrair informações importantes
            $capture = $data['purchase_units'][0]['payments']['captures'][0];
            
            return [
                'success' => true,
                'transaction_id' => $capture['id'],
                'payer_id' => $data['payer']['payer_id'],
                'status' => $capture['status'],
                'amount' => $capture['amount']['value'],
                'currency' => $capture['amount']['currency_code']
            ];
        }
        
        throw new Exception('Erro ao capturar pagamento: ' . $response);
    }
    
    /**
     * Obter detalhes da ordem
     */
    public function getOrderDetails($order_id) {
        $access_token = $this->getAccessToken();
        
        $base_url = ($this->mode === 'sandbox') 
            ? 'https://api.sandbox.paypal.com' 
            : 'https://api.paypal.com';
        
        $url = $base_url . '/v2/checkout/orders/' . $order_id;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $access_token
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return json_decode($response, true);
        }
        
        throw new Exception('Erro ao obter detalhes da ordem: ' . $response);
    }
}

?>

