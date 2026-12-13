<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>@yield('title', 'Admin Portal - AYE Bouquet & Gift Pati')</title>
  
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
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: #FCFBF7; }
    ::-webkit-scrollbar-thumb { background: #F5D5CE; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #E78A86; }
    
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
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(16px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.96); }
      to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in-up {
      animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-fade-in-scale {
      animation: fadeInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-delay-100 { animation-delay: 100ms; }
    .animate-delay-200 { animation-delay: 200ms; }
    .animate-delay-300 { animation-delay: 300ms; }

    /* Admin Artisanal Scroll-Reveal & Staggered Animations (Bergantian Satu-Satu di Owner & Karyawan) */
    .stagger-item,
    .luxe-card,
    .scroll-reveal,
    tbody tr {
      opacity: 0;
      transform: translateY(34px) scale(0.985);
      transition: opacity 1.25s cubic-bezier(0.16, 1, 0.3, 1),
                  transform 1.25s cubic-bezier(0.16, 1, 0.3, 1),
                  box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                  border-color 0.25s ease,
                  background-color 0.25s ease !important;
      will-change: opacity, transform;
    }
    .stagger-item.is-revealed,
    .luxe-card.is-revealed,
    .scroll-reveal.is-revealed,
    tbody tr.is-revealed {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    .luxe-card.is-revealed:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px -8px rgba(74, 62, 57, 0.1);
      transition-duration: 0.35s !important;
    }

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
    input[type="time"], 
    textarea, 
    [contenteditable="true"] {
      cursor: text !important;
      user-select: text !important;
      -webkit-user-select: text !important;
      -moz-user-select: text !important;
      -ms-user-select: text !important;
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
  <style>
    /* Ultra-Luxury Atelier Floating Sheet & Presentation */
    .luxe-ease {
      transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1) !important;
    }
    .luxe-scrollbar::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }
    .luxe-scrollbar::-webkit-scrollbar-track {
      background: transparent;
    }
    .luxe-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(140, 122, 112, 0.25);
      border-radius: 9999px;
    }
    .luxe-scrollbar::-webkit-scrollbar-thumb:hover {
      background: rgba(148, 71, 69, 0.5);
    }
    .luxe-backdrop {
      background: radial-gradient(circle at 85% 20%, rgba(231, 138, 134, 0.25) 0%, rgba(74, 62, 57, 0.65) 60%, rgba(37, 25, 18, 0.8) 100%) !important;
      backdrop-filter: blur(18px) !important;
      -webkit-backdrop-filter: blur(18px) !important;
    }
    .luxe-floating-sheet {
      box-shadow: 0 30px 80px -15px rgba(37, 25, 18, 0.4), 0 0 35px rgba(231, 138, 134, 0.12);
      border: 1px solid rgba(239, 233, 222, 0.9);
    }
    .luxe-kinetic-in {
      transform: translate3d(0, 0, 0) scale(1) !important;
      opacity: 1 !important;
    }
    .luxe-kinetic-out {
      transform: translate3d(3rem, 0.75rem, 0) scale(0.94) !important;
      opacity: 0 !important;
    }
    .luxe-spring {
      transition: transform 0.52s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.52s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }
    @keyframes shimmerGold {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    .shimmer-gold-beam {
      background: linear-gradient(90deg, transparent 0%, rgba(231,138,134,0.3) 25%, rgba(245,213,206,1) 50%, rgba(231,138,134,0.3) 75%, transparent 100%);
      background-size: 200% 100%;
      animation: shimmerGold 4s infinite linear;
    }
    .luxe-modal-pop {
      animation: luxeModalPop 0.38s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes luxeModalPop {
      0% {
        opacity: 0;
        transform: scale(0.93) translateY(10px);
      }
      100% {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    /* ========================================================
       ARTISANAL ATELIER FORM SYSTEM (Konsisten, Hangat & Elegan)
       Menghilangkan kesan form polos/putih saja di seluruh portal
       ======================================================== */
    .atelier-section,
    form .bg-surface-cream\/50 {
      background: linear-gradient(145deg, #FCF8F3 0%, #FAF1E7 58%, #FDF3EE 100%) !important;
      border-color: #E7D9CE !important;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 2px 10px -4px rgba(74, 62, 57, 0.05);
    }

    main form input[type="text"]:not(.luxe-skip-tint),
    main form input[type="email"]:not(.luxe-skip-tint),
    main form input[type="password"]:not(.luxe-skip-tint),
    main form input[type="number"]:not(.luxe-skip-tint),
    main form input[type="search"]:not(.luxe-skip-tint),
    main form input[type="tel"]:not(.luxe-skip-tint),
    main form input[type="url"]:not(.luxe-skip-tint),
    main form input[type="date"]:not(.luxe-skip-tint),
    main form textarea:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="text"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="email"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="password"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="number"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="search"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="tel"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="url"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="date"]:not(.luxe-skip-tint),
    .luxe-floating-sheet input[type="file"]:not(.luxe-skip-tint),
    .luxe-floating-sheet textarea:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="text"]:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="email"]:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="password"]:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="number"]:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="date"]:not(.luxe-skip-tint),
    .luxe-modal-pop input[type="file"]:not(.luxe-skip-tint),
    .luxe-modal-pop textarea:not(.luxe-skip-tint),
    .luxe-select-trigger {
      background-color: #FCF7F0 !important;
      border-color: #E3D5C9 !important;
      transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    main form input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):hover,
    main form textarea:hover,
    .luxe-floating-sheet input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):hover,
    .luxe-floating-sheet textarea:hover,
    .luxe-modal-pop input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):hover,
    .luxe-modal-pop textarea:hover,
    .luxe-select-trigger:not(:disabled):hover {
      background-color: #FDF1EB !important;
      border-color: #DCA7A2 !important;
    }

    main form input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):focus,
    main form textarea:focus,
    .luxe-floating-sheet input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):focus,
    .luxe-floating-sheet textarea:focus,
    .luxe-modal-pop input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):focus,
    .luxe-modal-pop textarea:focus,
    .luxe-select-trigger.is-open {
      background-color: #FFFDFB !important;
      border-color: #944745 !important;
      box-shadow: 0 0 0 3px rgba(231, 138, 134, 0.22) !important;
      outline: none !important;
    }

    .luxe-select-search {
      cursor: text !important;
      user-select: text !important;
      -webkit-user-select: text !important;
    }
  </style>
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen">

  <!-- Fixed Left Sidebar (Responsive with Mobile Drawer) -->
  <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-espresso-deep/40 z-40 lg:hidden hidden backdrop-blur-xs transition-opacity"></div>

  <aside id="adminSidebar" class="fixed left-0 top-0 h-full w-72 bg-surface-ivory z-50 flex flex-col justify-between border-r border-border-delicate shadow-lg lg:shadow-[0_1px_8px_rgba(74,62,57,0.04)] transition-transform duration-300 -translate-x-full lg:translate-x-0">
    <div class="flex flex-col">
      <!-- Atelier Brand & Role -->
      <div class="px-6 pt-5 pb-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
          <div class="relative shrink-0">
            <img src="{{ asset('images/logo.jpg') }}" alt="AYE Bouquet Logo" class="w-11 h-11 rounded-full object-contain p-0.5 bg-white shadow-sm ring-2 ring-blush-soft" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-secondary rounded-full ring-2 ring-surface-ivory"></span>
          </div>
          <div class="flex flex-col min-w-0">
            <span class="font-serif font-bold text-sm text-espresso-deep truncate">AYE Bouquet & Gift</span>
            <div class="flex items-center gap-1.5 mt-0.5">
              <span class="inline-block w-1.5 h-1.5 rounded-full bg-rose-accent"></span>
              <span class="text-[10px] text-rose-accent font-bold tracking-wider uppercase">{{ auth()->user()->role === 'owner' ? 'Owner Toko' : 'Karyawan Toko' }}</span>
            </div>
          </div>
        </div>
        <button onclick="toggleAdminSidebar()" class="lg:hidden text-sand-neutral hover:text-espresso-deep p-1 rounded-lg">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <div class="px-5 py-1">
        <div class="h-px w-full bg-border-delicate"></div>
      </div>

      <!-- Navigation Menu -->
      <nav class="flex flex-col gap-1 px-3 py-2 overflow-y-auto max-h-[calc(100vh-220px)]">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <span class="material-symbols-outlined text-[19px] shrink-0">grid_view</span>
          <span class="text-xs truncate">Dashboard</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <div class="flex items-center gap-3 min-w-0">
            <span class="material-symbols-outlined text-[19px] shrink-0">receipt_long</span>
            <span class="text-xs truncate">Manajemen Pesanan</span>
          </div>
          @php
            $activeCount = \App\Models\Order::whereIn('status', ['menunggu_pembayaran', 'diproses'])->count();
          @endphp
          @if($activeCount > 0)
            <span class="px-2 py-0.5 rounded-full bg-rose-accent text-white text-[10px] font-bold shrink-0">{{ $activeCount }}</span>
          @endif
        </a>

        <a href="{{ route('admin.materials.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.materials.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <div class="flex items-center gap-3 min-w-0">
            <span class="material-symbols-outlined text-[19px] shrink-0">inventory_2</span>
            <span class="text-xs truncate">Stok Bahan Baku</span>
          </div>
          @php
            $lowStockCount = \App\Models\Material::whereColumn('current_stock', '<=', 'minimum_stock')->count();
          @endphp
          @if($lowStockCount > 0)
            <span class="px-2 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold shrink-0">{{ $lowStockCount }}</span>
          @endif
        </a>

        <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.products.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <div class="flex items-center gap-3 min-w-0">
            <span class="material-symbols-outlined text-[19px] shrink-0">local_florist</span>
            <span class="text-xs truncate">Produk & Katalog</span>
          </div>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-sage-soft text-secondary text-[9px] font-bold shrink-0">
            <span class="material-symbols-outlined text-[11px]">auto_awesome</span>
            <span>AI</span>
          </span>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <span class="material-symbols-outlined text-[19px] shrink-0">category</span>
          <span class="text-xs truncate">Kategori Produk</span>
        </a>

        <a href="{{ route('admin.announcements.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.announcements.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
          <div class="flex items-center gap-3 min-w-0">
            <span class="material-symbols-outlined text-[19px] shrink-0">campaign</span>
            <span class="text-xs truncate">Pengumuman Toko</span>
          </div>
          @php
            $activeAnnounceCount = \App\Models\Announcement::where('is_active', true)->count();
          @endphp
          @if($activeAnnounceCount > 0)
            <span class="px-2 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold shrink-0">{{ $activeAnnounceCount }}</span>
          @endif
        </a>

        @if(auth()->user()->role === 'owner')
          <a href="{{ route('admin.promos.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.promos.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
            <span class="material-symbols-outlined text-[19px] shrink-0">loyalty</span>
            <span class="text-xs truncate">Diskon & Promo</span>
          </a>

          <a href="{{ route('admin.finance.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.finance.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
            <span class="material-symbols-outlined text-[19px] shrink-0">account_balance_wallet</span>
            <span class="text-xs truncate">Keuangan & Kas</span>
          </a>

          <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-cream hover:text-espresso-deep' }}">
            <span class="material-symbols-outlined text-[19px] shrink-0">manage_accounts</span>
            <span class="text-xs truncate">Kelola Akun User</span>
          </a>
        @endif

        <!-- Logout Action in Sidebar -->
        <div class="w-full mt-2 pt-2 border-t border-border-delicate">
          <button type="button" onclick="openLogoutModal()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl w-full text-left text-sand-neutral hover:bg-blush-soft hover:text-primary transition-all font-medium text-xs group cursor-pointer">
            <span class="material-symbols-outlined text-[19px] shrink-0 text-primary group-hover:translate-x-0.5 transition-transform">logout</span>
            <span class="truncate">Keluar / Logout</span>
          </button>
        </div>
      </nav>
    </div>

    <!-- Bottom Etalase Online Card -->
    <div class="p-3.5 bg-surface-cream/80 m-3.5 rounded-2xl border border-border-delicate">
      <div class="flex items-center gap-2 text-secondary mb-1">
        <span class="material-symbols-outlined text-[16px]">storefront</span>
        <span class="text-xs font-bold text-espresso-deep">Katalog Etalase Aktif</span>
      </div>
      <p class="text-[10px] text-sand-neutral mb-2 leading-relaxed">Lihat etalase pembeli langsung.</p>
      <a href="{{ route('etalase') }}" target="_blank" class="inline-flex items-center justify-center w-full py-1.5 px-3 rounded-full bg-surface-elevated text-espresso-deep text-xs font-semibold hover:bg-sage-soft transition-all shadow-sm">
        <span class="material-symbols-outlined text-[14px] mr-1 text-sage-deep">visibility</span>
        <span>Kunjungi Toko</span>
      </a>
    </div>
  </aside>

  <!-- Right Content Container -->
  <div class="lg:pl-72 flex flex-col min-h-screen">
    <!-- Topbar Header (h-16) -->
    <header class="fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface-ivory/95 backdrop-blur-md z-40 border-b border-border-delicate px-4 sm:px-8 flex items-center justify-between shadow-[0_1px_6px_rgba(74,62,57,0.03)]">
      <div class="flex items-center gap-2 sm:gap-3 min-w-0">
        <!-- Mobile Sidebar Toggle -->
        <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl text-espresso-deep hover:bg-surface-cream transition-colors" title="Buka Menu">
          <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-cream text-sand-neutral text-xs shrink-0">
          <span class="material-symbols-outlined text-[15px] text-primary shrink-0">location_on</span>
          <span class="text-espresso-deep font-medium">Wedarijaksa, Pati</span>
        </div>
        <span class="text-sand-neutral text-xs hidden md:inline">•</span>
        <span class="text-sand-neutral text-xs hidden md:inline truncate">Toko Buket Pati (Wedarijaksa)</span>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('rekomendasi.ai') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-elevated border border-border-delicate text-espresso-deep text-xs font-medium hover:bg-sage-soft transition-colors">
          <span class="material-symbols-outlined text-[15px] text-primary">auto_awesome</span>
          <span>Coba Rekomendasi AI</span>
        </a>

        <div class="h-4 w-px bg-border-delicate hidden sm:block"></div>

        <!-- User Profile Pill -->
        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <p class="text-xs font-bold text-espresso-deep leading-tight">{{ auth()->user()->name ?? 'Pengelola' }}</p>
            <p class="text-[10px] text-primary font-semibold capitalize">{{ auth()->user()->role === 'owner' ? 'Owner Toko' : 'Karyawan Toko' }}</p>
          </div>
          <div class="relative shrink-0">
            <img src="{{ auth()->user()->avatar ?? asset('images/logo.jpg') }}" alt="Profile" class="w-9 h-9 rounded-full object-cover ring-2 ring-rose-accent/40 shadow-xs" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
            <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-secondary rounded-full ring-2 ring-surface-ivory"></span>
          </div>
        </div>
      </div>
    </header>

    <!-- Flash Messages Toast -->
    <div class="fixed top-4 right-4 sm:right-6 z-50 flex flex-col gap-2 max-w-sm pointer-events-none transition-all duration-300" id="toastContainer">
      @if(session('success'))
        <div class="pointer-events-auto bg-surface-elevated border-l-4 border-secondary p-3.5 rounded-2xl shadow-xl flex items-start gap-3 border border-border-delicate">
          <span class="material-symbols-outlined text-secondary text-[20px] shrink-0">check_circle</span>
          <div class="text-xs text-espresso-deep font-medium">{{ session('success') }}</div>
        </div>
      @endif
      @if(session('error'))
        <div class="pointer-events-auto bg-surface-elevated border-l-4 border-primary p-3.5 rounded-2xl shadow-xl flex items-start gap-3 border border-border-delicate">
          <span class="material-symbols-outlined text-primary text-[20px] shrink-0">error</span>
          <div class="text-xs text-espresso-deep font-medium">{{ session('error') }}</div>
        </div>
      @endif
      @if($errors->any())
        <div class="pointer-events-auto bg-surface-elevated border-l-4 border-primary p-3.5 rounded-2xl shadow-xl flex items-start gap-3 border border-border-delicate">
          <span class="material-symbols-outlined text-primary text-[20px] shrink-0">warning</span>
          <div class="text-xs text-espresso-deep font-medium">
            <p class="font-bold mb-1">Gagal menyimpan data:</p>
            <ul class="list-disc pl-4 space-y-0.5">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif
    </div>
    <script>
      setTimeout(function() {
        var t = document.getElementById('toastContainer');
        if (t) {
          t.style.opacity = '0';
          t.style.transform = 'translateY(-10px)';
          setTimeout(function() { t.remove(); }, 400);
        }
      }, 4000);
    </script>

    <!-- Main Content Area with pt-24 -->
    <main class="w-full pt-24 bg-surface flex-1 pb-12">
      @yield('content')
    </main>
  </div>

  <script>
    function toggleAdminSidebar() {
      const sidebar = document.getElementById('adminSidebar');
      const backdrop = document.getElementById('adminSidebarBackdrop');
      const isOpen = !sidebar.classList.contains('-translate-x-full');
      if (isOpen) {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      } else {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      }
    }

    // Global ESC Key Listener to smoothly dismiss any active drawer/modal
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' || e.key === 'Esc') {
        if (typeof closeProductDrawer === 'function' && !document.getElementById('productDrawer')?.classList.contains('hidden')) {
          closeProductDrawer();
        } else if (typeof closeDrawer === 'function' && !document.getElementById('categoryDrawer')?.classList.contains('hidden')) {
          closeDrawer();
        } else if (typeof closeCreateMaterialDrawer === 'function' && !document.getElementById('createMaterialDrawer')?.classList.contains('hidden')) {
          closeCreateMaterialDrawer();
        } else if (typeof closePromoDrawer === 'function' && !document.getElementById('promoDrawer')?.classList.contains('hidden')) {
          closePromoDrawer();
        } else if (typeof closeOrderDrawer === 'function' && !document.getElementById('orderDrawer')?.classList.contains('hidden')) {
          closeOrderDrawer();
        } else if (typeof closeTransactionModal === 'function' && !document.getElementById('transactionModal')?.classList.contains('hidden')) {
          closeTransactionModal();
        } else if (typeof closeUserDrawer === 'function' && !document.getElementById('userDrawer')?.classList.contains('hidden')) {
          closeUserDrawer();
        } else if (typeof closeAdjustModal === 'function' && !document.getElementById('adjustModal')?.classList.contains('hidden')) {
          closeAdjustModal();
        } else if (typeof closeProofModal === 'function' && !document.getElementById('proofModal')?.classList.contains('hidden')) {
          closeProofModal();
        } else if (typeof closeFinanceProofModal === 'function' && !document.getElementById('financeProofModal')?.classList.contains('hidden')) {
          closeFinanceProofModal();
        } else if (typeof closeManageCategoryModal === 'function' && !document.getElementById('manageCategoryModal')?.classList.contains('hidden')) {
          closeManageCategoryModal();
        } else if (typeof closeManageUnitModal === 'function' && !document.getElementById('manageUnitModal')?.classList.contains('hidden')) {
          closeManageUnitModal();
        }
      }
    });

    /* ==========================================================================
       SMART IDLE AUTO-LOGOUT SECURITY SYSTEM (Sesi Kasir & Finansial Ketat)
       Batas Inaktivitas: 2 Menit (120 detik). Peringatan muncul 30 detik sebelum logout.
       ========================================================================== */
    (function() {
      const IDLE_TIMEOUT_MS = 2 * 60 * 1000; // 2 menit total inaktivitas
      const WARNING_TIME_MS = 30 * 1000;     // Peringatan hitung mundur 30 detik
      let lastActivity = Date.now();
      let warningShown = false;
      let countdownInterval = null;

      function resetIdleTimer() {
        lastActivity = Date.now();
        if (warningShown) {
          hideIdleWarning();
        }
      }

      // Anti-Back Browser BFCache: Jika ditekan tombol 'Kembali' setelah logout, otomatis reload & mental ke login
    window.addEventListener('pageshow', function(event) {
      if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
        window.location.reload();
      }
    });

    // Deteksi interaksi pengguna (mouse, keyboard, sentuhan, scroll)
      ['mousedown', 'mousemove', 'keydown', 'scroll', 'touchstart'].forEach(function(evt) {
        window.addEventListener(evt, resetIdleTimer, { passive: true });
      });

      function checkIdleState() {
        const idleDuration = Date.now() - lastActivity;

        if (idleDuration >= IDLE_TIMEOUT_MS) {
          // Waktu habis -> langsung logout otomatis
          window.location.href = "{{ route('logout') }}?reason=idle";
        } else if (idleDuration >= (IDLE_TIMEOUT_MS - WARNING_TIME_MS)) {
          // Menjelang habis -> tampilkan peringatan countdown
          if (!warningShown) {
            showIdleWarning();
          }
          const remainingSec = Math.max(0, Math.ceil((IDLE_TIMEOUT_MS - idleDuration) / 1000));
          const secEl = document.getElementById('idleCountdownSec');
          if (secEl) secEl.textContent = remainingSec;
        }
      }

      function showIdleWarning() {
        warningShown = true;
        const modal = document.getElementById('idleWarningModal');
        if (modal) {
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        }
      }

      function hideIdleWarning() {
        warningShown = false;
        const modal = document.getElementById('idleWarningModal');
        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      }

      window.stayLoggedIn = function() {
        resetIdleTimer();
      };

      // Interval pemeriksaan setiap 1 detik
      setInterval(checkIdleState, 1000);
    })();
  </script>

  <!-- IDLE TIMEOUT WARNING MODAL (Keamanan Sesi Kasir & Finansial) -->
  <div id="idleWarningModal" class="fixed inset-0 z-[100] bg-espresso-deep/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-surface-elevated rounded-3xl max-w-sm w-full p-6 border border-border-delicate shadow-2xl text-center space-y-4 luxe-modal-pop">
      <div class="w-14 h-14 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mx-auto shadow-xs border border-primary/20">
        <span class="material-symbols-outlined text-3xl animate-pulse">lock_clock</span>
      </div>
      <div>
        <h3 class="font-serif text-lg font-bold text-espresso-deep">Peringatan Keamanan Sesi</h3>
        <p class="text-xs text-sand-neutral mt-1 leading-relaxed">
          Tidak ada aktivitas terdeteksi. Sesi pengelola Anda akan otomatis keluar dalam <span id="idleCountdownSec" class="font-bold text-primary text-sm">30</span> detik demi menjaga keamanan data toko.
        </p>
      </div>
      <div class="flex items-center gap-2 pt-2">
        <a href="{{ route('logout') }}" class="flex-1 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-all text-center">
          Keluar Sekarang
        </a>
        <button type="button" onclick="stayLoggedIn()" class="flex-1 px-4 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md transition-all">
          Lanjutkan Sesi
        </button>
      </div>
    </div>
  </div>
  <!-- CUSTOM LOGOUT CONFIRMATION MODAL (Boutique Warm Pastel Aesthetic) -->
  <div id="logoutConfirmModal" class="fixed inset-0 z-[100] bg-espresso-deep/60 backdrop-blur-sm hidden items-center justify-center p-4 transition-opacity duration-300">
    <div class="bg-surface-elevated rounded-3xl max-w-sm w-full p-6 border border-border-delicate shadow-2xl text-center space-y-4 luxe-modal-pop">
      <div class="w-14 h-14 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mx-auto shadow-xs border border-primary/20">
        <span class="material-symbols-outlined text-3xl">logout</span>
      </div>
      <div>
        <h3 class="font-serif text-lg font-bold text-espresso-deep">Konfirmasi Keluar Sistem</h3>
        <p class="text-xs text-sand-neutral mt-1 leading-relaxed">
          Apakah Anda yakin ingin mengakhiri sesi pengelola toko ini? Anda perlu memasukkan username &amp; kata sandi kembali untuk mengakses dashboard.
        </p>
      </div>
      <div class="flex items-center gap-2.5 pt-2">
        <button type="button" onclick="closeLogoutModal()" class="flex-1 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-surface-elevated transition-all border border-border-delicate cursor-pointer">
          Batal
        </button>
        <form method="POST" action="{{ route('logout') }}" class="flex-1 inline">
          @csrf
          <button type="submit" class="w-full px-4 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md transition-all flex items-center justify-center gap-1.5 cursor-pointer hover:scale-102">
            <span class="material-symbols-outlined text-[16px]">logout</span>
            <span>Ya, Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- UNIVERSAL ATELIER DELETE CONFIRMATION MODAL (Boutique Luxury Aesthetic - Zero Browser Native Alert) -->
  <div id="universalDeleteModal" class="fixed inset-0 z-[120] bg-espresso-deep/60 backdrop-blur-sm hidden items-center justify-center p-4 transition-all duration-300">
    <div class="bg-surface-elevated rounded-3xl max-w-sm w-full p-6 border border-border-delicate shadow-2xl text-center space-y-4 luxe-modal-pop">
      <div class="w-14 h-14 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mx-auto shadow-xs border border-primary/20">
        <span class="material-symbols-outlined text-3xl">delete_forever</span>
      </div>
      <div>
        <h3 id="universalDeleteTitle" class="font-serif text-lg font-bold text-espresso-deep">Konfirmasi Hapus Data</h3>
        <p id="universalDeleteMessage" class="text-xs text-sand-neutral mt-1.5 leading-relaxed">
          Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
        </p>
      </div>
      <div class="flex items-center gap-2.5 pt-2">
        <button type="button" onclick="closeUniversalDeleteModal()" class="flex-1 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-all border border-border-delicate cursor-pointer">
          Batal
        </button>
        <button type="button" onclick="executeUniversalDelete()" class="flex-1 px-4 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md transition-all flex items-center justify-center gap-1.5 cursor-pointer hover:scale-102">
          <span class="material-symbols-outlined text-[16px]">delete</span>
          <span>Ya, Hapus</span>
        </button>
      </div>
    </div>
  </div>

  <script>
    let activeDeleteForm = null;

    function openUniversalDeleteModal(form, message = 'Apakah Anda yakin ingin menghapus data ini?', title = 'Konfirmasi Hapus Data') {
      activeDeleteForm = form;
      document.getElementById('universalDeleteTitle').textContent = title || 'Konfirmasi Hapus Data';
      document.getElementById('universalDeleteMessage').textContent = message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
      const modal = document.getElementById('universalDeleteModal');
      if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }
    }

    function closeUniversalDeleteModal() {
      const modal = document.getElementById('universalDeleteModal');
      if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
      activeDeleteForm = null;
    }

    function executeUniversalDelete() {
      if (activeDeleteForm) {
        activeDeleteForm.dataset.confirmed = 'true';
        activeDeleteForm.submit();
      }
      closeUniversalDeleteModal();
    }

    document.getElementById('universalDeleteModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeUniversalDeleteModal();
      }
    });

    // Global Interceptor: Menangkap form DELETE / data-confirm secara otomatis tanpa native browser alert
    document.addEventListener('submit', function(e) {
      const form = e.target;
      if (form.dataset.confirmed === 'true') {
        return true;
      }
      const methodInput = form.querySelector('input[name="_method"]');
      const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-confirm');
      if (isDelete) {
        e.preventDefault();
        const message = form.getAttribute('data-confirm') || form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
        const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Hapus Data';
        openUniversalDeleteModal(form, message, title);
      }
    }, true);

    function openLogoutModal() {
      const modal = document.getElementById('logoutConfirmModal');
      if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }
    }

    function closeLogoutModal() {
      const modal = document.getElementById('logoutConfirmModal');
      if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
    }

    document.getElementById('logoutConfirmModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeLogoutModal();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeLogoutModal();
        closeUniversalDeleteModal();
      }
    });
  </script>

  <!-- Keep non-negative number fields from accepting a minus sign while typing/pasting. -->
  <script>
    (() => {
      const numberInputSelector = 'input[type="number"]';

      const clampNegativeNumber = (input) => {
        if (input.value === '') return;

        const value = Number(input.value);
        if (Number.isFinite(value) && value < 0) {
          input.value = input.min || '0';
        }
      };

      document.addEventListener('keydown', (event) => {
        if (event.target.matches?.(numberInputSelector) && (event.key === '-' || event.key === 'Subtract')) {
          event.preventDefault();
        }
      });

      document.addEventListener('input', (event) => {
        if (event.target.matches?.(numberInputSelector)) {
          clampNegativeNumber(event.target);
        }
      });

      document.addEventListener('paste', (event) => {
        if (!event.target.matches?.(numberInputSelector)) return;

        requestAnimationFrame(() => clampNegativeNumber(event.target));
      });
    })();
  </script>

  <!-- ADMIN ARTISANAL SCROLL REVEAL ENGINE (Konsisten & Halus di seluruh halaman admin) -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const revealEls = Array.from(document.querySelectorAll('.luxe-card, .stagger-item, .scroll-reveal, table tbody tr'));
      const adminQueue = [];
      let adminTimer = null;

      function drainAdminQueue() {
        if (adminQueue.length === 0) {
          adminTimer = null;
          return;
        }
        const el = adminQueue.shift();
        if (el && !el.classList.contains('hidden') && !el.classList.contains('is-revealed')) {
          el.classList.add('is-revealed');
        }
        adminTimer = setTimeout(drainAdminQueue, 220);
      }

      function enqueueAdmin(el) {
        if (el.classList.contains('hidden') || el.dataset.queued === '1' || el.classList.contains('is-revealed')) return;
        el.dataset.queued = '1';
        adminQueue.push(el);
        if (!adminTimer) {
          adminTimer = setTimeout(drainAdminQueue, 35);
        }
      }

      if (!('IntersectionObserver' in window)) {
        revealEls.forEach(el => el.classList.add('is-revealed'));
      } else {
        const adminObserver = new IntersectionObserver((entries, observer) => {
          const visible = entries
            .filter(e => e.isIntersecting && !e.target.classList.contains('hidden'))
            .sort((a, b) => {
              const ra = a.boundingClientRect;
              const rb = b.boundingClientRect;
              return Math.abs(ra.top - rb.top) > 12 ? ra.top - rb.top : ra.left - rb.left;
            });

          visible.forEach(entry => {
            enqueueAdmin(entry.target);
            observer.unobserve(entry.target);
          });
        }, { threshold: 0.04, rootMargin: '0px 0px -10px 0px' });

        revealEls.forEach(el => adminObserver.observe(el));
      }

      if (typeof window.initLuxeSelects === 'function') {
        window.initLuxeSelects();
      }
    });

    (function() {
      let activePortal = null;
      let activeSelect = null;
      let hookedPrototype = false;

      function ensureProtoHooks() {
        if (hookedPrototype) return;
        hookedPrototype = true;

        const valDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        if (valDesc && valDesc.configurable) {
          Object.defineProperty(HTMLSelectElement.prototype, 'value', {
            get() {
              return valDesc.get.call(this);
            },
            set(newVal) {
              valDesc.set.call(this, newVal);
              if (typeof this._luxeSync === 'function') this._luxeSync();
            }
          });
        }

        const disDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'disabled');
        if (disDesc && disDesc.configurable) {
          Object.defineProperty(HTMLSelectElement.prototype, 'disabled', {
            get() {
              return disDesc.get.call(this);
            },
            set(isDis) {
              disDesc.set.call(this, isDis);
              if (typeof this._luxeSync === 'function') this._luxeSync();
            }
          });
        }
      }

      function closePortal() {
        if (activePortal) {
          activePortal.remove();
          activePortal = null;
        }
        if (activeSelect && activeSelect._luxeTrigger) {
          activeSelect._luxeTrigger.classList.remove('is-open');
        }
        activeSelect = null;
      }

      function inferSelectTitle(sel) {
        if (sel.getAttribute('data-luxe-title')) return sel.getAttribute('data-luxe-title');
        const luxeWrap = sel.closest('.luxe-select-wrapper');
        let container = luxeWrap ? luxeWrap.parentElement : sel.parentElement;
        for (let depth = 0; depth < 2 && container; depth++) {
          const lbl = container.querySelector(':scope > label, :scope > div > label');
          if (lbl) {
            const raw = lbl.textContent.replace(/\*/g, '').replace(/\(Opsional\)/gi, '').replace(/\s+/g, ' ').trim();
            if (raw) {
              return /^pilih\b/i.test(raw) ? raw : 'Pilih ' + raw;
            }
          }
          container = container.parentElement;
        }
        if (sel.getAttribute('title')) return sel.getAttribute('title');
        if (sel.getAttribute('aria-label')) return sel.getAttribute('aria-label');
        const firstOpt = sel.options[0]?.textContent?.replace(/^--\s*|\s*--$/g, '').trim();
        if (firstOpt) {
          return firstOpt;
        }
        return 'Pilih Opsi';
      }

      function isPlaceholderOption(opt) {
        if (!opt) return true;
        const txt = (opt.textContent || '').trim();
        return opt.value === '' && (txt.startsWith('--') || txt.startsWith('Pilih') || txt === '');
      }

      function parseOptionDisplay(text) {
        const clean = (text || '').trim();
        const priceIdx = clean.lastIndexOf(' - Rp ');
        if (priceIdx > 0) {
          return {
            title: clean.slice(0, priceIdx).trim(),
            subtitle: clean.slice(priceIdx + 3).trim()
          };
        }
        const parenMatch = clean.match(/^(.+?)\s*\(([^()]+)\)$/);
        if (parenMatch && parenMatch[1].trim().length > 1) {
          return {
            title: parenMatch[1].trim(),
            subtitle: parenMatch[2].trim()
          };
        }
        return { title: clean, subtitle: '' };
      }

      function getOptionInitials(title, val) {
        if (val === '__new__' || val === '__custom__') return '+';
        const clean = (title || '').replace(/^--\s*|\s*--$/g, '').trim();
        const words = clean.split(/\s+/).filter(Boolean);
        if (words.length >= 2) {
          return (words[0][0] + words[1][0]).toUpperCase();
        }
        return (clean.slice(0, 2) || '•').toUpperCase();
      }

      function openPortal(sel) {
        if (sel.disabled) return;
        const wasSame = activeSelect === sel;
        closePortal();
        if (wasSame) return;

        document.getElementById('datePickerDropdown')?.classList.add('hidden');
        document.getElementById('floristPickerDropdown')?.classList.add('hidden');

        activeSelect = sel;
        const trigger = sel._luxeTrigger;
        trigger.classList.add('is-open');

        const rect = trigger.getBoundingClientRect();
        const portal = document.createElement('div');
        portal.id = 'luxeSelectPortal';
        portal.className = 'fixed z-[99999] rounded-2xl bg-surface-ivory border border-[#E3D5C9] shadow-2xl p-3 flex flex-col gap-2';

        const visibleOptions = Array.from(sel.options).filter(opt => !opt.hidden && opt.style.display !== 'none');
        const hasSearch = visibleOptions.length > 6;

        const panelWidth = Math.min(Math.max(rect.width, 268), 360);
        let left = rect.left;
        if (left + panelWidth > window.innerWidth - 12) {
          left = Math.max(12, window.innerWidth - panelWidth - 12);
        }
        if (left < 12) left = 12;
        portal.style.width = panelWidth + 'px';
        portal.style.left = left + 'px';

        const title = inferSelectTitle(sel);
        const hasEmptyOption = visibleOptions.some(o => o.value === '');
        const header = document.createElement('div');
        header.className = 'flex items-center justify-between pb-2 border-b border-border-delicate';
        header.innerHTML = `
          <div class="min-w-0 pr-2">
            <p class="font-serif text-xs font-bold text-espresso-deep truncate"></p>
            <p class="text-[10px] text-sand-neutral">Pilih salah satu opsi di bawah</p>
          </div>
          ${hasEmptyOption ? '<button type="button" class="luxe-reset-btn text-[11px] font-semibold text-primary hover:underline shrink-0 cursor-pointer">Reset</button>' : ''}
        `;
        header.querySelector('p.font-serif').textContent = title;
        if (hasEmptyOption) {
          header.querySelector('.luxe-reset-btn').onclick = (e) => {
            e.stopPropagation();
            sel.value = '';
            sel.dispatchEvent(new Event('change', { bubbles: true }));
            closePortal();
          };
        }
        portal.appendChild(header);

        let searchInput = null;
        if (hasSearch) {
          const searchWrap = document.createElement('div');
          searchWrap.className = 'relative';
          searchWrap.innerHTML = `
            <span class="material-symbols-outlined text-[15px] text-sand-neutral absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
            <input type="text" placeholder="Cari ${title.toLowerCase()}..." class="luxe-select-search w-full pl-8 pr-3 py-1.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent focus:bg-white"/>
          `;
          searchInput = searchWrap.querySelector('input');
          portal.appendChild(searchWrap);
        }

        const list = document.createElement('div');
        list.className = 'space-y-1.5 max-h-56 overflow-y-auto luxe-scrollbar pr-0.5';

        function renderList(filterTerm = '') {
          list.innerHTML = '';
          const needle = filterTerm.trim().toLowerCase();
          let count = 0;

          visibleOptions.forEach((opt) => {
            if (opt.value === '' && isPlaceholderOption(opt) && visibleOptions.length > 1 && needle === '') {
              return;
            }
            if (opt.disabled && opt.value === '') {
              return;
            }
            const rawText = opt.textContent || '';
            if (needle && !rawText.toLowerCase().includes(needle)) return;
            count++;

            const isSelected = opt.value === sel.value;
            const isNewAction = opt.value === '__new__' || opt.value === '__custom__';
            const parsed = parseOptionDisplay(rawText);
            const initials = getOptionInitials(parsed.title, opt.value);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = [
              'w-full p-2.5 rounded-xl border text-left flex items-center justify-between gap-2.5 transition-all cursor-pointer',
              isSelected
                ? 'bg-blush-soft/75 border-primary shadow-2xs'
                : (isNewAction
                    ? 'bg-blush-soft/45 border-rose-accent/50 hover:bg-blush-soft'
                    : 'bg-[#FFFCF8] border-[#EAE0D5] hover:border-primary hover:bg-blush-soft/40')
            ].join(' ');

            btn.innerHTML = `
              <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-7 h-7 rounded-full ${isSelected || isNewAction ? 'bg-primary/15 text-primary' : 'bg-surface-cream text-espresso-deep border border-border-delicate'} font-serif font-bold text-[11px] flex items-center justify-center shrink-0"></span>
                <div class="min-w-0">
                  <p class="text-xs font-bold ${isNewAction ? 'text-primary' : 'text-espresso-deep'} truncate"></p>
                  ${parsed.subtitle ? '<p class="text-[10px] text-sand-neutral truncate"></p>' : ''}
                </div>
              </div>
              ${isSelected ? '<span class="material-symbols-outlined text-[16px] text-primary shrink-0">check_circle</span>' : ''}
            `;
            btn.querySelector('span.rounded-full').textContent = initials;
            btn.querySelector('p.text-xs').textContent = parsed.title;
            if (parsed.subtitle) {
              btn.querySelector('p.text-\\[10px\\]').textContent = parsed.subtitle;
            }

            btn.onclick = (e) => {
              e.stopPropagation();
              const prev = sel.value;
              sel.value = opt.value;
              closePortal();
              if (prev !== opt.value || opt.value === '__new__' || opt.value === '__custom__') {
                sel.dispatchEvent(new Event('change', { bubbles: true }));
              }
            };
            list.appendChild(btn);
          });

          if (count === 0) {
            const empty = document.createElement('div');
            empty.className = 'py-4 text-center text-[11px] text-sand-neutral';
            empty.textContent = 'Tidak ada pilihan yang cocok.';
            list.appendChild(empty);
          }
        }

        renderList();
        portal.appendChild(list);

        if (searchInput) {
          searchInput.addEventListener('input', () => renderList(searchInput.value));
          searchInput.addEventListener('click', (e) => e.stopPropagation());
        }

        document.body.appendChild(portal);
        activePortal = portal;

        const margin = 12;
        const gap = 6;
        const spaceBelow = window.innerHeight - rect.bottom - margin - gap;
        const spaceAbove = rect.top - margin - gap;
        const openBelow = spaceBelow >= 190 || spaceBelow >= spaceAbove;
        const availableSpace = Math.max(150, openBelow ? spaceBelow : spaceAbove);

        const chromeHeight = header.offsetHeight + (searchInput ? 44 : 0) + 34;
        const maxListHeight = Math.max(96, Math.min(224, availableSpace - chromeHeight));
        list.style.maxHeight = maxListHeight + 'px';

        const portalHeight = portal.offsetHeight || 240;
        if (openBelow) {
          portal.style.top = Math.min(rect.bottom + gap, window.innerHeight - portalHeight - margin) + 'px';
        } else {
          portal.style.top = Math.max(margin, rect.top - portalHeight - gap) + 'px';
        }

        if (searchInput) {
          setTimeout(() => searchInput.focus(), 20);
        }
      }

      window.initLuxeSelects = function() {
        ensureProtoHooks();

        document.querySelectorAll('select').forEach((sel) => {
          if (
            sel.dataset.luxeInit === '1' ||
            sel.classList.contains('luxe-no-custom') ||
            sel.id === 'createPickupHour' ||
            sel.id === 'createPickupMinute' ||
            sel.id === 'modalPickupHour' ||
            sel.id === 'modalPickupMinute' ||
            sel.classList.contains('hour-select') ||
            sel.classList.contains('minute-select')
          ) {
            return;
          }
          sel.dataset.luxeInit = '1';

          const isCompact = sel.classList.contains('rounded-full') || sel.classList.contains('text-[11px]') || sel.closest('td');
          const hasBottomMb = sel.classList.contains('mb-2');
          const isFullWidth = sel.classList.contains('w-full');

          const wrap = document.createElement('div');
          wrap.className = 'luxe-select-wrapper relative' +
            (isFullWidth ? ' w-full' : ' inline-block') +
            (hasBottomMb ? ' mb-2' : '');

          const trigger = document.createElement('button');
          trigger.type = 'button';
          trigger.className = 'luxe-select-trigger text-left flex items-center justify-between gap-2 cursor-pointer border ' +
            (isFullWidth ? 'w-full ' : 'w-auto min-w-[138px] ') +
            (isCompact
              ? 'px-3.5 py-2 rounded-full text-[11px] font-semibold'
              : 'px-3.5 py-2.5 rounded-xl text-xs font-semibold');

          const labelSpan = document.createElement('span');
          labelSpan.className = 'truncate flex-1';

          const chevron = document.createElement('span');
          chevron.className = 'material-symbols-outlined text-[17px] text-sand-neutral shrink-0 transition-transform duration-200';
          chevron.textContent = 'expand_more';

          trigger.append(labelSpan, chevron);

          sel.parentNode.insertBefore(wrap, sel);
          wrap.appendChild(sel);
          wrap.appendChild(trigger);

          sel.style.position = 'absolute';
          sel.style.opacity = '0';
          sel.style.pointerEvents = 'none';
          sel.style.width = '1px';
          sel.style.height = '1px';
          sel.style.bottom = '0';
          sel.style.left = '12px';
          sel.tabIndex = -1;

          sel._luxeTrigger = trigger;
          sel._luxeSync = function() {
            const selectedOpt = sel.options[sel.selectedIndex] || null;
            const label = selectedOpt ? selectedOpt.textContent.trim() : '-- Pilih --';
            labelSpan.textContent = label;
            const isMuted = !selectedOpt || selectedOpt.value === '';
            labelSpan.className = 'truncate flex-1 ' + (isMuted ? 'text-sand-neutral font-normal' : 'text-espresso-deep font-semibold');
            trigger.disabled = !!sel.disabled;
            trigger.classList.toggle('opacity-55', !!sel.disabled);
            trigger.classList.toggle('cursor-not-allowed', !!sel.disabled);
          };

          sel._luxeSync();

          sel.addEventListener('change', () => sel._luxeSync());
          sel.addEventListener('invalid', () => {
            trigger.classList.add('ring-2', 'ring-primary');
            setTimeout(() => trigger.classList.remove('ring-2', 'ring-primary'), 1800);
          });

          const optObserver = new MutationObserver(() => sel._luxeSync());
          optObserver.observe(sel, { childList: true, subtree: true, attributes: true, attributeFilter: ['disabled', 'hidden', 'style'] });

          trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            openPortal(sel);
          });
        });
      };

      document.addEventListener('click', (e) => {
        if (activePortal && !activePortal.contains(e.target) && activeSelect && !activeSelect._luxeTrigger.contains(e.target)) {
          closePortal();
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePortal();
      });

      window.addEventListener('resize', () => closePortal());
    })();
  </script>

  @yield('scripts')
</body>
</html>
