# 🌟 Ghost Poet - Livraria Digital

Livraria digital moderna especializada em poesia e literatura do autor **Ghost Poet**.

## 📋 Características

- ✅ Design moderno e elegante com tema escuro
- ✅ Totalmente responsivo (mobile, tablet, desktop)
- ✅ Bilíngue: Português (PT) e Inglês (EN)
- ✅ Sistema de carrinho de compras
- ✅ Integração com PayPal (modo sandbox)
- ✅ Animções suaves e interativas
- ✅ Poemário com player de música
- ✅ Sistema de busca de livros

## 🚀 Tecnologias

- **Frontend**: HTML5, Tailwind CSS, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Base de Dados**: MySQL (PDO)
- **Autenticação**: PHP Sessions
- **Pagamentos**: PayPal (sandbox)
- **Ícones**: Font Awesome 6.0

## 📁 Estrutura de Pastas

```text
versaoFinal/
├── assets/              # Recursos estáticos
│   ├── css/            # Folhas de estilo
│   ├── images/         # Imagens
│   └── js/             # Scripts JavaScript
├── capas/              # Capas dos livros
├── config/             # Configurações
│   ├── database.php    # Configuração do banco de dados
│   └── env_loader.php  # Carregador de variáveis de ambiente
├── ficheiro/           # Ficheiros administrativos
├── icones/             # Ícones de pagamento
├── logotipo/           # Logotipo da marca
├── index.php           # Página principal
├── book-details.php    # Detalhes do livro
├── carrinho.php        # Carrinho de compras
├── login.php           # Login/Cadastro
├── perfil.php          # Perfil do usuário

└── README.md           # Este arquivo
```

## 🔧 Configuração

### 1. Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Apache/Nginx
- Node.js e npm (para compilar CSS)

### 2. Instalação

```bash
# Clonar repositório
git clone [url-do-repositorio]

# Instalar dependências
npm install

# Compilar CSS
npm run build-css

# Configurar banco de dados
# Criar arquivo config/.env com suas credenciais
```

### 3. Configuração do Banco de Dados

Crie o arquivo `config/.env`:

```env
DB_HOST=localhost
DB_NAME=FinalGhost
DB_USER=root
DB_PASS=

PAYPAL_CLIENT_ID=sua_client_id
PAYPAL_CLIENT_SECRET=sua_client_secret
```

### 4. Estrutura das Tabelas

O sistema requer as seguintes tabelas:

- `usuarios` - Usuários do sistema
- `livros` - Catálogo de livros
- `poemario` - Coleção de poemas
- `carrinho` - Itens do carrinho
- `pedidos` - Pedidos realizados
- `pedido_itens` - Itens dos pedidos

## 📱 Responsividade

O site é totalmente responsivo com as seguintes breakpoints:

- **Mobile**: < 640px
- **Tablet**: 640px - 1024px
- **Desktop**: > 1024px

### Melhorias Implementadas

- ✅ Menu hambúrguer para mobile
- ✅ Layout adaptativo para todas as seções
- ✅ Textos e imagens dimensionados dinamicamente
- ✅ Grid responsivo para livros e categorias
- ✅ Botões e formulários otimizados para touch

## 🎨 Características de Design

### Cores Principais

- **Fundo**: Preto (#000000)
- **Destaque**: Laranja (#fb923c)
- **Texto**: Branco/Cinza claro
- **Acentos**: Gradientes laranja

### Fontes

- **Títulos**: Playfair Display
- **Corpo**: Inter

### Animações

- Fade-in elements
- Float animations
- Hover effects
- Smooth transitions
- Intersection Observer

## 🔐 Segurança

- ✅ Senhas com hash (password_hash)
- ✅ Prepared statements (PDO)
- ✅ Escape de HTML
- ✅ Verificação de sessões
- ✅ Sanitização de inputs

## 🛠️ Arquivos Limpos

Foram removidos os seguintes arquivos desnecessários:

- Arquivos de backup (*.backup, *backup*.php)
- Arquivos de teste (*test*.php)
- HTMLs antigos
- Arquivos de debug
- Configurações obsoletas

## 📞 Suporte

Para questões ou suporte, contacte a equipa Ghost Poet.

## 📄 Licença

MIT License

---

Desenvolvido com amor para Ghost Poet
