<?php
require_once (UTIL.'dbUtil.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'Department.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (DB_MODEL.'DispenserActivityHistory.php');

class SearchController extends BaseController {

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function getTableName() {
        return null;
    }

    private function getSearchResult($searchString) {
        $userSearchResult = User::globalSearch('User', $searchString, $_SESSION['organizationIdList']);
        $dispenserSearchResult = Dispenser::globalSearch('Dispenser', $searchString, $_SESSION['organizationIdList']);
        $tagSearchResult = Tag::globalSearch('Tag', $searchString, $_SESSION['organizationIdList']);
        $organizationSearchResult = Organization::globalSearch('Organization', $searchString, $_SESSION['organizationIdList']);
        $departmentSearchResult = Department::globalSearch('Department', $searchString, $_SESSION['organizationIdList']);
        $tagHistorySearchResult = TagHistory::globalSearch('TagHistory', $searchString, $_SESSION['organizationIdList']);
        $dispenserActivityHistorySearchResult = DispenserActivityHistory::globalSearch('DispenserActivityHistory', $searchString, $_SESSION['organizationIdList']);

        return array_merge($userSearchResult, $dispenserSearchResult, $tagSearchResult, $organizationSearchResult, $departmentSearchResult, $tagHistorySearchResult, $dispenserActivityHistorySearchResult);
    }

    public function showEntity($searchTerm, $type, $editPermission=false, $deletePermission=false) {
        $conn = DbUtil::connect();
        $searchResultHtml = array();
        $searchResult = $this->getSearchResult($searchTerm);

        foreach ($searchResult as $key=>$value) {
            list($entity, $id) = explode(' = ', $key);
            $url = BASE_ADMIN.$entity.'/'.$id;
            $searchResultHtml[$entity][] = '<a onclick="redirectPage(\''.$url.'\')" style="cursor: pointer;">'.$value.'</a><br>';
        }

        $response = "";
        foreach ($searchResultHtml as $entity=>$values) {
            $inc = 0;
            $label = $entity;
            if ($label == 'TagHistory') {
                $label = 'Tag History';
            } else if ($label == 'DispenserActivityHistory') {
                $label = 'Dispenser Activity History';
            }
            $response .= "<h5 style='margin-top: .5rem;'>".$label."</h5>";
            foreach ($values as $value) {
                $response .= $value;
                if ($inc == 9) {
                    //$response .= '<div style="color: #007bff; text-decoration: none; cursor: pointer; margin: 0.5rem 0; background-color: transparent;" onclick="showMoreSearch(\''.$_POST['searchTerm'].'\', \''.$cookieNames[$entity].'\', \''.BASE_URL.$urlRedirect[$entity].'\')">Show More</div>';
                    break;
                }
                $inc++;
            }
            $response .= '<hr style="margin: 0.5rem 0;">';
        }
        if(!empty($response)) {
            $array = array('success'=>1, 'data'=>$response);
            echo json_encode($array);
        } else {
            echo json_encode(array('success'=>0));
        }
    }
}
