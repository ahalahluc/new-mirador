<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_SERVICE.'DeviceService.php';
include_once DB_MODEL.'DispenserConfigurationUpdateLog.php';
include_once DB_MODEL.'Firmware.php';
include_once DB_MODEL.'WifiSetting.php';
include_once DB_MODEL.'HardwareConfiguration.php';

class DispenserService extends DeviceService {

    public function getModel() {
        return 'Dispenser';
    }

    private function getFirmware($id) {
        if (!$id) {
            return false;
        }
        return Firmware::get($id);
    }

    private function getWifiSettingsBySSID($ssid) {
        return WifiSetting::getWifiSettingsBySSID($ssid);
    }

    private function getWifiSettings($id) {
        return WifiSetting::get($id);
    }

    private function getHardwareConfiguration($id) {
        return HardwareConfiguration::get($id);
    }

    private function logConfigurationUpdateHistory($dispenser, $oldConfigurationId, $newConfigurationId) {
        $oldConfiguration = $this->getDispenserConfiguration($oldConfigurationId);
        $newConfiguration = $this->getDispenserConfiguration($newConfigurationId);
        $dispenserConfigurationUpdateLog = new DispenserConfigurationUpdateLog();
        $dispenserConfigurationUpdateLog->dispenserId = $dispenser->id;
        $dispenserConfigurationUpdateLog->oldConfigurationId = $oldConfigurationId;
        $dispenserConfigurationUpdateLog->newConfigurationId = $newConfigurationId;
        $dispenserConfigurationUpdateLog->oldConfiguration = $oldConfiguration->toJSON();
        $dispenserConfigurationUpdateLog->newConfiguration = $newConfiguration->toJSON();
        $dispenserConfigurationUpdateLog->updatedAt = date('Y-m-d H:i:s');
        $dispenserConfigurationUpdateLog->save();
    }

    private function getConfigurationJson($dispenserConfiguration) {
        $configurationUpdate = array();
        if ($dispenserConfiguration) {
            $configuration = array();
            //$configurationUpdate['name'] = $dispenserConfiguration->name;
            $configuration['wake_up_trigger'] = $dispenserConfiguration->wakeUpTrigger;
            $configuration['sleep_trigger'] = $dispenserConfiguration->sleepTrigger;
            $configuration['led_level'] = ($dispenserConfiguration->ledAlert == 1)?true:false;
            $configuration['t_scan'] = $dispenserConfiguration->interscanPeriod;
            $configuration['t_inactivity'] = $dispenserConfiguration->inactivityTimeout;
            $configurationUpdate['configuration'] = $configuration;
        } else {
            $configurationUpdate['message'] = 'Invalid Configuration Id';
        }
        return $configurationUpdate;
    }

    private function getFirmwareSettingJson($firmware, $fileLocation, $label='file') {
        $otaUpdate = array();
        if ($firmware) {
            $otaUpdate[$label] = $fileLocation.$firmware->fileName;
        } else {
            $otaUpdate['message'] = 'Invalid Firmware Id';
        }
        return $otaUpdate;
    }

    private function getWifiSettingsJson($dispenserWifiSetting, $switchNow) {
        $wifiSetting = array();
        if ($dispenserWifiSetting) {
            $wifiSetting['ssid'] = $dispenserWifiSetting->ssid;
            $wifiSetting['password'] = $dispenserWifiSetting->password;
            $wifiSetting['country_code'] = $dispenserWifiSetting->countryCode;
            $wifiSetting['auth_mode'] = $dispenserWifiSetting->authMode;
            $wifiSetting['encryption'] = $dispenserWifiSetting->encryption;
            $wifiSetting['pmf'] = $dispenserWifiSetting->protectedManagementFrame;
            $wifiSetting['hidden'] = ($dispenserWifiSetting->hidden)?true:false;
            $wifiSetting['switch_now'] = ($switchNow)?true:false;
        } else {
            $wifiSetting['message'] = 'Invalid Wi-Fi Setting id';
        }
        return $wifiSetting;
    }

