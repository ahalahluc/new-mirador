<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_SERVICE.'BaseService.php';
include_once DB_SERVICE.'EmailService.php';
include_once DB_MODEL.'Dispenser.php';
include_once DB_MODEL.'DispenserDetail.php';
include_once DB_MODEL.'DispenserConfiguration.php';
include_once DB_MODEL.'DispenserGroup.php';
include_once DB_MODEL.'DispenserModel.php';
include_once DB_MODEL.'DispenserHistory.php';
include_once DB_MODEL.'DispenserTagActivity.php';
include_once DB_MODEL.'Tag.php';
include_once DB_MODEL.'TagHistory.php';
include_once DB_MODEL.'Organization.php';
include_once DB_MODEL.'SignoflifeUpdate.php';
include_once DB_MODEL.'LiquidThreshold.php';

class DeviceService extends BaseService {

    public static $batteryStatusArray = array(0=>'critical', 1=>'low', 2=>'good');
    private $emailService = null;

    public function getModel() {
        return 'Dispenser';
    }

    protected function getEmailService() {
        if (!$this->emailService) {
            $this->emailService = new EmailService();
        }
        return $this->emailService;
    }
    protected function getDispenser($id) {
        return Dispenser::get($id);
    }

    protected function getDispenserDetailByDispenserId($dispenserId) {
        return DispenserDetail::getByDispenserId($dispenserId);
    }

    protected function getDispenserConfiguration($id) {
        if (!$id) {
            return false;
        }
        return DispenserConfiguration::get($id);
    }

    protected function getDispenserGroup($id) {
        if (empty($id)) {
            return false;
        }
        return DispenserGroup::get($id);
    }

    protected function getDispenserModel($id) {
        if (empty($id)) {
            return false;
        }
        return DispenserModel::get($id);
    }

    protected function getLiquidThreshold($id) {
        if (empty($id)) {
            return false;
        }
        return LiquidThreshold::get($id);
    }

    protected function getActiveDispenserHistory($dispenserId, $dispenserTime) {
        return DispenserHistory::getActiveDispenserHistory($dispenserId, $dispenserTime);
    }

    protected function getTagByMacAddress($macAddress) {
        return Tag::getTagByMacAddress($macAddress);
    }

    protected function getTagStatus($tagId) {
        return Tag::getTagStatus($tagId);
    }

    protected function getModuleAccessByOrganizationId($organizationId) {
        return Organization::getModuleAccessByOrganizationId($organizationId);
    }

    protected function getActiveDispenserTagActivitiesByMac($macAddress, $checkedIn=-1) {
        return DispenserTagActivity::getActiveDispenserTagActivitiesByMac($macAddress, $checkedIn);
    }

    protected function getActiveDispenserTagActivitiesByDispenser($dispenserId, $excludeIds=null) {
        return DispenserTagActivity::getActiveDispenserTagActivitiesByDispenser($dispenserId, $excludeIds);
    }

    protected function getActiveDispenserTagActivitiesByDispenserGroup($dispenserGroupId, $excludeIds=null) {
        return DispenserTagActivity::getActiveDispenserTagActivitiesByDispenserGroup($dispenserGroupId, $excludeIds);
    }

    protected function getLastDispenseEvent($tagId) {
        return DispenserTagActivity::getLastDispenseEvent(array(), null, null, $tagId);
    }

    protected function getIsCompliantEvent($tagId, $eventTime, $exitCompliantDuration) {
        return DispenserTagActivity::getIsCompliantEvent($tagId, $eventTime, $exitCompliantDuration);
    }

    protected function getEntryCompliantDuration($organizationId) {
        $organizationDetail = Organization::get($organizationId);
        $entryCompliantDuration = 10;
        if (!empty($organizationDetail->entryCompliantDuration)) {
            $entryCompliantDuration = $organizationDetail->entryCompliantDuration;
        }
        return $entryCompliantDuration;
    }

    protected function getExitCompliantDuration($organizationId) {
        $organizationDetail = Organization::get($organizationId);
        $exitCompliantDuration = 10;
        if (!empty($organizationDetail->exitCompliantDuration)) {
            $exitCompliantDuration = $organizationDetail->exitCompliantDuration;
        }
        return $exitCompliantDuration;
    }

