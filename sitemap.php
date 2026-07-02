<?php
header("Content-Type: application/xml; charset=utf-8");

include("admin/connectionP.php");

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

$sel_cat="SELECT * FROM category_product";
$res_cat=mysqli_query($conn, $sel_cat);

while($row_cat=mysqli_fetch_array($res_cat)){
    echo "<url>";
    echo "<loc>https://high-madlat.com/$row_cat[9]</loc>";
    echo "<lastmod>$row_cat[5]</lastmod>";
    echo "<priority>0.9</priority>";
    echo "</url>";
}

$sel_pro="SELECT * FROM products";
$res_pro=mysqli_query($conn, $sel_pro);

while($row_pro=mysqli_fetch_array($res_pro)){
    echo "<url>";
    echo "<loc>https://high-madlat.com/$row_pro[7]</loc>";
    echo "<lastmod>$row_pro[4]</lastmod>";
    echo "<priority>0.9</priority>";
    echo "</url>";
}

echo "</urlset>";
?>