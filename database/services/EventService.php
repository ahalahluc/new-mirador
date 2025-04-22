<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_SERVICE.'DeviceService.php';

class EventService extends DeviceService {

    public function getModel() {
        return 'Dispenser';
    }

    private function getScanMissedCounter($dispenserGroupId) {
        return $this->getMissedCounter($dispenserGroupId);
    }

    private function logDispenserHistory($dispenser, $statusData, $dispenserTime) {
        $dispenserHistory = $this->getActiveDispenserHistory($dispenser->id, $dispenserTime);
        if (!$dispenserHistory)
            $this->createDispenserHistory($dispenser, $statusData, $dispenserTime);
    }

    private function updateTagActivationDate($tag, $dateTime) {
        $tag->activationDate = date("Y-m-d", strtotime($dateTime));
        $tag->save();
    }

    private function getCheckingInTags($dispenserConfiguration, $statusData, $threshold) {
        $tagIds = (!empty($statusData->tag_ids))?$statusData->tag_ids:array();
        $tagRssis = (!empty($statusData->tag_rssi))?$statusData->tag_rssi:array();
        $tags = array();
        if (is_string($tagIds) && $tagIds !== '') {
            $tagIds = array($tagIds);
        }
        if (is_string($tagRssis) && $tagRssis !== '') {
            $tagRssis = array($tagRssis);
        }

        foreach ($tagIds as $index=>$tagId) {
            $tagStatus = $this->getTagStatus($tagId);
            if ($tagStatus && !empty($tagId) && !empty($tagRssis[$index])) {
                $tagRssi = preg_replace("/[^0-9-]/", "", $tagRssis[$index]);
                if ($tagRssi >= $dispenserConfiguration->$threshold) {
                    $tags[$tagId]=$tagRssi;
                }
            }
        }
        arsort($tags);
        return $tags;
    }

    private function processCheckInTags($dispenser, $checkInTags, $dispenserTime, $moduleAccessPackages) {
        $checkInProcessedTagActivityIds = array();
        $tagNotProcessed = true;
        foreach ($checkInTags as $macAddress=>$tagRssi) {
            $dispenserTagActivities = $this->getActiveDispenserTagActivitiesByMac($macAddress);
            if ($dispenserTagActivities) {
                foreach ($dispenserTagActivities as $dispenserTagActivity) {
                    if ($dispenserTagActivity->dispenserGroupId != $dispenser->dispenserGroupId) {
                        $dispenserTagActivity = $this->checkoutTag($dispenserTagActivity, $tagRssi, $dispenser->organizationId, true, $moduleAccessPackages);
                        $dispenserTagActivity->save();
                        //$this->updateExitCompliant($dispenserTagActivity->tagId, $dispenserTagActivity->lastUpdatedAt, $dispenser->organizationId);
                    } else {
                        $tagNotProcessed = false;
                        $dispenserTagActivity->lastSeenRssi = $tagRssi;
                        $dispenserTagActivity->lastUpdatedAt = $dispenserTime;
                        $dispenserTagActivity->save();
                    }
                }
            }
            if ($tagNotProcessed) {
                $tag = $this->getTagByMacAddress($macAddress);
                if ($tag) {
                    $entryCompliant = $this->getIsCompliantEvent($tag->id, $dispenserTime, $this->getEntryCompliantDuration($dispenser->organizationId));
                    $dispenserTagActivity = $this->createDispenserTagActivity($dispenser, $tag, $tagRssi, $dispenserTime, null, $entryCompliant);
                    if (in_array('Entry & Exit Compliance', $moduleAccessPackages)) {
                        $this->createTagHistory('Check In', $dispenser, $tag->id, $tag->userId, $tagRssi, $dispenserTime, null, $entryCompliant);
                    }
                    if (empty($tag->activationDate)) {
                        $this->updateTagActivationDate($tag, $dispenserTime);
                    }
                }
            }
            if (!empty($dispenserTagActivity)) {
                array_push($checkInProcessedTagActivityIds, $dispenserTagActivity->id);
            }
        }
        return $checkInProcessedTagActivityIds;
    }

