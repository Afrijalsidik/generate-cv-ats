<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Resume Generator (Manual)</h1>

    <form wire:submit.prevent class="space-y-4">
        <div>
            <label class="block">Nama</label>
            <input type="text" wire:model="name" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block">Email</label>
            <input type="email" wire:model="email" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block">Telepon</label>
            <input type="text" wire:model="phone" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block">Ringkasan Diri</label>
            <textarea wire:model="summary" class="w-full border rounded p-2"></textarea>
        </div>

        {{-- Experience --}}
        <div>
            <h3 class="font-semibold">Pengalaman</h3>
            @foreach($experiences as $i => $exp)
                <div class="p-3 border rounded mb-2">
                    <input type="text" wire:model="experiences.{{ $i }}.company" placeholder="Perusahaan"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="experiences.{{ $i }}.role" placeholder="Jabatan"
                        class="w-full border rounded p-1 mb-1">
                    <textarea wire:model="experiences.{{ $i }}.description" placeholder="Deskripsi"
                        class="w-full border rounded p-1"></textarea>
                </div>
            @endforeach
            <button type="button" wire:click="addExperience" class="bg-blue-500 text-white px-2 py-1 rounded">+
                Tambah</button>
        </div>

        {{-- Education --}}
        <div>
            <h3 class="font-semibold">Pendidikan</h3>
            @foreach($educations as $i => $edu)
                <div class="p-3 border rounded mb-2">
                    <input type="text" wire:model="educations.{{ $i }}.school" placeholder="Sekolah"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="educations.{{ $i }}.degree" placeholder="Gelar"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="educations.{{ $i }}.year" placeholder="Tahun"
                        class="w-full border rounded p-1 mb-1">
                </div>
            @endforeach
            <button type="button" wire:click="addEducation" class="bg-blue-500 text-white px-2 py-1 rounded">+
                Tambah</button>
        </div>

        {{-- Skills --}}
        <div>
            <h3 class="font-semibold">Keahlian</h3>
            @foreach($skills as $i => $skill)
                <input type="text" wire:model="skills.{{ $i }}" placeholder="Skill" class="w-full border rounded p-1 mb-1">
            @endforeach
            <button type="button" wire:click="addSkill" class="bg-blue-500 text-white px-2 py-1 rounded">+
                Tambah</button>
        </div>
    </form>

    {{-- PREVIEW --}}
    <div class="mt-6 p-4 border rounded bg-gray-50">
        <h2 class="text-xl font-bold">{{ $name }}</h2>
        <p>{{ $email }} | {{ $phone }}</p>

        <h3 class="font-semibold mt-4">Ringkasan</h3>
        <p>{{ $summary }}</p>

        <h3 class="font-semibold mt-4">Pengalaman</h3>
        <ul class="list-disc pl-5">
            @foreach($experiences as $exp)
                <li>
                    <strong>{{ $exp['role'] }}</strong> - {{ $exp['company'] }}<br>
                    <small>{{ $exp['description'] }}</small>
                </li>
            @endforeach
        </ul>

        <h3 class="font-semibold mt-4">Pendidikan</h3>
        <ul class="list-disc pl-5">
            @foreach($educations as $edu)
                <li>{{ $edu['degree'] }} - {{ $edu['school'] }} ({{ $edu['year'] }})</li>
            @endforeach
        </ul>

        <h3 class="font-semibold mt-4">Keahlian</h3>
        <ul class="list-disc pl-5">
            @foreach($skills as $skill)
                <li>{{ $skill }}</li>
            @endforeach
        </ul>
    </div>

    @if(!empty($name))
        <div class="mt-4">
            <button wire:click="exportPDF" class="bg-green-600 text-white px-4 py-2 rounded">
                Download PDF
            </button>
        </div>
    @endif

</div>