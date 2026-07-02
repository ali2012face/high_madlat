<?php
    session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>تسجيل الدخول</title>
    <meta name="keywords" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <style type="text/css">
        body{background-image: url("../pictures_products/wall.jpg"); background-repeat: round; background-attachment: fixed;}
        .home{font-size: 20px; text-decoration: none; background-color: #3399ff; color: white; padding: 4px; border: 1px solid black; border-radius: 4px;}
	    .home:hover{background-color: yellow; color: black;}
        form {width: 30%; margin: 1% 35%; font-size: 20px; font-weight: 600; font-family: sans-serif;}
        fieldset{background-color: #fff;}
        fieldset img{width: 150px; height: 150px; margin: 0px 33%;}
        input {width: 96%; height: 30px; font-size: 20px; border-radius: 10px; background-color: white;}
        textarea{width: 96%; height: 150px; font-size: 20px; border-radius: 10px; background-color: white;}
        select{font-size: 20px; margin-top: 6px;}
        input[type=submit] {border-radius: 10px; background-color: #3399ff; color: black; border: 2px solid black; font-size: 20px; 
            height: 50px; width: 100%; font-weight: bold;}
        h2{background-color: red; text-align: center; height: 50px; padding-top: 20px;}
        @media (max-width: 650px){
            body{
                background-repeat: revert;
            }
            form{
                width: 100%;
                margin: 1% 0%;
                font-size: 24px;
            }
            fieldset img{
                margin: 0px 18%;
            }
            input{
                height: 40px;
                font-size: 24px;
            }
            input[type=submit]{
                font-size: 24px;
                height: 50px;
            }
        }
    </style>
</head>
    
<body dir="rtl">
<?php
    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
    {
        include("connectionP.php");
        echo'<br/><a class="home" href="admin_home.php">الصفحة الرئيسية</a><br/><br/>';
        if(isset($_GET['id_social_med']))
        {
            $sql_soc_med="SELECT * FROM soc_media WHERE soc_m_id=".$_GET['id_social_med'];
            $res_soc_med=mysqli_query($conn ,$sql_soc_med);
            $row_soc_med=mysqli_fetch_array($res_soc_med);
            
            echo"<div>
                <form class='sign' method='POST' action='save_social_media.php?id_social_med=".$row_soc_med[0]."' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_social_med'>اسم الموقع :</label>
                        <input type='text' name='name_social_med' placeholder='اسم الموقع' required='required' value='".$row_soc_med[1]."'/>

                        <br/>

                        <label for='link_social_med'>رابط الموقع او الرقم :</label>
                        <input type='text' name='link_social_med' placeholder='رابط الموقع' required='required' value='".$row_soc_med[3]."'/>

                        <label for='filename1'>ايقونة موقع التواصل :</label>
                        <input type='file' name='filename' placeholder='ايقونة موقع التواصل' />

                        <br/><br/>

                        <input type='submit' name='send_edit_social_med' value='تعديل بيانات موقع التواصل' />
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_social_media.php' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_social_med'>اسم الموقع :</label>
                        <input type='text' name='name_social_med' placeholder='اسم الموقع' required='required' />

                        <br/>
                        <label for='link_social_med'>رابط الموقع او الرقم :</label>
                        <input type='text' name='link_social_med' placeholder='رابط الموقع' required='required' />
                        <br/><br/>

                        <label for='filename1'>ايقونة موقع التواصل :</label>
                        <input type='file' name='filename' placeholder='ايقونة موقع التواصل' required='required' />

                        <br/><br/>

                        <input type='submit' name='send_social_med' value='اضافة موقع التواصل' />
                    </fieldset>
                </form>
            </div>";
        }
    }
    else
    {
        header("location: log_out.php");
    }
?>
</body>
</html>