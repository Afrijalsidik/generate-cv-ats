<?php

namespace App\Livewire;

use Livewire\Component;

class Resume extends Component
{
    public $name, $role, $address, $email, $phone, $summary;

    public $educations = [];
    public $experiences = [];
    public $skills = [];
    public $certificates = [];
    public $languages = [];
    public $hobbies = [];

    public function mount()
    {
        $this->educations = [
            ['school' => '', 'major' => '', 'year' => '', 'bulanyear' => '', 'descriptions' => []]
        ];
        $this->experiences = [
            ['company' => '', 'role' => '', 'year' => '', 'bulanyear' => '', 'descriptions' => []]
        ];
        $this->skills = [''];
        $this->certificates = [
            ['title' => '', 'issuer' => '', 'year' => '']
        ];
        $this->languages = [''];
        $this->hobbies = [''];
    }

    // Tambah field dinamis
    public function addEducation()
    {
        $this->educations[] = ['school' => '', 'major' => '', 'year' => '', 'bulanyear' => '', 'descriptions' => []];
    }
    public function addExperience()
    {
        $this->experiences[] = ['company' => '', 'role' => '', 'year' => '', 'bulanyear' => '', 'descriptions' => []];
    }
    public function addSkill()
    {
        $this->skills[] = '';
    }
    public function addCertificate()
    {
        $this->certificates[] = ['title' => '', 'issuer' => '', 'year' => ''];
    }
    public function addLanguage()
    {
        $this->languages[] = '';
    }
    public function addHobby()
    {
        $this->hobbies[] = '';
    }

    public function render()
    {
        return view('livewire.resume');
    }
}
