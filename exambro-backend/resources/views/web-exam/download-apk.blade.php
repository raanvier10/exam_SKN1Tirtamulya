<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Aplikasi ExaSatrya — SMKN 1 Tirtamulya</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 14px;
            line-height: 1.55;
            background-color: #F8FAFC;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="min-h-[100dvh] flex flex-col overflow-x-hidden selection:bg-[#142C5C] selection:text-white">

    <!-- Top Navbar -->
    <header class="border-b border-slate-200 bg-white sticky top-0 z-30 shrink-0">
        <div class="max-w-[1040px] mx-auto px-4 sm:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo SMKN 1 Tirtamulya" class="w-8 h-8 object-contain shrink-0">
                <span class="text-[18px] sm:text-[20px] font-extrabold text-[#142C5C] tracking-tight leading-none">ExaSatrya</span>
            </div>
            <div class="text-right min-w-0">
                <div class="text-[12.5px] font-bold text-[#142C5C] leading-tight">Aplikasi Ujian Resmi</div>
                <div class="text-[11px] text-slate-500 font-medium leading-tight truncate">SMKN 1 Tirtamulya</div>
            </div>
        </div>
    </header>

    <main class="max-w-[540px] mx-auto px-4 sm:px-6 py-6 sm:py-10 w-full flex-1 flex flex-col justify-center">
        @if(session('error'))
            <div class="mb-4 px-4 py-3.5 rounded-[12px] bg-white border border-rose-200 border-l-4 border-l-rose-600 text-rose-800 text-xs sm:text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-[16px] p-5 sm:p-8 shadow-[0_2px_8px_rgba(15,23,42,0.05)] space-y-5">
            <div class="text-center space-y-2">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo SMKN 1 Tirtamulya" class="w-14 h-14 sm:w-16 sm:h-16 object-contain mx-auto">
                <div class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-500">SMKN 1 Tirtamulya</div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#142C5C] tracking-tight leading-tight">
                    Akses Khusus Aplikasi ExaSatrya
                </h1>
                <p class="text-xs sm:text-[13.5px] text-slate-600 leading-relaxed">
                    Pilih jenis perangkat Anda untuk mengunduh aplikasi ujian dan melihat panduan masuk.
                </p>
            </div>

            <!-- Segmented Tab Switcher: Android vs iOS -->
            <div class="grid grid-cols-2 gap-1 p-1 rounded-[12px] bg-slate-100 border border-slate-200" role="tablist" aria-label="Pilih Perangkat">
                <button type="button"
                        role="tab"
                        aria-selected="true"
                        aria-controls="platformPanel-android"
                        data-platform-tab="android"
                        onclick="switchPlatformTab('android')"
                        class="min-h-[42px] px-3 rounded-[9px] text-xs sm:text-[13px] font-bold transition cursor-pointer bg-[#142C5C] text-white">
                    Android (APK)
                </button>
                <button type="button"
                        role="tab"
                        aria-selected="false"
                        aria-controls="platformPanel-ios"
                        data-platform-tab="ios"
                        onclick="switchPlatformTab('ios')"
                        class="min-h-[42px] px-3 rounded-[9px] text-xs sm:text-[13px] font-semibold transition cursor-pointer text-slate-600 hover:text-[#142C5C]">
                    iPhone / iOS (SEB)
                </button>
            </div>

            <!-- TAB 1: ANDROID APK -->
            <section id="platformPanel-android" role="tabpanel" class="space-y-4">
                @if($apkAvailable)
                    <a href="{{ route('download.apk') }}"
                       class="w-full min-h-[48px] px-5 inline-flex items-center justify-center gap-2.5 bg-[#142C5C] hover:bg-[#0D2149] text-white rounded-[12px] text-sm font-bold transition active:scale-[0.98]">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        <span>Download APK ExaSatrya ({{ $apkSizeLabel }})</span>
                    </a>
                @else
                    <div class="w-full min-h-[44px] px-4 py-3 rounded-[12px] bg-slate-100 border border-slate-200 text-center text-xs font-semibold text-slate-600">
                        File APK ExaSatrya belum diunggah ke server. Hubungi pengawas atau panitia ujian.
                    </div>
                @endif

                <div class="rounded-[12px] bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                    <div class="text-xs font-bold uppercase tracking-[0.06em] text-[#142C5C]">Tata Cara Masuk (Android)</div>
                    <ol class="space-y-2 text-xs text-slate-600 leading-relaxed list-decimal list-inside">
                        <li>Ketuk tombol <span class="font-semibold text-[#142C5C]">Download APK ExaSatrya</span> di atas hingga selesai terunduh.</li>
                        <li>Buka file <span class="font-semibold text-[#142C5C]">ExaSatrya.apk</span>, lalu pilih <span class="font-semibold text-[#142C5C]">Instal</span> (aktifkan izin sumber tidak dikenal jika diminta).</li>
                        <li>Buka aplikasi <span class="font-semibold text-[#142C5C]">ExaSatrya</span>, kemudian pilih <span class="font-semibold text-[#142C5C]">Buka Portal Ujian</span> atau <span class="font-semibold text-[#142C5C]">Scan QR Ujian</span> dari pengawas.</li>
                    </ol>
                </div>
            </section>

            <!-- TAB 2: iOS SEB -->
            <section id="platformPanel-ios" role="tabpanel" class="hidden space-y-4">
                <a href="{{ $sebPortalSchemeUrl }}"
                   class="w-full min-h-[48px] px-5 inline-flex items-center justify-center gap-2 bg-[#142C5C] hover:bg-[#0D2149] text-white rounded-[12px] text-sm font-bold transition active:scale-[0.98]">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span>Buka di Safe Exam Browser</span>
                </a>

                <div class="grid grid-cols-2 gap-2.5">
                    <a href="https://apps.apple.com/app/safeexambrowser/id1155002964" target="_blank" rel="noopener noreferrer"
                       class="min-h-[44px] px-3 inline-flex items-center justify-center rounded-[10px] bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-[#142C5C] transition text-center">
                        App Store (SEB)
                    </a>
                    <a href="{{ route('download.seb') }}"
                       class="min-h-[44px] px-3 inline-flex items-center justify-center rounded-[10px] bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-[#142C5C] transition text-center">
                        Unduh File .seb
                    </a>
                </div>

                <div class="rounded-[12px] bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                    <div class="text-xs font-bold uppercase tracking-[0.06em] text-[#142C5C]">Tata Cara Masuk (iPhone / iPad)</div>
                    <ol class="space-y-2 text-xs text-slate-600 leading-relaxed list-decimal list-inside">
                        <li>Pasang aplikasi <span class="font-semibold text-[#142C5C]">Safe Exam Browser</span> terlebih dahulu melalui tombol <span class="font-semibold text-[#142C5C]">App Store (SEB)</span>.</li>
                        <li>Ketuk tombol <span class="font-semibold text-[#142C5C]">Buka di Safe Exam Browser</span> di atas (atau buka file <span class="font-semibold text-[#142C5C]">ExaSatrya_Portal.seb</span> lewat tombol <span class="font-semibold text-[#142C5C]">Unduh File .seb</span>).</li>
                        <li>Izinkan pengalihan ke Safe Exam Browser, lalu login menggunakan NIS dan password siswa Anda.</li>
                    </ol>
                </div>
            </section>
        </div>
    </main>

    <footer class="hidden sm:block bg-[#142C5C] text-slate-200 py-2.5 px-4 text-center text-xs font-medium shrink-0">
        &copy; {{ date('Y') }} SMKN 1 Tirtamulya &nbsp;|&nbsp; ExaSatrya &ndash; Sistem Ujian Terproteksi
    </footer>

    <script>
        function switchPlatformTab(tab) {
            const target = tab === 'ios' ? 'ios' : 'android';
            ['android', 'ios'].forEach(function (name) {
                const panel = document.getElementById('platformPanel-' + name);
                if (panel) panel.classList.toggle('hidden', name !== target);
            });

            document.querySelectorAll('[data-platform-tab]').forEach(function (btn) {
                const active = btn.getAttribute('data-platform-tab') === target;
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.className = active
                    ? 'min-h-[42px] px-3 rounded-[9px] text-xs sm:text-[13px] font-bold transition cursor-pointer bg-[#142C5C] text-white'
                    : 'min-h-[42px] px-3 rounded-[9px] text-xs sm:text-[13px] font-semibold transition cursor-pointer text-slate-600 hover:text-[#142C5C]';
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (/iPhone|iPad|iPod/i.test(navigator.userAgent || '')) {
                switchPlatformTab('ios');
            }
        });
    </script>
</body>
</html>
