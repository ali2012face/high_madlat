<?php
header('Content-Type: text/html; charset=utf-8');

include("admin/connectionP.php");

$sel_cat="SELECT * FROM category_product";
$res_cat=mysqli_query($conn, $sel_cat);
// خريطة الروابط النظيفة مع ID
$pages = [];
while($row_cat=mysqli_fetch_array($res_cat)){
    $pages[$row_cat[9]]=$row_cat[0];
}

$sel_pro="SELECT * FROM products";
$res_pro=mysqli_query($conn, $sel_pro);

$detail = [];
while($row_pro=mysqli_fetch_array($res_pro)){
    $detail[$row_pro[7]]=$row_pro[0];
}

// الرابط القديم morecategories.php أو pageDetails.php
if(isset($_GET['file']) && isset($_GET['id'])){
    $file = $_GET['file'];
    $id = $_GET['id'];

    if($file=='morecategories'){
        $slug = array_search($id, $pages);
        if($slug) header("Location: /high_madlat/$slug");
    } elseif($file=='pageDetails'){
        $slug = array_search($id, $detail);
        if($slug) header("Location: /high_madlat/$slug");
    }
    exit;
}

// الرابط النظيف
$slug = $_GET['slug'] ?? '';

if(isset($pages[$slug])){
    $id = $pages[$slug];
    include __DIR__."/morecategories.php";
} elseif(isset($detail[$slug])){
    $id = $detail[$slug];
    include __DIR__."/pageDetails.php";
} else {
    http_response_code(404);
    echo "404 الصفحة غير موجودة";
}
?>