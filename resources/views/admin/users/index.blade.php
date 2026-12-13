@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna - AYE Bouquet & Gift Pati')

@section('content')
@php
  $hasCustomPin = !empty(auth()->user()->security_pin);
@endphp
<style>
  /* Menghilangkan simbol I text-selection pada tabel dan paksa kursor klik */
  .users-table-container,
  .users-table-container table,
  .users-table-container tr,
  .users-table-container td,
  .users-table-container th {
    cursor: default !important;
    user-select: none !important;
    -webkit-user-select: none !important;
  }
  .users-table-container button,
  .users-table-container a,
  .btn-clickable {
    cursor: pointer !important;
  }
  .btn-clickable * {
    cursor: pointer !important;
  }
</style>

<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Kelola Akun User</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Manajemen Hak Akses & Tim Toko</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Kelola akun pemilik (Owner) dan staf perajin/kasir (Karyawan) di toko Pati.</p>
    </div>

    <div class="shrink-0">
      <button type="button" onclick="openCreateUserDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Tambah Anggota Tim</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Anggota Tim -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Tim</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">group</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ count($users) }} <span class="text-xs font-normal text-sand-neutral">Akun</span></div>
          <p class="text-xs text-sand-neutral mt-1">Pengelola sistem operasional toko</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <button type="button" onclick="openCreateUserDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Tambah Tim</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
          <span class="text-sand-neutral text-[11px]">Toko Pati</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Owner Atelier -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Owner Toko</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">shield_person</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $users->where('role', 'owner')->count() }} <span class="text-xs font-normal text-secondary">Owner</span></div>
          <p class="text-xs text-sand-neutral mt-1">Akses penuh pembukuan & setting</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">verified_user</span>
            <span>Super Admin</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Full Hak Akses</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Karyawan / Staf -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Karyawan Toko</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">badge</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $users->whereIn('role', ['karyawan', 'florist'])->count() }} <span class="text-xs font-normal text-primary">Staf</span></div>
          <p class="text-xs text-sand-neutral mt-1">Akses pesanan, stok & pengerjaan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-primary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">handyman</span>
            <span>Operasional Toko</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Karyawan & Staf</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Status Keamanan -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Sistem Keamanan</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">lock</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Aktif <span class="text-xs font-normal text-secondary">Aman</span></div>
          <p class="text-xs text-sand-neutral mt-1">Otentikasi bcrypt & proteksi peran</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Status PIN:</span>
          <span id="cardPinStatusBadge" class="font-bold {{ $hasCustomPin ? 'text-secondary' : 'text-amber-700' }} flex items-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full {{ $hasCustomPin ? 'bg-secondary' : 'bg-amber-500 animate-pulse' }}"></span>
            <span>{{ $hasCustomPin ? 'PIN Aktif' : 'Perlu Diatur' }}</span>
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Users Table Card (Atelier Clean Architecture) -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden users-table-container scroll-reveal">
    <div class="p-4 border-b border-border-delicate flex flex-col sm:flex-row items-center justify-between gap-3">
      <div>
        <h3 class="font-serif text-base font-bold text-espresso-deep">Daftar Pengguna & Tim Toko</h3>
        <p class="text-xs text-sand-neutral mt-0.5">Kelola hak akses pengelola toko, peran (Owner/Karyawan), status aktif, dan nomor kontak.</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" onclick="openOwnerPinModal()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-surface-cream border border-border-delicate text-espresso-deep text-xs font-semibold hover:bg-blush-soft hover:text-primary shadow-2xs transition-all cursor-pointer" title="Kelola PIN Keamanan Owner (6-Digit)">
          <span class="material-symbols-outlined text-[16px]">pin</span>
          <span id="btnPinOwnerLabel">{{ $hasCustomPin ? 'Ubah PIN Owner' : 'Buat PIN Owner' }}</span>
          @if(!$hasCustomPin)
            <span id="badgePinAlert" class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
          @endif
        </button>
        <button type="button" onclick="openCreateUserDrawer()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-xs transition-all cursor-pointer hover:scale-102">
          <span class="material-symbols-outlined text-[16px]">person_add</span>
          <span>Tambah Anggota</span>
        </button>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3 px-2 whitespace-nowrap text-[11px]">Nama &amp; Profil</th>
            <th class="py-3 px-2 whitespace-nowrap text-[11px]">Username</th>
            <th class="py-3 px-2 whitespace-nowrap text-[11px]">Email</th>
            <th class="py-3 px-2 whitespace-nowrap text-[11px]">Role</th>
            <th class="py-3 px-2 whitespace-nowrap text-[11px]">Kontak / WA</th>
            <th class="py-3 px-2 text-center whitespace-nowrap text-[11px]">Status</th>
            <th class="py-3 px-2 text-right whitespace-nowrap text-[11px]">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($users as $user)
            <tr class="hover:bg-surface-cream/30 transition-colors {{ !$user->is_active ? 'bg-gray-50/50 opacity-75' : '' }}">
              <!-- Nama Lengkap & Profil -->
              <td class="py-3 px-2 align-middle">
                <div class="flex items-center gap-2 min-w-0">
                  <img src="{{ $user->avatar ?: asset('images/logo.jpg') }}" alt="{{ $user->name }}" class="w-8 h-8 rounded-full object-cover ring-2 ring-blush-soft shrink-0" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                  <div class="min-w-0">
                    <h4 class="font-bold text-xs text-espresso-deep leading-tight max-w-[115px] xl:max-w-[165px] truncate" title="{{ $user->name }}">{{ $user->name }}</h4>
                    <span class="text-[10px] text-sand-neutral block mt-0.5 whitespace-nowrap">Sejak {{ $user->created_at->timezone('Asia/Jakarta')->format('d M Y') }}</span>
                  </div>
                </div>
              </td>

              <!-- Username -->
              <td class="py-3 px-2 whitespace-nowrap align-middle">
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-lg bg-surface-cream font-semibold text-espresso-deep border border-border-delicate text-[11px] whitespace-nowrap shadow-2xs">
                  <span class="text-sand-neutral/90 mr-0.5">&#64;</span>{{ $user->username }}
                </span>
              </td>

              <!-- Email -->
              <td class="py-3 px-2 align-middle text-sand-neutral font-medium text-[11px]">
                <span class="block max-w-[115px] xl:max-w-[180px] truncate" title="{{ $user->email }}">{{ $user->email }}</span>
              </td>

              <!-- Role / Hak Akses -->
              <td class="py-3 px-2 whitespace-nowrap align-middle">
                @if($user->role === 'owner')
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-blush-soft text-primary border border-primary/20 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[12px]">shield_person</span>
                    <span>Owner</span>
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-secondary-container text-secondary whitespace-nowrap">
                    <span class="material-symbols-outlined text-[12px]">badge</span>
                    <span>Karyawan</span>
                  </span>
                @endif
              </td>

              <!-- No. HP / WhatsApp -->
              <td class="py-3 px-2 whitespace-nowrap align-middle">
                <div class="flex items-center gap-1 whitespace-nowrap">
                  <span class="font-medium text-espresso-deep text-[11px] whitespace-nowrap">{{ $user->phone ?: '-' }}</span>
                  @if($user->phone)
                    @php
                      $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone);
                      if(str_starts_with($cleanPhone, '0')) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                      }
                    @endphp
                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn-clickable inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-whatsapp-green text-white text-[10px] font-bold hover:bg-whatsapp-dark shadow-xs transition-transform hover:scale-105 shrink-0 whitespace-nowrap">
                      <svg class="w-2.5 h-2.5 fill-current shrink-0" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                      </svg>
                      <span>WA</span>
                    </a>
                  @endif
                </div>
              </td>

              <!-- Status Toggle Switch -->
              <td class="py-3 px-2 text-center whitespace-nowrap align-middle">
                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline m-0 p-0">
                  @csrf
                  <button type="submit" 
                          class="btn-clickable inline-flex items-center gap-1 px-2 py-1 rounded-full border transition-all shadow-2xs hover:scale-105 active:scale-95 cursor-pointer select-none {{ $user->is_active ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 border-gray-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300' }}" 
                          title="Klik untuk {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}">
                    <span class="w-4.5 h-3 rounded-full relative transition-colors duration-200 inline-block shrink-0 {{ $user->is_active ? 'bg-emerald-500' : 'bg-gray-300' }}">
                      <span class="w-2 h-2 rounded-full bg-white absolute top-0.5 transition-all duration-200 shadow-2xs {{ $user->is_active ? 'right-0.5' : 'left-0.5' }}"></span>
                    </span>
                    <span class="text-[11px] font-bold tracking-tight">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                  </button>
                </form>
              </td>

              <!-- Aksi -->
              <td class="py-3 px-2 text-right whitespace-nowrap align-middle">
                <div class="inline-flex items-center gap-1">
                  <button type="button" onclick="openRevealPasswordModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->username }}')" class="btn-clickable p-1.5 rounded-lg bg-surface-cream text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer" title="Intip Kata Sandi (Butuh PIN Owner)">
                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                  </button>
                  <button type="button" onclick="openEditUserDrawer({{ $user->toJson() }})" class="btn-clickable p-1.5 rounded-lg bg-surface-cream text-espresso-deep hover:bg-blush-soft hover:text-primary transition-colors cursor-pointer" title="Edit Akun">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                  </button>
                  @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" data-confirm="Hapus akun pengelola '{{ $user->name }}'? Pengguna ini tidak akan dapat login lagi." data-confirm-title="Hapus Akun Pengguna">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-clickable p-1.5 rounded-lg bg-surface-cream text-sand-neutral hover:bg-primary hover:text-white transition-colors cursor-pointer" title="Hapus">
                        <span class="material-symbols-outlined text-[15px]">delete</span>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-12 text-center text-sand-neutral">Belum ada akun pengguna.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- USER DRAWER (CREATE / EDIT - FORM DIKEMBALIKAN PERSIS SEPERTI SEMULA) -->
