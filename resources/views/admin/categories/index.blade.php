@extends('layouts.admin')

@section('title', 'Manajemen Kategori Produk - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Kategori Produk</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Manajemen Kategori Produk</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Atur kelompok kategori buket, urutan tampil, dan visibilitas di etalase publik.</p>
    </div>

    <div class="shrink-0">
      <button type="button" onclick="openCreateDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Tambah Kategori Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Kategori -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Kategori</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">category</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ count($categories) }} <span class="text-xs font-normal text-sand-neutral">Grup</span></div>
          <p class="text-xs text-sand-neutral mt-1">Klasifikasi resmi buket toko Pati</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <button type="button" onclick="openCreateDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Tambah Baru</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
          <span class="text-sand-neutral text-[11px]">AYE Boutique</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Visibilitas Etalase -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Etalase Publik</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">storefront</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">100% <span class="text-xs font-normal text-secondary">Aktif</span></div>
          <p class="text-xs text-sand-neutral mt-1">Tampil di filter menu pembeli</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">verified</span>
            <span>Aktif di Etalase</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Live Katalog</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Integrasi Rekomendasi AI -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Integrasi AI</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Sinkron <span class="text-xs font-normal text-primary">Budget</span></div>
          <p class="text-xs text-sand-neutral mt-1">Terhubung sistem rekomendasi budget</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('rekomendasi.ai') }}" target="_blank" class="text-primary font-semibold hover:underline flex items-center gap-1">
            <span>Cek Rekomendasi</span>
            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Smart AI</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Kategori Spesialisasi -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Koleksi Artisanal</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">loyalty</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Buket <span class="text-xs font-normal text-amber-800">Pati</span></div>
          <p class="text-xs text-sand-neutral mt-1">Satin, Artificial, Snack, Uang & Kupu</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Spesialis Buket</span>
          <span class="font-bold text-espresso-deep">AYE Pati</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Categories Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4 text-center w-12">No</th>
            <th class="py-3.5 px-4">Nama & Ikon Kategori</th>
            <th class="py-3.5 px-4">Slug URL</th>
            <th class="py-3.5 px-4 text-center">Produk Terkait</th>
            <th class="py-3.5 px-4 text-center">Status Tampil</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($categories as $idx => $cat)
            <tr class="hover:bg-surface-cream/30 transition-colors">
              <td class="py-4 px-4 text-center font-bold text-sand-neutral">{{ $idx + 1 }}</td>
              <td class="py-4 px-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-blush-soft text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">{{ $cat->icon ?: 'local_florist' }}</span>
                  </div>
                  <div>
                    <h4 class="font-bold text-espresso-deep">{{ $cat->name }}</h4>
                    <p class="text-[11px] text-sand-neutral line-clamp-1">{{ $cat->description ?: 'Buket & Hadiah Pilihan' }}</p>
                  </div>
                </div>
              </td>
              <td class="py-4 px-4">
                <span class="text-[11px] px-2.5 py-1 rounded-full bg-surface-cream text-espresso-deep border border-border-delicate">
                  /kategori/{{ $cat->slug }}
                </span>
              </td>
              <td class="py-4 px-4 text-center">
                <span class="inline-flex items-center gap-1 font-semibold px-2.5 py-0.5 rounded-full bg-sage-soft text-secondary text-[11px]">
                  <span class="material-symbols-outlined text-[13px]">inventory_2</span>
                  {{ $cat->products_count }} Produk
                </span>
              </td>
              <td class="py-4 px-4 text-center">
                <form action="{{ route('admin.categories.toggle', $cat->id) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="px-3 py-1 rounded-full text-[10px] font-bold transition-all {{ $cat->is_active ? 'bg-secondary-container text-secondary hover:bg-secondary hover:text-white' : 'bg-surface-cream text-sand-neutral hover:bg-blush-soft' }}">
                    {{ $cat->is_active ? 'Aktif di Toko' : 'Disembunyikan' }}
                  </button>
                </form>
              </td>
              <td class="py-4 px-4 text-right space-x-1">
                <button type="button" onclick="openEditDrawer({{ $cat->toJson() }})" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-espresso-deep" title="Edit Kategori">
                  <span class="material-symbols-outlined text-[16px]">edit</span>
                </button>
                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" data-confirm="Hapus kategori '{{ $cat->name }}'? Produk di kategori ini akan dipindahkan ke kategori umum." data-confirm-title="Hapus Kategori Buket">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary" title="Hapus Kategori">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-sand-neutral">Belum ada kategori yang ditambahkan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- CATEGORY DRAWER (CREATE / EDIT) WITH BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP -->
<div id="categoryDrawer" class="fixed inset-0 z-50 hidden">
  <!-- Backdrop Blur with Velvet Ambient Vignette -->
  <div id="categoryDrawerBackdrop" onclick="closeDrawer()" class="fixed inset-0 luxe-backdrop opacity-0 transition-opacity duration-500 ease-out cursor-pointer"></div>
  
  <!-- Floating Bespoke Atelier Sheet Panel -->
  <div id="categoryDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 id="drawerTitle" class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Tambah Kategori Baru</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Kelompokkan buket untuk mempermudah navigasi pelanggan.</p>
      </div>
      <button type="button" onclick="closeDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="categoryForm" method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
        @csrf
        <div id="methodContainer"></div>

        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">category</span>
            <span>1. Informasi Kategori Buket</span>
          </h3>

          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1.5">Nama Kategori *</label>
            <input type="text" name="name" id="catName" required placeholder="Contoh: Buket Bunga Satin" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent transition-all"/>
            <p class="text-[10px] text-sand-neutral mt-1">Ikon visual, slug URL, dan visibilitas etalase akan dibuat otomatis secara cerdas.</p>
          </div>
        </div>

        <!-- Hidden defaults for simplified 1-input experience -->
        <input type="hidden" name="icon" id="catIcon" value="local_florist"/>
        <input type="hidden" name="display_order" id="catOrder" value="0"/>
        <input type="hidden" name="is_active" value="1"/>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="categoryForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Kategori</span>
      </button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function openCreateDrawer() {
    document.getElementById('drawerTitle').textContent = 'Tambah Kategori Baru';
    document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
    document.getElementById('methodContainer').innerHTML = '';
    document.getElementById('catName').value = '';

    const drawer = document.getElementById('categoryDrawer');
    const backdrop = document.getElementById('categoryDrawerBackdrop');
    const panel = document.getElementById('categoryDrawerPanel');

    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
    setTimeout(() => {
      document.getElementById('catName').focus();
    }, 200);
  }

  function openEditDrawer(cat) {
    document.getElementById('drawerTitle').textContent = 'Edit Kategori: ' + cat.name;
    document.getElementById('categoryForm').action = `/admin/kategori/${cat.id}`;
    document.getElementById('methodContainer').innerHTML = '@method("PUT")';
    document.getElementById('catName').value = cat.name;

    const drawer = document.getElementById('categoryDrawer');
    const backdrop = document.getElementById('categoryDrawerBackdrop');
    const panel = document.getElementById('categoryDrawerPanel');

    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
    setTimeout(() => {
      document.getElementById('catName').focus();
    }, 200);
  }

  function closeDrawer() {
    const drawer = document.getElementById('categoryDrawer');
    const backdrop = document.getElementById('categoryDrawerBackdrop');
    const panel = document.getElementById('categoryDrawerPanel');

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');

    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }
</script>
@endsection
