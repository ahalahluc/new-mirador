<?php
    include 'header.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once HELPER.'BaseHelper.php';
    include_once HELPER.'UserSnapshotHelper.php';
    include_once VIEW.'chart.php';

    $dashboardController = new DashboardController();
    $baseHelper = new BaseHelper();
    $userSnapshotHelper = new UserSnapshotHelper();
    if (!empty($_SESSION['organizations'])) {
        $organizationConfiguration = json_decode($_SESSION['organizations'][0]->configuration, true);
    }
?>

    <div class="content-wrapper bg-color " style="min-height: 461px;">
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
    //include 'dashboardViewJs.php';
    ?>
    <script>
    var charts=[];
    if ($('#adminDashboardFilters').length) {
        dashboardRefreshCharts();
    }
    if ($('#saffDashboardFilters').length) {
        staffUserDashboardRefreshCharts('<?=$user->id;?>', '<?=$user->userTypeId;?>');
    }
    </script>
