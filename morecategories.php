<!DOCTYPE html>
<html lang="en">
<head>
    <?php
        include("admin/connectionP.php");
        $sql_category="SELECT * FROM category_product WHERE cate_id=".$id;
        $res_category=mysqli_query($conn, $sql_category);
        $row_category=mysqli_fetch_array($res_category);
        echo '<title>'.$row_category[1].' | العالم الراقي 0504175107</title>';
        echo '<meta name="keywords" content="'.$row_category[8].'">';
        echo '<meta property="og:description" content="'.$row_category[7].'">';
        echo '<meta itemprop="description" content="'.$row_category[7].'">';
        echo '<meta name="description" content="'.$row_category[7].'">';

        echo '<meta property="og:url" content="https://high-madlat.com/morecategories.php?id='.$id.'">';
        echo '<meta itemprop="url" content="https://high-madlat.com/morecategories.php?id='.$id.'">';
    ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="logo/madlat_logo.png"/>

    <meta property="og:title" content="مظلات وسواتر العالم الراقي للمظلات والسواتر وبيوت الشعر">
    <meta property="og:type" content="website">
    
    <meta itemprop="name" content="مظلات وسواتر العالم الراقي مظلات سواتر بيوت شعر قرميد">
    <meta itemprop="thumbnailUrl" content="https://high-madlat.com/offer_prod/offer.jpg">
    <meta itemprop="image" content="https://high-madlat.com/offer_prod/offer.jpg">
    <meta itemprop="imageUrl" content="https://high-madlat.com/offer_prod/offer.jpg">
    <meta property="og:image" content="https://high-madlat.com/offer_prod/offer.jpg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" type="text/css" href="css/style.css"/>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
    <style>
        .categories{
            /* background-image: url("icons/pattern3-3.webp"); */
            overflow: auto;
        }
        .categories h2{
            text-align: center;
            font-family: "Tajawal", sans-serif;
            font-weight: bold;
            font-style: normal;
            color: #A30000;
            background-image: url("icons/775cef74c3b60fab4d92f8fbb0a14cae.webp");
            background-position: top left;
            border-radius: 61px;
            padding: 10px;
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
    </style>
</head>
<body>
<?php
    include("admin/connectionP.php");
    include("header.php");
?>
<!--  start content  -->
<div class="categories">
<!--    Start Headline of Category -->
    <?php
        $sql_category="SELECT * FROM category_product WHERE cate_id=".$id;
        $res_category=mysqli_query($conn, $sql_category);
        $row_category=mysqli_fetch_array($res_category);
        echo'<h2>'.$row_category[1].'</h2>';
        echo '<div style="padding: 10px;">'.$row_category[6].'</div>';
    ?>
<!--    End Headline of Category -->
    <?php
        $sql="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE a.category=".$id." ORDER BY a.cate_id DESC";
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
</div>
<!--  end content  -->
<?php
    include("footer.php");
?>
</body>
</html>