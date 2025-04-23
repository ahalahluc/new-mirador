<?php
include_once UTIL.'dbUtil.php';

class RenderUtil {

    protected static $showSearchableSelect = array("organization_id", "department_id", "dispenser_group_id",
        "user_typeid", "organization_type_id", "user_id", "dispenser_id", "parent_id", "entity",
        "permission_id", "country_code", "tag_id", "role_id", "dispenser_model_id", "user_type_id", "entity_name");

    public static function getColumnName($column) {
        if (is_array($column)) {
            return $column['Label'];
        } else {
            return $column;
        }
    }

    public static function getColumnValue($columnType, $value) {
        if ($columnType == IMAGE) {
            if (file_exists(ORGANIZATION_IMAGES.$value)) {
                return '<img src="'.ORGANIZATION_IMAGES_URL.$value.'" width="30">';
            } else {
                return '';
            }
        }
        return $value;
    }

    public static function getFieldLabelName($column) {
        if (is_array($column)) {
            $fieldLabel = $column['Label'];
        } else {
            $fieldLabel = $column;
        }
        $fieldLabel = str_replace('(%)', '', $fieldLabel);
        $fieldLabel = str_replace('(feet)', '', $fieldLabel);
        $fieldLabel = str_replace('(dBm)', '', $fieldLabel);
        $fieldLabel = str_replace('(weeks)', '', $fieldLabel);
        $fieldLabel = str_replace('(Required)', '', $fieldLabel);
        return $fieldLabel;
    }

    /**
     * Used to render the basic input elements as given in column spec.
     * NONE - Just gives value in bold
     * TEXTFIELD - Text field with name as key and value as entity value.
     * TEXTAREA - Text area with name as key and value as entity value. can have rows and cols defined in spec.
     * For example, 
     *  'address1' => array('Label'=>'Address1', 'Style'=>TEXTAREA, 'rows'=>'10', 'cols'=>'20')
     * CHECKBOX - Checkbox  with name as key and value as entity value
     * OPTIONS - Select with either fix or database data. Should have either two dimentional array data with name and value
     * or sql that can give data to be shown in two columns as name and value. For example,
     *  'deliveryPreference'=> array('Label'=>'Delivery Preference', 'Style'=>OPTIONS, 'data'=>array('1'=>'Maruti', '2'=>'Hyundai'))
     * or
     *  'deliveryPreference'=> array('Label'=>'Delivery Preference', 'Style'=>OPTIONS, 'sql'=>'select id as name, name as value from state')
     */

