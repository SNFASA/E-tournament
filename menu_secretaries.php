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
                <a href="#">Annual sports
                    <i class="fas fa-caret-down"></i>
                </a>
                    <ul>
                         <li><a href="athletic_su.php">Athletics</a></li>
                         <li><a href="lst_su.php">Sports House Participants</a></li>
                         <li><a href="lst_guru.php">Sports House Teacher</a></li>
                    </ul>
            </li>
                <li>
                    <a href="#">Annual sports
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
                         <li><a href="ST_lontorpeluru_SU.php">Bullet-Throwing</a></li>
                         <li><a  href="#">other<i class="fas fa-caret-right"></i>
                         </a>
                         <ul>
                             <li><a href="ST_lemparcakera_SU.php">Throw Discus</a></li>
                             <li><a href="ST_rejamlembing_SU.php">Javelin</a></li>
                             <li><a href="ST_lompatjauh_SU.php">Long jump</a></li>
                             <li><a href="ST_lompattinggi_SU.php">High jump</a></li>
                             <li><a href="ST_lompatkijang_SU.php">Triple jump</a></li>
                             <li><a href="ST_tariktali_SU.php">Tug of War</a></li>
                         </ul>
                    </ul>
                </li>
                <li>
                    <a href="#">Judge
                        <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                    <li><a href="list_juri.php">Judges</a></li>
                        <li><a href="s_rentasdesa.php">Long run</a></li>
                        <li>
                            <a href="#">Annual sports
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
                                <li><a href="s_lontorpeluru.php">Bullet-Throwing</a></li>
                                <li><a  href="#">other<i class="fas fa-caret-right"></i></a>
                                    <ul>
                                        <li><a href="s_lemparcakera.php">Event Throw Discus</a></li>
                                        <li><a href="s_rejamlembing.php">Javelin</a></li>
                                        <li><a href="s_lompatjauh.php">Event Long jump</a></li>
                                        <li><a href="s_lompattinggi.php">High jump</a></li>
                                        <li><a href="s_lompatkijang.php">Triple jump</a></li>
                                        <li><a href="s_tariktali.php">Tug of War</a></li>
                                        
                                    </ul>
                                </li>
                                   
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">Result
                    <i class="fas fa-caret-down"></i>
                    </a>
                    <ul>
                         <li><a href="Result_ST.php">Annual sports</a></li>
                         <li><a href="Result_rentasdesa.php">Long run</a></li>
                    </ul>
                </li>
                 
                 <li><a href="import2.php">Import</a></li>
                 <li><a href="export.php">Export</a></li>
                 <li><a href="index.php">Sign out</a></li>
                 <li><a  class="active"><?php echo $nama ; ?></a></li>
     
        </ul>
    </nav>
</div>

