<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- FORM -->
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-bold mb-2">Isi Data</h2>

        <label class="block">Nama
            <input wire:model.lazy="form.name" class="w-full border p-2" />
        </label>

        <label class="block mt-2">Email
            <input wire:model.lazy="form.email" class="w-full border p-2" />
        </label>

        <label class="block mt-2">Telepon
            <input wire:model.lazy="form.phone" class="w-full border p-2" />
        </label>

        <label class="block mt-2">Ringkasan (Summary)
            <textarea wire:model.lazy="form.summary" rows="3" class="w-full border p-2"></textarea>
        </label>

        <div class="mt-3">
            <h3 class="font-semibold">Pengalaman</h3>
            @foreach($form['experiences'] as $i => $exp)
                <div class="border p-2 mt-2">
                    <input wire:model.lazy="form.experiences.{{ $i }}.company" placeholder="Perusahaan"
                        class="w-full p-1 border mb-1" />
                    <input wire:model.lazy="form.experiences.{{ $i }}.position" placeholder="Posisi"
                        class="w-full p-1 border mb-1" />
                    <textarea wire:model.lazy="form.experiences.{{ $i }}.description" placeholder="Deskripsi"
                        class="w-full p-1 border"></textarea>
                </div>
            @endforeach
            <button wire:click="addExperience" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded">Tambah
                Pengalaman</button>
        </div>

        <div class="mt-3">
            <h3 class="font-semibold">Pendidikan</h3>
            @foreach($form['educations'] as $i => $edu)
                <div class="border p-2 mt-2">
                    <input wire:model.lazy="form.educations.{{ $i }}.school" placeholder="Sekolah"
                        class="w-full p-1 border mb-1" />
                    <input wire:model.lazy="form.educations.{{ $i }}.degree" placeholder="Jurusan"
                        class="w-full p-1 border mb-1" />
                </div>
            @endforeach
            <button wire:click="addEducation" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded">Tambah
                Pendidikan</button>
        </div>

        <div class="mt-3">
            <h3 class="font-semibold">Skill</h3>
            @foreach($form['skills'] as $i => $sk)
                <input wire:model.lazy="form.skills.{{ $i }}" class="w-full p-1 border mb-1" placeholder="Skill" />
            @endforeach
            <button wire:click="addSkill" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded">Tambah Skill</button>
        </div>

        <div class="mt-4 flex gap-2">
            <button wire:click="generateWithAI" class="px-4 py-2 bg-green-600 text-white rounded" @if($loading) disabled
            @endif>
                {{ $loading ? 'Processing...' : 'Generate with AI' }}
            </button>

            <button wire:click="downloadPdf" class="px-4 py-2 bg-gray-800 text-white rounded">Download PDF</button>

            <button wire:click="requestImageDownload" class="px-4 py-2 bg-gray-600 text-white rounded">Download
                Image</button>
        </div>

        @error('ai') <div class="text-red-600 mt-2">{{ $message }}</div> @enderror
    </div>

    <!-- PREVIEW -->
    <div id="resume-preview" class="bg-white p-4 rounded shadow">
        <h2 class="text-xl font-bold">{{ $form['name'] ?: 'Nama Lengkap' }}</h2>
        <div class="text-sm text-gray-600">{{ $form['email'] }} • {{ $form['phone'] }}</div>

        <h3 class="mt-3 font-semibold">Ringkasan</h3>
        <div>
            {{ data_get($aiResult, 'summary', $form['summary']) }}
        </div>

        <h3 class="mt-3 font-semibold">Pengalaman</h3>
        <ul>
            @foreach(data_get($aiResult, 'experiences', $form['experiences']) as $idx => $exp)
                <li class="mb-2">
                    <div class="font-semibold">
                        {{ data_get($exp, 'position', data_get($form['experiences'][$idx], 'position')) }} —
                        {{ data_get($exp, 'company', data_get($form['experiences'][$idx], 'company')) }}</div>
                    <div>{{ data_get($exp, 'description', data_get($form['experiences'][$idx], 'description')) }}</div>
                    <!-- Tombol edit inline: user dapat ketik revisi -->
                    <div class="mt-1">
                        <input id="revise-{{ $idx }}" placeholder="Ubah deskripsi..." class="w-full border p-1" />
                        <button
                            onclick="Livewire.emit('reviseFromInput', 'experiences.{{ $idx }}.description', document.getElementById('revise-{{ $idx }}').value)"
                            class="mt-1 px-2 py-1 bg-yellow-500 text-white rounded">Revise</button>
                    </div>
                </li>
            @endforeach
        </ul>

        <h3 class="mt-3 font-semibold">Pendidikan</h3>
        <ul>
            @foreach(data_get($aiResult, 'educations', $form['educations']) as $edu)
                <li>{{ data_get($edu, 'degree', '') }} — {{ data_get($edu, 'school', '') }}</li>
            @endforeach
        </ul>

        <h3 class="mt-3 font-semibold">Skill</h3>
        <div>
            {{ implode(', ', data_get($aiResult, 'skills', $form['skills'])) }}
        </div>
    </div>
</div>

<script>
    // listen event untuk revise (Livewire server method)
    Livewire.on('reviseFromInput', (path, text) => {
        Livewire.emit('reviseField', path, text);
    });
</script>