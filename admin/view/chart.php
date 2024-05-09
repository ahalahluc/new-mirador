<?php
    $screenWidth = (!empty($_COOKIE['screenWidth']))?$_COOKIE['screenWidth']:1200;
    $chartHeight = 306;
    if ($screenWidth < 576) {
        $chartHeight = 400;
    } else if ($screenWidth < 768) {
        $chartHeight = 360;
    } else if ($screenWidth < 992) {
        $chartHeight = 320;
    } else if ($screenWidth < 1300) {
        $chartHeight = 315;
    } else if ($screenWidth < 1400) {
        $chartHeight = 311;
    } else if ($screenWidth < 1500) {
        $chartHeight = 308;
    }
?>

    <script src="<?=JS?>chartjs/chart.js"></script>
    <script src="<?=JS?>chart-4.js?v=<?=VERSION?>"></script>
