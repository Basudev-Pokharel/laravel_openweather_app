<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <title>Document</title>
</head>

<body>
    <div>

        <div>

            <h1>Weather App</h1>

            <label class="label" for="city">Enter city name</label>

            <form method="POST" action="{{ route('weather') }}">
                @csrf
                <input type="text" name="city" class="input" placeholder="e.g., London" id="city"
                    autocomplete="off" />
                <button type="submit" class="btn btn-default">Get Weather</button>

            </form>
        </div>


        @if (isset($error))
            <div class="alert" style="color: var(--accent-1); margin-top: 1em;">
                {{ $error }}
            </div>
        @elseif (!empty($weatherData))
            <h2>Weather in {{ $weatherData['name'] }}</h2>
            <table class='table'>
                <thead>
                    <tr>
                        <th>Attribute</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>Temperature</td>
                        <td>{{ $weatherData['main']['temp'] }}°C</td>
                    </tr>
                    <tr>
                        <td>Weather</td>
                        <td>{{ $weatherData['weather'][0]['main'] }}</td>
                    </tr>
                    <tr>
                        <td>Humidity</td>
                        <td>{{ $weatherData['main']['humidity'] }}45%</td>
                    </tr>
                    <tr>
                        <td>Wind Speed</td>
                        <td>{{ $weatherData['wind']['speed'] }} m/s</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>
</body>

</html>
