<?php
session_start();

// Carregar configuração do banco de dados
require_once 'config/database.php';

try {
    $db = Database::getInstance('main');
    $pdo = $db->getConnection();
} catch (Exception $e) {
    error_log("Erro na conexão: " . $e->getMessage());
    die("Erro ao acessar o banco de dados. Tente novamente mais tarde.");
}


// Obter todos os livros com ISBN (otimizado)
try {
    $livros_stmt = $pdo->prepare("SELECT id, isbn, capa_pt, capa_en FROM livros ORDER BY id DESC");
    $livros_stmt->execute();
    $livros = $livros_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar livros: " . $e->getMessage());
    $livros = [];
}

// Obter todos os poemas (otimizado)
try {
    $poemas_stmt = $pdo->prepare("SELECT titulo_pt, texto_pt, titulo_en, texto_en FROM poemario ORDER BY id DESC");
    $poemas_stmt->execute();
    $poemas = $poemas_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar poemas: " . $e->getMessage());
    $poemas = [];
}

// Debug temporário - remover em produção
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "Livros encontrados: " . count($livros) . "\n";
    if (!empty($livros)) {
        print_r($livros);
    }
    echo "Poemas encontrados: " . count($poemas) . "\n";
    if (!empty($poemas)) {
        print_r(array_slice($poemas, 0, 2)); // Mostrar apenas os 2 primeiros
    }
    echo "</pre>";
}

