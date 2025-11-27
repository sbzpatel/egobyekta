<?php require('admin/libs/library_fnc.php'); ?>

<!DOCTYPE html>

<html class="">
	<head>

		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="Photographer - Responsive HTML5 Template">
		<meta name="keywords" content="blog, gallery, photography, html5, portfolio">
		<meta name="author" content="Pixelwars">
		
		<title> EGO by Ekta </title>
		
		<!-- FAV and TOUCH ICONS -->
		<link rel="shortcut icon" href="images/user1.png" />
		<link rel="apple-touch-icon" href="images/user1.png" />
		
		<!-- FONTS -->
		<link rel="stylesheet" type="text/css" href="css/fonts/montserrat/montserrat.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:400,400italic,700,700italic' rel='stylesheet' type='text/css'>
		<link href='https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css' rel='stylesheet' type='text/css'>
		
		<!-- STYLES -->
		<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="css/fonts/fontello/css/fontello.css">
		<link rel="stylesheet" type="text/css" href="js/jquery.uniform/uniform.default.css">
		<link rel="stylesheet" type="text/css" href="js/jquery.fluidbox/fluidbox.css">
		<link rel="stylesheet" type="text/css" href="js/owl-carousel/owl.carousel.css">
		<link rel="stylesheet" type="text/css" href="js/photo-swipe/photoswipe.css">
		<link rel="stylesheet" type="text/css" href="js/photo-swipe/default-skin/default-skin.css">
		<link rel="stylesheet" type="text/css" href="js/jquery.magnific-popup/magnific-popup.css">
		<link rel="stylesheet" type="text/css" href="js/slippry/slippry.css">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" type="text/css" href="css/main.css">
		<link rel="stylesheet" type="text/css" href="css/768.css">
		<link rel="stylesheet" type="text/css" href="css/992.css">
		
		<!-- INITIAL SCRIPTS -->
		<script src="js/jquery-1.11.2.min.js"></script>
		<script src="js/jquery-migrate-1.2.1.min.js"></script>
		<script src="js/modernizr.min.js"></script>
		
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	</head>

	<body>
		<div id="page" class="hfeed site">
			<header id="masthead" class="site-header" role="banner">
				<nav id="primary-navigation" class="site-navigation primary-navigation" role="navigation">
					<a class="menu-toggle"><span class="lines"></span></a>
					<div class="col-md-3">
						<h1 class="site-title">
							<a href="index.php" rel="home">
								<img src="images/site/logo.png" alt="logo" style="height:80px; width:auto;">
							</a>
						</h1>
					</div>
					<div class="col-md-6 nav-menu">
						<ul>
							<li><a href="home.php"> HOME </a></li>
							<li><a href="about.php"> ABOUT </a></li>
							<li><a href="#"> PORTFOLIO </a>
								<ul>
									<?php
									$sql = "select * from main_category where block = 'unblock' limit 0,6";
									$query = mysql_query($sql);
									while($row = mysql_fetch_array($query))
									{
										$id=$row['id'];
										$cat_name=$row['cat_name'];
									?>
									<li><a href="detail_view.php?l_id=<?php echo $id;?>"><?php echo $cat_name;?></a></li>
									<?php 
									} 
									?>
								</ul>
							</li>
							<li><a href="#"> STYLING </a>
								<ul>
									<?php
									$sql = "select * from videos_categories where block = 'unblock'";
									$query = mysql_query($sql);
									while($row = mysql_fetch_array($query))
									{
										$id=$row['id'];
										$vcat_name=$row['vcat_name'];
									?>
									<li><a href="video_view.php?v_id=<?php echo $id;?>"><?php echo $vcat_name;?></a></li>
									<?php 
									} 
									$sql = "select * from main_category where block = 'unblock' limit 6,3";
									$query = mysql_query($sql);
									while($row = mysql_fetch_array($query))
									{
										$id=$row['id'];
										$cat_name=$row['cat_name'];
									?>
									<li><a href="detail_view.php?l_id=<?php echo $id;?>"><?php echo $cat_name;?></a></li>
									<?php 
									}
									
									?>
								</ul>
							</li>
							<li><a href="blog.php">BLOG</a></li>
							<li><a href="contact.php">CONTACT</a></li>
						</ul>
					</div>
				</nav>
			</header>
			
			<div class="hidden-xs"><br><br><br></div>