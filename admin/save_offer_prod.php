<?php
    session_start();
    include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_offer_prod']))
    {
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];

        $target_dir="../offer_prod/";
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
                $sql1="INSERT INTO offers_prod(offer_name,offer_photo,categ_prod,status,user_id,offer_date)VALUES('".$_POST['name_offer']."','".$name."', '".$_POST['category']."','".$_POST['state']."',".$u_id.",'".date("Y-m-d")."')";
                if(mysqli_query($conn,$sql1))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
// Edit Category of products
    if(isset($_POST['send_edit_offer_prod']))
    {
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];

        $target_dir="../offer_prod/";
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
                $sql_category="SELECT * FROM offers_prod WHERE offer_id=".$_REQUEST['id_offer_prod'];
                $res_category=mysqli_query($conn,$sql_category);
                $row_categ=mysqli_fetch_array($res_category);
                $path="../offer_prod/".$row_categ[2];
                unlink($path);
                $sql_cat_prod="UPDATE offers_prod SET offer_name='".$_POST['name_offer']."', offer_photo='".$name."', categ_prod=".$_POST['category'].", status='".$_POST['state']."' WHERE offer_id=".$_REQUEST['id_offer_prod'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
            else
            {
                $sql_cat_prod="UPDATE offers_prod SET offer_name='".$_POST['name_offer']."', categ_prod=".$_POST['category'].", status='".$_POST['state']."' WHERE offer_id=".$_REQUEST['id_offer_prod'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
?>