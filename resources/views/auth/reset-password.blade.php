<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Atur Ulang Kata Sandi - AYE Bouquet & Gift Pati</title>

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
            <span class="material-symbols-outlined text-3xl">mark_email_read</span>
          </div>
          <span class="text-[11px] uppercase tracking-wider text-sand-neutral font-semibold mb-0.5">Verifikasi & Sandi Baru</span>
          <h1 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Atur Ulang Kata Sandi</h1>
          <p class="text-xs text-sand-neutral mt-1 leading-relaxed">
            Masukkan 6 digit kode OTP yang dikirim ke<br>
            <strong class="text-espresso-deep">{{ $maskedEmail }}</strong> beserta kata sandi baru Anda.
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

        @if (session('info'))
          <div class="w-full mb-4 p-3.5 bg-sage-soft border border-secondary/20 rounded-2xl text-xs text-secondary flex items-center gap-2.5 font-semibold">
            <span class="material-symbols-outlined text-[18px] shrink-0">info</span>
            <span>{{ session('info') }}</span>
          </div>
        @endif

        <form class="w-full flex flex-col gap-3.5" method="POST" action="{{ route('password.otp.update') }}" id="resetForm" autocomplete="off">
          @csrf
          <input type="hidden" name="otp_code" id="otpHiddenInput"/>

          <div class="rounded-2xl p-4 sm:p-5 border border-[#E7D9CE] space-y-3.5" style="background: linear-gradient(145deg, #FCF8F3 0%, #FAF1E7 58%, #FDF3EE 100%);">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep text-center mb-2.5">
                Kode OTP 6 Digit (Berlaku 5 Menit)
              </label>
              <div class="flex items-center justify-center gap-2">
                @for ($i = 0; $i < 6; $i++)
                  <input type="text" name="otp_box_{{ $i }}" inputmode="numeric" maxlength="1" pattern="[0-9]*" autocomplete="one-time-code"
                    class="otp-digit w-10 h-11 text-center text-base font-bold text-espresso-deep bg-[#FFFDFB] border border-[#E3D5C9] rounded-xl focus:outline-none focus:ring-2 focus:ring-rose-accent/50 focus:border-primary"
                    {{ $i === 0 ? 'autofocus' : '' }} required />
                @endfor
              </div>
            </div>

            <div class="flex flex-col gap-1">
              <label class="text-xs font-semibold text-espresso-deep" for="password">Kata Sandi Baru</label>
              <div class="relative flex items-center">
                <input class="w-full bg-[#FFFDFB] px-4 py-2.5 pr-11 rounded-xl text-xs sm:text-sm text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent/40 focus:border-primary border border-[#E3D5C9]" id="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password" required type="password"/>
                <button type="button" onclick="togglePwd('password', 'eye1')" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer">
                  <span class="material-symbols-outlined text-lg" id="eye1">visibility</span>
                </button>
              </div>
            </div>

            <div class="flex flex-col gap-1">
              <label class="text-xs font-semibold text-espresso-deep" for="password_confirmation">Ulangi Kata Sandi Baru</label>
              <div class="relative flex items-center">
                <input class="w-full bg-[#FFFDFB] px-4 py-2.5 pr-11 rounded-xl text-xs sm:text-sm text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent/40 focus:border-primary border border-[#E3D5C9]" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi baru" autocomplete="new-password" required type="password"/>
                <button type="button" onclick="togglePwd('password_confirmation', 'eye2')" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer">
                  <span class="material-symbols-outlined text-lg" id="eye2">visibility</span>
                </button>
              </div>
            </div>
          </div>

          <button class="w-full bg-primary text-white py-3 px-6 rounded-full font-bold text-xs sm:text-sm shadow-md hover:bg-on-primary-container transition-all flex items-center justify-center gap-2 cursor-pointer" type="submit">
            <span>Simpan Kata Sandi Baru</span>
            <span class="material-symbols-outlined text-base">check_circle</span>
          </button>
        </form>

        <div class="mt-4 flex flex-col items-center gap-2 w-full text-center">
          <form method="POST" action="{{ route('password.otp.resend') }}">
            @csrf
            <button type="submit" class="text-xs font-semibold text-primary hover:underline cursor-pointer">
              Tidak menerima kode? Kirim Ulang OTP
            </button>
          </form>

          <div class="mt-2 pt-3 w-full border-t border-border-delicate">
            <a class="inline-flex items-center gap-1.5 text-xs font-semibold text-sand-neutral hover:text-espresso-deep transition-colors" href="{{ route('login') }}">
              <span class="material-symbols-outlined text-sm">west</span>
              <span>Kembali ke Halaman Login</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    const inputs = document.querySelectorAll('.otp-digit');
    const hiddenInput = document.getElementById('otpHiddenInput');
    const form = document.getElementById('resetForm');

    function syncHiddenValue() {
      hiddenInput.value = Array.from(inputs).map(i => i.value).join('');
    }

    // Bersihkan jika browser sempat melakukan autofill saat halaman dimuat
    window.addEventListener('DOMContentLoaded', () => {
      setTimeout(() => {
        inputs.forEach(i => i.value = '');
        syncHiddenValue();
      }, 50);
    });

    inputs.forEach((input, idx) => {
      input.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        syncHiddenValue();
        if (e.target.value && idx < inputs.length - 1) inputs[idx + 1].focus();
      });
      input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !e.target.value && idx > 0) inputs[idx - 1].focus();
      });
      input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
        pasted.split('').forEach((char, i) => { if (inputs[i]) inputs[i].value = char; });
        syncHiddenValue();
        inputs[Math.min(pasted.length, inputs.length - 1)].focus();
      });
    });

    form.addEventListener('submit', syncHiddenValue);

    function togglePwd(inputId, iconId) {
      const inp = document.getElementById(inputId);
      const ic = document.getElementById(iconId);
      if (inp.type === 'password') {
        inp.type = 'text';
        ic.textContent = 'visibility_off';
      } else {
        inp.type = 'password';
        ic.textContent = 'visibility';
      }
    }
  </script>
</body>
</html>