    private function updateLastSeen($dispenser, $dispenserConfiguration, $statusData, $dispenserTime) {
        $tagIds = (!empty($statusData->tag_ids))?$statusData->tag_ids:array();
        $tagRssis = (!empty($statusData->tag_rssi))?$statusData->tag_rssi:array();
        $tags = array();
        if (is_string($tagIds) && $tagIds !== '') {
            $tagIds = array($tagIds);
        }
        if (is_string($tagRssis) && $tagRssis !== '') {
            $tagRssis = array($tagRssis);
        }
        foreach ($tagIds as $index=>$tagId) {
            if (!empty($tagId) && !empty($tagRssis[$index])) {
                $tagRssi = preg_replace("/[^0-9-]/", "", $tagRssis[$index]);
                if ($tagRssi <= $dispenserConfiguration->checkinThreshold && $tagRssi >= $dispenserConfiguration->checkoutThreshold) {
                    $dispenserTagActivities = $this->getActiveDispenserTagActivitiesByMac($tagId);
                    if ($dispenserTagActivities) {
                        foreach ($dispenserTagActivities as $dispenserTagActivity) {
                            if ($dispenserTagActivity->dispenserGroupId == $dispenser->dispenserGroupId) {
                                $dispenserTagActivity->lastSeenRssi = $tagRssi;
                                $dispenserTagActivity->lastUpdatedAt = $dispenserTime;
                                $dispenserTagActivity->save();
                            }
                        }
                    }
                }
            }
        }
    }

    private function manageDispenserBatteryNotification($dispenser, $dispenserDetail, $batteryStatus) {
        if (!isset($batteryStatus))
            return;
        if ($dispenserDetail->batteryEmailNotification == 0 && $batteryStatus == 1) {
            $this->sendBatteryEmail($dispenser, $batteryStatus);
            $dispenserDetail->batteryEmailNotification = 1;
            $dispenserDetail->save();
        } else if ($dispenserDetail->batteryEmailNotification == 1 && $batteryStatus == 0) {
            $this->sendBatteryEmail($dispenser, $batteryStatus);
            $dispenserDetail->batteryEmailNotification = 2;
            $dispenserDetail->save();
        }
    }

    private function manageDispenserLiquidNotification($dispenser, $dispenserDetail, $liquidLevelStatus) {
        if ($dispenserDetail->liquidEmailNotification == 0 && $liquidLevelStatus == 'low') {
            $this->sendLiquidEmail($dispenser, 'low');
            $dispenserDetail->liquidEmailNotification = 1;
            $dispenserDetail->save();
        } else if ($dispenserDetail->liquidEmailNotification == 1 && $liquidLevelStatus == 'critical') {
            $this->sendLiquidEmail($dispenser, 'critical');
            $dispenserDetail->liquidEmailNotification = 2;
            $dispenserDetail->save();
        }
    }

    private function updateDispenserBatteryData($dispenser, $dispenserDetail, $batteryVoltage, $batteryStatus) {
        if (isset($batteryVoltage) && isset($batteryStatus)) {
            if ($batteryStatus == 2 && $dispenserDetail->batteryEmailNotification != 0) {
                $dispenserDetail->batteryEmailNotification = 0;
                $dispenserDetail->save();
            }
            $dispenser->batteryVoltage = $batteryVoltage;
            $dispenser->batteryStatus = $batteryStatus;
        }
        return $dispenser;
    }

    private function updateDispenserSanitizationData($dispenser, $dispenserDetail, $activations, $liquidThresholdDetails) {
        if (!empty($activations) && $activations > 0) {
            $dispenser->sanitizationCounter = $liquidThresholdDetails->maxDipenseCount - $activations;
        }
        return $dispenser;
    }

    private function getDateTime($statusData) {
        $dateTimeArr = array();
        $dispenserTime = $eventTime = date('Y-m-d H:i:s');
        if (!empty($statusData->status) && !empty($statusData->status->time)) {
            $dateTime = trim(str_replace('UTC', '', $statusData->status->time));
            $lastFourthCharacter = substr($dateTime, -4, 1);
            $milliseconds = "";
            if ($lastFourthCharacter == '.') {
                $milliseconds = substr($dateTime, -4);
                $dateTime = implode('.', explode('.', $dateTime, -1));
            }
            $dispenserTime = trim(str_replace('.', '-', $dateTime));
            $eventTime = $dispenserTime.$milliseconds;
        }
        $dateTimeArr['dispenserTime'] = $dispenserTime;
        $dateTimeArr['eventTime'] = $eventTime;
        return $dateTimeArr;
    }