    public static function getColumnComponent($key, $column, $entity, $prefilled=null) {
        if (isset($entity->$key)) {
            $tag = '<b>'.$entity->$key.'</b>';
        }
        if (is_array($column) && !empty($column)) {
            $prefix = '';
            $requiredClass = '';
            if (isset($column['Required']) && !empty($column['Required']) && $column['Required'] == REQUIRED) {
                $prefix = '<span class="text-danger"> * </span>';
                $requiredClass = ' required';
            }
            $disabled='';
            if (isset($column['Enabled']) && $column['Enabled']==false) {
                $disabled='disabled';
            }

            $maxlength = '';
            if (!empty($column['maxlength'])) {
                $maxlength = ' maxlength="'.$column['maxlength'].'" ';
            }

            $tag = '<label>'.self::getColumnName($column).$prefix.'</label>';
            switch($column['Style']) {
                case NONE:
                    $tag = '<label class="form-control">'.$entity->$key.'<input class="form-control" type="hidden" value="'.$entity->$key.'" id="'.$key.'" name="'.$key.'"></label>';
                    break;

                case PREFILLED:
                    if (!empty($prefilled) && is_array($prefilled) && isset($prefilled[$key])) {
                        $tag .= '<input class="form-control '.$requiredClass.'" type="text" id="'.$key.'" name="'.$key.'" value="'.$prefilled[$key].'" disabled/>';
                        $tag .= '<input type="hidden" id="'.$key.'" name="'.$key.'" value="'.$prefilled[$key].'"/>';
                    } else {
                        $tag .= '<input class="form-control '.$requiredClass.'" type="text" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" disabled/>';
                        $tag .= '<input type="hidden" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'"/>';
                    }
                    break;

                case TEXTFIELD:
                    $tag .= '<input class="form-control '.$requiredClass.'" type="text" id="'.$key.'" name="'.$key.'" value="'.(isset($entity->$key)?htmlspecialchars($entity->$key):"").'" '.$disabled.' '.$maxlength.'/>';
                    break;

                case PASSWORD:
                    $tag .= '<div class="input-group">';
                    $tag .= '<input class="form-control '.$requiredClass.'" type="password" id="'.$key.'" name="'.$key.'" value="" autocomplete="off" '.$disabled.'/>';
                    $tag .= '<div class="input-group-append">';
                    $tag .= '<div class="input-group-text" onclick="showPassword(\''.$key.'\', \''.$key.'Icon\')">';
                    $tag .= '<span id="'.$key.'Icon" class="cursorPointer fas fa-eye"></span>';
                    $tag .= '</div></div></div>';
                    break;

                case TEXTAREA:
                    $rowsCols = '';
                    if (isset($column['Rows'])) {
                        $rowsCols = ' rows="'.$column['Rows'].'"';
                    }
                    if (isset($column['Cols'])) {
                        $rowsCols .= ' cols="'.$column['Cols'].'"';
                    }
                    $style = '';
                    if (isset($column['Resize']) && $column['Resize'] == NONE) {
                        $style = 'style="resize: none;"';
                    }
                    $tag .= '<textarea class="form-control '.$requiredClass.'" '.$style.' '.$rowsCols.' id="'.$key.'" name="'.$key.'" '.$disabled.'>'.$entity->$key.'</textarea>';
                    break;

                case CHECKBOX:
                    $checked = '';
                    // Following needs to be corrected
                    if ($entity->$key == 1 || $entity->$key == 'TRUE') {
                        $checked = "checked";
                    }
                    $tag .= '<input class="form-control ml-3 checkbox '.$requiredClass.'" type="checkbox" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" '.$checked.' '.$disabled.'/>';
                    break;

                case MULTIPLE:
                    if (!empty($column['data'])) {
                        $options = $column['data'];
                    }
                    $values = "";
                    if (!empty($entity->$key)) {
                        $values = explode(',', $entity->$key);
                    }
                    if (!empty($options)) {
                        $i=0;
                        foreach ($options as $value=>$name){
                            $checked = "";
                            if (!empty($values) && in_array($value, $values)) {
                                $checked = "checked";
                            }
                            $tag .= '<div class="mb-2"><input class="form-control float-left mr-3 checkbox " type="checkbox" id="'.$key.$i.'" name="'.$key.'[]" value="'.$value.'" '.$checked.'/> <span>'.$name.'</span></div>';
                            $i++;
                        }
                    }
                    break;

                case OPTIONS:
                    $options = array();
                    $multiple = '';
                    $onChange = '';
                    $componentName = $key;
                    if (isset($column['Multiple']) && !empty($column['Multiple'])) {
                        $multiple = 'multiple';
                        $componentName .='[]';
                    }
                    if (!empty($column['data'])) {
                        $options = $column['data'];
                    } else if (!empty($column['sql'])) {
                        $options = self::getOptionData($column['sql']);
                    } else if (!empty($column['Range'])) {
                        $options = self::getRangeData($column['Range']);
                    }
                    $searchableSelectClass = "";
                    if (in_array($column['dbFieldName'], RenderUtil::$showSearchableSelect)) {
                        $searchableSelectClass = " searchableSelectClass ";
                    }

                    if (!empty($column['onChange'])) {
                        $onChange = 'onchange="'.$column['onChange'].'"';
                    }
                    
                    $tag .= '<select class="form-control '.$searchableSelectClass.$requiredClass.'" id='.$componentName.' name='.$componentName.' '.$disabled.' '.$multiple.' '.$onChange.' placeholdername="'.self::getFieldLabelName($column).'">';
                    if (!empty($options)) {
                        $tag .= '<option></option>';
                        foreach ($options as $value=>$name){
                            $selected = "";
                            if (isset($entity->$key)) {
                                if ($entity->$key == $name)
                                    $selected = "selected";
                            }
                            $tag .= '<option value="'.$value.'" '.$selected.'>'.$name.'</option>';
                        }
                    }
                    $tag .= '</select>';
                    break;

                case DATE:
                    $valueStr = $entity->$key;
                    if (!empty($valueStr)) {
                        $valueStr = substr($valueStr,0,10);
                    }
                    $tag .= '<input class="form-control '.$requiredClass.'" type="date" id="'.$key.'" name="'.$key.'" value="'.$valueStr.'" '.$disabled.'/>';
                    break;

                case CURRENCY:
                    $tag .= '<input class="form-control '.$requiredClass.'" type="number" min="0.00" step="0.01" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" '.$disabled.'/>';
                    break;

                case NUMBER:
                    $tag .= '<input class="form-control '.$requiredClass.'" type="number" min="0" step="1" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" '.$disabled.'/>';
                    break;

                case FILE:
                    $tag .= '<input class="form-control '.$requiredClass.'" type="file" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" '.$disabled.'/>';
                    break;

                case IMAGE:
                    $tag .= '<input class="form-control '.$requiredClass.'" type="file" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'" '.$disabled.' accept="image/gif, image/jpeg, image/png" />';
                    break;

                case LABEL:
                    $tag .= ' :&nbsp;&nbsp;'.$entity->$key;
                    break;

                default:
                    $tag .= '<label class="form-control">'.$entity->$key.'<input type="hidden" value="'.$entity->$key.'" id="'.$key.'" name="'.$key.'"></label>';
                    break;
            }
        } else {
            $tag .= '<input class="form-control" type="text" id="'.$key.'" name="'.$key.'" value="'.$entity->$key.'"/>';
        }
        return $tag;
    }

