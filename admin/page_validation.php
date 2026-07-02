<?php
	session_start();
	include("connectionP.php");

	if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass'])) 
	{
        $phone=$_SESSION['sessionno_phone'];
        $email=$_SESSION['sessionu_email'];

        $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
        $result_u_id=mysqli_query($conn,$user_id);
        $row=mysqli_fetch_array($result_u_id);
        
        if($row[7]=="Trader")
        {
            header("location: admin_trader.php");
        }
		if($row[7]=="Admin")
        {
            header("location: admin_home.php");
        }
	}
	else
	{
		$no_phone="SELECT * FROM users WHERE no_phone='".$_POST['u_email']."' and pass='".$_POST['pass']."' ";
		$res_no_phone=mysqli_query($conn, $no_phone);
		echo($_POST['u_email']);
		if ($res_no_phone->num_rows > 0)
		{
			$row=mysqli_fetch_array($res_no_phone);
			$_SESSION['session_id']=$row['u_id'];
			$_SESSION['sessionname']=$row['name'];
			$_SESSION['sessionlastname']=$row['lastname'];
			$_SESSION['sessionno_phone']=$row['no_phone'];
			$_SESSION['sessionu_email']=$row['u_email'];
			$_SESSION['sessionpass']=$row['pass'];
            
            if($row[7]=="Trader")
            {
                header("location: admin_trader.php");
            }
            if($row[7]=="Admin")
            {
                header("location: admin_home.php");
            }
            
		}
		else
		{
			$u_email="SELECT * FROM users WHERE u_email='".$_POST['u_email']."' and pass='".$_POST['pass']."' ";
			$res_u_email=mysqli_query($conn, $u_email);
			if ($res_u_email->num_rows > 0)
			{
				$row=mysqli_fetch_array($res_u_email);
				$_SESSION['sessionname']=$row['name'];
				$_SESSION['sessionlastname']=$row['lastname'];
				$_SESSION['sessionno_phone']=$row['no_phone'];
				$_SESSION['sessionu_email']=$row['u_email'];
				$_SESSION['sessionpass']=$row['pass'];
                
                if($row[7]=="Trader")
                {
                    header("location: admin_trader.php");
                }
                if($row[7]=="Admin")
                {
                    header("location: admin_home.php");
                }
			}
			else
			{
				header("location: log_in.php?er=1");
			}
		}
	}
?>