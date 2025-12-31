@extends('components.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 p-6 bg-gray-900 text-white rounded shadow">
  <h1 class="text-2xl mb-4">Search results for "{{ $query }}"</h1>

  @if (!empty($error))
    <p class="text-red-500 mb-4">{{ $error }}</p>
  @endif
  @if (count($cities) === 0)
    <p>No cities found.</p>
  @else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      @foreach ($cities as $city)
        <div class="bg-gray-800 p-4 rounded-lg shadow flex items-center space-x-4">
          <div>
            <h2 class="text-xl font-bold">{{ $city['name'] }}, {{ $city['sys']['country'] }}</h2>
            <p class="text-lg">{{ round($city['main']['temp']) }}°C - {{ ucfirst($city['weather'][0]['description']) }}</p>
            <div class="flex space-x-6 mt-2 text-sm">
              <div>Humidity: {{ $city['main']['humidity'] }}%</div>
              <div>Wind: {{ $city['wind']['speed'] }} m/s</div>
            </div>
          </div>
          <img src="https://openweathermap.org/img/wn/{{ $city['weather'][0]['icon'] }}@2x.png" alt="Weather Icon" class="w-16 h-16" />
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
