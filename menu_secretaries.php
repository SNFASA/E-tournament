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
            <li><a href="home_secretaries.php">Home</a></li>
            <li>
                <a href="#">Rumah Sukan
                    <i class="fas fa-caret-down"></i>
                </a>
                    <ul>
                         <li><a href="soalan_insert2.php">Olahragawan</a></li>
                         <li><a href="soalan_update2.php">Peserta Rumah Sukan</a></li>
                    </ul>
            </li>
                <li>
                    <a href="#">Sukan Tahunan
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="guru_insert2.php">100m</a></li>
                         <li><a href="guru_update2.php">200m</a></li>
                         <li><a href="guru_delete2.php">400m</a></li>
                         <li><a href="guru_jawapan2.php">800m</a></li>
                         <li><a href="guru_senarai.php">Lontar peluru</a></li>
                         <li><a  href="#">Lain<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="kelas_insert2.php">Lempar cakera</a></li>
                             <li><a href="kelas_update2.php">Rejam lembing</a></li>
                             <li><a href="kelas_delete2.php">Lompat jauh</a></li>
                             <li><a href="kelas_senarai.php">Lompat tinggi</a></li>
                             <li><a href="kelas_senarai.php">Lompat kijang</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Juri
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                    <li>
                    <a href="#">Sukan Tahunan
                    <i class="fas fa-caret-right"></i>
                    </a>
                    <ul>
                         <li><a href="guru_insert2.php">100m</a></li>
                         <li><a href="guru_update2.php">200m</a></li>
                         <li><a href="guru_delete2.php">400m</a></li>
                         <li><a href="guru_jawapan2.php">800m</a></li>
                         <li><a href="guru_senarai.php">Lontar peluru</a></li>
                         <li><a  href="#">Lain<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="kelas_insert2.php">Lempar cakera</a></li>
                             <li><a href="kelas_update2.php">Rejam lembing</a></li>
                             <li><a href="kelas_delete2.php">Lompat jauh</a></li>
                             <li><a href="kelas_senarai.php">Lompat tinggi</a></li>
                             <li><a href="kelas_senarai.php">Lompat kijang</a></li>
                         </ul>
                    </ul>
                </li>
                         <li><a href="pelajar_update2.php">Merentas Desa</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">Kedudukan
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="pelajar_insert2.php">Sukan Tahuan</a></li>
                         <li><a href="pelajar_update2.php">Merentas Desa</a></li>
                    </ul>
                </li>
                 
                 <li><a href="index.php">Import</a></li>
                 <li><a href="index.php">Export</a></li>
                 <li><a href="index.php">Logout</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>
<div class="container">
  <div class="one">SELAMAT DATANG <br>E-TOURNAMENT</br></div>
  <div class="two"><img src="assets/home.png" alt=""></div>
</div>

