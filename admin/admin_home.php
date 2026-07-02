<!DOCTYPE html>
<?php ob_start(); ?>
<?php session_start(); ?>
<html>
<head>
	<title>مظلات وسواتر العالم الراقي</title>
    <link rel="shortcut icon" href="../logo/madlat_logo.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" type="text/css" href="../css/style_admin.css"/>
	<meta charset="utf-8">
	<style type="text/css">
        .add_all{
            list-style-type: none;
            margin: 1% 40%;
            padding: 0;
            overflow: hidden;
/*            background-color: #4A89DC;*/
            padding-right: 16px;
        }
        .add_all li{
            float: right;
        }
        .add_all li a{
            display: block;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            background-color: #10386A;
        }
        .add_all li a:hover:not(active2){
            background-color: #25C6E5;
            color: #000;
        }
        .dropdown{
            text-align: center;
            font-size: 20px;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: right;
        }
        .dropdown-content a:hover {background-color: #f1f1f1}
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .tabcontent{
            display: none;
        }
        .inter_tab_content{
            border-radius: 5px;
            width: 165px;
            height: 250px;
            background-color: #f9f9f9;
            box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
            padding: 6px 10px;
            margin: 6px 6px;
            float: right;
        }
        .inter_tab_content img{
            width: 100%;
            height: 60%;
            border-radius: 50%;
            background-color: #4a89dc;
        }
        .inter_tab_content a{
            text-decoration: none;
            color: #000;
        }
        .inter_tab_content h3{
            width: 100%;
            height: 20px;
/*            background-color: red;*/
            overflow: hidden;
        }
        .inter_tab_content p{
            width: 100%;
            height: 40px;
/*            background-color: green;*/
            overflow: hidden;
        }
        .inter_tab_content .tool_edit{
            background-color: #f2f2f2;
        }
        .tool_edit{
            width: 20px;
            height: 20px;
        }
        .button_control{
            width: 200px;
        }
		.button_control ul{
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            width: 96%;
        }
        .button_control li{
            float: left;
            border-right:1px solid #bbb;
            display: block;
            width: 96%;
            list-style-type: none;
            margin-top: 6px;
            box-shadow: 0px 1px 3px #888888;
            background-color: #4a89dc;
        }
        .button_control li a{
            display: block;
            color: #fff;
            text-align: right;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 24px;
        }
        .button_control li button{
            display: block;
            color: #fff;
            text-align: right;
            padding: 14px 16px;
            font-size: 20px;
            background-color: #10386A;
            width: 100%;
            border: 1px;
            cursor: pointer;
        }
        .button_control li button:hover{
            background-color: #25C6E5;
            color: #000;
        }
        .button_control li a:hover{
            background-color: #145E2D;
        }
        @media (max-width: 650px){
            .add_all{
                margin: 1% 30%;
            }
            .button_control{
                width: 100%;
            }
            .button_control li{
                float: right;
                width: 50%;
            }
            .button_control li a{
                text-align: center;
                font-size: 20px;
            }
        }
	</style>
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script type="text/javascript">
            $(document).ready(function(){
                $("button").click(function(){
                    var keyword=$(this).attr("name");
                    if (keyword!=0)
                    {
                        if(keyword==11){
                            $("#products").attr("id","products");
                            $("#sections").attr("id","products");
                            $("#offer_prod").attr("id","products");
                            $("#social_media").attr("id","products");
                            $("#users").attr("id","products");
                        }
                        if(keyword==12){
                            $("#products").attr("id","sections");
                            $("#sections").attr("id","sections");
                            $("#offer_prod").attr("id","sections");
                            $("#social_media").attr("id","sections");
                            $("#users").attr("id","sections");
                        }
                        if(keyword==13){
                            $("#products").attr("id","offer_prod");
                            $("#sections").attr("id","offer_prod");
                            $("#offer_prod").attr("id","offer_prod");
                            $("#social_media").attr("id","offer_prod");
                            $("#users").attr("id","offer_prod");
                        }
                        if(keyword==14){
                            $("#products").attr("id","social_media");
                            $("#sections").attr("id","social_media");
                            $("#offer_prod").attr("id","social_media");
                            $("#social_media").attr("id","social_media");
                            $("#users").attr("id","social_media");
                        }
                        if(keyword==15){
                            $("#products").attr("id","users");
                            $("#sections").attr("id","users");
                            $("#offer_prod").attr("id","users");
                            $("#social_media").attr("id","users");
                            $("#users").attr("id","users");
                        }
                        $.post("show_all.php", {text_search:keyword}, function(res){
                            $(".tabcontent").html(res);
                        });
                    }
                    else
                    {
                        // $(location).attr("href","admin_home.php");
                    }
                });
            });
	   </script>
</head>
<body dir="rtl" style="background-color: #f2f2f2;">

<?php
    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
    {
        include("connectionP.php");
        $phone=$_SESSION['sessionno_phone'];
        $email=$_SESSION['sessionu_email'];

        $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
        $result_u_id=mysqli_query($conn,$user_id);
        $row=mysqli_fetch_array($result_u_id);
        if($row[7]=="Admin" AND $row[8]==1)
        {
            include("header.php");
            echo'<br/><br/><br/><br/><br/><br/>';

            echo'<ul class="add_all">
                <li class="dropdown"><a href="javascript:void(0)">إضافة</a>
                    <div class="dropdown-content">
                        <a href="regist_product.php">إضافة منشور</a>
                        <a href="regist_categ_prod.php">إضافة صنف</a>
                        <a href="regist_offer_prod.php">إضافة عرض</a>
                        <a href="regist_social_media.php">إضافة موقع تواصل اجتماعي</a>
                        <a href="register_users.php">إضافة مستخدم</a>';
        //                    $res=mysqli_query($conn, $sql);
        //                    while($row=mysqli_fetch_array($res)){
        //                        echo'<a href="moreproducts.php?id_market='.$row[0].'" style="color:#000;">'.$row[1].'</a>';
        //                    }
                echo'</div>
                </li>
            </ul>';

            echo'<div class="button_control">';
            echo'<ul>';?>
                <li><button id="tablink" name="11" class="tablinks" onclick="openCity(event, 'products')">المنشورات</button></li>
                <li><button id="tablink" name="12" class="tablinks" onclick="openCity(event, 'sections')">الاصناف</button></li>
                <li><button id="tablink" name="13" class="tablinks" onclick="openCity(event, 'offer_prod')">العروض</button></li>
                <li><button id="tablink" name="14" class="tablinks" onclick="openCity(event, 'social_media')">التواصل الاجتماعي</button></li>
                <li><button id="tablink" name="15" class="tablinks" onclick="openCity(event, 'users')">المستخدمين</button></li>
        <?php
            echo'</ul>';
            echo'</div>';
            echo'<div id="products" class="tabcontent">

                </div>';

    //        header("location: admin_home.php?id=1");
        }
        elseif($row[7]=="Trader" AND $row[8]==1)
        {
            header("location: admin_trader.php");
        }
        else
        {
            header("location: log_in.php?er=5");
        }
    }
    else
    {
        header("location: log_in.php");
    }
?>
<script>
    function openCity(evt, cityName) {
      var i, tabcontent, tablinks;
      tabcontent = document.getElementsByClassName("tabcontent");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("tablinks");
      for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
      }
      document.getElementById(cityName).style.display = "block";
      evt.currentTarget.className += " active";
    }
</script>
</body>
</html>