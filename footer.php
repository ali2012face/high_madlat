<div class="right_social_m">
    <?php
        $sql_soc_m="SELECT * FROM soc_media";
        $res_soc_m=mysqli_query($conn, $sql_soc_m);
        while($row_soc_m=mysqli_fetch_array($res_soc_m))
        {
            if($row_soc_m[0]==1)
            {
                echo'<a href="'.$row_soc_m[3].'"><img src="icons/'.$row_soc_m[2].'"></a>';
            }
            elseif($row_soc_m[0]==2)
            {
                echo'<a href="'.$row_soc_m[3].'"><img src="icons/'.$row_soc_m[2].'"></a>';
            }
            elseif($row_soc_m[0]==5)
            {
                echo'<a href="'.$row_soc_m[3].'"><img src="icons/'.$row_soc_m[2].'"></a>';
            }
        }
    ?>
</div>
<div class="side_social_m">
    <ul>
        <?php
            $sql_social="SELECT * FROM soc_media";
            $res_social=mysqli_query($conn, $sql_social);
            while($row_social=mysqli_fetch_array($res_social))
            {
                
                if($row_social[0]==4)
                {
                    echo'<li><a href="tel:'.$row_social[3].'"><img src="icons/'.$row_social[2].'"></a></li>';
                }
                elseif($row_social[0]==5)
                {
                    echo'<li><a href="https://wa.me/'.$row_social[3].'"><img src="icons/'.$row_social[2].'"></a></li>';
                }
                elseif($row_social[0]==7)
                {
                    echo'<li><a href="tel:'.$row_social[3].'"><img src="icons/'.$row_social[2].'"></a></li>';
                }
                elseif($row_social[0]==8)
                {
                    echo'<li><a href="https://wa.me/'.$row_social[3].'"><img src="icons/'.$row_social[2].'"></a></li>';
                }
                else{
                    echo'<li><a href="'.$row_social[3].'"><img src="icons/'.$row_social[2].'"></a></li>';
                }
            }
        ?>
    </ul>
    <button id="slide_social"><img src="icons/icon_x2.png"></button>
</div>
<div class="footerPartOne">
    <div class="about">
        <h2>مظلات وسواتر العالم الراقي</h2><br>
        <?php
            $sql_about="SELECT * FROM about_t";
            $res_about=mysqli_query($conn, $sql_about);
            $row_about=mysqli_fetch_array($res_about);
            echo'<p>'.$row_about[1].'</p>';
        ?>
        <br>
        <div class="socialmedia">
            <?php
                $sql_soc="SELECT * FROM soc_media";
                $res_soc=mysqli_query($conn, $sql_soc);
                while($row_soc=mysqli_fetch_array($res_soc))
                {
                    if($row_soc[0]==4)
                    {
                        echo'<a href="tel:'.$row_soc[3].'"><img src="icons/'.$row_soc[2].'" /></a>';
                    }
                    elseif($row_soc[0]==5)
                    {
                        echo'<a href="https://wa.me/'.$row_soc[3].'"><img src="icons/'.$row_soc[2].'" /></a>';
                    }
                    else
                    {
                        echo'<a href="'.$row_soc[3].'"><img src="icons/'.$row_soc[2].'" /></a>';
                    }
                }
            ?>
        </div>
    </div>
    <div class="location">
        <p><img src="icons/location_blue.png">المملكة العربية السعودية - جدة</p>
        <?php
            $sql_soc="SELECT * FROM soc_media WHERE soc_m_id=4";
            $res_soc=mysqli_query($conn, $sql_soc);
            $row_soc=mysqli_fetch_array($res_soc);
            echo'<a href="tel:'.$row_soc[3].'"><img src="icons/contact_blue.png">'.$row_soc[3].'</a><br><br>';
        ?>
        <p><img src="icons/clock.png"> متوفر على مدار الساعة</p>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d950648.0436750661!2d39.870637038330635!3d21.45010988521062!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c3d01fb1137e59%3A0xe059579737b118db!2z2KzYr9ip!5e0!3m2!1sar!2ssa!4v1771798923683!5m2!1sar!2ssa" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>

<div class="footer">
    <?php
        $sql_soc="SELECT * FROM soc_media WHERE soc_m_id=4";
        $res_soc=mysqli_query($conn, $sql_soc);
        $row_soc=mysqli_fetch_array($res_soc);
        echo'<p>جميع الحقوق محفوظة © 2026 مظلات وسواتر العالم الراقي  - 
                <a href="tel:'.$row_soc[3].'">'.$row_soc[3].'</a>
            </p>';
    ?>
<!--
    <p>تصميم وبرمجة
        <a href="https://api.whatsapp.com/send?phone=967736153810">علي الربيعي 778500813-967</a>
    </p>
-->
</div>