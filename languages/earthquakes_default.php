<?php

$dictionary = array(
	'EARTHQUAKES_MODULE_TITLE' => 'Earthquakes',
	'EARTHQUAKES_TAB_EVENTS' => 'Events',
	'EARTHQUAKES_TAB_PLACES' => 'Places',
	'EARTHQUAKES_FILTER_STRONG' => 'Significant',
	'EARTHQUAKES_FILTER_NEAR' => 'Nearby',
	'EARTHQUAKES_REGION' => 'Region',
	'EARTHQUAKES_COORDINATES' => 'Coordinates',
	'EARTHQUAKES_MAGNITUDE' => 'Magnitude',
	'EARTHQUAKES_PLACE' => 'Place',
	'EARTHQUAKES_KM' => 'km',
	'EARTHQUAKES_RADIUS_SHORT' => 'R',
	'EARTHQUAKES_MIN_MAG_SHORT' => 'Min. mag.',
	'EARTHQUAKES_RADIUS_KM' => 'Radius, km:',
	'EARTHQUAKES_MIN_MAGNITUDE' => 'Minimum magnitude:',
	'EARTHQUAKES_MESSAGE' => 'Message:',
	'EARTHQUAKES_MESSAGE_HINT' => 'You can use keywords in the text: %TITLE%, %MAGNITUDE%, %DISTANCE%',
	'EARTHQUAKES_ALERT_LEVEL' => 'Alert level:',
	'EARTHQUAKES_METHOD_HINT' => 'Event data is passed to the method via $params.',
	'EARTHQUAKES_PAGES' => 'Pages:',
	'EARTHQUAKES_PAGE_PREV' => 'Previous',
	'EARTHQUAKES_PAGE_NEXT' => 'Next',
	'EARTHQUAKES_TIME_JUST_NOW' => 'Just now',
	'EARTHQUAKES_TIME_SECONDS_AGO' => '%d seconds ago',
	'EARTHQUAKES_TIME_MINUTES_AGO' => '%d minutes ago',
	'EARTHQUAKES_TIME_HOURS_AGO' => '%d hours ago',
	'EARTHQUAKES_TIME_DAYS_AGO' => '%d days ago',
	'EARTHQUAKES_LOG_ALERT' => 'alert %s (%s): %s < %s',
	'EARTHQUAKES_LOG_RUNNING' => 'running %s',
	'EARTHQUAKES_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
