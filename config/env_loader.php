<?php
/**
 * Carregador de Variáveis de Ambiente
 * Ghost Poet System
 */

class EnvLoader {
    private static $loaded = false;
    private static $env = [];
    
    public static function load($file = null) {
        if (self::$loaded) {
            return;
        }
        
        $envFile = $file ?: __DIR__ . '/.env';
        
        if (!file_exists($envFile)) {
            // Fallback para configurações padrão se .env não existir
            self::loadDefaults();
            return;
        }
        
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue; // Ignora comentários
            }
            
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove aspas se existirem
                if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                    (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                
                self::$env[$key] = $value;
                putenv("$key=$value");
            }
        }
        
        self::$loaded = true;
    }
    
    public static function get($key, $default = null) {
        self::load();
        
        $value = getenv($key);
        return $value !== false ? $value : $default;
    }
    
    public static function all() {
        self::load();
        return self::$env;
    }
    
    private static function loadDefaults() {
        // Configurações padrão para desenvolvimento
        $defaults = [
            'DB_HOST' => 'localhost',
            'DB_NAME' => 'FinalGhost',
            'DB_USER' => 'root',
            'DB_PASS' => '',
            'PAYMENT_DB_HOST' => 'localhost',
            'PAYMENT_DB_NAME' => 'u548182303_Ghostpayment',
            'PAYMENT_DB_USER' => 'u548182303_Ghostpayment',
            'PAYMENT_DB_PASS' => 'Ghostpayment2025.',
            'APP_ENV' => 'development',
            'DEBUG' => 'true'
        ];
        
        foreach ($defaults as $key => $value) {
            self::$env[$key] = $value;
            putenv("$key=$value");
        }
        
        self::$loaded = true;
    }
}

// Função helper
function env($key, $default = null) {
    return EnvLoader::get($key, $default);
}
?>
