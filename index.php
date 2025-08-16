<?php

require("connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User- Login and Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h2>
    BABBU
</h2>
<nav>
    <a href="#">HOME</a>
    <a href="#">BLOG</a>
    <a href="#">CONTANT</a>
    <a href="#">ABOUT</a>
</nav>
<?php
 if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']==true)
 {
    echo"
    <div class ='user'>
     {$_SESSION ['username']}-<a href='logout.php'>LOGOUT</a>
    </div>
    ";
   
 }
 else
 {
    echo"
    <div class ='sign-in-class'>
    <button type ='button' onclick='popup('login-popup')'>LOGIN</button>
    <button type ='button' onclick='popup('register-popup')'>REGISTER</button>
     </div>
      ";
 }
 ?>
<div class ="sign-in-class ">
    <button type ="button" onclick="popup('login-popup')">LOGIN</button>
    <button type ="button" onclick="popup('register-popup')">REGISTER</button>
</div>
</header>
    <div class ="popup-container" id="login-popup">
        <div class="popup" >
            <form method="post" action="login_register.php">
                <h2>
                    <span>USER LOGIN</span>
                    <button type="reset" onclick="popup('login-popup')">X    </button>
                </h2>
                <input type="text" name="email_username" id="" placeholder="E-mail or Username">
                <input type="password" name="password" placeholder="password">
                <button type="submit" class="login-btn" name="login">LOGIN</button>
            </form>
        </div>
    </div>
    <div class ="popup-container" id="register-popup">
        <div class="register popup" >
            <form action="login_register.php" method="post">
                <h2>
                    <span>USER REGISTER</span>
                    <button type="reset" onclick="popup('login-popup')">X   </button>
                </h2>
                <input type="text" placeholder="Name" name="fullname">
                <input type="text" placeholder="UserName" name="username">
                <input type="text" placeholder="E-mail" name="email">
                <input type="password" placeholder="password" name="password">
                <button type="submit" class="REG-btn" name="register">REGISTER</button>
            </form>
        </div>
     </div>    
<?php
 if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']==true)
 {
   echo "<h1 style= 'text-align:center; margin-top:200px;'>welcom master - $_SESSION[username]</h1>";
 }

?>

<script>
        function popup(popup_name)
    {
            get_popup=document.getElementById(popup_name)
            if(get_popup.style.display=="flex")
        {
        get_popup.style.display="none";
        }
        else{
        get_popup.style.display="flex";
        }   
     }
</script>
</body>
</html>