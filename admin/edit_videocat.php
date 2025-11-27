<?php
session_start();
include_once('header.php') ;

$username=$_SESSION['user_name'];
 if(isset($_SESSION['user_name'])=='')
{
  header('Location:index.php');
	exit();

}

$cat_id = $_GET['cat_id'];
 ?>
			
				
			<!-- Main Content -->
			<div class="page-wrapper">
				<div class="container-fluid">
					
					<!-- Title -->
					<div class="row heading-bg">
						<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
						  <h5 class="txt-dark">Video Category</h5>
						</div>
						<!-- Breadcrumb -->
						<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
						  <ol class="breadcrumb">
							<li><a href="index.html">Dashboard</a></li>
							<li><a href="#"><span>form</span></a></li>
							<li class="active"><span>Video Category</span></li>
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
										<h6 class="panel-title txt-dark">Video Category</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form action="update_videocat.php" method="post">
											<?php											
												$sql = "select * from videos_categories where id='$cat_id'";
												$result = mysql_query($sql);
												while($rows = mysql_fetch_assoc($result))
												{	
													$id=$rows['id'];											
													$vcat_name=$rows['vcat_name'];										
													$block=$rows['block'];
												}	
												?>												
												<div class="form-group">
													<label class="control-label mb-10 text-left">Video Category</label>
													<input type="hidden" name="cat_id" class="form-control" value="<?php echo $cat_id; ?>">
													<input type="text" class="form-control" name="vcat_name" value="<?php echo $vcat_name; ?>" />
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