<?php

require_once "config.php";
 

$username = $password = $confirm_password = $email = "";
$username_err = $password_err = $confirm_password_err = $email_err = "";
 

if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter a username.";
    } else{
        
        $sql = "SELECT id FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            $param_username = trim($_POST["username"]);
            
            if(mysqli_stmt_execute($stmt)){
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "This username is already taken.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    }
 
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter a e-mail.";
    } else{
        
        $sql = "SELECT id FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            $param_email = trim($_POST["email"]);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $email_err = "This email is invalid.";
                } else{
                    $email = trim($_POST["email"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 4){
        $password_err = "Password must have atleast 4 characters.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm password.";     
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }
    
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err)){
        
        
        $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
         
        if($stmt = mysqli_prepare($link, $sql)){
            
            mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_password, $param_email);
            
            
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); 
            $param_email = $email;
            
            
            if(mysqli_stmt_execute($stmt)){
                // Redirect to login page
                header("location: login.php");
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            
            mysqli_stmt_close($stmt);
        }
    }
    
    
    mysqli_close($link);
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

    <section class="login-header">
        <nav class="navbar-fixed-top">
            <a href="index.php"><img src="img/BCOT.png"></a>
            <div class="nav-links" id="navlinks">
                <span class="glyphicon glyphicon-remove" onclick="hideMenu()"></span>
                <ul>
                    <li><a class="btn" href="index.php"><button class="btn-home">Back to Home</button></a></li>
                    <li><a class="btn" href="register.php"><button class="btn-reg">Register</button></a></li>
                    <li><a class="btn" href="login.php"><button class="btn-login">Login</button></a></li>
                </ul>
            </div>
            <span class="glyphicon glyphicon-menu-hamburger" onclick="showMenu()"></span>
        </nav>
    </section>


<!-------------------Register Form--------------------------->

<section class="reg-from">
    <div class="reg-in-form">
            <img src="img/reg-icon.png">
            <div class="wrapper">
                <h2><b>Register Form</b></h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                            <input type="text" placeholder="Username" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                            <span class="invalid-feedback"><?php echo $username_err; ?></span>
                        </div>    
                        <div class="form-group">
                            <input type="password" placeholder="Password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $password; ?>">
                            <span class="invalid-feedback"><?php echo $password_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="password" placeholder="Confirm Password " name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $confirm_password; ?>">
                            <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="e-mail" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                            <span class="invalid-feedback"><?php echo $email_err; ?></span>
                        </div>
                        <div class="form-group">
                            <button type="reset" class="btn btn-warning" value="Reset">Reset</button>
                            <button type="submit" class="btn btn-success" value="Register">Register</button>  
                        </div>
                    <hr>
                    <p>Already have an account? </p>
                    <a href="login.php" class="reg"><button type="button" class="reg-btn">Login</button></a>
                </form>
            </div>
        </div>
    
</section>

<!------------------ Footer ----------------------------->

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