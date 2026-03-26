const container = document.querySelector('.container');
const search = document.querySelector('.search-box button');
const weatherBox = document.querySelector('.weather-box');
const weatherDetails = document.querySelector('.weather-details');
const error404 = document.querySelector('.not-found');

search.addEventListener('click', () => {
    const APIKey = 'fae14a03170e92a9eb5d59b7ae40b967';
    
    const city = document.querySelector('.search-box input').value;
    console.log(city);
    
    if(city === '')
        return;

    fetch(`https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${APIKey}&units=metric`)
    .then(response => response.json())
    .then(json => {
        console.log(json);
        if(json.cod === '404'){
            container.style.height = '500px';
            weatherBox.style.display = 'none';
            weatherDetails.style.display = 'none';
            error404.style.display = 'block';
            error404.classList.add('fadeIn');
            return;
        }
        // console.log(json.weather[0]);

        error404.style.display = 'none';
        error404.classList.remove('fadeIn');

        const locationName = document.querySelector('.weather-box .locationName');
        const image = document.querySelector('.weather-box img');
        const temrature = document.querySelector('.weather-box .temperature');
        const description = document.querySelector('.weather-box .description');
        const humidity = document.querySelector('.weather-details .humidity span');
        const wind = document.querySelector('.weather-details .wind span');
        // console.log(image);
        // console.log(temrature);
        // console.log(description);
        // console.log(humidity);
        // console.log(wind);

        console.log(json.weather[0].main);
        switch(json.weather[0].main){
            
            case 'Clear':
                image.src = '/Images/clear.png';
                break;
            case 'Rain':
                image.src = '/Images/rain.png';
                break;
            case 'Snow':
                image.src = '/Images/snow.png';
                break;
            case 'Clouds':
                image.src = 'Images/clouds.png';
                break;
            case 'Haze':
                image.src = '/Images/haze.png';
                break;
            default:
                image.src = '';
        }

        locationName.innerHTML = `${json.name}`;
        temrature.innerHTML = `${Math.round(json.main.temp)}<span>°C</span>`;
        description.innerHTML = `${json.weather[0].main}`;
        humidity.innerHTML = `${json.main.humidity}`;
        wind.innerHTML = `${Math.round(json.wind.speed)}km/h`;

        weatherBox.style.display = 'block';
        weatherDetails.style.display = 'flex';
        weatherBox.classList.add('fadeIn');
        weatherDetails.classList.add('fadeIn');
        container.style.height = '590px';

    });
});