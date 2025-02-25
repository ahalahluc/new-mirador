<?php
$authenticationController = new AuthenticationController();

if (!empty($sideBarMenuArray)) {
    foreach ($sideBarMenuArray as $menukey=>$menuArr) {
        if (array_key_exists($type, $menuArr)) {
            $sidebarMenu = '<div class="sidebar sidebarMenu">
                                <nav style="padding-top: 15px;">
                                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">';
            $mobileSidebarMenu = '<div class="d-block d-lg-none mt-2 mb-2">
                                    <select id="selectSubMenu" onchange="redirectPage(this.value)">';
            foreach ($menuArr as $key=>$value) {
                if ($authenticationController->userHasPermission($user, $key, 'GET')) {
                    if (($menukey == 'Management' && isset($value['accesslevel']) && in_array($value['accesslevel'], $_SESSION['moduleAccess'])) || ($menukey != 'Management')) {
                        if (is_array($value)) {
                            $label = $value['label'];
                        } else {
                            $label = $value;
                        }
                        $selectedClass = $selected = "";
                        if ($type == $key) {
                            $selectedClass = "active";
                            $selected = "selected";
                        }
                        $sidebarMenu .= '<li class="nav-item">';
                        $sidebarMenu .= '<a href="'.BASE_ADMIN.$key.'" class="nav-link '.$selectedClass.'">';
                        $sidebarMenu .= '<p>'.$label.'</p>';
                        $sidebarMenu .= '</a></li>';

                        $mobileSidebarMenu .= '<option value="'.BASE_ADMIN.$key.'" '.$selected.'>'.$label.'</option>';
                    }
                }
            }

            $sidebarMenu .= '</ul></nav></div>';
            $mobileSidebarMenu .= '</select></div>';
            echo $sidebarMenu;
            echo $mobileSidebarMenu;
        }
    }
}
?>
