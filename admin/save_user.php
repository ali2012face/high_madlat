<?php
     session_start();
	include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_user']))
    {
        $sql="INSERT INTO users(name,lastname,no_phone,u_email,pass,user_date) VALUES('".$_POST['firstname']."', '".$_POST['lastname']."', ".$_POST['ph_number'].", '".$_POST['u_email']."', '".$_POST['u_pass']."','".date("Y-m-d")."')";
        if(mysqli_query($conn, $sql))
        {
            header("location: admin_home.php");
        }
    }
// Edit of Users
    if(isset($_POST['send_edit_user']))
    {
        $update_user="UPDATE users SET name='".$_POST['firstname']."', lastname='".$_POST['lastname']."', no_phone=".$_POST['ph_number'].", u_email='".$_POST['u_email']."', pass='".$_POST['u_pass']."' WHERE u_id=".$_REQUEST['id_users'];
        if(mysqli_query($conn, $update_user))
        {
            header("location: admin_home.php");
        }
    }
// Edit of current Users
    if(isset($_POST['send_edit_current_user']))
    {
        $update_user="UPDATE users SET name='".$_POST['firstname']."', lastname='".$_POST['lastname']."', no_phone=".$_POST['ph_number'].", u_email='".$_POST['u_email']."', pass='".$_POST['u_pass']."' WHERE u_id=".$_REQUEST['id_setting_user'];
        if(mysqli_query($conn, $update_user))
        {
            header("location: admin_home.php");
        }
    }
?>