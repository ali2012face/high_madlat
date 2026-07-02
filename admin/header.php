<!DOCTYPE html>
<html>
    <head>
        <title>مظلات وسواتر العالم الراقي</title>
        <link rel="shortcut icon" href="../logo/madlat_logo.png" />
        <meta name="keywords" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <link rel="stylesheet" href="../fontawesome-free-6.2.1-web/css/all.css">
        <meta charset="UTF-8">
        <style>
            .menu{
                position: fixed;
                width: 100%;
            }
            .logo{
            /*    position: absolute;*/
            /*    top: 10px;*/
            /*    left: 4%;*/
                height: 45px;
            /*    width: 200px;*/
                margin-right: 6px;
                padding-top: 4px;
            }
            .logo a{

            }
            .logo a img{
                height: 35px;
                border-radius: 8px;
            }
            .search{
                position: absolute;
                top: 5px;
                right: 40px;
                height: 35px;
                background-color: #4a89dc;
                border: 2px solid #000;
                border-radius: 15px;
            }
            .search a{
                display: flex;
                float: left;
                justify-content: center;
                align-items: center;
            }
            #text_search{
                font-size: 20px; 
                border-radius: 12px; 
                border: none; 
                width: 500px; 
                height: 30%; 
                padding: 0px 4px; 
                outline: none;
                background-color: #4a89dc;
                color: #fff;
            }
            #btn_search{
