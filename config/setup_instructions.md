# Configuração do Sistema Ghost Poet

## 📋 Instruções de Configuração

### 1. Criar arquivo .env
Crie um arquivo `.env` na pasta `config/` com o seguinte conteúdo:

```env
# Configurações do Banco de Dados Principal
DB_HOST=localhost
DB_NAME=FinalGhost
DB_USER=root
DB_PASS=

# Configurações do Banco de Pagamentos
PAYMENT_DB_HOST=localhost
PAYMENT_DB_NAME=u548182303_Ghostpayment
PAYMENT_DB_USER=u548182303_Ghostpayment
PAYMENT_DB_PASS=Ghostpayment2025.

# Configurações do PayPal
PAYPAL_CLIENT_ID=AQYLkZVNGcsHYXvud793sdt6MD18obdvjBIza6kGu7SQ3WMpqiJoILN38SSbiBgPN1JNmu3_Ubuu-UAu
PAYPAL_CLIENT_SECRET=EIu8_90cMvhdk5lmLzB5vV_CLnmNVMiyLxrSuRJ94jqvLIOWFU4IBLPgKMHeaFT_Md_WnQAhcJeFP0NH

# Configurações de Segurança
APP_ENV=production
DEBUG=false
SECRET_KEY=sua_chave_secreta_super_segura_aqui

# Configurações de Email
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=ghostpoet@ghostpoet.pt
MAIL_PASSWORD=sua_senha_app
MAIL_ENCRYPTION=tls
```

### 2. Proteger arquivo .env
Adicione o arquivo `.env` ao `.gitignore` para não versionar credenciais:

```gitignore
# Arquivos de configuração sensíveis
config/.env
*.env
```

### 3. Configuração do Banco de Dados
Certifique-se de que os bancos de dados existem:
- `FinalGhost` (banco principal)
- `u548182303_Ghostpayment` (banco de pagamentos)

### 4. Permissões de Arquivo
```bash
chmod 600 config/.env
chmod 755 config/
```

## 🔧 Como Usar a Nova Configuração

### Conexão Simples
```php
require_once 'config/database.php';
$pdo = getDB(); // Conexão principal
```

### Conexão com Pagamentos
```php
require_once 'config/database.php';
$pdo = getDB('payment'); // Conexão de pagamentos
```

### Usando a Classe Database
```php
require_once 'config/database.php';
$db = getDatabase('main');

// Executar query
$users = $db->fetchAll("SELECT * FROM usuarios WHERE ativo = 1");

// Insert
$id = $db->insert('usuarios', [
    'nome' => 'João',
    'email' => 'joao@email.com'
]);

// Update
$db->update('usuarios', ['nome' => 'João Silva'], 'id = :id', ['id' => $id]);
```

### Acessando Variáveis de Ambiente
```php
require_once 'config/env_loader.php';

$dbHost = env('DB_HOST', 'localhost');
$paypalClientId = env('PAYPAL_CLIENT_ID');
$debug = env('DEBUG', 'false') === 'true';
```

## ⚠️ Segurança

1. **NUNCA** commite o arquivo `.env` no Git
2. Use senhas fortes para produção
3. Altere a `SECRET_KEY` para algo único
4. Configure HTTPS em produção
5. Monitore logs de erro

## 🚀 Benefícios da Nova Configuração

- ✅ Credenciais centralizadas e seguras
- ✅ Fácil mudança entre ambientes (dev/prod)
- ✅ Conexões otimizadas com PDO
- ✅ Tratamento de erros melhorado
- ✅ Suporte a transações
- ✅ Padrão Singleton para conexões
- ✅ Logs de erro automáticos
