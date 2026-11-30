@extends('layout')

@section('header')
    <x-header title="Daftar Pekerja" subtitle="List semua karyawan" breadcrumbs="Pekerja Manajemen" />
@endsection

@section('content')
    <style>
        /* 1. Hide the default icon in Chrome/Edge/Safari */
        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0;
            color: transparent;
            cursor: pointer;
            height: auto;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: auto;
        }

        /* 2. Fix for some browsers adding extra spacing */
        input[type="date"] {
            -webkit-appearance: none;
            min-height: 2.5rem;
            /* Ensure consistent height */
        }
    </style>

    {{-- ================================
        1. STATS OVERVIEW CARD (3 TOP, 2 BOTTOM)
    ================================= --}}
    @php
        $isGlobalRole = in_array(strtolower(trim(Auth::user()->role ?? '')), ['admin', 'hrd', 'superadmin']);
        $statInternalPendingCount = $isGlobalRole
            ? (isset($pendingInternalList) ? $pendingInternalList->count() : 0)
            : (isset($myPendingList) ? $myPendingList->where('is_self_registered', false)->count() : 0);
        $statMandiriPendingCount = $isGlobalRole
            ? (isset($pendingMandiriList) ? $pendingMandiriList->count() : 0)
            : (isset($myPendingList) ? $myPendingList->where('is_self_registered', true)->count() : 0);
    @endphp

    {{-- TOP ROW: 3 CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">

        {{-- CARD 1: TOTAL PEKERJA --}}
        <div
            class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10 relative">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Pekerja</p>
                    <h3 class="text-3xl font-extrabold text-gray-900">{{ $totalPekerja }}</h3>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            {{-- Decorative bottom line --}}
            <div
                class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-300 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        {{-- CARD 2: PEKERJA BARU --}}
        <div
            class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10 relative">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Pekerja Baru</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $pekerjaBaru }}</h3>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md">Bulan
                            Ini</span>
                    </div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>
            <div
                class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-emerald-300 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        {{-- CARD 3: TIDAK AKTIF --}}
        <div
            class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10 relative">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tidak Aktif</p>
                    <h3 class="text-3xl font-extrabold text-gray-900">{{ $tidakAktif }}</h3>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center text-red-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
            <div
                class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 to-red-300 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

    </div>

    {{-- BOTTOM ROW: 2 CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">

        {{-- CARD 4: PEKERJA PENDING --}}
        <div
            class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10 relative">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Pekerja Pending</p>
                    <h3 class="text-3xl font-extrabold text-gray-900">{{ $statInternalPendingCount }}</h3>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div
                class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 to-amber-300 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

        {{-- CARD 5: MANDIRI PENDING --}}
        <div
            class="bg-white rounded-2xl p-5 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="flex justify-between items-start z-10 relative">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Mandiri Pending</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $statMandiriPendingCount }}</h3>
                        <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded-md">Via Link</span>
                    </div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
            </div>
            <div
                class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 to-indigo-300 opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
        </div>

    </div>

    {{-- ================================
    3. TOOLBAR & FILTERS
================================= --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 relative">

        {{-- Left: View Switcher (Visual only) --}}
        <div class="bg-gray-100 p-1 rounded-lg inline-flex self-start">
            <div
                class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-200 rounded-full shadow-sm text-sm font-medium text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                        clip-rule="evenodd" />
                </svg>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
            </div>
        </div>

        {{-- Right: Actions --}}
        <div class="flex flex-col lg:flex-row flex-1 justify-end items-stretch lg:items-center gap-3 w-full">

            {{-- SEARCH BAR --}}
            <div class="relative w-full lg:max-w-xs">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input id="searchInput" type="text" data-url="{{ route('view.pekerja') }}"
                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-sm placeholder-gray-400
                       focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                    placeholder="Cari pekerja...">
            </div>

            {{-- FILTER TOGGLE BUTTON --}}
            <div class="relative">
                <button id="filterToggleBtn"
                    class="w-full justify-center lg:w-auto flex items-center gap-2 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                    {{-- Badge indicator (Visible only if filters are active - handled by JS) --}}
                    <span id="activeFilterBadge" class="hidden flex h-2 w-2 relative">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                </button>

                {{-- FILTER DROPDOWN POPUP --}}
                <div id="filterDropdown"
                    class="hidden absolute left-0 lg:right-0 lg:left-auto mt-3 w-full lg:w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 ring-1 ring-black ring-opacity-5 p-5 origin-top lg:origin-top-right transform transition-all">

                    {{-- Header --}}
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="text-sm font-bold text-gray-800">Filter Data</h3>
                        <button id="resetFilters"
                            class="text-xs font-medium text-gray-400 hover:text-red-500 hover:bg-red-50 px-2 py-1 rounded transition">
                            Reset Filter
                        </button>
                    </div>

                    <div class="space-y-5">

                        {{-- Status Input (Alpine Custom Dropdown) --}}
                        <div x-data="{
                            open: false,
                            selected: '',
                            list: [
                                { val: '', label: 'Semua Status' },
                                { val: '1', label: 'Aktif Bekerja' },
                                { val: '2', label: 'Pending Approval' },
                                { val: '0', label: 'Tidak Aktif / Resign' },
                                { val: '4', label: 'Ditolak (Rejected)' }
                            ]
                        }" x-init="$watch('selected', value => {
                            document.getElementById('statusFilter').value = value;
                            if (typeof window.fetchPekerja === 'function') window.fetchPekerja();
                        })" class="relative group">

                            <label class="block text-[10px] uppercase tracking-wider font-bold text-gray-400 mb-1.5">
                                Status Keaktifan
                            </label>

                            {{-- Hidden Input for the jQuery Script to read --}}
                            <input type="hidden" id="statusFilter" :value="selected">

                            {{-- Trigger Button --}}
                            <div @click="open = !open" @click.outside="open = false"
                                class="relative block w-full pl-9 pr-3 py-2.5 text-sm bg-gray-50 border border-transparent rounded-xl text-gray-700
               cursor-pointer hover:bg-gray-100 transition flex justify-between items-center group-focus-within:ring-2 group-focus-within:ring-blue-100 group-focus-within:bg-white">

                                {{-- Left Icon (User) --}}
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400 group-hover:text-blue-500 transition" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                {{-- Selected Text --}}
                                <span class="truncate font-medium"
                                    x-text="list.find(x => x.val == selected)?.label || 'Semua Status'">
                                </span>

                                {{-- Right Chevron --}}
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            {{-- Dropdown List --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute w-full mt-1 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-[60]">

                                <ul class="max-h-60 overflow-y-auto py-1">
                                    <template x-for="item in list" :key="item.val">
                                        <li @click="selected = item.val; open = false"
                                            class="px-4 py-2.5 text-sm cursor-pointer transition flex items-center gap-2"
                                            :class="selected == item.val ? 'bg-blue-50 text-blue-700 font-semibold' :
                                                'text-gray-700 hover:bg-gray-50 hover:text-gray-900'">

                                            {{-- Checkmark Icon (Visible if selected) --}}
                                            <svg x-show="selected == item.val" class="w-4 h-4 text-blue-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{-- Spacer if not selected --}}
                                            <span x-show="selected != item.val" class="w-4 h-4"></span>

                                            <span x-text="item.label"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        {{-- Unit data for Alpine (safe encoding via script tag) --}}
                        <script>
                            window.__unitList = @json($units->map(fn($u) => ['val' => (string)$u->id, 'label' => $u->nama_unit])->values());
                        </script>

                        {{-- Unit Filter (Alpine Custom Dropdown) --}}
                        <div x-data="{
                            open: false,
                            selected: '',
                            search: '',
                            list: [{ val: '', label: 'Semua Unit' }].concat(window.__unitList || []),
                            get filteredList() {
                                if (!this.search) return this.list;
                                return this.list.filter(item => 
                                    item.label.toLowerCase().includes(this.search.toLowerCase())
                                );
                            }
                        }" x-init="$watch('selected', value => {
                            document.getElementById('unitFilter').value = value;
                            if (typeof window.fetchPekerja === 'function') window.fetchPekerja();
                        }); $watch('open', value => { if (!value) search = ''; })" class="relative group">

                            <label class="block text-[10px] uppercase tracking-wider font-bold text-gray-400 mb-1.5">
                                Unit / Penempatan
                            </label>

                            {{-- Hidden Input for the jQuery Script to read --}}
                            <input type="hidden" id="unitFilter" :value="selected">

                            {{-- Trigger Button --}}
                            <div @click="open = !open" @click.outside="open = false"
                                class="relative block w-full pl-9 pr-3 py-2.5 text-sm bg-gray-50 border border-transparent rounded-xl text-gray-700
               cursor-pointer hover:bg-gray-100 transition flex justify-between items-center group-focus-within:ring-2 group-focus-within:ring-blue-100 group-focus-within:bg-white">

                                {{-- Left Icon (Building) --}}
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400 group-hover:text-blue-500 transition" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>

                                {{-- Selected Text --}}
                                <span class="truncate font-medium"
                                    x-text="list.find(x => x.val == selected)?.label || 'Semua Unit'">
                                </span>

                                {{-- Right Chevron --}}
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            {{-- Dropdown List --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute w-full mt-1 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-[60] flex flex-col">

                                {{-- Search Input Field --}}
                                <div class="p-2 border-b border-gray-100 sticky top-0 bg-white" @click.stop>
                                    <div class="relative">
                                        <input type="text"
                                            x-model="search"
                                            placeholder="Cari unit..."
                                            class="w-full pl-8 pr-3 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 focus:bg-white transition">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <ul class="max-h-60 overflow-y-auto py-1">
                                    <template x-for="item in filteredList" :key="item.val">
                                        <li @click="selected = item.val; open = false"
                                            class="px-4 py-2.5 text-sm cursor-pointer transition flex items-center gap-2"
                                            :class="selected == item.val ? 'bg-blue-50 text-blue-700 font-semibold' :
                                                'text-gray-700 hover:bg-gray-50 hover:text-gray-900'">

                                            {{-- Checkmark Icon (Visible if selected) --}}
                                            <svg x-show="selected == item.val" class="w-4 h-4 text-blue-600"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{-- Spacer if not selected --}}
                                            <span x-show="selected != item.val" class="w-4 h-4"></span>

                                            <span x-text="item.label"></span>
                                        </li>
                                    </template>
                                    
                                    {{-- Empty State --}}
                                    <li x-show="filteredList.length === 0" class="px-4 py-3 text-xs text-center text-gray-400">
                                        Unit tidak ditemukan
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- Date Range (Visual Grouping) --}}
                        <div>
                            <label
                                class="block text-[10px] uppercase tracking-wider font-bold text-gray-400 mb-1.5">Tanggal
                                Bergabung</label>

                            <div class="flex items-center gap-2">

                                {{-- Start Date --}}
                                <div class="relative flex-1 min-w-0 group"> {{-- Added min-w-0 here --}}
                                    <div
                                        class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10">
                                        <svg class="h-4 w-4 text-gray-400 group-focus-within:text-blue-500 transition"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <input type="date" id="startDate"
                                        class="block w-full pl-8 pr-2 py-2 text-xs font-medium bg-gray-50 border-transparent rounded-xl text-gray-600
                       focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 hover:bg-gray-100 transition placeholder-gray-400 relative z-0">
                                </div>

                                <span class="text-gray-300">-</span>

                                {{-- End Date --}}
                                <div class="relative flex-1 min-w-0 group">
                                    <div
                                        class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10">
                                        <svg class="h-4 w-4 text-gray-400 group-focus-within:text-blue-500 transition"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <input type="date" id="endDate"
                                        class="block w-full pl-8 pr-2 py-2 text-xs font-medium bg-gray-50 border-transparent rounded-xl text-gray-600
                       focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 hover:bg-gray-100 transition placeholder-gray-400 relative z-0">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Footer/Info (Optional) --}}
                    <div class="mt-6 pt-4 border-t border-gray-50 text-center">
                        <p class="text-[10px] text-gray-400">Filter akan diterapkan otomatis</p>
                    </div>
                </div>
            </div>

            {{-- PEKERJA PENDING DROPDOWN BUTTON (RIGHT NEXT TO FILTER BUTTON) --}}
            @if (in_array(strtolower(trim(Auth::user()->role ?? '')), ['admin', 'hrd', 'superadmin']))
                @php
                    $internalPendingCount = isset($pendingInternalList) ? $pendingInternalList->count() : 0;
                    $mandiriPendingCount = isset($pendingMandiriList) ? $pendingMandiriList->count() : 0;
                @endphp
                <div x-data="{ open: false }" class="relative w-full lg:w-auto">
                    <button type="button" id="pendingPekerjaBtn" @click="open = !open" @click.outside="open = false"
                        class="w-full justify-center lg:w-auto flex items-center gap-2 px-3 py-2 bg-amber-50 border border-amber-200 rounded-lg text-sm font-bold text-amber-800 shadow-sm hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-500 transition">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pending</span>
                        <span id="pendingCountBadge" class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-black text-white bg-amber-600 rounded-full">
                            {{ $pekerjaPendingCount ?? 0 }}
                        </span>
                        <svg class="w-4 h-4 text-amber-600 transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" x-cloak
                        class="absolute left-0 lg:right-0 lg:left-auto mt-2 w-full lg:w-64 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden py-1">
                        <button type="button" @click="open = false; openPendingModal('internal')"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-amber-50 hover:text-amber-800 flex items-center justify-between transition">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Pekerja Pending
                            </span>
                            <span class="px-2 py-0.5 text-xs font-black rounded-full bg-amber-100 text-amber-800">
                                {{ $internalPendingCount }}
                            </span>
                        </button>
                        <button type="button" @click="open = false; openPendingModal('mandiri')"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-blue-50 hover:text-blue-800 flex items-center justify-between transition border-t border-gray-50">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                Mandiri Pending
                            </span>
                            <span class="px-2 py-0.5 text-xs font-black rounded-full bg-blue-100 text-blue-800">
                                {{ $mandiriPendingCount }}
                            </span>
                        </button>
                    </div>
                </div>
            @elseif (strtolower(trim(Auth::user()->role ?? '')) === 'pic')
                @php
                    $pendingCount = $myPendingList->where('status_aktif', 2)->count();
                    $rejectedCount = $myPendingList->where('status_aktif', 4)->count();
                    $myInternalPendingCount = $myPendingList->where('is_self_registered', false)->count();
                    $myMandiriPendingCount = $myPendingList->where('is_self_registered', true)->count();
                @endphp
                <div x-data="{ open: false }" class="relative w-full lg:w-auto">
                    <button type="button" @click="open = !open" @click.outside="open = false"
                        class="w-full justify-center lg:w-auto flex items-center gap-2 px-3 py-2 {{ $rejectedCount > 0 ? 'bg-rose-50 border-rose-300 text-rose-800 hover:bg-rose-100' : 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100' }} border rounded-lg text-sm font-bold shadow-sm focus:outline-none transition">
                        <svg class="w-4 h-4 {{ $rejectedCount > 0 ? 'text-rose-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pengajuan Saya</span>
                        @if($pendingCount > 0)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-black text-white bg-amber-600 rounded-full" title="{{ $pendingCount }} Menunggu Persetujuan">
                                {{ $pendingCount }}
                            </span>
                        @endif
                        @if($rejectedCount > 0)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-black text-white bg-rose-600 rounded-full animate-pulse" title="{{ $rejectedCount }} Ditolak HRD">
                                {{ $rejectedCount }} Ditolak
                            </span>
                        @endif
                        <svg class="w-4 h-4 {{ $rejectedCount > 0 ? 'text-rose-600' : 'text-amber-600' }} transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" x-cloak
                        class="absolute left-0 lg:right-0 lg:left-auto mt-2 w-full lg:w-64 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden py-1">
                        <button type="button" @click="open = false; openPendingModal('internal')"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-amber-50 hover:text-amber-800 flex items-center justify-between transition">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Pekerja Pending
                            </span>
                            <span class="px-2 py-0.5 text-xs font-black rounded-full bg-amber-100 text-amber-800">
                                {{ $myInternalPendingCount }}
                            </span>
                        </button>
                        <button type="button" @click="open = false; openPendingModal('mandiri')"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-blue-50 hover:text-blue-800 flex items-center justify-between transition border-t border-gray-50">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                Mandiri Pending
                            </span>
                            <span class="px-2 py-0.5 text-xs font-black rounded-full bg-blue-100 text-blue-800">
                                {{ $myMandiriPendingCount }}
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            {{-- ADD BUTTON --}}
            @if (auth()->check() && auth()->user()->role === 'admin')
                <form action="{{ route('pekerja.import') }}" method="POST" enctype="multipart/form-data"
                    class="block w-full lg:inline-block lg:w-auto">
                    @csrf

                    <label
                        class="w-full justify-center lg:w-auto cursor-pointer inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">

                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>

                        Import Excel

                        <input type="file" name="file_excel" class="hidden" accept=".xlsx, .xls, .csv"
                            onchange="this.form.submit()">
                    </label>
                </form>
            @endif

            @if (in_array(strtolower(trim(Auth::user()->role ?? '')), ['hrd', 'pic', 'admin', 'superadmin']))
                <div x-data="{ open: false }" class="relative w-full lg:w-auto">
                    <button type="button" @click="open = !open" @click.outside="open = false"
                        class="w-full justify-center lg:w-auto inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Pekerja
                        <svg class="ml-2 -mr-0.5 h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95" x-cloak
                        class="absolute left-0 lg:right-0 lg:left-auto mt-2 w-full lg:w-52 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden py-1">
                        <a href="{{ route('view.tambah.pekerja') }}"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-blue-50 hover:text-blue-700 flex items-center gap-2.5 transition">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Pekerja
                        </a>
                        <button type="button" @click="open = false; generateShareLink()"
                            class="w-full px-4 py-2.5 text-left text-sm font-semibold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 flex items-center gap-2.5 transition border-t border-gray-50">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                            Generate Link
                        </button>
                    </div>
                </div>
            @else
                <a href="{{ route('view.tambah.pekerja') }}"
                    class="w-full justify-center lg:w-auto inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Pekerja
                </a>
            @endif
        </div>
    </div>

    {{-- ================================
        4. MAIN TABLE
    ================================= --}}
    <div id="table-wrapper">
        @include('Pekerja.partials.pekerja-table')
    </div>
@php
    $isAdmin = in_array(strtolower(trim(Auth::user()->role ?? '')), ['admin', 'hrd', 'superadmin']);
    $list = $isAdmin ? ($pendingPekerjaList ?? []) : ($myPendingList ?? []);
    $count = count($list);
@endphp

<div id="pendingPekerjaModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white/90 backdrop-blur-md rounded-2xl max-w-3xl w-full shadow-2xl overflow-hidden border border-gray-200/80 transform transition-all">
        
        @php
            $picPendingCount = !$isAdmin ? ($myPendingList->where('status_aktif', 2)->count()) : 0;
            $picRejectedCount = !$isAdmin ? ($myPendingList->where('status_aktif', 4)->count()) : 0;
        @endphp
        <div class="px-6 py-4 {{ !$isAdmin && $picRejectedCount > 0 ? 'bg-gradient-to-r from-amber-500 to-rose-600' : 'bg-amber-500' }} text-white flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white/20 rounded-xl">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    {{-- DYNAMIC TITLE --}}
                    <h3 id="pendingModalTitle" class="font-bold text-base tracking-tight">
                        {{ $isAdmin ? 'Daftar Approval Pekerja' : 'Pengajuan & Status Pekerja Saya' }}
                    </h3>
                    <p class="text-amber-100 text-xs font-medium flex items-center gap-2">
                        <span>Total: <strong class="text-white underline decoration-amber-300/60" id="total-count">{{ $count }}</strong> Data</span>
                        @if(!$isAdmin && $picRejectedCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white">
                                {{ $picRejectedCount }} Ditolak HRD
                            </span>
                        @endif
                    </p>
                </div>
            </div>
            <button type="button" onclick="closePendingModal()" class="text-white/80 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Bulk Actions Bar (Subtle Amber Tint) -->
        @if($isAdmin && $count > 0)
        <div class="bg-amber-50/70 border-b border-amber-100/80 px-6 py-3 flex justify-between items-center">
            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" id="selectAllPekerja" class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500 transition cursor-pointer">
                <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Pilih Semua</span>
            </label>
            <div class="flex items-center gap-2">
                <button id="bulkRejectBtn" disabled onclick="bulkReject()" class="px-4 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 disabled:bg-gray-100 disabled:text-gray-400 disabled:border-gray-200 disabled:cursor-not-allowed rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Tolak Terpilih (<span id="selectedRejectCount">0</span>)
                </button>
                <button id="bulkApproveBtn" disabled onclick="bulkApprove()" class="px-4 py-1.5 bg-emerald-600 disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed text-white rounded-xl text-xs font-bold shadow-sm transition-all hover:bg-emerald-700 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Setujui Terpilih (<span id="selectedCount">0</span>)
                </button>
            </div>
        </div>
        @endif

        <!-- Content -->
        <div class="p-6 max-h-[55vh] overflow-y-auto custom-scrollbar" x-data="{
            searchNama: '',
            filterPic: '',
            searchPic: '',
            picDropdownOpen: false,
            get allPics() {
                const pics = [];
                document.querySelectorAll('[data-pic-name]').forEach(el => {
                    const name = el.dataset.picName;
                    if (name && !pics.includes(name)) pics.push(name);
                });
                return pics.sort();
            },
            get filteredPicList() {
                const list = [{ val: '', label: 'Semua Pengaju (PIC)' }].concat(this.allPics.map(p => ({ val: p, label: p })));
                if (!this.searchPic) return list;
                return list.filter(item => item.label.toLowerCase().includes(this.searchPic.toLowerCase()));
            },
            matchesFilter(row) {
                const nama = (row.dataset.workerName || '').toLowerCase();
                const pic = row.dataset.picName || '';
                const source = row.dataset.source || 'internal';
                const matchNama = !this.searchNama || nama.includes(this.searchNama.toLowerCase());
                const matchPic = !this.filterPic || pic === this.filterPic;
                const matchSource = !window.pendingSourceFilter || window.pendingSourceFilter === 'all' || source === window.pendingSourceFilter;
                return matchNama && matchPic && matchSource;
            },
            applyFilters() {
                let visibleCount = 0;
                document.querySelectorAll('.pending-pekerja-row').forEach(row => {
                    if (this.matchesFilter(row)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                const emptyState = document.getElementById('pendingFilterEmpty');
                if (emptyState) emptyState.style.display = visibleCount === 0 ? '' : 'none';
                if (typeof window.updateBulkUI === 'function') {
                    window.updateBulkUI();
                }
            }
        }" x-init="window.applyPendingSourceFilter = () => { applyFilters(); }; $watch('searchNama', () => applyFilters()); $watch('filterPic', () => applyFilters()); $watch('picDropdownOpen', val => { if (!val) searchPic = ''; });">

            @if($count > 0)
                {{-- Filter Bar --}}
                <div class="flex flex-col sm:flex-row gap-2.5 mb-4">
                    {{-- Search Nama Pekerja --}}
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" x-model="searchNama" placeholder="Cari nama pekerja..."
                            class="w-full pl-9 pr-3 py-2 text-xs font-medium bg-white border border-gray-200 rounded-xl text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition shadow-sm">
                    </div>

                    {{-- PIC / Pengaju Dropdown Filter --}}
                    <div class="relative sm:w-60" @click.outside="picDropdownOpen = false">
                        <div @click="picDropdownOpen = !picDropdownOpen"
                            class="w-full bg-white border border-gray-200 rounded-xl text-xs font-medium text-gray-700 py-2 px-3 flex justify-between items-center cursor-pointer hover:border-amber-500 transition shadow-sm gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="h-3.5 w-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="truncate" x-text="filterPic || 'Semua Pengaju (PIC)'"></span>
                            </div>
                            <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200 shrink-0"
                                :class="{ 'rotate-180': picDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        {{-- PIC Dropdown List --}}
                        <div x-show="picDropdownOpen" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute w-full mt-1.5 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-[60] flex flex-col">

                            {{-- Search Input Field inside Dropdown --}}
                            <div class="p-2 border-b border-gray-100 sticky top-0 bg-white" @click.stop>
                                <div class="relative">
                                    <input type="text"
                                        x-model="searchPic"
                                        placeholder="Cari pengaju (PIC)..."
                                        class="w-full pl-8 pr-3 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-amber-500 focus:bg-white transition">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                        <svg class="h-3.5 w-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <ul class="max-h-48 overflow-y-auto py-1 custom-scrollbar">
                                <template x-for="item in filteredPicList" :key="item.val">
                                    <li @click="filterPic = item.val; picDropdownOpen = false"
                                        class="px-3.5 py-2 text-xs cursor-pointer transition flex items-center gap-2"
                                        :class="filterPic === item.val ? 'bg-amber-50 text-amber-700 font-bold' : 'text-gray-600 hover:bg-gray-50'">
                                        <svg x-show="filterPic === item.val" class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span x-show="filterPic !== item.val" class="w-3.5 h-3.5 shrink-0"></span>
                                        <span x-text="item.label"></span>
                                    </li>
                                </template>

                                {{-- Empty State --}}
                                <li x-show="filteredPicList.length === 0" class="px-3.5 py-3 text-xs text-center text-gray-400">
                                    Pengaju tidak ditemukan
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Active Filter Badges --}}
                <div x-show="searchNama || filterPic" x-transition class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Filter aktif:</span>
                    <template x-if="searchNama">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 rounded-full text-[10px] font-bold border border-amber-100">
                            <span x-text="'Nama: ' + searchNama"></span>
                            <button type="button" @click="searchNama = ''" class="hover:text-amber-900 ml-0.5">&times;</button>
                        </span>
                    </template>
                    <template x-if="filterPic">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full text-[10px] font-bold border border-blue-100">
                            <span x-text="'PIC: ' + filterPic"></span>
                            <button type="button" @click="filterPic = ''" class="hover:text-blue-900 ml-0.5">&times;</button>
                        </span>
                    </template>
                </div>

                <div class="space-y-3">
                    @foreach($list as $item)
                        @php
                            $pendingPkwt = $item->pkwtPending ?? $item->pkwtAktif ?? $item->latestPkwt;
                            $unitName = $pendingPkwt?->unit?->nama_unit;
                            $jabatanName = $pendingPkwt?->jabatan?->nama;
                            $divisiName = $pendingPkwt?->divisi?->nama;
                            $isRejected = ($item->status_aktif == 4);
                        @endphp
                        <div id="pending-row-{{ $item->id }}" data-source="{{ $item->is_self_registered ? 'mandiri' : 'internal' }}" data-worker-name="{{ $item->nama ?? '' }}" data-pic-name="{{ $item->user->name ?? '' }}" class="pending-pekerja-row group {{ $isRejected ? 'bg-rose-50/50 hover:bg-rose-50/80 border-rose-200' : 'bg-white/70 hover:bg-white border-gray-100 hover:border-amber-200/70' }} border p-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all">
                            <div class="flex items-center gap-3">
                                @if($isAdmin)
                                <input type="checkbox" name="pekerja_ids[]" value="{{ $item->id }}" class="pekerja-checkbox w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500 transition cursor-pointer mt-0.5 sm:mt-0">
                                @endif
                                
                                <div class="w-10 h-10 rounded-xl {{ $isRejected ? 'bg-rose-100 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-100' }} font-bold flex items-center justify-center text-sm border shrink-0">
                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                </div>
                                
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="font-bold text-gray-900 text-sm group-hover:text-amber-700 transition-colors">{{ $item->nama ?? 'Belum Diset' }}</h4>
                                        @if($isRejected)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                                Ditolak HRD
                                            </span>
                                        @elseif($item->status_aktif == 2)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                                Pending Approval
                                            </span>
                                        @endif
                                        @if($item->is_self_registered)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Mandiri (Link)
                                            </span>
                                        @endif
                                        @if($unitName)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                                {{ $unitName }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500 font-mono">NIK: {{ $item->nik ?? 'Belum Diset' }} | KK: {{ $item->no_kk ?? 'Belum Diset' }}</p>
                                    <p class="text-xs text-gray-500 font-mono">Telp: {{ $item->telp ?? 'Belum Diset' }}</p>
                                    @if($jabatanName || $divisiName)
                                        <p class="text-xs text-gray-600 font-medium">Posisi: {{ $jabatanName ?? '-' }} {{ $divisiName ? "({$divisiName})" : '' }}</p>
                                    @endif
                                    <p class="text-xs text-amber-700 font-medium mt-0.5">Diajukan Oleh : {{ $item->user->name ?? 'Belum Diset' }}</p>
                                    @if($isRejected && !$isAdmin)
                                        <p class="text-[11px] text-rose-600 font-medium mt-1">
                                            ⚠️ Pengajuan ditolak oleh HRD. Klik <strong>Ajukan Balik</strong> untuk merevisi data, atau <strong>Bersihkan</strong> untuk menghapus pengajuan ini.
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                                <a href="{{ route('view.detail.pekerja', $item->id) }}" target="_blank" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-bold transition">
                                    Detail
                                </a>
                                @if($isAdmin)
                                <button type="button" onclick="rejectPekerjaDirect({{ $item->id }}, '{{ addslashes($item->nama) }}')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1 border border-rose-200 hover:border-rose-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Tolak
                                </button>
                                <button type="button" onclick="approvePekerjaDirect({{ $item->id }}, '{{ addslashes($item->nama) }}')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Setujui
                                </button>
                                @else
                                    @if($isRejected)
                                        <a href="{{ route('view.ubah.pekerja', $item->id) }}"
                                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1.5"
                                            title="Ubah data & ajukan ulang ke HRD">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Ajukan Balik
                                        </a>
                                        <button type="button" onclick="cancelPekerjaDirect({{ $item->id }}, '{{ addslashes($item->nama) }}')"
                                            class="px-3 py-1.5 bg-white hover:bg-rose-600 text-rose-600 hover:text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1 border border-rose-200 hover:border-rose-600"
                                            title="Bersihkan pemberitahuan penolakan ini">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Bersihkan
                                        </button>
                                    @else
                                        <a href="{{ route('view.ubah.pekerja', $item->id) }}"
                                            class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <button type="button" onclick="cancelPekerjaDirect({{ $item->id }}, '{{ addslashes($item->nama) }}')"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-lg text-xs font-bold shadow-sm transition flex items-center gap-1 border border-red-200 hover:border-red-600">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Batalkan
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Empty filtered state --}}
                <div id="pendingFilterEmpty" style="display: none" class="text-center py-8 text-gray-500">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <p class="font-bold text-gray-600 text-sm">Tidak ada data yang cocok</p>
                    <p class="text-xs text-gray-400 mt-1">Coba ubah kata kunci atau filter Anda.</p>
                </div>
            @else
                <div class="text-center py-10 text-gray-500">
                    <svg class="w-12 h-12 text-amber-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-bold text-gray-700">Tidak ada pekerja pending</p>
                    <p class="text-xs text-gray-400 mt-1">Semua pekerja yang diinput telah disetujui.</p>
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="px-6 py-3 bg-gray-50/80 border-t border-gray-100 flex justify-end">
            <button type="button" onclick="closePendingModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-bold rounded-xl transition">Tutup</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="/js/main-pekerja.js"></script>

    <script>
    window.pendingSourceFilter = 'all';

    function openPendingModal(source = 'all') {
        window.pendingSourceFilter = source;

        const titleEl = document.getElementById('pendingModalTitle');
        const totalCountEl = document.getElementById('total-count');
        if (titleEl) {
            const isAdminUser = {{ $isAdmin ? 'true' : 'false' }};
            if (source === 'mandiri') {
                titleEl.textContent = isAdminUser ? 'Daftar Approval Mandiri (Link)' : 'Pengajuan Mandiri (Link)';
            } else if (source === 'internal') {
                titleEl.textContent = isAdminUser ? 'Daftar Approval Pekerja' : 'Pengajuan Pekerja Saya';
            }
        }

        // Uncheck all checkboxes when switching tabs/sources
        document.querySelectorAll('.pekerja-checkbox').forEach(cb => cb.checked = false);
        const selectAll = document.getElementById('selectAllPekerja');
        if (selectAll) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
        }

        if (totalCountEl) {
            const matchingRows = Array.from(document.querySelectorAll('.pending-pekerja-row')).filter(row => {
                const rowSource = row.dataset.source || 'internal';
                return source === 'all' || rowSource === source;
            });
            totalCountEl.textContent = matchingRows.length;
        }

        document.getElementById('pendingPekerjaModal')?.classList.remove('hidden');

        if (typeof window.applyPendingSourceFilter === 'function') {
            window.applyPendingSourceFilter();
        } else if (typeof window.updateBulkUI === 'function') {
            window.updateBulkUI();
        }
    }
    function closePendingModal() {
        document.getElementById('pendingPekerjaModal')?.classList.add('hidden');
    }

    function generateShareLink() {
        Swal.fire({
            title: 'Membuat Link Pendaftaran...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('{{ route("pekerja.generate-link") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal membuat link pendaftaran.');
            }
            return data;
        })
        .then(data => {
            Swal.fire({
                title: 'Link Pendaftaran Karyawan',
                icon: 'success',
                html: `
                    <p class="text-xs text-gray-600 mb-3">Bagikan link ini kepada karyawan baru untuk mengisi data diri mereka secara mandiri. Link dapat digunakan selama periode berlaku hingga <strong>${data.expires_at}</strong>.</p>
                    <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl p-2">
                        <input id="generatedShareLinkInput" type="text" readonly value="${data.url}"
                            class="w-full bg-transparent text-xs text-gray-800 font-mono focus:outline-none px-2">
                        <button type="button" onclick="copyGeneratedLink()"
                            class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shrink-0 transition">
                            Salin
                        </button>
                    </div>
                    <p id="copyLinkFeedback" class="text-xs text-emerald-600 font-semibold mt-2 hidden">✓ Link berhasil disalin ke clipboard!</p>
                `,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#2563eb'
            });
        })
        .catch(err => {
            Swal.fire({
                title: 'Gagal',
                text: err.message,
                icon: 'error'
            });
        });
    }

    function copyGeneratedLink() {
        const input = document.getElementById('generatedShareLinkInput');
        if (!input) return;
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard?.writeText(input.value).catch(() => {
            document.execCommand('copy');
        });
        document.getElementById('copyLinkFeedback')?.classList.remove('hidden');
    }

    // --- REUSABLE SWEETALERT HANDLER ---
    function handleAjaxAction(url, method, bodyData, confirmTitle, confirmText, successMessage) {
    Swal.fire({
        title: confirmTitle,
        text: confirmText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: method === 'GET' ? null : JSON.stringify(bodyData)
            })
            .then(async response => {
                const isJson = response.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await response.json() : null;

                if (!response.ok) {
                    // If not OK, show the error message from JSON or the status text
                    throw new Error(data?.message || `Server Error: ${response.status}`);
                }
                return data;
            })
            .catch(error => {
                Swal.showValidationMessage(`Gagal: ${error.message}`);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            Swal.fire({
                title: 'Berhasil!',
                text: result.value.message || successMessage,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        }
    });
}

    // --- SINGLE ACTIONS ---

    function approvePekerjaDirect(id, nama) {
        handleAjaxAction(
            '{{ route("pekerja.approve.bulk") }}',
            'POST',
            { ids: [id] },
            'Setujui Pekerja?',
            `Aktifkan data pekerja: ${nama}?`,
            'Pekerja telah diaktifkan.'
        );
    }

    function rejectPekerjaDirect(id, nama) {
        handleAjaxAction(
            '{{ route("pekerja.reject.bulk") }}',
            'POST',
            { ids: [id] },
            'Tolak Pekerja?',
            `Tolak pengajuan data pekerja: ${nama}?`,
            'Pekerja telah ditolak.'
        );
    }

    function cancelPekerjaDirect(id, nama) {
        // Generate the URL using the route name, replacing the placeholder with the actual ID
        let url = '{{ route("pekerja.cancel", ":id") }}'.replace(':id', id);

        handleAjaxAction(
            url, 
            'POST', 
            {}, // No need for _method: DELETE since we changed the route to POST
            'Batalkan / Bersihkan Pengajuan?',
            `Hapus / bersihkan pengajuan untuk: ${nama}? Tindakan ini permanen.`,
            'Pengajuan telah dibatalkan / dibersihkan.'
        );
    }

    // --- BULK ACTIONS ---

    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAllPekerja');
        const bulkBtn = document.getElementById('bulkApproveBtn');
        const bulkRejectBtn = document.getElementById('bulkRejectBtn');
        const selectedCountSpan = document.getElementById('selectedCount');
        const selectedRejectCountSpan = document.getElementById('selectedRejectCount');

        function getVisibleCheckboxes() {
            return Array.from(document.querySelectorAll('.pending-pekerja-row'))
                .filter(row => row.style.display !== 'none')
                .map(row => row.querySelector('.pekerja-checkbox'))
                .filter(Boolean);
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                const visibleCheckboxes = getVisibleCheckboxes();
                visibleCheckboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkUI();
            });
        }

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('pekerja-checkbox')) {
                updateBulkUI();
            }
        });

        function updateBulkUI() {
            const visibleCheckboxes = getVisibleCheckboxes();
            const visibleCheckedCount = visibleCheckboxes.filter(cb => cb.checked).length;
            const totalCheckedCount = document.querySelectorAll('.pekerja-checkbox:checked').length;

            if (selectAll) {
                if (visibleCheckboxes.length === 0) {
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                } else {
                    selectAll.checked = visibleCheckedCount === visibleCheckboxes.length;
                    selectAll.indeterminate = visibleCheckedCount > 0 && visibleCheckedCount < visibleCheckboxes.length;
                }
            }

            if (bulkBtn) bulkBtn.disabled = totalCheckedCount === 0;
            if (bulkRejectBtn) bulkRejectBtn.disabled = totalCheckedCount === 0;
            if (selectedCountSpan) selectedCountSpan.textContent = totalCheckedCount;
            if (selectedRejectCountSpan) selectedRejectCountSpan.textContent = totalCheckedCount;
        }

        window.updateBulkUI = updateBulkUI;
    });

    function bulkApprove() {
        const ids = Array.from(document.querySelectorAll('.pekerja-checkbox:checked')).map(cb => cb.value);
        if (ids.length === 0) return;

        handleAjaxAction(
            '{{ route("pekerja.approve.bulk") }}',
            'POST',
            { ids: ids },
            'Approve Massal?',
            `Setujui ${ids.length} pekerja terpilih sekaligus?`,
            'Semua pekerja terpilih telah aktif.'
        );
    }

    function bulkReject() {
        const ids = Array.from(document.querySelectorAll('.pekerja-checkbox:checked')).map(cb => cb.value);
        if (ids.length === 0) return;

        handleAjaxAction(
            '{{ route("pekerja.reject.bulk") }}',
            'POST',
            { ids: ids },
            'Tolak Massal?',
            `Tolak ${ids.length} pengajuan pekerja terpilih sekaligus?`,
            'Semua pekerja terpilih telah ditolak.'
        );
    }
</script>
@endsection
