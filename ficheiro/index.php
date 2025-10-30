<?php
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost_pt', 'u548182303_Ghost', 'Ghost2002.');
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erro ao acessar o banco de dados: " . $e->getMessage());
}

// Obter todos os livros com ISBN
$livros_stmt = $pdo->query("SELECT id, isbn, capa FROM livros");
$livros = $livros_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obter todos os poemas
$poemas_stmt = $pdo->query("SELECT id, titulo, texto FROM poemario");
$poemas = $poemas_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<head>
    <!-- Outros links e estilos -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Adiciona o jQuery antes do Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <link href="style.css" rel="stylesheet">
    <link href="aqui/estiloPoemas.css" rel="stylesheet">
    <link href="css/estilo_livros.css" rel="stylesheet">
</head>


    <!-- Bootstrap CSS -->





    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,400i,600,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet">

    <style>
        /* Estilos gerais */
        .mu-book-overview-content-2 {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        header#mu-header {
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            background: #333;
            color: #fff;
        }

        .mu-book-overview-single-2 {
            flex: 1 1 calc(25% - 20px);
            max-width: 220px;
            text-align: center;
            border-radius: 10px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            padding: 15px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .mu-book-overview-single-2 img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 3px;
            margin-bottom: 10px;
        }

        .mu-book-overview-single-2 small {
            display: block;
            margin-top: 5px;
            color: #666;
        }

        .mu-book-overview-single-2 h4 {
            font-size: 16px;
            margin: 0;
            color: #333;
            font-weight: 600;
        }

        .mu-book-overview-single-2:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
/* Adicionando o efeito de piscar */
@keyframes piscar {
    0% { opacity: 1; }
    50% { opacity: 0; }
    100% { opacity: 1; }
}

.piscando {
    animation: piscar 15s infinite;
}

        /* Responsividade */
        @media (max-width: 1024px) {
            .mu-book-overview-single-2 {
                flex: 1 1 calc(33.33% - 20px);
            }
        }

        @media (max-width: 768px) {
            .mu-book-overview-single-2 {
                flex: 1 1 calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .mu-book-overview-single-2 {
                flex: 1 1 calc(100% - 20px);
            }
        }

        .testimonial-sliderr {
            position: relative;
            overflow: hidden;
        }

        .testimonial {
            display: none;
        }

        .testimonial.active {
            display: block;
        }

        .controls {
            text-align: center;
            margin-top: 20px;
        }

        .controls button {
            background: #006691;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
        }
        

        footer#mu-footer {
            background: rgb(0, 0, 0);
            color: white;
        }
    </style>
</head>

