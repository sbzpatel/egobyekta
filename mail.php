<?php

require 'phpmailer/PHPMailerAutoload.php';

if($_POST['submit'])
{	
	$name=$_POST['name'];
	$mob=$_POST['phone_no'];
	$email='egobyekta@gmail.com';
	$emails = $_POST['email'];
	//exit;
	$mes=$_POST['message'];

	$server = $_SERVER['HTTP_HOST'];

	$host = @preg_replace('www.','',$server);

	$to = "egobyekta@gmail.com";

	$subject = "Enquiry For EgobyEkta";

	$message = "
	<html>
		<head>
		<title>Enquiry For EgobyEkta</title>
		</head>

		<body>
			<table align='center' style='border:2px solid #999; color: #333;font-family: Helvetica, Arial, sans-serif;width: 700px; border-collapse: collapse; border-spacing: 0; border-radius:15px;'>
				<tr>
					<th colspan='2' align='left' style=' background: #901e78; font-weight: bold; text-align:center; border: 1px solid #CCC; height: 30px; color:#FFF;' colspan='2'> EgobyEkta </th>
				</tr>
				
				<tr><td colspan='2' height='10px;'></td></tr>

				<tr style=' background: #3CA8CC;font-weight: bold;text-align:center;color:#FFF;'>
					<td width='140' style=' background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000; '>Name</td>
					<td width='148' style='background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000;'>$name</td>
				</tr>

				<tr><td colspan='2' height='10px;'></td></tr>

				<tr style=' background: #3CA8CC; font-weight: bold; text-align:center; color:#FFF;'>
					<td width='140' style=' background: #FAFAFA; border: 1px solid #CCC; height: 30px;text-align: center; color:#000; '>Mobile</td>

					<td width='148' style='background: #FAFAFA; border: 1px solid #CCC; height: 30px;text-align: center; color:#000;'>$mob</td>
				</tr>

				<tr><td colspan='2' height='10px;'></td></tr>

				<tr style=' background: #3CA8CC; font-weight: bold; text-align:center; color:#FFF;'>
					<td style=' background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000;'>Email</td>
					<td style='background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000;'>$emails</td>
				</tr>

				<tr><td colspan='2' height='10px;'></td></tr>

				<tr style='background: #3CA8CC; font-weight: bold; text-align:center; color:#FFF;'>
					<td style=' background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000;'>Message</td>
					<td style='background: #FAFAFA; border: 1px solid #CCC; height: 30px; text-align: center; color:#000;'>$mes</td>
				</tr>

				<tr><td colspan='2' height='10px;'></td></tr>
			</table>
		</body>			
	</html>
	";

// Always set content-type when sending HTML email

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

	// More headers
	$headers .= 'From: <'.$emails.'>' . "\r\n";

	$mail = new PHPMailer;
    $mail->isSMTP();    
	// Set mailer to use SMTP
    $mail->Host = '103.21.58.15';    
  
    $mail->SMTPAuth = true; 
 
    $mail->Username = 'info@egobyekta.com';                 // SMTP username
    $mail->Password = 'info@123';                           // SMTP password
    $mail->SMTPSecure = 'ssl';   
                        
    $mail->Port = '465';  //465                                 
  
    $mail->setFrom($email);
	$mail->addAddress($to);    
    //$mail->addReplyTo($email, $name);

    $mail->isHTML(true);                                 

    $mail->Subject = $subject;
    $mail->Body    = $message."<br><br><br>";
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

	if(!$mail->send()) 
	{
		echo 'Message could not be sent.';
		echo 'Mailer Error: ';
	   // echo "<pre>";
		 // print_r($mail->ErrorInfo);
	   //echo "</pre>";
		
	} else 
	{
		echo 'Message has been sent';
	}
	//header('Location:contact.php');
	echo "<script>window.location='contact.php'</script>";
}
else
{
	header('Location:contact.php?mess=wrongemail');
}

?> 