<div id="userDrawer" class="fixed inset-0 z-50 hidden">
  <div id="userDrawerBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeUserDrawer()"></div>
  <div id="userDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 id="userDrawerTitle" class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Tambah Pengguna Baru</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Hak akses login portal pengelola toko.</p>
      </div>
      <button type="button" onclick="closeUserDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="userForm" method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        <div id="userMethodContainer"></div>

        <!-- 1. Data Akun & Hak Akses -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">badge</span>
            <span>1. Data Akun & Kredensial Login</span>
          </h3>

          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Lengkap *</label>
              <input type="text" name="name" id="userName" required placeholder="Contoh: Ananda Yosy" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Username Login *</label>
                <input type="text" name="username" id="userUsername" required placeholder="yosy / admin" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Email *</label>
                <input type="email" name="email" id="userEmail" required placeholder="contoh@ayebouquet.com" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Kata Sandi <span id="pwdHint" class="text-sand-neutral font-normal">(Minimal 6 karakter)</span></label>
              <div class="relative flex items-center">
                <input type="password" name="password" id="userPassword" placeholder="••••••••" class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
                <button type="button" onclick="toggleUserPasswordVisibility()" class="absolute right-3 text-sand-neutral hover:text-espresso-deep" title="Lihat Sandi">
                  <span class="material-symbols-outlined text-[18px]" id="userPwdIcon">visibility</span>
                </button>
              </div>
              <p class="text-[10px] text-sand-neutral mt-1">Hanya Owner yang dapat menetapkan dan mengubah username serta kata sandi akun ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Peran / Role *</label>
                <select name="role" id="userRole" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="karyawan">Karyawan Toko</option>
                  <option value="owner">Owner Toko</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">No. WhatsApp</label>
                <input type="text" name="phone" id="userPhone" placeholder="08988049690" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            </div>

          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeUserDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="userForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Akun</span>
      </button>
    </div>
  </div>
