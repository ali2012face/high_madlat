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
            div#mceu_11{
                width: 400px;
            }
        }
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
    
<body dir="rtl">
<?php
    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
    {
        include("connectionP.php");
        echo'<br/><a class="home" href="admin_home.php">الصفحة الرئيسية</a><br/><br/>';
        if(isset($_GET['id_cat_prod']))
        {
            $sql_cat_prod="SELECT * FROM category_product WHERE cate_id=".$_GET['id_cat_prod'];
            $res_cat_prod=mysqli_query($conn ,$sql_cat_prod);
            $row_cat_prod=mysqli_fetch_array($res_cat_prod);
            
            echo"<div>
                <form class='sign' method='POST' action='save_categ_prod.php?id_cat_prod=".$row_cat_prod[0]."' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_shop'>اسم الصنف :</label>
                        <input type='text' name='name_categ' placeholder='اسم الصنف' required='required' value='".$row_cat_prod[1]."'/>

                        <label for='meta_desc'> وصف قصير :</label>
                        <input type='text' name='meta_desc' placeholder='وصف قصير' required='required' value='".$row_cat_prod[7]."'/>

                        <label for='meta_keyword'>الكلمات المفتاحية :</label>
                        <input type='text' name='meta_keyword' placeholder='الكلمات المفتاحية' required='required' value='".$row_cat_prod[8]."'/>

                        <label for='slug'>كلمات الرابط :</label>
                        <input type='text' name='slug' placeholder='كلمات الرابط' required='required' value='".$row_cat_prod[9]."'/>

                        <br/><br/>

                        <label for='filename1'>ايقونة او صورة للقسم :</label>
                        <input type='file' name='filename' placeholder='ايقونة او صورة القسم' />

                        <br/><br/>
                        <label for='categ_desc'>وصف القسم  :</label>
                        <textarea name='categ_desc' class='ckeditor' id='editor'>$row_cat_prod[6]</textarea>
                        <br/><br/>

                        <input type='submit' name='send_edit_cat_prod' value='تعديل بيانات الصنف' />
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_categ_prod.php' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>التسجيل </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_shop'>اسم الصنف :</label>
                        <input type='text' name='name_categ' placeholder='اسم الصنف' required='required'/>

                        <label for='meta_desc'> وصف قصير :</label>
                        <input type='text' name='meta_desc' placeholder='وصف قصير' required='required'/>

                        <label for='meta_keyword'>الكلمات المفتاحية :</label>
                        <input type='text' name='meta_keyword' placeholder='الكلمات المفتاحية' required='required'/>

                        <label for='slug'>كلمات الرابط :</label>
                        <input type='text' name='slug' placeholder='كلمات الرابط' required='required'/>

                        <br/><br/>

                        <label for='filename1'>ايقونة او صورة للقسم :</label>
                        <input type='file' name='filename' placeholder='ايقونة او صورة القسم' required='required'/>

                        <br/><br/>
                        <label for='categ_desc'>وصف القسم  :</label>
                        <textarea name='categ_desc' class='ckeditor' id='editor'></textarea>
                        <br/><br/>

                        <input type='submit' name='send_cat_prod' value='اضافة صنف'/>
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