    protected function createTagHistory($event, $dispenser, $tagId, $userId, $tagRssi, $dispenserTime, $dispenserId=null, $isCompliant=0) {
        if (!$dispenser && $dispenserId) {
            $dispenser = $this->getDispenser($dispenserId);
        }
        $tagHistory = new TagHistory();
        $tagHistory->event = $event;
        $tagHistory->organizationId = $dispenser->organizationId;
        $tagHistory->dispenserId = $dispenser->id;
        $tagHistory->tagId = $tagId;
        $tagHistory->userId = $userId;
        $tagHistory->dispenserGroupId = $dispenser->dispenserGroupId;
        $tagHistory->tagRssi = $tagRssi;
        $tagHistory->isCompliant = $isCompliant;
        $tagHistory->dispenserCompliantEvents = $dispenser->compliantEvents;
        $tagHistory->createdAt = $dispenserTime;
        $tagHistory->save();
        return $tagHistory;
    }

    protected function createDispenserTagActivity($dispenser, $tag, $tagRssi, $dispenserTime, $sanitizedAt=null, $entryCompliant=0) {
        $dispenserTagActivity = new DispenserTagActivity();
        $dispenserTagActivity->dispenserId = $dispenser->id;
        if ($tag) {
            $dispenserTagActivity->tagId = $tag->id;
            $dispenserTagActivity->userId = $tag->userId;
        }
        $dispenserTagActivity->organizationId = $dispenser->organizationId;
        $dispenserTagActivity->dispenserGroupId = $dispenser->dispenserGroupId;
        $dispenserTagActivity->dispenserCompliantEvents = $dispenser->compliantEvents;
        $dispenserTagActivity->entryCompliant = $entryCompliant;
        if ($sanitizedAt) {
            $dispenserTagActivity->sanitizedAt = $dispenserTime;
            $dispenserTagActivity->sanitizedBy = $dispenser->id;
            if (empty($tag)) {
                $dispenserTagActivity->modifiedAt = $dispenserTime;
            }
        }
        $dispenserTagActivity->lastSeenRssi = $tagRssi;
        $dispenserTagActivity->lastUpdatedAt = $dispenserTime;
        $dispenserTagActivity->createdAt = $dispenserTime;
        $dispenserTagActivity->save();
        return $dispenserTagActivity;
    }

    protected function updateLastApiCall($dispenser, $dispenserTime=null) {
        if (empty($dispenserTime)) {
            $dispenserTime = date('Y-m-d H:i:s');
        }
        $dispenser->lastApiCallReceived = $dispenserTime;
        $dispenser->save();
    }

    protected function getStatusParam($statusData, $param) {
        $value = -1;
        if (!empty($statusData) && !empty($statusData->status)) {
            if (!empty($statusData->status->$param)) {
                $value = $statusData->status->$param;
            }
        }
        return $value;
    }

    protected function getBatteryStatusString($statusNumber) {
        return DeviceService::$batteryStatusArray[$statusNumber];
    }

    protected function getBatteryStatus($dispenserBatteryStatus, $newBatteryVoltage, $dispenserModelDetails) {
        if (!isset($newBatteryVoltage))
            return null;

        $finalBatteryStatus = 0;
        if (empty($dispenserBatteryStatus)) {
            $dispenserBatteryStatus = 2;
            if ($newBatteryVoltage <= $dispenserModelDetails->criticalBatteryThreshold) {
                $dispenserBatteryStatus = 0;
            } else if ($newBatteryVoltage <= $dispenserModelDetails->lowBatteryThreshold) {
                $dispenserBatteryStatus = 1;
            }
        }
        if ($dispenserBatteryStatus == 0) {
            if ($newBatteryVoltage > $dispenserModelDetails->lowBatteryThreshold + BATTERY_LEVEL_HYSTERESIS_THRESHOLD) {
                $finalBatteryStatus = 2;
            } else if ($newBatteryVoltage > $dispenserModelDetails->criticalBatteryThreshold + BATTERY_LEVEL_HYSTERESIS_THRESHOLD) {
                $finalBatteryStatus = 1;
            }
        } else if ($dispenserBatteryStatus == 1) {
            $finalBatteryStatus = 1;
            if ($newBatteryVoltage > $dispenserModelDetails->lowBatteryThreshold + BATTERY_LEVEL_HYSTERESIS_THRESHOLD) {
                $finalBatteryStatus = 2;
            } else if ($newBatteryVoltage <= $dispenserModelDetails->criticalBatteryThreshold) {
                $finalBatteryStatus = 0;
            }
        } else {
            $finalBatteryStatus = 2;
            if ($newBatteryVoltage <= $dispenserModelDetails->criticalBatteryThreshold) {
                $finalBatteryStatus = 0;
            } else if ($newBatteryVoltage <= $dispenserModelDetails->lowBatteryThreshold) {
                $finalBatteryStatus = 1;
            }
        }
        return $finalBatteryStatus;
    }

