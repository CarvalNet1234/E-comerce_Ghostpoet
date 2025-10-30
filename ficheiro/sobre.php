<?php
$lang = isset($_GET['lang']) && $_GET['lang'] == 'pt' ? 'pt' : 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'en' ? 'About GhostPoet' : 'Sobre GhostPoet'; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos mais suaves */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #2c2c2c; /* Fundo suavizado */
            color: #f5f5f5; /* Texto claro */
        }
        header {
            background-color: #3a3a3a; /* Fundo do cabeçalho mais claro */
            color: #f5f5f5; /* Texto claro no cabeçalho */
            padding: 20px 0;
            position: relative;
        }
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        header h1 {
            margin: 0;
        }
        header nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        header nav ul li {
            margin-left: 20px;
        }
        header nav ul li a {
            color: #a0d8db; /* Links com tom mais suave */
            text-decoration: none;
        }
        header nav ul li a:hover {
            text-decoration: underline;
        }
        .back-button {
            position: absolute;
            left: 20px;
            top: 20px;
            background-color: #5a6a72; /* Botão menos escuro */
            color: #f5f5f5;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
        }
        section {
            padding: 40px 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30%;
        }
        .bio-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .author-img {
            border-radius: 50%;
            width: 200px;
            height: 200px;
            margin-bottom: 20px;
            object-fit: cover;
            border: 4px solid #a0d8db; /* Bordas suavizadas */
        }
        h2 {
            color: #a0d8db; /* Títulos suavizados */
            margin-top: 0;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            margin-bottom: 10px;
        }
        a {
            color: #a0d8db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .social-icons a {
            font-size: 24px;
            color: #a0d8db; /* Ícones suavizados */
        }
        .social-icons a:hover {
            color: #72c1b8; /* Cor mais clara ao passar o mouse */
        }
        footer {
            background-color: #3a3a3a;
            color: #f5f5f5;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="back-button"><?php echo $lang == 'en' ? 'Back to Home' : 'Voltar ao Início'; ?></a>
        <div class="container">
            <h1></h1>
            <nav>
                <ul>
                    <li><a href="?lang=<?php echo $lang == 'en' ? 'pt' : 'en'; ?>"><?php echo $lang == 'en' ? 'Português' : 'English'; ?></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="bio">
        <div class="container">
            <div class="bio-content">
                <img src="Senhor Paulooo.jpg" alt="GhostPoet" class="author-img">
                <p><?php echo $lang == 'en' ? 'GhostPoet is a master of crafting words that illuminate the shadows of the soul. His verses delve deep into the human condition, blending mystery and emotion into every line.' : 'GhostPoet é um mestre em criar palavras que iluminam as sombras da alma. Seus versos mergulham profundamente na condição humana, misturando mistério e emoção em cada linha.'; ?></p>
            </div>
        </div>
    </section>

    <section id="works">
        <div class="container">
            <h2><?php echo $lang == 'en' ? 'Works' : 'Trabalhos'; ?></h2>
            <ul>
                <li><strong>Prisioneiro do Tempo - 2007</strong></li>
                <li><strong>Prisioneiro do Tempo - 2008</strong></li>
                <li><strong>Alma Grande no Meu País - 2007</strong></li>
                <li><strong>Alma Grande no Meu País - 2008</strong></li>
                <li><strong>Último Ciclo - 2008</strong></li>
                <li><strong>Salmos - 2008</strong></li>
                <li><strong>Um Grito Em Liberdade - 2008</strong></li>
                <li><strong>Aliança - 2010</strong></li>
                <li><strong>Reflexões - 2011</strong></li>
                <li><strong>Cartas ao Destino - 2012</strong></li>
                <li><strong>Linhas de Pensamento - 2013</strong></li>
                <li><strong>Linhas de Pensamento - 2014</strong></li>
                <li><strong>Linhas de Pensamento - 2015</strong></li>
                <li><strong>Linhas de Pensamento</strong></li>
            </ul>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <h2><?php echo $lang == 'en' ? 'Contact' : 'Contactos'; ?></h2>
            <p><?php echo $lang == 'en' ? 'For more information, collaborations, or events, please contact through the following channels:' : 'Para mais informações, colaborações ou eventos, entre em contacto através dos seguintes canais:'; ?></p>
            <ul class="social-icons">
                <li><a href="mailto:suporte@ghostpoet.in" title="Email"><i class="fa-solid fa-envelope"></i></a></li>
                <li><a href="https://youtu.be/TtCq2O3Tthc?si=07nsFIJap0h8z65x" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a></li>
                <li><a href="https://instagram.com/ghostpoet" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="https://www.facebook.com/ghostpoet" target="_blank" title="Facebook"><i class="fa-brands fa-facebook"></i></a></li>
            </ul>
        </div>
    </section>

    <footer>
        <p><?php echo $lang == 'en' ? '© 2024 GhostPoet. All rights reserved.' : '© 2024 GhostPoet. Todos os direitos reservados.'; ?></p>
    </footer>
</body>
</html>
