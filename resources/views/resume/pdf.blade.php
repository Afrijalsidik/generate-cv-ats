<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .header {
            text-align: center;
        }

        .section {
            margin-top: 12px;
        }

        .title {
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div style="font-size:18px; font-weight:bold;">{{ $form['name'] }}</div>
        <div>{{ $form['email'] }} • {{ $form['phone'] }}</div>
    </div>

    <div class="section">
        <div class="title">Summary</div>
        <div>{{ data_get($ai, 'summary', $form['summary']) }}</div>
    </div>

    <div class="section">
        <div class="title">Experience</div>
        @foreach(data_get($ai, 'experiences', $form['experiences']) as $exp)
            <div style="margin-top:6px;">
                <div style="font-weight:bold;">{{ data_get($exp, 'position') }} — {{ data_get($exp, 'company') }}</div>
                <div>{{ data_get($exp, 'description') }}</div>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div class="title">Education</div>
        @foreach(data_get($ai, 'educations', $form['educations']) as $edu)
            <div>{{ data_get($edu, 'degree') }} — {{ data_get($edu, 'school') }}</div>
        @endforeach
    </div>

    <div class="section">
        <div class="title">Skills</div>
        <div>{{ implode(', ', data_get($ai, 'skills', $form['skills'])) }}</div>
    </div>
</body>

</html>