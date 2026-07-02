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
        if(isset($_GET['id_offer_prod']))
        {
            $sql_offer_prod="SELECT * FROM offers_prod WHERE offer_id=".$_GET['id_offer_prod'];
            $res_offer_prod=mysqli_query($conn ,$sql_offer_prod);
            $row_offer_prod=mysqli_fetch_array($res_offer_prod);
            
            echo"<div>
                <form class='sign' method='POST' action='save_offer_prod.php?id_offer_prod=".$row_offer_prod[0]."' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_offer'>اسم العرض :</label>
                        <input type='text' name='name_offer' placeholder='اسم العرض' required='required' value='".$row_offer_prod[1]."'/>

                        <br/>

                        <label for='add_shop'>العرض يتبع قسم :</label>";
                        $sql="SELECT * FROM category_product";
                        $res=mysqli_query($conn ,$sql);
                    echo'<select name="category">';
                        while ($row=mysqli_fetch_array($res))
                            {
                                if($row[0]==$row_offer_prod[3])
                                {
                                    echo "<option selected='$row[0]' value='$row[0]'>$row[1]</option>";
                                }
                                else
                                {
                                    echo "<option value='$row[0]'>$row[1]</option>";
                                }
                            }

                    echo"</select><br/>
                        <label for='state'>حالة العرض :</label>
                        <select name='state'>";
                            if($row_offer_prod[4]=="Y")
                            {
                                echo"<option selected='Y' value='Y'>مفعل</option>";
                                echo"<option value='N'>غير مفعل</option>";
                            }
                            elseif($row_offer_prod[4]=="N")
                            {
                                echo"<option value='Y'>مفعل</option>";
                                echo"<option selected='N' value='N'>غير مفعل</option>";
                            }
                    echo"</select>
                        <br/><br/>
                        <label for='filename1'>صورة العرض :</label>
                        <input type='file' name='filename' placeholder='صورة العرض' />

                        <br/><br/>

                        <input type='submit' name='send_edit_offer_prod' value='تعديل بيانات العرض' />
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_offer_prod.php' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_offer'>اسم العرض :</label>
                        <input type='text' name='name_offer' placeholder='اسم العرض' required='required' />

                        <br/>

                        <label for='add_shop'>العرض يتبع قسم :</label>";
                        $sql="SELECT * FROM category_product";
                        $res=mysqli_query($conn ,$sql);
                    echo'<select name="category">';
                        while ($row=mysqli_fetch_array($res))
                            {
                                echo "<option value='$row[0]'>$row[1]</option>";
                            }

                    echo"</select>
                        <br/><br/>
                        <label for='add_state'>الحالة :</label>
                        <select name='state'>
                            <option value='Y'>مفعل</option>
                            <option value='N'>غير مفعل</option>
                        </select><br/><br/>
                        <label for='filename1'>صورة العرض :</label>
                        <input type='file' name='filename' placeholder='صورة العرض' required='required' />

                        <br/><br/>

                        <input type='submit' name='send_offer_prod' value='اضافة العرض' />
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