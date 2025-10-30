<?php

// URL da página de login
$loginUrl = 'https://www.premierbet.co.ao/login';

// URL da ação no jogo (exemplo fictício)
$gameActionUrl = 'https://www.premierbet.co.ao/casino/game/aviator-12424';

// Dados do login (ajuste os campos conforme necessário)
$loginData = [
    'username' => 'seu_usuario',
    'password' => 'sua_senha'
];

// Função para fazer a requisição cURL
function sendCurlRequest($url, $postFields = [], $cookies = '', $isPost = true) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    if ($isPost) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
    }

    if (!empty($cookies)) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookies);
    }

    // Para lidar com cookies
    curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');
    curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }

    curl_close($ch);
    return $response;
}

// Fazer login no site
$response = sendCurlRequest($loginUrl, $loginData);

echo "Resposta de Login: " . $response . "\n";

// Dados da ação no jogo (você precisará ajustar conforme necessário)
$gameActionData = [
    // Dados específicos da ação no jogo
];

// Interagir com o jogo
$response = sendCurlRequest($gameActionUrl, $gameActionData, '', true);

echo "Resposta do Jogo: " . $response . "\n";

?>
