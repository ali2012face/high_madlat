<?php
    session_start();
	include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_shop']))
    {   
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];
        
        $target_dir="../pict_users/";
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
        $arr=array("jpeg","JPEG","png","PNG","jpg","JPG","gif","GIF","PDF","pdf");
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
        if (($_FILES['filename']['size'])>2000000)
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
            if (move_uploaded_file($_FILES['filename']['tmp_name'], $target_file))
            {
                $sql1="INSERT INTO store_t(store_name,store_add,store_no_phone,store_desc,comm_register,photo_comm_reg,user_id,store_date)VALUES('".$_POST['name_shop']."', '".$_POST['add_shop']."',".$_POST['ph_number_shop'].",'".$_POST['desc_shop']."','".$_POST['comm_reg_shop']."','".$name."',".$u_id.",'".date("Y-m-d")."')";
                if(mysqli_query($conn,$sql1))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
//Edit of Shops
    if(isset($_POST['send_edit_shop']))
    {
        $name=$_FILES['filename']['name'];
        $size=$_FILES['filename']['size'];
        
        $target_dir="../pict_users/";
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
        $arr=array("jpeg","JPEG","png","PNG","jpg","JPG","gif","GIF","PDF","pdf");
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
        if (($_FILES['filename']['size'])>2000000)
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
            if (move_uploaded_file($_FILES['filename']['tmp_name'], $target_file))
            {
                $sql_store="SELECT * FROM store_t WHERE store_id=".$_REQUEST['id_store'];
                $res_store=mysqli_query($conn,$sql_store);
                $row_store=mysqli_fetch_array($res_store);
                $path="../pict_users/".$row_store[7];
                unlink($path);
                
                $update_store="UPDATE store_t SET store_name='".$_POST['name_shop']."', store_add='".$_POST['add_shop']."', store_no_phone=".$_POST['ph_number_shop'].", store_desc='".$_POST['desc_shop']."', comm_register='".$_POST['comm_reg_shop']."', photo_comm_reg='".$name."' WHERE store_id=".$_REQUEST['id_store'];
                if(mysqli_query($conn,$update_store))
                {
                    header("location: admin_home.php");
                }
            }
            else
            {
                $update_store="UPDATE store_t SET store_name='".$_POST['name_shop']."', store_add='".$_POST['add_shop']."', store_no_phone=".$_POST['ph_number_shop'].", store_desc='".$_POST['desc_shop']."', comm_register='".$_POST['comm_reg_shop']."' WHERE store_id=".$_REQUEST['id_store'];
                if(mysqli_query($conn,$update_store))
                {
                    header("location: admin_home.php");
                }
            }
        }
    }
?>