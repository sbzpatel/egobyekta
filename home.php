<?php 
	include("header.php"); 
	
	$sql1 = "select * from main_category";
	$result1 = mysql_query($sql1);
	$fetch = mysql_fetch_assoc($result1);

	
	
?>

	<div id="main" class="site-main">
		<div id="primary" class="content-area">
			<div id="content" class="site-content" role="main">
				<div class="layout-full">
					<article class="page type-page hentry">
						<div class="entry-content">					
							<div class="intro">
								<h1 class="entity-title" style="color:#901e78;font-weight:bold;">	  
									Portfolio
								</h1>
							</div>
							
							<p style="text-align:center; font-size:19px;">Latest Creative Showcase by Egobyekta</p>
							
							<div class="media-grid-wrap"> 
								<div class="gallery-grid"> 
									<div class="masonry-item">
										<figure> 
											<img src="images/album/blouses.jpg" alt="Blouses">
											<figcaption>
												<h2 style="text-transformation:capitalize">Lehengas</h2>
												<p>Whatever your body shape, there is a Lehenga that will make you look your shining best.</p>
												<a href="detail_view.php?l_id=1"></a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/kurtis.jpg" alt="Kurtis">
											<figcaption>
												<h2 style="text-transformation:capitalize">Kurtas & Tunics</h2>
												<p>Simplicity is the ultimate sophistication.</p>
												<a href="detail_view.php?l_id=2">View more</a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/gowns.jpg" alt="Gowns">
											<figcaption>
												<h2 style="text-transformation:capitalize">Gowns</h2>
												<p>When a swinging sin is to be committed there is nothing like a gown to cover it.</p>
												<a href="detail_view.php?l_id=3">View more</a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/lehengas.jpg" alt="saree">
											<figcaption>
												<h2 style="text-transformation:capitalize">Saree & Blouses</h2>
												<p>Add an extra oompt to your personality with Designer Sarees.</p>
												<a href="detail_view.php?l_id=4">View more</a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/indowestern.jpg" alt="gallery-post">
											<figcaption>
												<h2 style="text-transformation:capitalize">Indo-Western</h2>
												<p>Now it's indeed easy to create a new outfit for weddings & parties with dress code, especially if you wanna make it a statement.</p>
												<a href="detail_view.php?l_id=5">View more</a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/dresses.jpg" alt="Dresses">
											<figcaption>
												<h2>Dresses</h2>
												<p>Your dresses should be tight enough to show that you are a woman and loose enough to show you are a lady</p>
												<a href="detail_view.php?l_id=6">View more</a>
											</figcaption>
										</figure>
									</div>
								</div>
							</div>
						</div>
						
						<br>
						
						<div class="entry-content">	
							<div class="intro">
								 <h1 class="entity-title" style="color:#901e78;font-weight:bold;">	  
									   Styling
								  </h1>
							</div>
						
							<p style="text-align:center; font-size:19px;">Digital Product Design, Website and UI/UX Design</p>
						
							<div class="media-grid-wrap"> 
								<div class="gallery-grid"> 
									<div class="masonry-item">
										<figure> 
											<img src="images/album/commercial.jpg" alt="gallery-post"/>
											<figcaption>
												<h2 style="text-transformation:capitalize">Commercials</h2>
												<!--p>Whatever your body shape, there is a Lehenga that will make you look your shining best.</p-->
												<a href="http://localhost/egobyekta/video_view.php?v_id=3"></a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/prints.jpg" alt="gallery-post"/>
											<figcaption>
												<h2 style="text-transformation:capitalize">Prints</h2>
												<!--p>Simplicity is the ultimate sophistication.</p-->
												<a href="http://localhost/egobyekta/detail_view.php?l_id=8">View more</a>
											</figcaption>
										</figure>
									</div>
									<div class="masonry-item">
										<figure> 
											<img src="images/album/product_shoot.jpg" alt="gallery-post"/>
											<figcaption>
												<h2 style="text-transformation:capitalize">Product Shoot</h2>
												<!--p>When a swinging sin is to be committed there is nothing like a gown to cover it.</p-->
												<a href="http://localhost/egobyekta/detail_view.php?l_id=9">View more</a>
											</figcaption>
										</figure>
									</div>
								</div>
							</div>
						</div>
						
						<!--br>
						
						<div class="entry-content">
							<div class="intro">
								<h1 class="entity-title" style="color:#901e78; font-weight:bold;">	  
								   How We Do
								</h1>
							</div>
							
							<p style="text-align:center;font-size:19px;">We create the best to transform a normal one into something unique.</p>
							
							<br><br>
							
							<div class="row">
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/-jybhdUx1B0" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
								
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/WPuUyyt9JzQ" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
								
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/C9o1oayRkMA" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
								
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/Qz8g3ZHn_x0" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
								
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/08BXSwlrifw" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
								
								<div class="col-md-4">
									<iframe src="https://www.youtube.com/embed/iEsR6fApijA" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
								</div>
							</div>
						</div-->
					</article>
				</div>
			</div>
		</div>
	</div>
		
<?php include("footer.php"); ?>
