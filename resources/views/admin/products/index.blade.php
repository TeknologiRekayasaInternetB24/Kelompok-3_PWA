@extends('layouts.admin')

@section('title', 'Katalog Produk Toko - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Produk & Katalog</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Katalog Produk & Buket Toko</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Kelola data buket, penetapan harga jual, estimasi HPP modal bahan, dan status ketersediaan.</p>
    </div>

    <div class="shrink-0">
      <button type="button" onclick="openCreateProductDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Tambah Produk Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Produk -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Produk</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">local_florist</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $products->total() }} <span class="text-xs font-normal text-sand-neutral">Item</span></div>
          <p class="text-xs text-sand-neutral mt-1">Katalog buket terdaftar di sistem</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <button type="button" onclick="openCreateProductDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group cursor-pointer">
            <span>Tambah Produk</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
          <span class="text-sand-neutral text-[11px]">Katalog Aktif</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Kategori Terdaftar -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Kategori Buket</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">category</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ count($categories) }} <span class="text-xs font-normal text-sand-neutral">Kategori</span></div>
          <p class="text-xs text-sand-neutral mt-1">Satin, Artificial, Snack, Uang, Kupu</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.categories.index') }}" class="text-secondary font-semibold hover:underline flex items-center gap-1">
            <span>Kelola Kategori</span>
            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
          </a>
          <span class="text-sand-neutral text-[11px]">100% Aktif</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Rekomendasi AI Budget -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Rekomendasi AI</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Aktif <span class="text-xs font-normal text-secondary">Ready</span></div>
          <p class="text-xs text-sand-neutral mt-1">Pencocokan buket otomatis pembeli</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('rekomendasi.ai') }}" target="_blank" class="text-primary font-semibold hover:underline flex items-center gap-1">
            <span>Coba Rekomendasi</span>
            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Smart Assistant</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Status Etalase Toko -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Etalase Toko</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">storefront</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Online <span class="text-xs font-normal text-secondary">Pati</span></div>
          <p class="text-xs text-sand-neutral mt-1">Sinkronisasi pesan WhatsApp toko</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-secondary font-semibold flex items-center gap-1">
            <span class="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Toko Online Aktif</span>
          </span>
          <span class="text-sand-neutral text-[11px]">Wedarijaksa</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter & Search Toolbar -->
  <div class="bg-surface-elevated p-4 rounded-3xl border border-border-delicate shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 scroll-reveal">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
      <div class="relative w-full sm:w-80">
        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-sand-neutral text-[18px]">search</span>
        <input type="text" name="cari" value="{{ $search }}" placeholder="Cari nama produk / tag..." class="w-full pl-10 pr-4 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
      </div>
      
      <select name="category_id" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent">
        <option value="semua">Semua Kategori</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>

      @if($search || ($categoryId && $categoryId !== 'semua'))
        <a href="{{ route('admin.products.index') }}" class="px-3 py-2 rounded-full bg-surface-cream text-xs text-sand-neutral hover:text-espresso-deep">Reset</a>
      @endif
    </form>

    <div class="text-xs text-sand-neutral">
      Total {{ $products->total() }} produk terdaftar
    </div>
  </div>

  <!-- Products Grid Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Produk Buket</th>
            <th class="py-3.5 px-4">Kategori</th>
            <th class="py-3.5 px-4">Harga Jual & Coret</th>
            <th class="py-3.5 px-4">Estimasi HPP (Modal)</th>
            <th class="py-3.5 px-4">Stok & Status</th>
            <th class="py-3.5 px-4">AI Rec</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($products as $p)
            <tr class="hover:bg-surface-cream/40 transition-colors group">
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-3.5">
                  <div class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-2xl overflow-hidden border border-border-delicate ring-2 ring-blush-soft shrink-0 shadow-xs bg-surface-cream">
                    <img src="{{ $p->image ?: asset('images/logo.jpg') }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                  </div>
                  <div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                      <h4 class="font-serif font-bold text-espresso-deep group-hover:text-primary transition-colors line-clamp-1 text-sm">{{ $p->name }}</h4>
                      @if($p->is_featured)
                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold shadow-2xs" title="Produk Favorit Terpasang">
                          <span class="material-symbols-outlined text-[13px] text-amber-500 fill-1">star</span>
                          <span>Favorit</span>
                        </span>
                      @endif
                    </div>
                    <span class="text-[11px] text-sand-neutral line-clamp-1 mt-0.5">{{ $p->tags ?: 'Artisanal Florist' }}</span>
                  </div>
                </div>
              </td>

              <td class="py-3.5 px-4">
                <span class="px-2.5 py-1 rounded-full bg-surface-cream text-espresso-deep text-[11px] font-medium">
                  {{ $p->category->name ?? 'Tanpa Kategori' }}
                </span>
              </td>

              <td class="py-3.5 px-4">
                <div class="font-bold text-espresso-deep">{{ $p->formatted_price }}</div>
                @if($p->formatted_strike_price)
                  <div class="text-[11px] text-sand-neutral line-through">{{ $p->formatted_strike_price }}</div>
                @endif
              </td>

              <td class="py-3.5 px-4">
                <span class="text-sand-neutral font-medium">
                  {{ $p->cost_price ? 'Rp ' . number_format($p->cost_price, 0, ',', '.') : '-' }}
                </span>
                @if($p->cost_price && $p->price > $p->cost_price)
                  @php
                    $margin = round((($p->price - $p->cost_price) / $p->price) * 100);
                  @endphp
                  <span class="block text-[10px] text-secondary font-bold">Margin {{ $margin }}%</span>
                @endif
              </td>

              <td class="py-3.5 px-4">
                <div class="flex items-center gap-1.5 mb-1">
                  <span class="w-2 h-2 rounded-full {{ $p->status === 'tersedia' ? 'bg-secondary' : ($p->status === 'preorder' ? 'bg-rose-accent' : 'bg-sand-neutral') }}"></span>
                  <span class="capitalize font-semibold text-espresso-deep">{{ $p->status }}</span>
                </div>
                <span class="text-[11px] text-sand-neutral">Stok: {{ $p->stock }} item</span>
              </td>

              <td class="py-3.5 px-4">
                @if($p->is_ai_recommended)
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-sage-soft text-secondary text-[10px] font-bold">
                    <span class="material-symbols-outlined text-[12px]">auto_awesome</span> Aktif
                  </span>
                @else
                  <span class="text-sand-neutral text-[11px]">-</span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                <!-- Toggle Quick Favorite -->
                <form action="{{ route('admin.products.toggle_favorite', $p->id) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="p-1.5 rounded-lg {{ $p->is_featured ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-surface-cream text-sand-neutral hover:bg-amber-50 hover:text-amber-600' }} inline-flex items-center cursor-pointer transition-colors" title="{{ $p->is_featured ? 'Hapus dari Produk Favorit' : 'Jadikan Produk Favorit' }}">
                    <span class="material-symbols-outlined text-[16px]">{{ $p->is_featured ? 'star' : 'star_border' }}</span>
                  </button>
                </form>
                <button type="button" onclick="openEditProductDrawer({{ $p->toJson() }})" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-espresso-deep inline-flex items-center cursor-pointer transition-colors" title="Edit Produk">
                  <span class="material-symbols-outlined text-[16px]">edit</span>
                </button>
                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline" data-confirm="Hapus produk buket '{{ $p->name }}' dari etalase? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Produk Buket">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary inline-flex items-center cursor-pointer transition-colors" title="Hapus Produk">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-12 text-center text-sand-neutral">
                <div class="flex flex-col items-center justify-center gap-2">
                  <div class="w-12 h-12 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral">
                    <span class="material-symbols-outlined text-2xl">local_florist</span>
                  </div>
                  <p class="font-bold text-espresso-deep">Katalog Produk Masih Bersih</p>
                  <p class="text-xs text-sand-neutral max-w-sm">Belum ada buket yang ditambahkan. Klik tombol di bawah untuk menerbitkan produk buket pertama Anda ke etalase.</p>
                  <button type="button" onclick="openCreateProductDrawer()" class="mt-2 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container cursor-pointer transition-all hover:scale-102">
                    <span class="material-symbols-outlined text-[16px]">add_circle</span>
                    <span>Tambah Produk Perdana</span>
                  </button>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-border-delicate">
      {{ $products->withQueryString()->links() }}
    </div>
  </div>

</div>

<!-- PRODUCT DRAWER (CREATE / EDIT WITH BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="productDrawer" class="fixed inset-0 z-50 hidden">
  <div id="productDrawerBackdrop" onclick="closeProductDrawer()" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer"></div>
  <div id="productDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-2xl bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 id="productDrawerTitle" class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Tambah Produk Buket Baru</h2>
        <p id="productDrawerSubtitle" class="text-xs text-sand-neutral mt-0.5">Lengkapi spesifikasi buket, foto display, penetapan harga, dan rekomendasi AI.</p>
      </div>
      <button type="button" onclick="closeProductDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="productDrawerForm" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div id="productMethodContainer"></div>
        <input type="hidden" name="tags" id="prodTags" value=""/>

        <!-- 1. Informasi Dasar Produk -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">local_florist</span>
            <span>1. Informasi Dasar Produk</span>
          </h3>

          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Produk Buket *</label>
              <input type="text" name="name" id="prodName" required placeholder="Contoh: Buket Mawar Satin 7 Tangkai Pastel Blush" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Kategori Produk *</label>
                <select name="category_id" id="prodCategory" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Estimasi Pengerjaan *</label>
                <select name="estimated_days" id="prodEstimatedDays" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  @for($d = 1; $d <= 10; $d++)
                    @php $val = $d . ' hari'; @endphp
                    <option value="{{ $val }}">{{ $d === 1 ? '1 hari (Kilat / Siap Cepat)' : $val }}</option>
                  @endfor
                </select>
              </div>
            </div>

            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-espresso-deep">Deskripsi Lengkap Produk</label>
                <button type="button" onclick="generateAiDescription(this)" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sage-soft text-secondary hover:bg-secondary hover:text-white transition-all text-[11px] font-bold shadow-xs cursor-pointer">
                  <span class="material-symbols-outlined text-[14px]">auto_awesome</span>
                  <span>Buat Deskripsi Otomatis (AI)</span>
                </button>
              </div>
              <textarea id="prodDescription" name="description" rows="3" placeholder="Jelaskan jenis bahan buket, warna cellophane, daya tahan, dan keunikan buket..." class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent leading-relaxed"></textarea>
              <p id="aiDescFeedback" class="hidden text-[11px] font-semibold text-primary mt-1"></p>
              <p class="text-[10px] text-sand-neutral mt-0.5">Tips: Klik tombol AI di atas untuk membuat deskripsi estetik otomatis sekaligus menandai hari momen yang cocok.</p>
            </div>
          </div>
        </div>

        <!-- 2. Harga, Biaya HPP & Stok -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">payments</span>
            <span>2. Harga Jual, HPP & Stok</span>
          </h3>

          <div class="grid grid-cols-1 {{ auth()->user()->role === 'owner' ? 'sm:grid-cols-2' : '' }} gap-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Harga Jual Normal (Rp) *</label>
              <input type="number" min="0" name="price" id="prodPrice" required placeholder="Contoh: 120000" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs font-bold text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            @if(auth()->user()->role === 'owner')
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Estimasi HPP / Modal Bahan (Rp)</label>
                <input type="number" min="0" name="cost_price" id="prodCostPrice" placeholder="Contoh: 55000" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            @else
              <input type="hidden" name="cost_price" id="prodCostPrice" value="0"/>
            @endif
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Jumlah Stok Fisik *</label>
              <input type="number" min="0" name="stock" id="prodStock" required value="10" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep"/>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Status Ketersediaan *</label>
              <select name="status" id="prodStatus" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold">
                <option value="tersedia">Tersedia (Ready Stock)</option>
                <option value="preorder">Pre-Order (Dikerjakan Sesuai Pesanan)</option>
                <option value="habis">Habis (Stok Kosong)</option>
              </select>
            </div>
          </div>

          <!-- Konfigurasi Produk Favorit / Rekomendasi Unggulan -->
          <div class="mt-3 p-3.5 rounded-xl border border-amber-200/90 bg-gradient-to-r from-amber-50/80 via-amber-50/40 to-white flex items-center justify-between gap-3 shadow-2xs">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 shadow-2xs">
                <span class="material-symbols-outlined text-[20px]">star</span>
              </div>
              <div>
                <label for="prodIsFeatured" class="text-xs font-bold text-espresso-deep cursor-pointer flex items-center gap-1.5">
                  <span>Jadikan Sebagai Produk Favorit</span>
                  <span class="px-2 py-0.5 rounded-full bg-amber-200/80 text-amber-900 text-[9px] font-extrabold uppercase tracking-wider">Etalase Publik</span>
                </label>
                <p class="text-[11px] text-sand-neutral mt-0.5">
                  Beri lencana "Favorit" pada kartu buket di etalase dan prioritaskan tampil di barisan depan.
                </p>
              </div>
            </div>
            <label class="relative inline-flex items-center cursor-pointer shrink-0">
              <input type="checkbox" name="is_featured" value="1" id="prodIsFeatured" class="sr-only peer">
              <div class="w-11 h-6 bg-border-delicate peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-border-delicate after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
            </label>
          </div>
        </div>

        <!-- 3. Foto Display Buket -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">image</span>
            <span>3. Foto Display Buket</span>
          </h3>

          <div class="flex items-center gap-4">
            <div class="flex-1">
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Unggah Foto Produk *</label>
              <input type="file" name="image_file" id="prodImageFile" accept="image/*" onchange="previewProdImage(event)" class="w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep file:mr-2.5 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blush-soft file:text-primary cursor-pointer"/>
              <p class="text-[10px] text-sand-neutral mt-1">Pilih foto buket langsung dari galeri HP atau PC (JPG, PNG, WEBP, maks 3MB).</p>
            </div>
            <div class="w-20 h-20 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] flex items-center justify-center overflow-hidden shrink-0 shadow-xs relative">
              <img id="prodImagePreview" src="" alt="Preview" class="hidden w-full h-full object-cover"/>
              <div id="prodImagePlaceholder" class="flex flex-col items-center justify-center text-sand-neutral text-center p-1">
                <span class="material-symbols-outlined text-xl">add_photo_alternate</span>
                <span class="text-[9px]">Preview</span>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Integrasi Rekomendasi AI Budget & Hari Spesial -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <div class="flex items-center justify-between">
            <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
              <span class="material-symbols-outlined text-[16px]">auto_awesome</span>
              <span>4. Rekomendasi AI Budget & Hari Spesial</span>
            </h3>
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-sage-soft text-secondary text-[10px] font-bold">
              <span>Smart Sync</span>
            </span>
          </div>

          <div class="flex items-center gap-2">
            <input type="checkbox" name="is_ai_recommended" value="1" id="prodIsAi" checked class="w-4 h-4 text-primary rounded accent-primary cursor-pointer"/>
            <label for="prodIsAi" class="text-xs font-semibold text-espresso-deep cursor-pointer">
              Tampilkan produk ini dalam saran rekomendasi pintar AI Budget
            </label>
          </div>

          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="block text-xs font-semibold text-espresso-deep">Cocok untuk Hari / Momen Spesial:</label>
              <span class="text-[10px] text-sand-neutral italic">Centang otomatis oleh AI • Bebas klik uncheck</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs">
              @php
                $availableMoments = [
                  'wisuda' => 'Wisuda & Kelulusan',
                  'ulang_tahun' => 'Ulang Tahun',
                  'valentine' => 'Valentine & Pasangan',
                  'hari_ibu' => 'Hari Ibu / Orang Tua',
                  'pernikahan' => 'Pernikahan & Anniversary',
                  'sempro' => 'Sempro & Sidang Skripsi',
                ];
              @endphp
              @foreach($availableMoments as $mKey => $mLabel)
                <label id="drawerMomentCard_{{ $mKey }}" class="drawer-moment-card flex items-center gap-2 p-2.5 rounded-xl border transition-all cursor-pointer select-none bg-white border-border-delicate text-sand-neutral hover:bg-blush-soft/50">
                  <input type="checkbox" name="moments[]" value="{{ $mKey }}" data-label="{{ $mLabel }}" onchange="onDrawerMomentCheckboxChange(this)" class="w-4 h-4 text-primary accent-primary rounded cursor-pointer"/>
                  <span class="truncate font-medium text-[11px]">{{ $mLabel }}</span>
                </label>
              @endforeach
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeProductDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="button" onclick="submitProductForm()" id="prodSubmitBtn" form="productDrawerForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span id="prodSubmitBtnText">Terbitkan ke Etalase</span>
      </button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function openCreateProductDrawer() {
    document.getElementById('productDrawerTitle').textContent = 'Tambah Produk Buket Baru';
    document.getElementById('productDrawerSubtitle').textContent = 'Lengkapi spesifikasi buket, foto display, penetapan harga, dan rekomendasi AI.';
    document.getElementById('productDrawerForm').action = "{{ route('admin.products.store') }}";
    document.getElementById('productMethodContainer').innerHTML = '';
    const submitText = document.getElementById('prodSubmitBtnText');
    if (submitText) {
      submitText.textContent = 'Terbitkan ke Etalase';
    } else {
      document.getElementById('prodSubmitBtn').textContent = 'Terbitkan ke Etalase';
    }

    // Reset Form
    document.getElementById('prodName').value = '';
    document.getElementById('prodDescription').value = '';
    document.getElementById('prodPrice').value = '';
    if (document.getElementById('prodCostPrice')) {
      document.getElementById('prodCostPrice').value = '';
    }
    document.getElementById('prodStock').value = 10;
    document.getElementById('prodStatus').value = 'tersedia';
    document.getElementById('prodEstimatedDays').value = '1 hari';
    document.getElementById('prodIsAi').checked = true;
    if (document.getElementById('prodIsFeatured')) {
      document.getElementById('prodIsFeatured').checked = false;
    }
    document.getElementById('prodImageFile').value = '';

    // Reset Image Preview
    const preview = document.getElementById('prodImagePreview');
    const placeholder = document.getElementById('prodImagePlaceholder');
    preview.src = '';
    preview.classList.add('hidden');
    placeholder.classList.remove('hidden');

    // Default Moments: Wisuda checked
    document.querySelectorAll('input[name="moments[]"]').forEach(cb => {
      cb.checked = (cb.value === 'wisuda');
      updateDrawerMomentCardStyle(cb);
    });
    syncDrawerProductTags();

    // 3D Kinetic Pop & Glide
    const drawer = document.getElementById('productDrawer');
    const backdrop = document.getElementById('productDrawerBackdrop');
    const panel = document.getElementById('productDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
    setTimeout(() => {
      document.getElementById('prodName').focus();
    }, 250);
  }

  function openEditProductDrawer(prod) {
    document.getElementById('productDrawerTitle').textContent = 'Edit Produk: ' + prod.name;
    document.getElementById('productDrawerSubtitle').textContent = 'Ubah detail buket, ketersediaan stok, harga, dan momen rekomendasi.';
    document.getElementById('productDrawerForm').action = `/admin/produk/${prod.id}`;
    document.getElementById('productMethodContainer').innerHTML = '@method("PUT")';
    const submitText = document.getElementById('prodSubmitBtnText');
    if (submitText) {
      submitText.textContent = 'Simpan Perubahan Produk';
    } else {
      document.getElementById('prodSubmitBtn').textContent = 'Simpan Perubahan Produk';
    }

    // Fill form
    document.getElementById('prodName').value = prod.name;
    document.getElementById('prodCategory').value = prod.category_id;
    document.getElementById('prodEstimatedDays').value = prod.estimated_days || '1 hari';
    document.getElementById('prodDescription').value = prod.description || '';
    document.getElementById('prodPrice').value = prod.price;
    if (document.getElementById('prodCostPrice')) {
      document.getElementById('prodCostPrice').value = prod.cost_price || '';
    }
    document.getElementById('prodStock').value = prod.stock;
    document.getElementById('prodStatus').value = prod.status;
    document.getElementById('prodIsAi').checked = !!prod.is_ai_recommended;
    if (document.getElementById('prodIsFeatured')) {
      document.getElementById('prodIsFeatured').checked = !!prod.is_featured;
    }
    document.getElementById('prodImageFile').value = '';

    // Image Preview
    const preview = document.getElementById('prodImagePreview');
    const placeholder = document.getElementById('prodImagePlaceholder');
    if (prod.image) {
      preview.src = prod.image;
      preview.classList.remove('hidden');
      placeholder.classList.add('hidden');
    } else {
      preview.src = '';
      preview.classList.add('hidden');
      placeholder.classList.remove('hidden');
    }

    // Moments
    let moments = prod.recommended_moments || [];
    if (typeof moments === 'string') {
      try { moments = JSON.parse(moments); } catch(e) { moments = moments.split(','); }
    }
    if (!Array.isArray(moments)) moments = [];

    document.querySelectorAll('input[name="moments[]"]').forEach(cb => {
      cb.checked = moments.includes(cb.value);
      updateDrawerMomentCardStyle(cb);
    });
    syncDrawerProductTags();

    // 3D Kinetic Pop & Glide
    const drawer = document.getElementById('productDrawer');
    const backdrop = document.getElementById('productDrawerBackdrop');
    const panel = document.getElementById('productDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeProductDrawer() {
    const drawer = document.getElementById('productDrawer');
    const backdrop = document.getElementById('productDrawerBackdrop');
    const panel = document.getElementById('productDrawerPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  function previewProdImage(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('prodImagePreview');
        const placeholder = document.getElementById('prodImagePlaceholder');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function onDrawerMomentCheckboxChange(checkbox) {
    updateDrawerMomentCardStyle(checkbox);
    syncDrawerProductTags();
  }

  function updateDrawerMomentCardStyle(checkbox) {
    const card = checkbox.closest('.drawer-moment-card');
    if (!card) return;
    if (checkbox.checked) {
      card.className = 'drawer-moment-card flex items-center gap-2 p-2.5 rounded-xl border transition-all cursor-pointer select-none bg-blush-soft border-rose-accent text-espresso-deep font-bold shadow-2xs';
    } else {
      card.className = 'drawer-moment-card flex items-center gap-2 p-2.5 rounded-xl border transition-all cursor-pointer select-none bg-white border-border-delicate text-sand-neutral hover:bg-blush-soft/50';
    }
  }

  function syncDrawerProductTags() {
    const checked = Array.from(document.querySelectorAll('input[name="moments[]"]:checked')).map(cb => {
      return (cb.getAttribute('data-label') || cb.value).split('&')[0].trim();
    });
    const catSelect = document.getElementById('prodCategory');
    const catName = catSelect ? catSelect.options[catSelect.selectedIndex]?.text.trim() : '';
    const all = [];
    if (catName) all.push(catName);
    checked.forEach(m => {
      if (!all.includes(m)) all.push(m);
    });
    const tagsInput = document.getElementById('prodTags');
    if (tagsInput) {
      tagsInput.value = all.join(', ');
    }
  }

  function submitProductForm() {
    const form = document.getElementById('productDrawerForm');
    if (!form) return;
    
    if (!form.reportValidity()) {
      return;
    }

    const btn = document.getElementById('prodSubmitBtn');
    const btnText = document.getElementById('prodSubmitBtnText');
    if (btn) {
      btn.disabled = true;
      btn.classList.add('opacity-75');
    }
    if (btnText) {
      btnText.textContent = 'Menyimpan...';
    }

    form.submit();
  }

  async function generateAiDescription(btnElement = null) {
    const nameInput = document.getElementById('prodName');
    const categorySelect = document.getElementById('prodCategory');
    const descTextarea = document.getElementById('prodDescription');
    const priceInput = document.getElementById('prodPrice');
    const tagsInput = document.getElementById('prodTags');

    const feedbackEl = document.getElementById('aiDescFeedback');
    if (feedbackEl) {
      feedbackEl.classList.add('hidden');
      feedbackEl.textContent = '';
    }

    const name = nameInput.value.trim();
    const categoryText = categorySelect.options[categorySelect.selectedIndex]?.text.trim() || 'Buket';

    if (!name) {
      if (feedbackEl) {
        feedbackEl.textContent = 'Ketik Nama Produk Buket terlebih dahulu agar AI dapat menyusun deskripsi.';
        feedbackEl.classList.remove('hidden');
      }
      nameInput.focus();
      return;
    }

    const btn = btnElement || document.activeElement;
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.innerHTML = '<span class="material-symbols-outlined text-[13px] animate-spin">sync</span> Groq AI Meracik...';
      btn.disabled = true;
    }

    let aiDesc = '';
    let autoMoments = ['wisuda'];

    const catLower = categoryText.toLowerCase();
    if (catLower.includes('satin')) autoMoments = ['wisuda', 'valentine', 'pernikahan'];
    else if (catLower.includes('artificial')) autoMoments = ['wisuda', 'ulang_tahun'];
    else if (catLower.includes('snack') || catLower.includes('cokelat')) autoMoments = ['ulang_tahun', 'sempro'];
    else if (catLower.includes('uang')) autoMoments = ['pernikahan', 'ulang_tahun', 'hari_ibu'];
    else if (catLower.includes('kupu')) autoMoments = ['valentine', 'wisuda'];

    try {
      const res = await fetch("{{ route('admin.ai.generate_description') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          name: name,
          category: categoryText,
          tags: tagsInput ? tagsInput.value : '',
          price: priceInput ? priceInput.value : ''
        })
      });
      const data = await res.json();
      if (data && data.description) {
        aiDesc = data.description;
      }
    } catch (e) {
      console.warn('AI fetch error:', e);
    }

    if (!aiDesc) {
      if (feedbackEl) {
        feedbackEl.textContent = 'Gagal menghubungi Groq AI. Pastikan koneksi internet aktif atau coba sesaat lagi.';
        feedbackEl.classList.remove('hidden');
      }
      btn.innerHTML = origHtml;
      btn.disabled = false;
      return;
    }

    // Typewriter effect
    descTextarea.value = '';
    let i = 0;
    const timer = setInterval(() => {
      descTextarea.value += aiDesc.charAt(i);
      i++;
      if (i >= aiDesc.length) {
        clearInterval(timer);
        btn.innerHTML = origHtml;
        btn.disabled = false;

        // Auto-check recommended moments among the 6 special days
        document.querySelectorAll('input[name="moments[]"]').forEach(cb => {
          cb.checked = autoMoments.includes(cb.value);
          updateDrawerMomentCardStyle(cb);
          if (cb.checked) {
            const card = cb.closest('.drawer-moment-card');
            if (card) {
              card.classList.add('ring-2', 'ring-rose-accent', 'animate-pulse');
              setTimeout(() => card.classList.remove('ring-2', 'ring-rose-accent', 'animate-pulse'), 3000);
            }
          }
        });
        syncDrawerProductTags();
      }
    }, 8);
  }

  // Auto-open drawer if requested from URL
  document.addEventListener('DOMContentLoaded', function() {
    @if(isset($autoCreate) && $autoCreate)
      openCreateProductDrawer();
    @elseif(isset($editProduct) && $editProduct)
      openEditProductDrawer(@json($editProduct));
    @endif
  });
</script>
@endsection
