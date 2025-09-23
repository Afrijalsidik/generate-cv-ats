<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CV ATS - {{ $name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

        body {
            font-family: "Inter", sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
        }

        /* Styling dari Tailwind */
        .cv-container {
            max-width: 56rem;
            margin-left: auto;
            margin-right: auto;
            margin-top: 2rem;
            margin-bottom: 2rem;
            background-color: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .header {
            color: #1f2937;
            padding: 1.5rem;
        }

        .header h1 {
            font-size: 1.875rem;
            line-height: 2.25rem;
            font-weight: 700;
        }

        .header h2 {
            font-size: 1.125rem;
            line-height: 1.75rem;
            font-weight: 600;
            margin-top: 0.25rem;
        }

        .contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.75rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .contact-info i {
            margin-right: 0.5rem;
        }

        .main-content {
            padding: 1.5rem;
        }

        .section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            position: relative;
            font-size: 1.25rem;
            line-height: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .section-divider {
            width: 100%;
            height: 2px;
            background-color: #4b5563;
            margin-bottom: 0.5rem;
        }

        .summary-text {
            color: #374151;
        }

        .list-item-container {
            margin-bottom: 1rem;
        }

        .list-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .list-item-header h4 {
            font-size: 1.125rem;
            line-height: 1.75rem;
            font-weight: 600;
        }

        .list-item-header span {
            color: #1f2937;
            font-weight: 500;
        }

        .list-item-meta {
            color: #4b5563;
            font-style: italic;
            margin-bottom: 0.5rem;
        }

        ul {
            list-style-type: disc;
            list-style-position: outside;
            padding-left: 1.25rem;
            color: #374151;
            margin-left: 20px;
            padding-left: 20px;
        }

        ul li {
            text-align: justify;
            margin-bottom: 5px;
        }

        .list-item-bullets li+li {
            margin-top: 0.25rem;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            column-gap: 1.5rem;
        }

        .certificates-list li+li {
            margin-top: 0.5rem;
        }

        .certificate-issuer {
            font-size: 0.875rem;
            line-height: 1.25rem;
            color: #4b5563;
        }

        .other-info-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1rem;
        }

        .other-info-section h4 {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .other-info-list li+li {
            margin-top: 0.25rem;
        }


        /* Styling dari Tailwind */
        .bg-gray-50 {
            background-color: #f9fafb;
        }

        .text-gray-800 {
            color: #1f2937;
        }

        .max-w-4xl {
            max-width: 56rem;
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        .my-8 {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .bg-white {
            background-color: #fff;
        }

        .shadow-md {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .rounded-lg {
            border-radius: 0.5rem;
        }

        .overflow-hidden {
            overflow: hidden;
        }

        .p-6 {
            padding: 1.5rem;
        }

        .text-3xl {
            font-size: 1.875rem;
            line-height: 2.25rem;
        }

        .font-bold {
            font-weight: 700;
        }

        .text-lg {
            font-size: 1.125rem;
            line-height: 1.75rem;
        }

        .font-semibold {
            font-weight: 600;
        }

        .mt-1 {
            margin-top: 0.25rem;
        }

        .mt-3 {
            margin-top: 0.75rem;
        }

        .flex {
            display: flex;
        }

        .flex-wrap {
            flex-wrap: wrap;
        }

        .gap-4 {
            gap: 1rem;
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        .mr-2 {
            margin-right: 0.5rem;
        }

        .text-gray-700 {
            color: #374151;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem;
        }

        .mb-3 {
            margin-bottom: 0.75rem;
        }

        .w-full {
            width: 100%;
        }

        .h-\[2px\] {
            height: 2px;
        }

        .bg-gray-600 {
            background-color: #4b5563;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .justify-between {
            justify-content: space-between;
        }

        .items-start {
            align-items: flex-start;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .font-medium {
            font-weight: 500;
        }

        .italic {
            font-style: italic;
        }

        .list-disc {
            list-style-type: disc;
        }

        .list-outside {
            list-style-position: outside;
        }

        .pl-5 {
            padding-left: 1.25rem;
        }

        .space-y-1> :not([hidden])~ :not([hidden]) {
            margin-top: calc(0.25rem * calc(1 - 0));
            margin-bottom: calc(0.25rem * 0);
        }

        .grid {
            display: grid;
        }

        .grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .gap-x-6 {
            column-gap: 1.5rem;
        }

        .space-y-2> :not([hidden])~ :not([hidden]) {
            margin-top: calc(0.5rem * calc(1 - 0));
            margin-bottom: calc(0.5rem * 0);
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        .gap-4 {
            gap: 1rem;
        }

        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Responsive */
        @media (min-width: 768px) {
            .other-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* PDF specific styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .cv-container {
                max-width: none;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>

<body>
    <div class="cv-container">
        <header class="header">
            <h1>{{ strtoupper($name) }}</h1>
            <h2>{{ strtoupper($role) }}</h2>
            <div class="contact-info">
                <span><i class="fas fa-map-marker-alt mr-2"></i>{{ $address }}</span>
                <span><i class="fas fa-envelope mr-2"></i>{{ $email }}</span>
                <span><i class="fas fa-phone mr-2"></i>{{ $phone }}</span>
            </div>
        </header>

        <main class="main-content">
            <section class="section">
                <h3 class="section-title">RINGKASAN PROFESIONAL</h3>
                <div class="section-divider"></div>
                <p class="summary-text">{{ $summary }}</p>
            </section>

            @if(!empty($educations))
                <section class="section">
                    <h3 class="section-title">PENDIDIKAN</h3>
                    <div class="section-divider"></div>

                    @foreach($educations as $education)
                        @if(!empty(trim($education['school'])))
                            <div class="list-item-container">
                                <div class="list-item-header">
                                    <h4>{{ $education['school'] }}</h4>
                                    <span>{{ $education['start_date'] }} - {{ $education['end_date'] }}</span>
                                </div>
                                @if(!empty(trim($education['major'])))
                                    <p class="list-item-meta">{{ $education['major'] }}</p>
                                @endif

                                @if(!empty($education['descriptions']))
                                    <ul class="list-item-bullets">
                                        @foreach($education['descriptions'] as $description)
                                            @if(!empty(trim($description)))
                                                <li>{{ $description }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </section>
            @endif

            @if(!empty($experiences))
                <section class="section">
                    <h3 class="section-title">PENGALAMAN KERJA</h3>
                    <div class="section-divider"></div>

                    @foreach($experiences as $experience)
                        @if(!empty(trim($experience['role'])) || !empty(trim($experience['company'])))
                            <div class="list-item-container">
                                <div class="list-item-header">
                                    <h4>{{ $experience['role'] }}</h4>
                                    <span>{{ $experience['start_date'] }} - {{ $experience['end_date'] }}</span>
                                </div>
                                @if(!empty(trim($experience['company'])))
                                    <p class="list-item-meta">{{ $experience['company'] }}</p>
                                @endif

                                @if(!empty($experience['descriptions']))
                                    <ul class="list-item-bullets">
                                        @foreach($experience['descriptions'] as $description)
                                            @if(!empty(trim($description)))
                                                <li>{{ $description }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </section>
            @endif

            @if(!empty($skills))
                <section class="section">
                    <h3 class="section-title">KETERAMPILAN</h3>
                    <div class="section-divider"></div>
                    <ul class="skills-grid">
                        @foreach($skills as $skill)
                            @if(!empty(trim($skill)))
                                <li>{{ $skill }}</li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            @endif

            @if(!empty($certificates))
                <section class="section">
                    <h3 class="section-title">SERTIFIKASI</h3>
                    <div class="section-divider"></div>
                    <ul class="certificates-list">
                        @foreach($certificates as $certificate)
                            @if(!empty(trim($certificate['title'])))
                                <li>
                                    <div>
                                        <p class="font-medium">{{ $certificate['title'] }}</p>
                                        <p class="certificate-issuer">
                                            {{ $certificate['issuer'] }}@if(!empty($certificate['year'])),
                                            {{ $certificate['year'] }}@endif
                                        </p>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            @endif

            @if((!empty($languages) && count(array_filter($languages, 'trim')) > 0) || (!empty($hobbies) && count(array_filter($hobbies, 'trim')) > 0))
                <section>
                    <h3 class="section-title">INFORMASI LAINNYA</h3>
                    <div class="section-divider"></div>
                    <div class="other-info-grid">
                        @if(!empty($languages) && count(array_filter($languages, 'trim')) > 0)
                            <div class="other-info-section">
                                <h4>Bahasa</h4>
                                <ul class="other-info-list">
                                    @foreach($languages as $language)
                                        @if(!empty(trim($language)))
                                            <li>{{ $language }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($hobbies) && count(array_filter($hobbies, 'trim')) > 0)
                            <div class="other-info-section">
                                <h4>Hobi</h4>
                                <ul class="other-info-list">
                                    @foreach($hobbies as $hobby)
                                        @if(!empty(trim($hobby)))
                                            <li>{{ $hobby }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </main>
    </div>
</body>

</html>