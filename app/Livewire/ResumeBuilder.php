<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use App\Services\AiService;

class ResumeBuilder extends Component
{
    public $form = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'address' => '',
        'summary' => '',
        'educations' => [
            ['school' => '', 'degree' => '', 'start_year' => '', 'end_year' => '']
        ],
        'experiences' => [
            ['company' => '', 'position' => '', 'description' => '', 'start_year' => '', 'end_year' => '']
        ],
        'skills' => [''],
    ];

    public $aiResult = null; // hasil dari AI (polished)
    public $loading = false;

    public function mount()
    {
        // load dari session sementara jika ada
        $this->form = session('resume.form', $this->form);
        $this->aiResult = session('resume.ai_result', null);
    }

    public function updated($name, $value)
    {
        // simpan tiap update ke session agar data tidak hilang
        session(['resume.form' => $this->form]);
    }

    protected function aiRateKey()
    {
        return 'ai|' . request()->ip();
    }

    public function generateWithAI()
    {
        // limit abuse: 10 request / 60 detik per IP (sesuaikan)
        $key = $this->aiRateKey();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->addError('ai', 'Terlalu banyak permintaan, tunggu sebentar.');
            return;
        }
        RateLimiter::hit($key, 60);

        $this->loading = true;
        try {
            $polished = AiService::polishResume($this->form);
            $this->aiResult = $polished;
            // simpan ke session
            session(['resume.ai_result' => $polished, 'resume.form' => $this->form]);
            $this->dispatchBrowserEvent('ai-done');
        } catch (\Exception $e) {
            $this->addError('ai', "AI error: " . $e->getMessage());
        } finally {
            $this->loading = false;
        }
    }

    /**
     * revise a specific field (contoh path: experiences.0.description)
     */
    public function reviseField($path, $newText)
    {
        $key = $this->aiRateKey();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->addError('ai', 'Terlalu banyak permintaan, tunggu sebentar.');
            return;
        }
        RateLimiter::hit($key, 60);

        $this->loading = true;
        try {
            $updated = AiService::refineField($this->form, $path, $newText, $this->aiResult);
            // jika AI mengembalikan text refined, set di form
            if (isset($updated['updated_text'])) {
                data_set($this->form, $path, $updated['updated_text']);
            } else {
                // fallback: set direct
                data_set($this->form, $path, $newText);
            }
            session(['resume.form' => $this->form]);
        } catch (\Exception $e) {
            $this->addError('ai', "AI error: " . $e->getMessage());
        } finally {
            $this->loading = false;
        }
    }

    public function requestImageDownload()
    {
        // event akan ditangkap oleh JS di halaman untuk capture via html2canvas
        $this->emit('captureImage');
    }

    public function downloadPdf()
    {
        // simpan state di session, lalu redirect ke route yang nge-generate PDF
        session(['resume.form' => $this->form, 'resume.ai_result' => $this->aiResult]);
        return redirect()->route('download.pdf');
    }

    public function addEducation()
    {
        $this->form['educations'][] = ['school' => '', 'degree' => '', 'start_year' => '', 'end_year' => ''];
    }

    public function addExperience()
    {
        $this->form['experiences'][] = ['company' => '', 'position' => '', 'description' => '', 'start_year' => '', 'end_year' => ''];
    }

    public function addSkill()
    {
        $this->form['skills'][] = '';
    }

    public function render()
    {
        return view('livewire.resume-builder');
    }
}
