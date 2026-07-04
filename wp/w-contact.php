<?php

session_start();
 
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}



if (isset($_POST['send'])){

	$v_name = $_POST['v_name'];
	$v_email = $_POST['v_email'];
	$v_subject = $_POST['v_subject'];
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
	}



?>
 




<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title></title><!--about-style.css-->
	<link rel="stylesheet" href="css/style.css">
	<link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="top">


<!------------------------ Header -------------------->

	<section class="sub-header">
		<nav class="navbar-fixed-top">
			<a href="welcome.php"><img src="img/BCOT.png"></a>
			<div class="nav-links" id="navlinks">
				<span class="glyphicon glyphicon-remove" onclick="hideMenu()"></span>
				<ul>
					<li><a href="welcome.php">Home</a></li>
					<li><a href="w-about.php">About</a></li>
					<li><a href="w-course.php">Courses</a></li>
					<li><a class="active" href="#top">Contact</a></li>
					<li><a class="btn" href="course-selection.php"><button class="btn-reg">Apply Now</button></a></li>
					<li><a class="btn" href="reset-password.php"><button class="btn-reg">Reset Password</button></a></li>
              		<li><a class="btn" href="logout.php"><button class="btn-login">Logout</button></a></li>
					<li id="user"><a class="user-log">Username: <?php echo htmlspecialchars($_SESSION["username"]); ?></a></li>
				</ul>
			</div>
			<span class="glyphicon glyphicon-menu-hamburger" onclick="showMenu()"></span>
		</nav>
		<div class="heading">
			<h1>Contact Us</h1>
		</div>
	</section>

<!-------------- contact us --------------------------->

<section class="location">
	<div class="row">
		<div class="col-md-8 map">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.128512447883!2d81.0593050147733!3d6.994141994947558!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae46211001070d7%3A0x7b19f2d86b17e10!2sCollege%20of%20Technology%20Badulla!5e0!3m2!1sen!2slk!4v1619773471489!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
		</div>
		<div class="col-md-4 fb">
			<iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FcollegeOftechnologyBadulla%2F&tabs=timeline&width=350&height=450&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="350" height="450" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
		</div>
</section>

<section class="contact-us">
	<div class="row">
		<div class="col-md-6 col-contact left-contact">
			<div>
				<span class="glyphicon glyphicon-home"></span>
				<span>
					<h5>College of Technology, Green Lane Drive,</h5>
					<p> Badulla, Sri Lanka.</p>
				</span>
			</div>
			<div>
				<span class="glyphicon glyphicon-phone-alt"></span>
				<span>
					<h5>+(94) 55-2222-413</h5>
					<p>Monday to Saturday, 9.00 a.m. to 4.00 p.m.</p>
				</span>
			</div>
			<div>
				<span class="glyphicon glyphicon-envelope"></span>
				<span>
					<h5>cotbadulla@gmail.com</h5>
					<p>Email us for more infomation.</p>
				</span>
			</div>
		</div>
		<div class="col-md-6 col-contact right-contact">
			<form action="contact.php" method="post">
				<div class="form-group">
					<input name="v_name" class="form-control" type="text" placeholder="Enter your name" required="">
				</div>
				<div class="form-group">
					<input name="v_email" class="form-control" type="email" placeholder="Enter your e-mail" required="">
				</div>
				<div class="form-group">
					<input name="v_subject" class="form-control" type="text" placeholder="Enter the subject" required="">
				</div>
				<div class="form-group">
					<textarea name="v_message" class="form-control" rows="8" placeholder="Message"></textarea>
				</div>
				<button name="send" type="submit" class="btn btn-warning">Send Message</button>
			</form> 
		</div>
	</div>	

</section>


<!------------------ Footer ----------------------------->

<section class="footer">
	<div class="row">
		<div class="col-md-6">
			<h3>About us<h3>
			<p>College of technology is a place to full fill your dreams and ambotions in order to create a better career path in your life. This place help students to sharpen and learn new skills and grow as a better person. College of technology has a great staff and facilities help student to achieve more in small time period. Join Us Now.</p>
		</div>
		<div class="col-md-6">
			<table class="table table-hover center">
				<tr>
					<td>
						<span class="glyphicon glyphicon-home"></span>
					</td>
					<td>
						<span class="text">College of Technology, Green Lane Drive, Badulla, Sri Lanka.</span>
					</td>
				</tr>
				<tr>
					<td>
						<span class="glyphicon glyphicon-phone-alt"></span>
					</td>
					<td>
						<span class="text">+(94) 55-2222-413</span>
					</td>
				</tr>
				<tr>
					<td>
						<span class="glyphicon glyphicon-envelope"></span>
					</td>
					<td>
						<span class="text">cotbadulla@gmail.com</span>
					</td>
				</tr>
				<tr>
					<td>
						
					</td>
					<td>

					</td>
				</tr>
			</table>
		</div>
	</div>
	<div class="row" style="text-align: center; margin-top: 60px;">
		<p style="color: #6d6d6d; font-size: 12px; letter-spacing: 4px;"> M.M.N. AHAMED  |   NDICT 2018-2019   |   WEB PROJECT &copy; &#174; </p>
	</div>
	
</section>


<!---------------Javascript for toggle menu------------------>
	<script>
		var navlinks = document.getElementById("navlinks")

		function showMenu(){
			navlinks.style.right = "0";
		}

		function hideMenu(){
			navlinks.style.right = "-200px";
		}
	</script>
</body>
</html>