<body>
    <!-- Start Header -->
    <header id="mu-header" role="banner" style="background: rgb(6, 6, 9);">
        <div class="container">
            <nav class="navbar navbar-default mu-navbar">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <span class="sr-only">Navegador MOBILE</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="index.php">
                            <img src="png/Logoo.png" height="50px" width="auto" alt="Logo">
                        </a>
                    </div>

                    <?php
                    $language = 'en';
                    if (isset($_GET['pt'])) {
                        $language = 'pt';
                    }
                    ?>

                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav mu-menu navbar-right">
                            <li><a href="#">HOME</a></li>
                            <?php if ($language == 'en'): ?>
                                <li><a href="#mu-poetas">POEMARY</a></li>
                                <li><a href="https://youtu.be/TtCq2O3Tthc?si=07nsFIJap0h8z65x">CHANEL</a></li>
                                <li><a href="sobre.php">ABOUT</a></li>
                                <li><a href="login.php">LOGIN</a></li>
                                <li style="background-color: rgb(234, 138, 28); list-style: none;">
                                    <a href='index.php?pt' style="display: block; color: white; text-decoration: none;">PT</a>
                                </li>
                                <li style="background-color: rgb(234, 138, 28); list-style: none;">
                                    <a href='index.php?en' style="display: block; color: white; text-decoration: none;">EN</a>
                                </li>
                            <?php else: ?>
                                <li><a href="#mu-poetas">POEMÁRIO</a></li>
                                <li><a href="https://youtu.be/TtCq2O3Tthc?si=07nsFIJap0h8z65x">CANAL</a></li>
                                <li><a href="sobre.php">SOBRE</a></li>
                                <li><a href="login.php">LOGIN</a></li>
                                <li style="background-color: rgb(234, 138, 28);">
                                    <a href='index.php?pt'> PT</a>
                                </li>
                                <li style="background-color: rgb(234, 138, 28);">
                                    <a href='index.php?en'>EN</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- End Header -->

    <section id="mu-hero" style="background-image: url('./assets/images/ss.png');">
    <div class="container">
        <div class="row">
           

            <div class="col-lg-8">
                <div class="mu-hero-left">
                    <?php if (isset($_GET['pt'])): ?>
                        <h1>Bem-vindo ao <a style="text-decoration: none; color: rgb(234, 138, 28);" href="index.php" class="piscando">Ghost Poet</a></h1>
                        <p>Descubra um mundo de emoções e inspirações através da nossa colecção de poemas.<br>
                             Navegue e explore as obras que dão voz aos sentimentos mais profundos. <br>
                            A sua experiência poética começa aqui!</p>
                    <?php else: ?>
                        <h1>Welcome to <a style="text-decoration: none; color: rgb(234, 138, 28);" href="index.php" class="piscando">Ghost Poet</a></h1>
                        <p>Explore a world of emotions and inspirations through our collection of poems.<br>
                             Browse and immerse yourself in works that give voice to the deepest feelings.<br>
                             Your poetic journey starts here!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Start Book Overview -->
          <!--livros -->
    <section id="mu-book-overview">
        <div class="container">
            <div class="row">
                <div class="mu-book-overview-content-2">
                    <?php foreach ($livros as $livro): ?>
                        <div class="mu-book-overview-single-2">
                            <a href="livros.php?id=<?php echo htmlspecialchars($livro['id']); ?>">
                                <img src="<?php echo htmlspecialchars($livro['capa']); ?>" alt="Capa do Livro">
                                <small>ISBN: <?php echo htmlspecialchars($livro['isbn']); ?></small>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End Book Overview -->



    <!-- Start Poemário -->
    <section id="mu-poetas">
        <div class="container">
            <div class="row" id="potas-nome">
                <div class="col-md-12">
                    <div class="mu-testimonials-area">
                        <div class="mu-heading-area">
                            <div class="testimonial-sliderr">
                                <h3 class="mu-heading-title" style="text-align:center; padding:10px; color: orange; font-weight: 600;  margin-bottom: 124px;">
                                    <?php echo $language == 'en' ? 'POEMARY' : 'POEMÁRIO'; ?>
                                </h3>

                                <?php foreach ($poemas as $index => $poema): ?>
                                    <div class="testimonial <?php echo $index === 0 ? 'active' : ''; ?>" id="controlo_Poemas">
                                        <p id="texto" style="font-weight:bold;"><?php echo htmlspecialchars($poema['titulo']); ?></p>
                                        <cite id="texto"><?php echo nl2br(htmlspecialchars_decode($poema['texto'])); ?></cite>
                                        

                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <div class="controls">
                                <button class="prev" onclick="prevTestimonial()">&#10094; Back</button>
                              <button class="next" onclick="nextTestimonial()">Next &#10095;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Poemário -->

    <!-- Start Footer -->
    <footer id="mu-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p style="margin-bottom: 16px;">&copy; 2024 Ghost Poet. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->
 
   

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentIndex = 0;

        function showPoema(index) {
            const testimonials = document.querySelectorAll('.testimonial');
            testimonials.forEach((testimonial, i) => {
                if (i === index) {
                    testimonial.classList.add('active');
                } else {
                    testimonial.classList.remove('active');
                }
            });
        }

        function prevTestimonial() {
            const testimonials = document.querySelectorAll('.testimonial');
            currentIndex = (currentIndex > 0) ? currentIndex - 1 : testimonials.length - 1;
            showPoema(currentIndex);
        }

        function nextTestimonial() {
            const testimonials = document.querySelectorAll('.testimonial');
            currentIndex = (currentIndex < testimonials.length - 1) ? currentIndex + 1 : 0;
            showPoema(currentIndex);
        }

        // Adiciona eventos de clique aos botões
        document.querySelector('.prev').addEventListener('click', prevTestimonial);
        document.querySelector('.next').addEventListener('click', nextTestimonial);

        // Inicialmente mostra o primeiro poema
        showPoema(currentIndex);
    });
</script>

</body>

</html>
