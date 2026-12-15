<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Atur Ulang Kata Sandi - AYE Bouquet</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#F7F4EC] text-[#4A3E39] font-sans flex items-center justify-center p-4">
  <main class="w-full max-w-md rounded-3xl border border-[#EFE9DE] bg-white p-7 shadow-xl sm:p-9">
    <div class="mb-6 text-center">
      <img class="mx-auto mb-4 h-16 w-16 rounded-full object-contain" src="{{ asset('images/logo.jpg') }}" alt="Logo AYE Bouquet">
      <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7A70]">Portal Pengelola</p>
      <h1 class="mt-1 font-serif text-2xl font-bold">Buat kata sandi baru</h1>
      <p class="mt-2 text-sm text-[#8C7A70]">Gunakan kata sandi minimal 8 karakter.</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div>
        <label for="email" class="mb-1 block text-sm font-semibold">Email terdaftar</label>
        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="w-full rounded-xl border border-[#E3D5C9] bg-[#FCF7F0] px-4 py-3 text-sm focus:border-[#944745] focus:outline-none focus:ring-2 focus:ring-[#E78A86]/40">
      </div>
      <div>
        <label for="password" class="mb-1 block text-sm font-semibold">Kata sandi baru</label>
        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-[#E3D5C9] bg-[#FCF7F0] px-4 py-3 text-sm focus:border-[#944745] focus:outline-none focus:ring-2 focus:ring-[#E78A86]/40">
      </div>
      <div>
        <label for="password_confirmation" class="mb-1 block text-sm font-semibold">Konfirmasi kata sandi baru</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-[#E3D5C9] bg-[#FCF7F0] px-4 py-3 text-sm focus:border-[#944745] focus:outline-none focus:ring-2 focus:ring-[#E78A86]/40">
      </div>
      <button type="submit" class="w-full rounded-full bg-[#944745] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#662423]">Simpan kata sandi baru</button>
    </form>
  </main>
</body>
</html>
