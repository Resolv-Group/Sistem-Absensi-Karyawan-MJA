<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Karyawan Baru - Mitra Jua Abadi</title>

    {{-- Tailwind via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Alpine Js --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    {{-- Sweet Alert 2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        [x-cloak] {
            display: none !important;
        }
        input[type="date"] {
            -webkit-appearance: none;
            min-height: 2.5rem;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/40 to-slate-100 min-h-screen text-gray-800">

    {{-- TOP HEADER BAR --}}
    <header class="bg-white/80 backdrop-blur-md border-b border-gray-200/80 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/mja-logo.png') }}" class="h-9 sm:h-10 w-auto object-contain" alt="MJA Logo">
                <div class="hidden sm:block border-l border-gray-200 pl-3">
                    <p class="text-xs font-bold text-gray-800 leading-tight">PT Mitra Jua Abadi</p>
                    <p class="text-[11px] text-gray-500">Portal Pendaftaran Karyawan Mandiri</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                Formulir Mandiri
            </span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        @if ($linkStatus === 'submitted')
            <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg border border-emerald-100 p-8 text-center mt-8">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Data Berhasil Dikirim!</h1>
                <p class="text-sm text-gray-600 leading-relaxed mb-6">
                    {{ session('self_register_success') ?? 'Terima kasih telah melengkapi data diri Anda. Data Anda saat ini berstatus Pending dan sedang menunggu persetujuan dari tim HRD.' }}
                </p>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-left text-xs text-amber-800">
                    <p class="font-bold mb-1">Informasi Selanjutnya:</p>
                    <p>Anda dapat menutup halaman ini. Tim HRD akan meninjau dan memverifikasi data Anda sebelum diaktifkan di sistem.</p>
                </div>
            </div>

        @elseif ($linkStatus === 'used')
            <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg border border-blue-100 p-8 text-center mt-8">
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-gray-900 mb-2">Link Sudah Digunakan</h1>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Formulir pendaftaran untuk link ini sudah pernah dikirimkan sebelumnya. Jika ada perubahan data, silakan hubungi HRD atau PIC terkait.
                </p>
            </div>

        @elseif ($linkStatus === 'expired')
            <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg border border-amber-100 p-8 text-center mt-8">
                <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-gray-900 mb-2">Link Kadaluarsa</h1>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Batas waktu pengisian link pendaftaran ini telah berakhir. Silakan minta link baru kepada HRD atau PIC Anda.
                </p>
            </div>

        @elseif ($linkStatus === 'invalid')
            <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg border border-rose-100 p-8 text-center mt-8">
                <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-gray-900 mb-2">Link Tidak Valid</h1>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Link pendaftaran tidak ditemukan atau tidak valid. Pastikan Anda membuka tautan lengkap yang diberikan oleh HRD atau PIC.
                </p>
            </div>

        @else
            {{-- HERO INTRO --}}
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Formulir Data Karyawan Baru</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Silakan lengkapi seluruh data pribadi, alamat, rekening, dan kontak darurat Anda dengan benar. Kolom bertanda <span class="text-red-500 font-bold">*</span> wajib diisi.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-6 text-sm shadow-sm">
                    <p class="font-bold mb-1">Mohon periksa kembali isian Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM CARD --}}
            <form id="formTambahPekerja" action="{{ route('pekerja.self-register.post', ['token' => $link->token]) }}"
                method="POST" enctype="multipart/form-data"
                class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                @csrf

                {{-- SECTION 1: Identitas Pribadi --}}
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Identitas Pribadi</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        {{-- Foto Profil (Left Side) --}}
                        <div class="md:col-span-3">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Foto Profil</label>

                            <div class="relative w-full aspect-square max-w-[220px] mx-auto md:max-w-none rounded-xl border-2 border-dashed border-gray-400 hover:border-blue-500 hover:bg-blue-50 transition overflow-hidden flex items-center justify-center bg-gray-50 cursor-pointer group"
                                onclick="document.getElementById('fotoInput').click()">

                                <input type="file" id="fotoInput" name="foto" accept="image/*" class="hidden"
                                    onchange="previewPhoto(event)">

                                <div id="placeholder" class="text-center pointer-events-none px-3">
                                    <svg class="mx-auto h-10 w-10 text-gray-400 group-hover:text-blue-500 transition"
                                        stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p class="mt-2 text-xs text-gray-600">
                                        <span class="font-bold text-blue-600">Upload Foto</span><br>
                                        Max 2MB
                                    </p>
                                </div>

                                <img id="previewImage" class="absolute inset-0 w-full h-full object-cover hidden" alt="Preview Foto">

                                <button type="button" id="removeBtn" onclick="removePhoto(event)"
                                    class="absolute top-2 right-2 bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md hover:bg-red-700 transition hidden">
                                    ✕
                                </button>
                            </div>
                        </div>

                        {{-- Fields (Right Side) --}}
                        <div class="md:col-span-9 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">

                            {{-- ID Pekerja (Opsional untuk karyawan baru) --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">
                                    ID Pekerja <span class="text-xs font-normal text-gray-400">(Opsional)</span>
                                </label>
                                <input type="text" name="id_pekerja" maxlength="16" autocomplete="off"
                                    class="id-input w-full rounded-lg shadow-sm border
                                    @error('id_pekerja') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400
                                    focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition"
                                    placeholder="Kosongkan jika belum ada" value="{{ old('id_pekerja') }}">
                                @error('id_pekerja')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NIK --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">NIK<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="nik" maxlength="16" autocomplete="off"
                                    class="nik-input w-full rounded-lg shadow-sm border
                                    @error('nik') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400
                                    focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition"
                                    placeholder="16 Digit Angka" value="{{ old('nik') }}">
                                @error('nik')
                                    <p class="error-nik text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nama Lengkap --}}
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="nama" maxlength="255" autocomplete="off"
                                    class="nama-input w-full rounded-lg shadow-sm border
                                    @error('nama') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400
                                    focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    placeholder="Sesuai KTP" value="{{ old('nama') }}">
                                @error('nama')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- BPJS & KK --}}
                            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">BPJS Ketenagakerjaan</label>
                                    <input type="text" name="kpj" maxlength="11" autocomplete="off"
                                        class="kpj-input w-full rounded-lg shadow-sm border
                                        @error('kpj') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                        text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400
                                        focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition"
                                        placeholder="11 Digit Angka" value="{{ old('kpj') }}">
                                    @error('kpj')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">BPJS Kesehatan</label>
                                    <input type="text" name="naker" maxlength="13" autocomplete="off"
                                        class="naker-input w-full rounded-lg shadow-sm border
                                        @error('naker') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                        text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                        placeholder="13 Digit Angka" value="{{ old('naker') }}">
                                    @error('naker')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Kartu Keluarga<span
                                            class="text-red-500 font-semibold">*</span></label>
                                    <input type="text" name="no_kk" maxlength="16" autocomplete="off"
                                        class="no_kk-input w-full rounded-lg shadow-sm border
                                        @error('no_kk') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                        text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                        placeholder="16 Digit Angka" value="{{ old('no_kk') }}">
                                    @error('no_kk')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tempat Lahir --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Tempat Lahir<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="tempat_lahir" maxlength="100" autocomplete="off"
                                    class="w-full rounded-lg shadow-sm border
                                    @error('tempat_lahir') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    placeholder="Kota Kelahiran" value="{{ old('tempat_lahir') }}">
                                @error('tempat_lahir')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Lahir<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="date" name="tgl_lahir"
                                    class="tanggal-input w-full rounded-lg shadow-sm cursor-pointer border
                                    @error('tgl_lahir') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('tgl_lahir') }}">
                                @error('tgl_lahir')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Jenis Kelamin --}}
                            <div x-data="{ open: false, selected: '{{ old('kelamin') }}' || '', list: [{ val: '1', label: 'Laki-laki' }, { val: '0', label: 'Perempuan' }] }" class="relative">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="hidden" name="kelamin" x-model="selected">
                                <div @click="open=!open"
                                    class="border border-gray-500 bg-gray-50 rounded-lg py-2.5 px-3 cursor-pointer flex justify-between items-center text-sm">
                                    <span x-text="list.find(x=>x.val==selected)?.label || 'Pilih Jenis Kelamin'"></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <ul x-show="open" @click.outside="open=false" x-cloak
                                    class="absolute w-full mt-1 border border-gray-300 bg-white rounded-lg shadow-md overflow-y-auto max-h-40 z-50 text-sm">
                                    <template x-for="item in list" :key="item.val">
                                        <li @click="selected=item.val; open=false"
                                            class="px-3 py-2 hover:bg-blue-600 hover:text-white cursor-pointer transition"
                                            x-text="item.label"></li>
                                    </template>
                                </ul>
                            </div>

                            {{-- Pendidikan --}}
                            <div x-data="{ open: false, selected: '{{ old('pendidikan') }}' || '', list: ['TK', 'SD', 'SMP', 'SMA/SMK', 'D3', 'S1'] }" class="relative">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Pendidikan<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="hidden" name="pendidikan" x-model="selected">
                                <div @click="open=!open"
                                    class="border border-gray-500 bg-gray-50 rounded-lg py-2.5 px-3 cursor-pointer flex justify-between items-center text-sm">
                                    <span x-text="selected || 'Pilih Pendidikan'"></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <ul x-show="open" @click.outside="open=false" x-cloak
                                    class="absolute w-full mt-1 border border-gray-300 bg-white rounded-lg shadow-md overflow-y-auto max-h-40 z-50 text-sm">
                                    <template x-for="item in list" :key="item">
                                        <li @click="selected=item; open=false"
                                            class="px-3 py-2 hover:bg-blue-600 hover:text-white cursor-pointer transition"
                                            x-text="item"></li>
                                    </template>
                                </ul>
                            </div>

                            {{-- Status Perkawinan --}}
                            <div x-data="{ open: false, selected: '{{ old('status_kawin') }}' || '', list: ['TK', 'K'] }" class="relative">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Status Perkawinan<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="hidden" name="status_kawin" x-model="selected">
                                <div @click="open=!open"
                                    class="border border-gray-500 bg-gray-50 rounded-lg py-2.5 px-3 cursor-pointer flex justify-between items-center text-sm">
                                    <span x-text="selected || 'Pilih Status'"></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <ul x-show="open" @click.outside="open=false" x-cloak
                                    class="absolute w-full mt-1 border border-gray-300 bg-white rounded-lg shadow-md overflow-y-auto max-h-40 z-50 text-sm">
                                    <template x-for="item in list" :key="item">
                                        <li @click="selected=item; open=false"
                                            class="px-3 py-2 hover:bg-blue-600 hover:text-white cursor-pointer transition"
                                            x-text="item"></li>
                                    </template>
                                </ul>
                            </div>

                            {{-- Jumlah Anak --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah Anak</label>
                                <input type="text" name="anak" maxlength="2" autocomplete="off"
                                    class="anak-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    placeholder="0" value="{{ old('anak') }}">
                            </div>

                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                {{-- SECTION 2: Alamat Domisili --}}
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Alamat Domisili</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jalan / Nama Gedung<span
                                    class="text-red-500 font-semibold">*</span></label>
                            <textarea name="alamat" rows="2" maxlength="255" autocomplete="off"
                                class="w-full rounded-lg shadow-sm border
                                @error('alamat') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                text-gray-900 py-2.5 px-3 min-h-16 max-h-40 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                placeholder="Jl. ABC No. 10, Blok A">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kelurahan / Desa<span
                                    class="text-red-500 font-semibold">*</span></label>
                            <input type="text" name="desa" maxlength="100" autocomplete="off"
                                class="w-full rounded-lg shadow-sm border
                                @error('desa') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                value="{{ old('desa') }}" placeholder="cth: Merjosari">
                            @error('desa')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">RT</label>
                                <input type="text" name="rt" maxlength="3" autocomplete="off"
                                    class="rt-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('rt') }}" placeholder="cth: 1">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">RW</label>
                                <input type="text" name="rw" maxlength="3" autocomplete="off"
                                    class="rw-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('rw') }}" placeholder="cth: 2">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kota / Kabupaten<span
                                    class="text-red-500 font-semibold">*</span></label>
                            <input type="text" name="kota" maxlength="100" autocomplete="off"
                                class="w-full rounded-lg shadow-sm border
                                @error('kota') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                value="{{ old('kota') }}" placeholder="cth: Malang">
                            @error('kota')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kecamatan<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="kecamatan" maxlength="100" autocomplete="off"
                                    class="w-full rounded-lg shadow-sm border
                                    @error('kecamatan') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('kecamatan') }}" placeholder="cth: Lowokwaru">
                                @error('kecamatan')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Provinsi<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="provinsi" maxlength="100" autocomplete="off"
                                    class="w-full rounded-lg shadow-sm border
                                    @error('provinsi') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('provinsi') }}" placeholder="cth: Jawa Timur">
                                @error('provinsi')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                {{-- SECTION 3 & 4 Combined Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2">
                    {{-- Kontak & Rekening --}}
                    <div class="p-6 sm:p-8 border-b md:border-b-0 md:border-r border-gray-100">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Kontak & Rekening</h2>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Email Pribadi</label>
                                <input type="email" name="email" maxlength="255" autocomplete="off"
                                    class="email-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 transition"
                                    value="{{ old('email') }}" placeholder="emailpribadi@example.com">
                                <p class="email-error text-red-600 text-xs mt-1 hidden">Format email tidak valid</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Telepon Pribadi</label>
                                <input type="text" name="telp" maxlength="13" autocomplete="off"
                                    placeholder="08123xxxx"
                                    class="telp_pribadi-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('telp') }}">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div x-data="{ open: false, selected: '{{ old('nama_rek') }}' || '', banks: ['BCA', 'BRI', 'BNI', 'Mandiri', 'CIMB Niaga', 'BTN', 'Bank Permata', 'Bank Danamon', 'Bank Mega', 'Panin Bank', 'OCBC NISP', 'Maybank Indonesia', 'BSI', 'Bank Jago', 'SeaBank', 'Bank Neo Commerce'] }" class="relative">
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Nama Bank</label>
                                    <input type="hidden" name="nama_rek" x-model="selected">
                                    <div @click="open=!open"
                                        class="border border-gray-500 bg-gray-50 rounded-lg py-2.5 px-3 cursor-pointer flex justify-between items-center select-none text-sm">
                                        <span x-text="selected || 'Pilih Bank'"></span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <ul x-show="open" @click.outside="open=false" x-cloak
                                        class="absolute w-full mt-1 border border-gray-300 bg-white rounded-lg shadow-md overflow-y-auto max-h-40 z-50 text-sm">
                                        <template x-for="bank in banks" :key="bank">
                                            <li @click="selected = bank; open=false"
                                                class="px-3 py-2 hover:bg-blue-600 hover:text-white cursor-pointer transition">
                                                <span x-text="bank"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">No. Rekening</label>
                                    <input type="text" name="rekening" maxlength="16" autocomplete="off"
                                        placeholder="7823xxxxx"
                                        class="rekening-input w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                        value="{{ old('rekening') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kontak Darurat --}}
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">Kontak Darurat</h2>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Kontak<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="nama_emergency" maxlength="255" autocomplete="off"
                                    placeholder="Nama Kontak Emergency"
                                    class="w-full rounded-lg shadow-sm border
                                    @error('nama_emergency') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('nama_emergency') }}">
                                @error('nama_emergency')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Telepon<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="text" name="telp_emergency" maxlength="13" autocomplete="off"
                                    placeholder="Nomor Telepon Kontak Emergency"
                                    class="telp_emergency-input w-full rounded-lg shadow-sm border
                                    @error('telp_emergency') border-red-500 bg-red-50 @else border-gray-500 bg-gray-50 @enderror
                                    text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('telp_emergency') }}">
                                @error('telp_emergency')
                                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ open: false, selected: '{{ old('hubungan_emergency') }}' || '', list: ['Orang Tua', 'Saudara', 'Pasangan', 'Wali'] }" class="relative">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Hubungan<span
                                        class="text-red-500 font-semibold">*</span></label>
                                <input type="hidden" name="hubungan_emergency" x-model="selected">
                                <div @click="open=!open"
                                    class="border border-gray-500 bg-gray-50 rounded-lg py-2.5 px-3 cursor-pointer flex justify-between items-center text-sm">
                                    <span x-text="selected || 'Pilih Hubungan'"></span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <ul x-show="open" @click.outside="open=false" x-cloak
                                    class="absolute w-full mt-1 border border-gray-300 bg-white rounded-lg shadow-md overflow-y-auto max-h-40 z-50 text-sm">
                                    <template x-for="item in list" :key="item">
                                        <li @click="selected=item; open=false"
                                            class="px-3 py-2 hover:bg-blue-600 hover:text-white cursor-pointer transition"
                                            x-text="item"></li>
                                    </template>
                                </ul>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Ibu Kandung</label>
                                <input type="text" name="ibu_kandung" maxlength="255" autocomplete="off"
                                    placeholder="Nama Ibu Kandung"
                                    class="w-full rounded-lg shadow-sm border border-gray-500 bg-gray-50 text-gray-900 py-2.5 px-3 sm:text-sm font-medium placeholder-gray-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:ring-offset-0 transition"
                                    value="{{ old('ibu_kandung') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER / ACTIONS --}}
                <div class="bg-gray-50 px-6 sm:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-gray-200">
                    <p class="text-xs text-gray-500">
                        Data yang dikirim akan masuk ke daftar verifikasi HRD terlebih dahulu.
                    </p>
                    <button type="button" id="save-btn"
                        class="w-full sm:w-auto justify-center flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-emerald-600 rounded-xl hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Kirim Data Saya
                    </button>
                </div>

            </form>
        @endif
    </main>

    @if ($linkStatus === 'valid')
        <script src="/js/tambah-pekerja.js"></script>
    @endif
</body>

</html>

