@extends('layouts.admin')

@section('title', 'Dashboard Pengelola - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- 1. Header Welcome & Luxury Toko Showcase Banner -->
  <section class="bg-surface-elevated rounded-3xl border border-border-delicate p-6 lg:p-7 shadow-sm relative overflow-hidden luxe-card">
    <!-- Ambient luxury blurred gradients -->
    <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-rose-accent/15 blur-3xl pointer-events-none animate-pulse"></div>
    <div class="absolute -left-20 -bottom-20 w-72 h-72 rounded-full bg-secondary/15 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <!-- Left: Toko Greeting & Details -->
      <div class="flex-1 space-y-3">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sage-soft text-secondary text-xs font-semibold shadow-xs">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            Sistem Operasional Aktif
          </span>
          <span class="text-sand-neutral text-xs">•</span>
          <span class="text-xs text-sand-neutral flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px] text-primary shrink-0">calendar_today</span>
            <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
          </span>
          <span class="text-sand-neutral text-xs">•</span>
          <span class="text-xs text-sand-neutral flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px] text-sand-neutral shrink-0">place</span>
            <span>Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati</span>
          </span>
        </div>

        <div>
          <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-espresso-deep tracking-tight">
            @if(auth()->user()->role === 'owner')
              Welcome back, <span class="text-primary italic">{{ auth()->user()->name }}</span>!
            @else
              Semangat Bekerja, <span class="text-primary italic">{{ auth()->user()->name }}</span>!
            @endif
          </h1>
          <p class="text-xs sm:text-sm text-sand-neutral mt-1.5 max-w-2xl leading-relaxed text-justify">
            @if(auth()->user()->role === 'owner')
              Pusat kendali operasional buket pesanan, etalase koleksi pilihan, ketersediaan stok bahan florist, dan rekap keuangan toko Anda.
            @else
              Pantau antrean rangkaian buket pesanan, jadwal serah terima hari ini, dan kesiapan bahan baku toko.
            @endif
          </p>
        </div>

        <!-- Quick Action CTAs -->
        <div class="flex items-center flex-wrap gap-2.5 pt-2">
          <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-sm hover:scale-102">
            <span class="material-symbols-outlined text-[16px] shrink-0">receipt_long</span>
            <span>Pesanan Baru</span>
          </a>
          <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-all border border-border-delicate hover:scale-102">
            <span class="material-symbols-outlined text-[16px] text-primary shrink-0">local_florist</span>
            <span>Tambah Produk</span>
          </a>
          @if(auth()->user()->role === 'owner')
            <a href="{{ route('admin.finance.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-sage-soft transition-all border border-border-delicate hover:scale-102">
              <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">payments</span>
              <span>Catat Kas</span>
            </a>
          @endif
        </div>
      </div>

      <!-- Right: Petite Luxury Toko Badge -->
      <div class="hidden lg:flex items-center gap-3.5 p-3 rounded-2xl bg-surface-ivory/95 border border-border-delicate ring-2 ring-rose-accent/20 shadow-xs shrink-0 max-w-xs animate-float-slow">
        <div class="relative w-14 h-14 rounded-xl overflow-hidden border border-border-delicate shrink-0 shadow-xs group bg-surface-cream">
          <img src="{{ asset('images/toko-koleksi-buket-pati-crisp-hd.jpg?v=4') }}" alt="AYE Bouquet Pati" class="w-full h-full object-cover group-hover:scale-115 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
        </div>
        <div class="min-w-0 space-y-0.5">
          <div class="flex items-center gap-1">
            <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-sage-soft text-secondary text-[10px] font-bold">
              <span class="material-symbols-outlined text-[12px]">verified</span>
              <span>Buket Pati</span>
            </span>
          </div>
          <p class="font-serif text-xs font-bold text-espresso-deep truncate">AYE Bouquet & Gift</p>
          <p class="text-[10px] text-sand-neutral truncate">Ds. Sukoharjo Ngulaan, Wedarijaksa</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Metric Overview Cards (4 Bento with Animated Gradient Bars - 1 Baris Saja) -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
    <!-- Card 1: Pesanan Aktif -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Pesanan Aktif</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $activeOrdersCount }}</div>
          <p class="text-xs text-sand-neutral mt-1">Antrean menunggu & dalam pengerjaan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Buka Antrean</span>
            <span class="material-symbols-outlined text-[13px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Card 2: Penyerahan Hari Ini -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Jadwal Ambil Hari Ini</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">schedule</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $todayPickupsCount }}</div>
          <p class="text-xs text-secondary font-semibold mt-1">Target serah terima hari ini</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Jadwal Pengambilan</span>
            <span class="material-symbols-outlined text-[13px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Card 3: Stok Kritis / Menipis -->
    <div class="bg-surface-elevated rounded-3xl border {{ $lowStockCount > 0 ? 'border-primary/50 bg-blush-soft/20' : 'border-border-delicate hover:border-primary/40' }} shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Stok Kritis Menipis</span>
            <div class="w-10 h-10 rounded-2xl {{ $lowStockCount > 0 ? 'bg-primary text-white animate-bounce' : 'bg-sage-soft text-secondary' }} flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">warning</span>
            </div>
          </div>
          <div class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-primary' : 'text-espresso-deep' }}">
            {{ $lowStockCount }} <span class="text-xs font-normal text-sand-neutral">Bahan</span>
          </div>
          <p class="text-xs text-sand-neutral mt-1">
            {{ $lowStockCount > 0 ? 'Perlu restock pita/kertas segera' : 'Semua stok dalam batas aman' }}
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.materials.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Kelola Inventaris</span>
            <span class="material-symbols-outlined text-[13px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>

    @if(auth()->user()->role === 'owner')
      <!-- Card 4: Kas Masuk Bulan Ini (Owner Only) -->
      <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
        <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-amber-200 to-amber-500 animate-shimmer-bar"></div>
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Kas Masuk Bulan Ini</span>
              <div class="w-10 h-10 rounded-2xl bg-surface-cream text-espresso-deep flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
              </div>
            </div>
            <div class="text-2xl font-bold text-espresso-deep">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</div>
            <p class="text-xs text-secondary font-semibold mt-1">Profit: Rp {{ number_format($monthlyNetProfit, 0, ',', '.') }} ({{ $profitMargin }}%)</p>
          </div>
          <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
            <a href="{{ route('admin.finance.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
              <span>Detail Pembukuan</span>
              <span class="material-symbols-outlined text-[13px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    @else
      <!-- Card 4 for Karyawan: Status Operasional / Siap Diambil -->
      @php
        $readyOrdersCount = \App\Models\Order::where('status', 'siap_diambil')->count();
      @endphp
      <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
        <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Buket Siap Diambil</span>
              <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[20px]">task_alt</span>
              </div>
            </div>
            <div class="text-3xl font-bold text-secondary">{{ $readyOrdersCount }}</div>
            <p class="text-xs text-sand-neutral mt-1">Menunggu serah terima pelanggan</p>
          </div>
          <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
            <a href="{{ route('admin.orders.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
              <span>Lihat Antrean</span>
              <span class="material-symbols-outlined text-[13px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
          </div>
        </div>
      </div>
    @endif
  </div>

  <!-- 3. Low Stock Alert Banner (if any) -->
  @if($lowStockCount > 0)
    <div class="rounded-3xl bg-blush-soft p-5 border border-primary/20 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4 luxe-card">
      <div class="flex items-start gap-3">
        <div class="p-2.5 bg-surface-elevated rounded-2xl text-primary shrink-0 shadow-sm animate-bounce">
          <span class="material-symbols-outlined text-[20px]">crisis_alert</span>
        </div>
        <div>
          <h4 class="text-xs font-bold text-espresso-deep">Peringatan {{ $lowStockCount }} Bahan Baku Mendekati / Melewati Batas Minimum!</h4>
          <p class="text-[11px] text-on-surface-variant mt-0.5">Segera hubungi supplier bahan pita satin atau cellophane agar pengerjaan buket tidak tertunda.</p>
          <div class="flex flex-wrap gap-2 mt-2">
            @foreach($lowStockMaterials as $mat)
              <span class="px-2.5 py-0.5 rounded-full bg-white text-xs border border-border-delicate">
                <span class="font-semibold text-primary">{{ $mat->name }}</span> (Sisa {{ (int)$mat->current_stock == $mat->current_stock ? (int)$mat->current_stock : $mat->current_stock }} {{ $mat->unit }})
              </span>
            @endforeach
          </div>
        </div>
      </div>
      <a href="{{ route('admin.materials.index') }}" class="px-4 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-colors shrink-0 shadow-sm hover:scale-102">
        Buka Inventaris Stok
      </a>
    </div>
  @endif

  <!-- 4. Showcase Koleksi Buket & Etalase Aktif (Compact Petite Photos + Interactive Quick Preview) -->
  <section class="bg-surface-elevated rounded-3xl border border-border-delicate p-6 shadow-sm space-y-4 scroll-reveal">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-border-delicate">
      <div>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[20px] animate-float-slow">local_florist</span>
          <h3 class="font-serif text-lg font-bold text-espresso-deep">Koleksi Buket & Etalase Toko</h3>
        </div>
        <p class="text-xs text-sand-neutral mt-0.5">Klik kartu buket untuk pratinjau foto resolusi tinggi dan detailnya.</p>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <!-- Interactive Toggle: Lihat Semua / Tampilkan Ringkas -->
        <button type="button" id="toggleAllProductsBtn" onclick="toggleAllProductsView()" class="px-3.5 py-1.5 rounded-full bg-surface-cream hover:bg-blush-soft text-espresso-deep text-xs font-semibold flex items-center gap-1.5 transition-all border border-border-delicate hover:scale-102">
          <span class="material-symbols-outlined text-[16px] text-primary" id="toggleIcon">grid_view</span>
          <span id="toggleText">Lihat Semua ({{ $totalProducts }})</span>
        </button>

        <a href="{{ route('admin.products.index') }}" class="px-3.5 py-1.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-xs flex items-center gap-1 hover:scale-102">
          <span>Kelola di Katalog</span>
          <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
        </a>
      </div>
    </div>

    <!-- Product Showcase Strip (Petite Photo Thumbnails - Comfortable to View) -->
    <div id="productGridContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3 transition-all duration-300">
      @forelse($allProducts as $idx => $product)
        <div class="product-item-card {{ $idx >= 5 ? 'hidden' : '' }} bg-surface-ivory rounded-2xl border border-border-delicate hover:border-rose-accent/60 p-3 flex items-center gap-3 group cursor-pointer luxe-card"
             onclick="openProductQuickPreview({{ json_encode([
               'id' => $product->id,
               'name' => $product->name,
               'category' => $product->category->name ?? 'Buket',
               'price' => $product->formatted_price,
               'strike_price' => $product->effective_strike_price ? $product->formatted_strike_price : null,
               'stock' => $product->stock,
               'status' => $product->status,
               'image' => $product->image_url,
               'detail_url' => route('etalase', ['cari' => $product->name]) . '#katalog-produk',
               'edit_url' => route('admin.products.edit', $product->id),
               'description' => $product->description ?: 'Rangkaian buket artisanal berkualitas tinggi dari AYE Bouquet & Gift Pati.'
             ]) }})">
          
          <!-- Petite Photo (56px x 56px) with delicate border -->
          <div class="relative w-14 h-14 rounded-xl overflow-hidden border border-border-delicate ring-2 ring-blush-soft shrink-0 bg-surface-cream shadow-xs">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-115 transition-transform duration-500" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
          </div>

          <!-- Product Details -->
          <div class="min-w-0 flex-1 space-y-0.5">
            <div class="flex items-center gap-1">
              <span class="text-[9px] font-bold text-rose-accent uppercase tracking-wider truncate">
                {{ $product->category->name ?? 'Buket' }}
              </span>
            </div>
            <h4 class="font-serif text-xs font-bold text-espresso-deep truncate group-hover:text-primary transition-colors" title="{{ $product->name }}">
              {{ $product->name }}
            </h4>
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold text-primary">{{ $product->formatted_price }}</span>
              <span class="text-[9px] text-sand-neutral">{{ $product->stock }} stok</span>
            </div>
          </div>

          <!-- Zoom icon indicator -->
          <div class="w-7 h-7 rounded-full bg-white text-sand-neutral group-hover:text-primary group-hover:bg-blush-soft flex items-center justify-center shrink-0 transition-colors shadow-2xs">
            <span class="material-symbols-outlined text-[15px]">zoom_in</span>
          </div>
        </div>
      @empty
        <div class="col-span-full py-6 text-center text-sand-neutral">
          <p class="text-xs">Belum ada produk aktif yang dapat ditampilkan.</p>
        </div>
      @endforelse
    </div>
  </section>

  <!-- 5. Main Two Column Section: Recent Orders & Cash Balances -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Column: Recent Orders (8 cols) -->
    <div class="lg:col-span-8 bg-surface-elevated rounded-3xl border border-border-delicate p-6 shadow-sm space-y-4 luxe-card">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate">
        <div>
          <h3 class="font-serif text-base font-bold text-espresso-deep">Antrean Pesanan Terbaru</h3>
          <p class="text-xs text-sand-neutral">Update status pengerjaan pesanan pelanggan secara langsung.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-primary hover:underline flex items-center gap-1 group">
          <span>Buka Antrean Lengkap</span>
          <span class="material-symbols-outlined text-[14px] shrink-0 group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider">
              <th class="py-3 px-3 rounded-l-xl">No. Pesanan</th>
              <th class="py-3 px-3">Pelanggan</th>
              <th class="py-3 px-3">Produk Buket</th>
              <th class="py-3 px-3">Jadwal Serah</th>
              <th class="py-3 px-3">Status</th>
              <th class="py-3 px-3 text-right rounded-r-xl">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border-delicate">
            @forelse($recentOrders as $order)
              <tr class="hover:bg-surface-cream/50 transition-colors group">
                <td class="py-3 px-3 font-bold text-espresso-deep">
                  <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="hover:text-primary hover:underline">
                    {{ $order->order_number }}
                  </a>
                </td>
                <td class="py-3 px-3">
                  <p class="font-bold text-espresso-deep">{{ $order->customer_name }}</p>
                  <p class="text-[11px] text-sand-neutral">{{ $order->customer_phone }}</p>
                </td>
                <td class="py-3 px-3">
                  <div class="flex items-center gap-2">
                    @php
                      $firstItem = $order->items->first();
                      $itemImg = $firstItem && $firstItem->product ? $firstItem->product->image : asset('images/logo.jpg');
                    @endphp
                    <img src="{{ $itemImg }}" alt="Buket" class="w-8 h-8 rounded-lg object-cover border border-border-delicate shrink-0 group-hover:scale-105 transition-transform" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                    <div>
                      @foreach($order->items as $item)
                        <div class="line-clamp-1 font-medium text-espresso-deep">{{ $item->product_name }}</div>
                      @endforeach
                      <span class="text-[11px] text-primary font-bold">{{ $order->formatted_total }}</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <p class="font-medium text-espresso-deep">{{ \Carbon\Carbon::parse($order->pickup_or_delivery_date)->translatedFormat('d M Y') }}</p>
                  <p class="text-[11px] text-sand-neutral">{{ ($order->pickup_time && strtolower(trim($order->pickup_time)) !== 'fleksibel') ? (str_contains(strtoupper($order->pickup_time), 'WIB') ? $order->pickup_time : $order->pickup_time . ' WIB') : 'Fleksibel' }}</p>
                </td>
                <td class="py-3 px-3">
                  @php
                    $statusBadge = [
                      'menunggu_pembayaran' => 'bg-surface-cream text-sand-neutral',
                      'diproses' => 'bg-blush-soft text-primary font-bold',
                      'siap_diambil' => 'bg-secondary-container text-secondary font-bold',
                      'selesai' => 'bg-surface-cream text-espresso-deep',
                      'dibatalkan' => 'bg-surface-cream text-error',
                    ][$order->status] ?? 'bg-surface-cream text-espresso-deep';

                    $statusLabel = [
                      'menunggu_pembayaran' => 'Menunggu Pembayaran',
                      'diproses' => 'Diproses Florist',
                      'siap_diambil' => 'Siap Diambil',
                      'selesai' => 'Selesai',
                      'dibatalkan' => 'Dibatalkan',
                    ][$order->status] ?? $order->status;
                  @endphp
                  <span class="px-2.5 py-1 rounded-full text-[10px] {{ $statusBadge }}">
                    {{ $statusLabel }}
                  </span>
                </td>
                <td class="py-3 px-3 text-right">
                  <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="p-1.5 rounded-lg bg-surface-cream text-espresso-deep hover:bg-blush-soft inline-flex items-center transition-colors" title="Cetak Nota">
                    <span class="material-symbols-outlined text-[15px]">print</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="py-12 text-center text-sand-neutral">
                  <div class="flex flex-col items-center justify-center gap-2">
                    <div class="w-12 h-12 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral animate-bounce">
                      <span class="material-symbols-outlined text-2xl">receipt_long</span>
                    </div>
                    <p class="font-semibold text-espresso-deep">Belum Ada Antrean Pesanan Aktif</p>
                    <p class="text-[11px] text-sand-neutral max-w-sm">Data bersih dan siap digunakan. Anda dapat mencatat pesanan buket baru pelanggan kapan saja.</p>
                    <a href="{{ route('admin.orders.index') }}" class="mt-2 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container transition-all hover:scale-102">
                      Catat Pesanan Baru
                    </a>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right Column: Cash Mutation & Balance (4 cols) -->
    <div class="lg:col-span-4 space-y-6">
      @if(auth()->user()->role === 'owner')
        <!-- Balance Card (Owner Only) -->
        <div class="bg-surface-elevated rounded-3xl border border-border-delicate p-6 shadow-sm space-y-4 luxe-card">
          <div class="flex items-center justify-between pb-2 border-b border-border-delicate">
            <h3 class="font-serif text-base font-bold text-espresso-deep">Saldo Kas Toko</h3>
            <span class="material-symbols-outlined text-sand-neutral text-base">account_balance</span>
          </div>

          <div class="space-y-2.5">
            <!-- QRIS -->
            <div class="flex items-center justify-between p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-accent"></span>
                <span class="text-xs font-semibold text-espresso-deep">QRIS</span>
              </div>
              <span class="text-xs font-bold text-espresso-deep">Rp {{ number_format($qrisBalance, 0, ',', '.') }}</span>
            </div>

            <!-- Bank -->
            <div class="flex items-center justify-between p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
                <div>
                  <span class="text-xs font-semibold text-espresso-deep block">Bank Transfer</span>
                  @if(isset($availableBanks) && $availableBanks->isNotEmpty())
                    <span class="text-[10px] text-sand-neutral">{{ $availableBanks->pluck('name')->implode(', ') }}</span>
                  @endif
                </div>
              </div>
              <span class="text-xs font-bold text-espresso-deep">Rp {{ number_format($bankBalance ?? $bcaBalance, 0, ',', '.') }}</span>
            </div>

            <!-- Kas Tunai -->
            <div class="flex items-center justify-between p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-sand-neutral"></span>
                <span class="text-xs font-semibold text-espresso-deep">Kas Tunai</span>
              </div>
              <span class="text-xs font-bold text-espresso-deep">Rp {{ number_format($cashBalance, 0, ',', '.') }}</span>
            </div>
          </div>

          <div class="pt-2 border-t border-border-delicate">
            <a href="{{ route('admin.finance.index') }}" class="w-full py-2.5 rounded-full bg-surface-cream hover:bg-blush-soft text-espresso-deep text-xs font-semibold flex items-center justify-center gap-1.5 transition-all border border-border-delicate hover:scale-102">
              <span class="material-symbols-outlined text-[16px]">receipt</span>
              <span>Buka Pembukuan Kas</span>
            </a>
          </div>
        </div>
      @else
        <!-- Panduan Operasional Florist (Karyawan View) -->
        <div class="bg-surface-elevated rounded-3xl border border-border-delicate p-6 shadow-sm space-y-4 luxe-card">
          <div class="flex items-center justify-between pb-2 border-b border-border-delicate">
            <h3 class="font-serif text-base font-bold text-espresso-deep">Standar Florist Toko</h3>
            <span class="material-symbols-outlined text-secondary text-base">checklist</span>
          </div>

          <div class="space-y-3 text-xs">
            <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
              <p class="text-espresso-deep font-medium">Periksa detail pesanan (warna pita satin, variasi wrapping, & kartu ucapan) sebelum mulai merangkai.</p>
            </div>
            <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <span class="material-symbols-outlined text-secondary text-[18px] shrink-0">inventory_2</span>
              <p class="text-espresso-deep font-medium">Catat pemakaian pita atau kertas cellophane di menu <strong>Stok Bahan</strong> agar sisa stok fisik akurat.</p>
            </div>
            <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-surface-cream/60 hover:bg-surface-cream transition-colors">
              <span class="material-symbols-outlined text-rose-accent text-[18px] shrink-0">photo_camera</span>
              <p class="text-espresso-deep font-medium">Foto hasil buket yang sudah rapi lalu update status pesanan menjadi <strong>Siap Diambil</strong>.</p>
            </div>
          </div>

          <div class="pt-2 border-t border-border-delicate">
            <a href="{{ route('admin.orders.index') }}" class="w-full py-2.5 rounded-full bg-surface-cream hover:bg-blush-soft text-espresso-deep text-xs font-semibold flex items-center justify-center gap-1.5 transition-all border border-border-delicate hover:scale-102">
              <span class="material-symbols-outlined text-[16px] text-primary">receipt_long</span>
              <span>Buka Antrean Rangkaian</span>
            </a>
          </div>
        </div>
      @endif

      <!-- Quick Toko Info -->
      <div class="bg-surface-cream/60 rounded-3xl border border-border-delicate p-5 luxe-card">
        <div class="flex items-center gap-2 text-primary font-bold text-xs mb-1.5">
          <span class="material-symbols-outlined text-base">info</span>
          <span>Toko AYE Bouquet Pati</span>
        </div>
        <p class="text-xs text-sand-neutral leading-relaxed">
          Toko buka setiap hari jam 08:00 - 20:00 WIB di Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati. Pengambilan pesanan langsung di toko kami. Siap melayani buket wisuda, buket uang, buket kupu-kupu LED, buket snack, dan kreasi kado personal.
        </p>
      </div>
    </div>
  </div>

