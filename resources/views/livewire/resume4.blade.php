<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6 text-center">Generator CV ATS</h1>

    <!-- Tombol Generate -->
    <div class="flex justify-center mb-6">
        <button wire:click="generateCV"
            class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 font-medium">
            <i class="fas fa-sync-alt mr-2"></i>Generate CV
        </button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Form Input -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4">Isi Data CV</h2>

            <form wire:submit.prevent>
                <!-- Informasi Pribadi -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Informasi Pribadi</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Posisi/Jabatan</label>
                            <input type="text" wire:model="role"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat</label>
                            <input type="text" wire:model="address"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" wire:model="email"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Telepon</label>
                            <input type="text" wire:model="phone"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ringkasan Profesional</label>
                            <textarea wire:model="summary" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Pendidikan -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Pendidikan</h3>
                        <button type="button" wire:click="addEducation" class="text-blue-600 text-sm font-medium">+
                            Tambah Pendidikan</button>
                    </div>

                    <div class="space-y-4">
                        @foreach($educations as $index => $education)
                            <div class="border rounded-lg p-4">
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama
                                            Sekolah/Universitas</label>
                                        <input type="text" wire:model="educations.{{ $index }}.school"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                                        <input type="text" wire:model="educations.{{ $index }}.major"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                                        <input type="text" wire:model="educations.{{ $index }}.start_date"
                                            placeholder="Contoh: Jul 2022"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                                        <input type="text" wire:model="educations.{{ $index }}.end_date"
                                            placeholder="Contoh: Mei 2025"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                        <button type="button" wire:click="addEducationDescription({{ $index }})"
                                            class="text-blue-600 text-sm">+ Tambah Deskripsi</button>
                                    </div>
                                    @foreach($education['descriptions'] as $descIndex => $description)
                                        <div class="flex items-center mb-2">
                                            <input type="text"
                                                wire:model="educations.{{ $index }}.descriptions.{{ $descIndex }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <button type="button"
                                                wire:click="removeEducationDescription({{ $index }}, {{ $descIndex }})"
                                                class="ml-2 text-red-600">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" wire:click="removeEducation({{ $index }})"
                                    class="text-red-600 text-sm">Hapus Pendidikan</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pengalaman Kerja -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Pengalaman Kerja</h3>
                        <button type="button" wire:click="addExperience" class="text-blue-600 text-sm font-medium">+
                            Tambah Pengalaman</button>
                    </div>

                    <div class="space-y-4">
                        @foreach($experiences as $index => $experience)
                            <div class="border rounded-lg p-4">
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                                        <input type="text" wire:model="experiences.{{ $index }}.company"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Posisi</label>
                                        <input type="text" wire:model="experiences.{{ $index }}.role"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                                        <input type="text" wire:model="experiences.{{ $index }}.start_date"
                                            placeholder="Contoh: Jul 2024"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                                        <input type="text" wire:model="experiences.{{ $index }}.end_date"
                                            placeholder="Contoh: Des 2024"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                        <button type="button" wire:click="addExperienceDescription({{ $index }})"
                                            class="text-blue-600 text-sm">+ Tambah Deskripsi</button>
                                    </div>
                                    @foreach($experience['descriptions'] as $descIndex => $description)
                                        <div class="flex items-center mb-2">
                                            <input type="text"
                                                wire:model="experiences.{{ $index }}.descriptions.{{ $descIndex }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <button type="button"
                                                wire:click="removeExperienceDescription({{ $index }}, {{ $descIndex }})"
                                                class="ml-2 text-red-600">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" wire:click="removeExperience({{ $index }})"
                                    class="text-red-600 text-sm">Hapus Pengalaman</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Keterampilan -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Keterampilan</h3>
                        <button type="button" wire:click="addSkill" class="text-blue-600 text-sm font-medium">+ Tambah
                            Keterampilan</button>
                    </div>

                    <div class="space-y-2">
                        @foreach($skills as $index => $skill)
                            <div class="flex items-center">
                                <input type="text" wire:model="skills.{{ $index }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <button type="button" wire:click="removeSkill({{ $index }})" class="ml-2 text-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Sertifikasi -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Sertifikasi</h3>
                        <button type="button" wire:click="addCertificate" class="text-blue-600 text-sm font-medium">+
                            Tambah Sertifikasi</button>
                    </div>

                    <div class="space-y-4">
                        @foreach($certificates as $index => $certificate)
                            <div class="border rounded-lg p-4">
                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Judul Sertifikasi</label>
                                        <input type="text" wire:model="certificates.{{ $index }}.title"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Penerbit</label>
                                        <input type="text" wire:model="certificates.{{ $index }}.issuer"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tahun</label>
                                    <input type="text" wire:model="certificates.{{ $index }}.year"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <button type="button" wire:click="removeCertificate({{ $index }})"
                                    class="mt-2 text-red-600 text-sm">Hapus Sertifikasi</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bahasa -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Bahasa</h3>
                        <button type="button" wire:click="addLanguage" class="text-blue-600 text-sm font-medium">+
                            Tambah Bahasa</button>
                    </div>

                    <div class="space-y-2">
                        @foreach($languages as $index => $language)
                            <div class="flex items-center">
                                <input type="text" wire:model="languages.{{ $index }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <button type="button" wire:click="removeLanguage({{ $index }})" class="ml-2 text-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Hobi -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-medium">Hobi</h3>
                        <button type="button" wire:click="addHobby" class="text-blue-600 text-sm font-medium">+ Tambah
                            Hobi</button>
                    </div>

                    <div class="space-y-2">
                        @foreach($hobbies as $index => $hobby)
                            <div class="flex items-center">
                                <input type="text" wire:model="hobbies.{{ $index }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <button type="button" wire:click="removeHobby({{ $index }})" class="ml-2 text-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>

        <!-- Preview CV -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Preview CV</h2>
                @if($pdfReady)
                    <button wire:click="downloadPDF"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                        <i class="fas fa-download mr-2"></i>Download PDF
                    </button>
                @endif
            </div>

            <div id="cv-content" class="cv-container mx-auto bg-white text-black" style="width: 794px; padding: 32px;">
                <!-- Header Section -->
                <header class="text-gray-800 p-6">
                    <h1 class="text-3xl font-bold">{{ $isGenerated ? $name : 'AFRIJAL SIDIK' }}</h1>
                    <h2 class="text-lg font-semibold mt-1">{{ $isGenerated ? $role : 'JUNIOR WEB DEVELOPER' }}</h2>
                    <div class="flex flex-wrap gap-4 mt-3 text-sm">
                        <span><i
                                class="fas fa-map-marker-alt mr-2"></i>{{ $isGenerated ? $address : 'Banyuasin, Palembang Sumsel' }}</span>
                        <span><i class="fas fa-envelope mr-2 text-gray-800"></i>{{ $isGenerated ? $email :
                            'afrijalsidik404@gmail.com' }}</span>
                        <span><i class="fas fa-phone mr-2"></i>{{ $isGenerated ? $phone : '+62 82280512578' }}</span>
                    </div>
                </header>

                <main class="p-6">
                    <!-- Ringkasan Section -->
                    <section class="mb-6 pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">RINGKASAN PROFESIONAL</h3>
                        <div class="divider"></div>
                        <p class="text-gray-700">
                            {{ $isGenerated ? $summary : 'Lulusan SMK jurusan Rekayasa Perangkat Lunak (RPL), dengan keahlian dalam pengembangan aplikasi web, pemrograman, pengelolaan basis data dan pengujian perangkat lunak. Berpengalaman dalam berbagai proyek dan berkomitmen untuk memberikan solusi yang efektif dan inovatif.' }}
                        </p>
                    </section>

                    <!-- Pendidikan Section -->
                    <section class="mb-6 pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">PENDIDIKAN</h3>
                        <div class="divider"></div>

                        @foreach($educations as $education)
                            <div class="mb-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-lg font-semibold">{{ $education['school'] }}</h4>
                                    <span class="text-gray-800 font-medium">
                                        {{ $education['start_date'] }} - {{ $education['end_date'] }}
                                    </span>
                                </div>
                                <p class="text-gray-600 italic mb-2">{{ $education['major'] }}</p>
                                @if(!empty($education['descriptions']))
                                    <ul class="list-disc list-outside pl-5 text-gray-700 space-y-1">
                                        @foreach($education['descriptions'] as $description)
                                            @if(!empty(trim($description)))
                                                <li>{{ $description }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </section>

                    <!-- Pengalaman Kerja Section -->
                    <section class="mb-6 pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">PENGALAMAN KERJA</h3>
                        <div class="divider"></div>

                        @foreach($experiences as $experience)
                            <div class="mb-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-lg font-semibold">{{ $experience['role'] }}</h4>
                                    <span class="text-gray-800 font-medium">
                                        {{ $experience['start_date'] }} - {{ $experience['end_date'] }}
                                    </span>
                                </div>
                                <p class="text-gray-600 italic mb-2">{{ $experience['company'] }}</p>
                                @if(!empty($experience['descriptions']))
                                    <ul class="list-disc list-outside pl-5 text-gray-700 space-y-1">
                                        @foreach($experience['descriptions'] as $description)
                                            @if(!empty(trim($description)))
                                                <li>{{ $description }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </section>

                    <!-- Keterampilan Section -->
                    <section class="mb-6 pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">KETERAMPILAN</h3>
                        <div class="divider"></div>
                        <ul class="grid grid-cols-3 gap-x-6 list-disc list-outside pl-5">
                            @foreach($skills as $skill)
                                @if(!empty(trim($skill)))
                                    <li>{{ $skill }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </section>

                    <!-- Sertifikasi Section -->
                    <section class="mb-6 pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">SERTIFIKASI</h3>
                        <div class="divider"></div>
                        <ul class="space-y-2 list-disc list-outside pl-5">
                            @foreach($certificates as $certificate)
                                @if(!empty(trim($certificate['title'])))
                                    <li>
                                        <div>
                                            <p class="font-medium">{{ $certificate['title'] }}</p>
                                            <p class="text-sm text-gray-600">{{ $certificate['issuer'] }},
                                                {{ $certificate['year'] }}
                                            </p>
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </section>

                    <!-- Informasi Lainnya Section -->
                    <section class="pdf-section">
                        <h3 class="text-xl font-semibold section-title mb-3">INFORMASI LAINNYA</h3>
                        <div class="divider"></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-1">Bahasa</h4>
                                <ul class="space-y-1 list-disc list-outside pl-5">
                                    @foreach($languages as $language)
                                        @if(!empty(trim($language)))
                                            <li>{{ $language }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-1">Hobi</h4>
                                <ul class="space-y-1 list-disc list-outside pl-5">
                                    @foreach($hobbies as $hobby)
                                        @if(!empty(trim($hobby)))
                                            <li>{{ $hobby }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</div>