<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Kata Sandi - AYE Bouquet</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#F7F4EC] text-[#4A3E39] font-sans flex items-center justify-center p-4">
  <main class="w-full max-w-md rounded-3xl border border-[#EFE9DE] bg-white p-7 shadow-xl sm:p-9">
    <div class="mb-6 text-center">
      <img class="mx-auto mb-4 h-16 w-16 rounded-full object-contain" src="{{ asset('images/logo.jpg') }}" alt="Logo AYE Bouquet">
      <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7A70]">Portal Pengelola</p>
      <h1 class="mt-1 font-serif text-2xl font-bold">Lupa kata sandi?</h1>
      <p class="mt-2 text-sm text-[#8C7A70]">Masukkan email akun pengelola. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>
    </div>

    @if (session('status'))
      <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif
    @error('email')
      <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="mb-1 block text-sm font-semibold">Email terdaftar</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-xl border border-[#E3D5C9] bg-[#FCF7F0] px-4 py-3 text-sm focus:border-[#944745] focus:outline-none focus:ring-2 focus:ring-[#E78A86]/40">
      </div>
      <button type="submit" class="w-full rounded-full bg-[#944745] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#662423]">Kirim tautan reset</button>
    </form>

    <p class="mt-4 text-center text-sm">Atau <a class="font-semibold text-[#944745] hover:underline" href="{{ route('password.otp.request') }}">reset menggunakan kode OTP</a>.</p>

    <p class="mt-5 text-center text-sm"><a class="font-semibold text-[#944745] hover:underline" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
  </main>
</body>
</html>
