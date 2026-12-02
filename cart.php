<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description"
		content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title -->
	<title>Carrinho de Compras</title>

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
	<!-- cart -->
	<div class="cart-section" style="background-color: #440C64; padding-top: 110px; padding-bottom: 30px;">
		<div class="container">
			<h1 style="color: white;">Seu <span class="brasika" style="color: #f77bc7;">carrinho de compras <i
						class="fa-duotone fa-solid fa-cart-shopping"></i></span></h1>
			<div class="row">
				<div class="col-lg-8 col-md-12">

					<div class="cart-table-wrap">
						<table class="cart-table">
							<thead class="cart-table-head">
								<tr class="table-head-row">
									<th class="product-remove"></th>
									<th class="product-image"></th>
									<th class="product-name">Nome</th>
									<th class="product-price">Preço unitário </th>
									<th class="product-quantity">Quantidade</th>
									<th class="product-total"></th>
								</tr>
							</thead>
							<tbody>
								<tr class="table-body-row">
									<td class="product-remove"><a href="#"><i class="fa-solid fa-xmark fa-xl"></i></a>
									</td>
									<td class="product-image"><img src="assets/img/products/product-img-1.jpg" alt="">
									</td>
									<td class="product-name">Strawberry</td>
									<td class="product-price">$85</td>
									<td class="product-quantity"><input type="number" placeholder="0"></td>
									<td class="product-total"><label><input type="checkbox"> <span
												class="custom-checkbox"></span></label></td>
								</tr>
								<!--Na versão mobile, a responsividade faz a tabela ficar em scroll-x-->

								<tr class="table-body-row">
									<td class="product-remove"><a href="#"><i class="fa-solid fa-xmark fa-xl"></i></a>
									</td>
									<td class="product-image"><img src="assets/img/products/product-img-2.jpg" alt="">
									</td>
									<td class="product-name">Berry</td>
									<td class="product-price">$70</td>
									<td class="product-quantity"><input type="number" placeholder="0"></td>
									<td class="product-total"><label><input type="checkbox" class="check-inp"> <span
												class="custom-checkbox"></span></label></td>
								</tr>
								<tr class="table-body-row">
									<td class="product-remove"><a href="#"><i class="fa-solid fa-xmark fa-xl"></i></a>
									</td>
									<td class="product-image"><img src="assets/img/products/product-img-3.jpg" alt="">
									</td>
									<td class="product-name">Lemon</td>
									<td class="product-price">$35</td>
									<td class="product-quantity"><input type="number" placeholder="0"></td>
									<td class="product-total"><label><input type="checkbox" class="check-inp"> <span
												class="custom-checkbox"></span></label></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="total-section">
						<table class="total-table">
							<thead class="total-table-head">
								<tr class="table-total-row">
									<th></th>
									<th>Preços</th>
								</tr>
							</thead>
							<tbody>
								<tr class="total-data">
									<td><strong>Subtotal: </strong></td>
									<td>$500</td>
								</tr>
								<tr class="total-data">
									<td><strong>Frete: </strong></td>
									<td>$45</td>
								</tr>
								<tr class="total-data">
									<td><strong>Total: </strong></td>
									<td>$545</td>
								</tr>
							</tbody>
						</table>
						<div class="cart-buttons">
							<a href="compras.php" class="boxed-btn">Retorne</a>
							<!--<a href="cart.php" class="boxed-btn">Update Cart</a> Carrinho atualiando por conta própria, né?-->
							<a href="compra-finalizada.php" class="boxed-btn black">Finalizar compra</a>
						</div>
					</div>

					<div class="coupon-section">
						<h3>Cupom de desconto</h3>
						<div class="coupon-form-wrap">
							<form action="index.php">
								<p><input type="text" placeholder="Insira o código do cupom"></p>
								<p><input class="boxed-btn" type="submit" value="Confirme o código"></p>
							</form>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<!-- end cart -->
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