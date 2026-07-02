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
        if(isset($_GET['id_users']))
        {
            $sql_user="SELECT * FROM users WHERE u_id=".$_GET['id_users'];
            $res_user=mysqli_query($conn ,$sql_user);
            $row_user=mysqli_fetch_array($res_user);
            
            echo"<div>
                <form class='sign' method='POST' action='save_user.php?id_users=".$row_user[0]."'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>
                        <label for='firstname'>الاسم الاول:</label>
                        <input type='text' name='firstname' placeholder='الاسم الاول' required='required' value='".$row_user[1]."'/>

                        <br/>

                        <label for='lastname'>الاسم الاخير:</label>
                        <input type='text' name='lastname' placeholder='الاسم الاخير' required='required' value='".$row_user[2]."'/>

                        <br/>

                        <label for='ph_number'>رقم التلفون:</label>
                        <input type='number' name='ph_number' placeholder='رقم التلفون' required='required' value='".$row_user[3]."'/>

                        <br/>

                        <label for='u_email'>الايميل :</label>
                        <input type='email' name='u_email' placeholder='الايميل ' required='required' value='".$row_user[4]."'/>

                        <br/>

                        <label for='u_pass'>كلمة المرور :</label>
                        <input type='password' name='u_pass' placeholder='كلمة المرور ' required='required' value='".$row_user[5]."'/>

                        <br/><br/>

                        <input type='submit' name='send_edit_user' value='تعديل بيانات المستخدم'/>
                    </fieldset>
                </form>
            </div>";
        }
        elseif(isset($_GET['id_setting_user']))
        {
            $sql_user="SELECT * FROM users WHERE u_id=".$_GET['id_setting_user'];
            $res_user=mysqli_query($conn ,$sql_user);
            $row_user=mysqli_fetch_array($res_user);
            
            echo"<div>
                <form class='sign' method='POST' action='save_user.php?id_setting_user=".$row_user[0]."'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>
                        <label for='firstname'>الاسم الاول:</label>
                        <input type='text' name='firstname' placeholder='الاسم الاول' required='required' value='".$row_user[1]."'/>

                        <br/>

                        <label for='lastname'>الاسم الاخير:</label>
                        <input type='text' name='lastname' placeholder='الاسم الاخير' required='required' value='".$row_user[2]."'/>

                        <br/>

                        <label for='ph_number'>رقم التلفون:</label>
                        <input type='number' name='ph_number' placeholder='رقم التلفون' required='required' value='".$row_user[3]."'/>

                        <br/>

                        <label for='u_email'>الايميل :</label>
                        <input type='email' name='u_email' placeholder='الايميل ' required='required' value='".$row_user[4]."'/>

                        <br/>

                        <label for='u_pass'>كلمة المرور :</label>
                        <input type='password' name='u_pass' placeholder='كلمة المرور ' required='required' value='".$row_user[5]."'/>

                        <br/><br/>

                        <input type='submit' name='send_edit_current_user' value='تعديل بيانات المستخدم'/>
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_user.php'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>
                        <label for='firstname'>الاسم الاول:</label>
                        <input type='text' name='firstname' placeholder='الاسم الاول' required='required' />

                        <br/>

                        <label for='lastname'>الاسم الاخير:</label>
                        <input type='text' name='lastname' placeholder='الاسم الاخير' required='required' />

                        <br/>

                        <label for='ph_number'>رقم التلفون:</label>
                        <input type='number' name='ph_number' placeholder='رقم التلفون' required='required' />

                        <br/>

                        <label for='u_email'>الايميل :</label>
                        <input type='email' name='u_email' placeholder='الايميل ' required='required' />

                        <br/>

                        <label for='u_pass'>كلمة المرور :</label>
                        <input type='password' name='u_pass' placeholder='كلمة المرور ' required='required' />

                        <br/><br/>

                        <input type='submit' name='send_user' value='اضافة مستخدم' />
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