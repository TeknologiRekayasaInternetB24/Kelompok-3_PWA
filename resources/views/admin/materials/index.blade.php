@extends('layouts.admin')

@section('title', 'Stok Bahan Baku Toko - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Stok Bahan Baku</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Inventaris Bahan Baku Florist</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Pemantauan stok pita satin, kertas cellophane, bunga artificial, busa oasis, dan kardus kemasan di Pati.</p>
    </div>

    <div class="shrink-0">
      <button type="button" onclick="openCreateMaterialDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Tambah Bahan Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Bahan -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Bahan</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">inventory_2</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $materials->total() }} <span class="text-xs font-normal text-sand-neutral">Item</span></div>
          <p class="text-xs text-sand-neutral mt-1">Katalog bahan aktif studio</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Studio Inventory</span>
          </span>
          <button type="button" onclick="openCreateMaterialDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group cursor-pointer">
            <span>Tambah Bahan</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Card 2: Kritis & Menipis -->
    <div class="bg-surface-elevated rounded-3xl border {{ $lowStockMaterials->count() > 0 ? 'border-primary/50' : 'border-border-delicate' }} hover:border-primary/60 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-primary font-semibold">Kritis & Menipis</span>
            <div class="w-10 h-10 rounded-2xl {{ $lowStockMaterials->count() > 0 ? 'bg-primary text-white' : 'bg-sage-soft text-secondary' }} flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">warning</span>
            </div>
          </div>
          <div class="text-3xl font-bold {{ $lowStockMaterials->count() > 0 ? 'text-primary' : 'text-espresso-deep' }}">
            {{ $lowStockMaterials->count() }} <span class="text-xs font-normal text-sand-neutral">Bahan</span>
          </div>
          <p class="text-xs text-sand-neutral mt-1">
            {{ $lowStockMaterials->count() > 0 ? 'Perlu order restock supplier' : 'Semua stok dalam batas aman' }}
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="{{ $lowStockMaterials->count() > 0 ? 'text-primary' : 'text-secondary' }} font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">{{ $lowStockMaterials->count() > 0 ? 'priority_high' : 'verified' }}</span>
            <span>{{ $lowStockMaterials->count() > 0 ? 'Restock Segera' : 'Stok Terkendali' }}</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Batas Minimum</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Stok Aman -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 via-teal-400 to-secondary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Stok Aman</span>
            <div class="w-10 h-10 rounded-2xl bg-sage-soft text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">verified</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ max(0, $materials->total() - $lowStockMaterials->count()) }} <span class="text-xs font-normal text-sand-neutral">Bahan</span></div>
          <p class="text-xs text-sand-neutral mt-1">Siap pengerjaan buket pesanan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">done_all</span>
            <span>Siap Pakai</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Bebas Kendala</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Estimasi Nilai Stok / Status Operasional -->
    @if(auth()->user()->role === 'owner')
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Estimasi Nilai Stok</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">payments</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Rp {{ number_format($totalValuation, 0, ',', '.') }}</div>
          <p class="text-xs text-sand-neutral mt-1">Valuasi fisik gudang bahan toko Pati</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Modal Bahan Studio</span>
          <span class="font-bold text-espresso-deep">Total Valuasi</span>
        </div>
      </div>
    </div>
    @else
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-secondary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Status Operasional</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">inventory</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-secondary">{{ max(0, $materials->total() - $lowStockMaterials->count()) }} / {{ $materials->total() }}</div>
          <p class="text-xs text-sand-neutral mt-1">Varian bahan siap dipakai merangkai</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">task_alt</span>
            <span>Kesiapan Produksi</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Ready Stok</span>
        </div>
      </div>
    </div>
    @endif
  </div>

  <!-- Toolbar & Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="p-4 border-b border-border-delicate flex flex-col sm:flex-row items-center justify-between gap-3">
      <form method="GET" action="{{ route('admin.materials.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
        <div class="relative w-full sm:w-72">
          <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-sand-neutral text-[18px]">search</span>
          <input type="text" name="cari" value="{{ $search }}" placeholder="Cari nama bahan..." class="w-full pl-10 pr-4 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none"/>
        </div>
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep">
          <option value="">Semua Stok</option>
          <option value="kritis" {{ $filter === 'kritis' ? 'selected' : '' }}>Hanya Kritis / Menipis</option>
        </select>
        @if($search || $filter)
          <a href="{{ route('admin.materials.index') }}" class="px-3 py-2 rounded-full bg-surface-cream text-xs text-sand-neutral">Reset</a>
        @endif
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Nama Bahan Baku</th>
            <th class="py-3.5 px-4">Kategori</th>
            <th class="py-3.5 px-4 text-center">Sisa Stok</th>
            <th class="py-3.5 px-4 text-center">Batas Min</th>
            @if(auth()->user()->role === 'owner')
            <th class="py-3.5 px-4">Harga / Satuan</th>
            @else
            <th class="py-3.5 px-4 text-center">Status Varian</th>
            @endif
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($materials as $mat)
            @php $isLow = $mat->isLowStock(); @endphp
            <tr class="hover:bg-surface-cream/30 transition-colors {{ $isLow ? 'bg-blush-soft/10' : '' }}">
              <td class="py-3.5 px-4">
                <div class="font-bold text-espresso-deep flex items-center gap-2">
                  @if($isLow)
                    <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                  @endif
                  <span>{{ $mat->name }}</span>
                </div>
              </td>

              <td class="py-3.5 px-4">
                <span class="px-2.5 py-0.5 rounded-full bg-surface-cream text-espresso-deep text-[11px]">
                  {{ $mat->category }}
                </span>
              </td>

              <td class="py-3.5 px-4 text-center">
                <span class="font-bold text-sm {{ $isLow ? 'text-primary' : 'text-espresso-deep' }}">
                  {{ (int)$mat->current_stock == $mat->current_stock ? (int)$mat->current_stock : $mat->current_stock }} {{ $mat->unit }}
                </span>
                @if($isLow)
                  <span class="block text-[10px] text-primary font-bold">MENIPIS</span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-center text-sand-neutral">
                {{ (int)$mat->minimum_stock == $mat->minimum_stock ? (int)$mat->minimum_stock : $mat->minimum_stock }} {{ $mat->unit }}
              </td>

              @if(auth()->user()->role === 'owner')
              <td class="py-3.5 px-4">
                <div class="font-bold text-espresso-deep">{{ $mat->cost_per_unit > 0 ? 'Rp ' . number_format($mat->cost_per_unit, 0, ',', '.') : '-' }}</div>
              </td>
              @else
              <td class="py-3.5 px-4 text-center">
                <span class="px-2.5 py-0.5 rounded-full {{ $isLow ? 'bg-blush-soft text-primary font-bold' : 'bg-surface-cream text-secondary font-semibold' }} text-[11px]">
                  {{ $isLow ? 'Perlu Restock' : 'Siap Pakai' }}
                </span>
              </td>
              @endif

              <td class="py-3.5 px-4 text-right space-x-1">
                <button type="button" onclick="openAdjustModal({{ $mat->toJson() }})" class="px-3 py-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary font-bold text-[11px] cursor-pointer" title="Tambah / Kurangi Stok">
                  ± Stok
                </button>
                <form action="{{ route('admin.materials.destroy', $mat->id) }}" method="POST" class="inline" data-confirm="Hapus bahan baku '{{ $mat->name }}'? Riwayat mutasi bahan ini akan tetap diarsipkan." data-confirm-title="Hapus Bahan Baku">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary cursor-pointer" title="Hapus">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-sand-neutral">
                <div class="flex flex-col items-center justify-center gap-2">
                  <div class="w-12 h-12 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral">
                    <span class="material-symbols-outlined text-2xl">inventory_2</span>
                  </div>
                  <p class="font-bold text-espresso-deep">Inventaris Bahan Masih Kosong</p>
                  <p class="text-xs text-sand-neutral max-w-sm">Data stok bersih. Klik tombol di bawah untuk mencatat bahan baku pita satin, kertas cellophane, atau bunga artificial Anda.</p>
                  <button type="button" onclick="openCreateMaterialDrawer()" class="mt-2 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container">
                    Tambah Bahan Baku Baru
                  </button>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-border-delicate">
      {{ $materials->withQueryString()->links() }}
    </div>
  </div>
