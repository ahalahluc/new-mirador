<script>
var charts=[];
var isComplianceDataExists = <?=!empty($complianceTrendData)?'true':'false'?>;
var isDispenseEventsByEntryExitDataExists = <?=!empty($dispenseEventsByEntryExitChart)?'true':'false'?>;
var isDispenseEventsByTypeDataExists = <?=!empty($dispenseEventsByType)?'true':'false'?>;
var isTaggedSanitizationDataExists = <?=!empty($taggedSanitizationChart)?'true':'false'?>;
var isMissedOpportunitiesDataExists = <?=!empty($missedOpportunitiesChart)?'true':'false'?>;
var isMissedOpportunitiesVSSanitizationDataExists = <?=!empty($missedOpportunitiesVSSanitizationChart)?'true':'false'?>;
var isDispenseEventsByDepartmentDataExists = <?=!empty($dispenseEventsByDepartment)?'true':'false'?>;
var isMissedOpportunitiesByDepartmentDataExists = <?=!empty($missedOpportunitiesByDepartment)?'true':'false'?>;
$(document).ready(function() {
    if ($('#complianceChart').length) {
        lineChart(<?=(!empty($complianceTrendData['date'])?json_encode($complianceTrendData['date']):json_encode(array()))?>, <?=(!empty($complianceTrendData['compliance'])?json_encode($complianceTrendData['compliance']):json_encode(array()))?>, 'complianceChart', false, true);
        if (isComplianceDataExists) {
            $('#complianceChart').css('display', 'block');
            $('#complianceChartNoData').css('display', 'none');
        } else {
            $('#complianceChart').css('display', 'none');
            $('#complianceChartNoData').css('display', 'block');
        }
    }
    if ($('#complianceTrendChart').length) {
        lineChart(<?=(!empty($complianceTrendData['date'])?json_encode($complianceTrendData['date']):json_encode(array()))?>, <?=(!empty($complianceTrendData['compliance'])?json_encode($complianceTrendData['compliance']):json_encode(array()))?>, 'complianceTrendChart', true, true);
        if (isComplianceDataExists) {
            $('#complianceTrendChart').css('display', 'block');
            $('#complianceTrendChartNoData').css('display', 'none');
        } else {
            $('#complianceTrendChart').css('display', 'none');
            $('#complianceTrendChartNoData').css('display', 'block');
        }
    }
    if ($('#dispenseEventsByEntryExitChart').length) {
        lineChart(<?=(!empty($dispenseEventsByEntryExitChart['date'])?json_encode($dispenseEventsByEntryExitChart['date']):json_encode(array()))?>, <?=(!empty($dispenseEventsByEntryExitChart['sanitizations'])?json_encode($dispenseEventsByEntryExitChart['sanitizations']):json_encode(array()))?>, 'dispenseEventsByEntryExitChart', true, true);
        if (isDispenseEventsByEntryExitDataExists) {
            $('#dispenseEventsByEntryExitChart').css('display', 'block');
            $('#dispenseEventsByEntryExitChartLegend').css('display', 'flex');
            $('#dispenseEventsByEntryExitChartNoData').css('display', 'none');
        } else {
            $('#dispenseEventsByEntryExitChart').css('display', 'none');
            $('#dispenseEventsByEntryExitChartLegend').css('display', 'none');
            $('#dispenseEventsByEntryExitChartNoData').css('display', 'block');
        }
    }
    if ($('#dispenseEventsByType').length) {
        lineChart(<?=(!empty($dispenseEventsByType['date'])?json_encode($dispenseEventsByType['date']):json_encode(array()))?>, <?=(!empty($dispenseEventsByType['sanitizations'])?json_encode($dispenseEventsByType['sanitizations']):json_encode(array()))?>, 'dispenseEventsByType', true);
        if (isDispenseEventsByTypeDataExists) {
            $('#dispenseEventsByType').css('display', 'block');
            $('#dispenseEventsByTypeChartLegend').css('display', 'flex');
            $('#dispenseEventsByTypeNoData').css('display', 'none');
        } else {
            $('#dispenseEventsByType').css('display', 'none');
            $('#dispenseEventsByTypeChartLegend').css('display', 'none');
            $('#dispenseEventsByTypeNoData').css('display', 'block');
        }
    }

    if ($('#taggedSanitizationChart').length) {
        barChartSingle(<?=(!empty($taggedSanitizationChart['date'])?json_encode($taggedSanitizationChart['date']):json_encode(array()))?>, <?=(!empty($taggedSanitizationChart['sanitizations'])?json_encode($taggedSanitizationChart['sanitizations']):json_encode(array()))?>, 'Sanitization', 'taggedSanitizationChart');
        if (isTaggedSanitizationDataExists) {
            $('#taggedSanitizationChart').css('display', 'block');
            $('#taggedSanitizationChartNoData').css('display', 'none');
        } else {
            $('#taggedSanitizationChart').css('display', 'none');
            $('#taggedSanitizationChartNoData').css('display', 'block');
        }
    }
    if ($('#missedOpportunitiesChart').length) {
        barChartSingle(<?=(!empty($missedOpportunitiesChart['date'])?json_encode($missedOpportunitiesChart['date']):json_encode(array()))?>, <?=(!empty($missedOpportunitiesChart['missedOpportunities'])?json_encode($missedOpportunitiesChart['missedOpportunities']):json_encode(array()))?>, 'Missed Opportunities', 'missedOpportunitiesChart');
        if (isMissedOpportunitiesDataExists) {
            $('#missedOpportunitiesChart').css('display', 'block');
            $('#missedOpportunitiesChartNoData').css('display', 'none');
        } else {
            $('#missedOpportunitiesChart').css('display', 'none');
            $('#missedOpportunitiesChartNoData').css('display', 'block');
        }
    }
    if ($('#missedOpportunitiesVSSanitizationChart').length) {
        lineChart(<?=(!empty($missedOpportunitiesVSSanitizationChart['date'])?json_encode($missedOpportunitiesVSSanitizationChart['date']):json_encode(array()))?>, <?=(!empty($missedOpportunitiesVSSanitizationChart['chartData'])?json_encode($missedOpportunitiesVSSanitizationChart['chartData']):json_encode(array()))?>, 'missedOpportunitiesVSSanitizationChart', true);
        if (isMissedOpportunitiesVSSanitizationDataExists) {
            $('#missedOpportunitiesVSSanitizationChart').css('display', 'block');
            $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'flex');
            $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'none');
        } else {
            $('#missedOpportunitiesVSSanitizationChart').css('display', 'none');
            $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'none');
            $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'block');
        }
    }
    if ($('#dispenseEventsByDepartmentChart').length) {
        barChartSingle(<?=(!empty($dispenseEventsByDepartment['name'])?json_encode($dispenseEventsByDepartment['name']):json_encode(array()))?>, <?=(!empty($dispenseEventsByDepartment['sanitizations'])?json_encode($dispenseEventsByDepartment['sanitizations']):json_encode(array()))?>, 'Dispense Events', 'dispenseEventsByDepartmentChart');
        if (isDispenseEventsByDepartmentDataExists) {
            $('#dispenseEventsByDepartmentChart').css('display', 'block');
            $('#dispenseEventsByDepartmentChartNoData').css('display', 'none');
        } else {
            $('#dispenseEventsByDepartmentChart').css('display', 'none');
            $('#dispenseEventsByDepartmentChartNoData').css('display', 'block');
        }
    }
    if ($('#missedOpportunitiesByDepartmentChart').length) {
        barChartSingle(<?=(!empty($missedOpportunitiesByDepartment['name'])?json_encode($missedOpportunitiesByDepartment['name']):json_encode(array()))?>, <?=(!empty($missedOpportunitiesByDepartment['missedopportunities'])?json_encode($missedOpportunitiesByDepartment['missedopportunities']):json_encode(array()))?>, 'Missed Opportunities', 'missedOpportunitiesByDepartmentChart');
        if (isMissedOpportunitiesByDepartmentDataExists) {
            $('#missedOpportunitiesByDepartmentChart').css('display', 'block');
            $('#missedOpportunitiesByDepartmentChartNoData').css('display', 'none');
        } else {
            $('#missedOpportunitiesByDepartmentChart').css('display', 'none');
            $('#missedOpportunitiesByDepartmentChartNoData').css('display', 'block');
        }
    }

    if (getCookie('screenWidth') >= 1200) {
        if ($('#missedOpportunitiesByUser').length && $('#dispenseEventsByTypeDiv').length) {
            if ($('#dispenseEventsByTypeDiv .card').height() > $('#missedOpportunitiesByUser .card').height()) {
                $('#missedOpportunitiesByUser .card').css('height', $('#dispenseEventsByTypeDiv .card').height());
            } else {
                $('#dispenseEventsByTypeDiv .card').css('height', $('#missedOpportunitiesByUser .card').height());
            }
        }

        if ($('#dispenseEventsByEntryExitDiv').length && $('#complianceChartDiv').length) {
            if ($('#complianceChartDiv .card').height() > $('#dispenseEventsByEntryExitDiv .card').height()) {
                $('#dispenseEventsByEntryExitDiv .card').css('height', $('#complianceChartDiv .card').height());
            } else {
                $('#complianceChartDiv .card').css('height', $('#dispenseEventsByEntryExitDiv .card').height());
            }
        }

        if ($('#missedOpportunitiesVSSanitizationChartDiv').length && $('#complianceChartDiv').length) {
            if ($('#complianceChartDiv .card').height() > $('#missedOpportunitiesVSSanitizationChartDiv .card').height()) {
                $('#missedOpportunitiesVSSanitizationChartDiv .card').css('height', $('#complianceChartDiv .card').height());
            } else {
                $('#complianceChartDiv .card').css('height', $('#missedOpportunitiesVSSanitizationChartDiv .card').height());
            }
        }
    }
});
</script>
