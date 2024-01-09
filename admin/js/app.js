
function URLToArray(url) {
	var request = {};
	var pairs = url.substring(url.indexOf('?') + 1).split('&');
	for (var i = 0; i < pairs.length; i++) {
		if(!pairs[i])
			continue;
		var pair = pairs[i].split('=');
		request[decodeURIComponent(pair[0])] = decodeURIComponent(pair[1]);
		}
		
		return request;
}

function reloadPage(){
	var request = URLToArray(window.location.href);
	request.start = 0;
	request.limit = $("#records_per_page").val();
	var newrequest = $.param(request);
	console.log(newrequest);
	var url = 'index.php?'+newrequest;
	window.location = url;
}

function goToPage(page){
	var request = URLToArray(window.location.href);
	request.start = (page-1)*10;
	var newrequest = $.param(request);
	console.log(newrequest);
	var url = 'index.php?'+newrequest;
	window.location = url;
}

function sortData(orderDir, orderBy){
	
	var request = URLToArray(window.location.href);
	console.log(request);
	request.orderBy = orderBy;
	request.orderDir = orderDir;
	console.log(request);
	var newrequest = $.param(request);
	console.log(newrequest);
	var url = 'index.php?'+newrequest;
	window.location = url;
	
}

function showDetails(table, id){			
	$("#"+table+"_"+id).toggle();
}

function toggleSidebar(){	
	//$("body").addClass("sidebar-collapse");	
	console.log("###"+$('.main-sidebar').width());
	if($('.main-sidebar').width() == 250){
		$('.main-sidebar').width(0);								
		$('.content-wrapper').css("margin-left", "0px");				
		$('.main-header').css("margin-left", "0px");	
		
	}
	else{
		$('.main-sidebar').width(250);
		$('.content-wrapper').css("margin-left", "250px");				
		$('.main-header').css("margin-left", "250px");	
	}	
}

function downloadCSV(csv, filename) {
    var csvFile;
    var downloadLink;
    csvFile = new Blob([csv], {type: "text/csv"});
	downloadLink = document.createElement("a");
	downloadLink.download = filename;
	downloadLink.href = window.URL.createObjectURL(csvFile);
	downloadLink.style.display = "none";
	document.body.appendChild(downloadLink);
	downloadLink.click();
}

function exportTableToCSV(filename) {
    var csv = [];
    var rows = document.querySelectorAll("table tr.data-row");    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll("td.data-col, th.data-col div");
        
        for (var j = 0; j < cols.length; j++) 
            row.push(cols[j].innerText);
        
        csv.push(row.join(","));        
    }

    // Download CSV file
    downloadCSV(csv.join("\n"), filename);
}

/*var buttonHtml = document.querySelector("button");
if (buttonHtml) {
	buttonHtml.addEventListener("click", function () {
		var html = document.querySelector("table").outerHTML;
		export_table_to_csv(html, "table.csv");
	});
}*/

function format ( d ) {
// `d` is the original data object for the row
	return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;background-color: #eee;">'+
		'<tr style="background-color: #eee;">'+
			'<td>Start LatLong : </td>'+
			'<td>'+d.start_latitude+', '+d.start_longitude+'</td>'+
		'</tr>'+
		'<tr style="background-color: #eee;">'+
			'<td>Start Address : </td>'+
			'<td>'+d.start_address+'</td>'+
		'</tr>'+
		'<tr style="background-color: #eee;">'+
			'<td>End LatLong : </td>'+
			'<td>'+d.stop_latitude+', '+d.stop_longitude+'</td>'+
		'</tr>'+
		'<tr style="background-color: #eee;">'+
			'<td>End Address : </td>'+
			'<td>'+d.stop_address+'</td>'+
		'</tr>'+				
	'</table>';
}

function configureFields(){		
	$('#fieldconfig').toggle();
}

function showFilters(){		
	$('#filters').toggle();
}

function getCookie(cname) {
	var name = cname + "=";
	var decodedCookie = decodeURIComponent(document.cookie);
	var ca = decodedCookie.split(';');
	for(var i = 0; i <ca.length; i++) {
		var c = ca[i];
		while (c.charAt(0) == ' ') {
			c = c.substring(1);
		}
		if (c.indexOf(name) == 0) {
			return c.substring(name.length, c.length);
		}
	}
	return "";
}

function setCookie(cname, cvalue, exdays) {
	var d = new Date();
	d.setTime(d.getTime() + (exdays*24*60*60*1000));
	var expires = "expires="+ d.toUTCString();
	document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function deleteCookie(cname) {
	console.log("deleteCookie");
	document.cookie = cname + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;';
}

function setCookieMin(name, value, minutes) {
    if (minutes) {
        var date = new Date();
        date.setTime(date.getTime()+(minutes*60*1000));
        var expires = "; expires="+date.toGMTString();
    } else {
        var expires = "";
    }
    document.cookie = name + "=" + value + expires + "; path=/";
}
