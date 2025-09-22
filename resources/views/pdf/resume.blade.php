<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Resume - {{ $name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .cv-container {
            width: 100%;
            max-width: 794px;
            /* A4 width */
            padding: 32px;
            margin: 0 auto;
            background: #fff;
        }

        header {
            border-bottom: 2px solid #4B5563;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 24px;
            margin: 0;
            font-weight: bold;
        }

        h2 {
            font-size: 16px;
            margin: 2px 0 8px;
            font-weight: bold;
        }

        h3 {
            font-size: 14px;
            margin: 16px 0 8px;
            font-weight: bold;
        }

        h4 {
            font-size: 13px;
            margin: 0 0 4px;
            font-weight: bold;
        }

        p {
            margin: 4px 0;
            text-align: justify;
        }

        ul {
            margin: 4px 0 8px 20px;
            padding: 0;
        }

        li {
            margin-bottom: 3px;
        }

        .divider {
            height: 2px;
            background: #4B5563;
            margin: 6px 0 12px;
        }

        .section {
            margin-bottom: 18px;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .italic {
            font-style: italic;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="cv-container">
        <!-- Header -->
        <header>
            <h1>{{ $name }}</h1>
            <h2>{{ $role }}</h2>
            <p>{{ $address }} | {{ $email }} | {{ $phone }}</p>
        </header>

        <main>
            <!-- Ringkasan -->
            <section class="section">
                <h3>RINGKASAN PROFESIONAL</h3>
                <div class="divider"></div>
                <p>{{ $summary }}</p>
            </section>

            <!-- Pendidikan -->
            <section class="section">
                <h3>PENDIDIKAN</h3>
                <div class="divider"></div>
                @foreach($educations as $edu)
                    <div style="margin-bottom: 10px;">
                        <div class="flex-between">
                            <h4>{{ $edu['school'] }}</h4>
                            <span>{{ $edu['start_date'] }} - {{ $edu['end_date'] }}</span>
                        </div>
                        <p class="italic">{{ $edu['major'] }}</p>
                        @if(!empty($edu['descriptions']))
                            <ul>
                                @foreach($edu['descriptions'] as $desc)
                                    @if(!empty(trim($desc)))
                                        <li>{{ $desc }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </section>

            <!-- Pengalaman Kerja -->
            <section class="section">
                <h3>PENGALAMAN KERJA</h3>
                <div class="divider"></div>
                @foreach($experiences as $exp)
                    <div style="margin-bottom: 10px;">
                        <div class="flex-between">
                            <h4>{{ $exp['role'] }}</h4>
                            <span>{{ $exp['start_date'] }} - {{ $exp['end_date'] }}</span>
                        </div>
                        <p class="italic">{{ $exp['company'] }}</p>
                        @if(!empty($exp['descriptions']))
                            <ul>
                                @foreach($exp['descriptions'] as $desc)
                                    @if(!empty(trim($desc)))
                                        <li>{{ $desc }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </section>

            <!-- Keterampilan -->
            <section class="section">
                <h3>KETERAMPILAN</h3>
                <div class="divider"></div>
                <ul>
                    @foreach($skills as $skill)
                        @if(!empty(trim($skill)))
                            <li>{{ $skill }}</li>
                        @endif
                    @endforeach
                </ul>
            </section>

            <!-- Sertifikasi -->
            <section class="section">
                <h3>SERTIFIKASI</h3>
                <div class="divider"></div>
                <ul>
                    @foreach($certificates as $cert)
                        @if(!empty(trim($cert['title'])))
                            <li>
                                <strong>{{ $cert['title'] }}</strong> - {{ $cert['issuer'] }}, {{ $cert['year'] }}
                            </li>
                        @endif
                    @endforeach
                </ul>
            </section>

            <!-- Informasi Lainnya -->
            <section class="section">
                <h3>INFORMASI LAINNYA</h3>
                <div class="divider"></div>
                <div style="display: flex; justify-content: space-between;">
                    <div style="width: 45%;">
                        <h4>Bahasa</h4>
                        <ul>
                            @foreach($languages as $lang)
                                @if(!empty(trim($lang)))
                                    <li>{{ $lang }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <div style="width: 45%;">
                        <h4>Hobi</h4>
                        <ul>
                            @foreach($hobbies as $hobby)
                                @if(!empty(trim($hobby)))
                                    <li>{{ $hobby }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>

</html>