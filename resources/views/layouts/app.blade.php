<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>@yield('title', 'AYE Bouquet & Gift Pati - Toko Bunga & Kado Estetik')</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}"/>
  <link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}"/>
  
  <!-- Local Material Symbols & Icons Font-Face (Offline-ready, zero text leak) -->
  <style>
    @font-face {
      font-family: 'Material Symbols Outlined';
      font-style: normal;
      font-weight: 100 700;
      src: url('/fonts/MaterialSymbolsOutlined.ttf') format('truetype');
      font-display: block;
    }
    @font-face {
      font-family: 'Material Icons';
      font-style: normal;
      font-weight: 400;
      src: url('/fonts/MaterialIcons-Regular.ttf') format('truetype');
      font-display: block;
    }
    .material-symbols-outlined, .material-icons {
      font-family: 'Material Symbols Outlined', 'Material Icons' !important;
      font-weight: normal;
      font-style: normal;
      font-size: 20px;
      line-height: 1;
      letter-spacing: normal;
      text-transform: none;
      display: inline-block;
      white-space: nowrap;
      word-wrap: normal;
      direction: ltr;
      vertical-align: middle;
      -webkit-font-feature-settings: 'liga';
      -webkit-font-smoothing: antialiased;
    }
    @layer base {
      html, body { margin: 0; padding: 0; }
      body { overscroll-behavior: none; }
    }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #FCFBF7; }
    ::-webkit-scrollbar-thumb { background: #F5D5CE; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #E78A86; }

    /* ========================================================
       UNIVERSAL ZERO-I-BEAM CURSOR & SELECTION LOCK
       Mencegah kursor I-beam text selection muncul di semua teks
       ======================================================== */
    *, *::before, *::after {
      cursor: default !important;
      user-select: none !important;
      -webkit-user-select: none !important;
      -moz-user-select: none !important;
      -ms-user-select: none !important;
      -webkit-user-drag: none !important;
    }

    /* Elemen yang wajib bisa diklik (Pointer Cursor 👆) */
    a, a *, 
    button, button *, 
    select, 
    [onclick], [onclick] *, 
    .cursor-pointer, .cursor-pointer *, 
    .btn-action, 
    input[type="submit"], 
    input[type="button"], 
    input[type="checkbox"], 
    input[type="radio"], 
    input[type="file"], 
    label, label *,
    summary, summary * {
      cursor: pointer !important;
    }

    /* Kursor teks 'I' HANYA dan KHUSUS di dalam kotak input & textarea tempat mengetik */
    input[type="text"], 
    input[type="email"], 
    input[type="password"], 
    input[type="number"], 
    input[type="search"], 
    input[type="tel"], 
    input[type="url"], 
    input[type="date"], 
    textarea, 
    [contenteditable="true"] {
      cursor: text !important;
      user-select: text !important;
      -webkit-user-select: text !important;
      -moz-user-select: text !important;
      -ms-user-select: text !important;
    }
    
    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-3px); }
    }
    @keyframes shimmerGradient {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    @keyframes pulseSoft {
      0%, 100% { opacity: 0.9; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.04); }
    }
    .animate-float-slow {
      animation: floatSlow 4s ease-in-out infinite;
    }
    .animate-shimmer-bar {
      background-size: 200% 200%;
      animation: shimmerGradient 6s ease infinite;
    }
    .luxe-card {
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .luxe-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px -8px rgba(74, 62, 57, 0.1);
    }
    .card-hover-luxe {
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .card-hover-luxe:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px -6px rgba(74, 62, 57, 0.08);
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(28px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInScale {
      from { opacity: 0; transform: translateY(24px) scale(0.96); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .animate-fade-in-up {
      animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-fade-in-scale {
      animation: fadeInScale 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-delay-100 { animation-delay: 150ms; }
    .animate-delay-200 { animation-delay: 300ms; }
    .animate-delay-300 { animation-delay: 450ms; }

    /* Artisanal Smooth Stagger & Scroll-Reveal System (Pop-up Item Bergerak Satu-Satu & Tenang) */
    .scroll-reveal,
    .stagger-item,
    .stagger-container article,
    #katalog-produk article,
    #flash-sale-section article,
    .reveal-card,
    .promo-card {
      opacity: 0;
      transform: translateY(34px) scale(0.985);
      transition: opacity 1.25s cubic-bezier(0.16, 1, 0.3, 1), transform 1.25s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .scroll-reveal.is-revealed,
    .stagger-item.is-revealed,
    .stagger-container article.is-revealed,
    #katalog-produk article.is-revealed,
    #flash-sale-section article.is-revealed,
    .reveal-card.is-revealed,
    .promo-card.is-revealed,
    article.is-revealed,
    a.category-pill.is-revealed {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    @keyframes shimmerBeam {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    .shimmer-gold-beam {
      background: linear-gradient(90deg, #b8860b 0%, #ffd700 25%, #ffb6c1 50%, #ffd700 75%, #b8860b 100%);
      background-size: 200% 100%;
      animation: shimmerBeam 3s linear infinite;
    }
    .hero-entrance-badge {
      animation: fadeInUp 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
    }
    .hero-entrance-title {
      animation: fadeInUp 1.5s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
    }
    .hero-entrance-desc {
      animation: fadeInUp 1.5s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
    }
    .hero-entrance-cta {
      animation: fadeInUp 1.6s cubic-bezier(0.16, 1, 0.3, 1) 0.75s both;
    }
    .hero-entrance-card {
      animation: fadeInScale 1.7s cubic-bezier(0.16, 1, 0.3, 1) 0.45s both;
    }
    /* Luxe Drawer Slide-Over System (Kanan) - Tanpa Blur Latar Belakang */
    .luxe-backdrop {
      background: rgba(74, 62, 57, 0.12);
    }
    .luxe-floating-sheet {
      box-shadow: 0 25px 60px -15px rgba(74, 62, 57, 0.25), 0 0 0 1px rgba(231, 138, 134, 0.2);
    }
    .luxe-kinetic-in {
      transform: translate3d(0, 0, 0) scale(1) !important;
      opacity: 1 !important;
    }
    .luxe-kinetic-out {
      transform: translate3d(3.5rem, 0.5rem, 0) scale(0.95) !important;
      opacity: 0 !important;
    }
    .luxe-spring {
      transition: transform 0.48s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.48s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    @keyframes shimmerGold {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    .shimmer-gold-beam {
      background: linear-gradient(90deg, #E8B4A0 0%, #D4A373 25%, #FDFBF7 50%, #D4A373 75%, #E8B4A0 100%);
      background-size: 200% 100%;
      animation: shimmerGold 5s infinite linear;
    }

    /* Artisanal Atelier Form System (Konsisten untuk Form Publik & Login) */
    .atelier-section,
    form .bg-surface-cream\/50 {
      background: linear-gradient(145deg, #FCF8F3 0%, #FAF1E7 58%, #FDF3EE 100%) !important;
      border-color: #E7D9CE !important;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 2px 10px -4px rgba(74, 62, 57, 0.05);
    }
    main form input[type="text"],
    main form input[type="email"],
    main form input[type="password"],
    main form input[type="number"],
    main form input[type="search"],
    main form textarea {
      background-color: #FCF7F0 !important;
      border-color: #E3D5C9 !important;
      transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    main form input:not([type="range"]):not([type="checkbox"]):not([type="radio"]):hover,
    main form textarea:hover {
      background-color: #FDF1EB !important;
      border-color: #DCA7A2 !important;
    }
    main form input:not([type="range"]):not([type="checkbox"]):not([type="radio"]):focus,
    main form textarea:focus {
      background-color: #FFFDFB !important;
      border-color: #944745 !important;
      box-shadow: 0 0 0 3px rgba(231, 138, 134, 0.22) !important;
      outline: none !important;
    }
  </style>

  <!-- Google Fonts fallback -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface": "#fff8f5",
            "surface-dim": "#ecd6ca",
            "surface-bright": "#fff8f5",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#fff1ea",
            "surface-container": "#ffeadf",
            "surface-container-high": "#fbe4d8",
            "surface-container-highest": "#f5ded2",
            "on-surface": "#251912",
            "on-surface-variant": "#544342",
            "inverse-surface": "#3b2e26",
            "inverse-on-surface": "#ffede4",
            "outline": "#877271",
            "outline-variant": "#d9c1bf",
            "surface-tint": "#944745",
            "primary": "#944745",
            "on-primary": "#ffffff",
            "primary-container": "#e78a86",
            "on-primary-container": "#662423",
            "secondary": "#4d644c",
            "on-secondary": "#ffffff",
            "secondary-container": "#cfeacb",
            "on-secondary-container": "#536a51",
            "tertiary": "#715954",
            "surface-ivory": "#FCFBF7",
            "surface-cream": "#F7F4EC",
            "blush-soft": "#FCEEE9",
            "blush-medium": "#F5D5CE",
            "rose-accent": "#E78A86",
            "sage-soft": "#E3ECE3",
            "sage-deep": "#8AA387",
            "sand-neutral": "#8C7A70",
            "espresso-deep": "#4A3E39",
            "whatsapp-green": "#25D366",
            "whatsapp-dark": "#128C7E",
            "border-delicate": "#EFE9DE",
            "surface-elevated": "#FFFFFF"
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            serif: ['"Playfair Display"', 'serif'],
          }
        }
      }
    };
  </script>
</head>
<body class="bg-surface font-sans text-on-surface antialiased flex flex-col min-h-screen pb-20 sm:pb-24 lg:pb-0 selection:bg-blush-medium selection:text-espresso-deep">

  <!-- Header / Navbar (Clean, Fixed, Non-overlapping) -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface-ivory/95 backdrop-blur-md border-b border-border-delicate shadow-[0_2px_12px_rgba(74,62,57,0.03)] h-20">
    <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex items-center justify-between gap-4">
      
      <!-- Brand Logo -->
      <a class="flex items-center gap-3 shrink-0 group" href="{{ route('etalase') }}">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo AYE Bouquet & Gift Pati" class="w-12 h-12 rounded-full object-contain p-0.5 bg-white shadow-sm ring-2 ring-blush-soft transition-transform group-hover:scale-105" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
        <div class="flex flex-col">
          <span class="font-serif text-base sm:text-lg font-bold text-espresso-deep tracking-tight leading-tight group-hover:text-primary transition-colors">AYE Bouquet & Gift</span>
          <span class="text-[10px] text-sand-neutral font-medium tracking-wider uppercase">Pati • Handmade Artistry</span>
        </div>
      </a>

      <!-- Right Group: Navigation Links & Announcement Button (Dekat & Harmonis) -->
      <div class="flex items-center gap-5 sm:gap-6 shrink-0">
        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-5 sm:gap-6">
          <a href="{{ route('etalase') }}" class="text-xs font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('etalase') && !request('kategori') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-espresso-deep' }}">
            Katalog Etalase
          </a>
          <a href="{{ route('promo.public') }}" class="text-xs font-semibold whitespace-nowrap transition-colors {{ request()->routeIs('promo.public') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-espresso-deep' }}">
            Promo & Diskon
          </a>
          <a href="{{ route('rekomendasi.ai') }}" class="text-xs font-semibold whitespace-nowrap inline-flex items-center gap-1.5 transition-colors {{ request()->routeIs('rekomendasi.ai') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-espresso-deep' }}">
            <span class="material-symbols-outlined text-[16px] text-primary">auto_awesome</span>
            <span>Rekomendasi AI Budget</span>
          </a>
          <a href="{{ route('etalase') }}#panduan-pemesanan" class="text-xs font-semibold whitespace-nowrap text-on-surface-variant hover:text-espresso-deep transition-colors">
            Panduan Pesan
          </a>
          <a href="#kontak-lokasi" class="text-xs font-semibold whitespace-nowrap text-on-surface-variant hover:text-espresso-deep transition-colors">
            Kontak & Lokasi
          </a>
        </nav>

        <!-- Elegant Subtle Divider between Nav Links and Announcement Icon -->
        <div class="hidden lg:block w-px h-5 bg-border-delicate"></div>

        <!-- Right Actions: Announcement Notification Icon & Admin Shortcut -->
        <div class="flex items-center gap-3 shrink-0">
          <!-- Notification / Info Toko Icon Button -->
          <button id="btnNotificationOpen" type="button" onclick="openAnnouncementModal()" class="relative p-2 rounded-full bg-surface-cream text-espresso-deep hover:bg-blush-soft transition-all border border-border-delicate flex items-center justify-center cursor-pointer shadow-xs group" title="Pemberitahuan Resmi Toko">
            <span class="material-symbols-outlined text-[20px] text-primary group-hover:scale-110 transition-transform pointer-events-none">campaign</span>
            @if(isset($activeAnnouncements) && $activeAnnouncements->isNotEmpty())
              <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full {{ $isStoreHoliday ? 'bg-primary' : 'bg-rose-accent' }} text-white text-[10px] font-bold flex items-center justify-center shadow-xs animate-pulse ring-2 ring-white pointer-events-none">
                {{ $activeAnnouncements->count() }}
              </span>
            @endif
          </button>

          @auth
            <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary text-white hover:bg-on-primary-container transition-all text-xs font-semibold shadow-sm">
              <span class="material-symbols-outlined text-[15px]">dashboard</span>
              <span>Dashboard</span>
            </a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  <!-- Flash Messages -->
  <div class="fixed top-24 right-6 z-50 flex flex-col gap-2 max-w-md pointer-events-none">
    @if(session('success'))
      <div class="pointer-events-auto bg-surface-elevated border-l-4 border-secondary p-4 rounded-xl shadow-lg flex items-start gap-3">
        <span class="material-symbols-outlined text-secondary">check_circle</span>
        <div class="text-xs text-espresso-deep font-medium">{{ session('success') }}</div>
      </div>
    @endif
    @if(session('error'))
      <div class="pointer-events-auto bg-surface-elevated border-l-4 border-primary p-4 rounded-xl shadow-lg flex items-start gap-3">
        <span class="material-symbols-outlined text-primary">error</span>
        <div class="text-xs text-espresso-deep font-medium">{{ session('error') }}</div>
      </div>
    @endif
  </div>

  <!-- Content Slot with Adequate Top Padding (pt-24 avoids any header overlap) -->
  <main class="w-full pt-24 flex-1">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer id="kontak-lokasi" class="w-full bg-surface-ivory border-t border-border-delicate pt-12 pb-10 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
      <!-- Pastikan induk menggunakan lg:grid-cols-12 (4 + 2 + 3 + 3 = 12 kolom sejajar) -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-8 mb-10">
        <!-- Kolom 1: Toko Brand Info (4/12) -->
        <div class="flex flex-col gap-3 lg:col-span-4">
          <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo AYE Bouquet" class="w-11 h-11 rounded-full object-contain p-0.5 bg-white shadow-sm ring-1 ring-border-delicate" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
            <div>
              <h3 class="font-serif text-base font-bold text-espresso-deep">AYE Bouquet & Gift</h3>
              <p class="text-[11px] text-sand-neutral uppercase tracking-wider">Toko Buket Pati, Jawa Tengah</p>
            </div>
          </div>
          <p class="text-xs text-sand-neutral leading-relaxed text-justify">
            Toko buket di Sukoharjo Ngulaan, Wedarijaksa, Pati. Menghadirkan buket satin awet selamanya, bunga artificial pastel, buket snack manis, buket uang rapi, dan buket kupu-kupu bercahaya LED.
          </p>
          <div class="flex items-center gap-2 pt-1">
            <a href="https://wa.me/628988049690" target="_blank" class="px-3 py-1.5 rounded-full bg-whatsapp-green/10 text-whatsapp-dark text-xs font-semibold flex items-center gap-1.5 hover:bg-whatsapp-green hover:text-white transition-colors">
              <span class="material-symbols-outlined text-[16px]">chat</span>
              <span>+62 898-8049-690</span>
            </a>
          </div>
        </div>

        <!-- Kolom 2: Eksplorasi Toko (2/12) -->
        <div class="flex flex-col gap-2 lg:col-span-2 lg:pl-2">
          <h4 class="font-serif text-sm font-bold text-espresso-deep mb-1">Eksplorasi Toko</h4>
          <a href="{{ route('etalase') }}" class="text-xs text-sand-neutral hover:text-espresso-deep transition-colors">Katalog Etalase</a>
          <a href="{{ route('promo.public') }}" class="text-xs text-sand-neutral hover:text-espresso-deep transition-colors">Promo & Diskon</a>
          <a href="{{ route('rekomendasi.ai') }}" class="text-xs text-primary font-medium hover:underline">Rekomendasi AI Budget</a>
          <a href="{{ route('etalase') }}#panduan-pemesanan" class="text-xs text-sand-neutral hover:text-espresso-deep transition-colors">Panduan Pesan</a>
        </div>

        <!-- Kolom 3: Layanan Pengambilan (3/12) -->
        <div class="flex flex-col gap-2.5 lg:col-span-3">
          <h4 class="font-serif text-sm font-bold text-espresso-deep mb-0.5">Layanan Pengambilan</h4>
          <div class="flex items-start gap-2 text-xs text-sand-neutral">
            <span class="material-symbols-outlined text-sage-accent text-[16px] mt-0.5 shrink-0">schedule</span>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-espresso-deep">Jam Operasional:</p>
              <p class="leading-relaxed"><span>Buka Setiap Hari</span><br/><span>Jam 08.00 – 20.00 WIB</span></p>
            </div>
          </div>
          <div class="flex items-start gap-2 text-xs text-sand-neutral">
            <span class="material-symbols-outlined text-sage-accent text-[16px] mt-0.5 shrink-0">storefront</span>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-espresso-deep">Pengambilan di Toko:</p>
              <p class="leading-relaxed text-justify">Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati.</p>
            </div>
          </div>
        </div>

        <!-- Kolom 4: Alamat Toko Resmi (3/12) -->
        <div class="flex flex-col gap-2.5 lg:col-span-3">
          <h4 class="font-serif text-sm font-bold text-espresso-deep mb-0.5">Alamat Toko Resmi</h4>
          <div class="flex items-start gap-2 text-xs text-sand-neutral">
            <span class="material-symbols-outlined text-primary text-[16px] mt-0.5 shrink-0">location_on</span>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-espresso-deep">Toko AYE Bouquet &amp; Gift</p>
              <p class="leading-relaxed text-justify">Ds. Sukoharjo Ngulaan RT 02/03, Kec. Wedarijaksa, Kabupaten Pati, Jawa Tengah 59152</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Copyright -->
      <div class="border-t border-border-delicate pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-sand-neutral">
        <p>&copy; {{ date('Y') }} AYE Bouquet & Gift. Hak Cipta Dilindungi.</p>
        <p>Sukoharjo Ngulaan, Wedarijaksa, Pati, Jawa Tengah</p>
      </div>
    </div>
  </footer>

  <!-- Mobile Bottom Sticky Navigation (Android & Phone Friendly, Safe-Area Aware) -->
  <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-surface-ivory/95 backdrop-blur-md border-t border-border-delicate px-2 py-2 flex items-center justify-around shadow-[0_-4px_16px_rgba(74,62,57,0.06)]" style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom, 0px));">
    <a href="{{ route('etalase') }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('etalase') && !request('kategori') ? 'text-primary' : 'text-sand-neutral hover:text-espresso-deep' }}">
      <span class="material-symbols-outlined text-[20px]">storefront</span>
      <span>Katalog</span>
    </a>
    <a href="{{ route('promo.public') }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('promo.public') ? 'text-primary' : 'text-sand-neutral hover:text-espresso-deep' }}">
      <span class="material-symbols-outlined text-[20px]">bolt</span>
      <span>Promo</span>
    </a>
    <button type="button" onclick="openAnnouncementModal()" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold text-sand-neutral hover:text-espresso-deep relative cursor-pointer">
      <span class="material-symbols-outlined text-[20px] text-primary">campaign</span>
      <span>Info Toko</span>
      @if(isset($activeAnnouncements) && $activeAnnouncements->isNotEmpty())
        <span class="absolute -top-1 right-2 min-w-3.5 h-3.5 px-0.5 rounded-full {{ $isStoreHoliday ? 'bg-primary' : 'bg-rose-accent' }} text-white text-[8px] font-bold flex items-center justify-center animate-pulse ring-1 ring-white">
          {{ $activeAnnouncements->count() }}
        </span>
      @endif
    </button>
    <a href="{{ route('rekomendasi.ai') }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('rekomendasi.ai') ? 'text-primary' : 'text-sand-neutral hover:text-espresso-deep' }}">
      <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
      <span>AI Budget</span>
    </a>
    <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20ingin%20konsultasi%20pemesanan%20buket" target="_blank" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold text-whatsapp-dark">
      <span class="material-symbols-outlined text-[20px]">chat</span>
      <span>WhatsApp</span>
    </a>
    @auth
      <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold text-primary">
        <span class="material-symbols-outlined text-[20px]">dashboard</span>
        <span>Admin</span>
      </a>
    @endauth
  </nav>

  <!-- ANNOUNCEMENT NOTIFICATION DRAWER (SLIDE-OVER DARI SISI KANAN) -->
  <div id="announcementModal" class="fixed inset-0 z-[75] hidden">
    <!-- Backdrop with Fade Animation -->
    <div id="announcementModalBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeAnnouncementModal()"></div>
    
    <!-- Drawer Panel Slide-over from Right -->
    <div id="announcementModalPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring border border-border-delicate">
      <!-- Top Shimmer Gold Beam -->
      <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

      <!-- Sticky Header -->
      <div class="sticky top-0 z-20 px-5 sm:px-6 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shadow-xs shrink-0">
            <span class="material-symbols-outlined text-[20px]">campaign</span>
          </div>
          <div>
            <h3 class="font-serif text-base font-bold text-espresso-deep leading-tight">Pemberitahuan Resmi Toko</h3>
            <p class="text-[11px] text-sand-neutral mt-0.5">Kabar dan informasi operasional AYE Bouquet & Gift Pati</p>
          </div>
        </div>
        <button type="button" onclick="closeAnnouncementModal()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer transition-colors hover:bg-blush-soft shrink-0" title="Tutup">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>

      <!-- Scrollable Body with Active Announcements -->
      <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-4 space-y-3.5 luxe-scrollbar">
        @if(isset($activeAnnouncements) && $activeAnnouncements->isNotEmpty())
          @foreach($activeAnnouncements as $ann)
            <div class="p-4 rounded-2xl border transition-all {{ $ann->type === 'libur' ? 'bg-blush-soft/70 border-primary/30 shadow-xs ring-1 ring-primary/10' : 'bg-surface-cream/50 border-border-delicate hover:border-rose-accent/40' }}">
              <div class="flex items-center justify-between mb-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold flex items-center gap-1 {{ $ann->badge_class }}">
                  <span class="material-symbols-outlined text-[13px]">{{ $ann->icon }}</span>
                  <span>{{ $ann->type_label }}</span>
                </span>
                <span class="text-[10px] text-sand-neutral flex items-center gap-1 font-medium">
                  <span class="material-symbols-outlined text-[12px]">schedule</span>
                  <span>{{ $ann->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                </span>
              </div>
              <h4 class="font-serif font-bold text-sm text-espresso-deep mb-1">{{ $ann->title }}</h4>
              <p class="text-xs text-sand-neutral leading-relaxed whitespace-pre-line">{{ $ann->content }}</p>
            </div>
          @endforeach
        @else
          <div class="py-12 text-center text-sand-neutral">
            <div class="w-12 h-12 rounded-full bg-surface-cream flex items-center justify-center mx-auto mb-2 text-sand-neutral">
              <span class="material-symbols-outlined text-2xl">check_circle</span>
            </div>
            <p class="font-bold text-espresso-deep text-sm">Belum Ada Pengumuman Khusus</p>
            <p class="text-xs text-sand-neutral mt-1">Toko buka normal setiap hari jam 08:00 - 20:00 WIB.</p>
          </div>
        @endif
      </div>

      <!-- Sticky Footer -->
      <div class="sticky bottom-0 z-20 px-5 sm:px-6 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-between gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
        <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20ingin%20tanya%20jadwal%20dan%20stok%20buket" target="_blank" class="flex-1 py-2.5 px-4 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-all text-center flex items-center justify-center gap-1.5 shadow-xs">
          <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
          </svg>
          <span>Tanya Admin via WhatsApp</span>
        </a>
        <button type="button" onclick="closeAnnouncementModal()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <script>
    function openAnnouncementModal() {
      const modal = document.getElementById('announcementModal');
      const panel = document.getElementById('announcementModalPanel');
      const backdrop = document.getElementById('announcementModalBackdrop');
      if (modal && panel) {
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
          if (backdrop) {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
          }
          panel.classList.remove('luxe-kinetic-out');
          panel.classList.add('luxe-kinetic-in');
        });
      }
    }

    function closeAnnouncementModal() {
      const modal = document.getElementById('announcementModal');
      const panel = document.getElementById('announcementModalPanel');
      const backdrop = document.getElementById('announcementModalBackdrop');
      if (panel) {
        if (backdrop) {
          backdrop.classList.remove('opacity-100');
          backdrop.classList.add('opacity-0');
        }
        panel.classList.remove('luxe-kinetic-in');
        panel.classList.add('luxe-kinetic-out');
        setTimeout(() => {
          if (modal) {
            modal.classList.add('hidden');
          }
        }, 450);
      } else if (modal) {
        modal.classList.add('hidden');
      }
    }
  </script>

  <!-- LUXURY SEQUENTIAL POP-UP SCROLL REVEAL ENGINE (Bergerak Satu Per Satu Saat Masuk Layar) -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const revealSelector = '.scroll-reveal, .stagger-container > article, #katalog-produk article, #flash-sale-section article, .reveal-card, .promo-card';
      const itemsToReveal = Array.from(document.querySelectorAll(revealSelector));

      const revealQueue = [];
      let queueTimer = null;

      function drainQueue() {
        if (revealQueue.length === 0) {
          queueTimer = null;
          return;
        }
        const nextEl = revealQueue.shift();
        if (nextEl && !nextEl.classList.contains('is-revealed')) {
          nextEl.classList.add('is-revealed');
        }
        queueTimer = setTimeout(drainQueue, 220);
      }

      function enqueueReveal(el) {
        if (el.dataset.queued === '1' || el.classList.contains('is-revealed')) return;
        el.dataset.queued = '1';
        revealQueue.push(el);
        if (!queueTimer) {
          queueTimer = setTimeout(drainQueue, 40);
        }
      }

      if ('IntersectionObserver' in window) {
        const cardObserver = new IntersectionObserver((entries, obs) => {
          const intersecting = entries
            .filter(e => e.isIntersecting)
            .sort((a, b) => {
              const ra = a.boundingClientRect;
              const rb = b.boundingClientRect;
              return Math.abs(ra.top - rb.top) > 12 ? ra.top - rb.top : ra.left - rb.left;
            });

          intersecting.forEach(entry => {
            enqueueReveal(entry.target);
            obs.unobserve(entry.target);
          });
        }, {
          threshold: 0.04,
          rootMargin: '0px 0px -15px 0px'
        });

        itemsToReveal.forEach(el => cardObserver.observe(el));
      } else {
        itemsToReveal.forEach(el => el.classList.add('is-revealed'));
      }

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          closeAnnouncementModal();
        }
      });
    });
  </script>

  @yield('scripts')
</body>
</html>
