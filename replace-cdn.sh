#!/bin/bash

# Script para substituir CDN do Tailwind por arquivo local
echo "🔄 Substituindo CDN do Tailwind CSS por arquivo local..."

# Lista de arquivos PHP para atualizar
files=(
    "index.php"
    "book-details.php" 
    "login.php"
    "carrinho.php"
    "test_register.php"
    "debug_cart.php"
    "fix_tables.php"
    "test_connection.php"
    "create_missing_tables.php"
)

# Contador de substituições
count=0

# Função para substituir CDN
replace_cdn() {
    local file="$1"
    
    if [ -f "$file" ]; then
        # Verificar se o arquivo contém o CDN
        if grep -q "cdn.tailwindcss.com" "$file"; then
            echo "📝 Atualizando $file..."
            
            # Fazer backup
            cp "$file" "$file.backup"
            
            # Substituir CDN por arquivo local
            sed -i '' 's|<script src="https://cdn.tailwindcss.com"></script>|<link rel="stylesheet" href="assets/css/compiled.css">|g' "$file"
            
            # Verificar se a substituição foi bem-sucedida
            if grep -q "assets/css/compiled.css" "$file"; then
                echo "✅ $file atualizado com sucesso"
                ((count++))
            else
                echo "❌ Erro ao atualizar $file"
                # Restaurar backup se houver erro
                mv "$file.backup" "$file"
            fi
        else
            echo "ℹ️  $file não contém CDN do Tailwind"
        fi
    else
        echo "⚠️  Arquivo $file não encontrado"
    fi
}

# Processar cada arquivo
for file in "${files[@]}"; do
    replace_cdn "$file"
done

echo ""
echo "📊 Resumo:"
echo "✅ $count arquivos atualizados"
echo "📁 Backup dos arquivos originais criado (.backup)"

# Verificar se o arquivo CSS compilado existe
if [ -f "assets/css/compiled.css" ]; then
    echo "✅ Arquivo CSS compilado encontrado"
    echo "📏 Tamanho: $(du -h assets/css/compiled.css | cut -f1)"
else
    echo "❌ Arquivo CSS compilado não encontrado"
    echo "🔧 Execute: npm run build"
fi

echo ""
echo "🚀 Próximos passos:"
echo "1. Teste o site: http://localhost/versaoFinal/"
echo "2. Verifique se não há erros no console"
echo "3. Se tudo estiver funcionando, remova os backups: rm *.backup"
echo "4. Para desenvolvimento: npm run dev"
echo "5. Para produção: npm run build"

