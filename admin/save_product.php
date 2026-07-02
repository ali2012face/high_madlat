<?php
    session_start();
	include("connectionP.php");
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row=mysqli_fetch_array($result_u_id);
    $u_id=$row[0];

    if(isset($_POST['send_prod']))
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
                        if($uploadOkIns==1)
                        {
                            $uploadOkIns=0;
                            $sql1="INSERT INTO products(cate_name,disc,category,cate_date,users_id,meta_title,meta_link,meta_keyword,meta_desc)VALUES('".$_POST['name_prod']."','".$_POST['desc_prod']."',".$_POST['categ_prod'].",'".date("Y-m-d")."',".$u_id.",'".$_POST['meta_title']."','".$_POST['meta_link']."','".$_POST['meta_keyword']."','".$_POST['meta_desc']."')";
                            if(mysqli_query($conn,$sql1))
                            {
                                $lastIDProduct=mysqli_insert_id($conn);
                            }
                        }
                        $Rename_photo=$newName."2.".$imageFileType;
                        $insertPhoto="INSERT INTO pict_prod(cate_id,pict_name,pict,user_id,pict_date)VALUES(".$lastIDProduct.",'".$Rename_photo."','".$Rename_photo."',".$u_id.", '".date("Y-m-d")."')";
                        if(mysqli_query($conn,$insertPhoto))
                        {
                            
                        }
                    }
                }
                else
                {
                    if (move_uploaded_file($_FILES['pict_prod']['tmp_name'][$key], $target_file))
                    {
                        if($uploadOkIns==1)
                        {
                            $uploadOkIns=0;
                            $sql1="INSERT INTO products(cate_name,disc,category,cate_date,users_id,meta_title,meta_link,meta_keyword,meta_desc)VALUES('".$_POST['name_prod']."','".$_POST['desc_prod']."',".$_POST['categ_prod'].",'".date("Y-m-d")."',".$u_id.",'".$_POST['meta_title']."','".$_POST['meta_link']."','".$_POST['meta_keyword']."','".$_POST['meta_desc']."')";
                            if(mysqli_query($conn,$sql1))
                            {
                                $lastIDProduct=mysqli_insert_id($conn);
                            }
                        }
                        $insertPhoto="INSERT INTO pict_prod(cate_id,pict_name,pict,user_id,pict_date)VALUES(".$lastIDProduct.",'".$fileNames."','".$fileNames."',".$u_id.", '".date("Y-m-d")."')";
                        if(mysqli_query($conn,$insertPhoto))
                        {
                            header("location: admin_home.php");
                        }
                    }
                }
            }
        }
    }
//edite product
    if(isset($_POST['send_edit_prod']))
    {
        $update_prod="UPDATE products SET cate_name='".$_POST['name_prod']."', disc='".$_POST['desc_prod']."', category=".$_POST['categ_prod'].", meta_title='".$_POST['meta_title']."', meta_link='".$_POST['meta_link']."', meta_keyword='".$_POST['meta_keyword']."', meta_desc='".$_POST['meta_desc']."' WHERE cate_id=".$_REQUEST['id_prod'];
        if(mysqli_query($conn,$update_prod))
        {
            header("location: admin_home.php");
        }
    }
?>