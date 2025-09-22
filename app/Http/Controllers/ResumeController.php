<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class ResumeController extends Controller
{
    public function exportPDF()
    {
        $data = [
            'isGenerated' => true,
            'name' => 'AFRIJAL SIDIK',
            'role' => 'JUNIOR WEB DEVELOPER',
            'address' => 'Banyuasin, Palembang Sumsel',
            'email' => 'afrijalsidik404@gmail.com',
            'phone' => '+62 82280512578',
            'summary' => 'Lulusan SMK jurusan Rekayasa Perangkat Lunak (RPL), dengan keahlian dalam pengembangan aplikasi web, pemrograman, pengelolaan basis data dan pengujian perangkat lunak. Berpengalaman dalam berbagai proyek dan berkomitmen untuk memberikan solusi yang efektif dan inovatif.',

            'educations' => [
                [
                    'school' => 'SMKN 3 SEKAYU',
                    'major' => 'Rekayasa Perangkat Lunak',
                    'start_date' => 'Jul 2022',
                    'end_date' => 'Mei 2025',
                    'descriptions' => [
                        'Menguasai dasar-dasar pemrograman, pengembangan aplikasi berbasis web, mobile dan desktop',
                        'Terampil dalam perakitan dan pemeliharaan perangkat keras komputer, pengelolaan jaringan dan manajemen basis data',
                        'Aktif dalam berbagai proyek pengembangan perangkat lunak secara individu maupun tim'
                    ]
                ]
            ],

            'experiences' => [
                [
                    'company' => 'CV. Digital Creative Palembang',
                    'role' => 'Internship, web developer',
                    'start_date' => 'Jul 2024',
                    'end_date' => 'Des 2024',
                    'descriptions' => [
                        'Mengembangan, Merancang dan memelihara Website perusahaan',
                        'Melakukan pengujian dan debugging untuk memastikan fungsionalitas aplikasi berjalan optimal',
                        'Mengelola konten web dan membuat laporan kerja secara rutin'
                    ]
                ]
            ],

            'skills' => [
                'Web Development',
                'Database Mysql',
                'HTML, CSS',
                'PHP',
                'Javascript',
                'Laravel',
                'Responsive Design',
                'Bootstrap'
            ],

            'certificates' => [
                ['title' => 'Pemrograman JavaScript', 'issuer' => 'Dicoding', 'year' => 'Juli 2022'],
                ['title' => 'Responsive Web Design', 'issuer' => 'Freecodecamp', 'year' => 'Maret 2022']
            ],

            'languages' => ['Indonesia', 'English'],
            'hobbies' => ['Programming', 'Music']
        ];

        $pdf = Pdf::loadView('pdf.resume', $data)->setPaper('a4', 'portrait');
        return $pdf->download('resume.pdf');
    }
}
