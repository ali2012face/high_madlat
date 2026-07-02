<!DOCTYPE html>
<html lang="ar">
<?php session_start(); ?>
<head>
    <title>العالم الراقي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <link rel="stylesheet" type="text/css" href="../css/mawjood.css"/>
    <link rel="shortcut icon" href="../logo/al_rowad.png" />
    <link rel="stylesheet" href="../products/css/lightslider.css">
    <script src="../products/js/jquery.1.9.1.min.js"></script>
    <script src="../products/js/lightslider.js"></script>
    <style>
        .home{
            font-size: 20px; 
            text-decoration: none; 
            background-color: #3399ff; 
            color: white; padding: 4px; 
            border: 1px solid black; 
            border-radius: 4px;
            margin: 2px 30px;
        }
	    .home:hover{
            background-color: yellow; 
            color: black;}
    	ul{
			list-style: none outside none;
		    padding-left: 0;
            margin: 0;
		}
        .del_pict {
            position: absolute;
        }
        .demo .item{
            margin-bottom: 60px;
            direction: ltr;
        }
        .gallery{
            height: 400px;
        }
        #image-gallery{
            height: 400px;
        }
        .lSSlideOuter .lSPager.lSGallery img{
            width: 100%;
            height: 100%;
        }
        .lSSlideOuter .lSPager.lSGallery li{
            height: 40px;
        }
		.content-slider li{
		    background-color: #ed3020;
		    text-align: center;
		    color: #FFF;
		}
		.content-slider h3 {
		    margin: 0;
		    padding: 70px 0;
            
		}
		.demo{
			width: 475px;
/*            margin-left: 30%;*/
            direction: ltr;
            height: 450px;
            margin: 10px 20px 0px 0px;
            
		}
        form{
/*            padding: 10px 30px;*/
        }
        #file_input_label{
            cursor: pointer;
            border: 1px solid #cccccc;
            border-radius: 5px;
            padding: 5px 15px;
/*            margin: 5px;*/
            background: #dddddd;
            display: inline-block;
/*            background-color: #4CAF50;*/
            color: #000;
            font-size: 18px;
/*            cursor: pointer;*/
/*            border: 1px solid green;*/
/*            width: 100px;*/
/*            height: 30px;*/
        }
        #file_input_label:hover{
            color: #fff;
            background-color: #3e8e41;
        }
        .button_add_photo{
            padding: 10px 30px;
        }
        .button_add_photo form input{
/*
            width: 100px;
            height: 30px
*/
        }
        .button_add_photo form input[type=submit]{
            cursor: pointer;
            background-color: #4CAF50;
            border: 1px solid green;
            color: #fff;
            font-size: 18px;
            border-radius: 5px;
            padding: 5px 15px;
            width: 170px;
        }
        .button_add_photo form input[type=submit]:hover{
            background-color: #3e8e41;
        }
        .button_add_photo form input::file-selector-button{
            display: none;
            background-color: #4CAF50;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            border: 1px solid green;
            width: 100px;
            height: 30px
        }
        .button_add_photo form input::file-selector-button:hover{
/*            background-color: #3e8e41;*/
        }
        .detail_text{
            margin: 14px 30px;
        }
        @media (max-width: 650px){
            .demo{
                width: 100%;
/*                height: 200px;*/
            }
        }
    </style>
    <script>
    	 $(document).ready(function() {
			$("#content-slider").lightSlider({
                loop:true,
                keyPress:true
            });
            $('#image-gallery').lightSlider({
                gallery:true,
                item:1,
                thumbItem:9,
                slideMargin: 0,
                speed:500,
                auto:true,
                loop:true,
                onSliderLoad: function() {
                    $('#image-gallery').removeClass('cS-hidden');
                }  
            });
		});
    </script>
</head>
<body dir="rtl" style="background-color: #f2f2f2;">
    
    <?php  
    
    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
    {
        echo'<br/><a class="home" href="admin_home.php">الصفحة الرئيسية</a><br/><br/>';
        include("../admin/connectionP.php");
        echo '<div class="demo">
                    <div class="item">            
                        <div class="clearfix">
                            <ul id="image-gallery" class="gallery list-unstyled cS-hidden">';
                                $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.cate_id=".$_GET['id_detail']." ORDER BY a.cate_id DESC";
                                $result=mysqli_query($conn, $view);
                                while ($row=mysqli_fetch_array($result))
                                {
                                    echo'<li data-thumb="../pictures_products/'.$row[8].'" style="width:100%; height:100%;"> 
                                            <a title="حذف الصورة" class="del_pict" href="delete_add_photo.php?id_pict='.$row[6].'" 
                                            onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img src="../icons/icon_x_red.png" style="width:10%; height:10%;"/></a>
                                            <img src="../pictures_products/'.$row[8].'" style="width:100%; height:100%;"/>
                                        </li>';
                                }
                        echo'</ul>
                        </div>
                    </div>
                </div>';
        
                echo"<div class='button_add_photo'><form method='POST' action='delete_add_photo.php?id_product=".$_GET['id_detail']."' enctype='multipart/form-data'>
                        <label id='file_input_label' for='button_add_photo'>اضغط هنا لإضافة صور</label>
                        <input id='button_add_photo' type='file' name='pict_prod[]' multiple='multiple' accept='image/*' required='required'/>
                        
                        <br/><br/>
                        <input type='submit' name='send_photo' value='حفظ الصور' />
                    </from></div>";
        
            $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.cate_id=".$_GET['id_detail']." ORDER BY a.cate_id DESC";
            $result=mysqli_query($conn, $view);
            $row2=mysqli_fetch_array($result);
        
            $user_id="SELECT * FROM users WHERE u_id=".$row2[5]." ";
            $result_u_id=mysqli_query($conn,$user_id);
            $row_u=mysqli_fetch_array($result_u_id);
        
        echo'<div class="detail_text">
                <p>'.$row2[4].'</p>
                <p>الصنف: '.$row2[10].'</p>
                <p>المستخدم: '.$row_u[1].' '.$row_u[2].'</p>
                <h2>'.$row2[1].'</h2>
                <p>'.$row2[2].'</p>
            </div>';
    } else
    {
        header("location: log_in.php");
    }
    ?>
    
</body>
</html>