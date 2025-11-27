<?php
session_start();
include_once('header.php') ;

$username=$_SESSION['user_name'];
 if(isset($_SESSION['user_name'])=='')
{
  header('Location:index.php');
	exit();

}

$video_id = $_GET['video_id'];
 ?>
			
				
			<!-- Main Content -->
			<div class="page-wrapper">
				<div class="container-fluid">
					
					<!-- Title -->
					<div class="row heading-bg">
						<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
						  <h5 class="txt-dark">Edit Video</h5>
						</div>
						<!-- Breadcrumb -->
						<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
						  <ol class="breadcrumb">
							<li><a href="index.html">Dashboard</a></li>
							<li><a href="#"><span>form</span></a></li>
							<li class="active"><span>Edit Video</span></li>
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
										<h6 class="panel-title txt-dark">Edit Video</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form action="update_video.php" method="post">
												<?php										
												$sql = "select * from videolink where id = '$video_id'";
												$result = mysql_query($sql);
												while($rows = mysql_fetch_assoc($result))
												{	
													$id=$rows['id'];
											
													$vcat_id=$rows['vcat_id'];
													$sql1 = "select * from videos_categories where id='$vcat_id'";
													$result1 = mysql_query($sql1);
													$fetch = mysql_fetch_assoc($result1);										
													$vcat_name=$fetch['vcat_name'];	
													
													$video_link=$rows['video_link'];
													$block=$rows['block'];
												}
												?>											
												<div class="form-group mt-30 mb-30">
													<label class="control-label mb-10 text-left">Select Main Category</label>
													<input type="hidden" name="video_id" class="form-control" value="<?php echo $video_id; ?>">
													<select name="vcat_id" class="form-control">
													<option value="<?php echo $vcat_id; ?>"><?php echo $vcat_name; ?></option>
													<?php 
													$sql = "select * from videos_categories order by id";
													$result = mysql_query($sql);
													while($rows = mysql_fetch_assoc($result))
													{	
														$ids=$rows['id'];											
														$vcat_name=$rows['vcat_name'];										
														$block=$rows['block'];
													?>
														<option value="<?php echo $ids; ?>"><?php echo $vcat_name; ?></option>
													<?php } ?>
													</select>
												</div>
												
												<div class="form-group">
													<label class="control-label mb-10 text-left">Video Link</label>
													<input type="text" class="form-control" name="video_link" value="<?php echo $video_link; ?>" />
												</div>
										
												<input type="submit" class="btn btn-success btn-anim pull-right" name="submit" value="Update">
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
	