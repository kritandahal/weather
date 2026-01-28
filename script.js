const searchBox = document.querySelector(".search input");
const searchBtn = document.querySelector(".search button");

async function checkWeather(city) {
    // Fetch from your local PHP backend instead of OpenWeather directly
    const response = await fetch(`connection.php?q=${city}`);

    if (response.status === 404) {
        document.querySelector(".error").style.display = "block";
    } else {
        const data = await response.json();

        document.querySelector(".city").innerHTML = data.city;
        document.querySelector(".temp").innerHTML = Math.round(data.temp) + "°C";
        document.querySelector(".weather-main").innerHTML = data.weather_main;
        document.querySelector(".weather-second").innerHTML = data.description;
        document.querySelector(".humidity").innerHTML = data.humidity + "%";
        document.querySelector(".pressure").innerHTML = data.pressure + "hPa";
        document.querySelector(".speed").innerHTML = data.wind_speed + " m/s";
        document.querySelector(".direction").innerHTML = data.wind_deg + "°";

        const iconCode = data.icon;
        document.querySelector(".weather-img").src = `https://openweathermap.org/img/wn/${iconCode}@2x.png`;

        // Date Handling
        const localDate = new Date(); 
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.querySelector(".date").innerHTML = localDate.toLocaleDateString("en-US", options);
        
        document.querySelector(".error").style.display = "none";
        document.querySelector(".weather-info").style.display = "block";
    }
}

// Initial call
checkWeather("Manchester");

searchBtn.addEventListener("click", () => {
    const city = searchBox.value.trim();
    if (city) {
        checkWeather(city);
        searchBox.value = ""; 
    }
    else{
        alert("Input city name u dumbo.")
    }
});

searchBox.addEventListener("keypress", (e) => {
    if (e.key === 'Enter') {
        const city = searchBox.value.trim();
        if (city) {
            checkWeather(city);
            searchBox.value = ""; 
        }
        else{
        alert("Input city name u dumbo.")
        }
    }
});