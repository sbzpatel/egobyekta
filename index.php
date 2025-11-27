<?php require('admin/libs/library_fnc.php'); ?>
<!DOCTYPE html>

<html class="home-landing">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="Photographer - Responsive HTML5 Template">
		<meta name="keywords" content="blog, gallery, photography, html5, portfolio">
		<meta name="author" content="Pixelwars">
		
		<title> EGO by Ekta </title>
		
		<!-- FAV and TOUCH ICONS -->
		<link rel="shortcut icon" href="images/ico/favicon.ico">
		<link rel="apple-touch-icon" href="images/ico/apple-touch-icon.png"/>
		
		<!-- FONTS -->
		<link rel="stylesheet" type="text/css" href="css/fonts/montserrat/montserrat.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:400,400italic,700,700italic' rel='stylesheet' type='text/css'>
		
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
	</head>

	<body>
		<div id="page" class="hfeed site">
			<div id="main" class="site-main">
				<div id="primary" class="content-area">
					<div id="content" class="site-content" role="main">
						<div class="layout-full">
							<div class="home-wrap">
								<div class="ri-grid ri-grid-loading" data-animation="random" data-interval="1600" data-max-step="3">
									<ul>
										<?php
											$sql = "select * from gallery where maincat_id='10' and block='unblock' order by sorting_no asc";
											
											$result = mysql_query($sql);
											while($rows = mysql_fetch_assoc($result))
											{	
												$id=$rows['id'];
												
												$maincat_id=$rows['maincat_id'];
												$sql1 = "select * from main_category where id='$maincat_id'";
												$result1 = mysql_query($sql1);
												$fetch = mysql_fetch_assoc($result1);										
												$cat_name=$fetch['cat_name'];	
												
												$image=$rows['image'];										
												$block=$rows['block'];
										?>
										<li><a href="#"><img src="assets/<?php echo $image; ?>" alt="image"/></a></li>
										<?php
											}
										?>
										<?php
											$sql = "select * from gallery where maincat_id='10' and block='unblock' order by sorting_no asc";
											
											$result = mysql_query($sql);
											while($rows = mysql_fetch_assoc($result))
											{	
												$id=$rows['id'];
												
												$maincat_id=$rows['maincat_id'];
												$sql1 = "select * from main_category where id='$maincat_id'";
												$result1 = mysql_query($sql1);
												$fetch = mysql_fetch_assoc($result1);										
												$cat_name=$fetch['cat_name'];	
												
												$image=$rows['image'];										
												$block=$rows['block'];
										?>
										<li><a href="#"><img src="assets/<?php echo $image; ?>" alt="image"/></a></li>
										<?php
											}
										?>
									</ul>
								</div>
								
								<div class="intro">
									<h2>	
										ego by ekta<br>
										I design
										<span class="rotate-words" data-interval="3000">
											<span>moments.</span>
											<span>happiness.</span>
											<span>emotions.</span>
											<span>impression.</span>
											<span>beauty.</span>
										</span>
									</h2>
									
									<a href="home.php" class="button">Discover</a>
									
									<ul class="social" style="margin-top:55px;">
										<li><a class="facebook" href="#"></a></li>
										<li><a class="instagram" href="#"></a></li>
										<li><a class="youtube" href="#"></a></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>



<!-- SCRIPTS -->
<script src="js/fastclick.js"></script>
<script src="js/jquery.fitvids.js"></script>
<script src="js/jquery.validate.min.js"></script>
<script src="js/jquery.uniform/jquery.uniform.min.js"></script>
<script src="js/imagesloaded.pkgd.min.js"></script>
<script src="js/jquery.fluidbox/jquery.fluidbox.min.js"></script>
<script src="js/owl-carousel/owl.carousel.min.js"></script>
<script src="js/socialstream.jquery.js"></script>
<script src="js/jquery.collagePlus/jquery.collagePlus.min.js"></script>
<script src="js/photo-swipe/photoswipe.min.js"></script>
<script src="js/photo-swipe/photoswipe-ui-default.min.js"></script>
<script src="js/photo-swipe/photoswipe-run.js"></script>
<script src="js/jquery.gridrotator.js"></script>
<script src="js/slippry/slippry.min.js"></script>
<script src="js/jquery.magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="js/masonry.pkgd.min.js"></script>
<script src="js/view.min.js?auto"></script>
<script src="js/main.js"></script>
