<?php

$v_name = $_POST['v_name'];
$v_email = $_POST['v_email'];
$v_sbject = $_POST['v_sbject'];
$v_message = $_POST['v_message'];

$email_from = 'admin@wampserver.invalid'; /*web-email address */

$email_subject = 'New Form Submission';

$email_body = "User Name: $v_name\r\n".
				"User email: $v_email\r\n".
				"Subject: $v_subject\r\n".
				"User Message: $v_message\r\n";

$to = 'registaroffice@bcot.com'; /*deatail recieving email address*/

$headers = "From : $email_from \r\n"; 

$headers .= "Reply-To: $v_email \r\n";

mail($to,$email_subject,$email_body,$headers);

header("Location: contact.php");







?>