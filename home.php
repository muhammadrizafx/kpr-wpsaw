<?php
session_start();
if($_SESSION['status']==''){
	header("location:index.php");
}
	?>
<!DOCTYPE HTML>
<!-- Website Template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Paint Republic Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
	<div id="header">
		<div>
			<a href="home.php" class="logo"><img src="images/logo.png" alt=""></a>
			<ul>
				<li class="selected">
					<a href="home.php">home</a>
				</li>
				<li>
					<a href="library.php">Ranking</a>
				</li>
			
						<li>
					<a href="about.php">about us</a>
				</li>
				<li>
					<a href="contact.php">contact us</a>
				</li>
                <li>
					<a href="logout.php">Logout</a>
				</li>
			</ul>
		</div>
	</div>
	<div id="body">
		<div class="header">
			<img src="images/colors.jpg" alt="">
		</div>
		<div class="body">
			<h1>Rumah</h1>
			<p>
				Rumah merupakan kebutuhan utama bagi manusia karena sebagai tempat untuk menetap dan melangsungkan kehidupan. Memiliki rumah tentu bukan perkara mudah karena butuh biaya yang sangat besar untuk itu. Besarnya modal tersebut membuat masyarakat saat ini mengambil jalan singkat dan praktis yaitu dengan memilih kredit rumah bersubsidi separuh maupun penuh. Hanya dengan modal 20 juta rumah subsudi ini sudah bisa ditempatin. Namun demikian perkara rumah tidak hanya sekedar punya rumah, tetapi juga pertimbangan ukuran, luas, model, besarnya sisa tanah, dan lokasi menjadi hal yang sangat menentukan dalam pemilihan. Saat ini tipe rumah subsidi terdiri dari tipe 36, 45, dan 54. Ketiga tipe tersebut memiliki subsudi dari pemerintah sehingga terjangkau oleh banyak kalangan masyarakat</p>
			<p>
			
			</p>
		</div>

	</div>
    <?php 
	include "footer.php";
	?>