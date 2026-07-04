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
					<li><a class="active" href="#top">About</a></li>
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
		<div class="heading">
			<h1>About Us</h1>
		</div>
	</section>

<!-------------- ABOUT US content --------------------------->

<section class="about-us">
	<div class="row">
		<div class="col-md-6 about">
			<h1>Succeed the Vocational Technology career path</h1>
			<p>College of technology is a place to full fill your dreams and ambotions in order to create a better career path in your life. This place help students to sharpen and learn new skills and grow as a better person. College of technology has a great staff and facilities help student to achieve more in small time period. <br><br>College of Technology was started in 1962 as a junior technical college. It was the 5th technical college in Sri Lanka. In this stage there were commerce course with a batch of 40 student and 24 permanent lecturers. Later new courses were introduced and in 1983 it was converted to “A” Grade Technical College.In 2009 technical college was upgraded to a “College of Technology” by introducing NVQ based diploma courses. We conduct courses NVQ and none NVQ .Up to NVQ Level 5 students can learn Engineering, IT , Commerce and other courses.</p>
			<a class="explore-btn" href="">EXPLORE NOW</a>
		</div>
		<div class="col-md-6 about">
			<img src="img/i4.jpg">
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 text-about">
			<h1>Technical Education Today</h1>
			<p>At present there are 39 Technical Colleges scattered throughout Sri Lanka. These institutions are managed by Department of Technical Education & Training which functions under the Ministry of Skills Development and Vocational Training.

			The total strength of teaching staff of the Technical colleges is around 544. The non academic staff of Technical Colleges consists of about 2000 persons at present.<br><br>

			Members of the academic staff are continuously exposed to local & foreign training to update & upgrade their knowledge and skills in the relevant subject areas. UK, Sweden, Netherlands, Japan, Korea, Philippines and India are some of the countries where staff training has been provided. The UNDP, the British Council, ILO, and JICA, have been providing funds to most of the scholarships. The CPSC has provided short-term workshops/seminars and in country courses to technical college staff.<br><br>

			The physical facilities of Technical colleges were updated in the recent past under the Technical education Development Project funded by the Asian Development Bank with technical assistance from overseas agencies such as SWEDEC, SIDA and ODA. Every effort is being made presently by the technical college system to improve the standards of technical education to take up the technological challenges of the 21st century.</p>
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