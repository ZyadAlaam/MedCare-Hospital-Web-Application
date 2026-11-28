<?php 
session_start();

$conn = mysqli_connect(getenv("DB_HOST") ?: "127.0.0.1", getenv("DB_USER") ?: "root", getenv("DB_PASSWORD") ?: "", getenv("DB_NAME") ?: "hospital") or die('could not connect:');



if(isset($_POST['save']))
{
   
    $name=$_POST["name"];
    $N_pattern= "/^[a-zA-Z\s]{2,}$/";
    $phone=$_POST['phone'];
    $PN_pattern = "/^[0]{1}[1]{1}[0-9]{9}$/";
    $email=$_POST['email'];
    $E_pattern = "/^[a-zA-Z0-9.]{3,}@[a-zA-Z]+[.]{1}[a-zA-Z]+$/";
    $empid=$_POST['emp_id'];
    $Emp_pattern = "/^[0-9]{1,6}$/";
    $salary=$_POST['sal'];
    $S_pattern = "/^[0-9]{4,6}$/";
    $job=$_POST['job'];
    
    if($name=="" or $phone=="" or $email=="" or $empid=="" or $salary==""){
        echo '<script type="text/javascript">'; 
        echo 'alert("All fields are required.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    elseif(!preg_match($N_pattern,$name)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Name is not valid.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    elseif(!preg_match($PN_pattern,$phone)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Phone is not valid.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    elseif(!preg_match($E_pattern,$email)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Email is not valid.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    elseif(!preg_match($Emp_pattern,$empid)){
        echo '<script type="text/javascript">'; 
        echo 'alert("Emp_ID is not valid.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    elseif(!preg_match($S_pattern,$salary)){
        echo '<script type="text/javascript">'; 
        echo 'alert("salary is not valid.");'; 
        echo 'window.location.href = "Add_employee.html";';
        echo '</script>';
    }
    if($job=="Doctor")
    {
        $qur="select * from doctor where EMP_ID='$empid'";
        $result=mysqli_query($conn,$qur);
        $count=mysqli_num_rows($result);
        if ($count>0) 
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("Doctor already exist");'; 
            echo 'window.location.href = "Add_employee.html";';
            echo '</script>';
        
        }
        else
        {
            
            $q="INSERT INTO doctor (`EMP_ID`, `Name`, `Phone number`, `Email`, `Salary`, `Speciality`) VALUES ('".$_POST['emp_id']."','".$_POST['name']."','".$_POST['phone']."','".$_POST['email']."','".$_POST['sal']."','".$_POST['speciality']."')";
            $result=mysqli_query($conn,$q);
            echo '<script type="text/javascript">'; 
            echo 'alert("Doctor inserted successfully!!!");'; 
            echo 'window.location.href = "Add_employee.html";';
            echo '</script>';
            
        }
    }
    elseif($job=="Nurse"){
        $qur="select * from nurse where EMP_ID='$empid'";
        $result=mysqli_query($conn,$qur);
        $count=mysqli_num_rows($result);
        if ($count>0) 
        {
            echo '<script type="text/javascript">'; 
            echo 'alert("Nurse already exist");'; 
            echo 'window.location.href = "Add_employee.html";';
            echo '</script>';
        
        }
        else
        {
            
            $q="INSERT INTO nurse (`EMP_ID`, `Name`, `Phone_number`, `Salary`, `email`) VALUES ('".$_POST['emp_id']."','".$_POST['name']."','".$_POST['phone']."','".$_POST['sal']."','".$_POST['email']."')";
            $result=mysqli_query($conn,$q);
            echo '<script type="text/javascript">'; 
            echo 'alert("Nurse inserted successfully!!!");'; 
            echo 'window.location.href = "Add_employee.html";';
            echo '</script>';
            
        }
    }
    // else{
    //     $qur="select * from employee where EMP_ID='$empid'";
    //     $result=mysqli_query($conn,$qur);
    //     $count=mysqli_num_rows($result);
    //     if ($count>0) 
    //     {
    //         echo '<script type="text/javascript">'; 
    //         echo 'alert("employee already exist");'; 
    //         echo 'window.location.href = "Add_employee.html";';
    //         echo '</script>';
        
    //     }
    //     else
    //     {
            
    //         $q="INSERT INTO employee (`EMP_ID`, `Name`, `Salary`, `Phonenumber`, `Email`, `Job`) VALUES ('".$_POST['emp_id']."','".$_POST['name']."','".$_POST['sal']."','".$_POST['phone']."','".$_POST['email']."','".$_POST['job']."')";
    //         $result=mysqli_query($conn,$q);
    //         echo '<script type="text/javascript">'; 
    //         echo 'alert("User inserted successfully!!!");'; 
    //         echo 'window.location.href = "Add_employee.html";';
    //         echo '</script>';
            
    //     }
    // }
}


?>