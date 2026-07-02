<?php
    session_start();
    include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_social_med']))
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
                $sql1="INSERT INTO soc_media(soc_name,soc_pic,soc_link,user_id,soc_date)VALUES('".$_POST['name_social_med']."','".$name."', '".$_POST['link_social_med']."',".$u_id.",'".date("Y-m-d")."')";
                if(mysqli_query($conn,$sql1))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
// Edit Category of products
    if(isset($_POST['send_edit_social_med']))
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
                $sql_category="SELECT * FROM soc_media WHERE soc_m_id=".$_REQUEST['id_social_med'];
                $res_category=mysqli_query($conn,$sql_category);
                $row_categ=mysqli_fetch_array($res_category);
                $path="../icons/".$row_categ[2];
                unlink($path);
                $sql_cat_prod="UPDATE soc_media SET soc_name='".$_POST['name_social_med']."', soc_pic='".$name."', soc_link='".$_POST['link_social_med']."' WHERE soc_m_id=".$_REQUEST['id_social_med'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
            else
            {
                $sql_cat_prod="UPDATE soc_media SET soc_name='".$_POST['name_social_med']."', soc_link='".$_POST['link_social_med']."' WHERE soc_m_id=".$_REQUEST['id_social_med'];
                if(mysqli_query($conn,$sql_cat_prod))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
?>