</div>

<!-- DRAWER 1: INTIP KATA SANDI DENGAN PIN OWNER (SLIDE-OVER DARI SISI KANAN) -->
<div id="revealPasswordDrawer" class="fixed inset-0 z-50 hidden">
  <div id="revealPasswordBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeRevealPasswordModal()"></div>
  <div id="revealPasswordPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header (Persis seperti Tambah Anggota) -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">PIN Keamanan Owner</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Otorisasi dekripsi kata sandi akun staf toko.</p>
      </div>
      <button type="button" onclick="closeRevealPasswordModal()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar space-y-4">
      <!-- Target User Info -->
      <div class="p-3.5 rounded-2xl bg-surface-cream/50 border border-border-delicate flex items-center justify-between text-xs">
        <span class="text-sand-neutral">Akun staf yang dilihat:</span>
        <span class="font-bold text-espresso-deep" id="revealTargetUser">-</span>
      </div>

      <!-- Alert Error -->
      <div id="revealErrorAlert" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-medium"></div>

      <!-- PIN Input Section (Before Success) -->
      <form id="revealPinForm" onsubmit="submitRevealPin(event)" class="space-y-4">
        <input type="hidden" id="revealUserId" value=""/>

        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">vpn_key</span>
            <span>1. Otorisasi PIN Keamanan</span>
          </h3>

          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Masukkan PIN Owner *</label>
            <div class="relative flex items-center">
              <input type="password" id="ownerPinInput" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required placeholder="••••••••" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              <button type="button" onclick="toggleOwnerPinVisibility()" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer" title="Lihat Sandi">
                <span class="material-symbols-outlined text-[18px]" id="ownerPinIcon">visibility</span>
              </button>
            </div>
            <p class="text-[10px] text-sand-neutral mt-1">Masukkan PIN rahasia Anda untuk membuka enkripsi dua arah AES-256.</p>
          </div>
        </div>
      </form>

      <!-- Decrypted Password Result (Shown on Success) -->
      <div id="revealResultContainer" class="hidden pt-2 space-y-3">
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[16px]">check_circle</span>
              <span>Kata Sandi Asli Terbuka</span>
            </span>
            <span id="revealCountdown" class="text-[11px] text-emerald-700 font-semibold">Tutup dalam 25d</span>
          </div>
          <div class="flex items-center justify-between gap-2 bg-[#FCF7F0] px-3.5 py-2.5 rounded-xl border border-emerald-200/80 shadow-2xs">
            <span id="revealedPasswordText" class="text-base font-bold text-espresso-deep tracking-wider select-all"></span>
            <button type="button" onclick="copyRevealedPassword()" id="btnCopyPassword" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs cursor-pointer transition-colors shrink-0">
              <span class="material-symbols-outlined text-[14px]">content_copy</span>
              <span id="copyBtnLabel">Salin</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div id="revealFooterBefore" class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-between shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="openOwnerPinModal()" class="text-xs text-primary font-semibold hover:underline cursor-pointer">
        Ganti PIN Owner?
      </button>
      <div class="flex items-center gap-3">
        <button type="button" onclick="closeRevealPasswordModal()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
        <button type="submit" form="revealPinForm" id="btnSubmitReveal" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">lock_open</span>
          <span>Buka Sandi</span>
        </button>
      </div>
    </div>

    <div id="revealFooterAfter" class="hidden sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeRevealPasswordModal()" class="px-6 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- DRAWER 2: GANTI PIN KEAMANAN OWNER (SLIDE-OVER DARI SISI KANAN) -->
