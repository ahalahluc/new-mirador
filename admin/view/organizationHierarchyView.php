<?php
include_once UTIL.'dbUtil.php';
include_once ADMIN_UTIL.'RenderUtil.php';

$conn = DbUtil::connect();
include 'header.php';

function organizationTreeStructure($organizations, $departments, $parentId=0) {
    $organizationList = array();
    foreach ($organizations as $organization) {
        $subOrganizationHtml = $deptmentHtml = "";
        $addOrgDept = false;
        if ($organization['parent_id'] == $parentId) {
            $subOrganization = organizationTreeStructure($organizations, $departments, $organization['id']);
            $organizationHtml = '<tr id="org-'.$organization['id'].'" class="cursorPointer" aria-expanded="false" onclick="showSubOrg(\'Organization\', \'org\', '.$organization['id'].')">';
            $organizationIcon = 'fa-sitemap';
            if ($organization['is_partner']) {
                $organizationIcon = 'fa-university';
            }
            $organizationHtml .= '<td><i class="fas '.$organizationIcon.'" style="padding: 0 0.4rem;"></i>'.$organization['name'];
            if (!empty($subOrganization)) {
                $addOrgDept = true;
                foreach ($subOrganization as $org) {
                    $subOrganizationHtml .= $org;
                }
            }
            if (array_key_exists($organization['id'], $departments)) {
                $addOrgDept = true;
                foreach ($departments[$organization['id']] as $department) {
                    $deptmentHtml .= '<tr id="dept-'.$department['id'].'" class="cursorPointer" aria-expanded="false" onclick="showSubOrg(\'Department\', \'dept\', '.$department['id'].')">';
                    $deptmentHtml .= '<td><span style="display: table;">';
                    $deptmentHtml .= '<i class="fas fa-building" style="display: table-cell; vertical-align: middle; padding: 0 0.4rem;"></i>';
                    $deptmentHtml .= $department['name'].'</span></td></tr>';
                }
            }

            if ($addOrgDept) {
                $organizationHtml .= '<i class="fas fa-caret-right" style="padding: 0 0.4rem;"></i>';
                $organizationHtml .= '<tr id="subOrg-'.$organization['id'].'" class="expandable-body" style="display: none;">';
                $organizationHtml .= '<td>';
                $organizationHtml .= '<div class="p-0">';
                $organizationHtml .= '<table class="table table-hover">';
                $organizationHtml .= '<tbody>';
                if (!empty($subOrganizationHtml)) {
                    $organizationHtml .= $subOrganizationHtml;
                }
                if (!empty($deptmentHtml)) {
                    $organizationHtml .= $deptmentHtml;
                }
                $organizationHtml .= '</tbody></table></div></td></tr>';
            }
            $organizationHtml .= '</td></tr>';
            $organizationList[] = $organizationHtml;
        }
    }
    return $organizationList;
}

$res = DbUtil::getSelectResult($conn, $sql);
$organization = $res->fetch_assoc();

$organizationList = organizationTreeStructure($subOrganizationList, $organizationDepartmentList, $organization['id']);
?>

<div class="content-wrapper bg-color" style="min-height: 588px;">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12">
                    <h1 class="m-0 color-dark-grey">Organizational Hierarchy</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content organizational-hierarchy">
        <div class="container-fluid">
            <nav class="main-header navbar d-block d-lg-none rounded-edges" style="z-index: 99;">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
                    </li>
                </ul>
            </nav>
            <span id="recordId" class="d-none"></span>

            <div class="row">
                <aside class="main-sidebar col-lg-2" style="display: block; top: unset;">
                    <div class="control-sidebar-content">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title cursorPointer" onclick="showSubOrg('Organization', 'org', <?=$organization['id']?>)"><?=$organization['name'];?></h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover orgHierarchyList">
                                    <tbody>
                                        <?php echo implode("", $organizationList); ?>
                                        <?php if (!empty($organizationDepartment)) {
                                            foreach ($organizationDepartment as $departments) {
                                                foreach ($departments as $department) {
                                                    echo '<tr id="dept-'.$department['id'].'" class="cursorPointer" aria-expanded="false" onclick="showSubOrg(\'Department\', \'dept\', '.$department['id'].')">';
                                                    echo '<td><span style="display: table;">';
                                                    echo '<i class="fas fa-building" style="display: table-cell; vertical-align: middle; padding: 0 0.4rem;"></i>';
                                                    echo $department['name'];
                                                    echo '</span></td></tr>';
                                                }
                                            }
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </aside>
                <div class="col-12 col-lg-7" id="detailHtml">
                </div>

                <div class="col-12 col-lg-3">
                    <div id="relatedRecordsSection" class="card card-gray container-lg" style="box-shadow: none;">
                        <div class="card-body">
                            <h5 class="m-0" style="text-align: center;">Related Records</h5>
                            <hr style="background-color: #666;">
                            <div>
                                <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                    <div class="form-group">
                                        <a class="ahref" onclick="organizationHierarchyRedirect('<?=BASE_ADMIN?>DispenserStatus')">Dispenser Status Report</a>
                                    </div>
                                <?php } ?>
                                <?php if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) { ?>
                                    <hr>
                                    <div class="form-group">
                                        <a class="ahref" onclick="organizationHierarchyRedirect('<?=BASE_ADMIN?>DispenserActivityHistory')">Sanitization Report</a>
                                    </div>
                                <?php } ?>
                                <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                    <hr>
                                    <div class="form-group">
                                        <a class="ahref" onclick="organizationHierarchyRedirect('<?=BASE_ADMIN?>TagHistory')">Tag History</a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                        <div class="card card-gray container-lg" style="box-shadow: none;">
                            <div class="card-body">
                                <h5 class="m-0" style="text-align: center;">Daily Summary</h5>
                                <hr style="background-color: #666;">
                                <div>
                                    <div class="form-group">
                                        <label>Registered User Events:&nbsp;&nbsp;</label><span id="registeredUsers"></span>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <label>Unregistered User Events:&nbsp;&nbsp;</label><span id="unregisteredUsers"></span>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <label>Total Events:&nbsp;&nbsp;</label><span id="totalEvents"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    </section>
</div>
<?php include 'footer.php'; ?>
<script>
    $(document).ready(function() {
        $('.card-title').click();
    });
</script>
