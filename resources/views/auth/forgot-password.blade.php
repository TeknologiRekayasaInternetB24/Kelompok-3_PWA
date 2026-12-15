<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Lupa Kata Sandi - AYE Bouquet & Gift Pati</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            "primary": "#944745",
            "on-primary-container": "#662423",
            "secondary": "#4d644c",
            "surface-cream": "#F7F4EC",
            "blush-soft": "#FCEEE9",
            "rose-accent": "#E78A86",
            "sage-soft": "#E3ECE3",
            "sand-neutral": "#8C7A70",
            "espresso-deep": "#4A3E39",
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
<body class="bg-surface-cream font-sans text-espresso-deep antialiased min-h-screen flex flex-col items-center justify-center py-6 px-4">
  <main class="w-full max-w-md my-auto">
    <div class="flex flex-col w-full items-center justify-center relative">
      <div class="w-full bg-surface-elevated rounded-3xl shadow-xl shadow-sand-neutral/5 p-6 sm:p-8 relative z-10 flex flex-col items-center border border-border-delicate">
        <div class="flex flex-col items-center text-center mb-5">
          <div class="w-16 h-16 rounded-full bg-blush-soft flex items-center justify-center mb-3 shadow-sm ring-4 ring-blush-soft/60 text-primary">
            <span class="material-symbols-outlined text-3xl">lock_reset</span>
          </div>
          <span class="text-[11px] uppercase tracking-wider text-sand-neutral font-semibold mb-0.5">Pemulihan Akun Pengelola</span>
          <h1 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Lupa Kata Sandi</h1>
          <p class="text-xs text-sand-neutral mt-1 leading-relaxed">
            Masukkan username atau email pengelola Anda. Kami akan mengirimkan kode OTP 6 digit ke email terdaftar.
          </p>
        </div>

        @if ($errors->any())
          <div class="w-full mb-4 p-3.5 bg-blush-soft border border-primary/20 rounded-2xl text-xs text-primary flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
            <div>
              @foreach ($errors->all() as $err)
                <p class="font-semibold">{{ $err }}</p>
              @endforeach
            </div>
          </div>
        @endif

        @if (session('error'))
          <div class="w-full mb-4 p-3.5 bg-blush-soft border border-primary/20 rounded-2xl text-xs text-primary flex items-start gap-2.5 font-semibold">
            <span class="material-symbols-outlined text-[18px] shrink-0">lock</span>
            <div>{{ session('error') }}</div>
          </div>
        @endif

        <form class="w-full flex flex-col gap-4" method="POST" action="{{ route('password.otp.email') }}">
          @csrf
          <div class="rounded-2xl p-4 sm:p-5 border border-[#E7D9CE]" style="background: linear-gradient(145deg, #FCF8F3 0%, #FAF1E7 58%, #FDF3EE 100%);">
            <label class="text-xs font-semibold text-espresso-deep flex items-center gap-1.5 mb-1.5" for="account">
              <span class="material-symbols-outlined text-primary text-base">mail</span>
              <span>Username atau Email Terdaftar</span>
            </label>
            <input class="w-full bg-[#FFFDFB] px-4 py-2.5 rounded-xl text-xs sm:text-sm text-espresso-deep placeholder:text-sand-neutral/60 focus:outline-none focus:ring-2 focus:ring-rose-accent/40 focus:border-primary border border-[#E3D5C9]" id="account" name="account" value="{{ old('account') }}" placeholder="Contoh: owner atau ayebouquett@gmail.com" required autofocus type="text"/>
          </div>

          <button class="w-full bg-primary text-white py-3 px-6 rounded-full font-bold text-xs sm:text-sm shadow-md hover:bg-on-primary-container transition-all flex items-center justify-center gap-2 cursor-pointer" type="submit">
            <span>Kirim Kode OTP ke Email</span>
            <span class="material-symbols-outlined text-base">send</span>
          </button>
        </form>

        <p class="mt-4 text-center text-xs text-sand-neutral">
          Ingin menerima tautan reset lewat email?
          <a class="font-semibold text-primary hover:underline" href="{{ route('password.request') }}">Gunakan metode tautan email</a>
        </p>

        <div class="mt-5 pt-4 w-full text-center border-t border-border-delicate">
          <a class="inline-flex items-center gap-1.5 text-xs font-semibold text-sand-neutral hover:text-espresso-deep transition-colors" href="{{ route('login') }}">
            <span class="material-symbols-outlined text-sm">west</span>
            <span>Kembali ke Halaman Login</span>
          </a>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
