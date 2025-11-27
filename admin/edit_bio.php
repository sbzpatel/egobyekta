<?php
session_start();
include_once('header.php') ;

$username=$_SESSION['user_name'];
 if(isset($_SESSION['user_name'])=='')
{
  header('Location:index.php');
	exit();

}

$bio_id = $_GET['bio_id'];
 ?>
			
				
			<!-- Main Content -->
			<div class="page-wrapper">
				<div class="container-fluid">
					
					<!-- Title -->
					<div class="row heading-bg">
						<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
						  <h5 class="txt-dark">Bio</h5>
						</div>
						<!-- Breadcrumb -->
						<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
						  <ol class="breadcrumb">
							<li><a href="index.html">Dashboard</a></li>
							<li><a href="#"><span>form</span></a></li>
							<li class="active"><span>Bio</span></li>
						  </ol>
						</div>
						<!-- /Breadcrumb -->
					</div>
					<!-- /Title -->
					
					<!-- Row -->
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Bio</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form action="update_bio.php" method="post" enctype="multipart/form-data">
											<?php											
												$sql = "select * from vta_bio where id='$bio_id'";
												$result = mysql_query($sql);
												while($rows = mysql_fetch_assoc($result))
												{	
													$id=$rows['id'];											
													$description=$rows['description'];										
													$bio_image=$rows['bio_image'];
													$block=$rows['block'];
												}	
												?>												
												<div class="form-group">
													<label class="control-label mb-10 text-left">Description</label>
													<input type="hidden" name="bio_id" class="form-control" value="<?php echo $bio_id; ?>">
													<textarea class="form-control ckeditor" name="description" rows="5"><?php echo $description; ?></textarea>
												</div>
												
												
												<!-- get the topimage value from database to file upload-->
												<div class="form-group">
													<label class="control-label mb-10 text-left">Bio Image upload</label><br>
													<img src="../assest/bio_img/<?php echo $bio_image;?>" style="width:80px; height:80px;" /> 
													<input type="hidden" name="modify"  value="0" id="modify" />
													<span  id="hide_img" style="display:none;">
														<div class="col-md-6 col-sm-6">
															<input type="file" id="exampleInputFile2" name="bio_image"> 
															<a onclick="close_img()" class="finish btn btn-info btn-extend" > Cancel</a>
														</div> 
													</span>
												
													<span  id="show_img">                        													
														<div class="col-md-6 col-sm-6">                     
															<input  class="form-control" name="bio_image"  type="text"  value="<?php echo $bio_image; ?>" />
															<a onclick="open_img()" class="finish btn btn-info btn-extend" > Edit</a>
														</div>
													</span>
												</div>
												
											
												<input type="submit" class="btn btn-success btn-anim pull-right" name="submit" value="submit">
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- /Row -->
					
				</div>
				
	<?php include('footer.php'); ?>
	
	<!-- for ck editor -->
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<!-- end -->
	
	<script type="text/javascript">
   
     function open_img()
	{
		$('#show_img').css('display','none');
		$('#hide_img').css('display','');
		document.getElementById('modify').value=1;
		
	}

	function close_img()
	{
		$('#show_img').css('display','');
		$('#hide_img').css('display','none');
		document.getElementById('modify').value=0;
		
	}

   
   </script>