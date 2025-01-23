const apiKey = 'f90c3bf2ec23410fb6a144539251501'; // Replace with your actual API key
const locations = ['Kota Kinabalu', 'Semporna', 'Kundasang'];
const weatherCards = {
    'Kota Kinabalu': document.getElementById('kotakinabalu'),
    'Semporna': document.getElementById('semporna'),
    'Kundasang': document.getElementById('kundasang')
};

function getWeather(location) {
    fetch(`https://api.weatherapi.com/v1/current.json?key=${apiKey}&q=${location}`)
        .then(response => response.json())
        .then(data => {
            const { temp_c, condition, humidity, icon } = data.current;
            const card = weatherCards[location];
            const iconUrl = `https:${icon}`;

            card.querySelector('.weather-icon').src = `https:${icon}`;
            card.querySelector('.temperature').innerText = `${temp_c}°C`;
            card.querySelector('.condition').innerText = condition.text;
            card.querySelector('.humidity').innerText = `Humidity: ${humidity}%`;
        })
        .catch(error => {
            const card = weatherCards[location];
            card.querySelector('.weather-info').innerHTML = '<p>Error fetching weather data</p>';
        });
}

// Fetch weather for all locations
locations.forEach(location => {
    getWeather(location);
});
