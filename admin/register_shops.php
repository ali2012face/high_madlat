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
        if(isset($_GET['id_store']))
        {
            $sql_store="SELECT * FROM store_t WHERE store_id=".$_GET['id_store'];
            $res_store=mysqli_query($conn ,$sql_store);
            $row_store=mysqli_fetch_array($res_store);
            
            echo"<div>
                <form class='sign' method='POST' action='save_shop.php?id_store=".$row_store[0]."' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_shop'>اسم المحل او المركز التجاري :</label>
                        <input type='text' name='name_shop' placeholder='اسم المركز التجاري ' required='required' value='".$row_store[1]."'/>

                        <br/>

                        <label for='add_shop'>عنوان المحل او المركز التجاري :</label>
                        <input type='text' name='add_shop' placeholder='عنوان المركز التجاري ' required='required' value='".$row_store[2]."'/>

                        <br/>

                        <label for='ph_number_shop'>رقم تلفون المركز:</label>
                        <input type='number' name='ph_number_shop' placeholder='رقم تلفون المركز' required='required' value='".$row_store[3]."'/>

                        <br/>

                        <label for='desc_shop'> وصف مختصر عن المركز:</label><br/>
                        <textarea name='desc_shop' placeholder='وصف مختصر عن المركز' required='required'>".$row_store[4]."</textarea>
                        <br/>

                        <label for='comm_reg_shop'>رقم السجل التجاري حق المركز  :</label>
                        <input type='text' name='comm_reg_shop' placeholder='رقم السجل التجاري حق المركز' required='required' value='".$row_store[6]."'/>
                        <br/>

                        <label for='filename1'>صورة السجل التجاري :</label>
                        <input type='file' name='filename' placeholder='صورة السجل التجاري'/>

                        <br/><br/>

                        <input type='submit' name='send_edit_shop' value='اضافة محل' />
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_shop.php' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_shop'>اسم المحل او المركز التجاري :</label>
                        <input type='text' name='name_shop' placeholder='اسم المركز التجاري ' required='required' />

                        <br/>

                        <label for='add_shop'>عنوان المحل او المركز التجاري :</label>
                        <input type='text' name='add_shop' placeholder='عنوان المركز التجاري ' required='required' />

                        <br/>

                        <label for='ph_number_shop'>رقم تلفون المركز:</label>
                        <input type='number' name='ph_number_shop' placeholder='رقم تلفون المركز' required='required' />

                        <br/>

                        <label for='desc_shop'> وصف مختصر عن المركز:</label><br/>
                        <textarea name='desc_shop' placeholder='وصف مختصر عن المركز' required='required'></textarea>
                        <br/>

                        <label for='comm_reg_shop'>رقم السجل التجاري حق المركز  :</label>
                        <input type='text' name='comm_reg_shop' placeholder='رقم السجل التجاري حق المركز  ' required='required' />
                        <br/>

                        <label for='filename1'>صورة السجل التجاري :</label>
                        <input type='file' name='filename' placeholder='صورة السجل التجاري' required='required' />

                        <br/><br/>

                        <input type='submit' name='send_shop' value='اضافة محل' />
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