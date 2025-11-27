<?php include("header.php"); ?>

	<div id="main" class="site-main">
		<div id="primary" class="content-area">
			<div id="content" class="site-content" role="main">
				<div class="top-content">
					<div class="map">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3767.589837094707!2d72.86611731427833!3d19.213109052642572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDEyJzQ3LjIiTiA3MsKwNTInMDUuOSJF!5e0!3m2!1sen!2sin!4v1499767198317" width="400" height="450" frameborder="0" style="border:0" allowfullscreen=""></iframe>
					</div>
				</div>
				<div class="layout-fixed">
					<article class="hentry page">
						<header class="entry-header">
							<h1 class="entry-title" style="color:#901e78;font-weight:bold;">CONTACT ME</h1>
						</header>
						<div class="entry-content">
							<h2 class="section-title" style="color:#901e78;font-weight:bold;">REACH ME</h2>
							<div class="row">
								<div class="col-md-4 col-xs-4 col-sm-4">
									<div class="fun-fact">
										<i class="pw-icon-location-outline"></i>
										<h4>Kandivali East, Mumbai, Maharashtra 400101</h4>
									</div>
								</div>
								<div class="col-md-4 col-xs-4 col-sm-4">
									<div class="fun-fact">
										<i class="pw-icon-phone-outline"></i>
										<h4>Tel :  +91 9970 601 333  </h4>
									</div>
								</div>
								<div class="col-md-4 col-xs-4 col-sm-4">
									<div class="fun-fact">
										<i class="pw-icon-mail-1"></i>
										<h4><a href="mailto:egobyekta@gmail.com">egobyekta@gmail.com</a></h4>
									</div>
								</div>
								<!--div class="col-xs-6 col-sm-3">
									<div class="fun-fact">
										<i class="pw-icon-thumbs-up"></i>
										<h4>Freelance Available</h4>
									</div>
								</div-->
							</div>
							<h3 class="section-title" style="color:#901e78;font-weight:bold;">Or mail me!</h3>
							<div class="contact-form">
								<form id="contact-form" class="validate-form" method="post" action="mail.php">
									<p>
									  <label for="name">NAME</label>
									  <input type="text" name="name" id="name" class="required">
									</p>
									
									<p>
									  <label for="email">EMAIL</label>
									  <input type="text" name="email" id="email" class="required email">
									</p>
									
									<p>
									  <label for="email">PHONE NO.</label>
									  <input type="text" name="phone_no" id="phone_no" class="required">
									</p>
									
									<p class="antispam">Leave this empty if you are a human :
										<br /><input name="url" />
									</p>
									
									<p>
									  <label for="message">MESSAGE</label>
									  <textarea name="message" id="message" class="required"></textarea>
									</p>
									
									<p>
									  <!--button type="submit" name="submit" class="submit button"><span class="submit-label"> Submit </span><span class="submit-status"></span></button-->
									  <input type="submit" name="submit" value="SEND" class="submit button">
									</p>
								</form>
							</div>
						</div>
					</article> 
				</div>
			</div>
		</div>
	</div>
        
<?php include("footer.php"); ?>
