<?php
include 'conecta.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description"
		content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title -->
	<title>Compras</title>

	<!-- favicon -->
	<link rel="icon" type="image/png" href="assets/img/mw_definitiva.png">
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
	<!-- end search area 	
											-->

	<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
		<div class="carousel-inner">
			<div class="carousel-item active">
				<img src="assets/img/hero-bg-shop.png" alt="d-block w-100" alt="hero-1">
				<div class="hero-text-carousel">
					<p class="subtitle">SEU <br> MAIOR DESEJO:</p>
					<h1 style="color: #5E17EB;">Promoção <br> inaugural <br>
						<span class="brasika" style="color:#5E17EB;">50% OFF!!</span>
					</h1><!--Não tá responsivo em display de tablet-->
				</div>

			</div>
			<div class="carousel-item">
				<img src="assets/img/hero-bg-shop2.png" class="d-block w-100" alt="hero-1">
				<div class="hero-text-carousel" style="left: 800px;">
					<p class="subtitle" style="color: white;">MÁXIMA<br>QUALIDADE</p>
					<h1 style="color: #CB6BE9;">Você <br> <span class="brasika" style="color:#CB6BE9;"> esbanja
							beleza</span> <br>conosco!<br><!--Não tá responsivo em display de tablet-->
					</h1>
				</div>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>
		<script>
			var myCarousel = document.querySelector('#carouselExampleSlidesOnly');
			var carousel = new bootstrap.Carousel(myCarousel, {
				ride: 'carousel'

			});
		</script>

		<!-- products -->
		<div class="product-section " style="background-color:#100813;">
			<div class="container">
				<div class="row">
					<div class="col-md-12 mt-5 mb-150" style="background-color: #100813;">
						<div class="product-filters">
							<ul>
								<li class="active" data-filter="*">Todos os produtos</li>
								<li data-filter=".strawberry">Base</li>
								<li data-filter=".corretivo">Corretivo</li>
								<li data-filter=".iluminador">Iluminador</li>
								<li data-filter=".gloss">Gloss</li>
								<li data-filter=".batom">Batom</li>
								<li data-filter=".delineadores">Delineador</li>
								<li data-filter=".sombra">Sombra para os olhos</li>

							</ul>
						</div>
					</div>
				</div>

				<div class="row product-lists">
					<?php
					include 'conecta.php';

					$sql = "SELECT * FROM produto";
					$resultado = mysqli_query($con, $sql);

					$tuplas = [];
					while ($tupla = mysqli_fetch_assoc($resultado)) {
						$tuplas[] = $tupla;
					}

					foreach ($tuplas as $tupla) {


						echo "
							<div class='col-lg-4 col-md-6 text-center'>
								<div class='single-product-item'>
									<h2 class='compras'>{$tupla['nome']}</h2>
									<div class='product-image'>
											<img src='{$tupla['link']}' alt=''>
									</div>
									<span style='color:#5E17EB; font-weight: 50;'>Por unidade</span><br>
									<p class='product-price'>{$tupla['preco']}</p>
									<a href='single-product.php?id={$tupla['id']}' class='boxed-btn'>Comprar</a>
								</div>
        					</div>";
					}

					?>

				</div>

				<!--	<div class="row">
				<div class="col-lg-12 text-center">
					<div class="pagination-wrap">
						<ul>
							<li><a href="#">Prev</a></li>
							<li><a href="#">1</a></li>
							<li><a class="active" href="#">2</a></li>
							<li><a href="#">3</a></li>
							<li><a href="#">Next</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>-->
				<!-- end products -->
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