    public static function getUserOrganizationDepartmentHtml($data, $column) {
        $options = array();
        $multiple = '';
        $onChange = '';

        $requiredClass = '';
        if (isset($column['Required']) && !empty($column['Required']) && $column['Required'] == REQUIRED) {
            $prefix = '<span class="text-danger"> * </span>';
            $requiredClass = ' required';
        }

        if (!empty($column['sql'])) {
            $options = self::getOptionData($column['sql']);
        }

        $tag = '<label>Organization - Department'.$prefix.'</label>';
        $organizationList = array();
        if (!empty($data['organizationId'])) {
            $organizationList = explode(",", $data['organizationId']);
        } else {
            $organizationList = array('defaultOrg');
        }
        if (!empty($data['departmentId'])) {
            $departmentList = explode(",", $data['departmentId']);
        }
        $i = 0;
        foreach ($organizationList as $organization) {
            $organizationSelectId = 'organizationId'.$i;
            $departmentSelectId = 'departmentId'.$i;
            $onChange = 'onchange="setDepartment(\''.$organizationSelectId.'\', \''.$departmentSelectId.'\'); setTag(\''.$organizationSelectId.'\', \'tagId\', \'recordId\');"';
            $tag .= '<div class="row p-0 col-12 col-sm-12 mb-2" id="orgDeptSection'.$i.'">';
            $tag .= '<div class="col-5 col-sm-5 mr-2">';
            $tag .= '<select class="form-control searchableSelectClass '.$requiredClass.'" id='.$organizationSelectId.' name="organizationId[]" '.$onChange.' placeholdername="'.self::getFieldLabelName($column).'">';
            if (!empty($options)) {
                $tag .= '<option></option>';
                foreach ($options as $value=>$name){
                    $selected = "";
                    if ($organization == $name) {
                        $selected = "selected";
                    }
                    $tag .= '<option value="'.$value.'" '.$selected.'>'.$name.'</option>';
                }
            }
            $tag .= '</select>';
            $tag .= '</div>';
            $tag .= '<div class="col-5 col-sm-5">';
            $tag .= '<select class="form-control searchableSelectClass '.$requiredClass.'" id='.$departmentSelectId.' name="departmentId[]" placeholdername="Department">';
            $departmentOptions = self::getOptionData("select d.`id` as value, d.`name` as name from department d left join organization o on o.id=d.organization_id where o.name='".$organization."' and d.is_deleted=0");
            $tag .= '<option></option>';
            if (!empty($departmentOptions)) {
                foreach ($departmentOptions as $value=>$name){
                    $selected = "";
                    if (!empty($departmentList[$i]) && $departmentList[$i] == $name) {
                        $selected = "selected";
                    }
                    $tag .= '<option value="'.$value.'" '.$selected.'>'.$name.'</option>';
                }
            }
            $tag .= '</select>';
            $tag .= '</div>';
            if ($i > 0) {
                $tag .= '<button type="button" onclick="deleteOrganizationDepartmentSection('.$i.')" class="btn btn-tool"><i class="fas fa-times"></i></button>';
            }
            $tag .= '</div>';
            $i++;
        }
        return $tag;
    }

