<?php include('header.php'); ?>
			
				
			<!-- Main Content -->
			<div class="page-wrapper">
				<div class="container-fluid">
					
					<!-- Title -->
					<div class="row heading-bg">
						<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
						  <h5 class="txt-dark">Upload Gallery</h5>
						</div>
						<!-- Breadcrumb -->
						<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
						  <ol class="breadcrumb">
							<li><a href="index.html">Dashboard</a></li>
							<li><a href="#"><span>form</span></a></li>
							<li class="active"><span>Add Gallery</span></li>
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
										<h6 class="panel-title txt-dark">Gallery</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
										<div class="form-wrap">
											<form action="insert_gallery.php" method="post" enctype="multipart/form-data">
												<div class="form-group mt-30 mb-30">
													<label class="control-label mb-10 text-left">Select Main Category</label>
													<select name="maincat_id" class="form-control">
													<option value="-1" selected disabled>Select Main Category</option>
													<?php 
													$sql = "select * from main_category order by id";
													$result = mysql_query($sql);
													while($rows = mysql_fetch_assoc($result))
													{	
														$id=$rows['id'];											
														$cat_name=$rows['cat_name'];										
														$block=$rows['block'];
													?>
														<option value="<?php echo $id; ?>"><?php echo $cat_name; ?></option>
													<?php } ?>
													</select>
												</div>
												
												<div class="form-group mb-30">
													<label class="control-label mb-10 text-left">Image upload</label>
													<div class="fileinput fileinput-new input-group" data-provides="fileinput">
															<div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
															<span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Select file</span> <span class="fileinput-exists btn-text">Change</span>
															<input type="file" multiple name="image[]">
															</span> 
															<a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a> 
													</div>
												</div>
												
												<div class="form-group">
													<label class="control-label mb-10 text-left">Sorting Number</label>
													<input type="text" class="form-control" name="sorting_no" value="" />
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