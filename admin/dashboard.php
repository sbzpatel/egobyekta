<?php include('header.php'); ?>

        <!-- Main Content -->
		<div class="page-wrapper">
            <div class="container-fluid pt-25">
				
				<div class="row">
					<!--div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-red">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<?php 
													$sql="select * from vta_events";
													$result=mysql_query($sql);
													$noofrows=mysql_num_rows($result)
													?>
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $noofrows; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Total Events</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-male-female txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div-->
					<!--div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-yellow">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<?php 
													$sql1="select * from main_category";
													$result1=mysql_query($sql1);
													$noofrows1=mysql_num_rows($result1)
													?>
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $noofrows1; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Total Category</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-redo txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div-->
					<!--div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<?php 
													$sql2="select * from buy_now";
													$result2=mysql_query($sql2);
													$noofrows2=mysql_num_rows($result2)
													?>
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $noofrows2; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Total Buy Now</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-file txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div-->
					<!--div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-blue">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<?php 
													$sql3="select * from gift_now";
													$result3=mysql_query($sql3);
													$noofrows3=mysql_num_rows($result3)
													?>
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $noofrows3; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Total Gift Now</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 pt-25  data-wrap-right">
													<div id="sparkline_4" style="width: 100px; overflow: hidden; margin: 0px auto;"><canvas style="display: inline-block; width: 115px; height: 50px; vertical-align: top;" width="115" height="50"></canvas></div>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div-->
				
				<!-- Row -->
				<div class="row">
					<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
						<div class="panel">
							<header class="panel-heading">
								Todo List 
							</header>
							<div class="panel-body">
								<ul class="to-do-list" id="sortable-todo">
								  <?php 
										$sql=mysql_query("select * from todo_list where block='unblock'");
										while($rows=mysql_fetch_array($sql))
										{	
											$todo=$rows['task'];
											$date=$rows['time'];
											$todo_id=$rows['id'];														
										?>							
										<li class="todo-item">
											<div class="checkbox checkbox-pink">
												<input type="checkbox" value="None" id="todo-check<?php echo $todo_id;?>"/>
												<label for="todo-check<?php echo $todo_id;?>"><?php echo $todo;?></label>
												<a href="#" onClick="del_doto('<?php echo $todo_id;?>')" class="todo-remove pull-right"><i class="zmdi zmdi-close"></i></a>
											</div>
										</li>
										<li>
											<hr class="light-grey-hr"/>
										</li>
								   <?php }?>
								</ul>
								<div class="row">
									<div class="col-md-12">
										<form role="form" class="form-inline" action="insert_todo.php" method="post" enctype="multipart/form-data">
											<div class="form-group todo-entry">
												<input type="text" placeholder="Enter your ToDo List"  required class="form-control" name="todo" style="width: 100%">
											</div>										
											<input type="submit" class="btn btn-primary pull-right" name="submit" value="+">
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view">
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="calendar-wrap">
									  <div id="calendar_small" class="small-calendar"></div>
									</div>
								</div>
							</div>
						</div>	
					</div>
					<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view bg-twitter">
							<div class="panel-wrapper collapse in">
								<div  class="panel-body">
									<div class="twitter-icon-wrap text-center mb-15">
										<i class="fa fa-users"></i>
									</div>
									<!-- START carousel-->
									<div id="twitter_slider" data-ride="carousel" class="carousel slide twitter-slider-wrap text-slider">						
										<div role="listbox" class="carousel-inner mb-50">
											<div class="item active"> 
												<div class="twitter-wrap text-center">
													<p class="font-16 txt-light mb-30">
													Katalyst Corp.
													You Earn From Our Vision

													All the Web Consultants in our organization give a wide mixture of services to various organizations, from designing a website page to administering the action that is created by the webpage.
													</p>
												</div>
											</div>
										</div>
									</div>
									<!-- END carousel-->
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Row -->
			
			</div>
	
	<?php include('footer.php'); ?>

	<script type="text/javascript">
	function del_doto(todo_id)
	{
	$('.loader').show();
	 $.ajax({
		url : 'delete_todo.php', 					//Declaration of file, in which we will send the data
		data:"todo_id="+todo_id,
				success : function(data){
					window.location.href='dashboard.php';
				}
				
			});
	}
	</script>