</div>

<!-- ADJUST STOCK MODAL -->
<div id="adjustModal" class="fixed inset-0 z-50 luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-sm w-full border border-border-delicate shadow-2xl relative overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate mb-4">
        <div>
          <h3 class="font-serif text-lg font-bold text-espresso-deep">Penyesuaian Stok</h3>
          <p id="adjustMatName" class="text-xs font-semibold text-primary mt-0.5"></p>
        </div>
        <button type="button" onclick="closeAdjustModal()" class="w-7 h-7 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>

      <!-- Current Stock Info Box -->
      <div class="mb-4 p-3.5 rounded-2xl bg-surface-cream border border-border-delicate flex items-center justify-between">
        <div>
          <span class="text-[10px] uppercase tracking-wider font-semibold text-sand-neutral block">Sisa Stok Saat Ini</span>
          <span id="adjustCurrentStockBadge" class="text-lg font-bold text-espresso-deep">0</span>
        </div>
        <div class="text-right">
          <span class="text-[10px] uppercase tracking-wider font-semibold text-sand-neutral block">Perkiraan Akhir</span>
          <span id="adjustPreviewStockBadge" class="text-lg font-bold text-secondary">0</span>
        </div>
      </div>

      <form id="adjustForm" method="POST" action="" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1.5">Jenis Penyesuaian</label>
          <div class="grid grid-cols-2 gap-2">
            <label id="adjustTypeInCard" class="flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-secondary-container/60 border-2 border-secondary cursor-pointer text-xs font-bold text-secondary transition-all">
              <input type="radio" name="type" value="in" checked onchange="updateAdjustPreview()" class="accent-secondary"/>
              <span>+ Tambah Stok</span>
            </label>
            <label id="adjustTypeOutCard" class="flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-surface-cream border border-border-delicate cursor-pointer text-xs font-bold text-primary transition-all">
              <input type="radio" name="type" value="out" onchange="updateAdjustPreview()" class="accent-primary"/>
              <span>- Kurangi Stok</span>
            </label>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1"><span id="adjustQtyActionLabel">Jumlah Ditambahkan</span> (<span id="adjustUnitLabel"></span>) *</label>
          <input type="number" step="any" min="0.01" name="quantity" id="adjustQuantityInput" required placeholder="Contoh: 5" oninput="updateAdjustPreview()" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-bold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
          <p id="adjustPreviewText" class="text-[11px] text-sand-neutral mt-1"></p>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Keterangan <span class="text-sand-neutral font-normal">(Opsional)</span></label>
          <input type="text" name="notes" id="adjustNotesInput" placeholder="Contoh: Beli stok baru dari toko" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
        </div>

        <div class="pt-3 border-t border-border-delicate flex items-center justify-end gap-2">
          <button type="button" onclick="closeAdjustModal()" class="px-4 py-2 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" id="adjustSubmitBtn" class="px-5 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container cursor-pointer">Simpan Stok</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- CREATE MATERIAL DRAWER (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="createMaterialDrawer" class="fixed inset-0 z-50 hidden">
  <div id="createMaterialDrawerBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeCreateMaterialDrawer()"></div>
  <div id="createMaterialDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-lg bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Tambah Bahan Baku Baru</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Catat bahan baku pendukung florist toko.</p>
      </div>
      <button type="button" onclick="closeCreateMaterialDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="createMaterialForm" method="POST" action="{{ route('admin.materials.store') }}" class="space-y-4">
        @csrf

        <!-- 1. Spesifikasi Bahan Baku -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">inventory_2</span>
            <span>1. Spesifikasi Bahan Baku</span>
          </h3>

          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Bahan Baku *</label>
              <input type="text" name="name" required placeholder="Contoh: Kain Pita Satin Dusty Pink 2.5cm" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <!-- Kategori Bahan -->
              <div>
                <div class="flex items-center justify-between mb-1">
                  <label class="block text-xs font-semibold text-espresso-deep">Kategori Bahan *</label>
                  <button type="button" onclick="openManageCategoryModal()" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5 cursor-pointer">
                    <span class="material-symbols-outlined text-[13px]">settings</span>
                    <span>Kelola</span>
                  </button>
                </div>
                <select name="category" id="materialCategorySelect" required onchange="checkCustomCategory(this)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  @if($materialCategories->isEmpty())
                    <option value="" selected disabled>-- Pilih / Tambah Kategori --</option>
                  @endif
                  @foreach($materialCategories as $cat)
                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                  @endforeach
                  <option value="__new__" class="font-bold text-primary bg-blush-soft">+ Tambah Kategori Baru...</option>
                </select>
                <!-- Inline Input Tambah Kategori Baru -->
                <div id="inlineCategoryBox" class="hidden mt-2 p-2.5 bg-blush-soft/60 rounded-xl border border-blush-medium/60 space-y-2">
                  <input type="text" id="newCategoryInput" placeholder="Ketik nama kategori baru..." class="w-full px-3 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-espresso-deep focus:outline-none focus:ring-1 focus:ring-rose-accent" onkeydown="if(event.key==='Enter'){event.preventDefault();saveInlineCategory();}"/>
                  <p id="inlineCategoryError" class="hidden text-[10px] text-primary font-semibold"></p>
                  <div class="flex flex-col gap-1.5">
                    <span class="text-[10px] text-primary font-medium leading-snug">Klik Simpan agar kategori langsung terpilih</span>
                    <div class="flex items-center justify-end gap-1.5">
                      <button type="button" onclick="cancelInlineCategory()" class="px-2.5 py-1 rounded-md bg-surface-cream text-[11px] font-semibold text-sand-neutral hover:bg-surface-elevated cursor-pointer">Batal</button>
                      <button type="button" onclick="saveInlineCategory()" class="px-3 py-1 rounded-md bg-primary text-white text-[11px] font-bold hover:bg-on-primary-container shadow-sm cursor-pointer">Simpan</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Satuan Bahan -->
              <div>
                <div class="flex items-center justify-between mb-1">
                  <label class="block text-xs font-semibold text-espresso-deep">Satuan Bahan *</label>
                  <button type="button" onclick="openManageUnitModal()" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5 cursor-pointer">
                    <span class="material-symbols-outlined text-[13px]">settings</span>
                    <span>Kelola</span>
                  </button>
                </div>
                <select name="unit" id="materialUnitSelect" required onchange="checkCustomUnit(this)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  @if($materialUnits->isEmpty())
                    <option value="" selected disabled>-- Pilih / Tambah Satuan --</option>
                  @endif
                  @foreach($materialUnits as $u)
                    <option value="{{ $u->name }}">{{ $u->name }}</option>
                  @endforeach
                  <option value="__new__" class="font-bold text-primary bg-blush-soft">+ Tambah Satuan Baru...</option>
                </select>
                <!-- Inline Input Tambah Satuan Baru -->
                <div id="inlineUnitBox" class="hidden mt-2 p-2.5 bg-blush-soft/60 rounded-xl border border-blush-medium/60 space-y-2">
                  <input type="text" id="newUnitInput" placeholder="Ketik satuan baru (misal: Roll, Meter, Pack)..." class="w-full px-3 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-espresso-deep focus:outline-none focus:ring-1 focus:ring-rose-accent" onkeydown="if(event.key==='Enter'){event.preventDefault();saveInlineUnit();}"/>
                  <p id="inlineUnitError" class="hidden text-[10px] text-primary font-semibold"></p>
                  <div class="flex flex-col gap-1.5">
                    <span class="text-[10px] text-primary font-medium leading-snug">Klik Simpan agar satuan langsung terpilih</span>
                    <div class="flex items-center justify-end gap-1.5">
                      <button type="button" onclick="cancelInlineUnit()" class="px-2.5 py-1 rounded-md bg-surface-cream text-[11px] font-semibold text-sand-neutral hover:bg-surface-elevated cursor-pointer">Batal</button>
                      <button type="button" onclick="saveInlineUnit()" class="px-3 py-1 rounded-md bg-primary text-white text-[11px] font-bold hover:bg-on-primary-container shadow-sm cursor-pointer">Simpan</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Stok & Biaya Pembelian -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">payments</span>
            <span>2. Stok Fisik & Biaya Bahan</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Stok Awal Fisik *</label>
                <input type="number" step="1" min="0" name="current_stock" required value="10" placeholder="Contoh: 10" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Batas Minimum Peringatan *</label>
                <input type="number" step="1" min="0" name="minimum_stock" required value="5" placeholder="Contoh: 5" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            </div>

            @if(auth()->user()->role === 'owner')
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Harga Beli / Satuan (Rp) <span class="text-sand-neutral font-normal">(Opsional)</span></label>
              <input type="number" min="0" name="cost_per_unit" placeholder="Contoh: 28000" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>
            @else
            <input type="hidden" name="cost_per_unit" value="0"/>
            @endif
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeCreateMaterialDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="createMaterialForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Bahan</span>
      </button>
    </div>
  </div>
</div>

<!-- MODAL KELOLA KATEGORI BAHAN -->
<div id="manageCategoryModal" class="fixed inset-0 z-[70] luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-md w-full border border-border-delicate shadow-2xl relative max-h-[85vh] flex flex-col overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6 flex flex-col flex-1 overflow-hidden">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">category</span>
          <h3 class="font-serif text-base font-bold text-espresso-deep">Kelola Kategori Bahan</h3>
        </div>
        <button type="button" onclick="closeManageCategoryModal()" class="w-7 h-7 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
      </div>

      <!-- Tambah Kategori Baru Form -->
      <form onsubmit="submitManageOption(event, 'category')" class="pt-4 pb-2 flex gap-2">
        <input type="text" id="manageCategoryNewInput" required placeholder="Tambah kategori baru..." class="flex-1 px-3 py-2 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-sm shrink-0 cursor-pointer">
          + Tambah
        </button>
      </form>
      <p id="manageCategoryFeedback" class="hidden text-[11px] font-semibold px-2 py-1 rounded-lg mb-1"></p>

      <!-- Daftar Kategori Terdaftar -->
      <div id="manageCategoryList" class="flex-1 overflow-y-auto divide-y divide-border-delicate my-2 pr-1 space-y-1 luxe-scrollbar">
        @forelse($materialCategories as $mCat)
          <div class="py-2.5 px-2 flex items-center justify-between hover:bg-surface-cream/50 rounded-lg gap-2" data-option-row="{{ $mCat->id }}" data-option-name="{{ $mCat->name }}">
            <span class="option-label text-xs font-semibold text-espresso-deep truncate">{{ $mCat->name }}</span>
            <div class="option-actions flex items-center gap-1 shrink-0">
              <button type="button" onclick="startEditOption('category', {{ $mCat->id }}, this)" class="p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer" title="Ubah Nama">
                <span class="material-symbols-outlined text-[15px]">edit</span>
              </button>
              <button type="button" onclick="confirmDeleteOption('category', {{ $mCat->id }}, this)" class="p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer" title="Hapus">
                <span class="material-symbols-outlined text-[15px]">delete</span>
              </button>
            </div>
          </div>
        @empty
          <p class="option-empty text-xs text-sand-neutral text-center py-4">Belum ada kategori tersimpan.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

<!-- MODAL KELOLA SATUAN BAHAN -->
<div id="manageUnitModal" class="fixed inset-0 z-[70] luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-md w-full border border-border-delicate shadow-2xl relative max-h-[85vh] flex flex-col overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6 flex flex-col flex-1 overflow-hidden">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px]">straighten</span>
          <h3 class="font-serif text-base font-bold text-espresso-deep">Kelola Satuan Bahan</h3>
        </div>
        <button type="button" onclick="closeManageUnitModal()" class="w-7 h-7 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
      </div>

      <!-- Tambah Satuan Baru Form -->
      <form onsubmit="submitManageOption(event, 'unit')" class="pt-4 pb-2 flex gap-2">
        <input type="text" id="manageUnitNewInput" required placeholder="Tambah satuan baru (misal: Slop, Box)..." class="flex-1 px-3 py-2 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-sm shrink-0 cursor-pointer">
          + Tambah
        </button>
      </form>
      <p id="manageUnitFeedback" class="hidden text-[11px] font-semibold px-2 py-1 rounded-lg mb-1"></p>

      <!-- Daftar Satuan Terdaftar -->
      <div id="manageUnitList" class="flex-1 overflow-y-auto divide-y divide-border-delicate my-2 pr-1 space-y-1 luxe-scrollbar">
        @forelse($materialUnits as $mUnit)
          <div class="py-2.5 px-2 flex items-center justify-between hover:bg-surface-cream/50 rounded-lg gap-2" data-option-row="{{ $mUnit->id }}" data-option-name="{{ $mUnit->name }}">
            <span class="option-label text-xs font-semibold text-espresso-deep truncate">{{ $mUnit->name }}</span>
            <div class="option-actions flex items-center gap-1 shrink-0">
              <button type="button" onclick="startEditOption('unit', {{ $mUnit->id }}, this)" class="p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer" title="Ubah Nama">
                <span class="material-symbols-outlined text-[15px]">edit</span>
              </button>
              <button type="button" onclick="confirmDeleteOption('unit', {{ $mUnit->id }}, this)" class="p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer" title="Hapus">
                <span class="material-symbols-outlined text-[15px]">delete</span>
              </button>
            </div>
          </div>
        @empty
          <p class="option-empty text-xs text-sand-neutral text-center py-4">Belum ada satuan tersimpan.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  const CSRF_TOKEN = '{{ csrf_token() }}';
  let activeAdjustMaterial = null;

  function formatStockNumber(val) {
    const num = Number(val) || 0;
    return Number.isInteger(num) ? String(num) : String(parseFloat(num.toFixed(2)));
  }

  function openAdjustModal(mat) {
    activeAdjustMaterial = mat;
    const current = Number(mat.current_stock) || 0;
    const min = Number(mat.minimum_stock) || 0;

    document.getElementById('adjustForm').action = `/admin/stok-bahan/${mat.id}/adjust`;
    document.getElementById('adjustMatName').textContent = mat.name;
    document.getElementById('adjustUnitLabel').textContent = mat.unit;

    const currentBadge = document.getElementById('adjustCurrentStockBadge');
    currentBadge.textContent = `${formatStockNumber(current)} ${mat.unit}`;
    currentBadge.className = `text-lg font-bold ${current <= min ? 'text-primary' : 'text-espresso-deep'}`;

    const qtyInput = document.getElementById('adjustQuantityInput');
    qtyInput.value = '';
    const notesInput = document.getElementById('adjustNotesInput');
    if (notesInput) notesInput.value = '';
    const radioIn = document.querySelector('#adjustForm input[name="type"][value="in"]');
    if (radioIn) radioIn.checked = true;

    updateAdjustPreview();
    document.getElementById('adjustModal').classList.remove('hidden');
    document.getElementById('adjustModal').classList.add('flex');
    setTimeout(() => qtyInput.focus(), 100);
  }

  function updateAdjustPreview() {
    if (!activeAdjustMaterial) return;
    const current = Number(activeAdjustMaterial.current_stock) || 0;
    const unit = activeAdjustMaterial.unit;
    const qty = Number(document.getElementById('adjustQuantityInput').value) || 0;
    const typeEl = document.querySelector('#adjustForm input[name="type"]:checked');
    const type = typeEl ? typeEl.value : 'in';

    const inCard = document.getElementById('adjustTypeInCard');
    const outCard = document.getElementById('adjustTypeOutCard');
    const actionLabel = document.getElementById('adjustQtyActionLabel');
    const notesInput = document.getElementById('adjustNotesInput');
    const previewBadge = document.getElementById('adjustPreviewStockBadge');
    const previewText = document.getElementById('adjustPreviewText');
    const submitBtn = document.getElementById('adjustSubmitBtn');

    if (type === 'in') {
      if (inCard) inCard.className = 'flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-secondary-container/60 border-2 border-secondary cursor-pointer text-xs font-bold text-secondary transition-all';
      if (outCard) outCard.className = 'flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-surface-cream border border-border-delicate cursor-pointer text-xs font-bold text-primary transition-all';
      if (actionLabel) actionLabel.textContent = 'Jumlah Ditambahkan';
      if (notesInput) notesInput.placeholder = 'Contoh: Beli stok baru / restock supplier';
      submitBtn.textContent = 'Simpan Penambahan';
    } else {
      if (inCard) inCard.className = 'flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-surface-cream border border-border-delicate cursor-pointer text-xs font-bold text-secondary transition-all';
      if (outCard) outCard.className = 'flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-blush-soft border-2 border-primary cursor-pointer text-xs font-bold text-primary transition-all';
      if (actionLabel) actionLabel.textContent = 'Jumlah Dikurangi';
      if (notesInput) notesInput.placeholder = 'Contoh: Dipakai untuk buket wisuda / rusak';
      submitBtn.textContent = 'Simpan Pengurangan';
    }

    if (qty <= 0) {
      previewBadge.textContent = `${formatStockNumber(current)} ${unit}`;
      previewBadge.className = 'text-lg font-bold text-sand-neutral';
      previewText.textContent = `Masukkan jumlah untuk melihat sisa stok setelah ${type === 'in' ? 'ditambah' : 'dikurangi'}.`;
      previewText.className = 'text-[11px] text-sand-neutral mt-1';
      submitBtn.disabled = false;
      submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      return;
    }

    const result = type === 'in' ? current + qty : current - qty;
    if (result < 0) {
      previewBadge.textContent = `Kurang ${formatStockNumber(Math.abs(result))} ${unit}`;
      previewBadge.className = 'text-sm font-bold text-primary';
      previewText.textContent = `Stok tidak mencukupi! Sisa stok saat ini hanya ${formatStockNumber(current)} ${unit}.`;
      previewText.className = 'text-[11px] text-primary font-semibold mt-1';
      submitBtn.disabled = true;
      submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    } else {
      previewBadge.textContent = `${formatStockNumber(result)} ${unit}`;
      previewBadge.className = `text-lg font-bold ${type === 'in' ? 'text-secondary' : 'text-primary'}`;
      previewText.textContent = `${formatStockNumber(current)} ${unit} ${type === 'in' ? '+' : '-'} ${formatStockNumber(qty)} ${unit} = ${formatStockNumber(result)} ${unit}`;
      previewText.className = `text-[11px] font-semibold mt-1 ${type === 'in' ? 'text-secondary' : 'text-espresso-deep'}`;
      submitBtn.disabled = false;
      submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }
  }

  function closeAdjustModal() {
    document.getElementById('adjustModal').classList.add('hidden');
    document.getElementById('adjustModal').classList.remove('flex');
    activeAdjustMaterial = null;
  }

  function openCreateMaterialDrawer() {
    const drawer = document.getElementById('createMaterialDrawer');
    const backdrop = document.getElementById('createMaterialDrawerBackdrop');
    const panel = document.getElementById('createMaterialDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeCreateMaterialDrawer() {
    const drawer = document.getElementById('createMaterialDrawer');
    const backdrop = document.getElementById('createMaterialDrawerBackdrop');
    const panel = document.getElementById('createMaterialDrawerPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  // --- Shared Option Manager (Kategori & Satuan Bahan) ---
  const OPTION_CONFIG = {
    category: {
      baseUrl: '/admin/stok-bahan/kategori',
      storeUrl: '{{ route("admin.materials.category.store") }}',
      responseKey: 'category',
      selectId: 'materialCategorySelect',
      inlineBoxId: 'inlineCategoryBox',
      inlineInputId: 'newCategoryInput',
      modalId: 'manageCategoryModal',
      modalInputId: 'manageCategoryNewInput',
      listId: 'manageCategoryList',
      feedbackId: 'manageCategoryFeedback',
      emptyText: 'Belum ada kategori tersimpan.',
      label: 'kategori'
    },
    unit: {
      baseUrl: '/admin/stok-bahan/satuan',
      storeUrl: '{{ route("admin.materials.unit.store") }}',
      responseKey: 'unit',
      selectId: 'materialUnitSelect',
      inlineBoxId: 'inlineUnitBox',
      inlineInputId: 'newUnitInput',
      modalId: 'manageUnitModal',
      modalInputId: 'manageUnitNewInput',
      listId: 'manageUnitList',
      feedbackId: 'manageUnitFeedback',
      emptyText: 'Belum ada satuan tersimpan.',
      label: 'satuan'
    }
  };

  function showOptionFeedback(kind, message, isError = false) {
    const cfg = OPTION_CONFIG[kind];
    const el = document.getElementById(cfg.feedbackId);
    if (!el) return;
    el.textContent = message;
    el.className = `text-[11px] font-semibold px-2.5 py-1.5 rounded-lg mb-1 ${isError ? 'bg-blush-soft text-primary' : 'bg-secondary-container text-secondary'}`;
    el.classList.remove('hidden');
    clearTimeout(el._hideTimer);
    el._hideTimer = setTimeout(() => el.classList.add('hidden'), 3000);
  }

  function syncSelectOption(kind, action, name, oldName = null) {
    const select = document.getElementById(OPTION_CONFIG[kind].selectId);
    if (!select) return;
    const newMarker = select.querySelector('option[value="__new__"]');

    if (action === 'add') {
      const opt = document.createElement('option');
      opt.value = name;
      opt.textContent = name;
      select.insertBefore(opt, newMarker);
      select.value = name;
    } else if (action === 'rename') {
      const opt = Array.from(select.options).find(o => o.value === oldName);
      if (opt) {
        opt.value = name;
        opt.textContent = name;
      }
    } else if (action === 'remove') {
      const opt = Array.from(select.options).find(o => o.value === name);
      if (opt) opt.remove();
      if (!select.value || select.value === '__new__') {
        select.selectedIndex = (select.options.length > 0 && select.options[0].value !== '__new__') ? 0 : -1;
      }
    }
  }

  function createOptionRowEl(kind, id, name) {
    const row = document.createElement('div');
    row.className = 'py-2.5 px-2 flex items-center justify-between hover:bg-surface-cream/50 rounded-lg gap-2';
    row.dataset.optionRow = String(id);
    row.dataset.optionName = name;

    const span = document.createElement('span');
    span.className = 'option-label text-xs font-semibold text-espresso-deep truncate';
    span.textContent = name;

    const actions = document.createElement('div');
    actions.className = 'option-actions flex items-center gap-1 shrink-0';

    const editBtn = document.createElement('button');
    editBtn.type = 'button';
    editBtn.className = 'p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer';
    editBtn.title = 'Ubah Nama';
    editBtn.innerHTML = '<span class="material-symbols-outlined text-[15px]">edit</span>';
    editBtn.onclick = () => startEditOption(kind, id, editBtn);

    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.className = 'p-1.5 rounded-md text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors cursor-pointer';
    delBtn.title = 'Hapus';
    delBtn.innerHTML = '<span class="material-symbols-outlined text-[15px]">delete</span>';
    delBtn.onclick = () => confirmDeleteOption(kind, id, delBtn);

    actions.append(editBtn, delBtn);
    row.append(span, actions);
    return row;
  }

  function checkCustomOption(kind, select) {
    const cfg = OPTION_CONFIG[kind];
    if (select.value === '__new__') {
      document.getElementById(cfg.inlineBoxId).classList.remove('hidden');
      const input = document.getElementById(cfg.inlineInputId);
      input.value = '';
      input.focus();
    } else {
      document.getElementById(cfg.inlineBoxId).classList.add('hidden');
    }
  }

  function cancelInlineOption(kind) {
    const cfg = OPTION_CONFIG[kind];
    document.getElementById(cfg.inlineBoxId).classList.add('hidden');
    const errEl = document.getElementById(kind === 'category' ? 'inlineCategoryError' : 'inlineUnitError');
    if (errEl) { errEl.classList.add('hidden'); errEl.textContent = ''; }
    const select = document.getElementById(cfg.selectId);
    const validOpt = Array.from(select.options).find(o => o.value && o.value !== '__new__');
    if (validOpt) {
      select.value = validOpt.value;
    } else {
      select.value = '';
    }
  }

  async function saveInlineOption(kind) {
    const cfg = OPTION_CONFIG[kind];
    const input = document.getElementById(cfg.inlineInputId);
    const errEl = document.getElementById(kind === 'category' ? 'inlineCategoryError' : 'inlineUnitError');
    if (errEl) { errEl.classList.add('hidden'); errEl.textContent = ''; }

    const name = input.value.trim();
    if (!name) {
      input.focus();
      return false;
    }

    try {
      const res = await fetch(cfg.storeUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ name })
      });
      const data = await res.json();
      if (!res.ok || !data.success) {
        if (errEl) {
          errEl.textContent = data.message || `Gagal menyimpan ${cfg.label} baru.`;
          errEl.classList.remove('hidden');
        }
        return false;
      }
      const item = data[cfg.responseKey];
      syncSelectOption(kind, 'add', item.name);
      const list = document.getElementById(cfg.listId);
      if (list) {
        list.querySelector('.option-empty')?.remove();
        list.appendChild(createOptionRowEl(kind, item.id, item.name));
      }
      document.getElementById(cfg.inlineBoxId).classList.add('hidden');
      input.value = '';
      return true;
    } catch {
      if (errEl) {
        errEl.textContent = `Terjadi kesalahan saat menyimpan ${cfg.label}.`;
        errEl.classList.remove('hidden');
      }
      return false;
    }
  }

  document.getElementById('createMaterialForm')?.addEventListener('submit', async function (e) {
    const catSelect = document.getElementById('materialCategorySelect');
    const unitSelect = document.getElementById('materialUnitSelect');
    const catInput = document.getElementById('newCategoryInput');
    const unitInput = document.getElementById('newUnitInput');

    if ((catSelect && (catSelect.value === '__new__' || catSelect.value === '')) ||
        (unitSelect && (unitSelect.value === '__new__' || unitSelect.value === ''))) {
      e.preventDefault();

      if (catSelect && catSelect.value === '__new__') {
        if (catInput && catInput.value.trim()) {
          const ok = await saveInlineOption('category');
          if (!ok) return;
        } else {
          document.getElementById('inlineCategoryBox')?.classList.remove('hidden');
          catInput?.focus();
          return;
        }
      } else if (catSelect && catSelect.value === '') {
        catSelect.value = '__new__';
        checkCustomOption('category', catSelect);
        return;
      }

      if (unitSelect && unitSelect.value === '__new__') {
        if (unitInput && unitInput.value.trim()) {
          const ok = await saveInlineOption('unit');
          if (!ok) return;
        } else {
          document.getElementById('inlineUnitBox')?.classList.remove('hidden');
          unitInput?.focus();
          return;
        }
      } else if (unitSelect && unitSelect.value === '') {
        unitSelect.value = '__new__';
        checkCustomOption('unit', unitSelect);
        return;
      }

      this.submit();
    }
  });

  function checkCustomCategory(select) { checkCustomOption('category', select); }
  function cancelInlineCategory() { cancelInlineOption('category'); }
  function saveInlineCategory() { saveInlineOption('category'); }
  function checkCustomUnit(select) { checkCustomOption('unit', select); }
  function cancelInlineUnit() { cancelInlineOption('unit'); }
  function saveInlineUnit() { saveInlineOption('unit'); }

  function openManageCategoryModal() {
    document.getElementById('manageCategoryModal').classList.remove('hidden');
    document.getElementById('manageCategoryModal').classList.add('flex');
  }
  function closeManageCategoryModal() {
    document.getElementById('manageCategoryModal').classList.add('hidden');
    document.getElementById('manageCategoryModal').classList.remove('flex');
  }
  function openManageUnitModal() {
    document.getElementById('manageUnitModal').classList.remove('hidden');
    document.getElementById('manageUnitModal').classList.add('flex');
  }
  function closeManageUnitModal() {
    document.getElementById('manageUnitModal').classList.add('hidden');
    document.getElementById('manageUnitModal').classList.remove('flex');
  }

  async function submitManageOption(event, kind) {
    event.preventDefault();
    const cfg = OPTION_CONFIG[kind];
    const input = document.getElementById(cfg.modalInputId);
    const name = input.value.trim();
    if (!name) return;

    try {
      const res = await fetch(cfg.storeUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ name })
      });
      const data = await res.json();
      if (!res.ok || !data.success) {
        showOptionFeedback(kind, data.message || `Gagal menambah ${cfg.label}.`, true);
        return;
      }
      const item = data[cfg.responseKey];
      const list = document.getElementById(cfg.listId);
      list.querySelector('.option-empty')?.remove();
      list.appendChild(createOptionRowEl(kind, item.id, item.name));
      syncSelectOption(kind, 'add', item.name);
      input.value = '';
      showOptionFeedback(kind, `${cfg.label.charAt(0).toUpperCase() + cfg.label.slice(1)} '${item.name}' ditambahkan.`);
    } catch {
      showOptionFeedback(kind, `Gagal menghubungi server.`, true);
    }
  }

  function startEditOption(kind, id, btn) {
    const row = btn.closest('[data-option-row]');
    if (!row) return;
    const currentName = row.dataset.optionName;
    const labelEl = row.querySelector('.option-label');
    const actionsEl = row.querySelector('.option-actions');

    const input = document.createElement('input');
    input.type = 'text';
    input.value = currentName;
    input.className = 'flex-1 px-2.5 py-1 rounded-lg bg-white border border-rose-accent text-xs text-espresso-deep focus:outline-none';

    const saveBtn = document.createElement('button');
    saveBtn.type = 'button';
    saveBtn.className = 'px-2.5 py-1 rounded-md bg-secondary text-white text-[11px] font-bold cursor-pointer';
    saveBtn.textContent = 'Simpan';

    const cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.className = 'px-2 py-1 rounded-md bg-surface-cream text-sand-neutral text-[11px] font-semibold cursor-pointer';
    cancelBtn.textContent = 'Batal';

    const restore = (newName = currentName) => {
      row.replaceWith(createOptionRowEl(kind, id, newName));
    };

    saveBtn.onclick = async () => {
      const trimmed = input.value.trim();
      if (!trimmed || trimmed === currentName) {
        restore(currentName);
        return;
      }
      const cfg = OPTION_CONFIG[kind];
      try {
        const res = await fetch(`${cfg.baseUrl}/${id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
          body: JSON.stringify({ name: trimmed })
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          showOptionFeedback(kind, data.message || `Gagal mengubah ${cfg.label}.`, true);
          restore(currentName);
          return;
        }
        syncSelectOption(kind, 'rename', trimmed, currentName);
        restore(trimmed);
        showOptionFeedback(kind, `Diubah menjadi '${trimmed}'.`);
      } catch {
        showOptionFeedback(kind, 'Gagal menghubungi server.', true);
        restore(currentName);
      }
    };

    cancelBtn.onclick = () => restore(currentName);
    input.onkeydown = (e) => {
      if (e.key === 'Enter') { e.preventDefault(); saveBtn.click(); }
      if (e.key === 'Escape') { e.preventDefault(); cancelBtn.click(); }
    };

    labelEl.replaceWith(input);
    actionsEl.innerHTML = '';
    actionsEl.append(saveBtn, cancelBtn);
    input.focus();
    input.select();
  }

  function confirmDeleteOption(kind, id, btn) {
    const row = btn.closest('[data-option-row]');
    if (!row) return;
    const name = row.dataset.optionName;
    const actionsEl = row.querySelector('.option-actions');

    const yesBtn = document.createElement('button');
    yesBtn.type = 'button';
    yesBtn.className = 'px-2.5 py-1 rounded-md bg-primary text-white text-[11px] font-bold cursor-pointer';
    yesBtn.textContent = 'Hapus';

    const noBtn = document.createElement('button');
    noBtn.type = 'button';
    noBtn.className = 'px-2 py-1 rounded-md bg-surface-cream text-sand-neutral text-[11px] font-semibold cursor-pointer';
    noBtn.textContent = 'Batal';

    yesBtn.onclick = async () => {
      const cfg = OPTION_CONFIG[kind];
      try {
        const res = await fetch(`${cfg.baseUrl}/${id}`, {
          method: 'DELETE',
          headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          showOptionFeedback(kind, data.message || `Gagal menghapus ${cfg.label}.`, true);
          row.replaceWith(createOptionRowEl(kind, id, name));
          return;
        }
        const list = document.getElementById(cfg.listId);
        row.remove();
        syncSelectOption(kind, 'remove', name);
        if (list && list.querySelectorAll('[data-option-row]').length === 0) {
          const empty = document.createElement('p');
          empty.className = 'option-empty text-xs text-sand-neutral text-center py-4';
          empty.textContent = cfg.emptyText;
          list.appendChild(empty);
        }
        showOptionFeedback(kind, `'${name}' berhasil dihapus.`);
      } catch {
        showOptionFeedback(kind, 'Gagal menghubungi server.', true);
        row.replaceWith(createOptionRowEl(kind, id, name));
      }
    };

    noBtn.onclick = () => row.replaceWith(createOptionRowEl(kind, id, name));

    actionsEl.innerHTML = '';
    actionsEl.append(yesBtn, noBtn);
  }
</script>
@endsection
