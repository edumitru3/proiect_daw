<?php
function getWeather($city) {
    $city = urlencode($city);

    // 1️⃣ Geocoding: oraș → lat/lon
    $geoUrl = "https://geocoding-api.open-meteo.com/v1/search?name={$city}&count=1&language=ro";
    $geoJson = @file_get_contents($geoUrl);
    if (!$geoJson) return "Vreme indisponibilă";

    $geoData = json_decode($geoJson, true);
    if (!isset($geoData['results'][0])) return "Vreme indisponibilă";

    $lat = $geoData['results'][0]['latitude'];
    $lon = $geoData['results'][0]['longitude'];

    // 2️⃣ Weather API
    $weatherUrl = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true&timezone=Europe/Bucharest";
    $weatherJson = @file_get_contents($weatherUrl);
    if (!$weatherJson) return "Vreme indisponibilă";

    $weatherData = json_decode($weatherJson, true);
    if (!isset($weatherData['current_weather'])) return "Vreme indisponibilă";

    $temp = $weatherData['current_weather']['temperature'];
    $windspeed = $weatherData['current_weather']['windspeed'];

    return "🌡️ {$temp}°C, vânt {$windspeed} km/h";
}
