<?php
include("connectionP.php");
session_start();
if(isset($_GET['id_prodouct']))
{
    $sql_photo_prod="SELECT * FROM pict_prod WHERE cate_id=".$_GET['id_prodouct'];
    $res_photo_prod=mysqli_query($conn,$sql_photo_prod);
    
    while($row=mysqli_fetch_array($res_photo_prod))
    {
        $path="../pictures_products/".$row[2];
        unlink($path);
        
        $del_photo_prod="DELETE FROM pict_prod WHERE pict_id=".$row[0];
        $res_del_photo_prod=mysqli_query($conn,$del_photo_prod);
    }
    $del_prod="DELETE FROM products WHERE cate_id=".$_GET['id_prodouct'];
    if(mysqli_query($conn,$del_prod))
    {
        header("location: admin_home.php");
    }
}

?>