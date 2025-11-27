<?php
session_start();
include_once('header.php') ;

$username=$_SESSION['user_name'];
 if(isset($_SESSION['user_name'])=='')
{
  header('Location:index.php');
	exit();

}

$gall_id = $_GET['gall_id'];
 ?>
			
				
			<!-- Main Content -->
			<div class="page-wrapper">
				<div class="container-fluid">
					
					<!-- Title -->
					<div class="row heading-bg">
						<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
						  <h5 class="txt-dark">Edit Gallery</h5>
						</div>
						<!-- Breadcrumb -->
						<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
						  <ol class="breadcrumb">
							<li><a href="index.html">Dashboard</a></li>
							<li><a href="#"><span>form</span></a></li>
							<li class="active"><span>Edit Gallery</span></li>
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
										<h6 class="panel-title txt-dark">Edit Gallery</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form action="update_gallery.php" method="post" enctype="multipart/form-data">
												<?php										
												$sql = "select * from gallery where id = '$gall_id'";
												$result = mysql_query($sql);
												while($rows = mysql_fetch_assoc($result))
												{	
													$id=$rows['id'];
											
													$maincat_id=$rows['maincat_id'];
													$sql1 = "select * from main_category where id='$maincat_id'";
													$result1 = mysql_query($sql1);
													$fetch = mysql_fetch_assoc($result1);
													$cat_id=$fetch['id'];	
													$cat_name=$fetch['cat_name'];	
													
													$image=$rows['image'];										
													$sorting_no=$rows['sorting_no'];										
													$block=$rows['block'];
												}
												?>											
												<div class="form-group mt-30 mb-30">
													<label class="control-label mb-10 text-left">Select Main Category</label>
													<input type="hidden" name="gall_id" class="form-control" value="<?php echo $gall_id; ?>">
													<select name="maincat_id" class="form-control">
													<option value="<?php echo $cat_id; ?>"><?php echo $cat_name; ?></option>
													<?php 
													$sql = "select * from main_category order by id";
													$result = mysql_query($sql);
													while($rows = mysql_fetch_assoc($result))
													{	
														$ids=$rows['id'];											
														$cat_names=$rows['cat_name'];										
														$block=$rows['block'];
													?>
														<option value="<?php echo $ids; ?>"><?php echo $cat_names; ?></option>
													<?php } ?>
													</select>
												</div>
												
												<!-- get the topimage value from database to file upload-->
												<div class="form-group">
													<label class="control-label mb-10 text-left">Image upload</label><br>
													<img src="../assets/<?php echo $image;?>" style="width:80px; height:80px;" /> 
													<input type="hidden" name="modify"  value="0" id="modify" />
													<span  id="hide_img" style="display:none;">
														<div class="col-md-6 col-sm-6">
															<input type="file" id="exampleInputFile2" name="image"> 
															<a onclick="close_img()" class="finish btn btn-info btn-extend" > Cancel</a>
														</div> 														<div class="col-md-6 col-sm-6">														</div>
													</span>
												
													<span id="show_img">
														<div class="col-md-6 col-sm-6"> 
															<input  class="form-control" name="image"  type="text"  value="<?php echo $image; ?>" />
															<a onclick="open_img()" class="finish btn btn-info btn-extend" > Edit</a>
														</div>														<div class="col-md-6 col-sm-6">														</div>
													</span>
												</div>
												<div class="form-group mt-30 mb-30">
													<label class="control-label mb-12 text-left">Sorting Number</label>												
													<input type="text" class="form-control" name="sorting_no" value="<?php echo $sorting_no; ?>" />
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