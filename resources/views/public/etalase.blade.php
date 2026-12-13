@extends('layouts.app')

@section('title', 'AYE Bouquet & Gift Pati - Toko Buket & Hadiah Impian di Pati')

@section('content')
<style>
  @keyframes shimmerBar {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  .card-hover-luxe {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .card-hover-luxe:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px -10px rgba(74, 62, 57, 0.12);
  }
</style>

<div class="flex flex-col w-full">

  <!-- TOP HOLIDAY ANNOUNCEMENT BAR (Tampil jika Toko Sedang Libur) -->
  @if(isset($isStoreHoliday) && $isStoreHoliday)
    <div class="w-full bg-primary text-white py-2.5 px-4 sm:px-6 shadow-sm border-b border-rose-accent/30">
      <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2.5 text-xs">
        <div class="flex items-center gap-2.5 text-center sm:text-left">
          <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[15px] text-white">event_busy</span>
          </div>
          <span><strong class="font-bold tracking-wide">Pemberitahuan Toko Libur:</strong> Toko fisik kami sedang libur hari ini. Konsultasi dan pemesanan buket tetap dilayani via WhatsApp.</span>
        </div>
        <button type="button" onclick="openAnnouncementModal()" class="px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-bold text-[11px] transition-all shrink-0 flex items-center gap-1.5 cursor-pointer shadow-2xs hover:scale-102">
          <span>Baca Pengumuman</span>
          <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
        </button>
      </div>
    </div>
  @endif

  <!-- HERO SECTION -->
  <section class="relative w-full overflow-hidden bg-surface-ivory pt-6 pb-8 lg:pt-8 lg:pb-10 border-b border-border-delicate">
    <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-blush-soft/70 blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -left-28 w-80 h-80 rounded-full bg-sage-soft/60 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-8 items-center">
        <!-- Left Column: Copy & CTAs -->
        <div class="lg:col-span-7 flex flex-col items-start">
          <div class="hero-entrance-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blush-soft text-primary text-xs font-bold mb-4 border border-border-delicate">
            <span class="material-symbols-outlined text-[15px] shrink-0">local_florist</span>
            <span>Handmade with Love & Care in Wedarijaksa, Pati</span>
          </div>

          <h1 class="hero-entrance-title font-serif text-3xl sm:text-4xl lg:text-5xl text-espresso-deep mb-4 leading-tight font-bold">
            Sentuhan Kehangatan di Setiap Rangkaian Buket & Hadiah Impian
          </h1>

          <p class="hero-entrance-desc text-xs sm:text-sm text-sand-neutral max-w-xl mb-6 leading-relaxed text-justify">
            Toko buket di Wedarijaksa, Pati. Mengabadikan momen berharga lewat buket satin mewah awet selamanya, bunga artificial pastel, buket snack manis, buket uang rapi, hingga buket kupu-kupu bercahaya LED.
          </p>

          <!-- CTAs (Responsive & Thumb-Friendly on Mobile) -->
          <div class="hero-entrance-cta grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 mb-6 w-full sm:w-auto">
            <a href="#katalog-produk" class="px-4 py-2.5 rounded-full bg-rose-accent text-white font-semibold text-xs hover:bg-primary transition-all duration-300 shadow-md shadow-rose-accent/20 flex items-center justify-center gap-1.5 text-center">
              <span>Lihat Etalase</span>
              <span class="material-symbols-outlined text-[15px] shrink-0">expand_more</span>
            </a>

            <a href="{{ route('rekomendasi.ai') }}" class="px-4 py-2.5 rounded-full bg-surface-elevated text-espresso-deep border border-border-delicate font-semibold text-xs hover:bg-sage-soft transition-all duration-300 shadow-xs flex items-center justify-center gap-1.5 text-center">
              <span class="material-symbols-outlined text-primary text-[15px] shrink-0">auto_awesome</span>
              <span>Rekomendasi AI</span>
            </a>

            <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%2C%20saya%20ingin%20konsultasi%20pemesanan%20buket" target="_blank" rel="noopener noreferrer" class="col-span-2 sm:col-span-1 px-5 py-2.5 rounded-full bg-whatsapp-green text-white font-semibold text-xs hover:bg-whatsapp-dark transition-all duration-300 shadow-xs flex items-center justify-center gap-1.5 text-center">
              <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
              </svg>
              <span>Konsultasi WhatsApp</span>
            </a>
          </div>

          <!-- Value Props -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-border-delicate/80 w-full">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-primary text-[18px] shrink-0">storefront</span>
              <div class="flex flex-col">
                <span class="font-bold text-xs text-espresso-deep">Pati & Sekitarnya</span>
                <span class="text-[10px] text-sand-neutral">Ambil langsung di toko</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-amber-600 text-[18px] shrink-0">bolt</span>
              <div class="flex flex-col">
                <span class="font-bold text-xs text-espresso-deep">Bisa Order Mendesak</span>
                <span class="text-[10px] text-sand-neutral">Asal stok ada, chat dulu</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-secondary text-[18px] shrink-0">pan_tool_alt</span>
              <div class="flex flex-col">
                <span class="font-bold text-xs text-espresso-deep">100% Handmade</span>
                <span class="text-[10px] text-sand-neutral">Pita satin lipat rapi</span>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-rose-accent text-[18px] shrink-0">palette</span>
              <div class="flex flex-col">
                <span class="font-bold text-xs text-espresso-deep">Bebas Custom Desain</span>
                <span class="text-[10px] text-sand-neutral">Warna wrap & kartu gratis</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Visual Hero Bento -->
        <div class="lg:col-span-5 relative">
          <div class="relative mx-auto max-w-md lg:max-w-none">
            <!-- Featured Toko Showcase Card -->
            <div class="hero-entrance-card bg-surface-elevated rounded-3xl p-4 shadow-lg border border-border-delicate">
              <div class="h-48 sm:h-52 rounded-2xl overflow-hidden bg-surface-cream mb-3 relative flex items-center justify-center border border-border-delicate/50">
                <img src="{{ asset('images/toko-koleksi-buket-pati-crisp-hd.jpg?v=4') }}" alt="Toko AYE Bouquet Pati" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                <div class="absolute inset-0 bg-gradient-to-t from-espresso-deep/70 via-transparent to-transparent"></div>
                <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-md text-[10px] font-bold text-primary shadow-xs flex items-center gap-1 border border-border-delicate">
                  <span class="material-symbols-outlined text-[13px] text-primary shrink-0">verified</span>
                  <span>Official Toko Buket Pati</span>
                </div>
                <div class="absolute bottom-2.5 left-3 text-white">
                  <p class="font-serif text-sm font-bold">Toko AYE Bouquet Pati</p>
                  <p class="text-[10px] text-white/80">Ds. Sukoharjo Ngulaan, Wedarijaksa</p>
                </div>
              </div>
              <div class="flex items-center justify-between mb-1.5">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-sand-neutral">Toko Buket & Gift</span>
                @if(isset($isStoreHoliday) && $isStoreHoliday)
                  <span class="text-[11px] font-bold text-primary flex items-center gap-1 bg-blush-soft px-2.5 py-0.5 rounded-full border border-primary/20">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span> Toko Sedang Libur
                  </span>
                @elseif(isset($isOpenHours) && $isOpenHours)
                  <span class="text-[11px] font-bold text-secondary flex items-center gap-1 bg-secondary-container px-2.5 py-0.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span> Buka Sekarang • Siap Menerima Pesanan
                  </span>
                @else
                  <span class="text-[11px] font-bold text-amber-700 flex items-center gap-1 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Tutup Sementara • Siap Menerima Pesanan
                  </span>
                @endif
              </div>
              <h3 class="font-serif text-sm font-bold text-espresso-deep">5 Kategori Buket Pilihan Eksklusif</h3>
              <p class="text-[11px] text-sand-neutral mt-0.5 mb-2 leading-relaxed text-justify">
                Pengerjaan rapi dengan pita satin berkualitas impor dan free cetak kartu ucapan personal.
              </p>
              <div class="mb-3 px-2.5 py-1.5 rounded-xl bg-blush-soft/90 border border-primary/25 flex items-center gap-1.5 text-[10px] text-espresso-deep">
                <span class="material-symbols-outlined text-primary text-[15px] shrink-0">bolt</span>
                <span><strong>Bisa order mendesak</strong> asal stok bahan masih ada (bisa ditanyakan dulu).</span>
              </div>
              <div class="flex items-center justify-between pt-2.5 border-t border-border-delicate">
                <div class="flex flex-col">
                  <span class="text-xs font-bold text-espresso-deep">{{ $storeScheduleSummary ?? 'Buka Setiap Hari (08:00 - 20:00 WIB)' }}</span>
                  <span class="text-[10px] text-sand-neutral">{{ $storeScheduleDetail ?? 'Operasional: 08:00 - 20:00 WIB' }}</span>
                </div>
                <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%2C%20saya%20ingin%20tanya%20pemesanan%20buket" target="_blank" class="px-3.5 py-1.5 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-colors flex items-center gap-1 shadow-xs shrink-0">
                  <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                  </svg>
                  <span>Chat WhatsApp</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DEDICATED FLASH SALE & PROMO SECTION (TOP PRIORITY) -->
  @if(isset($flashSaleProducts) && $flashSaleProducts->isNotEmpty())
    <section id="flash-sale-section" class="w-full bg-gradient-to-b from-blush-soft/50 via-surface-ivory to-surface border-b border-border-delicate py-6 sm:py-8 relative overflow-hidden">
      <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-rose-accent/10 blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-primary/10 blur-3xl pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
          <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-accent text-white text-[10px] font-bold shadow-xs mb-2 animate-pulse">
              <span class="material-symbols-outlined text-[14px] shrink-0">bolt</span>
              <span>FLASH SALE SPESIAL</span>
            </div>
            <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">
              Penawaran Berbatas Waktu
            </h2>
            <p class="text-xs text-sand-neutral mt-0.5">
              Harga hemat eksklusif untuk buket pilihan. Diskon langsung aktif tanpa syarat kode promo.
            </p>
          </div>

          @if($promos->isNotEmpty())
            <div class="flex items-center gap-2 flex-wrap">
              @foreach($promos as $promo)
                <span class="px-3 py-1 bg-surface-elevated rounded-full border border-rose-accent/30 font-bold text-primary text-xs shadow-xs flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full bg-rose-accent animate-ping"></span>
                  <span>{{ $promo->title }} ({{ $promo->type === 'percent' ? '-' . $promo->amount . '%' : '-Rp ' . number_format($promo->amount, 0, ',', '.') }})</span>
                  @if($promo->days_remaining > 0)
                    <span class="text-[10px] text-sand-neutral font-medium">• Sisa {{ $promo->days_remaining }} Hari</span>
                  @endif
                </span>
              @endforeach
            </div>
          @endif
        </div>

        <!-- Flash Sale Products Grid (Compact & Proportionate) -->
        <div class="stagger-container grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          @foreach($flashSaleProducts as $fsProduct)
            <article class="bg-surface-elevated rounded-2xl p-3 border-2 border-rose-accent/40 shadow-sm card-hover-luxe flex flex-col justify-between group relative">
              <div>
                <!-- Compact Photo Container -->
                <div class="h-44 sm:h-48 w-full rounded-xl overflow-hidden bg-surface-cream mb-2.5 relative">
                  <img src="{{ $fsProduct->image_url }}" alt="{{ $fsProduct->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                  
                  <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold shadow-xs flex items-center gap-0.5 animate-pulse">
                    <span class="material-symbols-outlined text-[12px]">bolt</span>
                    <span>{{ $fsProduct->discount_badge }}</span>
                  </span>

                  <span class="absolute bottom-2 right-2 px-2.5 py-0.5 rounded-full text-[9px] font-bold shadow-xs bg-amber-100 text-amber-900 border border-amber-300">
                    PO 5 hari
                  </span>
                </div>

                <div class="flex items-center justify-between mb-1">
                  <span class="text-[10px] uppercase tracking-wider text-sand-neutral font-semibold truncate">{{ $fsProduct->category->name ?? 'Buket' }}</span>
                  @if($fsProduct->active_promo)
                    <span class="text-[9px] text-primary font-bold bg-blush-soft px-1.5 py-0.5 rounded-full border border-border-delicate shrink-0">
                      {{ $fsProduct->active_promo->days_remaining }} Hari Lagi
                    </span>
                  @endif
                </div>

                <h3 class="font-serif text-xs sm:text-sm font-bold text-espresso-deep line-clamp-1 mb-1 group-hover:text-primary transition-colors" title="{{ $fsProduct->name }}">
                  {{ $fsProduct->name }}
                </h3>

                <div class="flex items-baseline gap-1.5 mb-2 flex-wrap">
                  <span class="text-sm sm:text-base font-bold text-primary">{{ $fsProduct->formatted_price }}</span>
                  <span class="text-[11px] text-sand-neutral line-through">{{ $fsProduct->formatted_strike_price }}</span>
                </div>

                <p class="text-[11px] text-sand-neutral line-clamp-2 mb-3 leading-relaxed text-justify">
                  {{ $fsProduct->description }}
                </p>
              </div>

              @php
                $fsWaText = rawurlencode("Saya ingin memesan produk " . $fsProduct->name . ".");
              @endphp
              <div class="pt-2.5 border-t border-border-delicate flex items-center gap-1.5">
                <a href="https://wa.me/628988049690?text={{ $fsWaText }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2 px-2.5 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-all flex items-center justify-center gap-1 shadow-xs">
                  <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                  </svg>
                  <span>Pesan</span>
                </a>

                <button type="button" onclick="openDetailModal({{ $fsProduct->toJson() }})" class="w-8 h-8 rounded-full bg-surface-cream text-espresso-deep hover:bg-blush-soft transition-colors flex items-center justify-center shrink-0" title="Lihat Detail">
                  <span class="material-symbols-outlined text-[16px]">info</span>
                </button>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- KATALOG PRODUK SECTION (COMPACT & PROPORTIONATE) -->
  <section id="katalog-produk" class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-6 sm:py-8">
    <!-- Header & Search Toolbar -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
      <div>
        <div class="flex items-center gap-1.5 text-primary font-bold text-xs uppercase tracking-wider mb-1">
          <span class="material-symbols-outlined text-[15px] shrink-0">filter_vintage</span>
          <span>Koleksi Terpilih Toko</span>
        </div>
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Katalog Buket & Hadiah</h2>
        <p class="text-xs sm:text-sm text-sand-neutral mt-0.5">Rangkaian buket artisanal dengan foto asli dan harga transparan.</p>
      </div>

      <!-- Live Search & Filter Form -->
      <form method="GET" action="{{ route('etalase') }}#katalog-produk" class="flex flex-col sm:flex-row items-center gap-2 w-full md:w-auto">
        @if($selectedCategory)
          <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
        @endif
        <div class="relative w-full sm:w-60">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-sand-neutral text-[16px] shrink-0">search</span>
          <input type="text" name="cari" value="{{ $search }}" placeholder="Cari nama buket..." class="w-full pl-9 pr-3 py-1.5 rounded-full bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent shadow-xs"/>
        </div>
        <button type="submit" class="w-full sm:w-auto px-4 py-1.5 rounded-full bg-primary text-white text-xs font-semibold hover:bg-on-primary-container transition-colors shadow-xs">
          Cari
        </button>
        @if($search || $selectedCategory || $maxPrice)
          <a href="{{ route('etalase') }}#katalog-produk" class="w-full sm:w-auto px-3 py-1.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors text-center border border-border-delicate">
            Reset
          </a>
        @endif
      </form>
    </div>

    <!-- Fast / Rush Order Info Card (Bisa Mendesak) -->
    <div class="scroll-reveal mb-5 p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-blush-soft/80 via-surface-ivory to-surface-elevated border border-rose-accent/40 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
      <div class="flex items-start sm:items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center shrink-0 shadow-xs">
          <span class="material-symbols-outlined text-[18px]">bolt</span>
        </div>
        <div>
          <h4 class="text-xs sm:text-sm font-bold text-espresso-deep flex items-center gap-1.5 flex-wrap">
            <span>Perlu Buket Mendesak / Hari Ini Siap?</span>
            <span class="px-2 py-0.5 rounded-full bg-secondary-container text-secondary text-[10px] font-bold">Fast Response</span>
          </h4>
          <p class="text-[11px] text-sand-neutral mt-0.5 text-justify">
            Bisa pesan mendesak asalkan ketersediaan stok bahan & bunga masih ada (bisa ditanyakan dulu ke admin via WhatsApp).
          </p>
        </div>
      </div>
      <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%2C%20apakah%20bisa%20pesan%20buket%20mendesak%20untuk%20hari%20ini%3F%20Mau%20tanya%20stok%20yang%20ready%20apa%20saja%20ya%3F" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto justify-center px-4 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-all flex items-center gap-1.5 shrink-0 shadow-xs hover:scale-102">
        <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
          <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
        </svg>
        <span>Tanya Stok Tersedia</span>
      </a>
    </div>

    <!-- Category Pills -->
    <div class="category-pills-container flex items-center gap-2 overflow-x-auto pb-2 mb-4 scrollbar-none">
      <a href="{{ route('etalase') }}#katalog-produk" class="category-pill px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ empty($selectedCategory) ? 'bg-primary text-white shadow-xs' : 'bg-surface-elevated border border-border-delicate text-espresso-deep hover:bg-surface-cream' }}">
        Semua Kategori ({{ $categories->sum('products_count') }})
      </a>
      @foreach($categories as $cat)
        <a href="{{ route('etalase', ['kategori' => $cat->slug]) }}#katalog-produk" class="category-pill px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all flex items-center gap-1.5 {{ $selectedCategory === $cat->slug ? 'bg-primary text-white shadow-xs' : 'bg-surface-elevated border border-border-delicate text-espresso-deep hover:bg-surface-cream' }}">
          <span class="material-symbols-outlined text-[14px] shrink-0">{{ $cat->icon ?: 'local_florist' }}</span>
          <span>{{ $cat->name }}</span>
          <span class="text-[10px] opacity-75">({{ $cat->products_count }})</span>
        </a>
      @endforeach
    </div>

    @if($search)
      <!-- Search Feedback Banner -->
      <div class="mb-5 flex items-center justify-between flex-wrap gap-2 p-3 rounded-2xl bg-surface-cream border border-border-delicate">
        <div class="flex items-center gap-2 text-xs">
          <span class="material-symbols-outlined text-[18px] text-primary">search</span>
          <span class="text-sand-neutral">Hasil pencarian kata kunci:</span>
          <span class="font-bold text-espresso-deep">"{{ $search }}"</span>
          <span class="px-2 py-0.5 rounded-full bg-surface-elevated font-semibold text-[11px] text-primary">({{ $products->count() }} buket ditemukan)</span>
        </div>
        <a href="{{ route('etalase') }}#katalog-produk" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
          <span class="material-symbols-outlined text-[14px]">close</span>
          <span>Hapus Filter Pencarian</span>
        </a>
      </div>
    @endif

    <!-- Products Grid (Compact 4-Columns on Desktop, 2 on Mobile) -->
    @if($products->isEmpty())
      @if($search)
        <!-- Search Empty State -->
        <div class="w-full bg-surface-elevated rounded-3xl border border-border-delicate p-8 sm:p-12 text-center mb-8 shadow-xs">
          <div class="w-16 h-16 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mx-auto mb-4 border border-border-delicate animate-float-slow">
            <span class="material-symbols-outlined text-3xl">search_off</span>
          </div>
          <span class="text-[11px] font-bold text-rose-accent uppercase tracking-widest mb-1 block">Hasil Pencarian</span>
          <h3 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep mb-2">Buket Tidak Ditemukan</h3>
          <p class="text-xs sm:text-sm text-sand-neutral max-w-md mx-auto mb-6 leading-relaxed">
            Tidak ada buket yang cocok dengan kata kunci <strong class="text-espresso-deep font-semibold">"{{ $search }}"</strong>. Silakan coba kata kunci lain atau hubungi kami untuk request buket custom.
          </p>
          <div class="flex items-center justify-center gap-3 flex-wrap">
            <a href="{{ route('etalase') }}#katalog-produk" class="px-5 py-2.5 rounded-full bg-primary text-white text-xs font-semibold hover:bg-rose-accent transition-all flex items-center gap-1.5 shadow-xs">
              <span class="material-symbols-outlined text-[16px]">restart_alt</span>
              <span>Reset Pencarian</span>
            </a>
            <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20mencari%20model%20buket%20khusus" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-all flex items-center gap-1.5 shadow-xs">
              <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
              </svg>
              <span>Request Custom via WA</span>
            </a>
          </div>
        </div>
      @else
        <!-- Onboarding / Empty Catalog State -->
        <div class="w-full bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm luxe-card overflow-hidden text-center relative mb-8">
          <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-secondary animate-shimmer-bar"></div>
          <div class="p-8 sm:p-12 flex flex-col items-center relative z-10">
            <div class="w-16 h-16 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mb-4 shadow-xs border border-border-delicate animate-float-slow">
              <span class="material-symbols-outlined text-3xl">local_florist</span>
            </div>
            <span class="text-[11px] font-bold text-rose-accent uppercase tracking-widest mb-1">AYE Bouquet Toko Buket Pati</span>
            <h3 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep mb-2">Etalase Toko Bersih & Siap Digunakan</h3>
            <p class="text-xs sm:text-sm text-sand-neutral max-w-lg mb-6 leading-relaxed">
              Toko kami melayani pemesanan langsung buket custom untuk momen wisuda, ulang tahun, sempro, dan hadiah romantis di Pati. Anda dapat memilih warna pita, wrapping cellophane, atau request desain khusus via WhatsApp!
            </p>

            <!-- 5 Category Pills -->
            <div class="flex flex-wrap items-center justify-center gap-2 max-w-2xl mb-6">
              <span class="px-3 py-1 rounded-full bg-surface-cream text-[11px] font-semibold text-espresso-deep border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-primary">local_florist</span>
                <span>Buket Bunga Satin</span>
              </span>
              <span class="px-3 py-1 rounded-full bg-surface-cream text-[11px] font-semibold text-espresso-deep border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-secondary">yard</span>
                <span>Buket Artificial</span>
              </span>
              <span class="px-3 py-1 rounded-full bg-surface-cream text-[11px] font-semibold text-espresso-deep border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-amber-700">cake</span>
                <span>Buket Snack & Cokelat</span>
              </span>
              <span class="px-3 py-1 rounded-full bg-surface-cream text-[11px] font-semibold text-espresso-deep border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-emerald-700">payments</span>
                <span>Buket Uang (Money)</span>
              </span>
              <span class="px-3 py-1 rounded-full bg-surface-cream text-[11px] font-semibold text-espresso-deep border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[14px] text-primary">celebration</span>
                <span>Buket Kupu-kupu LED</span>
              </span>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
              <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20ingin%20konsultasi%20pemesanan%20buket%20custom" target="_blank" rel="noopener noreferrer" class="px-6 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-all flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                  <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                </svg>
                <span>Konsultasi via WhatsApp</span>
              </a>
              <a href="{{ route('rekomendasi.ai') }}" class="px-6 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-primary">auto_awesome</span>
                <span>Coba Rekomendasi AI</span>
              </a>
            </div>
          </div>
        </div>
      @endif
    @else
      <div class="stagger-container grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
          <article class="bg-surface-elevated rounded-2xl border border-border-delicate p-3 flex flex-col justify-between card-hover-luxe group">
            <div>
              <!-- Compact Photo (h-44 sm:h-48, proportionate, not oversized!) -->
              <div class="h-44 sm:h-48 w-full rounded-xl overflow-hidden bg-surface-cream mb-2.5 relative">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                
                @if($product->discount_badge)
                  <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold shadow-xs animate-pulse flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[12px]">bolt</span>
                    <span>{{ $product->discount_badge }}</span>
                  </span>
                @elseif($product->is_featured)
                  <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-white/95 backdrop-blur-md text-[9px] font-bold text-primary shadow-xs">
                    Favorit
                  </span>
                @endif

                <span class="absolute bottom-2 right-2 px-2.5 py-0.5 rounded-full text-[9px] font-bold shadow-xs bg-amber-100 text-amber-900 border border-amber-300/60 flex items-center gap-0.5">
                  <span class="material-symbols-outlined text-[11px]">schedule</span>
                  <span>PO {{ $product->estimated_days ?: '5 hari' }}</span>
                </span>
              </div>

              <div class="flex items-center justify-between mb-0.5">
                <span class="text-[10px] uppercase tracking-wider text-sand-neutral font-semibold truncate">{{ $product->category->name ?? 'Buket' }}</span>
                @if($product->active_promo)
                  <span class="text-[9px] text-secondary font-bold truncate">Promo Aktif</span>
                @endif
              </div>

              <h3 class="font-serif text-xs sm:text-sm font-bold text-espresso-deep line-clamp-1 mb-1 group-hover:text-primary transition-colors" title="{{ $product->name }}">
                {{ $product->name }}
              </h3>

              <div class="flex items-baseline gap-1.5 mb-2 flex-wrap">
                <span class="text-sm sm:text-base font-bold {{ $product->discount_badge ? 'text-primary' : 'text-espresso-deep' }}">{{ $product->formatted_price }}</span>
                @if($product->formatted_strike_price)
                  <span class="text-[10px] text-sand-neutral line-through">{{ $product->formatted_strike_price }}</span>
                @endif
              </div>

              <p class="text-[11px] text-sand-neutral line-clamp-2 mb-3 leading-relaxed text-justify">
                {{ $product->description }}
              </p>
            </div>

            @php
              $waText = rawurlencode("Saya ingin memesan produk " . $product->name . ".");
            @endphp
            <div class="pt-2.5 border-t border-border-delicate flex items-center gap-1.5">
              <a href="https://wa.me/628988049690?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2 px-2 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-all flex items-center justify-center gap-1 shadow-xs">
                <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                  <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                </svg>
                <span>Pesan</span>
              </a>

              <button type="button" onclick="openDetailModal({{ $product->toJson() }})" class="w-8 h-8 rounded-full bg-surface-cream text-espresso-deep hover:bg-blush-soft transition-colors flex items-center justify-center shrink-0" title="Lihat Detail">
                <span class="material-symbols-outlined text-[16px]">info</span>
              </button>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </section>

  <!-- PANDUAN PEMESANAN SECTION (LIVELY, INFORMATIVE, NOT EMPTY!) -->
  <section id="panduan-pemesanan" class="w-full bg-surface-ivory border-y border-border-delicate py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
      <div class="text-center max-w-xl mx-auto mb-6">
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep mt-1">Panduan Pemesanan Buket</h2>
        <p class="text-xs text-sand-neutral mt-1">Pemesanan di AYE Bouquet & Gift sangat mudah, personal, dan tanpa transaksi rumit.</p>
      </div>

      <!-- 4 Step Cards with Rich Floral Icons & Accents -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Step 1 -->
        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center font-bold text-sm shadow-xs">
                <span class="material-symbols-outlined text-[20px]">palette</span>
              </div>
              <span class="px-2 py-0.5 rounded-full bg-surface-cream text-[10px] font-bold text-sand-neutral">Langkah 01</span>
            </div>
            <h3 class="font-serif text-sm font-bold text-espresso-deep mb-1">1. Pilih Model & Budget</h3>
            <p class="text-xs text-sand-neutral leading-relaxed text-justify">
              Jelajahi etalase atau gunakan Rekomendasi AI Budget untuk menemukan ukuran dan jenis buket yang tepat.
            </p>
          </div>
          <div class="mt-3 pt-2.5 border-t border-border-delicate flex items-center gap-1 text-[10px] text-primary font-semibold">
            <span class="material-symbols-outlined text-[13px]">check_circle</span>
            <span>5 Kategori Pilihan</span>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center font-bold text-sm shadow-xs">
                <span class="material-symbols-outlined text-[20px]">chat</span>
              </div>
              <span class="px-2 py-0.5 rounded-full bg-surface-cream text-[10px] font-bold text-sand-neutral">Langkah 02</span>
            </div>
            <h3 class="font-serif text-sm font-bold text-espresso-deep mb-1">2. Chat WhatsApp Toko</h3>
            <p class="text-xs text-sand-neutral leading-relaxed text-justify">
              Klik tombol WhatsApp. Sampaikan tanggal serah terima, warna pita favorit, dan pesan untuk kartu ucapan.
            </p>
          </div>
          <div class="mt-3 pt-2.5 border-t border-border-delicate flex items-center gap-1 text-[10px] text-secondary font-semibold">
            <span class="material-symbols-outlined text-[13px]">support_agent</span>
            <span>Respon Cepat Florist</span>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-2xl bg-blush-soft text-rose-accent flex items-center justify-center font-bold text-sm shadow-xs">
                <span class="material-symbols-outlined text-[20px]">payments</span>
              </div>
              <span class="px-2 py-0.5 rounded-full bg-surface-cream text-[10px] font-bold text-sand-neutral">Langkah 03</span>
            </div>
            <h3 class="font-serif text-sm font-bold text-espresso-deep mb-1">3. Konfirmasi DP / Bayar</h3>
            <p class="text-xs text-sand-neutral leading-relaxed text-justify">
              Kunci slot jadwal pengerjaan dengan DP 50% atau lunas via QRIS semua e-wallet atau transfer Bank.
            </p>
          </div>
          <div class="mt-3 pt-2.5 border-t border-border-delicate flex items-center gap-1 text-[10px] text-rose-accent font-semibold">
            <span class="material-symbols-outlined text-[13px]">verified_user</span>
            <span>QRIS & Transfer Bank Praktis</span>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-2xl bg-sage-soft text-secondary flex items-center justify-center font-bold text-sm shadow-xs">
                <span class="material-symbols-outlined text-[20px]">storefront</span>
              </div>
              <span class="px-2 py-0.5 rounded-full bg-surface-cream text-[10px] font-bold text-sand-neutral">Langkah 04</span>
            </div>
            <h3 class="font-serif text-sm font-bold text-espresso-deep mb-1">4. Siap Ambil di Toko</h3>
            <p class="text-xs text-sand-neutral leading-relaxed text-justify">
              Buket cantik siap diambil langsung di toko kami di Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati.
            </p>
          </div>
          <div class="mt-3 pt-2.5 border-t border-border-delicate flex items-center gap-1 text-[10px] text-secondary font-semibold">
            <span class="material-symbols-outlined text-[13px]">pin_drop</span>
            <span>Ambil Langsung di Toko</span>
          </div>
        </div>
      </div>

      <!-- Trust Pillars Guarantee Bar (Fixes the "Terlihat Sepi" feeling) -->
      <div class="scroll-reveal bg-surface-elevated rounded-2xl border border-border-delicate p-4 sm:p-5 shadow-xs grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blush-soft text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
          </div>
          <div>
            <h4 class="font-bold text-xs text-espresso-deep">100% Kerapian Artisanal</h4>
            <p class="text-[11px] text-sand-neutral mt-0.5 text-justify">Lipatan pita presisi, tidak kendor, dan kokoh saat dipegang.</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-secondary-container text-secondary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]">card_giftcard</span>
          </div>
          <div>
            <h4 class="font-bold text-xs text-espresso-deep">Gratis Kartu Ucapan Spesial</h4>
            <p class="text-[11px] text-sand-neutral mt-0.5 text-justify">Bebas tulis kata-kata mutiara estetik sesuai momen bahagia Anda.</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-surface-cream text-espresso-deep flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]">schedule</span>
          </div>
          <div>
            <h4 class="font-bold text-xs text-espresso-deep">Tepat Waktu & Kebutuhan Mendesak</h4>
            <p class="text-[11px] text-sand-neutral mt-0.5 text-justify">Tersedia buket ready stok untuk wisuda atau acara mendesak.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- REKOMENDASI AI CALLOUT SECTION -->
  <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-6 sm:py-8">
    <div class="scroll-reveal bg-gradient-to-r from-blush-soft via-surface-ivory to-sage-soft rounded-3xl border border-border-delicate p-6 sm:p-8 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-xs card-hover-luxe">
      <div class="max-w-xl">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-primary text-xs font-bold mb-2.5 shadow-xs">
          <span class="material-symbols-outlined text-[15px] shrink-0">auto_awesome</span>
          <span>Smart AI Gift Assistant</span>
        </div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep leading-tight">
          Bingung Memilih Hadiah? Sesuaikan dengan Budget Anda!
        </h2>
        <p class="text-xs text-sand-neutral mt-1.5 leading-relaxed text-justify">
          Geser nominal budget mulai Rp 35.000 hingga Rp 350.000, pilih momen (Wisuda, Ulang Tahun, Valentine, Pernikahan, Sempro), dan sistem cerdas akan merekomendasikan buket yang pas.
        </p>
      </div>
      <div class="shrink-0 w-full sm:w-auto">
        <a href="{{ route('rekomendasi.ai') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md transition-all hover:scale-102">
          <span class="material-symbols-outlined text-[16px] shrink-0">auto_awesome</span>
          <span>Coba Rekomendasi AI Budget</span>
        </a>
      </div>
    </div>
  </section>

  <!-- NEW LUXURY SECTION: MENGAPA MEMILIH AYE BOUQUET PATI & FAQ (MENIADAKAN KEKOSONGAN) -->
  <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pb-8 sm:pb-10 space-y-6 sm:space-y-8">
    <!-- 4 Keunggulan Toko Buket Pati -->
    <div>
      <div class="text-center max-w-xl mx-auto mb-6">
        <span class="text-xs uppercase tracking-wider text-rose-accent font-bold">Keunggulan Eksklusif</span>
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep mt-1">Mengapa Memilih AYE Bouquet?</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Kualitas material premium dan ketulusan seni merangkai untuk setiap momen spesial Anda.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe h-full flex flex-col">
          <div class="w-9 h-9 rounded-xl bg-blush-soft text-primary flex items-center justify-center mb-2.5 shrink-0">
            <span class="material-symbols-outlined text-[18px]">temp_preferences_custom</span>
          </div>
          <h4 class="font-serif font-bold text-xs text-espresso-deep mb-1">Pita Satin Premium</h4>
          <p class="text-[11px] text-sand-neutral leading-relaxed text-justify">
            Pita satin tebal berkilau mewah, awet selamanya tanpa layu sebagai kenang-kenangan wisuda atau anniversary.
          </p>
        </div>

        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe h-full flex flex-col">
          <div class="w-9 h-9 rounded-xl bg-secondary-container text-secondary flex items-center justify-center mb-2.5 shrink-0">
            <span class="material-symbols-outlined text-[18px]">layers</span>
          </div>
          <h4 class="font-serif font-bold text-xs text-espresso-deep mb-1">Cellophane Wrap Korea</h4>
          <p class="text-[11px] text-sand-neutral leading-relaxed text-justify">
            Kertas pembungkus matte tahan air dengan gradasi warna pastel estetik yang tidak mudah kusut.
          </p>
        </div>

        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe h-full flex flex-col">
          <div class="w-9 h-9 rounded-xl bg-surface-cream text-rose-accent flex items-center justify-center mb-2.5 shrink-0">
            <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
          </div>
          <h4 class="font-serif font-bold text-xs text-espresso-deep mb-1">Bebas Custom Personal</h4>
          <p class="text-[11px] text-sand-neutral leading-relaxed text-justify">
            Bisa request kombinasi warna wrap, isi snack, nominal buket uang tarik, hingga tambahan lampu LED kupu-kupu.
          </p>
        </div>

        <div class="scroll-reveal bg-surface-elevated p-4 rounded-2xl border border-border-delicate shadow-xs card-hover-luxe h-full flex flex-col">
          <div class="w-9 h-9 rounded-xl bg-sage-soft text-secondary flex items-center justify-center mb-2.5 shrink-0">
            <span class="material-symbols-outlined text-[18px]">storefront</span>
          </div>
          <h4 class="font-serif font-bold text-xs text-espresso-deep mb-1">Toko Buket di Pati</h4>
          <p class="text-[11px] text-sand-neutral leading-relaxed text-justify">
            Lokasi toko di Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati. Pengambilan buket langsung di toko kami.
          </p>
        </div>
      </div>
    </div>

    <!-- Toko Location & FAQ Grid (2 Columns - Equal Height Flush) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
      <!-- Left: Toko Card (5 cols) -->
      <div class="scroll-reveal lg:col-span-5 bg-surface-elevated rounded-3xl border border-border-delicate p-5 shadow-xs card-hover-luxe h-full flex flex-col justify-between gap-3">
        <div class="space-y-3">
          <div class="relative h-48 sm:h-52 rounded-2xl overflow-hidden border border-border-delicate bg-surface-cream mb-2">
            <img src="{{ asset('images/toko-koleksi-buket-pati-crisp-hd.jpg?v=4') }}" alt="Toko AYE Bouquet Pati" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
            <div class="absolute inset-0 bg-gradient-to-t from-espresso-deep/70 via-transparent to-transparent"></div>
            <div class="absolute bottom-3 left-3 text-white">
              <p class="font-serif text-sm font-bold">Toko AYE Bouquet Pati</p>
              <p class="text-[10px] text-white/80">Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati</p>
            </div>
          </div>

          <div class="space-y-2 text-xs">
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-surface-cream/60">
              <span class="text-sand-neutral flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                <span>Jam Operasional:</span>
              </span>
              <span class="font-bold text-espresso-deep">{{ isset($isStoreHoliday) && $isStoreHoliday ? 'Sedang Libur (Normal: 08:00 - 20:00 WIB)' : '08:00 - 20:00 WIB' }}</span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-surface-cream/60">
              <span class="text-sand-neutral flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-secondary">storefront</span>
                <span>Layanan Penyerahan:</span>
              </span>
              <span class="font-bold text-espresso-deep">Pick-Up Langsung di Toko</span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex items-center gap-2">
          <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20ingin%20tanya%20alamat%20dan%20cara%20ambil%20buket%20di%20toko" target="_blank" class="flex-1 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-bold text-center hover:bg-whatsapp-dark transition-all flex items-center justify-center gap-1 shadow-xs">
            <span>Petunjuk Arah / Chat</span>
          </a>
        </div>
      </div>

      <!-- Right: Compact & Elegant FAQ Accordion (7 cols) -->
      <div class="scroll-reveal lg:col-span-7 bg-surface-elevated rounded-3xl border border-border-delicate p-5 sm:p-6 shadow-xs space-y-3.5 card-hover-luxe h-full flex flex-col justify-between">
        <div class="flex items-center gap-2.5 pb-2.5 border-b border-border-delicate">
          <div class="w-8 h-8 rounded-xl bg-blush-soft text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[18px]">help</span>
          </div>
          <div>
            <h3 class="font-serif text-base font-bold text-espresso-deep">Pertanyaan yang Sering Diajukan (FAQ)</h3>
            <p class="text-[11px] text-sand-neutral">Informasi seputar pemesanan buket di toko kami.</p>
          </div>
        </div>

        <div class="space-y-2">
          <!-- Q1 -->
          <details class="group p-3 sm:p-3.5 rounded-xl bg-surface-cream/50 border border-border-delicate/80 open:bg-surface-cream transition-all">
            <summary class="font-bold text-espresso-deep text-xs sm:text-sm cursor-pointer flex items-center justify-between list-none">
              <span>Berapa lama estimasi pengerjaan buket custom?</span>
              <span class="material-symbols-outlined text-[18px] text-sand-neutral group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="text-sand-neutral mt-2 leading-relaxed text-[11px] sm:text-xs text-justify">
              Untuk buket custom pengerjaan rata-rata 1 hari kerja (H-1). Kami juga selalu menyediakan stok buket siap bawa (*Ready Stok*) di toko kami jika Anda memerlukan buket mendesak pada hari yang sama.
            </p>
          </details>

          <!-- Q2 (Kartu Ucapan Gratis) -->
          <details class="group p-3 sm:p-3.5 rounded-xl bg-surface-cream/50 border border-border-delicate/80 open:bg-surface-cream transition-all">
            <summary class="font-bold text-espresso-deep text-xs sm:text-sm cursor-pointer flex items-center justify-between list-none">
              <span class="flex items-center gap-1.5">
                <span>Apakah kartu ucapan dan request pita gratis?</span>
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-secondary text-[10px] font-bold">100% Gratis</span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-sand-neutral group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="text-sand-neutral mt-2 leading-relaxed text-[11px] sm:text-xs text-justify">
              <strong class="text-espresso-deep font-semibold">Ya, 100% Gratis Tanpa Biaya Tambahan!</strong> Setiap pemesanan buket di AYE Bouquet & Gift sudah langsung dilengkapi fasilitas cetak kartu ucapan custom (isi ucapan bebas request) serta bebas memilih kombinasi warna pita satin favorit Anda.
            </p>
          </details>

          <!-- Q3 -->
          <details class="group p-3 sm:p-3.5 rounded-xl bg-surface-cream/50 border border-border-delicate/80 open:bg-surface-cream transition-all">
            <summary class="font-bold text-espresso-deep text-xs sm:text-sm cursor-pointer flex items-center justify-between list-none">
              <span>Bagaimana dengan uang untuk Buket Uang (Money Bouquet)?</span>
              <span class="material-symbols-outlined text-[18px] text-sand-neutral group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="text-sand-neutral mt-2 leading-relaxed text-[11px] sm:text-xs text-justify">
              Uang kertas dilapisi plastik pelindung khusus satu per satu tanpa dilem atau distaples, sehingga uang tidak rusak dan tetap utuh. Nominal uang bisa ditransfer bersamaan dengan DP pengerjaan.
            </p>
          </details>

          <!-- Q4 (Hanya Diambil di Toko) -->
          <details class="group p-3 sm:p-3.5 rounded-xl bg-surface-cream/50 border border-border-delicate/80 open:bg-surface-cream transition-all">
            <summary class="font-bold text-espresso-deep text-xs sm:text-sm cursor-pointer flex items-center justify-between list-none">
              <span>Bagaimana cara pengambilan buket?</span>
              <span class="material-symbols-outlined text-[18px] text-sand-neutral group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="text-sand-neutral mt-2 leading-relaxed text-[11px] sm:text-xs text-justify">
              Seluruh pesanan buket diambil langsung di toko kami di Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati, sehingga Anda dapat langsung mengecek dan menerima buket dengan aman dan rapi.
            </p>
          </details>

          <!-- Q5 (Metode Pembayaran & DP) -->
          <details class="group p-3 sm:p-3.5 rounded-xl bg-surface-cream/50 border border-border-delicate/80 open:bg-surface-cream transition-all">
            <summary class="font-bold text-espresso-deep text-xs sm:text-sm cursor-pointer flex items-center justify-between list-none">
              <span>Bagaimana sistem pembayaran dan DP pemesanan?</span>
              <span class="material-symbols-outlined text-[18px] text-sand-neutral group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="text-sand-neutral mt-2 leading-relaxed text-[11px] sm:text-xs text-justify">
              Pemesanan buket custom memerlukan DP minimal 50% sebagai tanda jadi pengerjaan, dan pelunasan dapat dilakukan melalui transfer bank, QRIS, maupun tunai saat buket diambil di toko.
            </p>
          </details>
        </div>
      </div>
    </div>
  </section>