    protected function getBatteryVoltage($batteryVoltage, $statusData) {
        $batteryStatusVoltage = $this->getStatusParam($statusData, 'battery');
        if ($batteryStatusVoltage == -1)
            return null;

        $batteryStatusVoltage = preg_replace('/[^0-9]/', '', $batteryStatusVoltage);
        $batteryStatusVoltage = $batteryStatusVoltage / 1000;
        $voltageDiff = $batteryStatusVoltage - $batteryVoltage;
        $voltageDiffClamped = $voltageDiff;
        if ($voltageDiffClamped < BATTERY_LEVEL_CLAMP_LOW) {
            $voltageDiffClamped = BATTERY_LEVEL_CLAMP_LOW;
        } else if ($voltageDiffClamped > BATTERY_LEVEL_CLAMP_HIGH) {
            $voltageDiffClamped = BATTERY_LEVEL_CLAMP_HIGH;
        }
        $alpha = round((($voltageDiffClamped+0.300)/0.600)*BATTERY_LEVEL_SCALE_FACTOR+BATTERY_LEVEL_ZERO_OFFSET, 4);
        $newBatteryVoltage = round($batteryVoltage+($voltageDiff*$alpha), 3);
        return $newBatteryVoltage;
    }

    protected function getLiquidLevelStatus($sanitizationCounter, $liquidThresholdDetails) {
        $liquidLevelStatus = 'good';
        if ($sanitizationCounter <= $liquidThresholdDetails->lowLiquidThreshold) {
            $liquidLevelStatus = "low";
        }
        if ($sanitizationCounter <= $liquidThresholdDetails->criticalLiquidThreshold) {
            $liquidLevelStatus = "critical";
        }
        return $liquidLevelStatus;
    }

    protected function createDispenserHistory($dispenser, $statusData, $dispenserTime) {
        $batteryVoltage = $this->getBatteryVoltage($dispenser->batteryVoltage, $statusData);
        $dispenserHistory = new DispenserHistory();
        $dispenserHistory->dispenserId = $dispenser->id;
        $dispenserHistory->batteryVoltage = $batteryVoltage;
        $dispenserHistory->dispenseCount = $dispenser->sanitizationCounter;
        $dispenserHistory->createdAt = $dispenserTime;
        $dispenserHistory->save();
    }

    protected function checkoutTag($dispenserTagActivity, $tagRssi, $organizationId, $logHistory=true, $moduleAccessPackages=array()) {
        $eventTime = $dispenserTagActivity->lastUpdatedAt;
        if (!empty($dispenserTagActivity->lastSeenRssi)) {
            $tagRssi = $dispenserTagActivity->lastSeenRssi;
        }
        $exitCompliantDuration = $this->getExitCompliantDuration($organizationId);
        $exitCompliant = $this->getIsCompliantEvent($dispenserTagActivity->tagId, $eventTime, $exitCompliantDuration);
        $dispenserTagActivity->exitCompliant = $exitCompliant;
        $dispenserTagActivity->modifiedAt = $eventTime;
        if ($logHistory && in_array('Entry & Exit Compliance', $moduleAccessPackages))
            $this->createTagHistory('Check Out', null, $dispenserTagActivity->tagId, $dispenserTagActivity->userId, $tagRssi, $eventTime, $dispenserTagActivity->dispenserId, $exitCompliant);
        return $dispenserTagActivity;
    }

    protected function sendBatteryEmail($dispenser, $batteryStatus) {
        $batteryStatusString = $this->getBatteryStatusString($batteryStatus);
        $response = $this->getEmailService()->sendAndLogEmail($dispenser, 'battery', $batteryStatusString);
    }

    protected function sendLiquidEmail($dispenser, $liquidStatus) {
        $this->getEmailService()->sendAndLogEmail($dispenser, 'liquid', $liquidStatus);
    }

    protected function getMissedCounter($dispenserGroupId) {
        return Dispenser::getScanMissedCounter($dispenserGroupId);
    }