    private function processSanitizationEvent($checkInTags, $dispenser, $dispenserTime, $moduleAccessPackages) {
        $utcDateTimeMinusMin = date("Y-m-d H:i:s", strtotime(' -1 minutes', strtotime($dispenserTime)));
        if (!empty($checkInTags)) {
            foreach ($checkInTags as $macAddress=>$tagRssi) {
                $checkInProcessed = false;
                $logHistory = true;
                $dispenserTagActivities = $this->getActiveDispenserTagActivitiesByMac($macAddress);
                $tag = $this->getTagByMacAddress($macAddress);
                if ($dispenserTagActivities) {
                    foreach ($dispenserTagActivities as $dispenserTagActivity) {
                        if ($dispenserTagActivity->dispenserGroupId != $dispenser->dispenserGroupId) {
                            $dispenserTagActivity = $this->checkoutTag($dispenserTagActivity, $tagRssi, $dispenser->organizationId, true, $moduleAccessPackages);
                            $dispenserTagActivity->save();
                            continue;
                        }
                        if (!$dispenserTagActivity->sanitizedAt) {
                            $dispenserTagActivity->sanitizedAt = $dispenserTime;
                            $dispenserTagActivity->sanitizedBy = $dispenser->id;
                            $dispenserTagActivity->lastSeenRssi = $tagRssi;
                            $dispenserTagActivity->lastUpdatedAt = $dispenserTime;
                            if ($dispenserTagActivity->entryCompliant == 0 && (strtotime($dispenserTime)-strtotime($dispenserTagActivity->createdAt)) < $this->getEntryCompliantDuration($dispenser->organizationId)) {
                                $dispenserTagActivity->entryCompliant = 1;
                                $this->updateTagHistoryCheckInEvent($tag->id, $dispenserTagActivity->dispenserGroupId, 1);
                            }
                            $this->createTagHistory('Sanitized', $dispenser, $tag->id, $tag->userId, $tagRssi, $dispenserTime);
                            $checkInProcessed = true;
                        } else {
                            $logHistory = false;
                            $dispenserTagActivity = $this->checkoutTag($dispenserTagActivity, $tagRssi, $dispenser->organizationId, $logHistory, $moduleAccessPackages);
                        }
                        $dispenserTagActivity->save();
                    }
                }
                if (!$checkInProcessed && $tag) {
                    $dispenserTagActivity = $this->createDispenserTagActivity($dispenser, $tag, $tagRssi, $dispenserTime, $dispenserTime, 1);
                    if ($logHistory && in_array('Entry & Exit Compliance', $moduleAccessPackages)) {
                        $this->createTagHistory('Check In', $dispenser, $tag->id, $tag->userId, $tagRssi, $dispenserTime, null, 1);
                    }
                    $this->createTagHistory('Sanitized', $dispenser, $tag->id, $tag->userId, $tagRssi, $dispenserTime);
                    if (empty($tag->activationDate)) {
                        $this->updateTagActivationDate($tag, $dispenserTime);
                    }
                }
                $this->updateEntryCompliant($tag->id, $dispenserTime, $dispenser->organizationId);
                $this->updateExitCompliant($tag->id, $dispenserTime, $dispenser->organizationId);
            }
        } else {
            $dispenserTagActivity = $this->createDispenserTagActivity($dispenser, null, null, $dispenserTime, $dispenserTime, 0);
        }
    }

