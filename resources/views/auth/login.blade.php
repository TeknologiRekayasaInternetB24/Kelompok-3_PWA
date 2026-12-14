<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Portal Pengelola - AYE Bouquet & Gift Pati</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}"/>
  <link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}"/>
  
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>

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
    /* Artisanal Smooth Entrance Animation for Login (Slow, Calm & Elegant) */
    @keyframes loginCardFloat {
      0% {
        opacity: 0;
        transform: translateY(44px) scale(0.97);
      }
      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    @keyframes loginItemFade {
      0% {
        opacity: 0;
        transform: translateY(22px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .animate-login-card {
      animation: loginCardFloat 1.05s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-login-stagger-1 {
      animation: loginItemFade 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
    }
    .animate-login-stagger-2 {
      animation: loginItemFade 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
    }
    .animate-login-stagger-3 {
      animation: loginItemFade 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
    }
    .animate-login-stagger-4 {
      animation: loginItemFade 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.75s both;
    }
    .animate-login-stagger-5 {
      animation: loginItemFade 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.95s both;
    }
  </style>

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
<body class="bg-surface-cream font-sans text-on-surface antialiased min-h-screen flex flex-col items-center justify-center py-6 px-4 selection:bg-blush-medium selection:text-espresso-deep">
  <main class="w-full max-w-md my-auto">
    <div class="flex flex-col w-full items-center justify-center relative">
      <!-- Glow ambient background circles -->
      <div class="absolute -top-16 -left-12 w-64 h-64 rounded-full bg-blush-soft opacity-60 blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-16 -right-12 w-64 h-64 rounded-full bg-sage-soft opacity-50 blur-3xl pointer-events-none"></div>

      <!-- Card Container (Animated Smooth Entrance) -->
      <div class="animate-login-card w-full bg-surface-elevated rounded-3xl shadow-xl shadow-sand-neutral/5 p-6 sm:p-8 relative z-10 flex flex-col items-center border border-border-delicate">
        <!-- Logo & Header -->
        <div class="animate-login-stagger-1 flex flex-col items-center text-center mb-5">
          <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white flex items-center justify-center mb-3 p-1 shadow-md ring-4 ring-blush-soft">
            <img alt="Logo AYE Bouquet & Gift Pati" class="w-full h-full object-contain rounded-full" src="{{ asset('images/logo.jpg') }}" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
          </div>
          <span class="text-[11px] uppercase tracking-wider text-sand-neutral font-semibold mb-0.5">Portal Masuk Pengelola Toko</span>
          <h1 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Portal Pengelola AYE Bouquet</h1>
          <p class="text-xs text-sand-neutral mt-0.5">Sistem operasional buket pesanan toko di Pati.</p>
        </div>

        @if($errors->any())
          <div class="w-full mb-4 p-3.5 bg-blush-soft border border-primary/20 rounded-2xl text-xs text-primary flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
            <div>
              @foreach($errors->all() as $err)
                <p class="font-semibold">{{ $err }}</p>
              @endforeach
            </div>
          </div>
        @endif

        @if(session('success'))
          <div class="w-full mb-4 p-3.5 bg-sage-soft border border-secondary/20 rounded-2xl text-xs text-secondary flex items-start gap-2.5 font-semibold">
            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">check_circle</span>
            <div>{{ session('success') }}</div>
          </div>
        @endif

        @if(session('info'))
          <div class="w-full mb-4 p-3.5 bg-sage-soft border border-secondary/20 rounded-2xl text-xs text-secondary flex items-center gap-2.5 font-semibold">
            <span class="material-symbols-outlined text-[18px] shrink-0">info</span>
            <span>{{ session('info') }}</span>
          </div>
        @endif

        @if(session('error'))
          <div class="w-full mb-4 p-3.5 bg-blush-soft border border-primary/20 rounded-2xl text-xs text-primary flex items-start gap-2.5 font-semibold">
            <span class="material-symbols-outlined text-[18px] shrink-0">lock</span>
            <div>{{ session('error') }}</div>
          </div>
        @endif

        <!-- Login Form -->
        <form class="w-full flex flex-col gap-3.5" method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="rounded-2xl p-4 sm:p-5 border border-[#E7D9CE] space-y-3.5" style="background: linear-gradient(145deg, #FCF8F3 0%, #FAF1E7 58%, #FDF3EE 100%); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85), 0 2px 10px -4px rgba(74, 62, 57, 0.05);">
            <div class="animate-login-stagger-2 flex flex-col gap-1">
              <label class="text-xs font-semibold text-espresso-deep flex items-center gap-1.5" for="username">
                <span class="material-symbols-outlined text-primary text-base">person</span>
                <span>Username / Email Pengelola</span>
              </label>
              <div class="relative">
                <input class="w-full bg-[#FCF7F0] hover:bg-[#FDF1EB] hover:border-[#DCA7A2] px-4 py-2.5 rounded-xl text-xs sm:text-sm text-espresso-deep placeholder:text-sand-neutral/60 focus:outline-none focus:ring-2 focus:ring-rose-accent/40 focus:border-primary focus:bg-[#FFFDFB] transition-all border border-[#E3D5C9]" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username pengelola" required="" type="text" autocomplete="username"/>
              </div>
            </div>

            <div class="animate-login-stagger-3 flex flex-col gap-1">
              <label class="text-xs font-semibold text-espresso-deep flex items-center gap-1.5" for="password">
                <span class="material-symbols-outlined text-primary text-base">lock</span>
                <span>Kata Sandi</span>
              </label>
              <div class="relative flex items-center">
                <input class="w-full bg-[#FCF7F0] hover:bg-[#FDF1EB] hover:border-[#DCA7A2] px-4 py-2.5 pr-11 rounded-xl text-xs sm:text-sm text-espresso-deep placeholder:text-sand-neutral/60 focus:outline-none focus:ring-2 focus:ring-rose-accent/40 focus:border-primary focus:bg-[#FFFDFB] transition-all border border-[#E3D5C9]" id="password" name="password" value="" placeholder="Masukkan kata sandi" required="" type="password" autocomplete="current-password"/>
                <button class="absolute right-3 text-sand-neutral hover:text-espresso-deep focus:outline-none cursor-pointer" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Sandi" type="button">
                  <span class="material-symbols-outlined text-lg" id="pwdIcon">visibility</span>
                </button>
              </div>
            </div>
          </div>

          <button class="animate-login-stagger-4 w-full mt-3 bg-primary text-white py-3 px-6 rounded-full font-bold text-xs sm:text-sm shadow-md hover:bg-on-primary-container transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99]" id="submitBtn" type="submit">
            <span>Masuk ke Sistem</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </button>
        </form>

        <div class="w-full mt-3 text-center">
          <a class="text-xs font-semibold text-primary hover:text-on-primary-container transition-colors" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>

        <!-- Back to public -->
        <div class="animate-login-stagger-5 mt-5 pt-4 w-full text-center border-t border-border-delicate">
          <a class="inline-flex items-center gap-1.5 text-xs font-semibold text-sand-neutral hover:text-espresso-deep transition-colors" href="{{ route('etalase') }}">
            <span class="material-symbols-outlined text-sm">west</span>
            <span>Kembali ke Etalase Publik</span>
          </a>
        </div>
      </div>

      <div class="animate-login-stagger-5 mt-4 text-center">
        <p class="text-xs text-sand-neutral">
          © {{ date('Y') }} AYE Bouquet & Gift Pati. Handmade Floral & Gift Artistry.
        </p>
      </div>
    </div>

    <script>
      function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const icon = document.getElementById('pwdIcon');
        if (input.type === 'password') {
          input.type = 'text';
          icon.textContent = 'visibility_off';
        } else {
          input.type = 'password';
          icon.textContent = 'visibility';
        }
      }
    </script>
  </main>
</body>
</html>
