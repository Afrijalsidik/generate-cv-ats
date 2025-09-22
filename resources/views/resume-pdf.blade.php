<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Resume - {{ $name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            margin: 10px 0 5px;
        }

        .section {
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <h1>{{ $name }}</h1>
    <p>{{ $email }} | {{ $phone }}</p>

    <div class="section">
        <h2>Ringkasan</h2>
        <p>{{ $summary }}</p>
    </div>

    <div class="section">
        <h2>Pengalaman</h2>
        <ul>
            @foreach($experiences as $exp)
                <li>
                    <strong>{{ $exp['role'] }}</strong> - {{ $exp['company'] }}<br>
                    <small>{{ $exp['description'] }}</small>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>Pendidikan</h2>
        <ul>
            @foreach($educations as $edu)
                <li>{{ $edu['degree'] }} - {{ $edu['school'] }} ({{ $edu['year'] }})</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <h2>Keahlian</h2>
        <ul>
            @foreach($skills as $skill)
                <li>{{ $skill }}</li>
            @endforeach
        </ul>
    </div>
</body>

</html>