#!/bin/bash

# Script para configurar Tailwind CSS para produção
echo "🚀 Configurando Tailwind CSS para produção..."

# Verificar se Node.js está instalado
if ! command -v node &> /dev/null; then
    echo "❌ Node.js não está instalado. Por favor, instale Node.js primeiro."
    echo "📥 Download: https://nodejs.org/"
    exit 1
fi

# Verificar se npm está disponível
if ! command -v npm &> /dev/null; then
    echo "❌ npm não está disponível. Por favor, instale npm."
    exit 1
fi

echo "✅ Node.js e npm encontrados"

# Instalar dependências
echo "📦 Instalando dependências..."
npm install

# Criar diretório de assets se não existir
mkdir -p assets/css

# Compilar CSS para produção
echo "🎨 Compilando CSS para produção..."
npm run build

echo "✅ Tailwind CSS configurado com sucesso!"
echo ""
echo "📋 Próximos passos:"
echo "1. Substitua o CDN do Tailwind nos arquivos PHP"
echo "2. Use o arquivo assets/css/compiled.css em vez do CDN"
echo "3. Para desenvolvimento: npm run dev"
echo "4. Para produção: npm run build"
echo ""
echo "🔗 Arquivos criados:"
echo "- tailwind.config.js"
echo "- postcss.config.js"
echo "- package.json"
echo "- assets/css/main.css"
echo "- assets/css/compiled.css"