/*                background-image: url("../icons/search_black.png");*/
                background-color: #4a89dc;
                color: #fff; 
                font-size: 20px; 
                border-radius: 12px; 
                border: none; 
                height: 30px; 
                width: 40px; 
                font-family: Arial; 
                outline: none;
            }
            #btn_search img{
                height: 87%;
            }
            #btn_search:hover{
                background-color: #6ea0e2;
            }
            .recomendation{
                z-index: 1;
                position: relative;
                background-color: #fff;
/*                height: 20px;*/
                box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            }
            .recomendation p{
                padding: 2px 6px;
                font-size: 18px;
            }
            .recomendation p:hover{
                background-color: #efefef;
            }
            .menueHorz ul {
                list-style-type: none;
                margin: -2px;
                padding: 0;
                overflow: hidden;
                background-color: #10386A;
                padding-right: 45px;
            }
            .menueHorz ul li {
                float: right;
            }

            .menueHorz ul li a {
                display: block;
                color: white;
                font-weight: bold;
                text-align: center;
                padding: 14px 16px;
                text-decoration: none;
                font-size: 20px;
            }
            .menueHorz ul li a:hover:not(.active2) {
                background-color: #8ab2e6;
            }
            .active2 {
                background-color: black;
                color: white;
            }
            .menu not(.menueHorz){
                margin-top: 2px;
                direction: rtl;
                display:flex;
                width: 100%;
                box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
                background-color: black;
                position: fixed;
                left: 0;
                top: 0;
                z-index: 100;
                height: 93px;
            }
            .menu ul not(.menueHorz){
                    list-style-type: none;
                    margin: 0;
                    padding: 0;
                    overflow: hidden;
                    width: 96%;
                }

            .menu li not(.menueHorz){
                    float: left;
                    border-right:1px solid #bbb;
                    display: block;
                    width: 96%;
                    list-style-type: none;
                    margin-top: 6px;
                    box-shadow: 0px 1px 3px #888888;
                }
            .menu span{
                position: absolute;
                top: 47px;
                right: 8px;
                color: white;
                }
            .activate, .dot:hover {
                background-color: #4A89DC;
            }

            .menu li a:not(.activate, .active2) {
                    display: block;
                    color: #fff;
                    text-align: right;
                    padding: 14px 16px;
                    text-decoration: none;
                }

            .menu li a:hover:not(.activate, .active2) {
                    background-color: #F2F2F2;
                }

            .activate {
                    display: block;
                    background-color: #4A89DC;
                    color: #FFF;
                    text-align: right;
                    padding: 14px 16px;
                    text-decoration: none;
                }
            .activate img{
                height: 20px;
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
            
            .sidenav{
                position: fixed;
                z-index: 7;
                width: 0px;
                height: 100%;
                top: 0px;
                right: 0px;
                overflow-x: hidden;
                transition: 0.5s;
                background-color: #ffffff;
                z-index: 100;
            }
            .sidenav p, h2{
                text-align: center;
            }
            .sidenav ul{
                list-style-type: none;
                margin: 5px;
                padding: 0;
            }
            .sidenav ul li{
                float: left;
                border-right:1px solid #bbb;
                display: block;
                width: 96%;
                list-style-type: none;
                margin-top: 6px;
                box-shadow: 0px 1px 3px #888888;
            }
            .sidenav ul li a:not(.activate){
                display: block;
                color: rgb(133, 132, 132);
                text-align: right;
                padding: 14px 16px;
                text-decoration: none;
            }
            .sidenav ul li a:hover:not(.activate){
                background-color: #F2F2F2;
            }
            .sidenavA{
                text-decoration: none;
            }
            .shopping_cart{
			position: absolute;
			top: 2px;
			right: 50%;
            z-index: 1;
            }
            .shopping_cart img{
                height: 35px;
    /*			width: 50px;*/
            }
            .profile_logo{
                position: absolute;
                top: -1px;
                right: 90%;
    /*            background-color: red;*/
                width: 35px;
                height: 35px;
                z-index: 1;
            }
            .profile_photo{
                width: 100%;
                height: 100%;
            }
            .profile_photo img{
                width: 100%;
            }
            .profile_photo p{
                text-align: center;
                margin-top: -12px;
            }
            .sign_in_log_out{
                width: 140px;
                height: 70px;
                background-color: #fff;
    /*            border: 1px solid #000;*/
                box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
                border-radius: 5px;
                padding: 40px 6px 6px 2px;
                display: none;
                left: -15px;
                top: 45px;
                position: absolute;
            }
            .sign_in_log_out a{
                background-color: #4A89DC;
                color: #fff;
                text-decoration: none;
                border-radius: 6px;
                padding: 2px 4px;
                margin: 6px 0px 2px 0px;
            }
            .w3-overlay {position:fixed;display:none;width:100%;height:100%;top:0;left:0;right:0;bottom:0;background-color:rgba(0,0,0,0.5); z-index: 6;}
            @media (max-width: 650px){
                .maradh2 img{
                    width: 47%;
                    height: 150px;
                }
                .moqea img{
                height: 100%;
                width: 90%;
                }
                .search{
/*                    right: 40px;*/
                }
                #text_search{
                    width: 150px;
                }
                .shopping_cart{
                right: 70%;
                }
                .profile_logo{
                right: 78%;
                }
            }
        </style>
        <script type="text/javascript">
            function log_in_out()
            {
                if (document.getElementById("sign_in_out").style.display === 'none')
                {
                    document.getElementById("sign_in_out").style.display = 'block';
                }
                else
                {
                    document.getElementById("sign_in_out").style.display = 'none';
                }
            }
	   </script>
        
        <script type="text/javascript">
            $(document).ready(function(){
                $("#text_search").keyup(function(){
                    var keyword=$("#text_search").val();
                    if (keyword!=0)
                    {
                        $.post("#.php", {text_search:keyword}, function(res){
                            $("#recomendation").html("<p>"+res+"</p>");
                        });
                    }
                    else
                    {
//                        $(location).attr("href","products.php");
                    }
                });
            });
	   </script>
        <script type="text/javascript">
            $(document).ready(function(){
                $(".recomendation p").mousemove(function(){
                    $("#text_search").val()=$(".recomendation p").html();
                });
            });
	   </script>
    </head>
<body dir="rtl">
    <nav class="menu" style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            background-color: #ffffff; height: 93px;">
        <div class="logo"><a class="logolink" href="admin_home.php"><img src="../logo/madlat_logo2.png" alt="الشعار"/></a></div>
<!--
        <div class="search">
            <form action="search.php" method="post">
                <input type="text" id="text_search" name="text_search" autocomplete="off">
                <button type="submit" id="btn_search" name="btn_search"><i class="fa fa-search"></i></button>
                <div class="recomendation" id="recomendation">
                </div>
            </form>
	    </div>
-->
        
