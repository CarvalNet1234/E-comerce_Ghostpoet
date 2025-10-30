# Configuração do Tailwind CSS para Produção

## 🚨 Problema Atual
O projeto está usando o CDN do Tailwind CSS, que não é recomendado para produção:
```html
<script src="https://cdn.tailwindcss.com"></script>
```

## ✅ Solução Implementada

### 1. **Arquivos Criados**
- `tailwind.config.js` - Configuração do Tailwind
- `postcss.config.js` - Configuração do PostCSS
- `package.json` - Dependências do projeto
- `assets/css/main.css` - CSS principal com classes customizadas
- `setup-tailwind.sh` - Script de instalação

### 2. **Configuração Personalizada**
- ✅ Cores customizadas (bg-card, text-light, accent-orange, etc.)
- ✅ Fontes personalizadas (Playfair Display, Inter)
- ✅ Animações customizadas (float, ultraFloat, bookFloat, etc.)
- ✅ Classes utilitárias específicas do projeto

## 🚀 Como Implementar

### **Passo 1: Instalar Dependências**
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/versaoFinal
./setup-tailwind.sh
```

### **Passo 2: Substituir CDN nos Arquivos PHP**

#### **Em `index.php`:**
```html
<!-- REMOVER -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- ADICIONAR -->
<link rel="stylesheet" href="assets/css/compiled.css">
```

#### **Em `book-details.php`:**
```html
<!-- REMOVER -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- ADICIONAR -->
<link rel="stylesheet" href="assets/css/compiled.css">
```

#### **Em `login.php`:**
```html
<!-- REMOVER -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- ADICIONAR -->
<link rel="stylesheet" href="assets/css/compiled.css">
```

#### **Em `carrinho.php`:**
```html
<!-- REMOVER -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- ADICIONAR -->
<link rel="stylesheet" href="assets/css/compiled.css">
```

### **Passo 3: Verificar Funcionamento**
1. Acesse `http://localhost/versaoFinal/`
2. Verifique se o design está correto
3. Teste as animações
4. Verifique se não há erros no console

## 🔧 Comandos Disponíveis

### **Desenvolvimento (com watch):**
```bash
npm run dev
```

### **Produção (minificado):**
```bash
npm run build
```

### **Compilação Manual:**
```bash
npx tailwindcss -i ./assets/css/main.css -o ./assets/css/compiled.css --watch
```

## 📁 Estrutura de Arquivos

```
versaoFinal/
├── assets/
│   └── css/
│       ├── main.css          # CSS principal com @tailwind
│       └── compiled.css       # CSS compilado para produção
├── tailwind.config.js         # Configuração do Tailwind
├── postcss.config.js         # Configuração do PostCSS
├── package.json              # Dependências
└── setup-tailwind.sh        # Script de instalação
```

## 🎨 Classes Customizadas Disponíveis

### **Cores:**
- `bg-bg-card` - Fundo de cartões
- `text-text-light` - Texto claro
- `text-text-gray` - Texto cinza
- `accent-orange` - Laranja principal
- `bg-accent-orange` - Fundo laranja
- `light-orange` - Laranja claro

### **Animações:**
- `animate-float` - Animação flutuante
- `animate-orange-float` - Flutuação laranja
- `animate-ultra-float` - Flutuação ultra
- `animate-book-float` - Flutuação de livros
- `animate-number-pulse` - Pulsação de números

### **Componentes:**
- `.book-card` - Cartões de livros
- `.glass-effect` - Efeito de vidro
- `.floating-animation` - Animação flutuante
- `.form-field` - Campos de formulário

## ⚡ Vantagens da Configuração Local

### **Performance:**
- ✅ CSS minificado e otimizado
- ✅ Apenas classes utilizadas são incluídas
- ✅ Sem dependência de CDN externo
- ✅ Carregamento mais rápido

### **Customização:**
- ✅ Cores personalizadas do projeto
- ✅ Animações específicas
- ✅ Classes utilitárias customizadas
- ✅ Configuração flexível

### **Produção:**
- ✅ Sem avisos de CDN
- ✅ CSS otimizado para produção
- ✅ Controle total sobre o build
- ✅ Cache local eficiente

## 🔍 Verificação de Funcionamento

### **Antes (CDN):**
```html
<script src="https://cdn.tailwindcss.com"></script>
<!-- Aviso: cdn.tailwindcss.com should not be used in production -->
```

### **Depois (Local):**
```html
<link rel="stylesheet" href="assets/css/compiled.css">
<!-- ✅ Sem avisos, CSS otimizado -->
```

## 🚀 Próximos Passos

1. **Executar Setup**: `./setup-tailwind.sh`
2. **Substituir CDN**: Nos arquivos PHP
3. **Testar**: Verificar funcionamento
4. **Deploy**: CSS otimizado para produção

## 📞 Suporte

Se houver problemas:
1. Verificar se Node.js está instalado
2. Executar `npm install` manualmente
3. Verificar permissões do script
4. Consultar logs de erro
