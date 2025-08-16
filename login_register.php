<?php

require('connection.php');
session_start();

# for login
if(isset($_POST['login']))
    {
        $query=" SELECT * FROM `registered_users` WHERE `email`='$_POST[email_username]'  OR `username` = '$_POST[email_username]'";
        $result=mysqli_query($con,$query);

        if(mysqli_num_rows($result)==1)
        {
         $result_fetch=mysqli_fetch_assoc($result);
         if(password_verify($_POST['password'],$result_fetch['password']))
         {
            # if password match
           # echo"right";
           $_SESSION['logged_in']=true;
           $_SESSION['username']=$result_fetch['username'];
           header("location:index.php");

         }
         else
         {
            # if incorrect password
             echo"
        <script> alert ('incorrect password');
        window.location.href='index.php';
        </script>
        
        ";
         }
        }
        else
        {
             echo"
        <script> alert ('registerred first');
        window.location.href='index.php';
        </script>
        
        ";
        }
    }
    else
    {



         echo"
        <script> 
        alert ('cannot run query');
        window.location.href='index.php';
        </script>
        
        ";


    }

# for registration
if(isset($_POST['register']))
{
    $user_exist_query="SELECT * FROM `registered_users` WHERE `username`='$_POST[username]' OR `email`= '$_POST[email]'";
    $result= mysqli_query($con,$user_exist_query);

    if($result)
    {
        if (mysqli_num_rows($result)>0) # it will be exicute if email is already registered
        {
            #if any user has already taken email or username
            $result_fetch=mysqli_fetch_assoc($result);
            if($result_fetch['username']==$_POST['username'])
         {   
            #error for username already registerd
            echo"
        <script> alert ('$result_fetch[username]- username already taken');
        window.location.href='index.php';
        </script>
        
        ";
        }
        else 
        {
            # error for email already registered
             echo"
        <script> alert ('$result_fetch[email]- email already taken');
        window.location.href='index.php';
        </script>
        ";
        }  

        }
        else # it will excute for new users  
        {  
           $password=password_hash($_POST['password'],PASSWORD_BCRYPT);
           $query="INSERT INTO `registered_users`(`full_name`, `username`, `email`, `password`) VALUES ('$_POST[fullname]','$_POST[username]','$_POST[email]','$password')";
           if(mysqli_query($con,$query))
           { # if data registered succesfully
            echo"
        <script> alert ('registered succesfully');
        window.location.href='index.php';
        </script>
        
        ";


           }else
           {# if data cannot be inserted
            echo"
        <script> alert ('please registered first');
        window.location.href='index.php';
        </script>
        
        ";


           }
        }


    }
    else
    {
        echo"
        <script> alert ('cannot run query1');
        window.location.href='index.php';
        </script>
        
        ";
    }
}
?>
