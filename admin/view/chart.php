<?php
    $screenWidth = (!empty($_COOKIE['screenWidth']))?$_COOKIE['screenWidth']:1200;
    $barChartHeight = 280;
    $chartHeight = 306;
    $missOppoChartHeight = 250;
    $pieChartHeight = 273;
    if ($screenWidth < 576) {
        $barChartHeight = 400;
        $chartHeight = 400;
        $missOppoChartHeight = 370;
    } else if ($screenWidth < 768) {
        $barChartHeight = 360;
        $chartHeight = 360;
        $missOppoChartHeight = 330;
    } else if ($screenWidth < 992) {
        $barChartHeight = 320;
        $chartHeight = 320;
        $missOppoChartHeight = 290;
    } else if ($screenWidth < 1300) {
        $chartHeight = 315;
    } else if ($screenWidth < 1400) {
        $chartHeight = 311;
    } else if ($screenWidth < 1500) {
        $chartHeight = 308;
    }
?>

    <script src="<?=JS?>chartjs/Chart.min.js"></script>
    <script src="<?=JS?>chartjs/chartjs-plugin-labels.js"></script>
    <script src="<?=JS?>chartjs/hammerjs@2.0.8.js"></script>
    <script src="<?=JS?>chartjs/chartjs-plugin-zoom.js"></script>
    <link rel="stylesheet" href="<?=JS?>chartjs/Chart.min.css">
    <script src="<?=JS?>chart.js"></script>