<div id="ownerPinDrawer" class="fixed inset-0 z-50 hidden">
  <div id="ownerPinBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeOwnerPinModal()"></div>
  <div id="ownerPinPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header (Persis seperti Tambah Anggota) -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 id="ownerPinDrawerTitle" class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">{{ $hasCustomPin ? 'Ubah PIN Keamanan Owner' : 'Buat PIN Keamanan Owner' }}</h2>
        <p id="ownerPinDrawerSubtitle" class="text-xs text-sand-neutral mt-0.5">{{ $hasCustomPin ? 'Perbarui PIN keamanan rahasia Anda.' : 'Buat PIN rahasia untuk mengamankan akses intip kata sandi.' }}</p>
      </div>
      <button type="button" onclick="closeOwnerPinModal()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar space-y-4">
      <!-- Alert Notifikasi Error / Sukses AJAX -->
      <div id="pinUpdateErrorAlert" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-medium"></div>
      <div id="pinUpdateSuccessAlert" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-medium flex items-center gap-2">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span id="pinUpdateSuccessMsg">PIN berhasil diperbarui!</span>
      </div>

      <form id="ownerPinForm" onsubmit="submitUpdatePin(event)" class="space-y-4">
        @csrf

        <!-- Section Box (Exact match with Drawer Section 1) -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">pin</span>
            <span id="sectionPinKredensialLabel">1. Kredensial PIN Keamanan Owner</span>
          </h3>

          <div class="space-y-3">
            <div id="containerOwnerCurrentPin" class="{{ $hasCustomPin ? '' : 'hidden' }}">
              <label class="block text-xs font-semibold text-espresso-deep mb-1">PIN Saat Ini <span class="text-sand-neutral font-normal">(6 Digit)</span> *</label>
              <div class="relative flex items-center">
                <input type="password" id="ownerCurrentPin" name="current_pin" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" placeholder="••••••••" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
                <button type="button" onclick="togglePinVisibility('ownerCurrentPin', 'ownerCurrentPinIcon')" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer" title="Lihat Sandi">
                  <span class="material-symbols-outlined text-[18px]" id="ownerCurrentPinIcon">visibility</span>
                </button>
              </div>
              <p class="text-[10px] text-sand-neutral mt-1">Masukkan PIN yang sedang Anda gunakan saat ini.</p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">PIN Baru <span class="text-sand-neutral font-normal">(6 Digit)</span> *</label>
              <div class="relative flex items-center">
                <input type="password" id="ownerNewPin" name="new_pin" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required placeholder="••••••••" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
                <button type="button" onclick="togglePinVisibility('ownerNewPin', 'ownerNewPinIcon')" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer" title="Lihat Sandi">
                  <span class="material-symbols-outlined text-[18px]" id="ownerNewPinIcon">visibility</span>
                </button>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Konfirmasi PIN Baru <span class="text-sand-neutral font-normal">(Konfirmasi)</span> *</label>
              <div class="relative flex items-center">
                <input type="password" id="ownerConfirmPin" name="new_pin_confirmation" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required placeholder="••••••••" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
                <button type="button" onclick="togglePinVisibility('ownerConfirmPin', 'ownerConfirmPinIcon')" class="absolute right-3 text-sand-neutral hover:text-espresso-deep cursor-pointer" title="Lihat Sandi">
                  <span class="material-symbols-outlined text-[18px]" id="ownerConfirmPinIcon">visibility</span>
                </button>
              </div>
            </div>

            <p class="text-[10px] text-sand-neutral mt-1">Setelah disimpan, sistem otomatis memperbarui PIN dan menghapus PIN lama. PIN baru langsung aktif seketika.</p>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer (Persis seperti Tambah Anggota) -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeOwnerPinModal()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="ownerPinForm" id="btnSubmitUpdatePin" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan PIN</span>
      </button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function openCreateUserDrawer() {
    document.getElementById('userDrawerTitle').textContent = 'Tambah Anggota Tim Baru';
    document.getElementById('userForm').action = "{{ route('admin.users.store') }}";
    document.getElementById('userMethodContainer').innerHTML = '';
    document.getElementById('userName').value = '';
    document.getElementById('userUsername').value = '';
    document.getElementById('userEmail').value = '';
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = true;
    document.getElementById('pwdHint').textContent = '(Wajib diisi)';
    document.getElementById('userRole').value = 'karyawan';
    document.getElementById('userPhone').value = '';

    const drawer = document.getElementById('userDrawer');
    const backdrop = document.getElementById('userDrawerBackdrop');
    const panel = document.getElementById('userDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function openEditUserDrawer(user) {
    document.getElementById('userDrawerTitle').textContent = 'Edit Akun: ' + user.name;
    document.getElementById('userForm').action = `/admin/pengguna/${user.id}`;
    document.getElementById('userMethodContainer').innerHTML = '@method("PUT")';
    document.getElementById('userName').value = user.name;
    document.getElementById('userUsername').value = user.username;
    document.getElementById('userEmail').value = user.email;
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = false;
    document.getElementById('pwdHint').textContent = '(Kosongkan jika tidak diganti)';
    document.getElementById('userRole').value = user.role;
    document.getElementById('userPhone').value = user.phone || '';

    const drawer = document.getElementById('userDrawer');
    const backdrop = document.getElementById('userDrawerBackdrop');
    const panel = document.getElementById('userDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeUserDrawer() {
    const drawer = document.getElementById('userDrawer');
    const backdrop = document.getElementById('userDrawerBackdrop');
    const panel = document.getElementById('userDrawerPanel');
    if (!drawer || drawer.classList.contains('hidden')) return;

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');

    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 450);
  }

  function toggleUserPasswordVisibility() {
    const input = document.getElementById('userPassword');
    const icon = document.getElementById('userPwdIcon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      input.type = 'password';
      icon.textContent = 'visibility';
    }
  }

  /* Reveal Password Modal Functions */
  let revealTimer = null;

  function openRevealPasswordModal(userId, userName, username) {
    document.getElementById('revealUserId').value = userId;
    document.getElementById('revealTargetUser').textContent = `${userName} (@${username})`;
    document.getElementById('ownerPinInput').value = '';
    document.getElementById('revealErrorAlert').classList.add('hidden');
    document.getElementById('revealPinForm').classList.remove('hidden');
    document.getElementById('revealResultContainer').classList.add('hidden');
    document.getElementById('revealedPasswordText').textContent = '';
    const footerBefore = document.getElementById('revealFooterBefore');
    const footerAfter = document.getElementById('revealFooterAfter');
    if (footerBefore) footerBefore.classList.remove('hidden');
    if (footerAfter) footerAfter.classList.add('hidden');
    clearInterval(revealTimer);

    const drawer = document.getElementById('revealPasswordDrawer');
    const backdrop = document.getElementById('revealPasswordBackdrop');
    const panel = document.getElementById('revealPasswordPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
      setTimeout(() => document.getElementById('ownerPinInput').focus(), 150);
    });
  }

  function closeRevealPasswordModal() {
    clearInterval(revealTimer);
    const drawer = document.getElementById('revealPasswordDrawer');
    const backdrop = document.getElementById('revealPasswordBackdrop');
    const panel = document.getElementById('revealPasswordPanel');
    if (!drawer || drawer.classList.contains('hidden')) return;

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');

    setTimeout(() => {
      drawer.classList.add('hidden');
      document.getElementById('revealedPasswordText').textContent = '';
    }, 450);
  }

  function toggleOwnerPinVisibility() {
    const input = document.getElementById('ownerPinInput');
    const icon = document.getElementById('ownerPinIcon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      input.type = 'password';
      icon.textContent = 'visibility';
    }
  }

  async function submitRevealPin(event) {
    event.preventDefault();
    const userId = document.getElementById('revealUserId').value;
    const pin = document.getElementById('ownerPinInput').value;
    const errorAlert = document.getElementById('revealErrorAlert');
    const btnSubmit = document.getElementById('btnSubmitReveal');

    errorAlert.classList.add('hidden');
    btnSubmit.disabled = true;
    btnSubmit.classList.add('opacity-75');

    try {
      const response = await fetch(`/admin/pengguna/${userId}/lihat-sandi`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ pin: pin })
      });

      const data = await response.json();

      if (response.ok && data.success) {
        document.getElementById('revealPinForm').classList.add('hidden');
        document.getElementById('revealResultContainer').classList.remove('hidden');
        document.getElementById('revealedPasswordText').textContent = data.password;

        const footerBefore = document.getElementById('revealFooterBefore');
        const footerAfter = document.getElementById('revealFooterAfter');
        if (footerBefore) footerBefore.classList.add('hidden');
        if (footerAfter) footerAfter.classList.remove('hidden');

        // Auto mask countdown after 25s
        let secondsLeft = 25;
        const countdownElem = document.getElementById('revealCountdown');
        countdownElem.textContent = `Tutup dalam ${secondsLeft}d`;
        clearInterval(revealTimer);
        revealTimer = setInterval(() => {
          secondsLeft--;
          if (secondsLeft <= 0) {
            clearInterval(revealTimer);
            closeRevealPasswordModal();
          } else {
            countdownElem.textContent = `Tutup dalam ${secondsLeft}d`;
          }
        }, 1000);
      } else {
        errorAlert.textContent = data.message || 'PIN Keamanan Owner salah.';
        errorAlert.classList.remove('hidden');
        document.getElementById('ownerPinInput').select();
      }
    } catch (err) {
      errorAlert.textContent = 'Terjadi kesalahan jaringan atau server saat memeriksa PIN.';
      errorAlert.classList.remove('hidden');
    } finally {
      btnSubmit.disabled = false;
      btnSubmit.classList.remove('opacity-75');
    }
  }

  function copyRevealedPassword() {
    const password = document.getElementById('revealedPasswordText').textContent;
    if (!password) return;
    navigator.clipboard.writeText(password).then(() => {
      const label = document.getElementById('copyBtnLabel');
      label.textContent = 'Tersalin!';
      setTimeout(() => label.textContent = 'Salin', 2000);
    });
  }

  function togglePinVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    if (input.type === 'password') {
      input.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      input.type = 'password';
      icon.textContent = 'visibility';
    }
  }

  function openOwnerPinModal() {
    closeRevealPasswordModal();
    const errorAlert = document.getElementById('pinUpdateErrorAlert');
    const successAlert = document.getElementById('pinUpdateSuccessAlert');
    if (errorAlert) errorAlert.classList.add('hidden');
    if (successAlert) successAlert.classList.add('hidden');
    const form = document.getElementById('ownerPinForm');
    if (form) form.reset();
    
    // Reset eye icons to visibility (password mode)
    ['ownerCurrentPin', 'ownerNewPin', 'ownerConfirmPin'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.type = 'password';
    });
    ['ownerCurrentPinIcon', 'ownerNewPinIcon', 'ownerConfirmPinIcon'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.textContent = 'visibility';
    });

    const drawer = document.getElementById('ownerPinDrawer');
    const backdrop = document.getElementById('ownerPinBackdrop');
    const panel = document.getElementById('ownerPinPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
      setTimeout(() => {
        const firstInput = document.getElementById('ownerCurrentPin');
        if (firstInput) firstInput.focus();
      }, 150);
    });
  }

  let hasCustomPin = {{ $hasCustomPin ? 'true' : 'false' }};

  function closeOwnerPinModal() {
    const drawer = document.getElementById('ownerPinDrawer');
    const backdrop = document.getElementById('ownerPinBackdrop');
    const panel = document.getElementById('ownerPinPanel');
    if (!drawer || drawer.classList.contains('hidden')) return;

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');

    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 450);
  }

  async function submitUpdatePin(e) {
    e.preventDefault();
    const currentPin = document.getElementById('ownerCurrentPin').value.trim();
    const newPin = document.getElementById('ownerNewPin').value.trim();
    const confirmPin = document.getElementById('ownerConfirmPin').value.trim();
    const errorAlert = document.getElementById('pinUpdateErrorAlert');
    const successAlert = document.getElementById('pinUpdateSuccessAlert');
    const btn = document.getElementById('btnSubmitUpdatePin');

    errorAlert.classList.add('hidden');
    successAlert.classList.add('hidden');

    if (hasCustomPin && currentPin.length !== 6) {
      errorAlert.textContent = 'PIN saat ini harus 6 digit angka.';
      errorAlert.classList.remove('hidden');
      return;
    }

    if (newPin.length !== 6) {
      errorAlert.textContent = 'PIN baru harus tepat 6 digit angka.';
      errorAlert.classList.remove('hidden');
      return;
    }

    if (newPin !== confirmPin) {
      errorAlert.textContent = 'Konfirmasi PIN baru tidak cocok dengan PIN baru.';
      errorAlert.classList.remove('hidden');
      return;
    }

    btn.disabled = true;
    btn.classList.add('opacity-75');

    try {
      const response = await fetch("{{ route('admin.users.update_pin') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          current_pin: currentPin,
          new_pin: newPin,
          new_pin_confirmation: confirmPin
        })
      });

      const data = await response.json();

      if (response.ok && data.success) {
        successAlert.classList.remove('hidden');
        document.getElementById('pinUpdateSuccessMsg').textContent = data.message || 'PIN Keamanan Owner berhasil diperbarui!';
        document.getElementById('ownerPinForm').reset();

        // Otomatis memperbarui UI ke status PIN Aktif
        hasCustomPin = true;
        const drawerTitle = document.getElementById('ownerPinDrawerTitle');
        if (drawerTitle) drawerTitle.textContent = 'Ubah PIN Keamanan Owner';
        const drawerSub = document.getElementById('ownerPinDrawerSubtitle');
        if (drawerSub) drawerSub.textContent = 'Perbarui PIN keamanan rahasia Anda.';
        const containerCurrent = document.getElementById('containerOwnerCurrentPin');
        if (containerCurrent) containerCurrent.classList.remove('hidden');
        const badge = document.getElementById('cardPinStatusBadge');
        if (badge) {
          badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span><span>PIN Aktif</span>';
          badge.className = 'font-bold text-secondary flex items-center gap-1';
        }
        const btnLabel = document.getElementById('btnPinOwnerLabel');
        if (btnLabel) btnLabel.textContent = 'Ubah PIN Owner';
        const alertDot = document.getElementById('badgePinAlert');
        if (alertDot) alertDot.remove();

        setTimeout(() => {
          closeOwnerPinModal();
          successAlert.classList.add('hidden');
        }, 1300);
      } else {
        errorAlert.textContent = data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Gagal memperbarui PIN.');
        errorAlert.classList.remove('hidden');
      }
    } catch (err) {
      errorAlert.textContent = 'Terjadi kesalahan sistem saat memperbarui PIN.';
      errorAlert.classList.remove('hidden');
    } finally {
      btn.disabled = false;
      btn.classList.remove('opacity-75');
    }
  }
</script>
@endsection
