<?php
include("connectionP.php");
session_start();
if($_POST['text_search']==121)
{
    $phone=$_SESSION['sessionno_phone'];
    $email=$_SESSION['sessionu_email'];

    $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
    $result_u_id=mysqli_query($conn,$user_id);
    $row_user=mysqli_fetch_array($result_u_id);
    
    $sql="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name FROM products a LEFT JOIN pict_prod b ON a.cate_id = b.cate_id WHERE a.users_id=".$row_user[0]." ORDER BY a.cate_id DESC";
    $res=mysqli_query($conn, $sql);
    
    $avoid=0;
    $account=0;
    while($row=mysqli_fetch_array($res))
    {
        if($row[0]!=$avoid)
        {
            echo'<div class="inter_tab_content">
                    <img src="../pictures_products/'.$row[8].'"/>
                    <a href="pageDetails.php?id_detail='.$row[0].'">
                    <h3>'.$row[1].'</h3>
                    <p>'.$row[7].'</p>
                    </a><hr/>
                    <a href="regist_product.php?id_prod='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>
                    <a href="delete_prod.php?id_prodouct='.$row[0].'" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
                </div>';
            $account++;
        }
        $avoid=$row[0];
        if ($account==30)
        {
            break;
        }
    } 
}
// posts
if($_POST['text_search']==11)
{
    echo'<select name="categ_prod" id="my_select" onclick="myFunction()">
            <option value="1">madlat</option>
            <option value="2">swater</option>
         </select><br/>';
    echo'<p id="demo">pp</p>';
    $sql="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name FROM products a LEFT JOIN pict_prod b ON a.cate_id = b.cate_id WHERE a.category=1 ORDER BY a.cate_id DESC";
    $res=mysqli_query($conn, $sql);
    
    $avoid=0;
    $account=0;
    while($row=mysqli_fetch_array($res))
    {
        if($row[0]!=$avoid)
        {
            echo'<div class="inter_tab_content">
                    <img src="../pictures_products/'.$row[8].'"/>
                    <a href="pageDetails.php?id_detail='.$row[0].'">
                    <h3>'.$row[1].'</h3>
                    <p>'.$row[7].'</p>
                    </a><hr/>
                    <a href="regist_product.php?id_prod='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>
                    <a href="delete_prod.php?id_prodouct='.$row[0].'" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
                </div>';
            $account++;
        }
        $avoid=$row[0];
        if ($account==60)
        {
            break;
        }
    } 
}
// categories
if($_POST['text_search']==12)
{
    $sql="SELECT * FROM category_product ORDER BY cate_id DESC";
    $res=mysqli_query($conn, $sql);
    
    while($row=mysqli_fetch_array($res))
    {
        echo'<div class="inter_tab_content">
                <img src="../icons/'.$row[3].'"/>
                <a href="pageDetails.php?id_detail='.$row[0].'">
                <h3>'.$row[1].'</h3>
                <p>'.$row[1].'</p>
                </a><hr/>
                <a href="regist_categ_prod.php?id_cat_prod='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>';
//              <a href="" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
        echo'</div>';
    }
    
}
// offers
if($_POST['text_search']==13)
{
    $sql="SELECT * FROM offers_prod ORDER BY offer_id DESC";
    $res=mysqli_query($conn, $sql);
    
    while($row=mysqli_fetch_array($res))
    {
        echo'<div class="inter_tab_content">
                <img src="../offer_prod/'.$row[2].'"/>
                <a href="pageDetails.php?id_detail='.$row[0].'">
                <h3>'.$row[1].'</h3>
                <p>'.$row[1].'</p>
                </a><hr/>
                <a href="regist_offer_prod.php?id_offer_prod='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>';
//              <a href="" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
        echo'</div>';
    }
    
}
// socail Media
if($_POST['text_search']==14)
{
    $sql="SELECT * FROM soc_media ORDER BY soc_m_id DESC";
    $res=mysqli_query($conn, $sql);
    
    while($row=mysqli_fetch_array($res))
    {
        echo'<div class="inter_tab_content">
                <img src="../icons/'.$row[2].'"/>
                <a href="pageDetails.php?id_detail='.$row[0].'">
                <h3>'.$row[1].'</h3>
                <p>'.$row[3].'</p>
                </a><hr/>
                <a href="regist_social_media.php?id_social_med='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>';
//              <a href="" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
        echo'</div>';
    }
    
}
// users
if($_POST['text_search']==15)
{
    $sql="SELECT * FROM users ORDER BY u_id DESC";
    $res=mysqli_query($conn, $sql);
    
    while($row=mysqli_fetch_array($res))
    {
        echo'<div class="inter_tab_content">
                <img src="../icons/profile_black.png"/>
                <a href="pageDetails.php?id_detail='.$row[0].'">
                <h3>'.$row[1].' '.$row[2].'</h3>
                <p>'.$row[3].'</p>
                </a><hr/>
                <a href="register_users.php?id_users='.$row[0].'" title="تعديل"><img class="tool_edit" src="../icons/icon_edit.png" style="width:25px; height:25px;"/></a>';
//              <a href="" title="حذف" onclick=\'return confirm("هل تريد بالتأكيد الحذف؟");\'><img class="tool_edit" src="../icons/icon_delete.png" style="width:25px; height:25px;"/></a>
        echo'</div>';
    }
    
}
?>

<script>
function myFunction() {
  var x = document.getElementById("mySelect");
  var option = document.createElement("option");
  option.text = "Kiwi";
  x.add(option);
}
</script>