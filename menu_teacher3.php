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
            <li><a href="home_teacher3.php">Home</a></li>
            <li>
                <a href="#">Rumah Sukan
                    <i class="fas fa-caret-down"></i>
                </a>
                    <ul>
                         <li><a href="athletic3.php">Athletics</a></li>
                         <li><a href="list3.php">Sports House Participants</a></li>
                    </ul>
            </li>
                <li>
                    <a href="#">Annual sports
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="ST_100M_3.php">100m</a></li>
                         <li><a href="ST_200M_3.php">200m</a></li>
                         <li><a href="ST_400M_3.php">400m</a></li>
                         <li><a href="ST_800M_3.php">800m</a></li>
                         <li><a href="ST_4x100m_3.php">4x100m</a></li>
                        <li><a href="ST_4x200m_3.php">4x200m</a></li>
                        <li><a href="ST_4x400m_3.php">4x400m</a></li>
                        <li><a href="ST_4x800m_3.php">4x800m</a></li>
                         <li><a href="ST_lontorpeluru_3.php">Bullet-Throwing</a></li>
                         <li><a  href="#">Other<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="ST_lemparcakera_3.php"> Throw Discus</a></li>
                             <li><a href="ST_rejamlembing_3.php">Javelin</a></li>
                             <li><a href="ST_lompatjauh_3.php"> Long jump</a></li>
                             <li><a href="ST_lompattinggi_3.php">High jump</a></li>
                             <li><a href="ST_lompatkijang_3.php">Triple jump</a></li>
                             <li><a href="ST_tariktali_3.php">Tug of War</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Result
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="Result_ST3.php">Annual sports</a></li>
                         <li><a href="Result_rentasdesa3.php">Long run</a></li>
                    </ul>
                </li>
                 <li><a href="index.php">Sign out</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>
