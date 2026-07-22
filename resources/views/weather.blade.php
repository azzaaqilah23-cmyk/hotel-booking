<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather - LuxStay</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-700">

@php
    $current = $weather['list'][0];
@endphp

<div class="max-w-6xl mx-auto py-12 px-6">

    <div class="bg-white/20 backdrop-blur-lg rounded-3xl shadow-2xl p-8 text-white">

        <div class="flex justify-between items-center">

            <div>
                <h1 class="text-5xl font-bold">
                    {{ $weather['city']['name'] }}
                </h1>

                <p class="text-xl capitalize mt-3">
                    {{ $current['weather'][0]['description'] }}
                </p>
            </div>

            <img
                src="https://openweathermap.org/img/wn/{{ $current['weather'][0]['icon'] }}@4x.png"
                alt="Weather Icon">
        </div>

        <div class="mt-10 grid md:grid-cols-2 gap-8">

            <div>

                <h2 class="text-8xl font-bold">
                    {{ round($current['main']['temp']) }}°C
                </h2>

                <p class="text-2xl mt-3">
                    Feels Like :
                    {{ round($current['main']['feels_like']) }}°C
                </p>

            </div>

            <div class="space-y-4 text-xl">

                <p>💧 Humidity : {{ $current['main']['humidity'] }}%</p>

                <p>🌬 Wind : {{ $current['wind']['speed'] }} m/s</p>

                <p>🌡 Max : {{ round($current['main']['temp_max']) }}°C</p>

                <p>🌡 Min : {{ round($current['main']['temp_min']) }}°C</p>

                <p>☁ Cloud : {{ $current['clouds']['all'] }}%</p>

            </div>

        </div>

    </div>

    <h2 class="text-3xl text-white font-bold mt-12 mb-6">
        Prakiraan Cuaca
    </h2>

    <div class="grid md:grid-cols-5 gap-5">

        @foreach(array_slice($weather['list'], 0, 5) as $forecast)

        <div class="bg-white rounded-2xl shadow-lg p-5 text-center">

            <p class="font-semibold">
                {{ \Carbon\Carbon::parse($forecast['dt_txt'])->format('d M') }}
            </p>

            <p class="text-gray-500 text-sm">
                {{ \Carbon\Carbon::parse($forecast['dt_txt'])->format('H:i') }}
            </p>

            <img
                class="mx-auto"
                src="https://openweathermap.org/img/wn/{{ $forecast['weather'][0]['icon'] }}@2x.png"
                alt="Icon">

            <h3 class="text-2xl font-bold">
                {{ round($forecast['main']['temp']) }}°C
            </h3>

            <p class="capitalize text-gray-600 text-sm">
                {{ $forecast['weather'][0]['description'] }}
            </p>

        </div>

        @endforeach

    </div>

    <div class="text-center mt-10">

        <a href="{{ route('home') }}"
           class="bg-white text-blue-700 px-8 py-3 rounded-full font-bold hover:bg-blue-100 transition">
           Back
        </a>

    </div>

</div>

</body>
</html>