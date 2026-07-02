<?php
    session_start();
    include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_cat_prod']))
    {
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];

        $target_dir="../icons/";
        $target_file=$target_dir.basename($_FILES['filename']['name']);

        $uploadOk=1;
        $imageFileType=pathinfo($target_file, PATHINFO_EXTENSION);
        //if file already exit
        if(file_exists($target_file)&& $name!="")
        {
            echo "الرجاء تغيير اسم الصورة الاولى"." ".$name."<br/>";
            $uploadOk=0;
        }
        // Allow certain file formats
        $arr=array("jpeg","JPEG","png","PNG","jpg","JPG","gif","GIF");
        if (in_array($imageFileType, $arr))
        {

        }
        else
        {
            if(!in_array($imageFileType, $arr)&& $name!="")
            {
                echo "الملف الاول ليس صيغة صورة"."<br/>";
                $uploadOk=0;
            }
        }
        // Check file size
        if (($_FILES['filename']['size'])>4000000)
        {
            echo "حجم المف كبير ويزيد عن 4 ميجا"."<br/>";
            $uploadOk=0;
        }
        if ($uploadOk == 0)
        {
            echo "الملف لم يُرفع"."<br/>";
        }
        else
        {
            if (move_uploaded_file($_FILES['filename']['tmp_name'], $target_file))
            {
                $sql_insert="INSERT INTO category_product(cate_name,cate_id_home,cate_logo,user_id,cate_date,category_describe,meta_desc,meta_keyword,slug)VALUES('".$_POST['name_categ']."','1','".$name."',".$u_id.",'".date("Y-m-d")."','".$_POST['categ_desc']."','".$_POST['meta_desc']."','".$_POST['meta_keyword']."','".$_POST['slug']."') ";
                if(mysqli_query($conn,$sql_insert))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
// Edit Category of products
    if(isset($_POST['send_edit_cat_prod']))
    {
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];

        $target_dir="../icons/";
        $target_file=$target_dir.basename($_FILES['filename']['name']);

        $uploadOk=1;
        $imageFileType=pathinfo($target_file, PATHINFO_EXTENSION);
        //if file already exit
        if(file_exists($target_file)&& $name!="")
        {
            echo "الرجاء تغيير اسم الصورة الاولى"." ".$name."<br/>";
            $uploadOk=0;
        }
        // Allow certain file formats
        $arr=array("jpeg","JPEG","png","PNG","jpg","JPG","gif","GIF");
        if (in_array($imageFileType, $arr))
        {

        }
        else
        {
            if(!in_array($imageFileType, $arr)&& $name!="")
            {
                echo "الملف الاول ليس صيغة صورة"."<br/>";
                $uploadOk=0;
            }
        }
        // Check file size
        if (($_FILES['filename']['size'])>4000000)
        {
            echo "حجم المف كبير ويزيد عن 4 ميجا"."<br/>";
            $uploadOk=0;
        }
        if ($uploadOk == 0)
        {
            echo "الملف لم يُرفع"."<br/>";
        }
        else
        {
            if (move_uploaded_file($_FILES['filename']['tmp_name'], $target_file))
            {
                $sql_category="SELECT * FROM category_product WHERE cate_id=".$_REQUEST['id_cat_prod'];
                $res_category=mysqli_query($conn,$sql_category);
                $row_categ=mysqli_fetch_array($res_category);
                $path="../icons/".$row_categ[3];
                unlink($path);
                
                $sql_cat_prod="UPDATE category_product SET cate_name='".$_POST['name_categ']."', cate_logo='".$name."', category_describe='".$_POST['categ_desc']."', meta_desc='".$_POST['meta_desc']."', meta_keyword='".$_POST['meta_keyword']."', slug='".$_POST['slug']."' WHERE cate_id=".$_REQUEST['id_cat_prod'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
            else
            {
                $sql_cat_prod="UPDATE category_product SET cate_name='".$_POST['name_categ']."', category_describe='".$_POST['categ_desc']."', meta_desc='".$_POST['meta_desc']."', meta_keyword='".$_POST['meta_keyword']."', slug='".$_POST['slug']."' WHERE cate_id=".$_REQUEST['id_cat_prod'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
?>