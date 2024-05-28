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
            <li><a href="home_teacher1.php">Home</a></li>
            <li>
                <a href="#">Annual sports
                    <i class="fas fa-caret-down"></i>
                </a>
                    <ul>
                         <li><a href="athletic1.php">Athletics</a></li>
                         <li><a href="list1.php">Sports House Participants</a></li>
                    </ul>
            </li>
                <li>
                    <a href="#">Annual sports
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="ST_100M_1.php">100m</a></li>
                         <li><a href="ST_200M_1.php">200m</a></li>
                         <li><a href="ST_400M_1.php">400m</a></li>
                         <li><a href="ST_800M_1.php">800m</a></li>
                         <li><a href="ST_4x100m_1.php">4x100m</a></li>
                        <li><a href="ST_4x200m_1.php">4x200m</a></li>
                        <li><a href="ST_4x400m_1.php">4x400m</a></li>
                        <li><a href="ST_4x800m_1.php">4x800m</a></li>
                         <li><a href="ST_lontorpeluru_1.php">Bullet-Throwing</a></li>
                         <li><a  href="#">other<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="ST_lemparcakera_1.php"> Throw Discus</a></li>
                             <li><a href="ST_rejamlembing_1.php">Javelin</a></li>
                             <li><a href="ST_lompatjauh_1.php">Long jump</a></li>
                             <li><a href="ST_lompattinggi_1.php">High jump</a></li>
                             <li><a href="ST_lompatkijang_1.php">Triple jump</a></li>
                             <li><a href="ST_tariktali_1.php">Tug of War</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Result
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="Result_ST1.php">Annual sports</a></li>
                         <li><a href="Result_rentasdesa1.php">Long run</a></li>
                    </ul>
                </li>
                 <li><a href="index.php">Sign out</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>