    protected function updateEntryCompliant($tagId, $dispenserTime, $organizationId) {
        $entryDateTime = date('Y-m-d H:i:s', strtotime('-'.$this->getEntryCompliantDuration($organizationId).' seconds ', strtotime($dispenserTime)));
        DispenserTagActivity::updateEntryCompliantEvents($tagId, $entryDateTime);
        TagHistory::updateEntryCompliantEvents($tagId, $entryDateTime);
        return;
    }

    protected function updateExitCompliant($tagId, $dispenserTime, $organizationId) {
        $exitDateTime = date('Y-m-d H:i:s', strtotime('-'.$this->getExitCompliantDuration($organizationId).' seconds ', strtotime($dispenserTime)));
        DispenserTagActivity::updateExitCompliantEvents($tagId, $exitDateTime);
        TagHistory::updateExitCompliantEvents($tagId, $exitDateTime);
        return;
    }

    protected function updateTagHistoryCheckInEvent($tagId, $dispenserGroupId, $isCompliant) {
        $tagHistoryEvent = TagHistory::find(array('tag_id'=>$tagId, 'dispenser_group_id'=>$dispenserGroupId, 'event'=>'Check In', 'limit'=>1, 'sortBy'=>'id', 'sortOrder'=>'DESC'), TagHistory::$tableName, TagHistory::$fieldMap);
        if (!empty($tagHistoryEvent)) {
            $tagHistoryEvent = $tagHistoryEvent[0];
            $tagHistoryEvent->isCompliant = $isCompliant;
            $tagHistoryEvent->save();
        }
        return;
    }

    protected function updateSignoflife($dispenser, $dispenserTime, $moduleAccessPackages) {
        $dispenserId = $dispenser->id;
        $dispenserGroupId = $dispenser->dispenserGroupId;
        $signoflifeUpate = SignoflifeUpdate::find(array('dispenser_id'=>$dispenserId, 'dispenser_group_id'=>$dispenserGroupId), SignoflifeUpdate::$tableName, SignoflifeUpdate::$fieldMap);
        if (!empty($signoflifeUpate)) {
            $signoflifeUpate = $signoflifeUpate[0];
        } else {
            $signoflifeUpate = SignoflifeUpdate::get(-1);
            $signoflifeUpate->dispenserId = $dispenserId;
            $signoflifeUpate->dispenserGroupId = $dispenserGroupId;
        }
        $signoflifeUpate->signOfLife = 1;
        $signoflifeUpate->createdAt = $dispenserTime;
        $signoflifeUpate->save();

        $activeDispenserids = Dispenser::getActiveDipenserCount($dispenserGroupId);
        $signoflifeDispenserCount = SignoflifeUpdate::getSignoflifeDispenserCount($dispenserGroupId, $activeDispenserids);
        if (!empty($activeDispenserids) && !empty($signoflifeDispenserCount) && $signoflifeDispenserCount == count(explode(",", $activeDispenserids))) {
            $activeTagsActivity = $this->getActiveDispenserTagActivitiesByDispenserGroup($dispenserGroupId);
            if (!empty($activeTagsActivity)) {
                foreach ($activeTagsActivity as $dispenserTagActivity) {
                    if (in_array('Tagged Hygiene Event Identification', $moduleAccessPackages) && in_array('Untagged Hygiene Events', $moduleAccessPackages)) {
                        $dispenserTagActivity = $this->checkoutTag($dispenserTagActivity, null, $dispenser->organizationId, true, $moduleAccessPackages);
                    }
                    $dispenserTagActivity->save();
                }
            }
        }
    }

    protected function unsetSignoflife($dispenser) {
        $signoflifeUpates = SignoflifeUpdate::find(array('dispenser_group_id'=>$dispenser->dispenserGroupId), SignoflifeUpdate::$tableName, SignoflifeUpdate::$fieldMap);
        if (!empty($signoflifeUpates)) {
            foreach ($signoflifeUpates as $signoflifeUpate) {
                $signoflifeUpate->signOfLife = 0;
                $signoflifeUpate->save();
            }
        }
    }

    protected function updateOfflineDispenser($dispenserDetail, $dispenserTime) {
        if ($dispenserDetail->offlineDispenserNotification == 1) {
            $dispenserDetail->offlineDispenserNotification = 0;
            $dispenserDetail->save();
            $this->createOnlineDispenserHistory($dispenserDetail->dispenserId, $dispenserTime);
        }
    }
}
?>
