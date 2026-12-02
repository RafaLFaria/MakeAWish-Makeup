<?php
include 'conecta.php';
if ($_SERVER["REQUEST_METHOD"] == "GET") {
	// pega o id do url vindos via GET
	$id = $_GET['id'];
	if (empty($id)) {
		header('Location:  404.php');
	} else {
		$sql = "
		SELECT * FROM produto WHERE id=$id;
		";
		$resultado = mysqli_query($con, $sql);

		$produto = [];
		while ($tupla = mysqli_fetch_assoc($resultado)) {
			$produto[] = $tupla;
		}
	}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description"
		content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title dado em php-->
	<title>Nome do produto</title>

	<!-- favicon -->
	<link rel="shortcut icon" type="image/png" href="assets/img/mw_definitiva.png">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
	<!-- bootstrap -->
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<!-- owl carousel -->
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<!-- magnific popup -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- animate css -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- mean menu css -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- main style -->
	<link rel="stylesheet" href="assets/css/main.css">
	<!-- responsive -->
	<link rel="stylesheet" href="assets/css/responsive.css">

</head>

<body>

	<!--PreLoader-->
	<div class="loader">
		<div class="loader-inner">
			<div class="circle"></div>
		</div>
	</div>
	<!--PreLoader Ends-->

	<!-- header -->
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="index.php">
								<img src="assets/img/company-logos/logomarca.png" alt="logo_makeawish">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li><a href="index.php">Página inicial</a>
								</li>
								<li><a href="sobre_a_marca.php">Sobre a marca</a></li>
								<li class="current-list-item">Compras</li>
								<li>
									<div class="login-container">
										<a class="shopping-cart" href="cart.php"><i
												class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i
												class="fas fa-search"></i></a>
										<a href="login.php">Login</a>
										<a href="cadastro.php" class="cadastre-se">Cadastre-se</a>
										<i class="fa-solid fa-user" style="font-size: larger; color: white;"></i>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->

	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar d-flex justify-content-center align-items-center">
						<div class="search-bar-tablecell ">
							<input id="bucador" type="text" placeholder="Busque por...">
						</div>
						<div class="search-bar-tablecell"><button type="submit">Procurar<i
									class="fas fa-search"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search arewa -->


	<!-- single product -->
	<div class="single-product" style="background-color: #28164d; padding: 150px 0 120px 0;">
		<div class="container">
			<div class="row">
				<div class="col-md-5">
					<div class="single-product-img">
						<?php
						echo "<img src='$produto[link]' alt=''>"; ?>
					</div>
				</div>
				<div class="col-md-7">
					<div class="single-product-content">

						<?php

						echo "
						<h3>{$produto['nome']}</h3>
						<p class='single-product-pricing'><span>Por unidade:</span> {$produto['preco']}
						<span>{$produto['descricao']}</span><br>"; ?><!--descrição do produto-->
						</p>
						<!--Quer manter isso aqui? é o formulário que aparece na página<div class="single-product-form">
							<form action="index.php">
								<input type="number" placeholder="0">
							</form>-->
						<a href="cart.php" class="boxed-btn"><i class="fas fa-shopping-cart"></i> Adicionar ao
							carrinho</a><!--Add ao carrinho só se tiver logado, se não tiver, redirecionar para a página de login, usa-se js-->
						<a href="compra-finalizada.php" class="boxed-btn">Finalizar
							compra</a><!--Finaliza compra  só se tiver logado, se não tiver, redirecionar para a página de login, usa-se js-->
						<p style="color:white; margin-top: 25px;"><strong>Categorias: </strong></p><!--Aqui, a gente pode
							 incrementar os produtos e colocar nessas tais categorias,
							 facilitaria até na hora do filtro de produtos da página compras.php-->
						<p style="color: white; margin-bottom: 65px;"><strong>Avaliações:<!--Aqui, acho justo colocar um php, se tu achar a idéia da hora, 
								fazendo uma média aritmética das estrelas, e emitindo na 
								 página a qtd de estelas q foi na média da avaliação,
								  isso na hipóstese de se vc querer q tenha avaliação do usuário-->
							</strong></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<!-- end single product -->

	<!-- more products -->
	<div class="more-products" style="background-color: #440c64;">
		<div class="container">
			<div class="row" style="padding: 50px 0 0 0;">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3 class="subtitle" style="color: white;">Produtos Recomendados</h3>

					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<h2 class="compras">MakeAFoundation</h2>
						<div class="product-image">
							<a href="single-product.php"></a><img src="assets/img/products/product-img-1.jpg" alt="">
						</div>

						<span style="color:#5E17EB; font-weight: 50;">Por unidade</span><br>
						<p class="product-price">R$75,00</p>
						<a href="single-product.php" class="boxed-btn">Conferir</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<h2 class="compras">MakeAFoundation</h2>
						<div class="product-image">
							<a href="single-product.php"></a><img src="assets/img/products/product-img-1.jpg" alt="">
						</div>

						<span style="color:#5E17EB; font-weight: 50;">Por unidade</span><br>
						<p class="product-price">R$75,00</p>
						<a href="single-product.php" class="boxed-btn">Conferir</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<h2 class="compras">MakeAFoundation</h2>
						<div class="product-image">
							<a href="single-product.php"></a><img src="assets/img/products/product-img-1.jpg" alt="">
						</div>

						<span style="color:#5E17EB; font-weight: 50;">Por unidade</span><br>
						<p class="product-price">R$75,00</p>
						<a href="single-product.php" class="boxed-btn">Conferir</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<!-- end more products -->

	<!-- logo carouse
	<div class="logo-carousel-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="logo-carousel-inner">
						<div class="single-logo-item">
							<img src="assets/img/company-logos/1.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/2.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/3.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/4.png" alt="">
						</div>
						<div class="single-logo-item">
							<img src="assets/img/company-logos/5.png" alt="">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	 end logo carousel -->


	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div>
				<div class="col-lg-6 col-md-12" style="color:#C867E6;">
					<p style="color:#C867E6; font-weight: bold;">Copyrights &copy; 2019 - <a
							href="https://imransdesign.com/" style="color: #5E17EB;">Imran Hossain</a>, All
						Rights
						Reserved.</p>
				</div>

			</div>
		</div>
	</div>

	<!-- end copyright -->

	<!-- jquery -->
	<script src="assets/js/jquery-1.11.3.min.js"></script>
	<!-- bootstrap -->
	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<!-- count down -->
	<script src="assets/js/jquery.countdown.js"></script>
	<!-- isotope -->
	<script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
	<!-- waypoints -->
	<script src="assets/js/waypoints.js"></script>
	<!-- owl carousel -->
	<script src="assets/js/owl.carousel.min.js"></script>
	<!-- magnific popup -->
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<!-- mean menu -->
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<!-- sticker js -->
	<script src="assets/js/sticker.js"></script>
	<!-- main js -->
	<script src="assets/js/main.js"></script>

</body>

</html>