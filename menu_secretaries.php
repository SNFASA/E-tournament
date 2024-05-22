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
        <label class="logo2">E-Tournament</label>
        <ul>
            <li><a href="home_secretaries.php">Home</a></li>
            <li>
                <a href="#">Rumah Sukan
                    <i class="fas fa-caret-down"></i>
                </a>
                    <ul>
                         <li><a href="athletic_su.php">Olahragawan</a></li>
                         <li><a href="lst_su.php">Peserta Rumah Sukan</a></li>
                         <li><a href="lst_guru.php">Guru Rumah Sukan</a></li>
                    </ul>
            </li>
                <li>
                    <a href="#">Sukan Tahunan
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="ST_100M_SU.php">100m</a></li>
                         <li><a href="ST_200M_SU.php">200m</a></li>
                         <li><a href="ST_400M_SU.php">400m</a></li>
                         <li><a href="ST_800M_SU.php">800m</a></li>
                         <li><a href="ST_4x100m_SU.php">4x100m</a></li>
                         <li><a href="ST_4x200m_SU.php">4x200m</a></li>
                         <li><a href="ST_4x400m_SU.php">4x400m</a></li>
                         <li><a href="ST_4x800m_SU.php">4x800m</a></li>
                         <li><a href="ST_lontorpeluru_SU.php">Lontar peluru</a></li>
                         <li><a  href="#">Lain<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="ST_lemparcakera_SU.php">Lempar cakera</a></li>
                             <li><a href="ST_rejamlembing_SU.php">Rejam lembing</a></li>
                             <li><a href="ST_lompatjauh_SU.php">Lompat jauh</a></li>
                             <li><a href="ST_lompattinggi_SU.php">Lompat tinggi</a></li>
                             <li><a href="ST_lompatkijang_SU.php">Lompat kijang</a></li>
                             <li><a href="ST_tariktali_SU.php">Tarik tali</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Juri
                        <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                    <li><a href="list_juri.php">Juri</a></li>
                        <li><a href="pelajar_update2.php">Merentas Desa</a></li>
                        <li>
                            <a href="#">Sukan Tahunan
                                <i class="fas fa-caret-right"></i>
                            </a>
                            <ul>
                                <li><a href="s_100m.php">100m</a></li>
                                <li><a href="s_200m.php">200m</a></li>
                                <li><a href="s_400m.php">400m</a></li>
                                <li><a href="s_800m.php">800m</a></li>
                                <li><a href="s_4x100m.php">4x100m</a></li>
                                <li><a href="s_4x200m.php">4x200m</a></li>
                                <li><a href="s_4x400m.php">4x400m</a></li>
                                <li><a href="s_4x800m.php">4x800m</a></li>
                                <li><a href="s_lontorpeluru.php">Lontar peluru</a></li>
                                <li><a  href="#">Lain<i class="fas fa-caret-right"></i></a>
                                    <ul>
                                        <li><a href="s_lemparcakera.php">Lempar cakera</a></li>
                                        <li><a href="s_rejamlembing.php">Rejam lembing</a></li>
                                        <li><a href="s_lompatjauh.php">Lompat jauh</a></li>
                                        <li><a href="s_lompattinggi.php">Lompat tinggi</a></li>
                                        <li><a href="s_lompatkijang.php">Lompat kijang</a></li>
                                        <li><a href="s_tariktali.php">Tarik Tali</a></li>
                                        
                                    </ul>
                                </li>
                                   
                            </ul>
                        </li>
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
                 
                 <li><a href="import2.php">Import</a></li>
                 <li><a href="export.php">Export</a></li>
                 <li><a href="index.php">Logout</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>

