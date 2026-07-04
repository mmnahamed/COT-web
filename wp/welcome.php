<?php

session_start();
 
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 



<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title></title>
	<link rel="stylesheet" href="css/style.css">
	<link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="top">
	<section class="w-header">
		<nav class="navbar-fixed-top">
			<a href="#top"><img src="img/BCOT.png"></a>
			<div class="nav-links" id="navlinks">
				<span class="glyphicon glyphicon-remove" onclick="hideMenu()"></span>
				<ul>
					<li><a class="active" href="#top">Home</a></li>
					<li><a href="w-about.php">About</a></li>
					<li><a href="w-course.php">Courses</a></li>
					<li><a href="w-contact.php">Contact</a></li>
					<li><a class="btn" href="course-selection.php"><button class="btn-reg">Apply Now</button></a></li>
					<li><a class="btn" href="reset-password.php"><button class="btn-reg">Reset Password</button></a></li>
              		<li><a class="btn" href="logout.php"><button class="btn-login">Logout</button></a></li>
					<li id="user"><a class="user-log">Username: <?php echo htmlspecialchars($_SESSION["username"]); ?></a></li>
				</ul>
			</div>
			<span class="glyphicon glyphicon-menu-hamburger" onclick="showMenu()"></span>
		</nav>

		<div class="text-box">
			<h1>College of Technology<br><span style="font-size: 40px;">Badulla<span></h1>
			<p>Succeed your educational & career path with us. <br> Best Institute for Vocational & Technological education and practises in Sri Lanka.</p>
			<a class="visit-btn" href="w-course.php">FOR MORE DETAILS</a>
		</div>
	</section>

<!--------------------- Course ------------------------->

<section class="course">
	<h1>Courses We Offer</h1>
	<p>Video provides a powerful way to help you prove your point.</p>
	
	<div class="row">
		<div class="col-sm-3">
			<h3>Certificate</h3>
			<h5>NVQ Level 3/4</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
		</div>
		<div class="col-sm-3">
			<h3>Diploma</h3>
			<h5>NVQ Level 5</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
		</div>
		<div class="col-sm-3">
			<h3>Higher Diploma</h3>
			<h5>NVQ Level 6</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
		</div>
		<div class="col-sm-3">
			<h3>Vocational</h3>
			<h5>NVQ Level 3/4/5</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
		</div>
	</div>
	<br>
	<br>
	<div class="row">
		<a class="course-btn" href="w-course.php">FOR MORE DETAIL</a>
		<a class="course-btn" href="course-selection.php">APPLY NOW</a>
	</div>

</section>

<!--------------------- Vision Mission ------------------------->
<section class="vm">
	<div class="row">
		<h1>Our Vison & Mission</h1>
		<div class="col-md-4 vision">
			<h3>Vision</h3>
			<p>To be an institute of exsellence in providing Technological Training to cater to the needs of the regional industries and the commerce sector.</p>
		</div>
	</div>
	<div class="row">
		<div class="col-md-8 mission">
			<h3>Mission</h3>
			<p>The mission of the COT is the provide state of the art, industry and market responsive Technical and Vacational Education and Training built on student - centered teaching/learning practices with highly motivated and qualified staff, and other modern management system, and community and industry linkages, while ensuring access, equity and participation.</p>
		</div>
	</div>
</section>


<!---------------------- Facilities ---------------------------->

<section class="facilities">
	<h1>Our Facilities</h1>
	<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>

	<div class="row">
		<div class="col-sm-4">
			<img src="img/lib.jpg">
			<h3>Library</h3>
			<p>Video provides a powerful way to help you prove your point.</p>
		</div>
		<div class="col-sm-4">
			<img src="img/bad.jpg">
			<h3>Badminton court</h3>
			<p>Video provides a powerful way to help you prove your point.</p>
		</div>
		<div class="col-sm-4">
			<img src="img/mach.jpg">
			<h3>Machinaries</h3>
			<p>Video provides a powerful way to help you prove your point.</p>
		</div>
	</div>
</section>


<!-------------- Contact --------------------------->

<section class="contact">
	<h1>Enroll for our various courses</h1>
	<a href="w-contact.php" class="contact-btn">CONTACT US</a>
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