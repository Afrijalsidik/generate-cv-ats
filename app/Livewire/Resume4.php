<?php

namespace App\Livewire;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

class Resume4 extends Component
{
    public $name, $role, $address, $email, $phone, $summary;
    public $educations = [];
    public $experiences = [];
    public $skills = [];
    public $certificates = [];
    public $languages = [];
    public $hobbies = [];
    public $isGenerated = false;
    public $pdfReady = false;

    public function mount()
    {
        // Inisialisasi data default
        $this->name = 'AFRIJAL SIDIK';
        $this->role = 'JUNIOR WEB DEVELOPER';
        $this->address = 'Banyuasin, Palembang Sumsel';
        $this->email = 'afrijalsidik404@gmail.com';
        $this->phone = '+62 82280512578';
        $this->summary = 'Lulusan SMK jurusan Rekayasa Perangkat Lunak (RPL), dengan keahlian dalam pengembangan aplikasi web, pemrograman, pengelolaan basis data dan pengujian perangkat lunak. Berpengalaman dalam berbagai proyek dan berkomitmen untuk memberikan solusi yang efektif dan inovatif.';

        $this->educations = [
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
        ];

        $this->experiences = [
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
        ];

        $this->skills = ['Web Development', 'Database Mysql', 'HTML, CSS', 'PHP', 'Javascript', 'Laravel', 'Responsive Design', 'Bootstrap'];

        $this->certificates = [
            ['title' => 'Pemrograman JavaScript', 'issuer' => 'Dicoding', 'year' => 'Juli 2022'],
            ['title' => 'Responsive Web Design', 'issuer' => 'Freecodecamp', 'year' => 'Maret 2022']
        ];

        $this->languages = ['Indonesia', 'English'];
        $this->hobbies = ['Programming', 'Music'];
    }

    public function generateCV()
    {
        $this->isGenerated = true;
        $this->pdfReady = true;
        session()->flash('message', 'CV berhasil digenerate!');
    }

    public function downloadPDF()
    {
        $data = [
            'name' => $this->name,
            'role' => $this->role,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'summary' => $this->summary,
            'educations' => $this->educations,
            'experiences' => $this->experiences,
            'skills' => $this->skills,
            'certificates' => $this->certificates,
            'languages' => $this->languages,
            'hobbies' => $this->hobbies,
        ];
        // Di controller, tambahkan options ini
        $pdf = Pdf::loadView('pdf.cv-template', $data);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'Inter',
            'isRemoteEnabled' => true, // untuk Google Fonts
            'chroot' => public_path(), // jika perlu akses file lokal
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'cv-ats.pdf');
    }

    // Tambah field dinamis
    public function addEducation()
    {
        $this->educations[] = [
            'school' => '',
            'major' => '',
            'start_date' => '',
            'end_date' => '',
            'descriptions' => ['']
        ];
    }

    public function removeEducation($index)
    {
        unset($this->educations[$index]);
        $this->educations = array_values($this->educations);
    }

    public function addEducationDescription($index)
    {
        $this->educations[$index]['descriptions'][] = '';
    }

    public function removeEducationDescription($eduIndex, $descIndex)
    {
        unset($this->educations[$eduIndex]['descriptions'][$descIndex]);
        $this->educations[$eduIndex]['descriptions'] = array_values($this->educations[$eduIndex]['descriptions']);
    }

    public function addExperience()
    {
        $this->experiences[] = [
            'company' => '',
            'role' => '',
            'start_date' => '',
            'end_date' => '',
            'descriptions' => ['']
        ];
    }

    public function removeExperience($index)
    {
        unset($this->experiences[$index]);
        $this->experiences = array_values($this->experiences);
    }

    public function addExperienceDescription($index)
    {
        $this->experiences[$index]['descriptions'][] = '';
    }

    public function removeExperienceDescription($expIndex, $descIndex)
    {
        unset($this->experiences[$expIndex]['descriptions'][$descIndex]);
        $this->experiences[$expIndex]['descriptions'] = array_values($this->experiences[$expIndex]['descriptions']);
    }

    public function addSkill()
    {
        $this->skills[] = '';
    }

    public function removeSkill($index)
    {
        unset($this->skills[$index]);
        $this->skills = array_values($this->skills);
    }

    public function addCertificate()
    {
        $this->certificates[] = ['title' => '', 'issuer' => '', 'year' => ''];
    }

    public function removeCertificate($index)
    {
        unset($this->certificates[$index]);
        $this->certificates = array_values($this->certificates);
    }

    public function addLanguage()
    {
        $this->languages[] = '';
    }

    public function removeLanguage($index)
    {
        unset($this->languages[$index]);
        $this->languages = array_values($this->languages);
    }

    public function addHobby()
    {
        $this->hobbies[] = '';
    }

    public function removeHobby($index)
    {
        unset($this->hobbies[$index]);
        $this->hobbies = array_values($this->hobbies);
    }

    public function render()
    {
        return view('livewire.resume4');
    }
}