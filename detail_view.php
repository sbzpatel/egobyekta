<?php 
	include("header.php"); 
	
	$l_id = $_GET['l_id'];
	$next_id = $l_id + 1;
	$previous_id = $l_id - 1;
	
	$sql1 = "select * from main_category where id='$l_id'";
	$result1 = mysql_query($sql1);
	$fetch = mysql_fetch_assoc($result1);										
	$cat_name = $fetch['cat_name'];	
?>
        
	<div id="main" class="site-main">
		<div id="primary" class="content-area">
			<div id="content" class="site-content" role="main">
				<div class="layout-full">
					<div class="gallery-single">
						<header class="entry-header">
							<h1 class="entry-title" style="color:#901e78;font-weight:bold;"><?php echo $cat_name; ?></h1>
						</header>
						
						<div class="media-grid-wrap">
							<div class="pw-gallery pw-collage pw-collage-loading" data-gallery-style="minimal" data-share="true" data-fullscreen="true" data-bg-opacity="0.95" data-row-width="350" data-mobile-row-height="300" data-effect="effect-4">
								<?php
									$sql = "select * from gallery where maincat_id='$l_id' and block='unblock' order by sorting_no asc";
									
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
	
								<a href="assets/<?php echo $image; ?>" data-size="2000x2000" data-med="assets/<?php echo $image; ?>" data-med-size="960x960" data-attachment-page="image.jpg">
								  <img src="assets/<?php echo $image; ?>" />
								  <!--figure>Portrait of a young man, studio shooting.</figure-->
								</a>
								<?php
									}
								?>
								
							</div>
							
						</div> 
						
						<nav class="nav-single row">
							<div class="nav-previous col-xs-6">
								<h4>PREVIOUS</h4>
								<a href="detail_view.php?l_id=<?php echo $previous_id; ?>" rel="prev">
								<?php
									$sql1 = "select * from main_category where id='$previous_id'";
									$result1 = mysql_query($sql1);
									$fetch = mysql_fetch_assoc($result1);	
									$previous_cat_name = $fetch['cat_name'];
								?>
								<?php if($previous_cat_name == '') {} else {  ?><span class="meta-nav">←</span>  <?php } echo $previous_cat_name; ?>
								 </a>
							</div>
							
							<div class="nav-next col-xs-6">
								<h4>NEXT</h4>
								<a href="detail_view.php?l_id=<?php echo $next_id; ?>" rel="next"> <?php
									$sql1 = "select * from main_category where id='$next_id'";
									$result1 = mysql_query($sql1);
									$fetch = mysql_fetch_assoc($result1);	
								?>
									<?php echo $next_cat_name = $fetch['cat_name'];	?>
								<?php if($next_cat_name == '') {} else {  ?><span class="meta-nav">→</span> <?php } ?> </a>
							</div>
						</nav>
					</div>
					<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
						<div class="pswp__bg"></div>
						<div class="pswp__scroll-wrap">
						  <div class="pswp__container">
							<div class="pswp__item"></div>
							<div class="pswp__item"></div>
							<div class="pswp__item"></div>
						  </div>
						  <div class="pswp__ui pswp__ui--hidden">
							<div class="pswp__top-bar">
								<div class="pswp__counter"></div>
								<button class="pswp__button pswp__button--close" title="Close (Esc)"></button>
								<button class="pswp__button pswp__button--share" title="Share"></button>
								<button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>
								<button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
								<div class="pswp__preloader">
									<div class="pswp__preloader__icn">
									  <div class="pswp__preloader__cut">
										<div class="pswp__preloader__donut"></div>
									  </div>
									</div>
								</div>
							</div>
							<div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
								<div class="pswp__share-tooltip"></div>
							</div>
							<button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button>
							<button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)"></button>
							<div class="pswp__caption">
							  <div class="pswp__caption__center">
							  </div>
							</div>
						  </div>
						</div>
					</div>  
				</div>
			</div>
		</div>
	</div>
		
<?php include("footer.php"); ?>
