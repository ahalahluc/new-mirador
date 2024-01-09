<?php
    include 'header.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once HELPER.'BaseHelper.php';
    include_once VIEW.'chart.php';

    $dashboardController = new DashboardController();
    $baseHelper = new BaseHelper();
    if (!empty($_SESSION['organizations'])) {
        $organizationConfiguration = json_decode($_SESSION['organizations'][0]->configuration, true);
    }
?>

    <div class="content-wrapper bg-color-light-teal " style="min-height: 461px;">
        <?php
        if ($dashboardController->getUserRole() == 6) {
            include "staffUserDashboardView.php";
        } else {
            include 'adminUserDashboardView.php';
        ?>
        <?php } ?>
    </div>

    <?php
    include 'footer.php';
    include 'dashboardViewJs.php';
    ?>
