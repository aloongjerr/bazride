<!DOCTYPE html>
<html lang="ms" class="overflow-x-hidden dark">
<head>
    <meta charset="utf-8">
    <title>BazRide — Akan Datang</title>
    <meta name="description"
          content="BazRide menghubungkan ibu bapa dengan penyedia pengangkutan sekolah yang dipercayai. Jadual, bayaran dan penilaian, semuanya di satu tempat.">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta property="og:type" content="website">
    <meta property="og:title" content="BazRide — Akan Datang">
    <meta property="og:description" content="Pengangkutan sekolah, lebih teratur &amp; dipercayai.">
    <meta property="og:url" content="{{ url('/') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ storage_assets()->url('/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ storage_assets()->url('/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ storage_assets()->url('/favicons/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ storage_assets()->url('/favicons/site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            var d = document.documentElement;
            try {
                var t = localStorage.getItem('bz-theme');
                // if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) d.classList.add('dark')
            } catch (e) {
            }
            document.addEventListener('click', function (ev) {
                if (ev.target.closest && ev.target.closest('[data-bz-theme-toggle]')) {
                    d.classList.toggle('dark');
                    try {
                        localStorage.setItem('bz-theme', d.classList.contains('dark') ? 'dark' : 'light')
                    } catch (_) {
                    }
                }
            });
        })();
    </script>
    <style>

        @keyframes bzfloat {
            0%, 100% {
                transform: translateY(0)
            }
            50% {
                transform: translateY(-16px)
            }
        }


        @keyframes bzdash {
            to {
                stroke-dashoffset: -52
            }
        }

        html.dark {
            color-scheme: dark
        }

        [x-cloak] {
            display: none !important
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    class="overflow-x-hidden bg-[#f4faf9] text-[#10343a] antialiased [font-family:Nunito,system-ui,-apple-system,Segoe_UI,sans-serif] dark:bg-[#0a1f22] dark:text-[#eef7f5]">
<div class="pt-[env(safe-area-inset-top)] pb-[env(safe-area-inset-bottom)]">

    <div class="relative -mb-40 overflow-hidden pb-40">
        <header class="mx-auto flex max-w-5xl items-center justify-between px-5 pt-8">
            <a href="/" aria-label="BazRide">
                <img src="{{ storage_assets()->url('/logo/logo-light.png') }}" alt="BazRide" width="220" height="44"
                     class="h-11 w-auto dark:hidden">
                <img src="{{ storage_assets()->url('/logo/logo-dark.png') }}" alt="BazRide" width="220" height="44"
                     class="hidden h-11 w-auto dark:block">
            </a>
            <button type="button" data-bz-theme-toggle aria-label="Tukar mod cerah / gelap"
                    class="grid h-11 w-11 place-items-center rounded-full border border-[#d3e8e5] bg-white transition hover:border-[#2fa19b] hover:text-[#2fa19b] dark:border-[#1e4543] dark:bg-[#10302f]">
                <svg viewBox="0 0 24 24" class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
                </svg>
                <svg viewBox="0 0 24 24" class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"/>
                    <path
                        d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                </svg>
            </button>
        </header>

        <section class="relative mx-auto max-w-5xl px-5 pb-4 pt-14 text-center" x-data="{s:false}"
                 x-init="$nextTick(()=>s=true)">
            <div
                class="pointer-events-none absolute -right-10 -top-6 h-64 w-64 rounded-full bg-[#2fa19b]/25 blur-3xl [animation:bzfloat_7s_ease-in-out_infinite] motion-reduce:animate-none"></div>
            <div
                class="pointer-events-none absolute -left-16 top-28 h-56 w-56 rounded-full bg-[#fbbd38]/30 blur-3xl [animation:bzfloat_7s_ease-in-out_-3s_infinite] motion-reduce:animate-none"></div>

            <div class="relative transition-all duration-700 ease-out"
                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-6'">
                <span
                    class="inline-block rounded-full bg-[#fbbd38] px-4 py-1.5 text-xs font-extrabold uppercase tracking-widest text-[#10343a]">Akan Datang</span>
                <h1 class="mb-8 mt-5 text-4xl font-extrabold leading-[1.1] [text-wrap:balance] sm:text-6xl">
                    Pengangkutan sekolah, <span
                        class="bg-[linear-gradient(transparent_62%,#fbbd38_62%)] dark:[text-shadow:0_1px_2px_rgba(10,31,34,.85),0_0_8px_rgba(10,31,34,.6)]">lebih teratur</span>
                    &amp; dipercayai
                </h1>
                <p class="mx-auto max-w-xl text-lg text-[#52707a] dark:text-[#93b3b0]">BazRide menghubungkan ibu bapa
                    dengan penyedia pengangkutan sekolah yang dipercayai.</p>
            </div>

        </section>
    </div>

    <div class="relative mt-8 w-full overflow-hidden">
        <svg class="mx-auto block w-full max-w-5xl overflow-visible" viewBox="0 0 800 200" role="img"
             aria-label="Jalan berliku dengan bas sekolah">
            <path
                d="M-800,150 L-220,150 C-140,150 -87,193 -20,150 C150,40 250,190 400,110 S650,20 820,90 C895,121 960,90 1040,90 L1700,90"
                fill="none" class="stroke-[#bfdcd8] dark:stroke-[#16403f]" stroke-width="38" stroke-linecap="round"/>
            <path
                d="M-800,150 L-220,150 C-140,150 -87,193 -20,150 C150,40 250,190 400,110 S650,20 820,90 C895,121 960,90 1040,90 L1700,90"
                fill="none" stroke="#fbbd38" stroke-width="4" stroke-dasharray="14 12" stroke-linecap="round"
                class="[animation:bzdash_2s_linear_infinite] motion-reduce:animate-none"/>
            <g class="motion-reduce:hidden">
                <g transform="translate(0,-4)">
                    <rect x="-26" y="-16" width="52" height="26" rx="7" fill="#fbbd38"/>
                    <rect x="-20" y="-11" width="10" height="9" rx="2" fill="#fff"/>
                    <rect x="-6" y="-11" width="10" height="9" rx="2" fill="#fff"/>
                    <rect x="8" y="-11" width="10" height="9" rx="2" fill="#fff"/>
                    <circle cx="-14" cy="11" r="5" fill="#10343a"/>
                    <circle cx="14" cy="11" r="5" fill="#10343a"/>
                </g>
                <animateMotion dur="18s" repeatCount="indefinite" rotate="auto"
                               path="M-800,150 L-220,150 C-140,150 -87,193 -20,150 C150,40 250,190 400,110 S650,20 820,90 C895,121 960,90 1040,90 L1700,90"/>
            </g>
        </svg>
    </div>

    <section class="mx-auto mt-12 max-w-5xl px-5">
        <h2 class="text-center text-2xl font-extrabold sm:text-3xl">Semua yang anda perlukan</h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-3">
            <div x-data="{s:false}" x-intersect.once="s=true"
                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-8'"
                 class="transition-all duration-700 ease-out rounded-2xl border border-t-4 border-[#d3e8e5] border-t-[#2fa19b] bg-white p-6 hover:-translate-y-1 hover:shadow-lg dark:border-[#1e4543] dark:border-t-[#2fa19b] dark:bg-[#10302f]">
                <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#2fa19b]/15">
                    <svg viewBox="0 0 32 32" class="h-8 w-8" fill="none" stroke="#2fa19b" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="7" cy="25" r="3" fill="#fbbd38"/>
                        <path d="M10 25h9a5 5 0 0 0 5-5v-3" stroke-dasharray="2 4"/>
                        <path d="M24 3.5a5 5 0 0 1 5 5c0 4.6-5 8.5-5 8.5s-5-3.9-5-8.5a5 5 0 0 1 5-5z" fill="#fbbd38"/>
                        <circle cx="24" cy="8.5" r="1.8" fill="#fff" stroke="none"/>
                    </svg>
                </div>
                <b class="mb-1 mt-4 block text-lg">Jadual &amp; Laluan</b>
                <p class="text-[.95rem] text-[#52707a] dark:text-[#93b3b0]">Jadual laluan yang jelas,
                    teratur dan sentiasa dikemas kini.</p>
            </div>
            <div x-data="{s:false}" x-intersect.once="s=true"
                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-8'" style="transition-delay:120ms"
                 class="transition-all duration-700 ease-out rounded-2xl border border-t-4 border-[#d3e8e5] border-t-[#2fa19b] bg-white p-6 hover:-translate-y-1 hover:shadow-lg dark:border-[#1e4543] dark:border-t-[#2fa19b] dark:bg-[#10302f]">
                <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#2fa19b]/15">
                    <svg viewBox="0 0 32 32" class="h-8 w-8" fill="none" stroke="#2fa19b" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="6" width="26" height="18" rx="3.5"/>
                        <path d="M3 12h26" stroke-width="4" stroke-linecap="butt"/>
                        <path d="M7 19h6"/>
                        <circle cx="24" cy="23" r="5.5" fill="#fbbd38"/>
                        <path d="M24 20.5v5M22.2 22.2h3.6" stroke-width="1.6"/>
                    </svg>
                </div>
                <b class="mb-1 mt-4 block text-lg">Pengurusan Pembayaran</b>
                <p class="text-[.95rem] text-[#52707a] dark:text-[#93b3b0]">Yuran bulanan direkod dengan teratur bersama sistem penghantaran invois secara automatik.</p>
            </div>
            <div x-data="{s:false}" x-intersect.once="s=true"
                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-8'" style="transition-delay:240ms"
                 class="transition-all duration-700 ease-out rounded-2xl border border-t-4 border-[#d3e8e5] border-t-[#2fa19b] bg-white p-6 hover:-translate-y-1 hover:shadow-lg dark:border-[#1e4543] dark:border-t-[#2fa19b] dark:bg-[#10302f]">
                <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#2fa19b]/15">
                    <svg viewBox="0 0 32 32" class="h-8 w-8" fill="none" stroke="#2fa19b" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 5l3.2 6.7 7.3 1-5.3 5.2 1.3 7.3L15 21.7l-6.5 3.5 1.3-7.3L4.5 12.7l7.3-1z"
                              fill="#fbbd38"/>
                        <path d="M26 4v5M23.5 6.5h5"/>
                        <path d="M27 17v3M25.5 18.5h3" stroke-width="1.6"/>
                    </svg>
                </div>
                <b class="mb-1 mt-4 block text-lg">Penilaian Dua Hala</b>
                <p class="text-[.95rem] text-[#52707a] dark:text-[#93b3b0]">Sistem penilaian dua hala antara penjaga dan penyedia perkhidmatan. Telus dan adil untuk semua.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto mt-16 max-w-5xl px-5">
        <div x-data="{s:false}" x-intersect.once="s=true"
             :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-8'"
             class="rounded-3xl bg-[#1f7f7a] p-8 text-white transition-all duration-700 ease-out sm:p-12">
            <h2 class="text-2xl font-extrabold text-[#0a1f22] sm:text-3xl">Keselamatan anak anda, keutamaan kami.</h2>

            <ul class="mt-8 grid gap-4 font-semibold sm:grid-cols-2">
                <li class="flex items-start gap-3"><span
                        class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-sm text-[#10343a]">✓</span>
                    Pemandu dan kenderaan berdaftar
                </li>
                <li class="flex items-start gap-3"><span
                        class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-sm text-[#10343a]">✓</span>
                    Penyedia dinilai oleh ibu bapa lain
                </li>
                <li class="flex items-start gap-3"><span
                        class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-sm text-[#10343a]">✓</span>
                    Jadual dan laluan yang jelas
                </li>
                <li class="flex items-start gap-3"><span
                        class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-sm text-[#10343a]">✓</span>
                    Rekod bayaran yang telus
                </li>
            </ul>
        </div>
    </section>

    <div
        x-data="{open:null,titles:{privacy:'Dasar Privasi',terms:'Terma &amp; Syarat',refund:'Dasar Bayaran Balik',contact:'Hubungi Kami',about:'Tentang Kami'}}"
        x-effect="document.documentElement.classList.toggle('overflow-hidden',open!==null);document.body.classList.toggle('overflow-hidden',open!==null)"
        x-on:keydown.escape.window="open=null">
        <footer class="mx-auto mt-16 max-w-5xl px-5 pb-12 text-center text-sm text-[#52707a] dark:text-[#93b3b0]">
            <nav class="mb-4 flex flex-wrap justify-center gap-x-5 gap-y-2 text-[#10343a] dark:text-[#eef7f5]"
                 aria-label="Pautan">
                <button type="button"
                        class="border-b-2 border-[#fbbd38] font-semibold hover:border-[#2fa19b] hover:text-[#2fa19b]"
                        x-on:click="open='about'">Tentang Kami
                </button>
                <button type="button"
                        class="border-b-2 border-[#fbbd38] font-semibold hover:border-[#2fa19b] hover:text-[#2fa19b]"
                        x-on:click="open='privacy'">Dasar Privasi
                </button>
                <button type="button"
                        class="border-b-2 border-[#fbbd38] font-semibold hover:border-[#2fa19b] hover:text-[#2fa19b]"
                        x-on:click="open='terms'">Terma &amp; Syarat
                </button>
                <button type="button"
                        class="border-b-2 border-[#fbbd38] font-semibold hover:border-[#2fa19b] hover:text-[#2fa19b]"
                        x-on:click="open='contact'">Hubungi Kami
                </button>
            </nav>
            <div>© 2026 BazRide.com. Hak cipta terpelihara.</div>
        </footer>

        <!-- Modal: ganti kandungan di bawah dengan teks rasmi anda -->
        <div x-show="open!==null" x-cloak x-transition.opacity.duration.200ms x-on:click.self="open=null"
             class="fixed inset-0 z-50 grid grid-cols-[minmax(0,1fr)] grid-rows-[minmax(0,1fr)] place-items-center bg-[#0a1f22]/60 p-0 backdrop-blur-sm sm:p-4"
             role="dialog" aria-modal="true" aria-labelledby="bz-modal-title">
            <div x-show="open!==null" x-transition:enter="transition duration-200 ease-out"
                 x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                 class="flex h-full w-full min-w-0 flex-col rounded-none bg-white pb-[env(safe-area-inset-bottom)] pt-[env(safe-area-inset-top)] text-left text-[#10343a] dark:bg-[#10302f] dark:text-[#eef7f5] sm:h-auto sm:max-h-[85vh] sm:max-w-2xl sm:rounded-3xl sm:pb-0 sm:pt-0 sm:shadow-2xl">
                <div
                    class="flex items-center justify-between gap-4 border-b border-[#d3e8e5] px-6 py-4 dark:border-[#1e4543] sm:px-8">
                    <h3 id="bz-modal-title" class="text-xl font-extrabold" x-text="titles[open]"></h3>
                    <button type="button" aria-label="Tutup" x-on:click="open=null"
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-[#d3e8e5] transition hover:border-[#2fa19b] hover:text-[#2fa19b] dark:border-[#1e4543]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5"
                             stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </button>
                </div>
                <div x-ref="mbody" class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-6 py-5 sm:px-8 sm:py-6">
                    <div x-show="open==='privacy'" x-data="{sec:null,all:false}">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold text-[#52707a] dark:text-[#93b3b0]">Tarikh
                                kemaskini: 15 Disember 2026</p>
                            <button type="button" x-on:click="all=!all" x-text="all?'Tutup semua':'Buka semua'"
                                    class="rounded-full border border-[#d3e8e5] px-3 py-1.5 text-xs font-bold transition hover:border-[#2fa19b] hover:text-[#2fa19b] dark:border-[#1e4543]">
                                Buka semua
                            </button>
                        </div>
                        <div
                            class="mt-4 divide-y divide-[#d3e8e5] overflow-hidden rounded-2xl border border-[#d3e8e5] dark:divide-[#1e4543] dark:border-[#1e4543]">
                            <div>
                                <button type="button" x-on:click="sec=(sec===1?null:1)" :aria-expanded="(all||sec===1)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>1. Pengenalan</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===1)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===1" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">1.1.</span> BAZRide
                                        ialah platform digital yang dimiliki dan dikendalikan oleh Mabo Tech Solutions
                                        ("kami" atau "Pengendali").</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">1.2.</span> Kami
                                        menghormati privasi anda dan komited untuk melindungi maklumat peribadi yang
                                        diberikan kepada kami apabila anda mengakses atau menggunakan platform BAZRide,
                                        laman web dan perkhidmatan berkaitan.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">1.3.</span> Dasar
                                        Privasi ini menerangkan bagaimana kami mengumpul, menggunakan, mendedahkan,
                                        menyimpan dan melindungi maklumat peribadi individu yang berinteraksi dengan
                                        BAZRide, termasuk Pengusaha, Penjaga dan pengguna platform yang lain.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">1.4.</span> Dengan
                                        mengakses atau menggunakan BAZRide, anda mengakui bahawa maklumat peribadi anda
                                        boleh dikendalikan mengikut Dasar Privasi ini dan undang-undang yang berkuat
                                        kuasa di Malaysia.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">1.5.</span> Dasar
                                        Privasi ini hendaklah dibaca bersama Terma dan Syarat BAZRide serta dasar-dasar
                                        lain yang berkaitan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===2?null:2)" :aria-expanded="(all||sec===2)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>2. Skop Dasar Privasi</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===2)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===2" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">2.1.</span> Dasar
                                        Privasi ini terpakai kepada maklumat peribadi yang dikumpulkan melalui:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Laman web dan platform BAZRide;</li>
                                        <li>Pendaftaran pengguna dan pengurusan akaun;</li>
                                        <li>Papan pemuka Pengusaha dan Penjaga;</li>
                                        <li>Fungsi pengurusan perkhidmatan pengangkutan dan langganan;</li>
                                        <li>Saluran komunikasi dan sokongan;</li>
                                        <li>Fungsi berkaitan pembayaran; dan</li>
                                        <li>Apa-apa perkhidmatan atau fungsi lain yang disediakan melalui BAZRide.</li>
                                    </ul>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">2.2.</span> Dasar
                                        Privasi ini terpakai kepada maklumat berkaitan Pengusaha, Penjaga, Pelajar dan
                                        individu lain yang maklumatnya dikemukakan kepada atau diproses melalui BAZRide.
                                    </p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">2.3.</span> BAZRide
                                        mungkin menyediakan pautan ke laman web atau perkhidmatan pihak ketiga. Dasar
                                        Privasi ini tidak mengawal amalan privasi pihak luar tersebut.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===3?null:3)" :aria-expanded="(all||sec===3)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>3. Maklumat Peribadi yang Kami Kumpulkan</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===3)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===3" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Jenis maklumat yang dikumpulkan bergantung pada cara anda menggunakan BAZRide dan
                                        fungsi yang disediakan kepada anda.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.1. Maklumat
                                        Akaun dan Identiti</h5>
                                    <p>Kami mungkin mengumpulkan maklumat seperti:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Nama penuh;</li>
                                        <li>Nombor telefon bimbit;</li>
                                        <li>Alamat e-mel;</li>
                                        <li>Nama pengguna akaun dan maklumat berkaitan pengesahan;</li>
                                        <li>Peranan pengguna dan status akaun; dan</li>
                                        <li>Maklumat lain yang diperlukan untuk mewujudkan, mengesahkan dan mengurus
                                            akaun anda.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.2. Maklumat
                                        Pengusaha</h5>
                                    <p>Bagi individu atau organisasi yang berdaftar sebagai Pengusaha, kami mungkin
                                        mengumpulkan:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Nama Pengusaha atau nama perniagaan;</li>
                                        <li>Maklumat perhubungan perniagaan;</li>
                                        <li>Alamat perniagaan dan lokasi operasi;</li>
                                        <li>Maklumat perkhidmatan dan laluan;</li>
                                        <li>Maklumat pendaftaran kenderaan;</li>
                                        <li>Maklumat pemandu atau wakil, jika berkenaan; dan</li>
                                        <li>Maklumat lain yang dikemukakan oleh Pengusaha semasa menggunakan BAZRide.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.3. Maklumat
                                        Penjaga dan Pelajar</h5>
                                    <p>Apabila Penjaga menggunakan BAZRide untuk mengurus urusan pengangkutan, kami
                                        mungkin mengumpulkan maklumat seperti:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Nama dan maklumat perhubungan Penjaga;</li>
                                        <li>Nama Pelajar;</li>
                                        <li>Sekolah atau institusi pendidikan Pelajar;</li>
                                        <li>Lokasi pengambilan dan penghantaran Pelajar;</li>
                                        <li>Maklumat laluan dan langganan pengangkutan; dan</li>
                                        <li>Maklumat lain yang munasabah diperlukan untuk mengurus urusan
                                            pengangkutan.
                                        </li>
                                    </ul>
                                    <p>Penjaga bertanggungjawab memastikan bahawa mereka mempunyai kuasa yang sewajarnya
                                        untuk memberikan maklumat berkaitan Pelajar melalui BAZRide.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.4. Maklumat
                                        Transaksi dan Pengebilan</h5>
                                    <p>Kami mungkin mengumpulkan dan menyimpan maklumat berkaitan transaksi dan aktiviti
                                        pengebilan, termasuk:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Invois Yuran Platform;</li>
                                        <li>Amaun invois dan tarikh akhir pembayaran;</li>
                                        <li>Status pembayaran dan rujukan transaksi;</li>
                                        <li>Rekod pengesahan pembayaran;</li>
                                        <li>Permohonan bayaran balik atau pelarasan pembayaran; dan</li>
                                        <li>Rekod lain yang diperlukan untuk tujuan pengebilan, perakaunan dan
                                            pentadbiran pembayaran.
                                        </li>
                                    </ul>
                                    <p>BAZRIDE tidak mengutip atau memegang Yuran Pengangkutan yang dibayar secara
                                        langsung oleh Penjaga kepada Pengusaha. Bagi pembayaran yang dibuat secara
                                        langsung oleh Penjaga kepada Pengusaha, pengendalian pembayaran tersebut
                                        merupakan tanggungjawab Pengusaha berkenaan dan penyedia perkhidmatan pembayaran
                                        yang digunakan.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.5. Maklumat
                                        Teknikal dan Penggunaan</h5>
                                    <p>Apabila anda mengakses BAZRide, maklumat teknikal tertentu mungkin dikumpulkan,
                                        termasuk:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Alamat IP;</li>
                                        <li>Jenis dan versi pelayar web;</li>
                                        <li>Maklumat peranti dan sistem operasi;</li>
                                        <li>Tarikh dan masa akses;</li>
                                        <li>Halaman atau fungsi yang diakses;</li>
                                        <li>Rekod umum penggunaan dan interaksi; dan</li>
                                        <li>Log teknikal berkaitan operasi serta keselamatan platform.</li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">3.6. Maklumat
                                        Komunikasi dan Sokongan</h5>
                                    <p>Kami mungkin mengumpulkan maklumat yang anda berikan apabila menghubungi kami,
                                        mengemukakan pertanyaan atau melaporkan masalah berkaitan penggunaan BAZRide.
                                        Maklumat ini mungkin termasuk butiran perhubungan, kandungan mesej, dokumen
                                        sokongan dan rekod komunikasi yang berkaitan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===4?null:4)" :aria-expanded="(all||sec===4)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>4. Cara Kami Mengumpulkan Maklumat Peribadi</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===4)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===4" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Kami mungkin memperoleh maklumat peribadi melalui kaedah berikut:</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.1.</span> Secara
                                        langsung daripada anda apabila anda mendaftar akaun, melengkapkan borang,
                                        mengemas kini profil atau menggunakan BAZRide.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.2.</span> Daripada
                                        Penjaga apabila mereka mengemukakan maklumat berkaitan Pelajar atau urusan
                                        pengangkutan.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.3.</span> Daripada
                                        Pengusaha apabila mereka mencipta atau mengemas kini profil perniagaan, maklumat
                                        perkhidmatan, laluan, kenderaan atau rekod operasi yang lain.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.4.</span> Secara
                                        automatik melalui penggunaan BAZRide oleh anda, termasuk log teknikal dan
                                        maklumat penggunaan.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.5.</span> Daripada
                                        penyedia perkhidmatan pembayaran atau pihak ketiga yang berkaitan apabila
                                        diperlukan untuk mengesahkan dan mengurus transaksi pembayaran.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">4.6.</span> Daripada
                                        sumber lain apabila anda telah memberikan kebenaran untuk pendedahan tersebut
                                        atau apabila dibenarkan oleh undang-undang yang berkuat kuasa.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===5?null:5)" :aria-expanded="(all||sec===5)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>5. Cara Kami Menggunakan Maklumat Peribadi</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===5)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===5" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Kami mungkin menggunakan maklumat peribadi bagi tujuan berikut:</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.1. Pengurusan
                                        Akaun</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk mendaftar, mengesahkan dan mengurus akaun pengguna;</li>
                                        <li>Untuk mengesahkan maklumat akaun apabila diperlukan; dan</li>
                                        <li>Untuk menyediakan akses berdasarkan peranan serta kebenaran yang diberikan
                                            kepada pengguna.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.2. Perkhidmatan
                                        Platform</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk memudahkan hubungan antara Pengusaha dengan Penjaga;</li>
                                        <li>Untuk menyokong fungsi pencarian perkhidmatan pengangkutan dan berkaitan
                                            laluan;
                                        </li>
                                        <li>Untuk mengurus langganan pengangkutan Pelajar serta maklumat berkaitan;
                                            dan
                                        </li>
                                        <li>Untuk menyediakan fungsi dan perkhidmatan yang tersedia melalui BAZRide.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.3. Pentadbiran
                                        Pengebilan dan Pembayaran</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk mengira dan mengurus Yuran Platform;</li>
                                        <li>Untuk menjana invois kepada Pengusaha;</li>
                                        <li>Untuk mengesahkan dan merekod pembayaran Yuran Platform;</li>
                                        <li>Untuk mengendalikan pertanyaan, pelarasan dan permohonan bayaran balik
                                            berkaitan pembayaran; dan
                                        </li>
                                        <li>Untuk menyimpan rekod kewangan serta transaksi yang berkaitan.</li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.4. Komunikasi
                                        dan Sokongan</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk menjawab pertanyaan dan komunikasi yang dikemukakan oleh pengguna;
                                        </li>
                                        <li>Untuk menghantar pemberitahuan dan pengumuman berkaitan perkhidmatan;</li>
                                        <li>Untuk memaklumkan perubahan penting kepada platform atau dasar-dasarnya;
                                            dan
                                        </li>
                                        <li>Untuk memberikan maklumat berkaitan akaun atau penggunaan BAZRide oleh
                                            anda.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.5. Keselamatan
                                        dan Integriti Platform</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk melindungi akaun pengguna dan sistem platform;</li>
                                        <li>Untuk mengesan, menyiasat dan mencegah aktiviti penipuan, akses tanpa
                                            kebenaran atau aktiviti yang mencurigakan;
                                        </li>
                                        <li>Untuk memantau prestasi teknikal dan menyelesaikan masalah sistem; dan</li>
                                        <li>Untuk menguatkuasakan Terma dan Syarat serta dasar-dasar lain yang
                                            berkaitan.
                                        </li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.6.
                                        Penambahbaikan dan Pembangunan</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk memahami cara pengguna berinteraksi dengan BAZRide;</li>
                                        <li>Untuk menilai dan menambah baik fungsi platform;</li>
                                        <li>Untuk mengenal pasti masalah teknikal dan meningkatkan pengalaman pengguna;
                                            dan
                                        </li>
                                        <li>Untuk membangunkan fungsi serta perkhidmatan baharu.</li>
                                    </ul>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">5.7. Pematuhan
                                        Undang-undang dan Peraturan</h5>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Untuk mematuhi undang-undang, peraturan dan permintaan yang sah;</li>
                                        <li>Untuk menyimpan rekod yang diperlukan bagi tujuan undang-undang, perakaunan
                                            atau pentadbiran; dan
                                        </li>
                                        <li>Untuk mewujudkan, melaksanakan atau mempertahankan hak serta tuntutan
                                            undang-undang apabila diperlukan.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===6?null:6)" :aria-expanded="(all||sec===6)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>6. Maklumat Pelajar dan Individu Bawah Umur</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===6)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===6" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.1.</span> BAZRide
                                        mungkin memproses maklumat peribadi berkaitan Pelajar yang mungkin terdiri
                                        daripada individu bawah umur.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.2.</span> Penjaga
                                        bertanggungjawab memberikan maklumat Pelajar yang tepat dan memastikan bahawa
                                        mereka mempunyai kuasa serta kebenaran yang sewajarnya untuk mengemukakan
                                        maklumat tersebut melalui BAZRide, termasuk mendapatkan persetujuan yang
                                        diperlukan daripada ibu bapa, penjaga sah atau individu yang berkenaan apabila
                                        dikehendaki oleh undang-undang.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.3.</span> Maklumat
                                        Pelajar mungkin dikongsi dengan Pengusaha yang berkaitan setakat yang diperlukan
                                        bagi memudahkan urusan pengangkutan, mengurus langganan dan menyediakan
                                        perkhidmatan pengangkutan yang dipersetujui.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.4.</span> Pengusaha
                                        hendaklah menggunakan maklumat Pelajar hanya untuk tujuan yang sah dan berkaitan
                                        dengan perkhidmatan pengangkutan yang diatur melalui BAZRide. Pengusaha juga
                                        bertanggungjawab mengendalikan, menyimpan dan melindungi maklumat tersebut
                                        secara bertanggungjawab serta tidak mendedahkannya kepada pihak lain tanpa kuasa
                                        atau asas yang sewajarnya.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.5.</span> Kami tidak
                                        berniat untuk membolehkan Pelajar mencipta akaun atau mengemukakan maklumat
                                        peribadi secara sendiri melainkan sesuatu fungsi secara jelas membenarkannya dan
                                        keperluan yang berkaitan telah dipenuhi.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">6.6.</span> Sekiranya
                                        anda percaya bahawa maklumat Pelajar telah dikemukakan tanpa kuasa yang
                                        sewajarnya atau maklumat peribadi telah dikendalikan secara tidak wajar, anda
                                        boleh menghubungi kami melalui saluran perhubungan rasmi yang disediakan oleh
                                        BAZRide.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===7?null:7)" :aria-expanded="(all||sec===7)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>7. Pendedahan Maklumat Peribadi</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===7)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===7" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Kami tidak menjual maklumat peribadi kepada pihak ketiga.</p>
                                    <p>Walau bagaimanapun, kami mungkin mendedahkan maklumat peribadi dalam keadaan
                                        berikut:</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.1. Antara
                                        Penjaga dengan Pengusaha</h5>
                                    <p>Maklumat yang berkaitan mungkin dikongsi antara Penjaga dengan Pengusaha apabila
                                        diperlukan untuk memudahkan urusan pengangkutan, mengurus langganan dan
                                        menyediakan perkhidmatan pengangkutan yang dipersetujui.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.2. Penyedia
                                        Perkhidmatan Pembayaran</h5>
                                    <p>Kami mungkin berkongsi maklumat transaksi yang diperlukan dengan gerbang
                                        pembayaran, institusi kewangan atau penyedia perkhidmatan pembayaran bagi
                                        memproses dan mengesahkan pembayaran Yuran Platform.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.3. Penyedia
                                        Teknologi dan Perkhidmatan</h5>
                                    <p>Kami mungkin menggunakan perkhidmatan pihak ketiga untuk menyokong operasi,
                                        penyelenggaraan, pengehosan, keselamatan dan pembangunan BAZRide. Penyedia
                                        perkhidmatan tersebut hanya boleh mengakses maklumat peribadi setakat yang
                                        diperlukan untuk melaksanakan perkhidmatan mereka, tertakluk kepada aturan yang
                                        bersesuaian.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.4. Pihak
                                        Berkuasa Undang-undang dan Kawal Selia</h5>
                                    <p>Kami mungkin mendedahkan maklumat peribadi apabila dikehendaki atau dibenarkan
                                        oleh undang-undang yang berkuat kuasa, perintah mahkamah, keperluan kawal selia
                                        atau permintaan sah daripada pihak berkuasa yang berkaitan.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.5. Perlindungan
                                        Hak dan Keselamatan</h5>
                                    <p>Kami mungkin mendedahkan maklumat apabila munasabah diperlukan untuk melindungi
                                        hak, harta, keselamatan atau kepentingan BAZRide, penggunanya atau pihak
                                        lain.</p>
                                    <h5 class="pt-2 font-extrabold text-[#10343a] dark:text-[#eef7f5]">7.6. Dengan
                                        Kebenaran Anda</h5>
                                    <p>Kami mungkin mendedahkan maklumat peribadi bagi tujuan lain apabila anda telah
                                        memberikan kebenaran atau apabila dibenarkan oleh undang-undang yang berkuat
                                        kuasa.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===8?null:8)" :aria-expanded="(all||sec===8)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>8. Perkhidmatan Pihak Ketiga dan Gerbang Pembayaran</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===8)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===8" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">8.1.</span> BAZRide
                                        mungkin menggunakan integrasi atau perkhidmatan pihak ketiga untuk menyokong
                                        fungsi platform tertentu, termasuk pemprosesan pembayaran, pengehosan,
                                        komunikasi dan operasi teknikal.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">8.2.</span> Apabila
                                        anda berinteraksi dengan perkhidmatan pihak ketiga, maklumat anda mungkin
                                        diproses mengikut dasar privasi dan terma pihak penyedia perkhidmatan tersebut.
                                    </p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">8.3.</span> Bagi
                                        pembayaran Invois Yuran Platform oleh Pengusaha kepada Pengendali, maklumat
                                        transaksi yang diperlukan boleh dihantar kepada penyedia gerbang pembayaran
                                        untuk memproses dan mengesahkan pembayaran tersebut.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">8.4.</span> BAZRide
                                        tidak mengawal amalan privasi, sistem atau aturan keselamatan pihak ketiga yang
                                        bertindak sebagai penyedia perkhidmatan bebas.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">8.5.</span> Pengguna
                                        digalakkan untuk menyemak dasar privasi dan terma yang terpakai bagi
                                        perkhidmatan pihak ketiga sebelum menggunakan perkhidmatan tersebut.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===9?null:9)" :aria-expanded="(all||sec===9)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>9. Kuki dan Teknologi Seumpamanya</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===9)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===9" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">9.1.</span> BAZRide
                                        mungkin menggunakan kuki atau teknologi seumpamanya bagi menyokong fungsi laman
                                        web dan platform.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">9.2.</span> Teknologi
                                        ini mungkin digunakan untuk:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Mengekalkan sesi dan pengesahan pengguna;</li>
                                        <li>Mengingati tetapan atau pilihan tertentu;</li>
                                        <li>Menyokong keselamatan platform;</li>
                                        <li>Memahami penggunaan laman web dan platform; dan</li>
                                        <li>Meningkatkan prestasi serta pengalaman pengguna.</li>
                                    </ul>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">9.3.</span> Anda
                                        mungkin boleh mengurus atau menyahaktifkan kuki melalui tetapan pelayar web
                                        anda. Walau bagaimanapun, penyahaktifan kuki tertentu mungkin menjejaskan
                                        ketersediaan atau fungsi sesetengah ciri BAZRide.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===10?null:10)"
                                        :aria-expanded="(all||sec===10)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>10. Penyimpanan dan Keselamatan Data</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===10)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===10" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">10.1.</span> Kami
                                        mengambil langkah teknikal dan organisasi yang munasabah untuk melindungi
                                        maklumat peribadi daripada akses, pendedahan, pengubahan, kehilangan,
                                        penyalahgunaan atau pemusnahan tanpa kebenaran.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">10.2.</span>
                                        Langkah-langkah ini mungkin termasuk kawalan akses, mekanisme pengesahan,
                                        pemantauan sistem dan amalan keselamatan lain yang bersesuaian dengan sifat
                                        maklumat yang dikendalikan.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">10.3.</span> Akses
                                        kepada maklumat peribadi dihadkan kepada individu dan penyedia perkhidmatan yang
                                        memerlukan akses tersebut bagi tujuan operasi yang sah.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">10.4.</span> Walaupun
                                        kami mengambil langkah yang munasabah untuk melindungi maklumat peribadi, tiada
                                        penghantaran elektronik, sistem penyimpanan atau platform dalam talian yang
                                        boleh dijamin selamat sepenuhnya.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">10.5.</span> Pengguna
                                        bertanggungjawab menjaga kerahsiaan kelayakan log masuk akaun masing-masing dan
                                        hendaklah memaklumkan kepada kami dengan segera sekiranya mengesyaki akaun
                                        mereka telah diakses tanpa kebenaran.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===11?null:11)"
                                        :aria-expanded="(all||sec===11)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>11. Tempoh Penyimpanan Maklumat Peribadi</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===11)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===11" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">11.1.</span> Kami
                                        menyimpan maklumat peribadi selama tempoh yang munasabah diperlukan untuk
                                        memenuhi tujuan maklumat tersebut dikumpulkan, termasuk pengurusan akaun,
                                        operasi platform, pengebilan, penyelesaian pertikaian dan pematuhan
                                        undang-undang.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">11.2.</span> Tempoh
                                        penyimpanan mungkin berbeza bergantung pada jenis maklumat, tujuan pemprosesan
                                        serta keperluan undang-undang atau kawal selia yang berkuat kuasa.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">11.3.</span> Apabila
                                        maklumat peribadi tidak lagi diperlukan, kami akan mengambil langkah yang
                                        munasabah untuk memadamkan, memusnahkan atau menyahkenal pasti maklumat
                                        tersebut, tertakluk kepada sebarang kewajipan undang-undang atau alasan yang sah
                                        yang memerlukan maklumat tersebut terus disimpan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===12?null:12)"
                                        :aria-expanded="(all||sec===12)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>12. Hak dan Pilihan Anda</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===12)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===12" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Tertakluk kepada undang-undang yang berkuat kuasa, anda mungkin mempunyai hak
                                        untuk:</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.1.</span> Memohon
                                        akses kepada maklumat peribadi yang disimpan berkaitan diri anda.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.2.</span> Memohon
                                        pembetulan terhadap maklumat peribadi yang tidak tepat, tidak lengkap atau tidak
                                        terkini.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.3.</span> Menarik
                                        balik kebenaran bagi aktiviti pemprosesan tertentu apabila pemprosesan tersebut
                                        berasaskan kebenaran, tertakluk kepada sekatan undang-undang atau kontrak yang
                                        berkuat kuasa.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.4.</span> Memohon
                                        maklumat mengenai cara maklumat peribadi anda diproses.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.5.</span>
                                        Mengemukakan kebimbangan atau aduan berkaitan pengendalian maklumat peribadi
                                        anda.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">12.6.</span> Memohon
                                        pemadaman maklumat peribadi tertakluk kepada undang-undang yang terpakai,
                                        kewajipan penyimpanan dan alasan yang sah untuk terus menyimpan maklumat
                                        tersebut.</p>
                                    <p>Permohonan mungkin tertakluk kepada pengesahan identiti dan keperluan munasabah
                                        yang lain. Sesetengah permohonan mungkin dihadkan sekiranya kami mempunyai
                                        kewajipan undang-undang atau alasan yang sah untuk terus menyimpan atau
                                        memproses maklumat tersebut.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===13?null:13)"
                                        :aria-expanded="(all||sec===13)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>13. Tanggungjawab Pengguna</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===13)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===13" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">13.1.</span> Pengguna
                                        bertanggungjawab memastikan maklumat peribadi yang diberikan melalui BAZRide
                                        adalah tepat, lengkap dan terkini.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">13.2.</span> Penjaga
                                        hendaklah memastikan bahawa mereka mempunyai kuasa yang sewajarnya untuk
                                        mengemukakan maklumat peribadi berkaitan Pelajar.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">13.3.</span> Pengusaha
                                        hendaklah mengendalikan maklumat peribadi yang diperoleh melalui BAZRide secara
                                        bertanggungjawab dan menggunakannya hanya bagi tujuan yang sah berkaitan
                                        perkhidmatan pengangkutan mereka.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">13.4.</span> Pengguna
                                        tidak boleh mengakses, mengumpulkan, mendedahkan atau menggunakan maklumat
                                        peribadi individu lain tanpa kuasa yang sewajarnya atau tujuan yang sah.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">13.5.</span> Pengguna
                                        hendaklah mengambil langkah yang munasabah untuk melindungi kelayakan log masuk
                                        akaun masing-masing dan menghalang akses tanpa kebenaran kepada akaun mereka.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===14?null:14)"
                                        :aria-expanded="(all||sec===14)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>14. Pemindahan Data ke Luar Negara</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===14)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===14" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">14.1.</span>
                                        Bergantung pada infrastruktur teknologi dan perkhidmatan pihak ketiga yang
                                        digunakan oleh BAZRide, maklumat peribadi mungkin disimpan atau diproses di luar
                                        Malaysia.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">14.2.</span> Sekiranya
                                        maklumat peribadi dipindahkan ke luar Malaysia, kami akan mengambil langkah yang
                                        munasabah untuk memastikan pemindahan tersebut dilaksanakan selaras dengan
                                        undang-undang dan keperluan perlindungan data yang berkuat kuasa.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===15?null:15)"
                                        :aria-expanded="(all||sec===15)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>15. Perubahan kepada Dasar Privasi Ini</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===15)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===15" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">15.1.</span> Kami
                                        mungkin mengemas kini atau meminda Dasar Privasi ini dari semasa ke semasa bagi
                                        mencerminkan perubahan terhadap perkhidmatan, amalan operasi, keperluan
                                        undang-undang atau keadaan lain yang berkaitan.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">15.2.</span> Sebarang
                                        versi yang dikemas kini akan diterbitkan melalui laman web atau platform
                                        BAZRide.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">15.3.</span> Dasar
                                        Privasi yang telah disemak akan berkuat kuasa mulai tarikh yang dinyatakan dalam
                                        dokumen yang dikemas kini tersebut.</p>
                                    <p><span class="font-bold text-[#10343a] dark:text-[#eef7f5]">15.4.</span> Pengguna
                                        digalakkan untuk menyemak Dasar Privasi ini dari semasa ke semasa bagi
                                        mengetahui bagaimana maklumat peribadi mereka dikendalikan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===16?null:16)"
                                        :aria-expanded="(all||sec===16)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>16. Hubungi Kami</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===16)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===16" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                                    <p>Sekiranya anda mempunyai sebarang pertanyaan, kebimbangan, permohonan atau aduan
                                        berkaitan Dasar Privasi ini atau pengendalian maklumat peribadi anda, anda boleh
                                        menghubungi kami melalui saluran komunikasi rasmi yang disediakan di laman web
                                        BAZRide.</p>
                                    <p>Sila rujuk halaman <b>Hubungi Kami</b> di laman web BAZRide untuk mendapatkan
                                        maklumat perhubungan terkini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div x-show="open==='terms'" x-data="{sec:null,all:false}">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold text-[#52707a] dark:text-[#93b3b0]">Tarikh
                                kemaskini: 15 Disember 2026</p>
                            <button type="button" x-on:click="all=!all" x-text="all?'Tutup semua':'Buka semua'"
                                    class="rounded-full border border-[#d3e8e5] px-3 py-1.5 text-xs font-bold transition hover:border-[#2fa19b] hover:text-[#2fa19b] dark:border-[#1e4543]">
                                Buka semua
                            </button>
                        </div>
                        <div
                            class="mt-4 divide-y divide-[#d3e8e5] overflow-hidden rounded-2xl border border-[#d3e8e5] dark:divide-[#1e4543] dark:border-[#1e4543]">
                            <div>
                                <button type="button" x-on:click="sec=(sec===1?null:1)" :aria-expanded="(all||sec===1)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>1. PENGENALAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===1)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===1" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p>Selamat datang ke BAZRide.</p>
                                    <p>BAZRIDE.com ("BAZRide", "kami" atau "milik kami") ialah platform dalam talian
                                        yang dimiliki dan dikendalikan oleh Mabo Tech Solutions. Platform ini
                                        menyediakan kemudahan digital bagi membantu pengurusan dan penyelarasan
                                        perkhidmatan pengangkutan bas dan van sekolah di Malaysia.</p>
                                    <p>BAZRide membolehkan pengusaha perkhidmatan pengangkutan ("Pengusaha") menguruskan
                                        operasi mereka, termasuk pendaftaran pelajar, laluan, langganan, invois dan
                                        urusan pentadbiran yang berkaitan.</p>
                                    <p>Ibu bapa dan penjaga ("Penjaga") pula boleh menggunakan platform ini untuk
                                        mencari Pengusaha perkhidmatan pengangkutan, menguruskan maklumat pelajar,
                                        membuat permohonan perkhidmatan pengangkutan dan menguruskan urusan pengangkutan
                                        pelajar.</p>
                                    <p>Terma dan Syarat Am ini ("Terma Am") menetapkan syarat yang mengawal akses dan
                                        penggunaan laman web, platform, ciri-ciri serta perkhidmatan berkaitan
                                        BAZRide.</p>
                                    <p>Dengan mendaftar Akaun atau mengakses atau menggunakan platform ini, anda
                                        bersetuju untuk mematuhi Terma Am ini serta mana-mana terma atau polisi lain
                                        yang terpakai kepada penggunaan BAZRide oleh anda.</p>
                                    <p>Sekiranya anda tidak bersetuju dengan Terma Am ini, anda tidak dibenarkan
                                        menggunakan platform ini.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===2?null:2)" :aria-expanded="(all||sec===2)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>2. DEFINISI DAN TAFSIRAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===2)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===2" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p>Dalam Terma Am ini, perkataan dan ungkapan berikut membawa maksud seperti yang
                                        dinyatakan di bawah:</p>
                                    <p><b>2.1 BAZRide</b> merujuk kepada platform dalam talian, laman web, perisian,
                                        sistem dan perkhidmatan digital berkaitan yang dimiliki dan dikendalikan oleh
                                        Mabo Tech Solutions.</p>
                                    <p><b>2.2 Pengendali</b> merujuk kepada Mabo Tech Solutions selaku pemilik dan
                                        pengendali platform BAZRide.</p>
                                    <p><b>2.3 Pengguna</b> merujuk kepada mana-mana individu atau organisasi yang
                                        mengakses atau menggunakan BAZRide, termasuk Pengusaha, Penjaga dan pengguna
                                        pentadbiran yang diberi kuasa.</p>
                                    <p><b>2.4 Pengusaha</b> merujuk kepada individu atau organisasi yang menawarkan
                                        perkhidmatan pengangkutan menggunakan bas atau van sekolah melalui BAZRide.</p>
                                    <p><b>2.5 Penjaga</b> merujuk kepada ibu bapa, penjaga sah atau individu lain yang
                                        diberi kuasa untuk menguruskan maklumat Pelajar dan mengatur perkhidmatan
                                        pengangkutan melalui BAZRide.</p>
                                    <p><b>2.6 Pelajar</b> merujuk kepada kanak-kanak atau individu yang urusan
                                        pengangkutannya diuruskan oleh Penjaga melalui BAZRide.</p>
                                    <p><b>2.7 Platform</b> merujuk kepada laman web, perisian, pangkalan data, ciri-ciri
                                        dan infrastruktur sokongan BAZRide.</p>
                                    <p><b>2.8 Perkhidmatan</b> merujuk kepada kemudahan digital dan perkhidmatan yang
                                        disediakan melalui platform BAZRide.</p>
                                    <p><b>2.9 Perkhidmatan Pengusaha</b> merujuk kepada perkhidmatan pengangkutan bas
                                        atau van sekolah sebenar yang ditawarkan dan dilaksanakan oleh Pengusaha.</p>
                                    <p><b>2.10 Akaun</b> merujuk kepada akaun berdaftar yang digunakan untuk mengakses
                                        platform BAZRide.</p>
                                    <p><b>2.11 Yuran Platform</b> merujuk kepada yuran yang dikenakan oleh BAZRide
                                        kepada Pengusaha bagi penggunaan platform, sebagaimana yang dinyatakan dalam
                                        Terma dan Syarat Pengusaha serta Maklumat Harga yang berkenaan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===3?null:3)" :aria-expanded="(all||sec===3)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>3. SKOP PLATFORM</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===3)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===3" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>3.1</b> BAZRide menyediakan kemudahan digital untuk membantu Pengusaha
                                        menguruskan operasi pengangkutan sekolah serta membolehkan Penjaga mengatur
                                        perkhidmatan pengangkutan bagi Pelajar.</p>
                                    <p><b>3.2</b> Bergantung pada ciri-ciri yang disediakan, platform ini boleh
                                        merangkumi:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Pendaftaran dan pengurusan Akaun Pengusaha.</li>
                                        <li>Pendaftaran dan pengurusan Akaun Penjaga.</li>
                                        <li>Pengurusan maklumat Pelajar.</li>
                                        <li>Pengurusan laluan dan hentian pengangkutan.</li>
                                        <li>Carian laluan dan permohonan perkhidmatan pengangkutan.</li>
                                        <li>Pengurusan langganan pengangkutan Pelajar.</li>
                                        <li>Pengurusan invois dan bil bulanan.</li>
                                        <li>Pengurusan rekod pembayaran dan transaksi yang berkaitan dengan penggunaan
                                            platform, termasuk rekod pembayaran Yuran Pengangkutan antara Penjaga dengan
                                            Pengusaha serta pembayaran Yuran Platform kepada BAZRide.
                                        </li>
                                        <li>Notifikasi serta kemudahan pentadbiran yang lain.</li>
                                    </ul>
                                    <p><b>3.3</b> Ciri-ciri yang boleh digunakan oleh seseorang Pengguna mungkin
                                        bergantung pada jenis Akaun dan perkhidmatan yang sedang disediakan melalui
                                        platform.</p>
                                    <p><b>3.4</b> BAZRide boleh menambah, mengubah atau menghentikan mana-mana ciri
                                        platform selaras dengan perkembangan platform. Sebarang perubahan tersebut, jika
                                        berkenaan, adalah tertakluk kepada terma dan keperluan operasi yang berkaitan.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===4?null:4)" :aria-expanded="(all||sec===4)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>4. SIFAT DAN PERANAN PERKHIDMATAN BAZRIDE</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===4)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===4" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>4.1</b> BAZRide menyediakan platform teknologi dan kemudahan pentadbiran bagi
                                        menyokong urusan antara Pengusaha dengan Penjaga.</p>
                                    <p><b>4.2</b> BAZRide bukan pengendali perkhidmatan pengangkutan bas atau van
                                        sekolah dan tidak menyediakan perkhidmatan pengangkutan kepada Pelajar.</p>
                                    <p><b>4.3</b> Perkhidmatan pengangkutan ditawarkan dan dilaksanakan secara
                                        berasingan oleh Pengusaha masing-masing.</p>
                                    <p><b>4.4</b> Sebarang perjanjian berkaitan perkhidmatan pengangkutan, termasuk
                                        pelaksanaan perkhidmatan, penetapan Yuran Pengangkutan dan tanggungjawab
                                        pembayaran, adalah dibuat secara langsung antara Pengusaha dengan Penjaga. Walau
                                        bagaimanapun, urusan pentadbiran seperti permohonan perkhidmatan, pengurusan
                                        langganan dan rekod berkaitan boleh dilaksanakan melalui platform BAZRide.</p>
                                    <p><b>4.5</b> BAZRide bukan pihak kepada sebarang perjanjian perkhidmatan
                                        pengangkutan antara Pengusaha dengan Penjaga. Peranan BAZRide terhad kepada
                                        penyediaan platform dan kemudahan digital yang berkaitan.</p>
                                    <p><b>4.6</b> Pengusaha bertanggungjawab sepenuhnya terhadap operasi pengangkutan
                                        masing-masing, termasuk pengurusan kenderaan, pemandu, urusan pengangkutan,
                                        kualiti perkhidmatan serta pematuhan terhadap undang-undang dan peraturan yang
                                        berkuat kuasa.</p>
                                    <p><b>4.7</b> Penjaga bertanggungjawab untuk meneliti maklumat yang disediakan dan
                                        menentukan kesesuaian seseorang Pengusaha sebelum membuat sebarang urusan
                                        pengangkutan.</p>
                                    <p><b>4.8</b> BAZRide menyediakan maklumat dan kemudahan bagi membantu Pengguna
                                        mencari serta menguruskan perkhidmatan pengangkutan. Walau bagaimanapun, BAZRide
                                        tidak menjamin tingkah laku, kebolehpercayaan, kesesuaian atau prestasi
                                        mana-mana Pengusaha.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===5?null:5)" :aria-expanded="(all||sec===5)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>5. KELAYAKAN DAN TANGGUNGJAWAB PENGGUNA</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===5)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===5" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>5.1</b> Pengguna hendaklah memberikan maklumat yang tepat, lengkap dan terkini
                                        semasa mendaftar atau menggunakan BAZRide.</p>
                                    <p><b>5.2</b> Pengguna hendaklah mempunyai keupayaan dan kuasa yang sah di sisi
                                        undang-undang untuk bersetuju dengan Terma Am ini.</p>
                                    <p><b>5.3</b> Mana-mana individu yang bertindak bagi pihak organisasi atau individu
                                        lain hendaklah mempunyai kuasa yang sewajarnya untuk berbuat demikian.</p>
                                    <p><b>5.4</b> Pengguna tidak dibenarkan mengemukakan maklumat palsu, mengelirukan,
                                        berbentuk penipuan atau tanpa kebenaran melalui platform.</p>
                                    <p><b>5.5</b> Pengguna bertanggungjawab memastikan maklumat yang diberikan melalui
                                        BAZRide sentiasa tepat dan dikemas kini.</p>
                                    <p><b>5.6</b> Pengguna hendaklah mematuhi undang-undang dan peraturan yang berkuat
                                        kuasa serta Terma Am ini semasa menggunakan platform.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===6?null:6)" :aria-expanded="(all||sec===6)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>6. PENDAFTARAN DAN KESELAMATAN AKAUN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===6)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===6" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>6.1</b> Sesetengah ciri BAZRide memerlukan Pengguna mendaftar Akaun terlebih
                                        dahulu.</p>
                                    <p><b>6.2</b> Pengguna bertanggungjawab memastikan maklumat log masuk dan butiran
                                        Akaun mereka sentiasa selamat dan sulit.</p>
                                    <p><b>6.3</b> Pengguna tidak dibenarkan berkongsi maklumat log masuk dengan individu
                                        yang tidak diberi kuasa atau membenarkan pihak lain mengakses Akaun mereka tanpa
                                        kebenaran sewajarnya.</p>
                                    <p><b>6.4</b> Pengguna hendaklah memaklumkan kepada BAZRide dengan segera sekiranya
                                        mengesyaki Akaun mereka telah diakses tanpa kebenaran atau digunakan secara
                                        tidak sah.</p>
                                    <p><b>6.5</b> BAZRide tidak bertanggungjawab terhadap kerugian yang timbul akibat
                                        kegagalan Pengguna menjaga keselamatan maklumat log masuk mereka, kecuali jika
                                        kerugian tersebut berpunca daripada pelanggaran kewajipan undang-undang oleh
                                        BAZRide sendiri.</p>
                                    <p><b>6.6</b> BAZRide boleh menjalankan siasatan, mengehadkan atau menggantung Akaun
                                        sekiranya terdapat aktiviti mencurigakan, isu keselamatan atau pelanggaran Terma
                                        Am ini.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===7?null:7)" :aria-expanded="(all||sec===7)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>7. PENGGUNAAN PLATFORM YANG DIBENARKAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===7)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===7" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>7.1</b> Pengguna hendaklah menggunakan BAZRide hanya untuk tujuan yang sah di
                                        sisi undang-undang dan selaras dengan fungsi platform.</p>
                                    <p><b>7.2</b> Pengguna tidak dibenarkan:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Menggunakan platform untuk aktiviti penipuan, menyalahi undang-undang atau
                                            tanpa kebenaran.
                                        </li>
                                        <li>Mengemukakan maklumat palsu, mengelirukan atau memperdaya.</li>
                                        <li>Mengakses atau cuba mengakses Akaun Pengguna lain tanpa kebenaran.</li>
                                        <li>Mengganggu keselamatan, integriti atau operasi platform.</li>
                                        <li>Cuba mendapatkan akses tanpa kebenaran kepada sistem, pangkalan data atau
                                            infrastruktur BAZRide.
                                        </li>
                                        <li>Memasukkan perisian hasad, kod berbahaya atau sebarang ancaman
                                            keselamatan.
                                        </li>
                                        <li>Melakukan kejuruteraan songsang, menyahkompilasi, menyalin atau cuba
                                            mendapatkan kod sumber platform, kecuali jika dibenarkan oleh undang-undang
                                            yang berkuat kuasa.
                                        </li>
                                        <li>Menggunakan alat automatik untuk mengumpul atau mengekstrak data daripada
                                            platform tanpa kebenaran bertulis terlebih dahulu.
                                        </li>
                                        <li>Menyamar sebagai individu, organisasi atau entiti lain.</li>
                                        <li>Menggunakan platform dengan cara yang boleh memudaratkan BAZRide, Pengguna
                                            lain atau pihak ketiga.
                                        </li>
                                    </ul>
                                    <p><b>7.3</b> BAZRide boleh menyiasat sebarang penyalahgunaan platform yang disyaki
                                        dan mengambil tindakan sewajarnya, termasuk mengehadkan atau menggantung akses
                                        Pengguna.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===8?null:8)" :aria-expanded="(all||sec===8)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>8. KANDUNGAN DAN MAKLUMAT PENGGUNA</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===8)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===8" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>8.1</b> Pengguna boleh mengemukakan, memuat naik atau menguruskan maklumat
                                        melalui BAZRide. Maklumat tersebut termasuk butiran peribadi, maklumat Pelajar,
                                        maklumat pengangkutan, maklumat laluan, invois dan rekod operasi lain.</p>
                                    <p><b>8.2</b> Pengguna bertanggungjawab terhadap ketepatan dan kesahihan maklumat
                                        yang dikemukakan.</p>
                                    <p><b>8.3</b> Pengguna hendaklah mempunyai hak, kebenaran atau kuasa yang sah untuk
                                        memberikan dan menguruskan maklumat melalui platform.</p>
                                    <p><b>8.4</b> Dengan mengemukakan maklumat melalui BAZRide, Pengguna membenarkan
                                        Pengendali mengumpul, memproses, menyimpan dan menggunakan maklumat tersebut
                                        setakat yang diperlukan bagi menyediakan, mengendalikan, menyelenggara dan
                                        menambah baik platform serta perkhidmatan berkaitannya. Semua pemprosesan
                                        maklumat peribadi hendaklah tertakluk kepada Dasar Privasi BAZRide dan
                                        undang-undang perlindungan data peribadi yang berkuat kuasa di Malaysia.</p>
                                    <p><b>8.5</b> Maklumat peribadi yang dikemukakan melalui BAZRide akan dikendalikan
                                        mengikut Dasar Privasi dan undang-undang perlindungan data peribadi yang berkuat
                                        kuasa di Malaysia.</p>
                                    <p><b>8.6</b> Pengguna tidak dibenarkan mengemukakan maklumat yang melanggar hak
                                        mana-mana individu atau organisasi lain.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===9?null:9)" :aria-expanded="(all||sec===9)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>9. KETERSEDIAAN DAN PENYELENGGARAAN PLATFORM</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===9)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===9" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>9.1</b> BAZRide mengambil langkah yang munasabah untuk memastikan platform
                                        sentiasa boleh diakses dan berfungsi dengan baik.</p>
                                    <p><b>9.2</b> Walau bagaimanapun, BAZRide tidak dapat menjamin bahawa platform akan
                                        sentiasa boleh diakses tanpa gangguan atau beroperasi tanpa sebarang ralat.</p>
                                    <p><b>9.3</b> Akses kepada platform mungkin terganggu disebabkan oleh:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Kerja penyelenggaraan berjadual.</li>
                                        <li>Naik taraf sistem atau penambahbaikan teknikal.</li>
                                        <li>Kegagalan pelayan atau infrastruktur.</li>
                                        <li>Masalah sambungan internet.</li>
                                        <li>Insiden keselamatan siber.</li>
                                        <li>Gangguan perkhidmatan pihak ketiga.</li>
                                        <li>Keadaan lain di luar kawalan munasabah BAZRide.</li>
                                    </ul>
                                    <p><b>9.4</b> BAZRide boleh mengehadkan akses buat sementara waktu kepada ciri
                                        tertentu atau keseluruhan platform apabila kerja penyelenggaraan, keselamatan
                                        atau teknikal diperlukan.</p>
                                    <p><b>9.5</b> Jika keadaan mengizinkan, BAZRide akan memberikan notis awal bagi
                                        kerja penyelenggaraan yang dijangka menjejaskan akses kepada platform dengan
                                        ketara.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===10?null:10)"
                                        :aria-expanded="(all||sec===10)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>10. PERKHIDMATAN DAN INTEGRASI PIHAK KETIGA</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===10)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===10" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>10.1</b> BAZRide mungkin menggunakan atau berintegrasi dengan perkhidmatan
                                        pihak ketiga bagi menyediakan ciri-ciri tertentu dalam platform.</p>
                                    <p><b>10.2</b> Perkhidmatan tersebut mungkin termasuk gerbang pembayaran, penyedia
                                        pengehosan, perkhidmatan komunikasi, penyedia notifikasi dan perkhidmatan
                                        teknologi luaran yang lain.</p>
                                    <p><b>10.3</b> Perkhidmatan pihak ketiga mungkin tertakluk kepada terma, syarat dan
                                        dasar privasi mereka sendiri. Pengguna mungkin perlu mematuhi terma tersebut
                                        apabila menggunakan perkhidmatan berkenaan.</p>
                                    <p><b>10.4</b> BAZRide tidak memiliki atau mengawal perkhidmatan pihak ketiga
                                        tersebut dan tidak bertanggungjawab terhadap operasi, ketersediaan atau dasar
                                        mereka secara berasingan.</p>
                                    <p><b>10.5</b> Pengguna yang mengakses atau menggunakan perkhidmatan pihak ketiga
                                        melalui BAZRide bertanggungjawab mematuhi terma yang ditetapkan oleh penyedia
                                        perkhidmatan berkenaan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===11?null:11)"
                                        :aria-expanded="(all||sec===11)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>11. PEMBAYARAN DAN TRANSAKSI KEWANGAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===11)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===11" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>11.1</b> Pembayaran dan transaksi kewangan yang berkaitan dengan BAZRide
                                        adalah tertakluk kepada aturan pembayaran dan terma tambahan yang berkenaan.</p>
                                    <p><b>11.2</b> Penjaga membayar Yuran Pengangkutan secara langsung kepada Pengusaha
                                        mengikut aturan yang dipersetujui antara mereka. Invois bagi perkhidmatan ini
                                        ialah Invois Pengangkutan yang dikeluarkan oleh Pengusaha kepada Penjaga.</p>
                                    <p><b>11.3</b> Pengusaha membayar Yuran Platform kepada Pengendali berdasarkan
                                        Invois Yuran Platform yang dikeluarkan oleh Pengendali kepada Pengusaha secara
                                        bulanan. Kadar dan kaedah pengiraan dinyatakan dalam Maklumat Harga serta Terma
                                        dan Syarat Pembayaran.</p>
                                    <p><b>11.4</b> BAZRide tidak mengutip, menerima, memegang atau menguruskan Yuran
                                        Pengangkutan bagi pihak Pengusaha. Sebarang pembayaran Yuran Pengangkutan oleh
                                        Penjaga dibuat secara langsung kepada Pengusaha mengikut kaedah pembayaran yang
                                        ditetapkan atau dipersetujui antara mereka.</p>
                                    <p><b>11.5</b> Sekiranya BAZRide menggunakan perkhidmatan pembayaran pihak ketiga
                                        untuk mengutip Yuran Platform, transaksi tersebut juga tertakluk kepada terma
                                        dan syarat penyedia perkhidmatan pembayaran berkenaan.</p>
                                    <p><b>11.6</b> Pemprosesan dan pengesahan pembayaran mungkin bergantung pada
                                        penyedia perkhidmatan pembayaran serta aturan perbankan yang berkaitan.</p>
                                    <p><b>11.7</b> Maklumat lanjut mengenai kaedah pembayaran, yuran dan prosedur
                                        pembayaran dinyatakan dalam Terma dan Syarat Pembayaran serta dokumen tambahan
                                        lain yang berkenaan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===12?null:12)"
                                        :aria-expanded="(all||sec===12)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>12. HAK HARTA INTELEK</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===12)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===12" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>12.1</b> Semua hak harta intelek berkaitan BAZRide, termasuk perisian, kod
                                        sumber, reka bentuk laman web, penjenamaan, logo, grafik, antara muka pengguna,
                                        dokumentasi dan bahan platform yang lain, adalah milik Pengendali atau pemberi
                                        lesen masing-masing.</p>
                                    <p><b>12.2</b> Terma Am ini tidak memberikan sebarang hak pemilikan kepada Pengguna
                                        terhadap harta intelek milik BAZRide.</p>
                                    <p><b>12.3</b> Pengguna diberikan hak yang terhad, bukan eksklusif, tidak boleh
                                        dipindah milik dan boleh ditarik balik untuk mengakses serta menggunakan
                                        platform bagi tujuan yang dibenarkan, tertakluk kepada Terma Am ini.</p>
                                    <p><b>12.4</b> Pengguna tidak dibenarkan menghasilkan semula, mengedar, mengubah
                                        suai, menjual atau mengeksploitasi harta intelek BAZRide untuk tujuan komersial
                                        tanpa kebenaran bertulis terlebih dahulu, kecuali jika dibenarkan oleh
                                        undang-undang yang berkuat kuasa.</p>
                                    <p><b>12.5</b> BAZRide boleh mengambil tindakan undang-undang yang sewajarnya
                                        terhadap sebarang penggunaan harta inteleknya tanpa kebenaran.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===13?null:13)"
                                        :aria-expanded="(all||sec===13)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>13. PRIVASI DAN PERLINDUNGAN DATA PERIBADI</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===13)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===13" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>13.1</b> BAZRide mengumpul dan memproses maklumat peribadi apabila diperlukan
                                        bagi menyediakan dan mengendalikan perkhidmatannya.</p>
                                    <p><b>13.2</b> Maklumat peribadi Pengguna akan dikendalikan mengikut Dasar Privasi
                                        BAZRide.</p>
                                    <p><b>13.3</b> Pengguna yang memberikan maklumat peribadi milik individu lain,
                                        termasuk Pelajar, hendaklah memastikan bahawa mereka mempunyai kuasa atau
                                        kebenaran yang diperlukan untuk berbuat demikian, jika dikehendaki oleh
                                        undang-undang yang berkuat kuasa.</p>
                                    <p><b>13.4</b> BAZRide mengambil langkah yang munasabah untuk melindungi maklumat
                                        peribadi daripada akses, pendedahan, pengubahan atau pemusnahan tanpa kebenaran.
                                    </p>
                                    <p><b>13.5</b> Pengumpulan, penggunaan, penyimpanan, pendedahan dan perlindungan
                                        maklumat peribadi adalah tertakluk kepada Dasar Privasi serta undang-undang
                                        perlindungan data peribadi yang berkuat kuasa di Malaysia.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===14?null:14)"
                                        :aria-expanded="(all||sec===14)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>14. HAD TANGGUNGJAWAB</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===14)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===14" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>14.1</b> Setakat yang dibenarkan oleh undang-undang yang berkuat kuasa,
                                        BAZRide tidak bertanggungjawab terhadap kerugian, kerosakan atau tuntutan yang
                                        timbul daripada:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Tindakan atau kecuaian Pengusaha atau wakil mereka.</li>
                                        <li>Pelaksanaan atau kegagalan melaksanakan perkhidmatan pengangkutan.</li>
                                        <li>Pertikaian antara Pengusaha dengan Penjaga.</li>
                                        <li>Maklumat tidak tepat atau mengelirukan yang dikemukakan oleh Pengguna.</li>
                                        <li>Akses tanpa kebenaran yang berpunca daripada kegagalan Pengguna menjaga
                                            keselamatan Akaun mereka.
                                        </li>
                                        <li>Gangguan yang disebabkan oleh perkhidmatan pihak ketiga atau keadaan di luar
                                            kawalan munasabah BAZRide.
                                        </li>
                                        <li>Penyalahgunaan platform atau pelanggaran Terma Am ini oleh Pengguna.</li>
                                    </ul>
                                    <p><b>14.2</b> BAZRide tidak menjamin bahawa platform akan memenuhi setiap keperluan
                                        Pengguna atau bahawa semua maklumat yang dipaparkan melalui platform akan
                                        sentiasa tepat, lengkap dan terkini.</p>
                                    <p><b>14.3</b> Tiada apa-apa dalam Terma Am ini yang mengecualikan atau mengehadkan
                                        tanggungjawab yang tidak boleh dikecualikan atau dihadkan di bawah undang-undang
                                        Malaysia.</p>
                                    <p><b>14.4</b> Sebarang tanggungjawab BAZRide yang diputuskan oleh undang-undang
                                        akan ditentukan berdasarkan undang-undang yang berkuat kuasa serta keadaan
                                        tuntutan berkenaan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===15?null:15)"
                                        :aria-expanded="(all||sec===15)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>15. TANGGUNG RUGI</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===15)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===15" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>15.1</b> Pengguna bersetuju untuk menanggung rugi Pengendali, wakil dan
                                        kakitangannya terhadap tuntutan, liabiliti, kerugian, kerosakan serta
                                        perbelanjaan munasabah yang timbul daripada:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Pelanggaran Terma Am ini oleh Pengguna.</li>
                                        <li>Penggunaan platform secara menyalahi undang-undang atau penyalahgunaan
                                            platform.
                                        </li>
                                        <li>Pengemukaan maklumat palsu, mengelirukan atau tanpa kebenaran.</li>
                                        <li>Pelanggaran hak pihak ketiga.</li>
                                        <li>Pelanggaran undang-undang atau peraturan yang berkuat kuasa.</li>
                                    </ul>
                                    <p><b>15.2</b> Kewajipan ini tidak terpakai setakat mana tuntutan atau kerugian
                                        tersebut berpunca daripada kecuaian, salah laku yang disengajakan atau
                                        pelanggaran kewajipan undang-undang oleh Pengendali.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===16?null:16)"
                                        :aria-expanded="(all||sec===16)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>16. PENGGANTUNGAN DAN PENAMATAN AKAUN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===16)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===16" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>16.1</b> BAZRide boleh mengehadkan, menggantung atau menamatkan akses Pengguna
                                        kepada platform sekiranya:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Pengguna melanggar Terma Am ini atau mana-mana terma tambahan yang
                                            berkenaan.
                                        </li>
                                        <li>Pengguna terlibat dalam aktiviti penipuan, menyalahi undang-undang atau
                                            mencurigakan.
                                        </li>
                                        <li>Pengguna menimbulkan risiko keselamatan atau operasi kepada platform.</li>
                                        <li>Pengguna memberikan maklumat palsu atau mengelirukan.</li>
                                        <li>Akses berterusan boleh mendedahkan BAZRide, Pengguna lain atau pihak ketiga
                                            kepada risiko undang-undang, kewangan atau keselamatan.
                                        </li>
                                    </ul>
                                    <p><b>16.2</b> Jika keadaan mengizinkan, BAZRide akan memaklumkan kepada Pengguna
                                        atau memberikan peluang untuk menyelesaikan isu berkenaan sebelum mengambil
                                        tindakan.</p>
                                    <p><b>16.3</b> BAZRide boleh mengambil tindakan serta-merta tanpa notis awal
                                        sekiranya perlu untuk melindungi platform, Pengguna atau pihak ketiga, atau bagi
                                        memenuhi kewajipan undang-undang.</p>
                                    <p><b>16.4</b> Pengguna boleh memohon penutupan Akaun mengikut prosedur penutupan
                                        Akaun yang ditetapkan oleh BAZRide.</p>
                                    <p><b>16.5</b> Penutupan atau penamatan Akaun tidak melepaskan Pengguna daripada
                                        sebarang kewajipan atau tanggungan yang masih belum diselesaikan sebelum Akaun
                                        ditutup atau ditamatkan.</p>
                                    <p><b>16.6</b> Mana-mana peruntukan yang dimaksudkan untuk terus berkuat kuasa
                                        selepas penamatan akan kekal terpakai. Ini termasuk peruntukan berkaitan harta
                                        intelek, bayaran tertunggak, tanggungjawab, tanggung rugi dan penyelesaian
                                        pertikaian.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===17?null:17)"
                                        :aria-expanded="(all||sec===17)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>17. PINDAAN TERMA AM</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===17)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===17" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>17.1</b> BAZRide boleh mengemas kini Terma Am ini dari semasa ke semasa
                                        apabila perlu.</p>
                                    <p><b>17.2</b> Versi terkini akan diterbitkan di laman web rasmi BAZRide bersama
                                        tarikh kuat kuasanya.</p>
                                    <p><b>17.3</b> Sekiranya sesuatu perubahan memberi kesan ketara terhadap hak atau
                                        kewajipan Pengguna, BAZRide akan mengambil langkah yang munasabah untuk
                                        memaklumkan Pengguna yang terlibat melalui platform, e-mel atau saluran
                                        komunikasi lain yang bersesuaian.</p>
                                    <p><b>17.4</b> Penggunaan BAZRide secara berterusan selepas Terma Am yang dikemas
                                        kini berkuat kuasa boleh dianggap sebagai penerimaan terhadap perubahan
                                        tersebut, setakat yang dibenarkan oleh undang-undang. Bagi perubahan yang
                                        memberi kesan ketara terhadap hak atau kewajipan Pengguna, BAZRide boleh meminta
                                        Pengguna memberikan persetujuan semula sebelum meneruskan penggunaan ciri atau
                                        perkhidmatan yang terlibat, jika diperlukan.</p>
                                    <p><b>17.5</b> Pengguna yang tidak bersetuju dengan perubahan penting boleh berhenti
                                        menggunakan platform dan memohon penutupan Akaun mengikut prosedur yang
                                        berkenaan.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===18?null:18)"
                                        :aria-expanded="(all||sec===18)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>18. UNDANG-UNDANG YANG TERPAKAI DAN PENYELESAIAN PERTIKAIAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===18)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===18" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>18.1</b> Terma Am ini ditadbir dan ditafsirkan mengikut undang-undang
                                        Malaysia.</p>
                                    <p><b>18.2</b> Pengguna bersetuju untuk mengambil langkah yang munasabah bagi
                                        menyelesaikan sebarang pertikaian yang timbul daripada Terma Am ini dengan
                                        menghubungi BAZRide secara langsung dan berusaha mencapai penyelesaian secara
                                        baik sebelum mengambil tindakan undang-undang selanjutnya.</p>
                                    <p><b>18.3</b> Sekiranya sesuatu pertikaian tidak dapat diselesaikan secara baik,
                                        perkara tersebut boleh dibawa ke mahkamah di Malaysia yang mempunyai bidang
                                        kuasa sewajarnya.</p>
                                    <p><b>18.4</b> Tiada apa-apa dalam seksyen ini yang menghalang mana-mana pihak
                                        daripada melaksanakan hak atau mendapatkan remedi yang tersedia di bawah
                                        undang-undang Malaysia.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===19?null:19)"
                                        :aria-expanded="(all||sec===19)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>19. KEBERASINGAN PERUNTUKAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===19)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===19" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>19.1</b> Sekiranya mana-mana peruntukan dalam Terma Am ini didapati tidak sah,
                                        menyalahi undang-undang atau tidak boleh dikuatkuasakan, peruntukan tersebut
                                        akan diubah setakat yang diperlukan supaya menjadi sah dan boleh dikuatkuasakan.
                                        Jika perkara tersebut tidak dapat dilakukan, peruntukan berkenaan akan
                                        dipisahkan daripada Terma Am ini.</p>
                                    <p><b>19.2</b> Peruntukan lain dalam Terma Am ini akan terus berkuat kuasa setakat
                                        yang dibenarkan oleh undang-undang.</p>
                                </div>
                            </div>
                            <div>
                                <button type="button" x-on:click="sec=(sec===20?null:20)"
                                        :aria-expanded="(all||sec===20)"
                                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-extrabold transition hover:text-[#2fa19b]">
                                    <span>20. KESELURUHAN PERJANJIAN DAN TERMA TAMBAHAN</span>
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 transition-transform"
                                         :class="(all||sec===20)?'rotate-180':''" fill="none" stroke="currentColor"
                                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </button>
                                <div x-show="all||sec===20" x-cloak x-transition.opacity.duration.200ms
                                     class="space-y-3 px-4 pb-4 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0] [&_b]:text-[#10343a] dark:[&_b]:text-[#eef7f5]">
                                    <p><b>20.1</b> Terma Am ini hendaklah dibaca bersama mana-mana terma tambahan,
                                        polisi dan notis yang terpakai kepada penggunaan BAZRide oleh Pengguna.</p>
                                    <p><b>20.2</b> Bergantung pada jenis Akaun dan cara Pengguna menggunakan platform,
                                        dokumen berikut juga mungkin terpakai:</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        <li>Terma dan Syarat Pengusaha.</li>
                                        <li>Terma dan Syarat Penjaga.</li>
                                        <li>Terma dan Syarat Pembayaran.</li>
                                        <li>Dasar Privasi.</li>
                                        <li>Polisi Pembatalan dan Bayaran Balik Pengusaha.</li>
                                        <li>Polisi Pembatalan dan Bayaran Balik Penjaga.</li>
                                        <li>Maklumat Harga.</li>
                                    </ul>
                                    <p><b>20.3</b> Sekiranya terdapat percanggahan antara Terma Am ini dengan mana-mana
                                        dokumen tambahan, dokumen tambahan tersebut akan mengatasi Terma Am ini bagi
                                        perkara khusus yang diperuntukkan di dalamnya, melainkan dinyatakan sebaliknya.
                                    </p>
                                    <p><b>20.4</b> Terma Am ini bersama dokumen tambahan yang berkenaan menetapkan
                                        syarat yang mengawal akses dan penggunaan BAZRide oleh Pengguna.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div x-show="open==='contact'">
                        <h4 class="mb-1 mt-5 font-extrabold first:mt-0">Emel</h4>
                        <p class="text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">support@bazride.com</p>
                        <h4 class="mb-1 mt-5 font-extrabold first:mt-0">Waktu operasi</h4>
                        <p class="text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">Isnin - Jumaat | 9 AM - 6 PM</p>
                        <h4 class="mb-1 mt-5 font-extrabold first:mt-0">Alamat</h4>
                        <p class="text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">
                            146, Persiaran Lapangan 1/1,<br/>
                            Taman Lapangan Jaya , 31350 Ipoh,<br/>
                            Perak</p>
                    </div>
                    <div x-show="open==='about'" class="space-y-8">

                        <section>
                            <span
                                class="inline-block rounded-full bg-[#fbbd38] px-3 py-1 text-[.7rem] font-extrabold uppercase tracking-widest text-[#10343a]">Mengenai BAZRIDE</span>
                            <h4 class="mt-3 text-2xl font-extrabold leading-tight sm:text-3xl">Pengenalan <span
                                    class="bg-[linear-gradient(transparent_62%,#fbbd38_62%)] dark:[text-shadow:0_1px_2px_rgba(10,31,34,.85),0_0_8px_rgba(10,31,34,.6)]">BAZRIDE</span>
                            </h4>
                            <p class="mt-3 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">BAZRIDE ialah
                                sebuah platform digital yang dibangunkan untuk memudahkan pengurusan perkhidmatan
                                pengangkutan sekolah serta menghubungkan Pengusaha bas dan van sekolah dengan ibu bapa
                                atau Penjaga.</p>
                            <p class="mt-3 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">Melalui BAZRIDE,
                                Pengusaha dapat menguruskan perkhidmatan pengangkutan mereka dengan lebih teratur,
                                manakala ibu bapa dan Penjaga boleh mencari serta mendapatkan maklumat berkaitan
                                perkhidmatan pengangkutan sekolah yang bersesuaian dengan keperluan mereka.</p>
                            <p class="mt-3 text-sm leading-relaxed text-[#52707a] dark:text-[#93b3b0]">BAZRIDE
                                dibangunkan dengan matlamat menjadikan urusan pengangkutan sekolah lebih mudah, teratur
                                dan mudah diakses melalui penggunaan teknologi.</p>
                        </section>

                        <section x-data="{s:false,tab:'op'}" x-intersect.once="s=true"
                                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-4'"
                                 class="transition-all duration-500 ease-out">
                            <h4 class="text-lg font-extrabold">Apa Yang BAZRIDE Tawarkan</h4>
                            <div class="mt-3 flex flex-wrap gap-2" role="tablist">
                                <button type="button" role="tab"
                                        class="rounded-full border px-4 py-2 text-sm font-bold transition"
                                        x-on:click="tab='op'"
                                        :class="tab==='op'?'border-[#2fa19b] bg-[#2fa19b] text-white':'border-[#d3e8e5] hover:border-[#2fa19b] dark:border-[#1e4543]'">
                                    🚌 Untuk Pengusaha
                                </button>
                                <button type="button" role="tab"
                                        class="rounded-full border px-4 py-2 text-sm font-bold transition"
                                        x-on:click="tab='pg'"
                                        :class="tab==='pg'?'border-[#2fa19b] bg-[#2fa19b] text-white':'border-[#d3e8e5] hover:border-[#2fa19b] dark:border-[#1e4543]'">
                                    👨‍👩‍👧 Untuk Ibu Bapa dan Penjaga
                                </button>
                            </div>
                            <div
                                class="mt-4 rounded-2xl border border-[#d3e8e5] bg-[#f4faf9] p-5 dark:border-[#1e4543] dark:bg-[#0a1f22]">
                                <ul x-show="tab==='op'" x-transition.opacity.duration.200ms class="space-y-3 text-sm">
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Menguruskan maklumat perkhidmatan pengangkutan.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Menguruskan maklumat pelajar dan laluan.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Menguruskan langganan perkhidmatan dan rekod pengebilan.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Memudahkan pengurusan operasi harian melalui platform digital.</span>
                                    </li>
                                </ul>
                                <ul x-show="tab==='pg'" x-cloak x-transition.opacity.duration.200ms
                                    class="space-y-3 text-sm">
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Mencari Pengusaha bas dan van sekolah.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Melihat maklumat perkhidmatan dan laluan yang ditawarkan.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Membuat permohonan perkhidmatan pengangkutan.</span>
                                    </li>
                                    <li class="flex items-start gap-3"><span
                                            class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-[#fbbd38] text-xs text-[#10343a]">✓</span><span>Menguruskan maklumat berkaitan perkhidmatan pengangkutan anak.</span>
                                    </li>
                                </ul>
                            </div>
                        </section>

                        <section x-data="{s:false}" x-intersect.once="s=true"
                                 :class="s?'opacity-100 translate-y-0':'opacity-0 translate-y-4'"
                                 class="transition-all duration-500 ease-out">
                            <div
                                class="flex items-start gap-3 rounded-2xl border border-[#fbbd38] bg-[#fbbd38]/10 p-4 text-sm leading-relaxed"
                                role="note">
                                <svg viewBox="0 0 24 24" class="mt-0.5 h-5 w-5 shrink-0 text-[#d99a00]" fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 11v5M12 8h.01"/>
                                </svg>
                                <p>BAZRIDE ialah jenama yang dimiliki dan dikendalikan oleh <b>Mabo Tech Solutions</b>.
                                    BAZRIDE merupakan platform teknologi dan bukan pengendali perkhidmatan pengangkutan.
                                    Semua perkhidmatan pengangkutan disediakan secara langsung oleh Pengusaha
                                    masing-masing.</p>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@livewireScripts
</body>
</html>