    public function signOfLife($id, $statusData) {
        $response = array('code'=>200, 'message'=>'Success');
        $dateTimeArr = $this->getDateTime($statusData);
        $dispenserTime = $dateTimeArr['dispenserTime'];
        $response['eventTime'] = $dateTimeArr['eventTime'];
        $dispenser = $this->getDispenser($id);
        if ($dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenserGroupDetails = $this->getDispenserGroup($dispenser->dispenserGroupId);
            if ($dispenserGroupDetails->isDeleted) {
                $response['code'] = 401;
                $response['message'] = 'Dispenser Group Deleted';
            } else {
                $moduleAccessPackages = $this->getModuleAccessByOrganizationId($dispenser->organizationId);
                $dispenserModelDetails = $this->getDispenserModel($dispenser->dispenserModelId);
                $liquidThresholdDetails = $this->getLiquidThreshold($dispenser->liquidThresholdId);
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if (in_array('Maintenance Monitoring', $moduleAccessPackages)) {
                    $batteryVoltage = $this->getBatteryVoltage($dispenser->batteryVoltage, $statusData);
                    $batteryStatus = $this->getBatteryStatus($dispenser->batteryStatus, $batteryVoltage, $dispenserModelDetails);
                    $dispenser = $this->updateDispenserBatteryData($dispenser, $dispenserDetail, $batteryVoltage, $batteryStatus);
                    $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                    $this->manageDispenserBatteryNotification($dispenser, $dispenserDetail, $batteryStatus);
                    $liquidLevelStatus = $this->getLiquidLevelStatus($dispenser->sanitizationCounter, $liquidThresholdDetails);
                    $this->manageDispenserLiquidNotification($dispenser, $dispenserDetail, $liquidLevelStatus);
                }
                $this->logDispenserHistory($dispenser, $statusData, $dispenserTime);
                $this->updateSignoflife($dispenser, $dispenserTime, $moduleAccessPackages);
                $this->updateOfflineDispenser($dispenserDetail, $dispenserTime);
                $response['update_available'] = $dispenser->isUpdateAvailable();
                if (isset($batteryStatus)) {
                    $response['status'] = array('battery'=>$this->getBatteryStatusString($batteryStatus), 'liquid'=>$liquidLevelStatus);
                }
            }
        }
        $this->updateLastApiCall($dispenser, $dispenserTime);
        return $response;
    }

    public function scan($id, $statusData) {
        $response = array('code'=>200, 'message'=>'Success');
        $dateTimeArr = $this->getDateTime($statusData);
        $dispenserTime = $dateTimeArr['dispenserTime'];
        $response['eventTime'] = $dateTimeArr['eventTime'];
        $dispenser = $this->getDispenser($id);
        if ($dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenserGroupDetails = $this->getDispenserGroup($dispenser->dispenserGroupId);
            if ($dispenserGroupDetails->isDeleted) {
                $response['code'] = 401;
                $response['message'] = 'Dispenser Group Deleted';
            } else {
                $moduleAccessPackages = $this->getModuleAccessByOrganizationId($dispenser->organizationId);
                $dispenserConfiguration = $this->getDispenserConfiguration($dispenser->configurationId);
                $dispenserModelDetails = $this->getDispenserModel($dispenser->dispenserModelId);
                $liquidThresholdDetails = $this->getLiquidThreshold($dispenser->liquidThresholdId);
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if (in_array('Maintenance Monitoring', $moduleAccessPackages)) {
                    if (in_array('Tagged Hygiene Event Identification', $moduleAccessPackages) && in_array('Untagged Hygiene Events', $moduleAccessPackages)) {
                        $checkInTagIds = $this->getCheckingInTags($dispenserConfiguration, $statusData, 'checkinThreshold');
                        $checkInProcessedTagActivityIds = $this->processCheckInTags($dispenser, $checkInTagIds, $dispenserTime, $moduleAccessPackages);
                    }
                    $batteryVoltage = $this->getBatteryVoltage($dispenser->batteryVoltage, $statusData);
                    $batteryStatus = $this->getBatteryStatus($dispenser->batteryStatus, $batteryVoltage, $dispenserModelDetails);
                    $dispenser = $this->updateDispenserBatteryData($dispenser, $dispenserDetail, $batteryVoltage, $batteryStatus);
                    $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                    $this->manageDispenserBatteryNotification($dispenser, $dispenserDetail, $batteryStatus);
                    $liquidLevelStatus = $this->getLiquidLevelStatus($dispenser->sanitizationCounter, $liquidThresholdDetails);
                    $this->manageDispenserLiquidNotification($dispenser, $dispenserDetail, $liquidLevelStatus);
                }
                $this->logDispenserHistory($dispenser, $statusData, $dispenserTime);
                $this->updateLastSeen($dispenser, $dispenserConfiguration, $statusData, $dispenserTime);
                $this->unsetSignoflife($dispenser);
                $this->updateOfflineDispenser($dispenserDetail, $dispenserTime);
                $response['update_available'] = $dispenser->isUpdateAvailable();
                if (isset($batteryStatus)) {
                    $response['status'] = array('battery'=>$this->getBatteryStatusString($batteryStatus), 'liquid'=>$liquidLevelStatus);
                }
            }
        }
        $this->updateLastApiCall($dispenser, $dispenserTime);
        return $response;
    }