    private function getHardwareConfigurationJson($hardwareConfiguration) {
        $hardwareConfigurationDetail = array();
        if ($hardwareConfiguration) {
            $hardwareConfigurationDetail['wifi'] = ($hardwareConfiguration->wifiEnabled)?true:false;
            $hardwareConfigurationDetail['ble'] = ($hardwareConfiguration->bleEnabled)?true:false;
            $hardwareConfigurationDetail['motion'] = ($hardwareConfiguration->motionSensorEnabled)?true:false;
            $hardwareConfigurationDetail['led'] = ($hardwareConfiguration->ledEnabled)?true:false;
        } else {
            $hardwareConfigurationDetail['message'] = 'Invalid Hardware Configuration set';
        }
        return $hardwareConfigurationDetail;
    }

    public function configuration($id) {
        $response = array('code'=>200, 'message'=>'Success');
        $dispenser = $this->getDispenser($id);
        $configurationFlag = false;
        if ($dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenserConfiguration = $this->getDispenserConfiguration($dispenser->configurationId);
            if ($dispenserConfiguration) {
                $configurationFlag = true;
                $response['data']['configurationupdate'] = $this->getConfigurationJson($dispenserConfiguration);
            }
            $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
            if ($dispenserDetail->hardwareConfigurationId) {
                $configurationFlag = true;
                $hardwareConfiguration = $this->getHardwareConfiguration($dispenserDetail->hardwareConfigurationId);
                $response['data']['configurationupdate']['hwconfig'] = $this->getHardwareConfigurationJson($hardwareConfiguration);
            }

            if (!$configurationFlag) {
                $response['message'] = 'No configuration found for '.$dispenser->macAddress.' device';
            }
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }

    public function getUpdate($id, $fileLocation) {
        $response = array('code'=>200, 'message'=>'Success');
        $otaUpdate = $bleUpdate = array();
        $isIdInvalid = false;
        $dispenser = $this->getDispenser($id);
        if ($dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            if (!$dispenser->isUpdateAvailable()) {
                $response['message'] = 'No update available for '.$dispenser->macAddress.' device';
            } else {
                $data = array();
                if ($dispenser->configurationUpdateId) {
                    $dispenserConfiguration = $this->getDispenserConfiguration($dispenser->configurationUpdateId);
                    $response['data']['configurationupdate'] = $this->getConfigurationJson($dispenserConfiguration);
                }
                if ($dispenser->firmwareUpdateId) {
                    $firmware = $this->getFirmware($dispenser->firmwareUpdateId);
                    $otaUpdate = $this->getFirmwareSettingJson($firmware, $fileLocation, 'file');
                }
                if ($dispenser->bleFirmwareUpdateId) {
                    $firmware = $this->getFirmware($dispenser->bleFirmwareUpdateId);
                    $bleUpdate = $this->getFirmwareSettingJson($firmware, $fileLocation, 'ble');
                }
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if ($dispenserDetail->wifiSettingUpdateId) {
                    $wifiSettings = $this->getWifiSettings($dispenserDetail->wifiSettingUpdateId);
                    $response['data']['wifisettingupdate'] = $this->getWifiSettingsJson($wifiSettings, $dispenserDetail->wifiIsPrimary);
                }
                if ($dispenserDetail->hardwareConfigurationUpdateId) {
                    $hardwareConfiguration = $this->getHardwareConfiguration($dispenserDetail->hardwareConfigurationUpdateId);
                    $response['data']['configurationupdate']['hwconfig'] = $this->getHardwareConfigurationJson($hardwareConfiguration);
                }
                if (!empty($otaUpdate) || !empty($bleUpdate)) {
                    $response['data']['otaupdate'] = array_merge($otaUpdate, $bleUpdate);
                }
            }
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }

    public function postUpdate($id, $updateData) {
        $dispenser = $this->getDispenser($id);
        $response = array('code'=>200, 'message'=>'Success');
        if ($dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            $updates = array();
            if (!empty($updateData->update)) {
                $updates = explode(',', $updateData->update);
            }
            $updateConfiguration = (empty($updates) || (!empty($updates) && (in_array('configuration', $updates))));
            $updateOtaFirmware = (empty($updates) || (!empty($updates) && ((in_array('ota', $updates)) || (in_array('rtos', $updates)))));
            $updateBleFirmware = (empty($updates) || (!empty($updates) && (in_array('ble', $updates))));
            $updateWifi = (empty($updates) || (!empty($updates) && (in_array('wifisetting', $updates))));
            $updateHardwareConfiguration = (empty($updates) || (!empty($updates) && (in_array('hwconfig', $updates))));
            if ($updateConfiguration && $dispenser->configurationUpdateId) {
                $oldConfigurationId = $dispenser->configurationId;
                $newConfigurationId = $dispenser->configurationUpdateId;
                $dispenser->configurationId = $dispenser->configurationUpdateId;
                $dispenser->configurationUpdateId = 0;
                $this->logConfigurationUpdateHistory($dispenser, $oldConfigurationId, $newConfigurationId);
            }
            if ($updateOtaFirmware && $dispenser->firmwareUpdateId) {
                $dispenser->firmwareUpdateId = 0;
                $dispenser->firmwareActivationDate = null;
            }
            if ($updateBleFirmware && $dispenser->bleFirmwareUpdateId) {
                $dispenser->bleFirmwareUpdateId = 0;
                $dispenser->bleFirmwareActivationDate = null;
            }
            if ($updateWifi) {
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if ($dispenserDetail->wifiSettingUpdateId) {
                    $wifiSettings = $this->getWifiSettings($dispenserDetail->wifiSettingUpdateId);
                    $dispenserDetail->wifiSettingSsid = $wifiSettings->ssid;
                    $dispenserDetail->wifiSettingUpdateId = 0;
                    $dispenserDetail->wifiActivationDate = null;
                    $dispenserDetail->wifiIsPrimary = 0;
                    $dispenserDetail->save();
                }
            }
            if ($updateHardwareConfiguration) {
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if ($dispenserDetail->hardwareConfigurationUpdateId) {
                    $dispenserDetail->hardwareConfigurationId = $dispenserDetail->hardwareConfigurationUpdateId;
                    $dispenserDetail->hardwareConfigurationUpdateId = null;
                    $dispenserDetail->save();
                }
            }
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }

    public function updateFirmwareVersion($id, $version, $bleVersion) {
        $response = array('code'=>401, 'message'=>'Success');
        $dispenser = $this->getDispenser($id);
        if ($dispenser->status != 'Approved') {
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenser->firmwareVersion = $version;
            if (!empty($bleVersion)) {
                $dispenser->bleFirmwareVersion = $bleVersion;
            }
            $response['code'] = 200;
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }

    public function updateSSID($id, $ssid) {
        $response = array('code'=>401, 'message'=>'Success');
        $dispenser = $this->getDispenser($id);
        if ($dispenser->status != 'Approved') {
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
            $dispenserDetail->wifiSettingSsid = $ssid;
            $dispenserDetail->save();
            $response['code'] = 200;
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }

    public function resetConsumable($id, $consumableReset, $dispenserTime) {
        $response = array('code'=>401, 'message'=>'Success');
        $dispenser = $this->getDispenser($id);
        $liquidThresholdDetails = $this->getLiquidThreshold($dispenser->liquidThresholdId);
        if ($dispenser->status != 'Approved') {
            $response['message'] = 'Device Approval Pending';
        } else {
            if (!$consumableReset) {
                $response['code'] = 422;
                $response['message'] = "Consumable Reset not provided";
            } else if ($consumableReset == 'sanitizer_liquid' || $consumableReset == 'liquid') {
                $dispenser->sanitizationCounter = $liquidThresholdDetails->maxDipenseCount;
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                $dispenserDetail->sanitizationBaseCounter = 0;
                $dispenserDetail->liquidEmailNotification = 0;
                $dispenserDetail->lastLiquidRefillDate = $dispenserTime;
                $dispenserDetail->save();
                $response['code'] = 200;
            } else {
                $response['code'] = 422;
                $response['message'] = "Invalid consumable reset value passed";
            }
        }
        $this->updateLastApiCall($dispenser);
        return $response;
    }
}
?>