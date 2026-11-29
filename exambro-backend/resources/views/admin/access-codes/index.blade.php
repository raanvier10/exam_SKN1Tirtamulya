@extends('layouts.admin')

@section('title', 'Kode & QR Ujian')

@section('content')
<div class="space-y-5">
    <!-- Search & Filter Bar -->
    <div class="card !mb-0">
        <div class="card-body !p-4">
            <form method="GET" action="{{ route('admin.access-codes.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Cari Ujian / Kode PIN</label>
                    <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Judul ujian atau kode PIN..."
                           class="w-full h-9 px-3 text-sm border border-slate-200 rounded-[8px] focus:outline-none focus:ring-2 focus:ring-[#142C5C]/15 focus:border-[#142C5C]">
                </div>

                <div class="lg:col-span-3">
                    <label for="class_id" class="block text-xs font-semibold text-slate-600 mb-1">Filter Kelas</label>
                    <select id="class_id" name="class_id"
                            class="w-full h-9 px-3 text-sm border border-slate-200 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#142C5C]/15 focus:border-[#142C5C]">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ (string) $classId === (string) $cls->id ? 'selected' : '' }}>
                                {{ $cls->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="date" class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Ujian</label>
                    <input type="date" id="date" name="date" value="{{ $date }}"
                           class="w-full h-9 px-3 text-sm border border-slate-200 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#142C5C]/15 focus:border-[#142C5C]">
                </div>

                <div class="lg:col-span-1">
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                    <select id="status" name="status"
                            class="w-full h-9 px-2.5 text-sm border border-slate-200 rounded-[8px] bg-white focus:outline-none focus:ring-2 focus:ring-[#142C5C]/15 focus:border-[#142C5C]">
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ $status === 'archived' ? 'selected' : '' }}>Arsip</option>
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 h-9 px-3.5 bg-[#142C5C] hover:bg-[#0D2149] text-white text-xs font-semibold rounded-[8px] transition cursor-pointer whitespace-nowrap">
                        Tampilkan
                    </button>
                    @if($search !== '' || $classId || $date !== '' || $status !== 'active')
                        <a href="{{ route('admin.access-codes.index') }}" class="h-9 px-3 inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-[8px] transition whitespace-nowrap">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kode Masuk & QR Ujian -->
    <div class="card overflow-hidden">
        <div class="card-header border-slate-200/80 flex-col sm:flex-row sm:items-center gap-2">
            <div>
                <h3 class="card-title text-[#142C5C]">Daftar Kode Masuk &amp; QR Ujian</h3>
                <p class="text-xs text-slate-500 mt-0.5">Akses cepat kode PIN ujian per kelas serta QR Code untuk siswa iOS (SEB) dan Android (APK).</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-[#142C5C] shrink-0 tabular-nums">
                {{ $exams->count() }} Ujian
            </span>
        </div>

        <!-- Desktop Table (Sticky Header Inside Scroll Container) -->
        <div class="hidden md:block max-h-[620px] overflow-y-auto overflow-x-auto relative">
            <table class="w-full table-fixed border-collapse text-left">
                <colgroup>
                    <col style="width: 28%;">
                    <col style="width: 27%;">
                    <col style="width: 25%;">
                    <col style="width: 20%;">
                </colgroup>
                <thead>
                    <tr>
                        <th class="sticky top-0 z-10 bg-[#142C5C] text-white text-[11px] font-bold uppercase tracking-wider px-4 py-3.5 whitespace-nowrap">Ujian</th>
                        <th class="sticky top-0 z-10 bg-[#142C5C] text-white text-[11px] font-bold uppercase tracking-wider px-4 py-3.5 whitespace-nowrap">Kelas Target</th>
                        <th class="sticky top-0 z-10 bg-[#142C5C] text-white text-[11px] font-bold uppercase tracking-wider px-4 py-3.5 whitespace-nowrap">Kode Masuk (PIN)</th>
                        <th class="sticky top-0 z-10 bg-[#142C5C] text-white text-[11px] font-bold uppercase tracking-wider px-4 py-3.5 whitespace-nowrap text-right">Akses QR &amp; SEB</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        @php
                            $classNames = $exam->classes->pluck('name')->implode(', ');
                            $visibleClasses = $exam->classes->take(3);
                            $extraClasses = $exam->classes->slice(3);
                            $startAt = \Carbon\Carbon::parse($exam->start_at);
                        @endphp
                        <tr class="h-[76px] border-b border-[#E5E7EB] hover:bg-slate-50/90 transition-colors">
                            <!-- 1. Ujian (28%) -->
                            <td class="px-4 py-3 align-middle">
                                <div class="flex items-start gap-2">
                                    <a href="{{ route('admin.exams.show', $exam) }}" class="font-bold text-[13.5px] text-[#142C5C] hover:underline line-clamp-2 leading-snug" title="{{ $exam->title }}">
                                        {{ $exam->title }}
                                    </a>
                                    <span class="shrink-0 mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $exam->type === 'uas' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                        {{ strtoupper($exam->type ?? 'uts') }}
                                    </span>
                                    @if($exam->status !== 'active')
                                        <span class="shrink-0 mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                            {{ $exam->status }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 mt-1 tabular-nums truncate">
                                    {{ $startAt->format('d M Y') }} &bull; {{ $startAt->format('H:i') }} WIB &bull; {{ $exam->duration }} Menit
                                </div>
                            </td>

                            <!-- 2. Kelas Target (27%) -->
                            <td class="px-4 py-3 align-middle">
                                @if($exam->classes->isNotEmpty())
                                    <div class="flex items-center gap-1 flex-nowrap relative">
                                        @foreach($visibleClasses as $cls)
                                            <span class="inline-flex items-center text-[12px] leading-tight font-medium px-2 py-[2px] rounded-[6px] bg-slate-100 text-slate-700 border border-slate-200 whitespace-nowrap truncate max-w-[92px]" title="{{ $cls->name }}">
                                                {{ $cls->name }}
                                            </span>
                                        @endforeach

                                        @if($extraClasses->isNotEmpty())
                                            <div class="relative group/cls shrink-0">
                                                <button type="button"
                                                        onclick="toggleClassPopover(this)"
                                                        class="inline-flex items-center text-[12px] leading-tight font-bold px-2 py-[2px] rounded-[6px] bg-[#142C5C]/10 text-[#142C5C] border border-[#142C5C]/20 hover:bg-[#142C5C] hover:text-white transition cursor-pointer whitespace-nowrap"
                                                        title="Lihat semua {{ $exam->classes->count() }} kelas">
                                                    +{{ $extraClasses->count() }}
                                                </button>
                                                <div class="class-popover hidden group-hover/cls:block absolute left-0 top-full mt-1.5 z-30 w-64 p-2.5 bg-white border border-slate-200 rounded-[10px] shadow-xl">
                                                    <div class="text-[11px] font-bold text-[#142C5C] mb-1.5">
                                                        Semua Kelas ({{ $exam->classes->count() }})
                                                    </div>
                                                    <div class="flex flex-wrap gap-1">
                                                        @foreach($exam->classes as $cls)
                                                            <span class="inline-flex items-center text-[11px] font-medium px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                                                {{ $cls->name }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Belum ada kelas</span>
                                @endif
                            </td>

                            <!-- 3. Kode Masuk (PIN) (25%) -->
                            <td class="px-4 py-3 align-middle">
                                <div class="flex items-center justify-start gap-1.5 flex-nowrap">
                                    @if($exam->access_code)
                                        <span class="w-[92px] shrink-0 inline-flex items-center justify-center px-2 py-1 rounded-[6px] bg-slate-100 border border-slate-200 font-mono text-[13px] font-bold tracking-[0.16em] text-[#142C5C] tabular-nums select-all">
                                            {{ $exam->access_code }}
                                        </span>

                                        <button type="button"
                                                data-title="{{ $exam->title }}"
                                                data-classes="{{ $classNames ?: 'Semua Kelas' }}"
                                                data-code="{{ $exam->access_code }}"
                                                onclick="openPinModal(this)"
                                                title="Tampilkan PIN besar"
                                                aria-label="Tampilkan PIN besar"
                                                class="w-8 h-8 shrink-0 inline-flex items-center justify-center bg-[#142C5C] hover:bg-[#0D2149] text-white rounded-[8px] transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <button type="button"
                                                data-code="{{ $exam->access_code }}"
                                                onclick="copyIconBtn(this, this.dataset.code)"
                                                title="Salin Kode PIN"
                                                aria-label="Salin Kode PIN"
                                                class="w-8 h-8 shrink-0 inline-flex items-center justify-center bg-white hover:bg-slate-50 text-[#142C5C] border border-slate-200 hover:border-[#142C5C] rounded-[8px] transition cursor-pointer">
                                            <svg class="w-4 h-4 icon-copy" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <svg class="w-4 h-4 icon-check hidden text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>

                                        @if($exam->can_manage_code)
                                            <form action="{{ route('admin.exams.rotate-access-code', $exam) }}" method="POST" class="inline-flex m-0 shrink-0">
                                                @csrf
                                                <button type="submit"
                                                        title="Acak Kode PIN"
                                                        aria-label="Acak Kode PIN"
                                                        class="w-8 h-8 inline-flex items-center justify-center bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 hover:border-slate-300 rounded-[8px] transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="w-[92px] shrink-0 text-xs text-slate-400 font-medium">Tanpa Kode</span>
                                        @if($exam->can_manage_code)
                                            <form action="{{ route('admin.exams.rotate-access-code', $exam) }}" method="POST" class="inline-flex m-0 shrink-0">
                                                @csrf
                                                <button type="submit" class="h-8 px-2.5 inline-flex items-center justify-center bg-white hover:bg-[#142C5C] text-[#142C5C] hover:text-white border border-slate-200 hover:border-[#142C5C] rounded-[8px] text-xs font-semibold transition cursor-pointer whitespace-nowrap">
                                                    Buat Kode
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>

                            <!-- 4. Akses QR & SEB (20%) -->
                            <td class="px-4 py-3 align-middle text-right">
                                <div class="inline-flex items-center justify-end gap-1.5 whitespace-nowrap">
                                    <button type="button"
                                            data-title="{{ $exam->title }}"
                                            data-classes="{{ $classNames ?: '-' }}"
                                            data-seb-url="{{ $exam->seb_scheme_url }}"
                                            onclick="openSebModal(this)"
                                            class="h-8 px-2.5 inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 hover:text-[#142C5C] border border-slate-200 hover:border-[#142C5C] rounded-[8px] text-xs font-semibold transition cursor-pointer">
                                        QR iOS (SEB)
                                    </button>
                                    <button type="button"
                                            data-title="{{ $exam->title }}"
                                            data-classes="{{ $classNames ?: '-' }}"
                                            data-app-payload="{{ $exam->app_qr_payload }}"
                                            onclick="openAppModal(this)"
                                            class="h-8 px-2.5 inline-flex items-center justify-center bg-[#142C5C] hover:bg-[#0D2149] text-white rounded-[8px] text-xs font-semibold transition cursor-pointer">
                                        QR APK
                                    </button>
                                    <a href="{{ route('seb.exam.config', $exam) }}"
                                       class="h-8 px-2.5 inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 hover:text-[#142C5C] border border-slate-200 hover:border-[#142C5C] rounded-[8px] text-xs font-semibold transition"
                                       title="Unduh file konfigurasi .seb">
                                        .seb
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 text-slate-500 text-sm">
                                Tidak ada jadwal ujian yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Stacked Cards (< md) -->
        <div class="md:hidden divide-y divide-[#E5E7EB]">
            @forelse($exams as $exam)
                @php
                    $classNames = $exam->classes->pluck('name')->implode(', ');
                    $visibleClasses = $exam->classes->take(3);
                    $extraClasses = $exam->classes->slice(3);
                    $startAt = \Carbon\Carbon::parse($exam->start_at);
                @endphp
                <div class="p-4 space-y-3 hover:bg-slate-50/70 transition-colors">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('admin.exams.show', $exam) }}" class="font-bold text-sm text-[#142C5C] hover:underline line-clamp-2 leading-snug">
                                {{ $exam->title }}
                            </a>
                            <span class="shrink-0 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $exam->type === 'uas' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                {{ strtoupper($exam->type ?? 'uts') }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1 tabular-nums">
                            {{ $startAt->format('d M Y') }} &bull; {{ $startAt->format('H:i') }} WIB &bull; {{ $exam->duration }} Menit
                        </div>
                    </div>

                    @if($exam->classes->isNotEmpty())
                        <div class="flex items-center gap-1 flex-wrap">
                            @foreach($visibleClasses as $cls)
                                <span class="inline-flex items-center text-[12px] leading-tight font-medium px-2 py-[2px] rounded-[6px] bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $cls->name }}
                                </span>
                            @endforeach
                            @if($extraClasses->isNotEmpty())
                                <div class="relative">
                                    <button type="button"
                                            onclick="toggleClassPopover(this)"
                                            class="inline-flex items-center text-[12px] leading-tight font-bold px-2 py-[2px] rounded-[6px] bg-[#142C5C]/10 text-[#142C5C] border border-[#142C5C]/20 cursor-pointer">
                                        +{{ $extraClasses->count() }}
                                    </button>
                                    <div class="class-popover hidden absolute left-0 top-full mt-1.5 z-30 w-60 p-2.5 bg-white border border-slate-200 rounded-[10px] shadow-xl">
                                        <div class="text-[11px] font-bold text-[#142C5C] mb-1.5">Semua Kelas ({{ $exam->classes->count() }})</div>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($exam->classes as $cls)
                                                <span class="inline-flex items-center text-[11px] font-medium px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $cls->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="flex items-center justify-between gap-2 pt-1 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            @if($exam->access_code)
                                <span class="w-[92px] inline-flex items-center justify-center px-2 py-1 rounded-[6px] bg-slate-100 border border-slate-200 font-mono text-[13px] font-bold tracking-[0.16em] text-[#142C5C] tabular-nums">
                                    {{ $exam->access_code }}
                                </span>
                                <button type="button" data-title="{{ $exam->title }}" data-classes="{{ $classNames ?: 'Semua Kelas' }}" data-code="{{ $exam->access_code }}" onclick="openPinModal(this)" title="Tampilkan PIN besar" class="w-8 h-8 inline-flex items-center justify-center bg-[#142C5C] text-white rounded-[8px] cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </button>
                                <button type="button" data-code="{{ $exam->access_code }}" onclick="copyIconBtn(this, this.dataset.code)" title="Salin Kode PIN" class="w-8 h-8 inline-flex items-center justify-center bg-white text-[#142C5C] border border-slate-200 rounded-[8px] cursor-pointer">
                                    <svg class="w-4 h-4 icon-copy" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                                    <svg class="w-4 h-4 icon-check hidden text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" /></svg>
                                </button>
                                @if($exam->can_manage_code)
                                    <form action="{{ route('admin.exams.rotate-access-code', $exam) }}" method="POST" class="inline-flex m-0">
                                        @csrf
                                        <button type="submit" title="Acak Kode PIN" class="w-8 h-8 inline-flex items-center justify-center bg-white text-slate-700 border border-slate-200 rounded-[8px] cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="w-[92px] text-xs text-slate-400 font-medium">Tanpa Kode</span>
                                @if($exam->can_manage_code)
                                    <form action="{{ route('admin.exams.rotate-access-code', $exam) }}" method="POST" class="inline-flex m-0">
                                        @csrf
                                        <button type="submit" class="h-8 px-2.5 bg-white text-[#142C5C] border border-slate-200 rounded-[8px] text-xs font-semibold cursor-pointer">Buat Kode</button>
                                    </form>
                                @endif
                            @endif
                        </div>

                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" data-title="{{ $exam->title }}" data-classes="{{ $classNames ?: '-' }}" data-seb-url="{{ $exam->seb_scheme_url }}" onclick="openSebModal(this)" class="h-8 px-2.5 bg-white text-slate-700 border border-slate-200 rounded-[8px] text-xs font-semibold cursor-pointer">QR iOS (SEB)</button>
                            <button type="button" data-title="{{ $exam->title }}" data-classes="{{ $classNames ?: '-' }}" data-app-payload="{{ $exam->app_qr_payload }}" onclick="openAppModal(this)" class="h-8 px-2.5 bg-[#142C5C] text-white rounded-[8px] text-xs font-semibold cursor-pointer">QR APK</button>
                            <a href="{{ route('seb.exam.config', $exam) }}" class="h-8 px-2.5 inline-flex items-center bg-white text-slate-700 border border-slate-200 rounded-[8px] text-xs font-semibold">.seb</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500 text-sm">
                    Tidak ada jadwal ujian yang sesuai dengan filter.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Preview Kode PIN Besar (untuk ditampilkan ke kelas) -->
<dialog id="pinPreviewModal" class="backdrop:bg-slate-900/40 backdrop:backdrop-blur-xs p-0 rounded-[16px] border border-slate-200 shadow-2xl w-full max-w-md m-auto overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 bg-white flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-[#142C5C]">Kode Masuk Ujian (PIN)</h3>
            <p id="pinModalClasses" class="text-xs text-slate-500 mt-0.5">-</p>
        </div>
        <button type="button" onclick="document.getElementById('pinPreviewModal').close()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
    <div class="p-6 bg-white text-center space-y-4">
        <div id="pinModalTitle" class="text-sm font-bold text-slate-800">-</div>
        <div id="pinModalCode" class="py-5 px-4 rounded-2xl bg-slate-100 border border-slate-200 font-mono text-4xl font-black tracking-[0.22em] text-[#142C5C] tabular-nums select-all">
            ------
        </div>
        <button type="button" onclick="copyTextBtn(this, document.getElementById('pinModalCode').textContent.trim())"
                class="w-full py-2.5 bg-[#142C5C] hover:bg-[#0D2149] text-white rounded-[10px] text-sm font-semibold transition cursor-pointer">
            Salin Kode PIN
        </button>
    </div>
</dialog>

<!-- Modal QR Code Safe Exam Browser (iOS) -->
<dialog id="sebQrModal" class="backdrop:bg-slate-900/40 backdrop:backdrop-blur-xs p-0 rounded-[16px] border border-slate-200 shadow-2xl w-full max-w-sm m-auto overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 bg-white flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-900">QR Code Ujian (SEB iOS)</h3>
            <p class="text-xs text-slate-500 mt-0.5">Scan dengan kamera iPhone untuk membuka SEB.</p>
        </div>
        <button type="button" onclick="document.getElementById('sebQrModal').close()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
    <div class="p-6 bg-white text-center">
        <div class="inline-block p-3 bg-white border-2 border-dashed border-purple-300 rounded-2xl shadow-sm mb-3">
            <img id="sebQrImage" src="" alt="QR Code Safe Exam Browser" class="w-48 h-48 block mx-auto">
        </div>
        <div id="sebQrTitle" class="text-xs font-bold text-slate-800">-</div>
        <div id="sebQrClasses" class="text-[11px] text-slate-500 mt-0.5 mb-2">-</div>
        <div class="text-[11px] text-[#142C5C] bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg mb-3">
            Host: <strong class="tabular-nums">{{ $serverHost }}</strong> (iPhone &amp; Server wajib terhubung jaringan yang sama).
        </div>
        <div class="flex items-center gap-2 bg-purple-50/70 p-2 rounded-[8px] border border-purple-200 text-left">
            <span id="sebQrLinkText" class="text-[11px] tabular-nums text-purple-900 truncate select-all flex-1 pl-1">-</span>
            <button type="button" id="sebQrCopyBtn" onclick="copyTextBtn(this, this.dataset.copyUrl)" class="px-2.5 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-semibold shrink-0 transition-colors shadow-2xs cursor-pointer">
                Salin Link
            </button>
        </div>
    </div>
</dialog>

<!-- Modal QR Code APK ExaSatrya -->
<dialog id="appQrModal" class="backdrop:bg-slate-900/40 backdrop:backdrop-blur-xs p-0 rounded-[16px] border border-slate-200 shadow-2xl w-full max-w-sm m-auto overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 bg-white flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-[#142C5C]">QR Ujian APK Android</h3>
            <p class="text-xs text-slate-500 mt-0.5">Scan lewat aplikasi ExaSatrya (link tersembunyi).</p>
        </div>
        <button type="button" onclick="document.getElementById('appQrModal').close()" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
    <div class="p-6 bg-white text-center">
        <div class="inline-block p-3 bg-white border border-slate-200 rounded-2xl shadow-sm mb-3">
            <img id="appQrImage" src="" alt="QR Code ExaSatrya" class="w-48 h-48 block mx-auto">
        </div>
        <div id="appQrTitle" class="text-sm font-bold text-[#142C5C]">-</div>
        <div id="appQrClasses" class="text-[11px] text-slate-500 mt-0.5 mb-2">-</div>
        <div class="text-[11px] text-[#142C5C] bg-slate-100 border border-slate-200 px-2.5 py-1.5 rounded-lg">
            Server: <strong class="tabular-nums">{{ $serverHost }}</strong>
        </div>
    </div>
</dialog>

<script>
    function copyIconBtn(btn, text) {
        if (!text) return;
        navigator.clipboard?.writeText(text);
        const copySvg = btn.querySelector('.icon-copy');
        const checkSvg = btn.querySelector('.icon-check');
        if (copySvg && checkSvg) {
            copySvg.classList.add('hidden');
            checkSvg.classList.remove('hidden');
            setTimeout(() => {
                copySvg.classList.remove('hidden');
                checkSvg.classList.add('hidden');
            }, 1500);
        }
    }

    function copyTextBtn(btn, text) {
        if (!text) return;
        navigator.clipboard?.writeText(text);
        const old = btn.textContent;
        btn.textContent = 'Tersalin';
        setTimeout(() => { btn.textContent = old; }, 1500);
    }

    function toggleClassPopover(btn) {
        const popover = btn.parentElement.querySelector('.class-popover');
        if (!popover) return;
        const isOpen = !popover.classList.contains('hidden');
        document.querySelectorAll('.class-popover').forEach((el) => el.classList.add('hidden'));
        if (!isOpen) popover.classList.remove('hidden');
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.class-popover') && !e.target.closest('[onclick*="toggleClassPopover"]')) {
            document.querySelectorAll('.class-popover').forEach((el) => el.classList.add('hidden'));
        }
    });

    function openPinModal(btn) {
        document.getElementById('pinModalTitle').textContent = btn.dataset.title || '-';
        document.getElementById('pinModalClasses').textContent = 'Kelas: ' + (btn.dataset.classes || '-');
        document.getElementById('pinModalCode').textContent = btn.dataset.code || '------';
        document.getElementById('pinPreviewModal').showModal();
    }

    function openSebModal(btn) {
        const url = btn.dataset.sebUrl || '';
        document.getElementById('sebQrTitle').textContent = btn.dataset.title || '-';
        document.getElementById('sebQrClasses').textContent = 'Kelas: ' + (btn.dataset.classes || '-');
        document.getElementById('sebQrImage').src = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' + encodeURIComponent(url);
        document.getElementById('sebQrLinkText').textContent = url;
        document.getElementById('sebQrCopyBtn').dataset.copyUrl = url;
        document.getElementById('sebQrModal').showModal();
    }

    function openAppModal(btn) {
        const payload = btn.dataset.appPayload || '';
        document.getElementById('appQrTitle').textContent = btn.dataset.title || '-';
        document.getElementById('appQrClasses').textContent = 'Kelas: ' + (btn.dataset.classes || '-');
        document.getElementById('appQrImage').src = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' + encodeURIComponent(payload);
        document.getElementById('appQrModal').showModal();
    }
</script>
@endsection