    public function sanitization($id, $statusData) {
        $response = array('code'=>200, 'message'=>'Success');
        $dateTimeArr = $this->getDateTime($statusData);
        $dispenserTime = $dateTimeArr['dispenserTime'];
        $response['eventTime'] = $dateTimeArr['eventTime'];
        $dispenser = $this->getDispenser($id);

        if ($dispenser && $dispenser->status != 'Approved') {
            $response['code'] = 401;
            $response['message'] = 'Device Approval Pending';
        } else {
            $dispenserGroupDetails = $this->getDispenserGroup($dispenser->dispenserGroupId);
            if ($dispenserGroupDetails->isDeleted) {
                $response['code'] = 401;
                $response['message'] = 'Dispenser Group Deleted';
            } else {
                $activations = $this->getStatusParam($statusData, 'activations');
                $moduleAccessPackages = $this->getModuleAccessByOrganizationId($dispenser->organizationId);
                $dispenserConfiguration = $this->getDispenserConfiguration($dispenser->configurationId);
                $dispenserModelDetails = $this->getDispenserModel($dispenser->dispenserModelId);
                $liquidThresholdDetails = $this->getLiquidThreshold($dispenser->liquidThresholdId);
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if ($dispenser->sanitizationCounter != $liquidThresholdDetails->maxDipenseCount - $activations) {
                    if (in_array('Maintenance Monitoring', $moduleAccessPackages)) {
                        if (in_array('Tagged Hygiene Event Identification', $moduleAccessPackages) && in_array('Untagged Hygiene Events', $moduleAccessPackages)) {
                            $checkInTagIds = $this->getCheckingInTags($dispenserConfiguration, $statusData, 'hygieneThreshold');
                            $this->processSanitizationEvent($checkInTagIds, $dispenser, $dispenserTime, $moduleAccessPackages);
                        }
                        $batteryVoltage = $this->getBatteryVoltage($dispenser->batteryVoltage, $statusData);
                        $batteryStatus = $this->getBatteryStatus($dispenser->batteryStatus, $batteryVoltage, $dispenserModelDetails);
                        $dispenser = $this->updateDispenserBatteryData($dispenser, $dispenserDetail, $batteryVoltage, $batteryStatus);
                        $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                        $this->manageDispenserBatteryNotification($dispenser, $dispenserDetail, $batteryStatus);
                    }
                    $dispenser = $this->updateDispenserSanitizationData($dispenser, $dispenserDetail, $activations, $liquidThresholdDetails);
                    if (in_array('Maintenance Monitoring', $moduleAccessPackages)) {
                        $liquidLevelStatus = $this->getLiquidLevelStatus($dispenser->sanitizationCounter, $liquidThresholdDetails);
                        $this->manageDispenserLiquidNotification($dispenser, $dispenserDetail, $liquidLevelStatus);
                    }
                }
                $this->logDispenserHistory($dispenser, $statusData, $dispenserTime);
                $this->updateLastSeen($dispenser, $dispenserConfiguration, $statusData, $dispenserTime);
                $this->unsetSignoflife($dispenser);
                $this->updateOfflineDispenser($dispenserDetail, $dispenserTime);
                $response['update_available'] = $dispenser->isUpdateAvailable();
                if (isset($batteryStatus)) {
                    $response['status'] = array('battery'=>$this->getBatteryStatusString($batteryStatus), 'liquid'=>$liquidLevelStatus);
                }
            }
        }
        if ($dispenser) {
            $this->updateLastApiCall($dispenser, $dispenserTime);
        }
        return $response;
    }
}
?>
