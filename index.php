<!doctype html>
<html lang="pt">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>SMAS - Menu Interno</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
	<link rel="stylesheet" href="convidadovisu.css">
	<link rel="icon" type="image/x-icon" href="logo.ico">
</head>

<body>
	<!--start wrapper-->
	<div id="wrapper">
		<!--start body-->
		<div id="body">
			<!--start header-->
			<div id="banner">
				<div id="telefonista">
					<h5>Página Inicial</h5>
				</div>
				<div id="imagemsmas">
					<img src="logosmas.png" alt="" width="300" height="150">
				</div>
				<ul id="topnav"><!-- menu -->
				<li><a class="active">Página Inicial</a></li>
					<li><a href="http://192.168.30.56/telf">Lista Telefónica</a></li>
					<li><a href="http://192.168.30.56/intra">Intranet</a></li>
					<li><a href="http://192.168.30.56/arquivo">Arquivo</a></li>
					<li><a href="http://192.168.30.63/reservas">Bar</a></li>
					<li><a href="http://192.168.30.56/block">Menu Link</a></li>
				</ul>
				<!-- end menu -->
			</div><!--end of banner-->

			<!--start containter-->
			<div id="container">
				<!--start content-->
				<div id="content">
					<p></p>
					<iframe 
    					src="editor.php" 
    					style="width:100%; height:700px; border:none;">
					</iframe>
				</div>
				<!--end of container-->
			</div>
			<!--end of body-->
			<!--start footer-->
			<div id="footer">
				  <span class="left">© <script>document.write(new Date().getFullYear())</script> SMAS - Todos os direitos reservados</span>

			</div>
			<!--end of footer-->
		</div>
		<!--end of wrapper-->
</body>

</html>