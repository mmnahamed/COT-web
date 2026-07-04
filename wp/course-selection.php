<?php

session_start();

require_once "config.php";
 
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$course_id = "";
$section_error = "";

if (isset($_POST['apply'])){

	$fname = mysqli_real_escape_string($link, $_REQUEST['fname']);
	$nic = mysqli_real_escape_string($link, $_REQUEST['nic']);
	$address = mysqli_real_escape_string($link, $_REQUEST['address']);
	$email = mysqli_real_escape_string($link, $_REQUEST['email']);
	$contact = mysqli_real_escape_string($link, $_REQUEST['contact']);
	$course_id = mysqli_real_escape_string($link, $_REQUEST['course_id']);
	$username = htmlspecialchars($_SESSION["username"]);


	$sql = "INSERT INTO application (username,a_f_name, a_nic, a_address, a_email, a_contact, c_id) VALUES ('$username','$fname', '$nic', '$address','$email', $contact, $course_id)";
	if(mysqli_query($link, $sql)){


		/*-------------- web mail service ---------------*/

		ini_set('SMTP','localhost');
		ini_set('smtp_port',25);

	
		$email_from = 'admin@wampserver.invalid'; #web-email address
	 
		$email_subject = 'New Apllication Submission';

		$email_body = "Applicant Username: $username\r\n".
						"Applicant email: $email\r\n".
						"Applicant Name: $fname\r\n".
						"Applicant Address: $address\r\n"."Applicant NIC No: $nic\r\n"."Applicant Contact No: $contact\r\n"."Appllied Course ID: C$course_id\r\n";

		$to = 'registaroffice@bcot.com'; #deatail recieving email address

		$headers = "From : $email_from \r\n"; 

		$headers .= "Reply-To: $email \r\n";

		mail($to,$email_subject,$email_body,$headers);
		
		/*---------------------------------------------------------*/


	    echo '<script>alert("Application added successfully.")</script>';
	} else{
	    echo '<script>alert("ERROR: Could not able to send the Application. Check the Enties.")</script>'. mysqli_error($link);
	}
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
			<a href="#top"><img src="img/BCOT.png"></a>
			<div class="nav-links" id="navlinks">
				<span class="glyphicon glyphicon-remove" onclick="hideMenu()"></span>
				<ul>
					<li><a href="welcome.php">Home</a></li>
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
		<div class="heading">
			<h1>Course Selection</h1>
		</div>
	</section>

<!-------------- Course selection --------------------------->

<section class="course-select">
	<div class="container">
		<br>
	 	<h4><b>Select the course that you want to apply.</b></h4> 
	 	<br>
	 	<div class="row">
		 	<form class="form-inline" action="" method="POST">
		 		<div class="col-md-4">
			 		<table class="table-form">
			 			<tr>
			 				<td>
			 					<label>Select : </label>
			 				</td>
			 				<td>
			 					<label class="radio-inline">
			 						<input type="radio" name="section" value="cert" required="required" />  Certificate
			 					</label><br>
			 					<label class="radio-inline">
			 						<input type="radio" name="section" value="dip" required="required" /> Diploma
			 					</label><br>
			 					<label class="radio-inline">
			 						<input type="radio" name="section" value="ad_dip" required="required" />  Advanced Diploma
			 					</label><br>
			 					<label class="radio-inline">
			 						<input type="radio" name="section" value="voc" required="required" /> Vocational
			 					</label><br>
			 				</td>
			 			</tr>
			 			<tr>
			 				<td>
			 					
			 				</td>
			 				<td>
			 					<button name="search" type="submit" class="btn btn-warning">Search</button>
			 				</td>
			 			</tr>
			 		</table>
		 		</div>
		 		<div class="col-md-8" id="select">
				 	<table class="table table-responsive">
				    	<thead>
					      <tr>
					      	<th>Course ID</th>
					        <th>Course Name</th>
					        <th>Duration (Months)</th>
					        <th>Level</th>
					      </tr>
					    </thead>
					    <tbody>
					    <?php

					    if (isset($_POST['search'])){
					    	$csection = $_REQUEST['section']; #mysqli_real_escape_string($link,)
							$sql_course = "SELECT * FROM course WHERE c_section='$csection'";
							if($result = mysqli_query($link, $sql_course)){
								if (mysqli_num_rows($result) > 0) {
								  while($row = mysqli_fetch_array($result)) {
							       echo '<tr>
							      	<td>C'.$row["c_id"].'</td>
							        <td>'.$row["c_name"].'</td>
							        <td>'.$row["c_duration"].'</td>
							        <td>'.$row["c_level"].'</td>
							      	</tr>';
							      }
						         mysqli_free_result($result);
							    }
							 }
						}
					    ?>
				    	</tbody>
					</table>
				</div>
			</form>
		</div>
	</div>


	<div class="row">
			<div class="col-md-8" id="applied" style="width: 70%;">
				<h4 style="margin: 30px 18%;"><b>Courses that user: <?php echo htmlspecialchars($_SESSION["username"]); ?> already applied.</b></h4>
				<form action="" method="POST">
					<table class="table table-responsive" style="margin: 5% 25%;">
					    <thead>
					      <tr>
					        <th>Course ID</th>
							<th>Course Name</th>
							<th>Date:Time</th>
					      </tr>
					    </thead>
					    <tbody>
							<?php
								#$user_name = htmlspecialchars($_SESSION["username"]);

								$sql1 = "SELECT application.c_id, 
														course.c_name, 
														application.applied_at
													FROM application
													INNER JOIN course ON application.c_id=course.c_id
													WHERE application.username='".$_SESSION["username"]."'";

								#SELECT application.c_id, course.c_name, application.applied_at
								#FROM application
								#INNER JOIN course ON application.c_id=course.c_id;

								if($result1 = mysqli_query($link, $sql1)){
									if (mysqli_num_rows($result1) > 0) {
									  while($row1 = mysqli_fetch_array($result1)) {
								       echo '<tr>
								      	<td>'.$row1["c_id"].'</td>
								        <td>'.$row1["c_name"].'</td>
								        <td>'.$row1["applied_at"].'</td>
								      	</tr>';
								      }
							         mysqli_free_result($result1);
								    }
								}
							?>
						</tbody>
					</table>
				 </form>
			</div>
		</div>
	</div>
	
</section>


<!------------------ Apply ----------------------------->

<section class="course-apply">
	<h1>Apply for Course</h1>
	<div class="apply-form">
		<div class="row">
			<div class="col-md-8 col-apply">
				<form action="" method="POST">
					<div class="form-group">
						<label class="username-label">Username:  <?php echo htmlspecialchars($_SESSION["username"]); ?></label>
					</div>
					<br>
					<div class="form-group">
						<label for="name">Full Name:</label>
						<input name="fname" type="text" class="form-control" id="name" required>
					</div>
					<div class="form-group">
						<label for="nic">NIC No:</label>
						<input  name="nic" type="text" class="form-control" id="nic" style="width: 50%;" required>
					</div>
					<div class="form-group">
						<label for="name">Address:</label>
						<textarea name="address" class="form-control" id="address" rows="3" required></textarea>
					</div>
					<div class="form-group">
						<label for="name">e-mail:</label>
						<input name="email" type="email" class="form-control" id="email" required>
					</div>
					<div class="form-group">
						<label for="contact">Contact No:</label>
						<input  name="contact" type="text" class="form-control" id="contact" style="width: 50%;" required>
					</div>
					<div class="form-group">
						<label for="course_id">Select Corse ID:<p>Select the course from above section section.</p></label>
						<select required class="form-control" id="course_id" name="course_id" style="width: 70%;">
							<option selected disabled hidden>----Select-----</option>
							<?php
							$sql_select = "SELECT c_id FROM course";
							if($result = mysqli_query($link, $sql_select)){
							    if(mysqli_num_rows($result) > 0){
							        
							        while($row = mysqli_fetch_array($result)){
							            echo
										'<option value="'.$row["c_id"].'">C'.$row["c_id"].'</option>';
							        }
							        mysqli_free_result($result);
							    }

								}

							?>
						</select>
					</div>
					<button name="apply" type="submit" class="btn btn-success" style="float: left;">Apply</button>
				</form>
			</div>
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