</div>

<!-- QUICK VIEW MODAL (Pratinjau Foto Buket Resolusi Tinggi) -->
<div id="productQuickPreviewModal" class="fixed inset-0 z-[80] bg-espresso-deep/60 backdrop-blur-md hidden items-center justify-center p-4 transition-all">
  <div class="bg-surface-elevated rounded-3xl max-w-md w-full overflow-hidden border border-border-delicate shadow-2xl relative transform transition-all scale-95 duration-200" id="previewModalBox">
    
    <!-- Header with Close Button -->
    <div class="relative w-full h-64 bg-surface-cream overflow-hidden">
      <img id="previewImage" src="{{ asset('images/logo.jpg') }}" alt="Preview Buket" class="w-full h-full object-cover"/>
      <div class="absolute inset-0 bg-gradient-to-t from-espresso-deep/70 via-transparent to-black/20 pointer-events-none"></div>

      <!-- Close Button -->
      <button type="button" onclick="closeProductQuickPreview()" class="absolute top-3.5 right-3.5 z-20 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md text-espresso-deep hover:bg-white flex items-center justify-center shadow-md transition-all cursor-pointer" aria-label="Tutup pratinjau">
        <span class="material-symbols-outlined text-[18px] pointer-events-none">close</span>
      </button>

      <!-- Badge Tags on Image -->
      <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-white">
        <span id="previewCategory" class="px-2.5 py-1 rounded-full bg-white/95 text-espresso-deep text-xs font-bold shadow-xs"></span>
        <span id="previewStatus" class="px-2.5 py-1 rounded-full text-xs font-bold shadow-xs"></span>
      </div>
    </div>

    <!-- Body Information -->
    <div class="p-6 space-y-4">
      <div>
        <h3 id="previewTitle" class="font-serif text-lg sm:text-xl font-bold text-espresso-deep leading-snug"></h3>
        <p id="previewDescription" class="text-xs text-sand-neutral mt-1 leading-relaxed"></p>
      </div>

      <div class="flex items-center justify-between p-3.5 rounded-2xl bg-surface-cream/70 border border-border-delicate">
        <div>
          <span class="text-[10px] uppercase tracking-wider text-sand-neutral font-semibold block">Harga Jual</span>
          <div class="flex items-baseline gap-2">
            <span id="previewPrice" class="font-serif text-xl font-bold text-primary"></span>
            <span id="previewStrikePrice" class="text-xs text-sand-neutral line-through hidden"></span>
          </div>
        </div>
        <div class="text-right">
          <span class="text-[10px] uppercase tracking-wider text-sand-neutral font-semibold block">Ketersediaan</span>
          <span id="previewStock" class="text-xs font-bold text-espresso-deep"></span>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-2 pt-2">
        <a id="previewDetailLink" href="#" target="_blank" class="flex-1 py-2.5 rounded-full bg-primary text-white text-xs font-bold text-center hover:bg-on-primary-container transition-all shadow-sm flex items-center justify-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">open_in_new</span>
          <span>Buka di Etalase</span>
        </a>
        <a id="previewEditLink" href="#" class="px-4 py-2.5 rounded-full bg-surface-cream hover:bg-blush-soft text-espresso-deep text-xs font-semibold transition-colors border border-border-delicate flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">edit</span>
          <span>Edit</span>
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  let isAllProductsShown = false;

  function toggleAllProductsView() {
    const items = document.querySelectorAll('.product-item-card');
    const btnText = document.getElementById('toggleText');
    const btnIcon = document.getElementById('toggleIcon');
    isAllProductsShown = !isAllProductsShown;

    if (isAllProductsShown) {
      let extraIdx = 0;
      items.forEach((item, index) => {
        if (index >= 5) {
          item.classList.remove('hidden');
          item.classList.remove('is-revealed');
          const delay = Math.min(extraIdx + 1, 6) * 110;
          setTimeout(() => {
            item.classList.add('is-revealed');
          }, delay);
          extraIdx++;
        }
      });
      btnText.textContent = 'Tampilkan Ringkas';
      btnIcon.textContent = 'unfold_less';
    } else {
      items.forEach((item, index) => {
        if (index >= 5) {
          item.classList.add('hidden');
          item.classList.remove('is-revealed');
        }
      });
      btnText.textContent = 'Lihat Semua ({{ $totalProducts }})';
      btnIcon.textContent = 'grid_view';
    }
  }

  function openProductQuickPreview(product) {
    const modal = document.getElementById('productQuickPreviewModal');
    const box = document.getElementById('previewModalBox');
    
    document.getElementById('previewImage').src = product.image;
    document.getElementById('previewTitle').textContent = product.name;
    document.getElementById('previewCategory').textContent = product.category;
    document.getElementById('previewPrice').textContent = product.price;
    document.getElementById('previewDescription').textContent = product.description;
    document.getElementById('previewStock').textContent = product.stock + ' item';
    document.getElementById('previewDetailLink').href = product.detail_url;
    document.getElementById('previewEditLink').href = product.edit_url;

    const strikeElem = document.getElementById('previewStrikePrice');
    if (product.strike_price) {
      strikeElem.textContent = product.strike_price;
      strikeElem.classList.remove('hidden');
    } else {
      strikeElem.classList.add('hidden');
    }

    const statusElem = document.getElementById('previewStatus');
    if (product.status === 'tersedia') {
      statusElem.textContent = 'Tersedia di Toko';
      statusElem.className = 'px-2.5 py-1 rounded-full text-xs font-bold shadow-xs bg-secondary text-white';
    } else {
      statusElem.textContent = 'Pre-Order Florist';
      statusElem.className = 'px-2.5 py-1 rounded-full text-xs font-bold shadow-xs bg-rose-accent text-white';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
      box.classList.remove('scale-95');
      box.classList.add('scale-100');
    }, 10);
  }

  function closeProductQuickPreview() {
    const modal = document.getElementById('productQuickPreviewModal');
    const box = document.getElementById('previewModalBox');
    box.classList.remove('scale-100');
    box.classList.add('scale-95');
    setTimeout(() => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }, 150);
  }

  document.getElementById('productQuickPreviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeProductQuickPreview();
    }
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeProductQuickPreview();
    }
  });
</script>
@endsection
