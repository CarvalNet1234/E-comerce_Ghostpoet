<?php
session_start();
require_once 'config/database.php';
require_once 'user_functions.php';
require_once 'paypal_config.php';

// Simular usuário logado
$_SESSION['usuario_id'] = 1;
$_SESSION['usuario_nome'] = 'João Silva';

echo "<h1>🛒 Simulação: Clique em Finalizar Compra</h1>";

try {
    // 1. Verificar carrinho
    echo "<h2>1. Verificação do Carrinho</h2>";
    $carrinho = obterCarrinho($_SESSION['usuario_id']);
    $total = calcularTotalCarrinho($_SESSION['usuario_id']);
    
    echo "📦 Itens no carrinho: " . count($carrinho) . "<br>";
    echo "💰 Total: €" . number_format($total, 2) . "<br>";
    
    if (count($carrinho) === 0) {
        echo "📦 Carrinho vazio - adicionando item de teste...<br>";
        adicionarAoCarrinho($_SESSION['usuario_id'], 1, 1, 10.00);
        $carrinho = obterCarrinho($_SESSION['usuario_id']);
        $total = calcularTotalCarrinho($_SESSION['usuario_id']);
        echo "📦 Itens após adição: " . count($carrinho) . "<br>";
        echo "💰 Total após adição: €" . number_format($total, 2) . "<br>";
    }
    
    // 2. Simular dados do JavaScript
    echo "<h2>2. Dados do JavaScript</h2>";
    $js_total = $total;
    $js_currency = 'EUR';
    $js_description = 'Compra de Livros - Ghost Poet';
    
    echo "📊 Total JavaScript: €" . number_format($js_total, 2) . "<br>";
    echo "💱 Moeda: " . $js_currency . "<br>";
    echo "📝 Descrição: " . $js_description . "<br>";
    
    // 3. Simular chamada AJAX
    echo "<h2>3. Simulação da Chamada AJAX</h2>";
    echo "🔄 Enviando POST para create_order.php...<br>";
    
    // Simular dados JSON
    $json_data = [
        'total' => $js_total,
        'description' => $js_description
    ];
    
    echo "📤 JSON enviado: " . json_encode($json_data) . "<br>";
    
    // 4. Testar função saveOrder diretamente
    echo "<h2>4. Teste Direto da Função saveOrder</h2>";
    $pedido_id = saveOrder($_SESSION['usuario_id'], $js_total, 'pendente');
    
    if ($pedido_id) {
        echo "✅ Pedido criado com ID: " . $pedido_id . "<br>";
        
        // Verificar pedido no banco
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
        $stmt->execute([$pedido_id]);
        $pedido = $stmt->fetch();
        
        if ($pedido) {
            echo "✅ Pedido encontrado no banco:<br>";
            echo "• ID: " . $pedido['id'] . "<br>";
            echo "• Usuário: " . $pedido['usuario_id'] . "<br>";
            echo "• Total: €" . $pedido['total'] . "<br>";
            echo "• Status: " . $pedido['status'] . "<br>";
            echo "• Data: " . $pedido['data_pedido'] . "<br>";
        }
    } else {
        echo "❌ Erro ao criar pedido<br>";
    }
    
    // 5. Gerar URL do PayPal
    echo "<h2>5. Geração da URL do PayPal</h2>";
    $paypal_url = createPayPalPayment($js_total, $js_currency, $js_description);
    
    echo "🔗 URL do PayPal gerada:<br>";
    echo "<a href='" . $paypal_url . "' target='_blank' style='color: #0070ba; text-decoration: underline;'>" . $paypal_url . "</a><br>";
    
    // 6. Simular redirecionamento
    echo "<h2>6. Simulação do Redirecionamento</h2>";
    echo "🔄 JavaScript redirecionaria para:<br>";
    echo "<code>window.location.href = '" . $paypal_url . "'</code><br>";
    
    // 7. Teste do botão real
    echo "<h2>7. Teste do Botão Real</h2>";
    echo "<button onclick='testRealButton()' style='background: #f97316; color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;'>🛒 Finalizar Compra</button><br><br>";
    
    echo "<div id='result' style='background: #f3f4f6; padding: 15px; border-radius: 8px; margin-top: 10px;'></div>";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "<br>";
}
?>

<script>
function testRealButton() {
    const total = <?php echo $js_total; ?>;
    const currency = '<?php echo $js_currency; ?>';
    const description = '<?php echo $js_description; ?>';
    
    document.getElementById('result').innerHTML = '🔄 Processando...';
    
    // Simular exatamente o que acontece no carrinho.php
    fetch('create_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            total: total,
            description: description
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('result').innerHTML = 
                '✅ Sucesso!<br>' +
                '🔗 Redirecionando para PayPal...<br>' +
                '<a href="' + data.paypal_url + '" target="_blank" style="color: #0070ba;">Clique aqui para ir ao PayPal</a><br><br>' +
                '📦 Pedido ID: ' + data.pedido_id;
            
            // Simular redirecionamento automático
            setTimeout(() => {
                document.getElementById('result').innerHTML += '<br><br>🔄 Redirecionando automaticamente em 3 segundos...';
                setTimeout(() => {
                    window.open(data.paypal_url, '_blank');
                }, 3000);
            }, 1000);
        } else {
            document.getElementById('result').innerHTML = 
                '❌ Erro: ' + data.message + 
                (data.debug ? '<br>Debug: ' + data.debug : '');
        }
    })
    .catch(error => {
        document.getElementById('result').innerHTML = '❌ Erro de conexão: ' + error.message;
    });
}
</script>

