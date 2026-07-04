<?php
session_start();

require_once "config.php";

$sql1 = "SELECT c_name FROM course WHERE c_section='cert'";
$sql2 = "SELECT c_name FROM course WHERE c_section='dip'";
$sql3 = "SELECT c_name FROM course WHERE c_section='ad_dip'";
$sql4 = "SELECT c_name FROM course WHERE c_section='voc'";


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
			<a href="#top"><img src="img/BCOT.png"></a>
			<div class="nav-links" id="navlinks">
				<span class="glyphicon glyphicon-remove" onclick="hideMenu()"></span>
				<ul>
					<li><a href="index.php">Home</a></li>
					<li><a href="about.php">About</a></li>
					<li><a class="active" href="course.php">Courses</a></li>
					<li><a href="contact.php">Contact</a></li>
					<li><a class="btn" href="register.php"><button class="btn-reg">Register</button></a></li>
          			<li><a class="btn" href="login.php"><button class="btn-login">Login</button></a></li>
				</ul>
			</div>
			<span class="glyphicon glyphicon-menu-hamburger" onclick="showMenu()"></span>
		</nav>
		<div class="heading">
			<h1>Our Courses</h1>
		</div>
	</section>

<!-------------- Course Contents --------------------------->

<section class="course">
	<h1>Courses We Offer</h1>
	<p>Video provides a powerful way to help you prove your point.</p>
	
	<div class="row">
		<div class="col-sm-3">
			<h3>Certificate</h3>
			<h5>NVQ Level 3/4</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
			<br>
			<div class="course-content">
			<?php
				if($result1 = mysqli_query($link, $sql1)){
					if (mysqli_num_rows($result1) > 0) {
					  while($row1 = mysqli_fetch_array($result1)) {
				       echo '<ul>
				      	<li><p>'.$row1["c_name"].'</p></li>
				      	</ul>';
				      }
				     mysqli_free_result($result1);
				    }
				}
			?>
			</div>
		</div>
		<div class="col-sm-3">
			<h3>Diploma</h3>
			<h5>NVQ Level 5</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
			<br>
			<div class="course-content">
			<?php
				if($result2 = mysqli_query($link, $sql2)){
					if (mysqli_num_rows($result2) > 0) {
					  while($row2 = mysqli_fetch_array($result2)) {
				       echo '<ul>
				      	<li><p>'.$row2["c_name"].'</p></li>
				      	</ul>';
				      }
				     mysqli_free_result($result2);
				    }
				}
			?>
			</div>
		</div>
		<div class="col-sm-3">
			<h3>Higher Diploma</h3>
			<h5>NVQ Level 6</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
			<br>
			<div class="course-content">
			<?php
				if($result3 = mysqli_query($link, $sql3)){
					if (mysqli_num_rows($result3) > 0) {
					  while($row3 = mysqli_fetch_array($result3)) {
				       echo '<ul>
				      	<li><p>'.$row3["c_name"].'</p></li>
				      	</ul>';
				      }
				     mysqli_free_result($result3);
				    }
				}
			?>
			</div>
		</div>
		<div class="col-sm-3">
			<h3>Vocational</h3>
			<h5>NVQ Level 3/4/5</h5>
			<p>Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You can also type a keyword to search online for the video that best fits your document.</p>
			<br>
			<div class="course-content">
			<?php
				if($result4 = mysqli_query($link, $sql4)){
					if (mysqli_num_rows($result4) > 0) {
					  while($row4 = mysqli_fetch_array($result4)) {
				       echo '<ul>
				      	<li><p>'.$row4["c_name"].'</p></li>
				      	</ul>';
				      }
				     mysqli_free_result($result4);
				    }
				}
			?>
			</div>
		</div>
	</div>
	<div class="row">
		<br>
		<br>
		<a class="course-btn" href="course-selection.php">APPLY NOW</a>
	</div>

</section>

<!---------------------- Facilities ---------------------------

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
</section>->


<!-------------------Course selection---------------------------

<section class="course-content">
	<div class="row">
		<div class="col-md-6 course-left">
			<img src="img/i6.jpg">
			<h2>Our Certificate Courses</h2>
			<p></p>
		</div>
		<div class="col-md-6 course-right">

		</div>
	</div>
</section> -->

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