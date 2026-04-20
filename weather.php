<?php

use Delete44\PhpWeatherDemo\WeatherService;

require_once __DIR__ . '/vendor/autoload.php';

if ($argc < 2) {
  echo 'Correct usage: php weather.php city';

  exit(1);
}

$city = $argv['1'];

$weatherService = new WeatherService();
$weather = $weatherService->getWeather($city);

echo "City: " . $weather['city'] . "\n";
echo "Temperature: " . $weather['temperature'] . "°C\n";
