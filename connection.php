<?php
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "prototype2";

// 1. Initial Connection
$conn = mysqli_connect($serverName, $userName, $password);

// 2. Create Database
$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $dbName";
mysqli_query($conn, $sqlCreateDB);
mysqli_select_db($conn, $dbName);

// 3. Create Table (Updated with all necessary fields and Timestamp)
$sqlCreateTable = "CREATE TABLE IF NOT EXISTS weather (
    city VARCHAR(50) PRIMARY KEY,
    temp FLOAT,
    weather_main VARCHAR(50),
    description VARCHAR(100),
    humidity INT,
    pressure INT,
    wind_speed FLOAT,
    wind_deg INT,
    icon VARCHAR(20),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sqlCreateTable);

// 4. Handle Logic
$cityName = isset($_GET['q']) ? $_GET['q'] : "Manchester";
$apiKey = "8c4fe80da85e18c08ccbc2ffda011139";

// Check if data exists and is less than 2 hours old
$checkData = "SELECT *, (UNIX_TIMESTAMP(NOW()) - UNIX_TIMESTAMP(last_updated)) as seconds_old 
              FROM weather WHERE city = '$cityName'";
$result = mysqli_query($conn, $checkData);
$row = mysqli_fetch_assoc($result);

if (!$row || $row['seconds_old'] > 7200) { 
    // Data not found OR older than 2 hours (7200 seconds)
    $apiUrl = "https://api.openweathermap.org/data/2.5/weather?units=metric&q=$cityName&appid=$apiKey";
    $apiResponse = @file_get_contents($apiUrl);

    if ($apiResponse) {
        $data = json_decode($apiResponse, true);
        
        $city = $data['name'];
        $temp = $data['main']['temp'];
        $main = $data['weather'][0]['main'];
        $desc = $data['weather'][0]['description'];
        $hum = $data['main']['humidity'];
        $pres = $data['main']['pressure'];
        $ws = $data['wind']['speed'];
        $wd = $data['wind']['deg'];
        $icon = $data['weather'][0]['icon'];

        // INSERT or UPDATE existing city data
        $upsertQuery = "INSERT INTO weather (city, temp, weather_main, description, humidity, pressure, wind_speed, wind_deg, icon) 
                        VALUES ('$city', $temp, '$main', '$desc', $hum, $pres, $ws, $wd, '$icon')
                        ON DUPLICATE KEY UPDATE 
                        temp=$temp, weather_main='$main', description='$desc', humidity=$hum, 
                        pressure=$pres, wind_speed=$ws, wind_deg=$wd, icon='$icon', last_updated=NOW()";
        
        mysqli_query($conn, $upsertQuery);

        // Fetch the fresh record to return
        $result = mysqli_query($conn, "SELECT * FROM weather WHERE city = '$city'");
        $row = mysqli_fetch_assoc($result);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "City not found"]);
        exit();
    }
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($row);
?>