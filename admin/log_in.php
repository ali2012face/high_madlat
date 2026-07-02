<!DOCTYPE html>
<?php ob_start(); ?>
<html>
<head>
	<title>Login</title>
	<style type="text/css">
		/*body{background-image: url("pictures/wall.jpg"); round; background-attachment: fixed;}*/
		form{font-size: 20px; background-color: #C6D8F0; width: 500px; height: 200px; margin: 100px 30%; padding: 10px 20px; 
			border: 2px solid black;}
		input{font-size: 20px; width: 95%; height: 30px;}
		h2{background-color: red; text-align: center; height: 30px; padding-top: 6px; width: 40%; margin-right: 30%;}
		.send{border-radius: 4px; background-color: #3399ff; color: black; border: 2px solid black; font-weight: bold; height: 40px;}
		.send:hover{background-color: yellow;}
	</style>
</head>
<body dir="rtl" style="background-color: #f2f2f2;">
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
        
        if($row[7]=="Trader" AND $row[8]==1)
        {
            header("location: admin_trader.php");
        }
		elseif($row[7]=="Admin" AND $row[8]==1)
        {
            header("location: admin_home.php");
        }
        else
        {
            
        }
	}
	else
	{
		echo "<form method='post' action='page_validation.php'>
				<label> رقم التلفون  او الايميل<input type='text' name='u_email'></label><br/><br/>
				<label>كلمة المرور<input type='password' name='pass'></label><br/><br/>
				
				<input class='send' type='submit' value='تسجيل الدخول'/>
		</form>";
	}
?>

<?php
	if (isset($_GET['er']))
	{
		switch ($_GET['er'])
		{
			case 1:
			echo "<h2>اسم المستخدم او كلمة المرور خاطئة</h2>";
			break;
				
			case 2:
				echo "<h2>تم تسجيل الخروج</h2>";
				break;
				
			case 3:
				echo "<h2>وصول غير مخول</h2>";
				break;
			
			case 4:
				echo "<h2>هذا الحساب مقفل</h2>";
				break;

			case 5:
				echo "<h2>هذا الحساب لم يُفعل</h2>";
				break;

			default:
				break;
		}
	}

ob_end_flush();
?>
</body>
</html>