<!--        Start Log in -->
        <?php
		if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
	    {
            echo'<div class="profile_logo">
                    <div class="profile_photo">
                        <img src="../icons/profile_black.png" onclick="log_in_out()">
                        <p>'.$_SESSION['sessionname'].'</p>
                    </div>
                    <div class="sign_in_log_out" id="sign_in_out">
                        <a href="log_out.php">تسجيل خروج</a>
                    </div>
                </div>';
	    }
	    else
	    {
			echo'<div class="profile_logo">
                    <div class="profile_photo">
                        <img src="../icons/profile_black.png" onclick="log_in_out()">
                        <p></p>
                    </div>
                    <div class="sign_in_log_out" id="sign_in_out">
                        <a href="log_in.php">تسجيل دخول</a>
                    </div>
                </div>';
	    }
	?>
<!--        End log in -->
        
        <div class="menueHorz">
            <ul>
<!--                <li><a class="active2" href="admin_home.php">الرئيسية</a></li>-->
                <?php
                    if ((isset($_SESSION['sessionno_phone']) or isset($_SESSION['sessionu_email'])) and isset($_SESSION['sessionpass']))
                    {
                        $phone=$_SESSION['sessionno_phone'];
                        $email=$_SESSION['sessionu_email'];

                        $user_id="SELECT * FROM users WHERE no_phone=".$phone." AND u_email='".$email."' ";
                        $result_u_id=mysqli_query($conn,$user_id);
                        $row=mysqli_fetch_array($result_u_id);
                        echo'<li><a href="register_users.php?id_setting_user='.$row[0].'">الاعدادات</a></li>';
                        echo'<li><a href="EditAbout.php?id=1">من نحن</a></li>';
                    }
                ?>
<!--                <li><a href="register_users.php?id_setting_user=">الاعدادات</a></li>-->
<!--
                <li class="dropdown"><a href="javascript:void(0)">المتاجر</a>
                    <div class="dropdown-content">
                        <?php
//                            include("connectionP.php");
//                            $sql="SELECT * FROM store_t";
//                            $res=mysqli_query($conn, $sql);
//                            while($row=mysqli_fetch_array($res)){
//                                echo'<a href="moreproducts.php?id_market='.$row[0].'" style="color:#000;">'.$row[1].'</a>';
//                            }
                        ?>
                    </div>
                </li>
-->
<!--
                <li><input type="text" id="text_search" name="text_search"></li>
                <li><img src="../icons/search_black.png" id="btn_search" name="btn_search" value="بحث"></li>
-->
            </ul>
        </div>
        <div>
            
        </div>
        <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>
        <div class="w3-overlay" onclick="closeNav()" style="cursor:pointer" id="myOverlay"></div>
        <div class="sidenav" id="mySidenav">
            <a href="admin_home.php" class="sidenavA"><h2>مظلات وسواتر العالم الراقي</h2></a>
            <p class="sidenavP">مظلات وسواتر العالم الراقي</p>
            <br/><hr/>
            <ul>
              <li><a class="activate" href="admin_home.php"><img src="../icons/Home.ico"/>&nbsp;&nbsp;&nbsp; الرئيسية</a></li>
                <li><a href="#.php"> &#9776; &nbsp;&nbsp;&nbsp; الاعدادات</a></li>
                <?php
                $sql="SELECT * FROM category_product WHERE cate_id_home=1";
                $res=mysqli_query($conn, $sql);
                while($row=mysqli_fetch_array($res))
                {
                    $view="SELECT a.cate_id,a.cate_name,a.disc,a.category,a.cate_date,a.users_id,b.pict_id,b.cate_id,b.pict_name,c.cate_id,c.cate_name,c.cate_id_home FROM products a INNER JOIN pict_prod b ON a.cate_id = b.cate_id INNER JOIN category_product c ON a.category = c.cate_id WHERE c.cate_id=".$row[0]." ORDER BY a.cate_id DESC";
                    $result=mysqli_query($conn, $view);
                    if ($result->num_rows > 0)
                    {
                        echo '<li><a href="moreproducts.php?id='.$row[0].'"> &#9776; &nbsp;&nbsp;&nbsp; '.$row[1].'</a></li>';
                    }
                }
            ?>
            </ul>
        </div>
    </nav>
    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "300px";
            document.getElementById("myOverlay").style.display = "block";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.getElementById("myOverlay").style.display = "none";
        }
    </script>
</body>
</html>