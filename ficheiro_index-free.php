<?php
// Conectar ao banco de dados
try {
	$pdo = new PDO('mysql:host=localhost;dbname=u548182303_Ghost', 'u548182303_Ghostpoet', 'Ghostpoet2002.');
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
<?php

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

	<!-- PAGE TITLE HERE ============================================= -->
	<title>Ghost Poet </title>

	<!-- MOBILE SPECIFIC ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!--[if lt IE 9]>
	<script src="assets/js/html5shiv.min.js"></script>
	<script src="assets/js/respond.min.js"></script>
	<![endif]-->

	<!-- All PLUGINS CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/assets.css">

	<!-- TYPOGRAPHY ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/typography.css">
	
	<!-- Fonte Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">

	<!-- STYLESHEETS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">


	<!-- REVOLUTION SLIDER CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/layers.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/settings.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/navigation.css">
	<!-- REVOLUTION SLIDER END -->
</head>

<body id="bg">
	<div class="page-wraper">
		<div id="loading-icon-bx"></div>
		<!-- Header Top ==== -->
		<header class="header rs-nav header-transparent">
			<div class="top-bar">
				<div class="container">
					<div class="row d-flex justify-content-between">
						<div class="topbar-left">

						</div>
						<div class="topbar-right">
							<ul>
								<li>

								</li>


							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="sticky-header navbar-expand-lg">
				<div class="menu-bar clearfix">
					<div class="container clearfix">
						<!-- Header Logo ==== -->
						<div class="menu-logo">
							<a href="index.php"><img src="logotipo/logotipo.ico" alt=""></a>
						</div>
						<!-- Mobile Nav Button ==== -->
						<button class="navbar-toggler collapsed menuicon justify-content-end" type="button" data-toggle="collapse" data-target="#menuDropdown" aria-controls="menuDropdown" aria-expanded="false" aria-label="Toggle navigation">
							<span></span>
							<span></span>
							<span></span>
						</button>
						<!-- Author Nav ==== -->
						<div class="secondary-menu">
							<div class="secondary-inner">
								<ul>
								
									<!-- Search Button ==== -->
								</ul>
							</div>
						</div>
						<!-- Search Box ==== -->
						<div class="nav-search-bar">
							<form action="#">
								<input name="search" value="" type="text" class="form-control" placeholder="Type to search">
								<span><i class="ti-search"></i></span>
							</form>
							<span id="search-remove"><i class="ti-close"></i></span>
						</div>
						<!-- Navigation Menu ==== -->
						<div class="menu-links navbar-collapse collapse justify-content-start" id="menuDropdown">
							<div class="menu-logo">
								<a href="index.php"><img src="logotipo/logotipo.ico" alt=""></a>
							</div>
							<ul class="nav navbar-nav">
								<li class="active"><a href="index.php">Home</a>
								</li>
								<li><a href="#poemario">Poemário</a>
								</li>
								<li class="add-mega-menu"><a href="https://www.youtube.com/watch?v=TtCq2O3Tthc" target="_blank">Canal</a>
								</li>
								<li class="nav-dashboard"><a href="perfil.html">Sobre</a>
								<li><a href="selected_plan.php">Planos</a></li>
							</ul>
							<div class="nav-social-link">
								<a href="javascript:;"><i class="fa fa-facebook"></i></a>
								<a href="javascript:;"><i class="fa fa-linkedin"></i></a>
							</div>
						</div>
						<!-- Navigation Menu END ==== -->
					</div>
				</div>
			</div>
		</header>
		<!-- Header Top END ==== -->
		<!-- Content -->
		<div class="page-content bg-white">
			<!-- Main Slider -->
			<div class="rev-slider">
				<div id="rev_slider_486_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="news-gallery36" data-source="gallery" style="margin:0px auto;background-color:#ffffff;padding:0px;margin-top:0px;margin-bottom:0px;">
					<!-- START REVOLUTION SLIDER 5.3.0.2 fullwidth mode -->
					<div id="rev_slider_486_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2">
						<ul> <!-- SLIDE  -->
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
								data-title="A STUDY ON HAPPINESS"
								data-param1="" data-param2=""
								data-param3="" data-param4=""
								data-param5="" data-param6=""
								data-param7="" data-param8=""
								data-param9="" data-param10=""
								data-description="Science says that Women are generally happier">
								<!-- MAIN IMAGE -->
								<img src="images/ghost1.jpeg" alt=""
									data-bgposition="center center"
									data-bgfit="cover"
									data-bgrepeat="no-repeat"
									data-bgparallax="10"
									class="rev-slidebg"
									data-no-retina />

								<!-- LAYER NR. 1 -->
								<div class="tp-caption tp-shape tp-shapewrapper "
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
									style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0, 0);border-width:0px;"> </div>
								<!-- LAYER NR. 2 -->
								<div class="tp-caption Newspaper-Title   tp-resizeme"
									id="slide-100-layer-2"
									data-x="['center','center','center','center']"
									data-hoffset="['0','0','0','0']"
									data-y="['top','top','top','top']"
									data-voffset="['250','250','250','240']"
									data-fontsize="['50','50','50','30']"
									data-lineheight="['55','55','55','35']"
									data-width="full"
									data-height="none"
									data-whitespace="normal"
									data-type="text"
									data-responsive_offset="on"
									data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
									data-textAlign="['center','center','center','center']"
									data-paddingtop="[0,0,0,0]"
									data-paddingright="[0,0,0,0]"
									data-paddingbottom="[10,10,10,10]"
									data-paddingleft="[0,0,0,0]"
									style="z-index: 6; font-family:rubik; font-weight:700; text-align:center; white-space: normal;">
									Welcome to Ghost Poet
								</div>

								<!-- LAYER NR. 3 -->
								<div class="tp-caption Newspaper-Subtitle   tp-resizeme"
									id="slide-100-layer-4"
									data-x="['center','center','center','center']"
									data-hoffset="['0','0','0','0']"
									data-y="['top','top','top','top']"
									data-voffset="['320','320','320','290']"
									data-width="['800','800','700','420']"
									data-height="['100','100','100','120']"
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
									Discover a world of emotions and inspirations through my collection of poems.
									Browse and explore the works that give voice to the deepest feelings."
									<br>
								</div>
								<!-- LAYER NR. 4 -->
								<div class="tp-caption Newspaper-Button rev-btn "
									id="slide-100-layer-5"
									data-x="['center','center','center','center']"
									data-hoffset="['90','80','75','90']"
									data-y="['top','top','top','top']"
									data-voffset="['400','400','400','420']"
									data-width="none"
									data-height="none"
									data-whitespace="nowrap"
									data-type="button"
									data-responsive_offset="on"
									data-responsive="off"
									data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]'
									data-textAlign="['center','center','center','center']"
									data-paddingtop="[12,12,12,12]"
									data-paddingright="[30,35,35,15]"
									data-paddingbottom="[12,12,12,12]"
									data-paddingleft="[30,35,35,15]"

									<div class="tp-caption Newspaper-Button rev-btn"
									id="slide-100-layer-6"
									data-x="['center','center','center','center']"
									data-hoffset="['-90','-80','-75','-90']"
									data-y="['top','top','top','top']"
									data-voffset="['400','400','400','420']"
									data-width="none"
									data-height="none"
									data-whitespace="nowrap"
									data-type="button"
									data-responsive_offset="on"
									data-responsive="off"
									data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]'
									data-textAlign="['center','center','center','center']"
									data-paddingtop="[12,12,12,12]"
									data-paddingright="[30,35,35,15]"
									data-paddingbottom="[12,12,12,12]"
									data-paddingleft="[30,35,35,15]"
									</li>
							<li data-index="rs-200"
								data-transition="parallaxvertical"
								data-slotamount="default"
								data-hideafterloop="0"
								data-hideslideonmobile="off"
								data-easein="default"
								data-easeout="default"
								data-masterspeed="default"
								data-thumb="images/ss.jpeg"
								data-rotate="0"
								data-fstransition="fade"
								data-fsmasterspeed="1500"
								data-fsslotamount="7"
								data-saveperformance="off"
								data-title="A STUDY ON HAPPINESS"
								data-param1="" data-param2=""
								data-param3="" data-param4=""
								data-param5="" data-param6=""
								data-param7="" data-param8=""
								data-param9="" data-param10=""
								data-description="Science says that Women are generally happier">
								<!-- MAIN IMAGE -->
								<img src="images/ss.jpeg" alt=""
									data-bgposition="center center"
									data-bgfit="cover"
									data-bgrepeat="no-repeat"
									data-bgparallax="10"
									class="rev-slidebg"
									data-no-retina />

								<!-- LAYER NR. 1 -->
								<div class="tp-caption tp-shape tp-shapewrapper "
									id="slide-200-layer-1"
									data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']"
									data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']"
									data-width="full"
									data-height="full"
									data-whitespace="nowrap"
									data-type="shape"
									data-basealign="slide"
									data-responsive_offset="off"
									data-responsive="off"
									data-frames='[{"from":"opacity:0;","speed":1,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},{"delay":"wait","speed":1000,"to":"opacity:1;","ease":"Power4.easeOut"}]'
									data-textAlign="['left','left','left','left']"
									data-paddingtop="[0,0,0,0]"
									data-paddingright="[0,0,0,0]"
									data-paddingbottom="[0,0,0,0]"
									data-paddingleft="[0,0,0,0]"
									style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0, 0);border-width:0px;">
								</div>

								<!-- LAYER NR. 2 -->
								<div class="tp-caption Newspaper-Title   tp-resizeme"
									id="slide-200-layer-2"
									data-x="['center','center','center','center']"
									data-hoffset="['0','0','0','0']"
									data-y="['top','top','top','top']"
									data-voffset="['250','250','250','240']"
									data-fontsize="['50','50','50','30']"
									data-lineheight="['55','55','55','35']"
									data-width="full"
									data-height="none"
									data-whitespace="normal"
									data-type="text"
									data-responsive_offset="on"
									data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
									data-textAlign="['center','center','center','center']"
									data-paddingtop="[0,0,0,0]"
									data-paddingright="[0,0,0,0]"
									data-paddingbottom="[10,10,10,10]"
									data-paddingleft="[0,0,0,0]"
									style="z-index: 6; font-family:rubik; font-weight:700; text-align:center; white-space: normal;text-transform:uppercase;">
									Bem-vindo ao Ghost Poet
								</div>

								<!-- LAYER NR. 3 -->
								<div class="tp-caption Newspaper-Subtitle   tp-resizeme"
									id="slide-200-layer-3"
									data-x="['center','center','center','center']"
									data-hoffset="['0','0','0','0']"
									data-y="['top','top','top','top']"
									data-voffset="['210','210','210','210']"
									data-width="none"
									data-height="none"
									data-whitespace="nowrap"
									data-type="text"
									data-responsive_offset="on"
									data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
									data-textAlign="['left','left','left','left']"
									data-paddingtop="[0,0,0,0]"
									data-paddingright="[0,0,0,0]"
									data-paddingbottom="[0,0,0,0]"
									data-paddingleft="[0,0,0,0]"
									style="z-index: 7; white-space: nowrap;text-transform:uppercase; color:#fff; font-family:rubik; font-size:18px; font-weight:400;">

								</div>

								<!-- LAYER NR. 3 -->
								<div class="tp-caption Newspaper-Subtitle   tp-resizeme"
									id="slide-200-layer-4"
									data-x="['center','center','center','center']"
									data-hoffset="['0','0','0','0']"
									data-y="['top','top','top','top']"
									data-voffset="['320','320','320','290']"
									data-width="['800','800','700','420']"
									data-height="['100','100','100','120']"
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
									Descubra um mundo de emoções e inspirações através da minha colecção de poemas.
									Navegue e explore as obras que dão voz aos sentimentos mais profundos.
									<br>
									<!-- LAYER NR. 4 -->
									<div class="tp-caption Newspaper-Button rev-btn "
										id="slide-200-layer-5"
										data-x="['center','center','center','center']"
										data-hoffset="['90','80','75','90']"
										data-y="['top','top','top','top']"
										data-voffset="['400','400','400','420']"
										data-width="none"
										data-height="none"
										data-whitespace="nowrap"
										data-type="button"
										data-responsive_offset="on"
										data-responsive="off"
										data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]'
										data-textAlign="['center','center','center','center']"
										data-paddingtop="[12,12,12,12]"
										data-paddingright="[30,35,35,15]"
										data-paddingbottom="[12,12,12,12]"
										data-paddingleft="[30,35,35,15]"
										style="z-index: 8; white-space: nowrap; outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer; background-color:var(--primary) !important; border:0; border-radius:30px; margin-right:5px;">READ MORE </div>
									<div class="tp-caption Newspaper-Button rev-btn"
										id="slide-200-layer-6"
										data-x="['center','center','center','center']"
										data-hoffset="['-90','-80','-75','-90']"
										data-y="['top','top','top','top']"
										data-voffset="['400','400','400','420']"
										data-width="none"
										data-height="none"
										data-whitespace="nowrap"
										data-type="button"
										data-responsive_offset="on"
										data-responsive="off"
										data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]'
										data-textAlign="['center','center','center','center']"
										data-paddingtop="[12,12,12,12]"
										data-paddingright="[30,35,35,15]"
										data-paddingbottom="[12,12,12,12]"
										data-paddingleft="[30,35,35,15]"
										style="z-index: 8; white-space: nowrap; outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer; border-radius:30px;">CONTACT US</div>
							</li>
							<!-- SLIDE  -->
						</ul>
					</div><!-- END REVOLUTION SLIDER -->
				</div>
				<!-- Main Slider -->

				<div class="section-area section-sp2" style="margin-top: -60px;"><br>

					<div id="livros_disponiveis"></div>
					<h2 class="title-head  text-dark">Livros Disponíveis <span></span></h2>
					<div class="container">
						<div class="row text-white bg bg-dark">

							<div class="upcoming-event-carousel owl-carousel owl-btn-center-lr owl-btn-1 col-12 p-lr0 m-b30">
								<?php foreach ($livros as $livro): ?>
									<div class="item">
										<div class="event-bx" style="display: flex; flex-direction: column; align-items: center;">
											<div class="action-box" style="text-align: center;">
												<?php
												// Verifica se o parâmetro 'confirmacao' existe na URL e é igual a 'true'
												if (isset($_GET['confirmacao']) && $_GET['confirmacao'] === 'true') {
													$link = "ficheiro/book_checked.php?id=" . htmlspecialchars($livro['id']);
												} else {
													$link = "ficheiro/livros.php?id=" . htmlspecialchars($livro['id']);
												}
												?>

												<a href="<?php echo $link; ?>">
													<img src="<?php echo htmlspecialchars($livro['capa']); ?>" alt="Capa do Livro" style="height: 349px !important; width:auto;" class="mt-5">
												</a>

											</div>
											<div class="info-bx d-flex" style="flex-direction: column; align-items: center;">
												<div class="event-info">
													<h4 class="event-title"><a href="livros.php?id=<?php echo htmlspecialchars($livro['id']); ?>">
															<ul class="media-post">
																<li><a href="#" style="color:white !important;"><i class="fa fa-barcode"></i> ISBN: <?php echo htmlspecialchars($livro['isbn']); ?></a></li>
															</ul>
												</div>
											</div>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Content END-->
			<!-- Footer ==== -->
			<!-- Footer ==== -->
			<footer class="bg bg-primary text-white">
				<div class="footer-top py-3">
					<div class="pt-exebar">
						<div class="container">
							<div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
								<div class="pt-social-link mb-3 mb-md-0">
								</div>
							</div>
						</div>
					</div>
					<div class="container">
						<div class="row">
							<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
								<div class="widget">
									<h6 class="footer-title">Newsletter</h6>
									<div class="subscribe-form">
										<form class="subscription-form" action="#" method="post">
											<div class="ajax-message"></div>
											<div class="input-group">
												<input name="email" required="required" class="form-control" placeholder="Seu Email" type="email">
												<span class="input-group-btn">
													<button name="submit" value="Enviar" type="submit" class="btn btn-light">
														<i class="fa fa-arrow-right"></i>
													</button>
												</span>
											</div>
										</form>
									</div>
								</div>
							</div>
							<div class="col-lg-4 col-md-6 col-sm-12 mb-4">
								<div class="widget">
									<h6 class="footer-title">Links Rápidos</h6>
									<ul class="list-unstyled">
										<li><a href="ficheiro/sobre.php">Sobre</a></li>
										<li><a href="#livros_disponiveis">Livros</a></li>
										<li><a href="ficheiro/privacidade.php">Termos e Condições</a></li>
									</ul>
								</div>
							</div>
							<div class="col-lg-4 col-md-12 col-sm-12 mb-4">
								<div class="widget">
									<h6 class="footer-title">Contacto</h6>
									<p>ghostpoet@ghostpoet.in</p>
									<a href="login.php"><i class="fas fa-sign-in-alt"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="footer-bottom text-center py-2">
					<p class="mb-0">&copy; 2024 www.ghostpoet.in. Todos os direitos reservados. Desenvolvido por <a href="#">TeamGo</a></p>
				</div>
			</footer>

			<!-- Responsivo para dispositivos móveis -->
			<style>
				@media (max-width: 767px) {
					.pt-exebar {
						text-align: center;
					}

					.footer-title {
						font-size: 16px;
					}

					.input-group .form-control {
						font-size: 14px;
					}

					.btn-light {
						font-size: 14px;
						padding: 6px 12px;
					}

					.widget ul {
						padding-left: 0;
					}

					.widget ul li {
						margin-bottom: 8px;
					}
				}
			</style>
			<!-- Footer END ==== -->

			<!-- Footer END ==== -->
			<button class="back-to-top fa fa-chevron-up"></button>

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
							delay: 9000,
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