    public static function getTopFilterComponent($key, $column) {
        $tag = '';
        $label = '';
        $prefix = '';
        $disabled = '';
        $filterHidden = '';
        if (is_array($column) && !empty($column)) {
            if (isset($column["Label"]) && !empty($column["Label"])) {
                $label = $column["Label"];
            }
            if (isset($column['Required']) && !empty($column['Required']) && $column['Required'] == REQUIRED) {
                $prefix = '<span class="text-danger"> * </span>';
            }
            if (isset($column['Enabled']) && $column['Enabled']==false) {
                $disabled = 'disabled';
            }
            if (isset($column['Hidden']) && $column['Hidden']==true) {
                $filterHidden = 'd-none';
            }
            switch($column['Style']) {
                case NONE:
                    break;

                case DATEFILTER:
                    $tag .= '<div class="form-group form-inline row justify-content-center justify-content-md-start '.$filterHidden.'">';
                    $tag .= '<div class="col-12 col-sm-8 col-md-6 col-xl-4 d-flex">';
                    $tag .= '<label for="'.$label.'" class="col-sm-4" style="justify-content:left">'.$label.$prefix.' </label>';
                    $tag .= '<div class="col-8 p-0" style="float:left;">';
                    $tag .= '<input class="form-control dateRangeInput d-inline-block " type="text" name="'.$key.'" id="'.$key.'" value="" style="width: 94%;" placeholder="Select Date" onchange="changeDateRange(this.value, \''.$key.'cancelButton\')" />';
                    $tag .= '<button id="'.$key.'cancelButton" type="button" class="cancelButton d-none"><span aria-hidden="true">×</span></button>';
                    $tag .= '</div></div></div>';
                    break;

                case OPTIONS:
                    $options = array();
                    $multiple = '';
                    $onChange = '';
                    if (isset($column['Multiple']) && !empty($column['Multiple'])) {
                        $multiple = 'multiple';
                    }
                    if (isset($column['data']) && !empty($column['data'])) {
                        $options = $column['data'];
                    } else if  (isset($column['sql']) && !empty($column['sql'])) {
                        $options = self::getOptionData($column['sql']);
                    }
                    $elementId = self::getElementId($label);
                    $tag = '<div class="form-group form-inline row justify-content-center justify-content-md-start '.$filterHidden.'">';
                    $tag .= '<div id="'.$elementId.'_filter_container" class="col-12 col-sm-8 col-md-6 col-xl-4 d-flex">';
                    $tag .= '<label class="col-4 justify-content-start">'.$label.$prefix.' </label>';
                    $searchableSelectClass = "";
                    if (in_array($key, RenderUtil::$showSearchableSelect)) {
                        $searchableSelectClass = " searchableSelectClass ";
                    }
                    if (!empty($column['onChange'])) {
                        $onChange = 'onchange="'.$column['onChange'].'"';
                    }

                    $selectDropdown = '<div class="col-8 p-0">';
                    $selectDropdown .= '<select id="'.$key.'" name="'.$key.'" class="form-control input-sm col-sm-6 justify-content-start '.$multiple.' '.$searchableSelectClass.'" '.$multiple.' '.$onChange.' '.$disabled.' placeholdername="'.self::getFieldLabelName($column).'">';
                    if (!empty($options)) {
                        if (empty($multiple)) {
                            $selectDropdown .= '<option></option>';
                        }
                        if (!empty($column['pageTitle']) && ($column['pageTitle'] == 'DispenserActivityHistory' || $column['pageTitle'] == 'TagHistory')) {
                            $selectDropdown .= '<option value="untagged" >Unregistered Users</option>';
                        }
                        foreach ($options as $value=>$name){
                            $selectDropdown .= '<option value="'.$value.'" >'.$name.'</option>';
                        }
                    }
                    $selectDropdown .= '</select>';
                    $tag .= $selectDropdown;
                    if ($key == 'department_id') {
                        $tag .= '<p class="dropdown-suggestion m-0">Organization Not Selected</p>';
                    }
                    $tag .= '</div></div></div>';
                    break;
            }
        }
        return $tag;
    }

    public static function getTopFilterBarHtml($columnSpec=array()) {
        $htmlCode = '';
        if (!empty($columnSpec)) {
            $htmlCode .= '<div id="filters" class="row mb-3" style="display: none;">';
            $htmlCode .= '<div class="col-sm-12">';
            $htmlCode .= '<form id="filterForm" onsubmit="return false;">';
            foreach ($columnSpec as $key=>$column) {
                $htmlCode .= self::getTopFilterComponent($key, $column);
            }
            $htmlCode .= '<div class="form-group form-inline justify-content-center justify-content-md-start">';
            $htmlCode .= '<button class="btn btn-dark float-sm-right mr-2" onclick="filterData(\'filter\')">Submit</button>';
            $htmlCode .= '<button class="btn btn-secondary float-sm-right mr-2" onclick="filterData(\'reset\')">Reset Filters</button>';
            $htmlCode .= '</div></form></div></div>';
        }
        return $htmlCode;
    }

    public static function getBulkActionHtml($type, $bulkActionOptions=array(), $roleId=0) {
        $htmlCode = '';
        $subOptions = '';
        if (!empty($bulkActionOptions) && $roleId>0) {
            $htmlCode .= '<input type="hidden" id="type" name="type" value="'.$type.'">';
            $htmlCode .= '<div id="bulk_action_section" class="row form-group mx-0" style="display: none;">';
            $htmlCode .= '<div class="col-12 col-md-3 pl-0">';
            $htmlCode .= '<select name="update_action" id="update_action" class="mr-2 form-control searchableSelectClass float-left" onchange=\'changeBulkActionOption('.json_encode($bulkActionOptions).')\' placeholdername="Bulk Action">';
            $htmlCode .= '<option></option>';
            foreach ($bulkActionOptions as $key=>$value) {
                if (isset($value['checkRole']) && (($value['checkRole'] && $roleId<=2) || !$value['checkRole'])) {
                    $htmlCode .= '<option value="'.$key.'">'.$value['Label'].'</option>';
                    if (!empty($value['function']) && method_exists(RenderUtil::class, $value['function'])) {
                        $functionName = $value['function'];
                        $subOptions .= self::$functionName($key, $value);
                    }
                }
            }
            $htmlCode .= '</select></div>';
            $htmlCode .= '<div class="col-12 col-md-9 p-0">';
            $htmlCode .= '<div id="update_configuration_div" class="mr-2" style="display: none;">';
            $htmlCode .= $subOptions;
            $htmlCode .= '</div></div>';
            $htmlCode .= '</div>';
        }
        return $htmlCode;
    }

