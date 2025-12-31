<div class="text-2xl font-bold hover:text-blue-400 transition">
  Related Cities
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6" id="dynamic-cities">
  
</div>

<script>
  
  const citiesByCountry = {
       "Iraq": ["Erbil", "Sulaymaniyah", "Duhok", "Halabja"],
    "United Kingdom": ["London", "Manchester", "Birmingham", "Leeds"],
    "USA": ["New York", "Los Angeles", "Chicago", "Houston"],
    "Canada": ["Toronto", "Montreal", "Vancouver", "Calgary"],
    "Australia": ["Sydney", "Melbourne", "Brisbane", "Perth"],
    "Germany": ["Berlin", "Hamburg", "Munich", "Cologne"],
    "France": ["Paris", "Marseille", "Lyon", "Toulouse"],
    "India": ["Mumbai", "Delhi", "Bangalore", "Hyderabad"],
    "Japan": ["Tokyo", "Osaka", "Nagoya", "Sapporo"],
    "Brazil": ["São Paulo", "Rio de Janeiro", "Brasília", "Salvador"],
    "South Africa": ["Johannesburg", "Cape Town", "Durban", "Pretoria"],
    "Mexico": ["Mexico City", "Guadalajara", "Monterrey", "Puebla"],
    "Russia": ["Moscow", "Saint Petersburg", "Novosibirsk", "Yekaterinburg"],
    "Italy": ["Rome", "Milan", "Naples", "Turin"],
    "Spain": ["Madrid", "Barcelona", "Valencia", "Seville"],
    "Netherlands": ["Amsterdam", "Rotterdam", "The Hague", "Utrecht"],
    "South Korea": ["Seoul", "Busan", "Incheon", "Daegu"],
    "Turkey": ["Istanbul", "Ankara", "Izmir", "Bursa"],
    "Saudi Arabia": ["Riyadh", "Jeddah", "Mecca", "Medina"],
    "Argentina": ["Buenos Aires", "Córdoba", "Rosario", "Mendoza"],
    "Egypt": ["Cairo", "Alexandria", "Giza", "Suez"],
    "Poland": ["Warsaw", "Kraków", "Łódź", "Wrocław"],
    "Sweden": ["Stockholm", "Gothenburg", "Malmö", "Uppsala"],
    "Norway": ["Oslo", "Bergen", "Trondheim", "Stavanger"],
    "Finland": ["Helsinki", "Espoo", "Tampere", "Vantaa"],
    "Belgium": ["Brussels", "Antwerp", "Ghent", "Charleroi"],
    "Portugal": ["Lisbon", "Porto", "Vila Nova de Gaia", "Amadora"],
    "Greece": ["Athens", "Thessaloniki", "Patras", "Heraklion"],
    "New Zealand": ["Auckland", "Wellington", "Christchurch", "Hamilton"],
    "Chile": ["Santiago", "Valparaíso", "Concepción", "La Serena"],
    "Colombia": ["Bogotá", "Medellín", "Cali", "Barranquilla"],
    "Thailand": ["Bangkok", "Chiang Mai", "Phuket", "Pattaya"],
    "Indonesia": ["Jakarta", "Surabaya", "Bandung", "Medan"],
    "Vietnam": ["Hanoi", "Ho Chi Minh City", "Da Nang", "Hai Phong"],
    "Philippines": ["Manila", "Cebu City", "Davao City", "Quezon City"],
    "Malaysia": ["Kuala Lumpur", "George Town", "Johor Bahru", "Ipoh"],
    "UAE": ["Dubai", "Abu Dhabi", "Sharjah", "Al Ain"],
    "Iran": ["Tehran", "Mashhad", "Isfahan", "Karaj"],
    "Pakistan": ["Karachi", "Lahore", "Faisalabad", "Rawalpindi"],
    "Bangladesh": ["Dhaka", "Chittagong", "Khulna", "Rajshahi"],
    "Iceland": ["Reykjavik", "Kópavogur", "Hafnarfjörður", "Akureyri"],
    "Czech Republic": ["Prague", "Brno", "Ostrava", "Plzen"],
    "Hungary": ["Budapest", "Debrecen", "Szeged", "Miskolc"],
    "Romania": ["Bucharest", "Cluj-Napoca", "Timișoara", "Iași"],
    "Austria": ["Vienna", "Graz", "Linz", "Salzburg"],
    "Switzerland": ["Zurich", "Geneva", "Basel", "Bern"],
    "Denmark": ["Copenhagen", "Aarhus", "Odense", "Aalborg"],
    "Ireland": ["Dublin", "Cork", "Limerick", "Galway"],
    "Lithuania": ["Vilnius", "Kaunas", "Klaipėda", "Šiauliai"],
    "Latvia": ["Riga", "Daugavpils", "Liepāja", "Jelgava"],
    "Estonia": ["Tallinn", "Tartu", "Narva", "Pärnu"]
  };

  
  fetch('https://ipapi.co/json/')
    .then(res => res.json())
    .then(data => {
      const userCountry = data.country_name;
      console.log("User's country:", userCountry);
      showCitiesWeather(userCountry);
    })
    .catch(() => {
      console.error("Failed to get user country");
    });

 
  function getWeatherIcon(main, iconCode) {
    const isNight = iconCode.endsWith('n');

    switch (main) {
      case "Clear":
        if (isNight) {
          // Moon icon (night)
          return `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-yellow-300 mb-4" viewBox="0 0 64 64" fill="currentColor">
              <path d="M32 2a14 14 0 0014 14 14 14 0 01-14 14 14 14 0 010-28z"/>
            </svg>
          `;
        } else {
          // Sun icon (day)
          return `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-yellow-400 mb-4" viewBox="0 0 64 64" fill="currentColor">
              <circle cx="32" cy="32" r="14"/>
              <g stroke="currentColor" stroke-width="4" stroke-linecap="round">
                <line x1="32" y1="2" x2="32" y2="14"/>
                <line x1="32" y1="50" x2="32" y2="62"/>
                <line x1="2" y1="32" x2="14" y2="32"/>
                <line x1="50" y1="32" x2="62" y2="32"/>
                <line x1="12" y1="12" x2="20" y2="20"/>
                <line x1="44" y1="44" x2="52" y2="52"/>
                <line x1="12" y1="52" x2="20" y2="44"/>
                <line x1="44" y1="20" x2="52" y2="12"/>
              </g>
            </svg>
          `;
        }

      case "Clouds":
        return `
          <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-gray-400 mb-4" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 40a8 8 0 0115-4h10a6 6 0 010 12H18a8 8 0 01-2-8z" fill="currentColor" />
            <circle cx="32" cy="40" r="10" fill="currentColor" />
            <ellipse cx="42" cy="44" rx="14" ry="8" fill="currentColor" />
          </svg>
        `;

      case "Rain":
      case "Drizzle":
        return `
          <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-blue-500 mb-4" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 40a12 12 0 0114-19.8 10 10 0 0119 3.8 8 8 0 01-7 12H20z" fill="currentColor" />
            <line x1="25" y1="52" x2="25" y2="62" />
            <line x1="35" y1="52" x2="35" y2="62" />
            <line x1="45" y1="52" x2="45" y2="62" />
          </svg>
        `;

      case "Snow":
        return `
          <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-blue-200 mb-4" fill="none" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2">
            <circle cx="32" cy="32" r="10" />
            <line x1="32" y1="12" x2="32" y2="52" />
            <line x1="12" y1="32" x2="52" y2="32" />
            <line x1="20" y1="20" x2="44" y2="44" />
            <line x1="20" y1="44" x2="44" y2="20" />
          </svg>
        `;

      default:
        return `<p class="text-4xl font-bold">?</p>`;
    }
  }

  function showCitiesWeather(country) {
    const cities = citiesByCountry[country] || [];
    const container = document.getElementById('dynamic-cities');
    container.innerHTML = '';  

    const apiKey = '8dcb979bd47b969fd73be8ad3919c4c9';

    cities.forEach(city => {
      const url = `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&appid=${apiKey}`;

      fetch(url)
        .then(res => res.json())
        .then(data => {
          const card = document.createElement('div');
          card.className = 'bg-gray-900 text-white p-6 rounded-2xl shadow-lg flex flex-col items-center justify-center min-h-[20rem]';

          card.innerHTML = `
            <h3 class="text-3xl font-extrabold mb-6 tracking-wider">${data.name}</h3>
            ${getWeatherIcon(data.weather[0].main, data.weather[0].icon)}
            <p class="text-5xl font-extrabold mb-3">${Math.round(data.main.temp)}°C</p>
            <p class="capitalize text-2xl font-semibold mb-6">${data.weather[0].description}</p>
            <div class="flex space-x-8 text-lg font-medium">
              <div><span class="font-bold">Humidity:</span> ${data.main.humidity}%</div>
              <div><span class="font-bold">Wind:</span> ${data.wind.speed} m/s</div>
            </div>
          `;

          container.appendChild(card);
        })
        .catch(() => {
          console.error(`Failed to get weather for ${city}`);
        });
    });
  }
</script>
