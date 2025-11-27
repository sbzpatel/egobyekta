<?php 
	
	include("header.php"); 
	
	$v_id = $_GET['v_id'];
	
	$sql1 = "select * from videos_categories where id='$v_id'";
	$result1 = mysql_query($sql1);
	$fetch = mysql_fetch_assoc($result1);										
	$cat_name = $fetch['cat_name'];	

?>
        
	<div id="main" class="site-main">
		<div id="primary" class="content-area">
			<div id="content" class="site-content" role="main">
				<div class="layout-full">
					<div class="intro">
						<h1 class="entity-title" style="color:#901e78; font-weight:bold;">	  
						   Watch How We Do
						</h1>
						</div>
						
						<br><br>
						<!--p style="text-align:center;font-size:19px;">We create the best to transform a normal one into something unique.</p-->
						
						<div class="row">
						<?php
							$sql = "select * from videolink where vcat_id ='$v_id' and block='unblock' order by id asc";
							$result = mysql_query($sql);
							while($rows = mysql_fetch_assoc($result))
							{	
								$id=$rows['id'];									
								$video_link=$rows['video_link'];									
								$block=$rows['block'];
						?>
							<div class="col-md-4">
								<iframe src="<?php echo $video_link; ?>" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
							</div>
						<?php
							}
						?>	
						</div>
					  
				</div>
			</div>
		</div>
	</div>
		
<?php include("footer.php"); ?>
