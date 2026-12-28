<?php

$dictionary = array(
	'EARTHQUAKES_MODULE_TITLE' => 'Землетруси',
	'EARTHQUAKES_TAB_EVENTS' => 'Події',
	'EARTHQUAKES_TAB_PLACES' => 'Місця',
	'EARTHQUAKES_FILTER_STRONG' => 'Значні',
	'EARTHQUAKES_FILTER_NEAR' => 'Поруч',
	'EARTHQUAKES_REGION' => 'Регіон',
	'EARTHQUAKES_COORDINATES' => 'Координати',
	'EARTHQUAKES_MAGNITUDE' => 'Магнітуда',
	'EARTHQUAKES_PLACE' => 'Місце',
	'EARTHQUAKES_KM' => 'км',
	'EARTHQUAKES_RADIUS_SHORT' => 'R',
	'EARTHQUAKES_MIN_MAG_SHORT' => 'Мін. маг.',
	'EARTHQUAKES_RADIUS_KM' => 'Радіус, км:',
	'EARTHQUAKES_MIN_MAGNITUDE' => 'Мінімальна магнітуда:',
	'EARTHQUAKES_MESSAGE' => 'Повідомлення:',
	'EARTHQUAKES_MESSAGE_HINT' => 'У тексті можна використовувати ключові слова: %TITLE%, %MAGNITUDE%, %DISTANCE%',
	'EARTHQUAKES_ALERT_LEVEL' => 'Рівень важливості:',
	'EARTHQUAKES_METHOD_HINT' => 'У метод через $params передаються дані події.',
	'EARTHQUAKES_PAGES' => 'Сторінки:',
	'EARTHQUAKES_PAGE_PREV' => 'Назад',
	'EARTHQUAKES_PAGE_NEXT' => 'Вперед',
	'EARTHQUAKES_TIME_JUST_NOW' => 'Щойно',
	'EARTHQUAKES_TIME_SECONDS_AGO' => '%d секунд тому',
	'EARTHQUAKES_TIME_MINUTES_AGO' => '%d хвилин тому',
	'EARTHQUAKES_TIME_HOURS_AGO' => '%d годин тому',
	'EARTHQUAKES_TIME_DAYS_AGO' => '%d днів тому',
	'EARTHQUAKES_LOG_ALERT' => 'тривога %s (%s): %s < %s',
	'EARTHQUAKES_LOG_RUNNING' => 'запущено %s',
	'EARTHQUAKES_LOG_CYCLE_CLOSED' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
