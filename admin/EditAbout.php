<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>من نحن</title>
    <link rel="shortcut icon" href="../logo/asser_logo.png" />
	  <style type="text/css">
      .home{font-size: 20px; text-decoration: none; background-color: #3399ff; color: white; padding: 4px; border: 1px solid black; border-radius: 4px;}
      .home:hover{background-color: yellow; color: black;}
      table{font-size: 20px; border: 2px solid #00AF50; padding-right: 4px; background-color: #C6D8F0; margin-right: 25%;
      	margin-top: 3%; width: 600px;}
      table tr{}
      table tr td{}
      textarea{font-size: 20px; margin-top: 6px; width: 95%; height: 400px;}
      .box{width: 95%; height: 30px; font-size: 20px; border-radius: 10px; border: 2px solid #00AF50; padding-right: 4px;}
      .check{height: 30px; width: 30px;}
      .btn{border-radius: 4px; background-color: #3399ff; color: black; border: 2px solid black; font-size: 24px; 
          font-weight: bold; height: 50px; width: 100%;}
      .btn:hover{background-color: yellow;}
    </style>
    <script type="text/javascript" src="../ckeditor_3.4/ckeditor/ckeditor.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace( 'editor1',
		{
			fullPage : true,
			uiColor : '#efe8ce'
		});
    </script>
</head>

<body dir="rtl" style="background-color: #f2f2f2;">
<?php
	session_start();
	if(!isset($_SESSION['sessionno_phone']) or !isset($_SESSION['sessionpass']))
	{	
		header("location: login.php");
	}
?>
  <br/><a class="home" href="admin_home.php">الصفحة الرئيسية</a><br/><br/>
<?php
	include("connectionP.php");

	$sql="SELECT * FROM about_t WHERE about_id=".$_REQUEST['id'];
	$res=mysqli_query($conn, $sql);
	$row=mysqli_fetch_array($res);
?>
    <form method="post" action="EditAbout.php?id=<?php echo $row[0]; ?>">
      <table>
    		<tr>
    			<td>من نحن</td>
    			<td colspan="3"><textarea name="disc" class='ckeditor' id='editor' required="required"><?php echo $row[1]; ?></textarea></td>
    		</tr>
      	<tr>
      		<td colspan="4"><input type="submit" class="btn" name="submit" value="تعديل" /></td>
      	</tr>
      </table>
    </form>
    <?php
        if(isset($_POST['submit']))
        {
            $about="UPDATE about_t SET 	about_us='".$_POST['disc']."' WHERE about_id=".$_REQUEST['id'];
            if(mysqli_query($conn, $about))
            {
                header("location: admin_home.php");
            }
        }
    ?>
</body>
</html>