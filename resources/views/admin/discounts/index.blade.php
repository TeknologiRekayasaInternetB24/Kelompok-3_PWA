@extends('layouts.admin')

@section('title', 'Kelola Diskon & Flash Sale Produk - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Diskon & Promo</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Diskon & Flash Sale Produk</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Terapkan diskon langsung pada item produk buket. Harga asli otomatis dicoret, badge diskon muncul di etalase, dan otomatis kembali normal saat durasi habis.</p>
    </div>

    @if(auth()->user()->role === 'owner')
    <div class="shrink-0">
      <button type="button" onclick="openPromoDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px]">bolt</span>
        <span>Pasang Diskon Baru</span>
      </button>
    </div>
    @else
    <div class="shrink-0">
      <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-cream text-sand-neutral text-xs font-semibold whitespace-nowrap">
        <span class="material-symbols-outlined text-[16px]">lock</span>
        <span>Pengaturan Khusus Owner</span>
      </span>
    </div>
    @endif
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Event Diskon -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Event Diskon</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">bolt</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $promos->count() }} <span class="text-xs font-normal text-sand-neutral">Event</span></div>
          <p class="text-xs text-sand-neutral mt-1">Program promosi & flash sale aktif</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          @if(auth()->user()->role === 'owner')
          <button type="button" onclick="openPromoDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Buat Promo</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
          @else
          <span class="text-sand-neutral text-[11px]">Hanya Owner</span>
          @endif
          <span class="text-sand-neutral text-[11px]">Flash Sale</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Target Promo -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Target Promo</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">sell</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Fleksibel <span class="text-xs font-normal text-secondary">Multi</span></div>
          <p class="text-xs text-sand-neutral mt-1">Per produk spesifik atau per kategori</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Target Otomatis</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Etalase Toko</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Mekanisme Diskon -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Harga Coret</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">local_offer</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Auto <span class="text-xs font-normal text-primary">Strike</span></div>
          <p class="text-xs text-sand-neutral mt-1">Harga dicoret & badge -% otomatis</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-primary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">local_offer</span>
            <span>Badge Promo</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Auto Reset</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Etalase Promo Publik -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Halaman Promo</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">campaign</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Publik <span class="text-xs font-normal text-secondary">/promo</span></div>
          <p class="text-xs text-sand-neutral mt-1">Daftar penawaran spesial pembeli</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('promo.public') }}" target="_blank" class="text-amber-800 font-semibold hover:underline flex items-center gap-1">
            <span>Buka /promo</span>
            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Diskon Aktif</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Promos Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Event Diskon</th>
            <th class="py-3.5 px-4">Target Produk / Kategori</th>
            <th class="py-3.5 px-4">Besaran Diskon</th>
            <th class="py-3.5 px-4">Masa Berlaku</th>
            <th class="py-3.5 px-4">Sisa Waktu</th>
            <th class="py-3.5 px-4 text-center">Status</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($promos as $promo)
            @php
              $isOngoing = $promo->isCurrentlyActive();
              $daysLeft = $promo->days_remaining;
            @endphp
            <tr class="hover:bg-surface-cream/30 transition-colors {{ !$isOngoing ? 'opacity-60 bg-surface-cream/10' : '' }}">
              <td class="py-3.5 px-4">
                <div class="font-bold text-espresso-deep text-sm">{{ $promo->title }}</div>
                <span class="text-[11px] text-sand-neutral">{{ $promo->code }}</span>
              </td>

              <td class="py-3.5 px-4">
                @if($promo->product)
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[16px]">local_florist</span>
                    <span class="font-semibold text-espresso-deep">{{ $promo->product->name }}</span>
                  </div>
                  <span class="text-[10px] text-sand-neutral">Produk Khusus</span>
                @elseif($promo->category)
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[16px]">category</span>
                    <span class="font-semibold text-espresso-deep">Semua {{ $promo->category->name }}</span>
                  </div>
                  <span class="text-[10px] text-sand-neutral">Seluruh Kategori</span>
                @else
                  <span class="font-semibold text-espresso-deep">Semua Produk Etalase</span>
                  <span class="block text-[10px] text-sand-neutral">Toko Global</span>
                @endif
              </td>

              <td class="py-3.5 px-4">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-rose-accent/15 text-primary font-bold text-xs">
                  <span class="material-symbols-outlined text-[14px]">sell</span>
                  <span>{{ $promo->type === 'percent' ? '-' . $promo->amount . '%' : '-Rp ' . number_format($promo->amount, 0, ',', '.') }}</span>
                </span>
              </td>

              <td class="py-3.5 px-4 text-sand-neutral">
                <p class="font-medium text-espresso-deep">Durasi {{ $promo->duration_days }} Hari</p>
                <p class="text-[11px]">{{ $promo->start_date ? $promo->start_date->format('d M') : 'Mulai' }} s/d {{ $promo->end_date ? $promo->end_date->format('d M Y') : 'Seterusnya' }}</p>
              </td>

              <td class="py-3.5 px-4">
                @if($isOngoing)
                  @if($daysLeft === 0)
                    <span class="px-2.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold animate-pulse">Berakhir Hari Ini!</span>
                  @else
                    <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-secondary text-[10px] font-bold">Sisa {{ $daysLeft }} hari lagi</span>
                  @endif
                @else
                  <span class="px-2.5 py-0.5 rounded-full bg-surface-cream text-sand-neutral text-[10px]">Masa Promo Habis</span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-center">
                @if(auth()->user()->role === 'owner')
                <form action="{{ route('admin.promos.toggle', $promo->id) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="px-3 py-1 rounded-full text-[10px] font-bold transition-all {{ $promo->is_active ? 'bg-secondary text-white' : 'bg-surface-cream text-sand-neutral' }}" title="Klik untuk mengubah status">
                    {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                  </button>
                </form>
                @else
                  <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $promo->is_active ? 'bg-secondary text-white' : 'bg-surface-cream text-sand-neutral' }}">
                    {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-right">
                @if(auth()->user()->role === 'owner')
                <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" class="inline" data-confirm="Hapus diskon '{{ $promo->title }}'? Produk yang terkait akan otomatis kembali ke harga aslinya." data-confirm-title="Hapus Promo Diskon">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary transition-colors" title="Hapus Diskon">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </form>
                @else
                  <span class="text-sand-neutral text-[11px]">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-16 text-center text-sand-neutral">
                <div class="flex flex-col items-center justify-center gap-3">
                  <div class="w-12 h-12 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral">
                    <span class="material-symbols-outlined text-2xl">bolt</span>
                  </div>
                  <div>
                    <p class="font-bold text-espresso-deep text-sm">Belum Ada Diskon / Flash Sale Aktif</p>
                    <p class="text-xs text-sand-neutral max-w-sm mt-0.5">Database bersih dan siap digunakan. Anda dapat memasang diskon potongan harga langsung ke produk atau kategori tertentu.</p>
                  </div>
                  @if(auth()->user()->role === 'owner')
                  <button type="button" onclick="openPromoDrawer()" class="mt-2 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">add_circle</span>
                    <span>Pasang Diskon Produk Perdana</span>
                  </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@if(auth()->user()->role === 'owner')
<!-- CREATE DISCOUNT DRAWER (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="promoDrawer" class="fixed inset-0 z-50 hidden">
  <div id="promoDrawerBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closePromoDrawer()"></div>
  <div id="promoDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-lg bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Pasang Diskon / Flash Sale</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Potongan harga langsung diterapkan pada produk di etalase.</p>
      </div>
      <button type="button" onclick="closePromoDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="promoForm" method="POST" action="{{ route('admin.promos.store') }}" class="space-y-4">
        @csrf

        <!-- 1. Detail Event Promo & Target -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">local_offer</span>
            <span>1. Detail Event Promo & Target</span>
          </h3>

          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Event Diskon *</label>
              <input type="text" name="title" required placeholder="Contoh: Flash Sale Wisuda 20% / Promo Spesial Akhir Pekan" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Pilih Kategori Produk (Opsional)</label>
                <select name="category_id" id="promoCategoryId" onchange="filterProductsByCategory()" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="">-- Semua Kategori --</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Pilih Produk Spesifik (Opsional)</label>
                <select name="product_id" id="promoProductId" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="">-- Semua Produk --</option>
                  @foreach($products as $prod)
                    <option value="{{ $prod->id }}" data-category="{{ $prod->category_id }}">{{ $prod->name }} (Rp {{ number_format($prod->price, 0, ',', '.') }})</option>
                  @endforeach
                </select>
              </div>
            </div>
            <p class="text-[10px] text-sand-neutral">Tips: Biarkan pilihan produk kosong jika ingin diskon ini berlaku otomatis untuk seluruh buket di kategori yang dipilih.</p>
          </div>
        </div>

        <!-- 2. Besaran & Masa Berlaku Diskon -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">payments</span>
            <span>2. Besaran & Masa Berlaku Diskon</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Tipe Diskon *</label>
                <select name="type" id="promoTypeSelect" onchange="toggleDiscountType()" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="percent">Persentase (%)</option>
                  <option value="fixed">Nominal Tetap (Rp)</option>
                </select>
              </div>
              <div>
                <label id="amountLabel" class="block text-xs font-semibold text-espresso-deep mb-1">Besaran Diskon (%) *</label>
                <div class="relative">
                  <span id="amountPrefix" class="hidden absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-sand-neutral">Rp</span>
                  <input type="number" name="amount" id="promoAmountInput" required min="0" placeholder="Contoh: 15" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs font-bold text-primary focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
                </div>
                <p id="amountHelp" class="text-[10px] text-sand-neutral mt-0.5">Masukkan angka persen (contoh: 15 untuk diskon 15%).</p>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Masa Berlaku Diskon *</label>
              <select name="duration_days" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                <option value="1">1 Hari (Kilat 24 Jam)</option>
                <option value="2">2 Hari</option>
                <option value="3" selected>3 Hari (Standar Flash Sale)</option>
                <option value="5">5 Hari</option>
                <option value="7">7 Hari (1 Minggu Penuh)</option>
                <option value="14">14 Hari (2 Minggu)</option>
                <option value="30">30 Hari (1 Bulan)</option>
              </select>
              <p class="text-[10px] text-sand-neutral mt-0.5">Setelah masa berlaku habis, diskon otomatis dihentikan dan harga produk di etalase kembali normal.</p>
            </div>

            <div class="flex items-center gap-2 pt-1">
              <input type="checkbox" name="is_active" value="1" id="promoActive" checked class="w-4 h-4 rounded text-primary accent-primary cursor-pointer"/>
              <label for="promoActive" class="text-xs font-semibold text-espresso-deep cursor-pointer">
                Langsung aktifkan diskon ini di etalase toko
              </label>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closePromoDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="promoForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Terapkan Diskon</span>
      </button>
    </div>
  </div>
</div>
@endif
@endsection

@section('scripts')
<script>
  function openPromoDrawer() {
    const drawer = document.getElementById('promoDrawer');
    const backdrop = document.getElementById('promoDrawerBackdrop');
    const panel = document.getElementById('promoDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closePromoDrawer() {
    const drawer = document.getElementById('promoDrawer');
    const backdrop = document.getElementById('promoDrawerBackdrop');
    const panel = document.getElementById('promoDrawerPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  function filterProductsByCategory() {
    const selectedCat = document.getElementById('promoCategoryId').value;
    const prodSelect = document.getElementById('promoProductId');
    const options = prodSelect.querySelectorAll('option');

    options.forEach((opt, idx) => {
      if (idx === 0) return;
      const catId = opt.getAttribute('data-category');
      if (!selectedCat || catId === selectedCat) {
        opt.style.display = 'block';
      } else {
        opt.style.display = 'none';
      }
    });

    prodSelect.value = '';
  }

  function toggleDiscountType() {
    const type = document.getElementById('promoTypeSelect').value;
    const label = document.getElementById('amountLabel');
    const input = document.getElementById('promoAmountInput');
    const prefix = document.getElementById('amountPrefix');
    const help = document.getElementById('amountHelp');

    if (type === 'fixed') {
      label.textContent = 'Nominal Potongan (Rp) *';
      input.placeholder = 'Contoh: 15000 (artinya potong Rp 15.000)';
      prefix.classList.remove('hidden');
      input.classList.remove('px-3.5');
      input.classList.add('pl-9', 'pr-3.5');
      help.textContent = 'Masukkan angka rupiah (contoh: 15000 untuk potongan langsung Rp 15.000).';
    } else {
      label.textContent = 'Besaran Diskon (%) *';
      input.placeholder = 'Contoh: 15 (artinya diskon 15%)';
      prefix.classList.add('hidden');
      input.classList.remove('pl-9');
      input.classList.add('px-3.5');
      help.textContent = 'Masukkan angka persen (contoh: 15 untuk diskon 15%).';
    }
  }
</script>
@endsection
