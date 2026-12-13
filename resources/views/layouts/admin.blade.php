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

    /* Admin Artisanal Scroll-Reveal & Staggered Animations (Konsisten di seluruh halaman admin) */
    .stagger-item,
    .luxe-card,
    .scroll-reveal,
    tbody tr {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1),
                  transform 0.9s cubic-bezier(0.16, 1, 0.3, 1),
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
      transform: translateY(0);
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
          Tidak ada aktivitas terdeteksi. Sesi pengelola Anda akan otomatis keluar dalam <span id="idleCountdownSec" class="font-bold text-primary font-mono text-sm">30</span> detik demi menjaga keamanan data toko.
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
          Apakah Anda yakin ingin mengakhiri sesi pengelola toko ini? Anda perlu memasukkan email & password kembali untuk mengakses dashboard.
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
      const cardSelector = '.luxe-card, .stagger-item, .scroll-reveal';
      const cards = document.querySelectorAll(cardSelector);

      if (!('IntersectionObserver' in window)) {
        document.querySelectorAll('.luxe-card, tbody tr, .stagger-item, .scroll-reveal').forEach(el => {
          el.classList.add('is-revealed');
        });
        return;
      }

      // 1. Observe Individual Cards & Bento Blocks
      const cardObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const el = entry.target;
            if (el.classList.contains('hidden')) return;

            let delay = 0;
            const parent = el.parentElement;
            if (parent) {
              const siblings = Array.from(parent.children).filter(c => c.matches(cardSelector) && !c.classList.contains('hidden'));
              const idx = siblings.indexOf(el);
              if (idx >= 0) {
                delay = Math.min(idx, 5) * 110;
              }
            }

            requestAnimationFrame(() => {
              setTimeout(() => {
                el.classList.add('is-revealed');
              }, delay);
            });

            observer.unobserve(el);
          }
        });
      }, {
        threshold: 0.04,
        rootMargin: '0px 0px -10px 0px'
      });

      cards.forEach(el => cardObserver.observe(el));

      // 2. Observe Tables (Rows cascade cleanly into view)
      const tableObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const table = entry.target;
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach((row, i) => {
              setTimeout(() => {
                row.classList.add('is-revealed');
              }, Math.min(i, 8) * 110);
            });
            observer.unobserve(table);
          }
        });
      }, {
        threshold: 0.02,
        rootMargin: '0px 0px -10px 0px'
      });

      document.querySelectorAll('table').forEach(t => tableObserver.observe(t));
    });
  </script>

  @yield('scripts')
</body>
</html>