// Codificar os poemas para passar para o JavaScript (seguro)
$poemas_json = json_encode($poemas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

// Define o idioma com base na URL, padrão para português (pt) - com validação
$idioma = isset($_GET['lang']) && in_array($_GET['lang'], ['pt', 'en']) ? $_GET['lang'] : 'pt';

// Definir textos conforme o idioma
$textos = [
	'pt' => [
		'home' => 'Home',
		'poemario' => 'Poemário',
		'sobre' => 'Sobre',
		'assinaturas' => 'Assinaturas',
		'newsletter' => 'Newsletter',
		'idioma' => 'Idioma',
		'portugues' => 'Português',
		'ingles' => 'Inglês',
	],
	'en' => [
		'home' => 'Home',
		'poemario' => 'Poemary',
		'sobre' => 'About',
		'assinaturas' => 'Signatures',
		'newsletter' => 'Newsletter',
		'idioma' => 'Language',
		'portugues' => 'Portuguese',
		'ingles' => 'English',
	]
];
?>

<!DOCTYPE html>
<html translate="no">

<head>

	<!-- META ============================================= -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />

	<!-- DESCRIPTION -->
	<meta name="description" content="GhostPoet Poemas" />

	<!-- OG -->
	<meta property="og:title" content="GhostPoet Poemas" />
	<meta property="og:description" content="GhostPoet Poemas" />
	<meta property="og:image" content="" />
	<meta name="format-detection" content="telephone=no">

	<!-- FAVICONS ICON ============================================= -->
	<link rel="icon" href="logotipo/logotipo.ico" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="logotipo/logotipo.ico" />
	<link rel="stylesheet" href="assets/css/estilo_extra.css">
	<link rel="stylesheet" href="style_youtube.css">
	
	<!-- Fontes poéticas -->
	<link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

	<!-- PAGE TITLE HERE ============================================= -->
	<title>Ghost Poet </title>

	<!-- MOBILE SPECIFIC ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- All PLUGINS CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/assets.css">

	<!-- Fonte Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

	<!-- TYPOGRAPHY ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/typography.css">

	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">

	<!-- STYLESHEETS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">

</head>

<body id="bg">
	<div class="page-wraper">
		<header class="header rs-nav fixed-top">
			<!-- Barra Superior do Menu -->
			<div class="top-bar bg-black py-2">
				<div class="container">
					<div class="row justify-content-between">
						<div class="topbar-left">
							<!-- Espaço para conteúdo adicional -->
						</div>
						<div class="topbar-right">
							<ul class="list-inline mb-0">
								<!-- Links de contatos ou sociais -->
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- Menu de Navegação -->
			<div class="navbar navbar-expand-lg navbar-dark bg-black">
				<div class="container">
					<!-- Logo -->
					<a class="navbar-brand" href="index.php">
						<img src="logotipo/logotipo.ico" alt="Logotipo" class="logo-mobile">
					</a>
					<!-- Botão do menu mobile -->
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuDropdown" aria-controls="menuDropdown" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>
					<!-- Links do Menu Alinhados à Direita no Desktop -->
					<div class="collapse navbar-collapse justify-content-end" id="menuDropdown">
						<ul class="navbar-nav ms-auto animated-menu">
							<li class="nav-item"><a class="nav-link" href="index.php"><?= $textos[$idioma]['home'] ?></a></li>
							<li class="nav-item"><a class="nav-link" href="#poemarioo"><?= $textos[$idioma]['poemario'] ?></a></li>
							<li class="nav-item">
								<a class="nav-link" href="perfil.html?lang=<?= $idioma ?>"><?= $textos[$idioma]['sobre'] ?></a>
							</li>
								<li class="nav-item">
								<a class="nav-link" href="payment/planos.php?lang=<?= $idioma ?>"><?= $textos[$idioma]['assinaturas'] ?></a>
							</li>
							<li class="nav-item">
                               <a class="nav-link" href="newslatter.php?lang=<?= isset($_GET['lang']) && ($_GET['lang'] == 'pt' || $_GET['lang'] == 'en') ? $_GET['lang'] : 'pt' ?>">
                               <?= isset($textos[$idioma]['newsletter']) ? $textos[$idioma]['newsletter'] : 'Newsletter' ?>
                               </a></li> 	

							<!-- Dropdown de Idioma -->
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
									<i class="fa fa-globe"></i> <?= $textos[$idioma]['idioma'] ?>
								</a>
								<ul class="dropdown-menu dropdown-menu-dark text-dark" aria-labelledby="languageDropdown">
									<li><a class="dropdown-item text-dark" href="index.php?lang=pt"><?= $textos[$idioma]['portugues'] ?></a></li>
									<li><a class="dropdown-item text-dark" href="index.php?lang=en"><?= $textos[$idioma]['ingles'] ?></a></li>
								</ul>
							</li>
							<br>
							<br>
						</ul>
					</div>
				</div>
			</div>
			<br>
			<br>
		</header>
	</div>

	<style>
		/* Estilo Dark */
		.navbar,
		.top-bar {
			background-color: #000 !important;
		}
		body{
        	background-color:hsl(210, 100%, 12%) !important;
        
		}
		.navbar-nav .nav-link,
		.navbar-brand {
			color: #f1f1f1 !important;
		}

		.navbar-toggler-icon {
			filter: invert(1);
		}

		/* Dropdown escuro com letras pretas */
		.dropdown-menu {
			background-color: #fff;
		}

		.dropdown-item.text-dark {
			color: #333 !important;
		}

		.dropdown-item.text-dark:hover {
			background-color: #f1f1f1;
		}

		/* Logotipo maior no mobile */
		.logo-mobile {
			width: 80px;
			/* Aumentado para melhorar a visibilidade no mobile */
		}

		/* Animação de Fade-In */
		.animated-menu .nav-item {
			opacity: 0;
			transform: translateY(-10px);
			animation: fadeIn 0.5s ease forwards;
		}

		/* Definindo um atraso em cascata para cada item */
		.animated-menu .nav-item:nth-child(1) {
			animation-delay: 0.1s;
		}

		.animated-menu .nav-item:nth-child(2) {
			animation-delay: 0.2s;
		}

		.animated-menu .nav-item:nth-child(3) {
			animation-delay: 0.3s;
		}

		.animated-menu .nav-item:nth-child(4) {
			animation-delay: 0.4s;
		}

		.animated-menu .nav-item:nth-child(5) {
			animation-delay: 0.5s;
		}

		.animated-menu .nav-item:nth-child(6) {
			animation-delay: 0.6s;
		}

		@keyframes fadeIn {
			from {
				opacity: 0;
				transform: translateY(-10px);
			}

			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		/* Estilo fixo para o menu */
		.fixed-top {
			position: fixed;
			width: 100%;
			z-index: 1030;
		}
	</style>

	<!-- JavaScript do Bootstrap -->
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

	<!-- Script para fechar o menu ao clicar fora -->
	<script>
		document.addEventListener('click', function(event) {
			var isClickInside = document.getElementById('menuDropdown').contains(event.target);
			var isToggleBtn = event.target.closest('.navbar-toggler');

			if (!isClickInside && !isToggleBtn) {
				var menu = document.getElementById('menuDropdown');
				if (menu.classList.contains('show')) {
					menu.classList.remove('show');
				}
			}
		});
	</script>
</body>
<!-- Content -->
<div class="page-content bg-white">
	<!-- Main Slider -->
	<div class="rev-slider">
		<div id="rev_slider_486_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="news-gallery36" data-source="gallery" style="margin:0px auto;background-color:#ffffff;padding:0px;margin-top:0px;margin-bottom:0px;">

			<div id="rev_slider_486_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2">
				<ul> <!-- SLIDE -->
					<li data-index="rs-100"
						data-transition="parallaxvertical"
						data-slotamount="default"
						data-hideafterloop="0"
						data-hideslideonmobile="off"
						data-easein="default"
						data-easeout="default"
						data-masterspeed="default"
						data-thumb="error-404.html"
						data-rotate="0"
						data-fstransition="fade"
						data-fsmasterspeed="1500"
						data-fsslotamount="7"
						data-saveperformance="off"
						data-title=""
						data-param1="" data-param2=""
						data-param3="" data-param4=""
						data-param5="" data-param6=""
						data-param7="" data-param8=""
						data-param9="" data-param10=""
						data-description="">
						<!-- MAIN IMAGE -->
						<img src="images/ghost1.jpeg" alt=""
							data-bgposition="center center"
							data-bgfit="cover"
							data-bgrepeat="no-repeat"
							data-bgparallax="10"
							class="rev-slidebg"
							data-no-retina />

						<!-- LAYER NR. 1 -->
						<div class="tp-caption tp-shape tp-shapewrapper"
							id="slide-100-layer-1"
							data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']"
							data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']"
							data-width="full"
							data-height="full"
							data-whitespace="nowrap"
							data-type="shape"
							data-basealign="slide"
							data-responsive_offset="off"
							data-responsive="off"
							data-frames='[{"from":"opacity:0;","speed":1,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},{"delay":"wait","speed":1,"to":"opacity:0;","ease":"Power4.easeOut"}]'
							data-textAlign="['left','left','left','left']"
							data-paddingtop="[0,0,0,0]"
							data-paddingright="[0,0,0,0]"
							data-paddingbottom="[0,0,0,0]"
							data-paddingleft="[0,0,0,0]"
							style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0);
							border-width:0px;"></div>

						<!-- LAYER NR. 2 -->
						<div class="tp-caption Newspaper-Subtitle tp-resizeme"
							id="slide-100-layer-4"
							data-x="['center','center','center','center']"
							data-hoffset="['0','0','0','0']"
							data-y="['top','top','top','top']"
							data-voffset="['320','320','320','290']"
							data-width="['800','800','700','420']"
							data-height="['auto','auto','auto','auto']"
							data-whitespace="unset"
							data-type="text"
							data-responsive_offset="on"
							data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
							data-textAlign="['center','center','center','center']"
							data-paddingtop="[0,0,0,0]"
							data-paddingright="[0,0,0,0]"
							data-paddingbottom="[0,0,0,0]"
							data-paddingleft="[0,0,0,0]"
							style="z-index: 7; text-transform:capitalize; white-space: unset; color:#fff; font-family:rubik; font-size:18px; line-height:28px; font-weight:400;">
							<?php
							if (isset($_GET['lang']) && $_GET['lang'] == 'en') {
							?>
								<h3 style="color:white; font-weight:600;">Ghost Poet Universe</h3>
								Discover a world of emotions and inspirations through my collection of poems.
								Browse and explore works that give voice to the deepest feelings.
							<?php
							} elseif (isset($_GET['lang']) && $_GET['lang'] == 'pt') {
							?>
								<h3 style="color:white; font-weight:600;">Universo Ghost Poet</h3>
								Descubra um mundo de emoções e inspirações através da minha colecção de poemas.
								Navegue e explore as obras que dão voz aos sentimentos mais profundos.
								<br>
								<br>
							<?php
							} else {
							?>
								<h4 style="color:white; font-weight:600;">Universo Ghost Poet</h4>
								Descubra um mundo de emoções e inspirações através da minha colecção de poemas.
								Navegue e explore as obras que dão voz aos sentimentos mais profundos.
								<br>
								<br>

							<?php
							}
							?>
							<br><br>
						</div>
					</li>
				</ul>
			</div><!-- END REVOLUTION SLIDER -->
		</div>
	</div>
</div>

<!-- CSS para rolar a imagem e o texto -->
<style>
	.rev-slider {
		position: relative;
		overflow: hidden;
	}

	.rev-slidebg {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		z-index: -1;
	}

	.tp-caption {
		position: relative;
		z-index: 5;
	}

	.page-content {
		overflow: auto;
	}
</style>

<!-- JavaScript para garantir o comportamento -->
<script>
	window.addEventListener("scroll", function() {
		const bg = document.querySelector(".rev-slidebg");
		const scrollPosition = window.scrollY;

		bg.style.transform = "translateY(" + (scrollPosition * 0.1) + "px)";
	});
</script>


<!-- Main Slider -->

<div class="section-area section-sp2" style="margin-top:-50px;"><br>
    <div id="livros_disponiveis"></div>
    <?php
    // Usar a variável $idioma já definida no início do arquivo
    $title = ($idioma == 'en') ? 'AVAILABLE BOOKS' : 'LIVROS DISPONÍVEIS';
    ?>

    <h3 class="title-head text-center" style="color:white; font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin: 40px 0; position: relative;">
        <?php echo $title; ?>
        <div style="margin-top: 15px; color: #d4af37; font-size: 1.5rem;">❦ ❦ ❦</div>
    </h3>
    
    <?php if (isset($_GET['debug'])): ?>
        <div style="background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;">
            <strong>Debug Livros:</strong><br>
            Total de livros: <?php echo count($livros); ?><br>
            <?php if (!empty($livros)): ?>
                Primeiro livro: <?php echo htmlspecialchars(print_r($livros[0], true)); ?>
            <?php else: ?>
                Nenhum livro encontrado!
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="row text-white bg bg-dark" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important; border-radius: 15px; padding: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
            <div class="upcoming-event-carousel owl-carousel owl-btn-center-lr owl-btn-1 col-12 p-lr0 m-b30" style="min-height: 400px; padding: 20px;">
                <?php if (!empty($livros)): foreach ($livros as $livro): ?>
                    <div class="item" style="display: inline-block; margin: 15px; vertical-align: top; transition: transform 0.3s ease;">
                        <div class="event-bx" style="display: flex; flex-direction: column; align-items: center; background: rgba(255,255,255,0.1); border-radius: 15px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border: 2px solid rgba(212, 175, 55, 0.3); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px)'; this.style.borderColor='#d4af37';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';">
                            <div class="action-box" style="text-align: center;">
                                <?php
                                // Gerar CSRF token se não existir
                                if (!isset($_SESSION['csrf_token'])) {
                                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                                }
                                ?>
                                <form method="post" action="ficheiro/poem_reader.php" style="display: inline;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="livro_id" value="<?php echo htmlspecialchars($livro['id']); ?>">
                                    <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                    <input type="hidden" name="pagina" value="1">
                                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0;">
                                <?php if($idioma == 'pt') { ?>
                                <img src="<?php echo htmlspecialchars($livro['capa_pt']); ?>" alt="Capa do Livro" style="height: 300px !important; width:auto; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); transition: all 0.3s ease;" class="mt-3">
                                <?php } else { ?>
                                <img src="<?php echo htmlspecialchars($livro['capa_en']); ?>" alt="Capa do Livro" style="height: 300px !important; width:auto; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); transition: all 0.3s ease;" class="mt-3">
                                <?php } ?>
                                    </button>
                                </form>
                            </div>
                            <div class="info-bx d-flex" style="flex-direction: column; align-items: center;">
                                <div class="event-info">
                                    <h4 class="event-title">
                                        <form method="post" action="ficheiro/poem_reader.php" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <input type="hidden" name="livro_id" value="<?php echo htmlspecialchars($livro['id']); ?>">
                                            <input type="hidden" name="idioma" value="<?php echo $idioma; ?>">
                                            <input type="hidden" name="pagina" value="1">
                                            <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0; color: inherit; text-decoration: none;">
                                            <ul class="media-post" style="list-style: none; padding: 0; margin: 15px 0 0 0;">
                                                <li style="color:#d4af37 !important; font-family: 'Crimson Text', serif; font-size: 0.9rem; font-weight: 600; letter-spacing: 1px;"><i class="fa fa-barcode" style="margin-right: 8px;"></i>ISBN: <?php echo htmlspecialchars($livro['isbn']); ?></li>
                                            </ul>
                                            </button>
                                        </form>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="col-12 text-center">
                        <p style="color: white;">Nenhum livro disponível no momento.</p>
                    </div>
                <?php endif; ?>
                
                <!-- Fallback caso o JavaScript não carregue -->
                <noscript>
                    <div class="col-12 text-center" style="color: white;">
                        <p>JavaScript desabilitado. Carregando livros em modo simples...</p>
                        <?php if (!empty($livros)): ?>
                            <?php foreach ($livros as $livro): ?>
                                <div style="margin: 10px; display: inline-block;">
                                    <img src="<?php echo htmlspecialchars($livro['capa_pt']); ?>" alt="Capa do Livro" style="height: 200px; width: auto;">
                                    <br>
                                    <small>ID: <?php echo htmlspecialchars($livro['id']); ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </noscript>
            </div>
        </div>
    </div>
</div>

  <!-- Container principal do POEMÁRIO centralizado na página -->
  <p id="poemarioo"></p>
  

  <?php
				// Usar a variável $idioma já definida no início do arquivo
				$poemario_title = ($idioma == 'en') ? 'Poemary' : 'Poemário';
				?>
<?php 

if(isset($_GET['lang']) && $_GET['lang']=='pt'){
?>
	<h3 class="title-head text-uppercase" style="font-family: 'Playfair Display', serif; font-size: 2.5rem; letter-spacing: 3px; padding-bottom: 20px; text-align:center; color:white; font-weight: 700; margin: 40px 0; position: relative;">
        <?php echo $poemario_title; ?>
        <div style="margin-top: 15px; color: #d4af37; font-size: 1.5rem;">❦ ❦ ❦</div>
    </h3>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card poema-card shadow-lg border-0 p-4">
        <!-- Título e conteúdo do poema -->
        <div class="card-body" id="poemario">
            <h5 class="poema-titulo" id="poema-titulo"></h5>
            <p class="poema-conteudo" id="poema-conteudo">
                <!-- Conteúdo do poema será carregado aqui -->
            </p>
            <!-- Botões de navegação (setas) -->
            <div class="botoes-container" style="display: flex; justify-content: center; gap: 10px;">
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(-1)">
                    <i class="bi bi-arrow-left seta"></i>
                </button>
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(1)">
                    <i class="bi bi-arrow-right seta"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Recebe os poemas do PHP via variável JS (json_encode)
    const poemas = <?php echo !empty($poemas) ? $poemas_json : '[]'; ?>;
    
    var indicePoema = 0; // Começar com o primeiro poema

    // Exibe o poema no índice atual
    function carregarPoema() {
        if (poemas.length > 0) {
            document.getElementById("poema-titulo").innerText = poemas[indicePoema].titulo_pt;
            document.getElementById("poema-conteudo").innerText = poemas[indicePoema].texto_pt;
        }
    }

    // Troca o poema
    function trocarPoema(direcao) {
        indicePoema += direcao;

        // Ajuste para circular os poemas
        if (indicePoema < 0) {
            indicePoema = poemas.length - 1;
        } else if (indicePoema >= poemas.length) {
            indicePoema = 0;
        }

        // Atualiza o título e conteúdo do poema
        carregarPoema();
    }

    // Certifique-se de carregar o primeiro poema assim que a página for carregada
    document.addEventListener("DOMContentLoaded", carregarPoema);
</script>

<!-- Bootstrap JS e ícones (para setas) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0Wj5yRog6dX8b4u5UrmH+nX8S50NlQx3lSKt3eM+aFw0dR33" crossorigin="anonymous"></script>
<!-- Bootstrap Icons para as setas -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Estilos para redução do tamanho do texto no mobile -->
<style>
    /* Título em laranja suave */
    .poema-titulo {
        font-size: 1.5rem;
        color: #FFA500; /* Laranja suave */
    }

    /* Conteúdo do poema */
    .poema-conteudo {
        font-size: 1rem;
    }

    /* Reduzir tamanho do título e conteúdo em telas pequenas */
    @media (max-width: 576px) {
        .poema-titulo {
            font-size: 10px; /* Menor título em telas pequenas */
        }
        .poema-conteudo {
            font-size: 10px; /* Texto menor em telas pequenas */
        }
    }
</style>

<?php
}
elseif(isset($_GET['lang']) && $_GET['lang']=='en')
{?>
	<h3 class="title-head text-uppercase" style="font-family: 'Playfair Display', serif; font-size: 2.5rem; letter-spacing: 3px; padding-bottom: 20px; text-align:center; color:white; font-weight: 700; margin: 40px 0; position: relative;">
        <?php echo $poemario_title; ?>
        <div style="margin-top: 15px; color: #d4af37; font-size: 1.5rem;">❦ ❦ ❦</div>
    </h3>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card poema-card shadow-lg border-0 p-4">
        <!-- Título e conteúdo do poema -->
        <div class="card-body">
            <h5 class="poema-titulo" id="poema-titulo"></h5>
            <p class="poema-conteudo" id="poema-conteudo">
                <!-- Conteúdo do poema será carregado aqui -->
            </p>
            <!-- Botões de navegação (setas) -->
            <div class="botoes-container" style="display: flex; justify-content: center; gap: 10px;">
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(-1)">
                    <i class="bi bi-arrow-left seta"></i>
                </button>
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(1)">
                    <i class="bi bi-arrow-right seta"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Recebe os poemas do PHP via variável JS (json_encode)
    const poemas = <?php echo !empty($poemas) ? $poemas_json : '[]'; ?>;
    
    var indicePoema = 0; // Começar com o primeiro poema

    // Exibe o poema no índice atual
    function carregarPoema() {
        if (poemas.length > 0) {
            document.getElementById("poema-titulo").innerText = poemas[indicePoema].titulo_en;
            document.getElementById("poema-conteudo").innerText = poemas[indicePoema].texto_en;
        }
    }

    // Troca o poema
    function trocarPoema(direcao) {
        indicePoema += direcao;

        // Ajuste para circular os poemas
        if (indicePoema < 0) {
            indicePoema = poemas.length - 1;
        } else if (indicePoema >= poemas.length) {
            indicePoema = 0;
        }

        // Atualiza o título e conteúdo do poema
        carregarPoema();
    }

    // Certifique-se de carregar o primeiro poema assim que a página for carregada
    document.addEventListener("DOMContentLoaded", carregarPoema);
</script>

<!-- Bootstrap JS e ícones (para setas) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0Wj5yRog6dX8b4u5UrmH+nX8S50NlQx3lSKt3eM+aFw0dR33" crossorigin="anonymous"></script>
<!-- Bootstrap Icons para as setas -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Estilos para redução do tamanho do texto no mobile -->
<style>
    /* Título em laranja suave */
    .poema-titulo {
        font-size: 1.5rem;
        color: #FFA500; /* Laranja suave */
    }

    /* Conteúdo do poema */
    .poema-conteudo {
        font-size: 1rem;
    }

    /* Reduzir tamanho do título e conteúdo em telas pequenas */
    @media (max-width: 576px) {
        .poema-titulo {
            font-size: 11px; /* Menor título em telas pequenas */
        }
        .poema-conteudo {
            font-size: 11.9px; /* Texto menor em telas pequenas */
        }
        
    }
    
    h3{
    
    color:white !important;
    }
</style>
    
<?php 
    
}else{?>


	<h3 class="title-head text-uppercase" style="font-family: 'Playfair Display', serif; font-size: 2.5rem; letter-spacing: 3px; padding-bottom: 20px; text-align:center; color:white; font-weight: 700; margin: 40px 0; position: relative;">
        <?php echo $poemario_title; ?>
        <div style="margin-top: 15px; color: #d4af37; font-size: 1.5rem;">❦ ❦ ❦</div>
    </h3>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card poema-card shadow-lg border-0 p-4">
        <!-- Título e conteúdo do poema -->
        <div class="card-body">
            <h5 class="poema-titulo" id="poema-titulo"></h5>
            <p class="poema-conteudo" id="poema-conteudo">
                <!-- Conteúdo do poema será carregado aqui -->
            </p>
            <!-- Botões de navegação (setas) -->
            <div class="botoes-container" style="display: flex; justify-content: center; gap: 10px;">
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(-1)">
                    <i class="bi bi-arrow-left seta"></i>
                </button>
                <button class="btn btn-warning botao-poema" onclick="trocarPoema(1)">
                    <i class="bi bi-arrow-right seta"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Recebe os poemas do PHP via variável JS (json_encode)
    const poemas = <?php echo !empty($poemas) ? $poemas_json : '[]'; ?>;
    
    var indicePoema = 0; // Começar com o primeiro poema

    // Exibe o poema no índice atual
    function carregarPoema() {
        if (poemas.length > 0) {
            document.getElementById("poema-titulo").innerText = poemas[indicePoema].titulo_pt;
            document.getElementById("poema-conteudo").innerText = poemas[indicePoema].texto_pt;
        }
    }

    // Troca o poema
    function trocarPoema(direcao) {
        indicePoema += direcao;

        // Ajuste para circular os poemas
        if (indicePoema < 0) {
            indicePoema = poemas.length - 1;
        } else if (indicePoema >= poemas.length) {
            indicePoema = 0;
        }

        // Atualiza o título e conteúdo do poema
        carregarPoema();
    }

    // Certifique-se de carregar o primeiro poema assim que a página for carregada
    document.addEventListener("DOMContentLoaded", carregarPoema);
</script>

<!-- Bootstrap JS e ícones (para setas) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0Wj5yRog6dX8b4u5UrmH+nX8S50NlQx3lSKt3eM+aFw0dR33" crossorigin="anonymous"></script>
<!-- Bootstrap Icons para as setas -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Estilos para redução do tamanho do texto no mobile -->
<style>
    /* Título em laranja suave */
    .poema-titulo {
        font-size: 1.5rem;
        color: #FFA500; /* Laranja suave */
    }

    /* Conteúdo do poema */
    .poema-conteudo {
        font-size: 1rem;
    }

    /* Reduzir tamanho do título e conteúdo em telas pequenas */
    @media (max-width: 576px) {
        .poema-titulo {
            font-size: 11px; /* Menor título em telas pequenas */
        }
        .poema-conteudo {
            font-size: 11.9px; /* Texto menor em telas pequenas */
        }
    }
</style>

    
<?php 
    
}
?>
<hr>

		<?php
		// Usar a variável $idioma já definida no início do arquivo
		$music_text = ($idioma == 'en') 
			? '<br><br>Explore the soundtrack that will accompany you on your poetic journey.'
			: '<br><br>Explore a banda sonora que o acompanhará durante a sua jornada poética.';
		?>

		<p style="color:white; font-size: 18px; line-height: 1.5; text-align: center;">
			<small><?php echo $music_text; ?></small>
		</p>

		<?php
		// Usar a variável $idioma já definida no início do arquivo
		$buttonText = ($idioma == 'en') ? 'Play' : 'Reproduzir';
		$buttonTitle = $buttonText;
		?>

		<button id="playPauseButton" onclick="togglePlayPause()" style="padding: 12px 24px; font-size: 16px; background-color: #1DB954; color: #fff; border: none; border-radius: 50px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
			<i id="playPauseIcon" class="fas fa-play"></i>
			<span><?php echo $buttonText; ?></span>
		</button>
		<hr>

		<audio id="audioPlayer" style="display: none;"></audio>

		<script>
			const musicas = [
				"ficheiro/musicas/1.mp3",
				"ficheiro/musicas/2.mp3",
				"ficheiro/musicas/3.mp3"
			];

			const audioPlayer = document.getElementById('audioPlayer');
			const playPauseButton = document.getElementById("playPauseButton");
			const playPauseIcon = document.getElementById("playPauseIcon");

			// Recupera o índice da faixa, o tempo de reprodução e o status de reprodução do `localStorage`
			let currentTrack = localStorage.getItem('currentTrack') ? parseInt(localStorage.getItem('currentTrack')) : 0;
			let currentTime = localStorage.getItem('currentTime') ? parseFloat(localStorage.getItem('currentTime')) : 0;
			let isPlaying = localStorage.getItem('isPlaying') === 'true';

			// Configura a música e o tempo de início
			audioPlayer.src = musicas[currentTrack];
			audioPlayer.currentTime = currentTime;

			// Reproduz a próxima faixa ao término da atual
			function playNextTrack() {
				currentTrack = (currentTrack + 1) % musicas.length;
				localStorage.setItem('currentTrack', currentTrack);
				audioPlayer.src = musicas[currentTrack];
				audioPlayer.currentTime = 0;
				audioPlayer.play();
				updateButtonState(true);
			}

			// Evento para reproduzir a próxima faixa ao término da atual
			audioPlayer.addEventListener('ended', playNextTrack);

			// Salva o tempo atual da música e o status de reprodução no `localStorage`
			audioPlayer.addEventListener('timeupdate', () => {
				localStorage.setItem('currentTime', audioPlayer.currentTime);
			});

			audioPlayer.addEventListener('play', () => {
				localStorage.setItem('isPlaying', 'true');
			});

			audioPlayer.addEventListener('pause', () => {
				localStorage.setItem('isPlaying', 'false');
			});

			// Atualiza o estado do botão (Play/Pause)
			function updateButtonState(isPlaying) {
				const lang = '<?php echo $lang; ?>'; // Passa a variável de idioma para o JS

				// Definir os textos de acordo com o idioma
				const buttonText = (lang === 'en') ? 'Play' : 'Reproduzir';
				playPauseButton.querySelector("span").innerText = isPlaying ? (lang === 'en' ? 'Pause' : 'Pausar') : buttonText;
				playPauseIcon.className = isPlaying ? "fas fa-pause" : "fas fa-play";
			}

			// Função para alternar entre play e pause
			function togglePlayPause() {
				if (audioPlayer.paused) {
					audioPlayer.play();
					updateButtonState(true);
				} else {
					audioPlayer.pause();
					updateButtonState(false);
				}
			}

			// Ao carregar a página, restaura o estado do áudio e do botão
			window.addEventListener("load", () => {
				audioPlayer.src = musicas[currentTrack];
				audioPlayer.currentTime = currentTime;

				// Retoma a reprodução se a música estava tocando antes da atualização
				if (isPlaying) {
					audioPlayer.play();
				}

				// Define o estado do botão com base no status de reprodução
				updateButtonState(isPlaying);
			});
		</script>
		</div>
		</div>

		<hr>

		<?php
		// Usar as traduções já definidas no início do arquivo
		$footer_texts = [
			'pt' => [
				'newsletter' => 'Redes Sociais',
				'subscribe_placeholder' => 'Seu Email',
				'submit_button' => 'Enviar',
				'quick_links' => 'Links Rápidos',
				'about' => 'Sobre',
				'books' => 'Livros',
				'terms' => 'Termos e Condições',
				'contact' => 'Contacto',
				'email' => 'ghostpoet@ghostpoet.pt',
				'login' => 'Entrar',
				'rights' => '&copy; ghostpoet 2025. Todos os direitos reservados.'
			],
			'en' => [
				'newsletter' => 'Social Media',
				'subscribe_placeholder' => 'Your Email',
				'submit_button' => 'Submit',
				'quick_links' => 'Quick Links',
				'about' => 'About',
				'books' => 'Books',
				'terms' => 'Terms and Conditions',
				'contact' => 'Contact',
				'email' => 'ghostpoet@ghostpoet.pt',
				'login' => 'Login',
				'rights' => '&copy; ghostpoet 2025. All rights reserved.'
			]
		];

		// Selecionar os textos de acordo com o idioma
		$current_texts = $footer_texts[$idioma];
		?>

		<!-- Rodapé -->
		<footer style="background-color: #1f1f1f; color: #fff; padding: 60px 0 0; margin: 0; width: 100%;">
    <div class="container-fluid" style="padding: 0;">
        <div class="row justify-content-between">
            <!-- Newsletter -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="footer-widget">
                    <h6 class="footer-title" style="font-size: 18px; font-weight: bold; color: #ff8c00; padding-left: 14px;">
                        <?= $current_texts['newsletter'] ?>
                    </h6>
                    
   <ul class="list-unstyled" style="line-height: 1.8; padding-left: 20px;">
    <li>
        <a href="https://www.facebook.com/profile.php?id=61567925019054" target="_blank" style="text-decoration: none; transition: 0.3s ease-in-out; color: inherit;">
            <i class="fab fa-facebook" style="margin-right: 8px; color: #1877F2;"></i> Ghostpoet
        </a>
    </li>
    <li>
        <a href="https://www.instagram.com/ghost.poett/" target="_blank" style="text-decoration: none; transition: 0.3s ease-in-out; color: inherit;">
            <i class="fab fa-instagram" style="margin-right: 8px; color: #C13584;"></i> Ghost_poett
        </a>
    </li>
    <li>
        <a href="https://whatsapp.com/channel/0029Vb1L31BCxoApBDhF7v2B" target="_blank" style="text-decoration: none; transition: 0.3s ease-in-out; color: inherit;">
            <i class="fab fa-whatsapp" style="margin-right: 8px; color: #25D366;"></i> Ghostpoet
        </a>
    </li>
    <li>
        <a href="https://bsky.app/profile/ghostpoett.bsky.social" target="_blank" style="text-decoration: none; transition: 0.3s ease-in-out; color: inherit;">
            <i class="fas fa-circle" style="margin-right: 8px; color: #0047FF;"></i> @ghostpoett.bsky.social
        </a>
    </li>
</ul>


                   
                </div>
            </div>
            <!-- Quick Links -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="footer-widget">
                    <h6 class="footer-title" style="font-size: 18px; font-weight: bold; color: #ff8c00; padding-left: 10px;">
                        <i class="fas fa-link" style="color: #ff8c00; margin-right: 10px; padding-left: 5px;"></i>
                        <?= $current_texts['quick_links'] ?>
                    </h6>
                    <ul class="list-unstyled" style="line-height: 1.8; padding-left: 10px;">
                        <li><a href="perfil.html" style="color: #fff; text-decoration: none; transition: 0.3s ease-in-out; margin-right: 8px;"> <?= $current_texts['about'] ?> </a></li>
                        <li><a href="#livros_disponiveis" style="color: #fff; text-decoration: none; transition: 0.3s ease-in-out;"><?= $current_texts['books'] ?></a></li>
                        <li><a href="ficheiro/privacidade.php" style="color: #fff; text-decoration: none; transition: 0.3s ease-in-out;"><?= $current_texts['terms'] ?></a></li>
                    </ul>
                </div>
            </div>
            <!-- Contact -->
            <div class="col-lg-4 col-md-12 col-sm-12">
                <div class="footer-widget">
                    <h6 class="footer-title" style="font-size: 18px; font-weight: bold; color: #ff8c00; padding-left: 10px;">
                        <i class="fas fa-phone-alt" style="color: #ff8c00; margin-right: 10px; padding-left: 5px;"></i>
                        <?= $current_texts['contact'] ?>
                    </h6>
                    <p><?= $current_texts['email'] ?></p>
                    <a href="login.php" style="color: #ff8c00; font-size: 20px;">
                        <i class="fas fa-user"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Rodapé Inferior -->
    <div class="footer-bottom text-center py-3" style="background-color: #333; color: white; margin: 0;">
        <p class="mb-0" style="font-size: 14px; color: #bbb;"><?= $current_texts['rights'] ?></p>
    </div>
</footer>



		<!-- Scripts de terceiros - Removido jQuery duplicado -->
		<!-- jQuery já carregado abaixo -->

		<script>
			// Lazy Load Script
			document.addEventListener('DOMContentLoaded', function() {
				const lazyFrames = document.querySelectorAll('iframe.lazy');

				const lazyLoad = (target) => {
					const observer = new IntersectionObserver((entries) => {
						entries.forEach(entry => {
							if (entry.isIntersecting) {
								const lazyFrame = entry.target;
								lazyFrame.src = lazyFrame.dataset.src;
								lazyFrame.classList.remove('lazy');
								observer.unobserve(lazyFrame);
							}
						});
					});

					target.forEach(frame => {
						observer.observe(frame);
					});
				};

				lazyLoad(lazyFrames);
			});
		</script>

		<!-- External JavaScripts -->
		<script src="assets/js/jquery.min.js"></script>
		<script src="assets/vendors/bootstrap/js/popper.min.js"></script>
		<script src="assets/vendors/bootstrap/js/bootstrap.min.js"></script>
		<script src="assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
		<script src="assets/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
		<script src="assets/vendors/magnific-popup/magnific-popup.js"></script>
		<script src="assets/vendors/counter/waypoints-min.js"></script>
		<script src="assets/vendors/counter/counterup.min.js"></script>
		<script src="assets/vendors/imagesloaded/imagesloaded.js"></script>
		<script src="assets/vendors/masonry/masonry.js"></script>
		<script src="assets/vendors/masonry/filter.js"></script>
		<script src="assets/vendors/owl-carousel/owl.carousel.js"></script>
		<script src="assets/js/functions.js"></script>
		<script src="assets/js/contact.js"></script>
		<script src='assets/vendors/switcher/switcher.js'></script>
		<!-- Revolution JavaScripts Files -->
		<script src="assets/vendors/revolution/js/jquery.themepunch.tools.min.js"></script>
		<script src="assets/vendors/revolution/js/jquery.themepunch.revolution.min.js"></script>
		<!-- Slider revolution 5.0 Extensions  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.actions.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.migration.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
		<script src="assets/vendors/revolution/js/extensions/revolution.extension.video.min.js"></script>
		<script>
			jQuery(document).ready(function() {
				var ttrevapi;
				var tpj = jQuery;
				if (tpj("#rev_slider_486_1").revolution == undefined) {
					revslider_showDoubleJqueryError("#rev_slider_486_1");
				} else {
					ttrevapi = tpj("#rev_slider_486_1").show().revolution({
						sliderType: "standard",
						jsFileLocation: "assets/vendors/revolution/js/",
						sliderLayout: "fullwidth",
						dottedOverlay: "none",
						delay: 15000,
						navigation: {
							keyboardNavigation: "on",
							keyboard_direction: "horizontal",
							mouseScrollNavigation: "off",
							mouseScrollReverse: "default",
							onHoverStop: "on",
							touch: {
								touchenabled: "on",
								swipe_threshold: 75,
								swipe_min_touches: 1,
								swipe_direction: "horizontal",
								drag_block_vertical: false
							},
							arrows: {
								style: "uranus",
								enable: true,
								hide_onmobile: false,
								hide_onleave: false,
								tmp: '',
								left: {
									h_align: "left",
									v_align: "center",
									h_offset: 10,
									v_offset: 0
								},
								right: {
									h_align: "right",
									v_align: "center",
									h_offset: 10,
									v_offset: 0
								}
							},

						},
						viewPort: {
							enable: true,
							outof: "pause",
							visible_area: "80%",
							presize: false
						},
						responsiveLevels: [1240, 1024, 778, 480],
						visibilityLevels: [1240, 1024, 778, 480],
						gridwidth: [1240, 1024, 778, 480],
						gridheight: [768, 600, 600, 600],
						lazyType: "none",
						parallax: {
							type: "scroll",
							origo: "enterpoint",
							speed: 400,
							levels: [5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 46, 47, 48, 49, 50, 55],
							type: "scroll",
						},
						shadow: 0,
						spinner: "off",
						stopLoop: "off",
						stopAfterLoops: -1,
						stopAtSlide: -1,
						shuffle: "off",
						autoHeight: "off",
						hideThumbsOnMobile: "off",
						hideSliderAtLimit: 0,
						hideCaptionAtLimit: 0,
						hideAllCaptionAtLilmit: 0,
						debugMode: false,
						fallbacks: {
							simplifyAll: "off",
							nextSlideOnWindowFocus: "off",
							disableFocusListener: false,
						}
					});
				}
			});
		</script>
		</body>

</html>