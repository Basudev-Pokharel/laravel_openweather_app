<!doctype html>
<html lang="en">

<head>
    <title>Weather APp | Laravel</title>
    <!-- Required meta tags -->
    {{-- @vite('resources/css/style.css') --}}
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>
    <header class='bg-dark text-white p-3 '>
        <h2>Weather App</h2>
    </header>
    <main class="container my-2 d-flex gap-3 border border-2 border-success p-2">
        <form class="d-flex gap-3 align-items-center" method="POST" action="{{ route('weather') }}">
            @csrf
            <input type="text" class="form-control w-auto" name="city" id="formId1"
                placeholder="Enter City Name" />
            <button type="submit" class="btn btn-primary btn-sm">Get Weather</button>
        </form>
        @if (isset($weatherData))
            <div class="card">
                <div class="card-head">
                    <h2>Weather in {{ $city }}</h2>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Head</th>
                                <th>Head</th>
                                <th>Head</th>
                                <th>Head</th>
                                <th>Head</th>
                                <th>Head</th>
                            </tr>
                        </thead>
                        <tbsody>

                            @foreach ($weatherData as $data)
                                <tr>
                                    <td>{{ $data }}</td>
                                </tr>
                            @endforeach
                        </tbsody>
                    </table>
                </div>

            </div>
        @endif

    </main>

    <footer>
        <!-- place footer here -->
    </footer>
</body>

</html>
