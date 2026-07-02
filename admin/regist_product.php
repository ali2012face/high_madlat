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
        form {width: 30%; margin: 1% 35%; font-size: 20px; font-weight: 600; font-family: sans-serif;}
        .home{font-size: 20px; text-decoration: none; background-color: #3399ff; color: white; padding: 4px; border: 1px solid black; border-radius: 4px;}
	    .home:hover{background-color: yellow; color: black;}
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
    <!-- <script type="text/javascript" src="../ckeditor_3.4/ckeditor/ckeditor.js"></script> -->
    <script type="text/javascript">
        CKEDITOR.replace( 'editor1',
		{
			fullPage : true,
			uiColor : '#efe8ce'
		});
    </script>

    <script type="text/javascript" src="../tinymce_8.6.0_dev/tinymce/js/tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: '#my-editor', // Matches the ID of your textarea
            plugins: 'lists link image table code help wordcount', // Features you want to add
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code',
            license_key: 'gpl'
        });
    </script>
</head>
    
<body dir="rtl">
<?php
    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
    {
        include("connectionP.php");
        echo'<br/><a class="home" href="admin_home.php">الصفحة الرئيسية</a><br/><br/>';
        if(isset($_GET['id_prod']))
        {
            $sql_prod="SELECT * FROM products WHERE cate_id=".$_GET['id_prod'];
            $res_prod=mysqli_query($conn ,$sql_prod);
            $row_prod=mysqli_fetch_array($res_prod);
            echo"<div>
                <form class='sign' method='POST' action='save_product.php?id_prod=".$row_prod[0]."' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>اضافة مقال </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_prod'>عنوان المنشور:</label>
                        <input type='text' name='name_prod' placeholder='عنوان المنشور' required='required' value='".$row_prod[1]."'/>

                        <label for='meta_title'>العنوان:</label>
                        <input type='text' name='meta_title' placeholder='العنوان' required='required' value='".$row_prod[6]."'/>

                        <label for='meta_link'>كلمات الرابط :</label>
                        <input type='text' name='meta_link' placeholder='كلمات الرابط' required='required' value='".$row_prod[7]."'/>

                        <label for='meta_keyword'>الكلمات المفتاحية:</label>
                        <input type='text' name='meta_keyword' placeholder='الكلمات المفتاحية' required='required' value='".$row_prod[8]."'/>

                        <label for='meta_desc'>وصف قصير:</label>
                        <input type='text' name='meta_desc' placeholder='وصف قصير' required='required' value='".$row_prod[9]."'/>

                        <br/>

                        <label for='desc_prod'> المقال:</label><br/>
                        <textarea name='desc_prod' class='ckeditor' id='my-editor' placeholder='المقال' required='required'>".$row_prod[2]."</textarea>
                        <br/>

                        <label for='categ_prod'>الصنف:</label>";
                        $sql="SELECT * FROM category_product";
                        $res=mysqli_query($conn ,$sql);
                    echo'<select name="categ_prod">';
                        while ($row=mysqli_fetch_array($res))
                            {
                                if($row[0]==$row_prod[3])
                                {
                                    echo "<option selected='$row[0]' value='$row[0]'>$row[1]</option>";
                                }
                                else
                                {
                                    echo "<option value='$row[0]'>$row[1]</option>";
                                }
                            }

                    echo"</select>";
//                        <br/><br/>
//
//                        <label for='pict_prod'>صور المنتج :</label>
//                        <input type='file' name='pict_prod[]' multiple='multiple' accept='image/*' placeholder='صور المنتج' required='required' />

                    echo"<br/><br/>

                        <input type='submit' name='send_edit_prod' value='تعديل البيانات ' />
                    </fieldset>
                </form>
            </div>";
        }
        else
        {
            echo"<div>
                <form class='sign' method='POST' action='save_product.php' enctype='multipart/form-data'>
                    <fieldset>
                        <legend>اضافة مقال </legend>
                        <img src='../icons/profile_black.png'/><br/>

                        <label for='name_prod'>عنوان المنشور:</label>
                        <input type='text' name='name_prod' placeholder='عنوان المنشور' required='required'/>

                        <label for='meta_title'>العنوان:</label>
                        <input type='text' name='meta_title' placeholder='العنوان' required='required'/>

                        <label for='meta_link'>كلمات الرابط:</label>
                        <input type='text' name='meta_link' placeholder='كلمات الرابط' required='required'/>

                        <label for='meta_keyword'>الكلمات المفتاحية:</label>
                        <input type='text' name='meta_keyword' placeholder='الكلمات المفتاحية' required='required'/>

                        <label for='meta_desc'>وصف قصير:</label>
                        <input type='text' name='meta_desc' placeholder='وصف قصير' required='required'/>

                        <br/>

                        <label for='desc_prod'> المقال:</label><br/>
                        <textarea name='desc_prod' class='ckeditor' id='my-editor'></textarea>
                        <br/>

                        <label for='categ_prod'>الصنف:</label>";
                        $sql="SELECT * FROM category_product";
                        $res=mysqli_query($conn ,$sql);
                    echo'<select name="categ_prod">';
                        while ($row=mysqli_fetch_array($res))
                            {
                                echo "<option value='$row[0]'>$row[1]</option>";
                            }

                    echo"</select>
                        <br/><br/>

                        <label for='pict_prod'>صور المنتج :</label>
                        <input type='file' name='pict_prod[]' multiple='multiple' accept='image/*' placeholder='صور المنتج' required='required' />

                        <br/><br/>

                        <input type='submit' name='send_prod' value='اضافة مقال' />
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