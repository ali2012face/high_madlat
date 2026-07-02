<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>تسجيل الخروج</title>
</head>

<body>
<?php
	session_start();
	if((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
	{
		$_SESSION[]=array();
		session_destroy();
		if (isset($_GET['er'])==4) 
		{
			header("location: log_in.php?er=4");
		}
		else
		{
			header("location: log_in.php?er=2");
		}
		if ($_GET['er']==5)
		{
            session_destroy();
			header("location: log_in.php?er=5");
		}
		
	}
	else
	{
		header("location: log_in.php?er=3");
	}
?>
</body>
</html>