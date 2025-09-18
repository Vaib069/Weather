function getWeather() {
  const city = document.getElementById("city").value;
  if (!city) {
    alert("Please enter a city name");
    return;
  }

  fetch(`weather.php?city=${city}`)
    .then(response => response.json())
    .then(data => {
      if (data.cod && data.cod !== 200) {
        // Show API error messages (like invalid key, city not found)
        document.getElementById("weatherResult").innerHTML = `
          <p style="color:red;">Error: ${data.message}</p>
        `;
        return;
      }

      // Display weather info
      document.getElementById("weatherResult").innerHTML = `
  <h3>${data.name}, ${data.sys.country}</h3>
  <div>
    <img src="https://openweathermap.org/img/wn/${data.weather[0].icon}@4x.png" alt="Weather icon">
  </div>
  <p class="temp">${data.main.temp}°C</p>
  <p>${data.weather[0].description}</p>
  <p>Humidity: ${data.main.humidity}%</p>
  <p>Wind: ${data.wind.speed} m/s</p>
`;


    })
    .catch(error => {
      document.getElementById("weatherResult").innerHTML = `
        <p style="color:red;">Fetch error: ${error}</p>
      `;
    });
}
