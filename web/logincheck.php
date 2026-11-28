<?php
session_start();
$conn = mysqli_connect(getenv("DB_HOST") ?: "127.0.0.1", getenv("DB_USER") ?: "root", getenv("DB_PASSWORD") ?: "", getenv("DB_NAME") ?: "hospital") or die('could not connect:');
if (isset($_POST['save'])) 
{
    $username = $_POST['username'];
    $password=$_POST['password'];
    $Manager_flag = 0;
    $patient_qur="select * from patient where Username='$username' and Passwordd='$password'";
    $manager_qur="select * from manager where Username='$username' and Passwordd='$password'";
    $patient_result=mysqli_query($conn,$patient_qur);
    $manager_result=mysqli_query($conn,$manager_qur);
    $patient_count=mysqli_num_rows($patient_result);
    $manager_count=mysqli_num_rows($manager_result);
    if($result=mysqli_query($conn,$patient_qur)){
        while($row=$result->fetch_assoc()){
            $patient = $row['Name'];
        }
    }
    $_SESSION['username'] = $patient;
    if($patient_count>0)
    {
        $count=$patient_count;
        $Manager_flag = 0;
    }
    else
    {
        $count = $manager_count;
        $Manager_flag = 1;
    }
    if($count>0)
    {
        // $data=mysqli_fetch_assoc($result);
        // $_SESSION['Username']=$data['Username'];
        if($Manager_flag==1)
        {
            // Ana manager w el mfrood aroo7 3la el homepage eli feeha zorar ll manager?
            header("Location: Add_employee.html");
        }
        else
        {
            header("Location: HospitalHomePage.php");
        }
    }
    else
    {
        echo '<script type="text/javascript">'; 
        echo 'alert("User not found");';
        echo 'window.location.href = "login.html";';
        echo '</script>';
    }


}



?>