<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="default.php"><img src="logo/madlat_logo2.png"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav">
            <?php
                $sql_categ="SELECT * FROM category_product";
                $res_categ=mysqli_query($conn, $sql_categ);
                echo'<li class="nav-item">
                        <a class="nav-link">&nbsp;&nbsp;</a>
                    </li>';
                while($row_categ=mysqli_fetch_array($res_categ))
                {
                    echo'<li class="nav-item">
                        <a class="nav-link" href="morecategories.php?id='.$row_categ[0].'">'.$row_categ[1].'</a>
                    </li>';
                }
//                echo'<li class="nav-item dropdown">
//                        <a class="nav-link dropdown-toggle" href="" role="button" data-bs-toggle="dropdown" aria-expanded="false">اصباغ</a>
//                        <ul class="dropdown-menu">
//                            <li><a class="dropdown-item" href="#">اصباغ داخلية</a></li>
//                            <li><a class="dropdown-item" href="#">اصباغ خارجية</a></li>
//                            <li><hr class="dropdown-divider"></li>
//                            <li><a class="dropdown-item" href="#">عزل مائي وحراري</a></li>
//                        </ul>
//                    </li>';
            ?>
        </ul>
    </div>
  </div>
</nav>