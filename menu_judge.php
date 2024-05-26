<?php
include("connection.php");
include('security.php');
$nama = $_SESSION['nama'];
?>
<link rel="stylesheet" href="menu.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
<div class="menu">
    <nav>
        <label class="smk"><img class="smks"src="assets/smks.png" alt=""></label>
        <label class="logo">E-Tournament</label>
        <ul>
            <li><a href="home_judge.php">Home</a></li>
            <li> <a href="J_rentasdesa.php">Merentas Desa</a></li>
                <li>
                    <a href="#">Sukan Tahunan
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="J_100m.php">100m</a></li>
                         <li><a href="J_200m.php">200m</a></li>
                         <li><a href="J_400m.php">400m</a></li>
                         <li><a href="J_800m.php">800m</a></li>
                         <li><a href="J_4x100m.php">4x100m</a></li>
                         <li><a href="J_4x200m.php">4x200m</a></li>
                         <li><a href="J_4x400m.php">4x400m</a></li>
                         <li><a href="J_4x800m.php">4x800m</a></li>
                         <li><a href="J_lontorpeluru.php">Lontar peluru</a></li>
                         <li><a  href="#">Lain<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="J_lemparcakera.php">Lempar cakera</a></li>
                             <li><a href="J_rejamlembing.php">Rejam lembing</a></li>
                             <li><a href="J_lompatjauh.php">Lompat jauh</a></li>
                             <li><a href="J_lompattinggi.php">Lompat tinggi</a></li>
                             <li><a href="J_lompatkijang.php">Lompat kijang</a></li>
                             <li><a href="J_tariktali.php">Tarik tali</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Kedudukan
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="Result_ST_j.php">Sukan Tahuan</a></li>
                         <li><a href="Result_rentasdesa_j.php">Merentas Desa</a></li>
                    </ul>
                </li>
                 <li><a href="index.php">Logout</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>









