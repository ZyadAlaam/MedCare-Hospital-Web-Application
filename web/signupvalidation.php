<?php 
session_start();

$conn = mysqli_connect(getenv("DB_HOST") ?: "127.0.0.1", getenv("DB_USER") ?: "root", getenv("DB_PASSWORD") ?: "", getenv("DB_NAME") ?: "hospital") or die('could not connect:');



if(isset($_POST['save']))
{
   
    $email=$_POST['email'];
    $E_pattern="/^[a-zA-Z0-9.]{3,}@[a-zA-Z]+[.]{1}[a-zA-Z]+$/";
    $password=$_POST['password'];
    $P_pattern = "/^[a-zA-Z0-9_*]{7,25}$/";
    $Fname=$_POST['Fname'];
    $FN_pattern = "/^[a-zA-Z]{2,}$/";
    $Lname=$_POST['Lname'];
    $LN_pattern = "/^[a-zA-Z]{2,}$/";
    $username=$_POST['username'];
    $UN_pattern ="/^[a-zA-Z0-9_]{3,}$/";
    if(!preg_match($FN_pattern,$Fname)){
        echo '<script type="text/javascript">'; 
        echo 'alert("First Name is not valid.");'; 
        echo 'window.location.href = "sign_up.html;';
        echo '</script>';
    }
    elseif(!preg_match($LN_pattern,$Lname)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Last Name is not valid.");'; 
        echo 'window.location.href = "sign_up.html;';
        echo '</script>';
    }
    elseif(!preg_match($E_pattern,$email)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Email is not valid.");'; 
        echo 'window.location.href = "sign_up.html";';
        echo '</script>';
    }
    elseif(!preg_match($UN_pattern,$username)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Username is not valid.");'; 
        echo 'window.location.href = "sign_up.html;';
        echo '</script>';
    }
    elseif(!preg_match($P_pattern,$password)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Password is not valid.");'; 
        echo 'window.location.href = "sign_up.html";';
        echo '</script>';
    }
   
   
    
    else{
        $qur="select Username, Passwordd from patient where Username='$email' and Passwordd='$password'";
        $result=mysqli_query($conn,$qur);
        $count=mysqli_num_rows($result);
        if ($count>0) 
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("User already exist");'; 
            echo 'window.location.href = "sign_up.html";';
            echo '</script>';
        
        }
        else
        {
            
            $q="INSERT INTO patient (`Patient_ID`, `Name`, `DOB`, `Gender`, `Username`, `Passwordd`) VALUES ('".$_POST['Fname']."','".$_POST['Lname']."','".$_POST['email']."','".$_POST['password']."','".$_POST['Username']."','".$_POST['Cpassword']."')";
            $result=mysqli_query($conn,$q);
            echo '<script type="text/javascript">'; 
            echo 'alert("Account created successfully!!!");'; 
            echo 'window.location.href = "login.html";';
            echo '</script>';
            
        }
    }
}


?>