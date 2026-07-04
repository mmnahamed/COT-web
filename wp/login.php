<?php

session_start();
 

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}
 
require_once "config.php";

$username = $password = "";
$username_err = $password_err = $login_err = "";
 

if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            
            
            $param_username = $username;
            
            
            if(mysqli_stmt_execute($stmt)){
               
                mysqli_stmt_store_result($stmt);
                
                
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            
                            session_start();
                            
                            
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            
                            header("location: welcome.php");
                        } else{
                            
                            $login_err = "Invalid username or password.";
                            $username = "";
                            $password = "";
                        }
                    }
                } else{
                    
                    $login_err = "Invalid username or password.";
                    $username = "";
                    $password = "";
                }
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
    <title>Login Page</title><!--about-style.css-->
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


<!-------------------Login Form--------------------------->

<section class="login-from">
    <div class="sign-in-form">
            <img src="img/user-icon.png">
            <div class="wrapper">
                <h2><b>Login Form</b></h2>

                <?php 
                if(!empty($login_err)){
                    echo '<div class="alert alert-danger">' . $login_err . '</div>';
                }        
                ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <input type="text" name="username" placeholder="Username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $username; ?>">
                        <span class="invalid-feedback"><?php echo $username_err; ?></span>
                    </div>    
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $password_err; ?></span>
                    </div>
                    <button type="submit" class="login-btn" value="Login">Login</button>
                    <hr>
                    <p>If you don't have an account</p>
                    <a href="register.php" class="reg"><button type="button" class="reg-btn">Register</button></a>
                </form>
            </div>
        </div>
    
</section>

<!------------------ Footer ----------------------------->

<section class="footer">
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