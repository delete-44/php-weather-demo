<?php

namespace Delete44\PhpWeatherDemo;

use GuzzleHttp\Client;

class WeatherService
{

  private Client $client;

  public function __construct(
    private readonly string $forecastApiUrl = 'https://api.open-meteo.com/v1/forecast',
    private readonly string $geocodeApiUrl = 'https://geocoding-api.open-meteo.com/v1/search'
  ) {
    $this->client = new Client();
  }

  public function getWeather(string $city): array
  {
    $geocodeResponse = $this->client->get($this->geocodeApiUrl, [
      'query' => [
        'name' => $city
      ]
    ]);

    $geocodeData = json_decode($geocodeResponse->getBody()->getContents(), true);

    $forecastResponse = $this->client->get($this->forecastApiUrl, [
      'query' => [
        'latitude' => (float) $geocodeData['results'][0]['latitude'],
        'longitude' => (float) $geocodeData['results'][0]['longitude'],
        'current' => 'temperature'
      ]
    ]);

    $forecastData = json_decode($forecastResponse->getBody()->getContents(), true);

    return [
      'city' => $geocodeData['results'][0]['name'],
      'temperature' => $forecastData['current']['temperature']
    ];
  }
}
