<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Generate CV ATS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

        body {
            font-family: "Inter", sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 0;
        }

        /* Container utama */
        .cv-container {
            width: 100%;
            max-width: 800px;
            /* ganti dari 4xl → px */
            margin: 20px auto;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            padding: 24px;
        }

        /* Mode cetak/pdf */
        .pdf-mode {
            width: 210mm;
            min-height: 297mm;
            /* padding: 20mm; */
            margin: 0 auto;
            box-shadow: none;
            border-radius: 0;
            background: white;
        }

        /* Heading dan section */
        .section-title {
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 6px;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .divider {
            height: 1.5px;
            background-color: #4B5563;
            margin: 6px 0 12px 0;
        }

        /* List rapi */
        /* ul {
            list-style-type: disc;
            margin: 4px 0 8px 18px;
            padding: 0;
        }

        ul li {
            text-align: justify;
            margin-bottom: 3px;
            line-height: 1.5;
            page-break-inside: avoid;
        } */

        /* Fix spacing */
        .mb-6 {
            margin-bottom: 18px !important;
        }

        .mb-4 {
            margin-bottom: 12px !important;
        }

        .mb-3 {
            margin-bottom: 8px !important;
        }

        .mb-2 {
            margin-bottom: 6px !important;
        }

        /* Grid dalam PDF (supaya gak pecah) */
        .pdf-mode .grid-cols-3 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        /* Print rules */
        @media print {
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            #cv-content {
                width: 210mm;
                min-height: 297mm;
                margin: auto;
            }

            #cv-content,
            #cv-content * {
                visibility: visible;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    @livewire('resume4')
    <!-- Load PDF generation script -->
    <script src="{{ asset('js/cv-pdf.js') }}"></script>
</body>

</html>