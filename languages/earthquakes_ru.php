<?php

$dictionary = array(
	'EARTHQUAKES_MODULE_TITLE' => 'Землетрясения',
	'EARTHQUAKES_TAB_EVENTS' => 'События',
	'EARTHQUAKES_TAB_PLACES' => 'Места',
	'EARTHQUAKES_FILTER_STRONG' => 'Значительные',
	'EARTHQUAKES_FILTER_NEAR' => 'Рядом',
	'EARTHQUAKES_REGION' => 'Регион',
	'EARTHQUAKES_COORDINATES' => 'Координаты',
	'EARTHQUAKES_MAGNITUDE' => 'Магнитуда',
	'EARTHQUAKES_PLACE' => 'Место',
	'EARTHQUAKES_KM' => 'км',
	'EARTHQUAKES_RADIUS_SHORT' => 'R',
	'EARTHQUAKES_MIN_MAG_SHORT' => 'Мин. маг.',
	'EARTHQUAKES_RADIUS_KM' => 'Радиус, км:',
	'EARTHQUAKES_MIN_MAGNITUDE' => 'Минимальная магнитуда:',
	'EARTHQUAKES_MESSAGE' => 'Сообщение:',
	'EARTHQUAKES_MESSAGE_HINT' => 'В тексте можно использовать ключевые слова: %TITLE%, %MAGNITUDE%, %DISTANCE%',
	'EARTHQUAKES_ALERT_LEVEL' => 'Уровень важности:',
	'EARTHQUAKES_METHOD_HINT' => 'В метод через $params передаются данные события.',
	'EARTHQUAKES_PAGES' => 'Страницы:',
	'EARTHQUAKES_PAGE_PREV' => 'Назад',
	'EARTHQUAKES_PAGE_NEXT' => 'Вперед',
	'EARTHQUAKES_TIME_JUST_NOW' => 'Только что',
	'EARTHQUAKES_TIME_SECONDS_AGO' => '%d секунд назад',
	'EARTHQUAKES_TIME_MINUTES_AGO' => '%d минут назад',
	'EARTHQUAKES_TIME_HOURS_AGO' => '%d часов назад',
	'EARTHQUAKES_TIME_DAYS_AGO' => '%d дней назад',
	'EARTHQUAKES_LOG_ALERT' => 'тревога %s (%s): %s < %s',
	'EARTHQUAKES_LOG_RUNNING' => 'запущен %s',
	'EARTHQUAKES_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
