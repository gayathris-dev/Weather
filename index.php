<?php

$weather = null;
$score = 0;
$advice = "";
$mood = "";

if(isset($_GET['city']))
{
    $city = urlencode($_GET['city']);

    $apiKey = "dc27ab3b80eb4bd1a7362219262306";

    $url = "https://api.weatherapi.com/v1/forecast.json?key=$apiKey&q=$city&days=3";

    $response = @file_get_contents($url);

    if($response)
    {
        $weather = json_decode($response, true);

        $temp = $weather['current']['temp_c'];
        $humidity = $weather['current']['humidity'];
        $wind = $weather['current']['wind_kph'];
        $condition = strtolower($weather['current']['condition']['text']);

        if($temp >= 20 && $temp <= 30)
            $score += 4;

        if(strpos($condition, "rain") === false)
            $score += 3;

        if($humidity < 80)
            $score += 2;

        if($wind < 20)
            $score += 1;

        if($score >= 8)
        {
            $advice = "✨ Perfect weather for sightseeing, photography and outdoor activities.";
            $mood = "<i>Excellent</i>";
        }
        elseif($score >= 5)
        {
            $advice = "😊 Good weather. Great time to explore the city.";
            $mood = "<i>Good</i>";
        }
        else
        {
            $advice = "⚠ Weather conditions are not ideal today.";
            $mood = "Average";
        }
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Travel Before You Go</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>✈ Travel Before You Go</h1>

<p class="subtitle">
Weather • Forecast • Travel Score • Smart Travel Advice
</p>

<form method="GET">

<input
type="text"
name="city"
placeholder="Enter a city..."
required>

<button type="submit">
Explore
</button>

</form>

<?php if($weather){ ?>

<div class="weather-card">

<div class="city">
📍 <?php echo $weather['location']['name']; ?>,
<?php echo $weather['location']['country']; ?>
</div>

<div class="info">

<div class="box">
<h3>TEMPERATURE
</h3>
<p><?php echo $weather['current']['temp_c']; ?>°C</p>
</div>

<div class="box">
<h3>CONDITION</h3>
<p><?php echo $weather['current']['condition']['text']; ?></p>
</div>

<div class="box">
<h3>HUMIDITY</h3>
<p><?php echo $weather['current']['humidity']; ?>%</p>
</div>

<div class="box">
<h3>WIND</h3>
<p><?php echo $weather['current']['wind_kph']; ?> km/h</p>
</div>

<div class="box">
<h3>LOCAL TIME</h3>
<p><?php echo $weather['location']['localtime']; ?></p>
</div>

<div class="box">
<h3>SUNRISE</h3>
<p>
<?php echo $weather['forecast']['forecastday'][0]['astro']['sunrise']; ?>
</p>
</div>

<div class="box">
<h3>SUNSET</h3>
<p>
<?php echo $weather['forecast']['forecastday'][0]['astro']['sunset']; ?>
</p>
</div>

</div>

<div class="score">
<?php echo $score; ?>/10
</div>

<div class="advice">
<?php echo $advice; ?>
</div>

<div class="mood">

<h2 class="mood-title">Travel Mood:</h2>

<h3><?php echo $mood; ?></h3>

</div>

<div class="essentials">

<h2>Travel Essentials</h2>

<button onclick="openEssentials()">
View Essentials
</button>

</div>

<script>

function openEssentials()
{
    const city =
    "<?php echo $weather['location']['name'] ?? ''; ?>";

    window.location.href =
    "essentials.html?city=" +
    encodeURIComponent(city);
}

</script>

<h2 class="forecast-title">
📅 3-Day Forecast
</h2>

<div class="info">

<?php

foreach($weather['forecast']['forecastday'] as $day)
{
?>

<div class="box">

<h3>
<?php echo $day['date']; ?>
</h3>

<p>
🌡 <?php echo $day['day']['avgtemp_c']; ?>°C
</p>

<p>
<?php echo $day['day']['condition']['text']; ?>
</p>

</div>

<?php
}
?>

</div>

</div>

<?php } ?>

</div>

</body>

</html>