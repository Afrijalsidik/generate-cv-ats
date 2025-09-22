<?php

namespace App\Livewire;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ResumeForm extends Component
{
    public $name, $email, $phone, $summary;
    public $experiences = [];
    public $educations = [];
    public $skills = [];

    public function addExperience()
    {
        $this->experiences[] = ['company' => '', 'role' => '', 'description' => ''];
    }

    public function addEducation()
    {
        $this->educations[] = ['school' => '', 'degree' => '', 'year' => ''];
    }

    public function addSkill()
    {
        $this->skills[] = '';
    }


    public function exportPDF()
    {
        $pdf = Pdf::loadView('resume-pdf', [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'summary' => $this->summary,
            'experiences' => $this->experiences,
            'educations' => $this->educations,
            'skills' => $this->skills,
        ]);

        return response()->streamDownload(
            fn() => print ($pdf->output()),
            'resume.pdf'
        );
    }


    public function render()
    {
        return view('livewire.resume-form');
    }
}
