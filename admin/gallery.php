<?php 
session_start();
include_once('header.php') ;

$username=$_SESSION['user_name'];
 if(isset($_SESSION['user_name'])=='')
{
  header('Location:index.php');
	exit();

}

?>
<?php 
$status=$_GET['status'];
$status_id=$_GET['statusid'];
if($status=='block')
{
	
	mysql_query("update gallery set block='unblock' where id='$status_id'");
	
}
else if($status=='unblock')
{
	
	mysql_query("update gallery set block='block' where id='$status_id'");
	
}

?>

		
<!-- Data table CSS -->
<link href="vendors/bower_components/datatables/media/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
<link href="vendors/bower_components/datatables.net-responsive/css/responsive.dataTables.min.css" rel="stylesheet" type="text/css"/>

<!-- Main Content -->
<div class="page-wrapper">
	<div class="container-fluid">
		
		<!-- Title -->
		<div class="row heading-bg">
			<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			  <h5 class="txt-dark">Caricatures</h5>
			</div>
			<!-- Breadcrumb -->
			<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
			  <ol class="breadcrumb">
				<li><a href="index.html">Dashboard</a></li>
				<li><a href="dashboard.php"><span>Home</span></a></li>
				<li class="active"><span>Gallery</span></li>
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
						<div class="pull-right">
							<a href="add_gallery.php" class="mr-25 btn btn-primary" data-toggle="tooltip" data-original-title="Edit">Add Gallery</a>
						</div>
						<div class="clearfix"></div>
					</div>
					<div class="panel-wrapper collapse in">
						<div class="panel-body">
							<div class="table-wrap">
								<div class="">
									<table id="myTable1" class="table table-hover display  pb-30" >
										<thead>
											<tr>
												<th>No</th>											
												<th>Category Name</th>
												<th>Image</th>
												<th>Sorting No</th>
												<th>Status</th>												
												<th>Action</th>												
											</tr>
										</thead>
										<tfoot>											
											<tr>
												<th>No</th>											
												<th>Category Name</th>
												<th>Image</th>
												<th>Sorting No</th>
												<th>Status</th>												
												<th>Action</th>		
											</tr>
										</tfoot>
										<tbody>
										<?php
										$a = 1;
										$sql = "select * from gallery order by id desc";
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
											$sorting_no=$rows['sorting_no'];										
											$block=$rows['block'];
										?>
											<tr id="gallery<?php echo $id; ?>">
												<td><?php echo $a; ?></td>
												<td><?php echo $cat_name; ?></td>
												<td><img src="../assets/<?php echo $image; ?>" height="80" width="auto"></td>
												<td><?php echo $sorting_no; ?></td>
												<?php if($block=='unblock'){?>
												<td ><a href="gallery.php?status=<?php echo $block; ?>&statusid=<?php echo $id; ?>"><img src="dist/img/tick.png" title="Enable" alt="Enable"  /></a></td>
												<?php }else if($block=='block') {?>
												<td ><a href="gallery.php?status=<?php echo $block; ?>&statusid=<?php echo $id; ?>"><img src="dist/img/publish_x.png" title="Disable" alt="Disable"  /></a></td>
												<?php }?>
												<td class="text-nowrap">
													<a href="edit_gallery.php?gall_id=<?php echo $id;?>" class="mr-25" data-toggle="tooltip" data-original-title="Edit"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
													<a onclick="del_gallery('<?php echo $id;?>')" data-toggle="tooltip" data-original-title="Close"> <i class="fa fa-close text-danger"></i> </a> 
												</td>
											</tr>
										<?php $a++; } ?>	
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>	
			</div>
		</div>
		<!-- /Row -->
	
	</div>
			
	<?php include('footer.php'); ?>
	
	<!-- Data table JavaScript -->
	<script src="vendors/bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
	<script src="vendors/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
	<script src="vendors/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
	<script src="dist/js/responsive-datatable-data.js"></script>
	
	<script type="text/javascript">
	function del_gallery(gallery)
	{
		var con=confirm("Are you sure to delete it?");
		if(con==true){
		$('.loader').show();
		$.ajax({
		url : 'delete_gallery.php', 					//Declaration of file, in which we will send the data
		data:"gallery="+gallery,
				success : function(data){
					window.setTimeout(function(){
					$('#gallery'+gallery).fadeOut(1000);
				});
					$('.loader').hide();
				}
				
			});
	}
	else{}
	}
   
   </script>