</div>

<!-- PRODUCT DETAIL MODAL -->
<div id="productDetailModal" onclick="if (event.target === this) closeDetailModal()" class="fixed inset-0 z-[80] bg-espresso-deep/60 backdrop-blur-md hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-3xl max-w-lg w-full p-5 sm:p-6 border border-border-delicate shadow-2xl relative max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
    <button type="button" onclick="closeDetailModal()" class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft flex items-center justify-center cursor-pointer shadow-xs transition-colors" aria-label="Tutup modal detail">
      <span class="material-symbols-outlined text-[18px] pointer-events-none">close</span>
    </button>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="h-56 sm:h-64 rounded-2xl overflow-hidden bg-surface-cream">
        <img id="modalImg" src="{{ asset('images/logo.jpg') }}" alt="Detail Buket" class="w-full h-full object-cover"/>
      </div>
      <div class="flex flex-col justify-between">
        <div>
          <span id="modalCategory" class="text-[10px] uppercase tracking-wider text-rose-accent font-bold"></span>
          <h3 id="modalTitle" class="font-serif text-base sm:text-lg font-bold text-espresso-deep mt-0.5 mb-1.5"></h3>
          <div class="flex items-center gap-2 mb-2 flex-wrap">
            <span id="modalPrice" class="text-base font-bold text-primary"></span>
            <span id="modalStrikePrice" class="text-xs text-sand-neutral line-through"></span>
            <span id="modalDiscountBadge" class="text-[10px] font-bold text-rose-accent bg-blush-soft px-1.5 py-0.5 rounded border border-border-delicate hidden"></span>
          </div>
          <p id="modalDesc" class="text-xs text-sand-neutral leading-relaxed mb-3"></p>
          <div id="modalVariations" class="space-y-1 mb-3 text-xs"></div>
          
          <!-- Pre-Order Notice Badge -->
          <div class="mb-2 py-1.5 px-3 rounded-xl bg-amber-50 border border-amber-200/80 flex items-center gap-2 text-[11px] text-amber-900 font-bold">
            <span class="material-symbols-outlined text-[15px] text-amber-700 shrink-0">schedule</span>
            <span id="modalEstDays">Pre-Order (PO)</span>
          </div>

          <!-- Mendesak Notice Badge -->
          <div class="mb-2.5 py-1.5 px-3 rounded-xl bg-blush-soft/90 border border-primary/25 flex items-start gap-2 text-[10px] text-espresso-deep">
            <span class="material-symbols-outlined text-[14px] text-primary shrink-0 mt-0.5">bolt</span>
            <span><strong>Bisa pesan mendesak</strong> asalkan ketersediaan stok & bahan masih ada (bisa ditanyakan dulu ke admin via WhatsApp).</span>
          </div>

          <!-- Free Greeting Card Badge -->
          <div class="mb-3 py-2 px-3 rounded-xl bg-sage-soft/80 border border-sage-deep/30 flex items-center gap-2 text-[11px] text-secondary font-bold">
            <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">card_giftcard</span>
            <span>Gratis Kartu Ucapan Custom (Rp 0 / Tanpa Biaya Tambahan)</span>
          </div>
        </div>

        <div class="pt-2.5 border-t border-border-delicate">
          <a id="modalWaBtn" href="#" target="_blank" class="w-full py-2.5 px-4 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-colors flex items-center justify-center gap-1.5 shadow-xs">
            <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
            </svg>
            <span>Pesan via WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function openDetailModal(product) {
    document.getElementById('modalImg').src = product.image_url || product.image || '{{ asset("images/logo.jpg") }}';
    document.getElementById('modalCategory').textContent = product.category ? product.category.name : 'Buket';
    document.getElementById('modalTitle').textContent = product.name;
    document.getElementById('modalPrice').textContent = 'Rp ' + Number(product.price).toLocaleString('id-ID');
    document.getElementById('modalStrikePrice').textContent = product.strike_price ? 'Rp ' + Number(product.strike_price).toLocaleString('id-ID') : '';
    const modalDiscBadge = document.getElementById('modalDiscountBadge');
    if (modalDiscBadge) {
      if (product.discount_badge) {
        modalDiscBadge.textContent = product.discount_badge;
        modalDiscBadge.classList.remove('hidden');
      } else {
        modalDiscBadge.classList.add('hidden');
      }
    }
    document.getElementById('modalDesc').textContent = product.description || 'Rangkaian buket artisanal estetik.';
    const estEl = document.getElementById('modalEstDays');
    if (estEl) {
      estEl.textContent = 'Estimasi Normal: ' + (product.estimated_days ? product.estimated_days : '1-3 hari');
    }

    const varContainer = document.getElementById('modalVariations');
    varContainer.innerHTML = '';
    if (product.variations && Object.keys(product.variations).length > 0) {
      for (const [key, options] of Object.entries(product.variations)) {
        const div = document.createElement('div');
        div.innerHTML = `<span class="font-bold text-espresso-deep">${key}:</span> <span class="text-sand-neutral">${Array.isArray(options) ? options.join(', ') : options}</span>`;
        varContainer.appendChild(div);
      }
    }

    const waText = encodeURIComponent(`Saya ingin memesan produk ${product.name}.`);
    document.getElementById('modalWaBtn').href = `https://wa.me/628988049690?text=${waText}`;

    document.getElementById('productDetailModal').classList.remove('hidden');
    document.getElementById('productDetailModal').classList.add('flex');
  }

  function closeDetailModal() {
    document.getElementById('productDetailModal').classList.add('hidden');
    document.getElementById('productDetailModal').classList.remove('flex');
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeDetailModal();
    }
  });
</script>
@endsection
