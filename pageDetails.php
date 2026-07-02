<!DOCTYPE html>
<html lang="ar">
<head>
    <?php
        include("admin/connectionP.php");
        $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,a.meta_title,a.meta_link,a.meta_keyword,a.meta_desc, b.pict_id,b.cate_id,b.pict_name, c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.cate_id=".$id." ORDER BY a.cate_id DESC";
        $result=mysqli_query($conn, $view);
        $row2=mysqli_fetch_array($result);

        echo '<title>'.$row2[6].'</title>';
        echo'<meta name="keywords" content="'.$row2[8].'">';
        echo '<meta property="og:description" content="'.$row2[9].'">';
        echo '<meta itemprop="description" content="'.$row2[9].'">';
        echo '<meta name="description" content="'.$row2[9].'">';
        
        echo '<meta itemprop="thumbnailUrl" content="https://high-madlat.com/pictures_products/'.$row2[12].'">';
	    echo '<meta itemprop="image" content="https://high-madlat.com/pictures_products/'.$row2[12].'">';
	    echo '<meta itemprop="imageUrl" content="https://high-madlat.com/pictures_products/'.$row2[12].'">';
	    echo '<meta property="og:image" content="https://high-madlat.com/pictures_products/'.$row2[12].'">';

        echo '<meta itemprop="url" content="https://high-madlat.com/pageDetails.php?id='.$id.'">';
        echo '<meta property="og:url" content="https://high-madlat.com/pageDetails.php?id='.$id.'">';
    ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
    
	<meta property="og:title" content="مظلات وسواتر وبيوت شعر العالم الراقي, العالم الراقي للسواتر والخيام وبيوت الشعر, العالم الراقي للسواتر, العالم الراقي للخيام, العالم الراقي لبيوت الشعر, العالم الراقي للهناجر, العالم الراقي للقرميد, سواتر العالم الراقي, خيام العالم الراقي, هناجر العالم الراقي, قرميد العالم الراقي, مظلات العالم الراقي">
	<meta property="og:type" content="website">
	<meta itemprop="name" content="مظلات وسواتر وبيوت شعر العالم الراقي, العالم الراقي للسواتر والخيام وبيوت الشعر, العالم الراقي للسواتر, العالم الراقي للخيام, العالم الراقي لبيوت الشعر, العالم الراقي للهناجر, العالم الراقي للقرميد, سواتر العالم الراقي, خيام العالم الراقي, هناجر العالم الراقي, قرميد العالم الراقي, مظلات العالم الراقي">
	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">

    <link rel="stylesheet" type="text/css" href="css/style.css"/>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- <link rel="stylesheet" type="text/css" href="../css/mawjood.css"/> -->
    <link rel="shortcut icon" href="logo/madlat_logo.png" />
    <link rel="stylesheet" href="css/lightslider.css">
    <script src="js/jquery.1.9.1.min.js"></script>
    <script src="js/lightslider.js"></script>
    <link rel="stylesheet" href="css/lightslider.css">
    <style>
        table{
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 50%;
        }
        td{
            border: 1px solid #dddddd;
            text-align: right;
            padding: 8px;
        }
        tr:nth-child(even){
            background-color: #dddddd;
        }
    	ul{
			/* list-style: none outside none; */
		    padding-left: 0;
            margin: 0;
		}
        .demo .item{
/*            margin-bottom: 60px;*/
            direction: ltr;
            margin: 6px;
            border: #cbcaca solid 1px;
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
            border: #cbcaca solid 1px;
        }
        .demo_txt{
            
        }
        .demo_txt h2{
            text-align: right;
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
            height: auto;
            
		}
        #sen{
			padding-top: 2px;
			background-color: #ffffff;
			margin: 4px 0px 4px 0px;
		}
        #sen ul
        {
/*            height: 400px;*/
        }
		.show-box{
/*			width: 94.5%;*/
			height: 400px;
/*			box-shadow: 5px 15px 30px rgba(0, 0, 0, 0.3);*/
			border-radius: 10px;
			margin: 0px 1px 0px 1px;
			overflow: hidden;
			position: relative;
            border: 1px solid #767070;
		}
		.cs-hidden ul li{
			position: relative;
		}
		.paragraph{
			position: absolute;
			bottom: 1px;
/*			left: 0px;*/
			padding: 17px 6px 0px 0px;
			text-align: right;
/*			border-radius: 8px;*/
			width: 100%;
			height: 80px;
			background-color: #fff;
		}
		.paragraph p{
/*			text-align: center;*/
			font-size: 14px;
			color: #000;
			width: 100%;
		}
		.paragCost{
			position: absolute;
			bottom: 60px;
			right: 6px;
/*			left: 0px;*/
			padding: 2px 2px;
			text-align: right;
			border-radius: 8px;
			width: 30%;
			height: 25px;
		}
		.paragCost p{
			color: #fa0053;
			direction: rtl;
		}
		.paragCart{
			position: absolute;
			bottom: 2px;
/*			left: 0px;*/
			padding: 2px 2px;
			text-align: center;
			border-radius: 8px;
			width: 100%;
			height: 21px;
			background-color: #ff0055;
		}
		.show-box img{
			width: 100%;
			height: 70%;
		/*
			object-fit: cover;
			object-position: top;
		*/
		}
        .prod_categ{
            width: 31%;
            height: 400px;
            margin: 10px;
            float: right;
            border-radius: 25px;
            position: relative;
        }
        .prod_categ img{
            border-radius: 25px;
            width: 100%;
            height: 100%;
        }
        .prod_categ_p {
            position: absolute;
            bottom: -16px;
            padding: 4px;
            width: stretch;
            background-color: #b1cdfc;
            text-align: center;
            color: #000;
        }
        @media (max-width: 575px){
            .prod_categ{
                float: unset;
                width: 100%;
            }
        }
        @media (max-width: 650px){
            table{
                width: 95%;
            }
            .demo{
                width: 100%;
/*                height: 200px;*/
            }
            .show-box{
				height: 180px;
				margin: 0px 2px 0px 2px;
			}
            .show-box img{
                height: 55%;
            }
			#sen{
				height: 185px;
				padding-top: 2px;
			}
			.paragCost{
				width: 100%;
				right: 1px;
			}
			.paragCart{
				color: #fff;
			}
            .paragCart p{
				color: #fff;
                font-size: 14px;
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
<body>
    <?php
        include("admin/connectionP.php");
        include("header.php");
        echo"<br/>";
        echo '<div class="demo">
                    <div class="item">            
                        <div class="clearfix">
                            <ul id="image-gallery" class="gallery list-unstyled cS-hidden">';
                                $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.cate_id=".$id." ORDER BY a.cate_id DESC";
                                $result=mysqli_query($conn, $view);
                                while ($row=mysqli_fetch_array($result))
                                {
                                    echo'<li data-thumb="pictures_products/'.$row[8].'" style="width:100%; height:100%;"> 
                                            <img src="pictures_products/'.$row[8].'" style="width:100%; height:100%;"/>
                                        </li>';
                                }
                        echo'</ul>
                        </div>
                    </div>
                </div>';
    
            $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id, b.pict_id,b.cate_id,b.pict_name, c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.cate_id=".$id." ORDER BY a.cate_id DESC";
            $result=mysqli_query($conn, $view);
            $row2=mysqli_fetch_array($result);
        echo'<div class="demo_txt" style="padding: 3px 20px">
                <h2>'.$row2[1].'</h2>
                <p><span style="color:#626262;">تاريخ النشر</span><span style="color:#626262;">'.$row2[4].'</span></p>
                <br/>
                <div>'.$row2[2].'</div>
            </div>';

        // Relative Content
        $sql="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.category=".$row2[3]." ORDER BY a.cate_id DESC";
        $result=mysqli_query($conn, $sql);
        $avoid=0;
        $account=0;
        if ($result->num_rows > 0)
        {
            while ($row=mysqli_fetch_array($result))
            {
                if($row[0]!=$avoid)
                {
                    echo'<a href="pageDetails.php?id='.$row[0].'"><div class="prod_categ">
                            <img src="pictures_products/'.$row[8].'"/>
                            <p class="prod_categ_p">'.$row[1].'</P>
                        </div></a>';
                    $avoid++;
                }
                $avoid=$row[0];
                if ($account==50)
                {
                    break;
                }
            }
        }
    ?>
    <br/>
    
    <?php
        include("footer.php");
    ?>
<script>
    $(document).ready(function() {
        var autoplaySlider = $('#autoWidthh').lightSlider({
        auto:true,
        loop:true,
        item:4,
        slideMargin:0,
        pauseOnHover: true,
        onBeforeSlide: function (el) {
            $('#current').text(el.getCurrentSlideCount());
        } 
    });
        $('#total').text(autoplaySlider.getTotalSlideCount());
    });
</script>
</body>
</html>