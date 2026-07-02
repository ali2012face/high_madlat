<?php
session_start();
include("connectionP.php");
$phone=$_SESSION['sessionno_phone'];
$email=$_SESSION['sessionu_email'];

$user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
$result_u_id=mysqli_query($conn,$user_id);
$row=mysqli_fetch_array($result_u_id);
$u_id=$row[0];

if(isset($_GET['id_pict']))
{
    $sql_photo_prod="SELECT * FROM pict_prod WHERE pict_id=".$_GET['id_pict'];
    $res_photo_prod=mysqli_query($conn,$sql_photo_prod);
    
    $row=mysqli_fetch_array($res_photo_prod);
    $path="../pictures_products/".$row[2];
    unlink($path);
    
    $id_prod=$row[1];
    $del_photo_prod="DELETE FROM pict_prod WHERE pict_id=".$_GET['id_pict'];
    $res_del_photo_prod=mysqli_query($conn,$del_photo_prod);
    header("location: pageDetails.php?id_detail=$row[1]");
}
elseif(isset($_POST['send_photo']))
{
    $uploadOk=1;
    $uploadOkIns=1;
    $Rename=1;

    $target_dir="../pictures_products/";
    $fileType=array("jpeg","JPEG","png","PNG","jpg","JPG","gif","GIF");

    foreach($_FILES['pict_prod']['name'] as $key=>$val)
    {
        $fileNames=$_FILES['pict_prod']['name'][$key];
        $fileSizes=$_FILES['pict_prod']['size'][$key];

        $target_file=$target_dir.basename($_FILES['pict_prod']['name'][$key]);
        $imageFileType=pathinfo($target_file, PATHINFO_EXTENSION);
        //if file already exit
        if(file_exists($target_file)&& $fileNames!="")
        {
            
            $newName=substr($_FILES['pict_prod']['name'][$key],0, strripos($_FILES['pict_prod']['name'][$key], '.'));
            $Rename=0;
        }
        else{
            $Rename=1;
        }
        // Allow certain file formats
        if (in_array($imageFileType, $fileType))
        {

        }
        else
        {
            if(!in_array($imageFileType, $fileType)&& $fileNames!="")
            {
                echo "الملف الاول ليس صيغة صورة"."<br/>";
                $uploadOk=0;
            }
        }
        // Check file size
        if (($_FILES['pict_prod']['size'][$key])>2000000)
        {
            echo "حجم المف كبير ويزيد عن 2 ميجا"."<br/>";
            $uploadOk=0;
        }
        if ($uploadOk == 0)
        {
            echo "الملف لم يُرفع"."<br/>";
        }
        else
        {
            if($Rename==0)
            {
                if (move_uploaded_file($_FILES['pict_prod']['tmp_name'][$key],$target_dir.$newName."2.".$imageFileType))
                {
                    $Rename_photo=$newName."2.".$imageFileType;
                    $insertPhoto="INSERT INTO pict_prod(cate_id,pict_name,pict,user_id,pict_date)VALUES(".$_GET['id_product'].",'".$Rename_photo."','".$Rename_photo."',".$u_id.", '".date("Y-m-d")."')";
                    if(mysqli_query($conn,$insertPhoto))
                    {
                        $id_product=$_GET['id_product'];
                        header("location: pageDetails.php?id_detail=$id_product");
                    }
                }
            }
            else
            {
                if (move_uploaded_file($_FILES['pict_prod']['tmp_name'][$key], $target_file))
                {
                    $insertPhoto="INSERT INTO pict_prod(cate_id,pict_name,pict,user_id,pict_date)VALUES(".$_GET['id_product'].",'".$fileNames."','".$fileNames."',".$u_id.", '".date("Y-m-d")."')";
                    if(mysqli_query($conn,$insertPhoto))
                    {
                        $id_product=$_GET['id_product'];
                        header("location: pageDetails.php?id_detail=$id_product");
                    }
                }
            }
        }
    }
}
?>