    public static function getOrgDeptOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionOrganizationForm" name="bulkActionOrganizationForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-10 p-0">';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_organization_id" id="update_organization_id" class="mr-2 form-control searchableSelectClass" onchange="setDepartment(\'update_organization_id\', \'update_department_id\'); setDispenserGroup(\'update_organization_id\', \'update_dispenser_group\');" placeholdername="Organization">';
        $htmlCode .= '<option></option>';
        $organizations = self::getOptionData($option['sql']);
        foreach ($organizations as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_department_id" id="update_department_id" class="mr-2 form-control searchableSelectClass" placeholdername="Department">';
        $htmlCode .= '<option></option>';
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 py-2 py-md-0 float-left">';
        $htmlCode .= '<select name="update_dispenser_group" id="update_dispenser_group" class="form-control searchableSelectClass" placeholdername="Group">';
        $htmlCode .= '<option></option>';
        $htmlCode .= '</select></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionOrganizationForm\', \'updateOrganizationDepartment\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getOrgOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionOrganizationForm" name="bulkActionOrganizationForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="updateorganization_id" id="updateorganization_id" class="mr-2 form-control searchableSelectClass" placeholdername="Organization">';
        $htmlCode .= '<option></option>';
        $organizations = self::getOptionData($option['sql']);
        foreach ($organizations as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionOrganizationForm\', \'updateOrganizationDepartment\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getFirmwareOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionFirmwareForm" name="bulkActionFirmwareForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-10 p-0">';
        $htmlCode .= '<div class="col-12 col-md-6 col-xl-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_firware_id" id="update_firware_id" class="mr-2 form-control searchableSelectClass" placeholdername="RTOS Firmware">';
        $htmlCode .= '<option></option>';
        $otaFirmware = self::getOptionData($option['sql']);
        foreach ($otaFirmware as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-4 col-xl-3 px-0 pr-md-2 py-2 py-md-0 float-left">';
        $htmlCode .= '<input class="form-control update_datetime" type="text" name="update_firmware_datetime" id="update_firmware_datetime" value="">';
        $htmlCode .= '<input id="rtosTimeZoneOffset" name="rtosTimeZoneOffset" type="hidden">';
        $htmlCode .= '<span id="rtosTimeZoneSpan" style="position: absolute; right: 10px; top: 25%;"></span>';
        $htmlCode .= '</div>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionFirmwareForm\', \'updateFirmware\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getBleFirmwareOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionBleFirmwareForm" name="bulkActionBleFirmwareForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-10 p-0">';
        $htmlCode .= '<div class="col-12 col-md-6 col-xl-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_ble_firware_id" id="update_ble_firware_id" class="mr-2 form-control searchableSelectClass" placeholdername="BLE Firmware">';
        $htmlCode .= '<option></option>';
        $otaFirmware = self::getOptionData($option['sql']);
        foreach ($otaFirmware as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-4 col-xl-3 px-0 pr-md-2 py-2 py-md-0 float-left">';
        $htmlCode .= '<input class="form-control update_datetime" type="text" name="update_ble_firmware_datetime" id="update_ble_firmware_datetime" value="">';
        $htmlCode .= '<input id="bleTimeZoneOffset" name="bleTimeZoneOffset" type="hidden">';
        $htmlCode .= '<span id="bleTimeZoneSpan" style="position: absolute; right: 10px; top: 25%;"></span>';
        $htmlCode .= '</div>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionBleFirmwareForm\', \'updateFirmware\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getConfigurationOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionConfigurationForm" name="bulkActionConfigurationForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_configuration" id="update_configuration" class="mr-2 form-control searchableSelectClass" placeholdername="Configuration">';
        $htmlCode .= '<option></option>';
        $configurations = self::getOptionData($option['sql']);
        foreach ($configurations as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionConfigurationForm\', \'updateConfiguration\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getStatusOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionStatusForm" name="bulkActionStatusForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_status" id="update_status" class="mr-2 form-control" placeholdername="Status">';
        $htmlCode .= '<option></option>';
        foreach ($option['data'] as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionStatusForm\', \'updateStatus\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getWifiSettingOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionWifiSettingForm" name="bulkActionWifiSettingForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-10 p-0">';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_wifi_setting" id="update_wifi_setting" class="mr-2 form-control searchableSelectClass" placeholdername="Wi-Fi Settings">';
        $htmlCode .= '<option></option>';
        $wifiSettings = self::getOptionData($option['sql']);
        foreach ($wifiSettings as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 pt-2 pt-md-0 float-left">';
        $htmlCode .= '<select name="update_switchnow" id="update_switchnow" class="form-control ml-2" style="display: unset;" placeholdername="Switch Now">';
        $htmlCode .= '<option></option>';
        $htmlCode .= '<option value="0">No</option>';
        $htmlCode .= '<option value="1">Yes</option>';
        $htmlCode .= '</select></div>';
        $htmlCode .= '<div class="col-12 col-md-4 px-0 pr-md-2 py-2 py-md-0 float-left">';
        $htmlCode .= '<input class="form-control update_datetime" type="text" name="update_wifi_datetime" id="update_wifi_datetime" value="">';
        $htmlCode .= '<input id="wifiTimeZoneOffset" name="wifiTimeZoneOffset" type="hidden">';
        $htmlCode .= '<span id="wifiTimeZoneSpan" style="position: absolute; right: 10px; top: 25%;"></span>';
        $htmlCode .= '</div>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionWifiSettingForm\', \'updateWifiSetting\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getDispenserGroupOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionDispenserGroupForm" name="bulkActionDispenserGroupForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="w-75">';
        $htmlCode .= '<select name="update_dispenser_group" id="update_dispenser_group" class="w-50 mr-2 form-control searchableSelectClass float-left" placeholdername="Dispenser Group">';
        $htmlCode .= '<option></option>';
        $dispenserGroups = self::getOptionData($option['sql']);
        foreach ($dispenserGroups as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div><a class="btn btn-secondary float-right ml-2" style="min-width:50px;" onclick="bulkUpdate(\'bulkActionDispenserGroupForm\', \'updateDispenserGroup\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getHardwareConfigurationOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionHardwareConfigurationForm" name="bulkActionHardwareConfigurationForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_hardware_configuration" id="update_hardware_configuration" class="mr-2 form-control searchableSelectClass" placeholdername="Hardware Configuration">';
        $htmlCode .= '<option></option>';
        $configurations = self::getOptionData($option['sql']);
        foreach ($configurations as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionHardwareConfigurationForm\', \'updateHardwareConfiguration\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getBulkActionSubmitButtonHtml($key, $option) {
        $htmlCode = '<form id="bulkActionSendEmailForm" name="bulkActionSendEmailForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<input type="hidden" id="emailType" name="emailType" value="'.$key.'">';
        $htmlCode .= '<div class="col-2 p-0 float-left pt-2 pt-md-0"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionSendEmailForm\', \'sendBulkEmail\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getUnassignTagHtml($key, $option) {
        $htmlCode = '<form id="unassignTagForm" name="unassignTagForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-2 p-0 float-left pt-2 pt-md-0"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'unassignTagForm\', \'unassignTag\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getModelOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionDispenserModelForm" name="bulkActionDispenserModelForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_dispenser_model" id="update_dispenser_model" class="mr-2 form-control searchableSelectClass" placeholdername="Dispenser Model">';
        $htmlCode .= '<option></option>';
        $dispenserModels = self::getOptionData($option['sql']);
        foreach ($dispenserModels as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionDispenserModelForm\', \'updateDispenserModel\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getLiquidThresholdOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionLiquidThresholdForm" name="bulkActionLiquidThresholdForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_liquid_threshold" id="update_liquid_threshold" class="mr-2 form-control searchableSelectClass" placeholdername="Liquid Threshold">';
        $htmlCode .= '<option></option>';
        $dispenserModels = self::getOptionData($option['sql']);
        foreach ($dispenserModels as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionLiquidThresholdForm\', \'updateLiquidThreshold\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getCompliantEventsOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionCompliantEventsForm" name="bulkActionCompliantEventsForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_compliant_events" id="update_compliant_events" class="mr-2 form-control" placeholdername="Compliant Events">';
        $htmlCode .= '<option></option>';
        foreach ($option['data'] as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionCompliantEventsForm\', \'updateCompliantEvents\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getUserRoleOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionUserRoleForm" name="bulkActionUserRoleForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_user_role" id="update_user_role" class="mr-2 form-control searchableSelectClass" placeholdername="Role">';
        $htmlCode .= '<option></option>';
        $userRoles = self::getOptionData($option['sql']);
        foreach ($userRoles as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionUserRoleForm\', \'updateUserRole\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getUserTypeOptionHtml($key, $option) {
        $htmlCode = '<form id="bulkActionUserTypeForm" name="bulkActionUserTypeForm">';
        $htmlCode .= '<div id="'.$key.'" style="display: none;">';
        $htmlCode .= '<div class="col-12 col-md-6 col-lg-3 p-0 py-2 py-md-0 float-left p-0">';
        $htmlCode .= '<select name="update_user_type" id="update_user_type" class="mr-2 form-control searchableSelectClass" placeholdername="User Type">';
        $htmlCode .= '<option></option>';
        $userTypes = self::getOptionData($option['sql']);
        foreach ($userTypes as $key=>$value) {
            $htmlCode .= '<option value="'.$key.'">'.$value.'</option>';
        }
        $htmlCode .= '</select>';
        $htmlCode .= '</div>';
        $htmlCode .= '<div class="col-2 p-0 float-left"><a class="btn btn-secondary ml-md-2" onclick="bulkUpdate(\'bulkActionUserTypeForm\', \'updateUserType\')">Submit</a></div>';
        $htmlCode .= '</div>';
        $htmlCode .= '</form>';
        return $htmlCode;
    }

    public static function getFilteredSql($columnSpec, $requestData, $tableName='') {
        $multiSelectTextFields = ['event', 'url', 'status'];
        $multiSelectNumbericFields = ['battery_status', 'sanitization_counter', 'role_id', 'user_type_id', 'is_active', 'user_id', 'dispenser_group_id'];
        $sql = " 1=1 ";
        if (!empty($columnSpec)) {
            foreach ($columnSpec as $key=>$column) {
                $fieldName = "";
                if (isset($column['Style']) && !empty($column['Style']) && isset($requestData[$key]) && (!empty($requestData[$key] || is_numeric($requestData[$key])))) {
                    if (!empty($column['dbFieldName'])) {
                        $fieldName .= $column['dbFieldName'];
                    } else {
                        if (!empty($tableName)) {
                            $fieldName .= $tableName.'.';
                        }
                        $fieldName .= $key;
                    }
                    if ($column['Style'] == DATEFILTER) {
                        list($startDate, $endDate) = explode(" - ", $requestData[$key]);
                        $sql.= " AND ".$fieldName." between '".$startDate." 00:00:00' and '".$endDate." 23:59:00' ";
                    } else if (isset($column['MultipleOrganization'])) {
                        $fieldNameList = explode(',', $fieldName);
                        foreach ($fieldNameList as $fieldKey=>$fieldValue) {
                            $sql.= " AND ".$fieldValue."='".$requestData[$key]."' ";
                        }
                    } else {
                        if ($key == 'is_compliant') {
                            $sql .= " AND ".$tableName.".event!='Sanitized' ";
                        } else if ($key == 'sanitization_counter' && isset($requestData[$key])) {
                            $cnt = 0;
                            $sql .= " AND (";
                            $sanitizationCounterArr = explode(",", $requestData[$key]);
                            foreach ($sanitizationCounterArr as $sanitizationCounter) {
                                if ($cnt > 0) {
                                    $sql .= " OR ";
                                }
                                if ($sanitizationCounter == 0) {
                                    $sql .= $fieldName."<=liquid_threshold.critical_liquid_threshold ";
                                } else if ($sanitizationCounter == 1) {
                                    $sql .= " (".$fieldName.">liquid_threshold.critical_liquid_threshold AND ".$fieldName."<=liquid_threshold.low_liquid_threshold) ";
                                } else {
                                    $sql .= $fieldName.">liquid_threshold.low_liquid_threshold ";
                                }
                                $cnt++;
                            }
                            $sql .= ")";
                            continue;
                        } else if (isset($column['Multiple']) && in_array($key, $multiSelectNumbericFields)) {
                            if ($requestData[$key] != 'null') {
                                $sql .= " AND ".$fieldName." in (".$requestData[$key].")";
                            }
                            continue;
                        } else if (isset($column['Multiple']) && in_array($key, $multiSelectTextFields)) {
                            if ($requestData[$key] != 'null') {
                                $sql .= " AND ".$fieldName." in ('".str_replace(',', '\',\'', $requestData[$key])."')";
                            }
                            continue;
                        } else if ($key == 'battery_status') {
                            if ($requestData[$key] != 'null') {
                                $sql .= " AND ".$fieldName." in (".$requestData[$key].")";
                            }
                            continue;
                        } else if ($key == 'url') {
                            if ($requestData[$key] != 'null') {
                                $sql .= " AND ".$fieldName." in ('".str_replace(',', '\',\'', $requestData[$key])."')";
                            }
                            continue;
                        } else if ($key == 'user_id' && $requestData[$key] == 'untagged') {
                            $sql .= " AND ".$fieldName." IS NULL";
                            continue;
                        }
                        $sql.= " AND ".$fieldName."='".$requestData[$key]."' ";
                    }
                }
            }
        }
        return $sql;
    }

    public static function getSearchSql($conn, $searchFields, $searchValue) {
        $sql = " (";
        $searchFieldsList = explode(",", $searchFields);
        foreach($searchFieldsList as $field) {
            $sql .= trim($field)." LIKE '%".trim(mysqli_real_escape_string($conn, $searchValue))."%' OR ";
        }
        $sql = rtrim($sql, " OR ");
        $sql .= ") ";
        return $sql;
    }

    public static function getOptionData($sql) {
        $options = array();
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res != null) {
            while ($row = $res->fetch_assoc()) {
                $options[$row['value']] = $row['name'];
            }
            asort($options);
        }
        return $options;
    }

    private static function getRangeData($range) {
        $options = array();
        for ($i=$range[0]; $i<=$range[1]; $i++) {
            $options[$i] = $i;
        }
        return $options;
    }

    public static function getElementId($name) {
        $id = $name;
        if (isset($name) && !empty($name)) {
            $id = strtolower($name);
            $id = str_replace(' ', '_', $id);
            $id = preg_replace('/[^A-Za-z0-9_-]/', '', $id);
        }
        return $id;
    }

    public static function prepareJsonData($type, $result, $columns, $topOptions, $editPermission) {
        $cnt = 0;
        $jsonData = array();
        while ($row = mysqli_fetch_array($result)) { // preparing an array
            $cnt++;
            $nestedData = array();
            $recordId = "";
            foreach ($columns as $key=>$spec) {
                $dbcolumn = $spec['dbFieldName'];
                if ($dbcolumn == "id") {
                    $recordId = $row[$dbcolumn];
                }
                if (!empty($spec['visibleInList']) && $spec['visibleInList']) {
                    if ($editPermission && $dbcolumn == "id" && isset($topOptions['bulkAction']) && $topOptions['bulkAction']) {
                        $nestedData[$dbcolumn] = '<input type="checkbox" name="listIds[]" id="listIds'.$cnt.'" value="'.$recordId.'" onclick="showBulkAction()" />';
                    } else if ($dbcolumn == 'last_api_call_received' && isset($row[$dbcolumn]) && strlen($row[$dbcolumn])>0) {
                        $nestedData[$dbcolumn] = '<span class="'.$spec['colorClass'][$row['last_api_call_status']].'" style="white-space: nowrap;">'.$row[$dbcolumn].'</span>';
                    } else if ($dbcolumn == 'battery_status' && isset($row[$dbcolumn])) {
                        if (isset($row['last_api_call_status']) && $row['last_api_call_status'] == 0) {
                            $nestedData[$dbcolumn] = '<span></span>';
                        } else {
                            $nestedData[$dbcolumn] = '<span class="'.$spec['colorClass'][$row['battery_status']].' d-block">'.$spec['valueClass'][$row[$dbcolumn]].'</span>';
                        }
                    } else if ($dbcolumn == 'liquid_status' && isset($row[$dbcolumn])) {
                        if (isset($row['last_api_call_status']) && $row['last_api_call_status'] == 0) {
                            $nestedData[$dbcolumn] = '<span></span>';
                        } else {
                            $nestedData[$dbcolumn] = '<span class="'.$spec['colorClass'][$row['liquid_status']].' d-block">'.$spec['valueClass'][$row[$dbcolumn]].'</span>';
                        }
                    } else if ($dbcolumn == 'delta' && isset($row[$dbcolumn])) {
                        $nestedData[$dbcolumn] = html_entity_decode(stripslashes($row[$dbcolumn]));
                    } else {
                        $columnValue = '';
                        if (isset($row[$dbcolumn])) {
                            $columnValue = $row[$dbcolumn];
                            if (((isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] != 6) || (!isset($_SESSION['userRoleId']))) && !empty($spec['hyperlink']) && !empty($spec['hyperlink']['className']) && !empty($spec['hyperlink']['field']) && isset($row[$spec['hyperlink']['field']])) {
                                $link = 'href="'.BASE_ADMIN.$spec['hyperlink']['className'].'/'.$row[$spec['hyperlink']['field']].'"';
                                $columnValue = '<a '.$link.' recordId="'.$recordId.'">'.$row[$dbcolumn].'</a>';
                            }
                        } else if ($dbcolumn == 'tag_id' && $type == 'User') {
                            $columnValue .= '<a recordId="'.$recordId.'"></a>';
                        }
                        $nestedData[$dbcolumn] = iconv("UTF-8", "ISO-8859-1//IGNORE", $columnValue);
                    }
                }
            }
            $jsonData[] = $nestedData;
        }
        return $jsonData;
    }

    public static function getLegendHtml($legendId, $legend1, $legend2) {
        $legentHtml = "";
        if (!empty($legendId)) {
            $legentHtml .= '<div id="'.$legendId.'Legend" class="chart-legend justify-content-center w-100 mb-1" style="display: flex;">';
            $legentHtml .= '<ul class="3-legend">';
            $legentHtml .= '<li class="title1"><span></span><b class="color-grey">'.$legend1.'</b></li>';
            $legentHtml .= '<li class="title2"><span></span><b class="color-grey">'.$legend2.'</b></li>';
            $legentHtml .= '</ul>';
            $legentHtml .= '</div>';
        }
        return $legentHtml;
    }
}
?>
