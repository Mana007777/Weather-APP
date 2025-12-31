@props(['weather', 'error' => null])

<div class="max-w-screen-xl mx-auto p-5 sm:p-10 md:p-16">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        @php
          $locationName = $weather['name'] ?? 'My Location';
        @endphp

        
        <div class="md:col-span-1 bg-gray-900 rounded-2xl shadow-lg p-8 text-white flex flex-col items-center justify-center min-h-[30rem]">
            <h2 id="weather-location" class="text-3xl font-extrabold mb-8 tracking-wider">Weather in {{ $locationName }}</h2>

            @if($error)
                <p class="text-red-500 text-center font-semibold">{{ $error }}</p>
            @elseif($weather && isset($weather['weather'][0]['icon']))
                @php
                    $iconCode = $weather['weather'][0]['icon'];
                @endphp

                <!-- Weather Icon -->
                <img src="https://openweathermap.org/img/wn/{{ $iconCode }}@4x.png" alt="Weather Icon" class="w-40 h-40 mb-6" />

                <p id="weather-temp" class="text-6xl font-extrabold mb-3">{{ round($weather['main']['temp']) }}°C</p>
                <p id="weather-description" class="capitalize text-2xl font-semibold mb-6">{{ $weather['weather'][0]['description'] }}</p>

                <div class="flex space-x-10 text-lg font-medium">
                    <div>
                        <span class="font-bold">Humidity:</span>
                        <span id="weather-humidity">{{ $weather['main']['humidity'] }}%</span>
                    </div>
                    <div>
                        <span class="font-bold">Wind:</span>
                        <span id="weather-wind">{{ $weather['wind']['speed'] }} m/s</span>
                    </div>
                </div>
            @else
                <p class="text-center font-semibold">No weather data available.</p>
            @endif
        </div>

        <!-- RIGHT SIDE: 3 Horizontal Boxes -->
        <div class="md:col-span-3 flex flex-col space-y-6">
            <div class="w-full h-40 bg-gray-900 rounded-xl flex items-center justify-center text-white shadow-lg">
                <p class="text-xl font-semibold">Horizontal Box 1</p>
            </div>
            <div class="w-full h-40 bg-gray-900 rounded-xl flex items-center justify-center text-white shadow-lg">
                <p class="text-xl font-semibold">Horizontal Box 2</p>
            </div>
            <div class="w-full h-40 bg-gray-900 rounded-xl flex items-center justify-center text-white shadow-lg">
                <p class="text-xl font-semibold">Horizontal Box 3</p>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(success, error);
        } else {
            alert("Geolocation is not supported by your browser.");
        }

        function success(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            fetch(`https://api.openweathermap.org/data/2.5/weather?lat=${latitude}&lon=${longitude}&appid=8dcb979bd47b969fd73be8ad3919c4c9&units=metric`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById("weather-location").textContent = ` Weather in ${data.name}`;
                    document.getElementById("weather-temp").textContent = `${Math.round(data.main.temp)}°C`;
                    document.getElementById("weather-description").textContent = data.weather[0].description;
                    document.getElementById("weather-humidity").textContent = `${data.main.humidity}%`;
                    document.getElementById("weather-wind").textContent = `${data.wind.speed} m/s`;
                })
                .catch(() => {
                    alert('Failed to fetch weather data.');
                });
        }

        function error() {
            alert("Unable to retrieve your location.");
        }
    });
</script>
