<div class="p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Form CV ATS</h1>

    {{-- FORM --}}
    <form wire:submit.prevent class="space-y-6">

        {{-- Header --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block">Nama</label>
                <input type="text" wire:model="name" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block">Posisi/Jabatan</label>
                <input type="text" wire:model="role" class="w-full border rounded p-2">
            </div>
        </div>
        <div>
            <label class="block">Alamat</label>
            <input type="text" wire:model="address" class="w-full border rounded p-2">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block">Email</label>
                <input type="email" wire:model="email" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block">Telepon</label>
                <input type="text" wire:model="phone" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- Ringkasan --}}
        <div>
            <label class="block">Ringkasan Profesional</label>
            <textarea wire:model="summary" class="w-full border rounded p-2"></textarea>
        </div>

        {{-- Pendidikan --}}
        <div>
            <h3 class="font-semibold">Pendidikan</h3>
            @foreach($educations as $i => $edu)
                <div class="p-3 border rounded mb-2">
                    <input type="text" wire:model="educations.{{ $i }}.school" placeholder="Sekolah"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="educations.{{ $i }}.major" placeholder="Jurusan"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="educations.{{ $i }}.year" placeholder="Periode (contoh: 2022 - 2025)"
                        class="w-full border rounded p-1 mb-1">
                </div>
            @endforeach
            <button type="button" wire:click="addEducation" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Pendidikan</button>
        </div>

        {{-- Pengalaman Kerja --}}
        <div>
            <h3 class="font-semibold">Pengalaman Kerja</h3>
            @foreach($experiences as $i => $exp)
                <div class="p-3 border rounded mb-2">
                    <input type="text" wire:model="experiences.{{ $i }}.company" placeholder="Perusahaan"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="experiences.{{ $i }}.role" placeholder="Jabatan"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="experiences.{{ $i }}.year"
                        placeholder="Periode (contoh: Jul 2024 - Des 2024)" class="w-full border rounded p-1 mb-1">
                    <textarea wire:model="experiences.{{ $i }}.description" placeholder="Deskripsi"
                        class="w-full border rounded p-1"></textarea>
                </div>
            @endforeach
            <button type="button" wire:click="addExperience" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Pengalaman</button>
        </div>

        {{-- Keterampilan --}}
        <div>
            <h3 class="font-semibold">Keterampilan</h3>
            @foreach($skills as $i => $skill)
                <input type="text" wire:model="skills.{{ $i }}" placeholder="Skill" class="w-full border rounded p-1 mb-1">
            @endforeach
            <button type="button" wire:click="addSkill" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Skill</button>
        </div>

        {{-- Sertifikasi --}}
        <div>
            <h3 class="font-semibold">Sertifikasi</h3>
            @foreach($certificates as $i => $cert)
                <div class="p-3 border rounded mb-2">
                    <input type="text" wire:model="certificates.{{ $i }}.title" placeholder="Nama Sertifikat"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="certificates.{{ $i }}.issuer" placeholder="Penerbit"
                        class="w-full border rounded p-1 mb-1">
                    <input type="text" wire:model="certificates.{{ $i }}.year" placeholder="Tahun"
                        class="w-full border rounded p-1 mb-1">
                </div>
            @endforeach
            <button type="button" wire:click="addCertificate" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Sertifikat</button>
        </div>

        {{-- Bahasa --}}
        <div>
            <h3 class="font-semibold">Bahasa</h3>
            @foreach($languages as $i => $lang)
                <input type="text" wire:model="languages.{{ $i }}" placeholder="Bahasa"
                    class="w-full border rounded p-1 mb-1">
            @endforeach
            <button type="button" wire:click="addLanguage" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Bahasa</button>
        </div>

        {{-- Hobi --}}
        <div>
            <h3 class="font-semibold">Hobi</h3>
            @foreach($hobbies as $i => $hobi)
                <input type="text" wire:model="hobbies.{{ $i }}" placeholder="Hobi" class="w-full border rounded p-1 mb-1">
            @endforeach
            <button type="button" wire:click="addHobby" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                Hobi</button>
        </div>
    </form>

    {{-- PREVIEW --}}
    <div class="mt-10 p-6 border rounded bg-gray-50">
        <h2 class="text-2xl font-bold">{{ $name }}</h2>
        <p class="text-gray-700">{{ $role }}</p>
        <p class="text-sm text-gray-600">{{ $address }}</p>
        <p class="text-sm">{{ $email }} | {{ $phone }}</p>

        @if(!empty($summary))
            <h3 class="font-semibold mt-4">Ringkasan Profesional</h3>
            <p>{{ $summary }}</p>
        @endif

        @if(!empty($educations))
            <h3 class="font-semibold mt-4">Pendidikan</h3>
            <ul class="list-disc pl-5">
                @foreach($educations as $edu)
                    <li>{{ $edu['school'] }} - {{ $edu['major'] }} ({{ $edu['year'] }})</li>
                @endforeach

            </ul>
        @endif

        @if(!empty($experiences))
            <h3 class="font-semibold mt-4">Pengalaman Kerja</h3>
            <ul class="list-disc pl-5">
                @foreach($experiences as $exp)
                    <li>
                        <strong>{{ $exp['role'] }}</strong> - {{ $exp['company'] }} ({{ $exp['year'] }})<br>
                        <small>{{ $exp['descriptions'] }}</small>
                    </li>
                @endforeach

            </ul>
        @endif

        @if(!empty($skills))
            <h3 class="font-semibold mt-4">Keterampilan</h3>
            <ul class="list-disc pl-5">
                @foreach($skills as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        @endif

        @if(!empty($certificates))
            <h3 class="font-semibold mt-4">Sertifikasi</h3>
            <ul class="list-disc pl-5">
                @foreach($certificates as $cert)
                    <li>{{ $cert['title'] }} - {{ $cert['issuer'] }} ({{ $cert['year'] }})</li>
                @endforeach

            </ul>
        @endif

        @if(!empty($languages))
            <h3 class="font-semibold mt-4">Bahasa</h3>
            <ul class="list-disc pl-5">
                @foreach($languages as $lang)
                    <li>{{ $lang }}</li>
                @endforeach
            </ul>
        @endif

        @if(!empty($hobbies))
            <h3 class="font-semibold mt-4">Hobi</h3>
            <ul class="list-disc pl-5">
                @foreach($hobbies as $hobi)
                    <li>{{ $hobi }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    <!-- 
    @if(!empty($name))
        <div class="mt-4">
            <button wire:click="exportPDF" class="bg-green-600 text-white px-4 py-2 rounded">
                Download PDF
            </button>
        </div>
    @endif -->
</div>