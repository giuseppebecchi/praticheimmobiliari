<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering
?><?php include_once "ewcfg13.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql13.php") ?>
<?php include_once "phpfn13.php" ?>
<?php


// Require our Event class and datetime utilities
require dirname(__FILE__) . '/calendar_php/utils.php';
// Parse the timezone parameter if it is present.
$timezone = null;
if (isset($_GET['timezone'])) {
	$timezone = new DateTimeZone($_GET['timezone']);
}
$conn = ew_Connect();

$Security = new cAdvancedSecurity();

$user_id = $Security->CurrentUserID();


$type = $_REQUEST['type'];

if($type == 'new')
{
	$zone = $_REQUEST['zone'];
	$startdate = $_REQUEST['startdate'].'+'.$zone;

	if(substr($_REQUEST['startdate'],-8) == '00:00:00') {
		$allDay = 'true';
		$enddate = $startdate;
	}
	else {
		$allDay = 'false';
		$enddate= date("Y-m-d H:i:s", strtotime($_REQUEST['startdate'] . " +1 hours")).'+'.$zone;
	}

	$title = $_REQUEST['title'];
	$query = "INSERT INTO eventi (`title`, `start`, `end`, `allDay`, `user_id`) VALUES('$title','$startdate','$enddate','$allDay','$user_id')";
	$conn->Execute($query);
	$lastid = $conn->Insert_ID();

	$newEvent = array (
		'id' => $lastid,
		'title' => $title,
		'start' => $startdate,
		'end' => $enddate,
		'allDay' => ($allDay=='true')
	);


	echo json_encode(array('status'=>'success','eventid'=>$lastid,'newEvent' => $newEvent,'title' => $title));
}

if($type == 'changetitle')
{
	$eventid = $_REQUEST['eventid'];
	$title = $_REQUEST['title'];

	$query ="UPDATE eventi SET title='$title' where id='$eventid'";
	$conn->Execute($query);
	if($conn->Affected_Rows())

		echo json_encode(array('status'=>'success'));
	else
		echo json_encode(array('status'=>'failed'));
}

if($type == 'resetdate')
{
	$title = $_REQUEST['title'];
	$startdate = $_REQUEST['start'];
	$enddate = $_REQUEST['end'];
	$eventid = $_REQUEST['eventid'];
	$query ="UPDATE eventi SET title='$title', start = '$startdate', end = '$enddate' where id='$eventid'";
	$conn->Execute($query);
	if($conn->Affected_Rows())
		echo json_encode(array('status'=>'success'));
	else
		echo json_encode(array('status'=>'failed'));
}

if($type == 'remove')
{
	$eventid = $_REQUEST['eventid'];
	$query = "DELETE FROM eventi where id='$eventid'";
	$conn->Execute($query);
	if($conn->Affected_Rows())

		echo json_encode(array('status'=>'success'));
	else
		echo json_encode(array('status'=>'failed'));
}

if($type == 'fetch')
{


/*
// Short-circuit if the client did not give us a date range.
	if (!isset($_GET['start']) || !isset($_GET['end'])) {
		die("Please provide a date range.");
	}

// Parse the start/end parameters.
// These are assumed to be ISO8601 strings with no time nor timezone, like "2013-12-29".
// Since no timezone will be present, they will parsed as UTC.
	$range_start = parseDateTime($_GET['start']);
	$range_end = parseDateTime($_GET['end']);

*/
	$rs_events = $conn->Execute("SELECT * from eventi WHERE user_id = '$user_id'");
	$eventsArray = array();
	while(!$rs_events->EOF){

		$event = $rs_events->fields();
		$event['allDay'] = ($event['allDay'] == "true");
		$eventsArray[] = $event;

		$rs_events->MoveNext();
	}


	$input_arrays = $eventsArray;

// Accumulate an output array of event data arrays.
	$output_arrays = array();
	foreach ($input_arrays as $array) {

		// Convert the input array into a useful Event object
		$event = new Event($array, $timezone);

		// If the event is in-bounds, add it to the output
		//if ($event->isWithinDayRange($range_start, $range_end)) {
			$output_arrays[] = $event->toArray();
		//}
	}

// Send JSON to the client.
	echo json_encode($output_arrays);


}


?>