@extends('layouts.app')

@section('title', 'Rekomendasi AI Budget - AYE Bouquet & Gift Pati')

@section('content')
<style>
  .card-hover-luxe {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .card-hover-luxe:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px -10px rgba(74, 62, 57, 0.12);
  }
</style>

<div class="flex flex-col w-full pb-16">

  <!-- TOP BACK BUTTON (Tombol Kembali ke Etalase) -->
  <div class="w-full bg-surface-ivory pt-5 pb-1 border-b border-border-delicate/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex items-center justify-between">
      <a href="{{ route('etalase') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-elevated text-espresso-deep border border-border-delicate hover:bg-blush-soft text-xs font-semibold shadow-xs transition-all hover:-translate-x-1 group">
        <span class="material-symbols-outlined text-[16px] text-primary group-hover:-translate-x-0.5 transition-transform">arrow_back</span>
        <span>Kembali ke Etalase Toko</span>
      </a>

      <div class="hidden sm:flex items-center gap-1.5 text-xs text-sand-neutral">
        <a href="{{ route('etalase') }}" class="hover:text-primary transition-colors">Etalase</a>
        <span>/</span>
        <span class="text-espresso-deep font-semibold">Rekomendasi AI Budget</span>
      </div>
    </div>
  </div>

  <!-- HERO AI FILTER HEADER -->
  <section class="relative w-full bg-surface-ivory pt-6 pb-10 border-b border-border-delicate overflow-hidden">
    <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-blush-soft/60 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-20 w-72 h-72 rounded-full bg-sage-soft/50 blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
      <div class="text-center max-w-2xl mx-auto mb-6">
        <div class="hero-entrance-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blush-soft text-primary text-xs font-bold mb-2.5 border border-border-delicate">
          <span class="material-symbols-outlined text-[15px] animate-pulse shrink-0">auto_awesome</span>
          <span>Artisanal AI Bouquet Recommendation</span>
        </div>
        <h1 class="hero-entrance-title font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-espresso-deep leading-tight">
          Temukan Buket Terbaik Sesuai Budget Anda
        </h1>
        <p class="hero-entrance-desc text-xs sm:text-sm text-sand-neutral mt-1.5">
          Pilih batas budget dan momen spesial. Sistem AI kami akan mencocokkan koleksi buket terbaik untuk Anda di Pati.
        </p>
      </div>

      <!-- Interactive Filter Card -->
      <form id="aiFilterForm" method="GET" action="{{ route('rekomendasi.ai') }}" class="scroll-reveal bg-surface-elevated rounded-3xl overflow-hidden border border-border-delicate shadow-lg flex flex-col">
        <div class="h-[2.5px] w-full shimmer-gold-beam"></div>
        <div class="p-5 sm:p-7 flex flex-col gap-4">
        <!-- 1. Budget Range Slider & Input Ketik Manual (Dinamis Database) -->
        <div class="atelier-section bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate flex flex-col gap-3">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div>
              <label class="text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5" for="budgetInputDisplay">
                <span class="material-symbols-outlined text-primary text-[17px] shrink-0">payments</span>
                <span>Maksimal Budget Anda:</span>
              </label>
              <p class="text-[11px] text-sand-neutral mt-0.5">Geser slider atau ketik sendiri nominal yang Anda miliki</p>
            </div>

            <!-- Editable Input Box with Currency Prefix -->
            <div class="relative flex items-center self-stretch sm:self-auto w-full sm:w-auto">
              <span class="absolute left-3.5 text-xs font-bold text-primary select-none z-10">Rp</span>
              <input type="text" id="budgetInputDisplay" value="{{ number_format($budget, 0, ',', '.') }}" oninput="handleManualBudgetInput(this)" class="pl-9 pr-3.5 py-2 w-full sm:w-48 rounded-full bg-[#FCF7F0] border border-[#E3D5C9] text-primary font-bold text-sm shadow-2xs focus:outline-none transition-all text-right cursor-text" placeholder="Ketik budget..."/>
              <input type="hidden" name="budget" id="budgetHiddenInput" value="{{ $budget }}"/>
            </div>
          </div>

          <!-- Dynamic Slider: min & max automatically follow actual database prices -->
          <input type="range" min="{{ $minPrice ?? 35000 }}" max="{{ $maxPrice ?? 500000 }}" step="5000" id="budgetRange" value="{{ $budget }}" oninput="updateFromSlider(this.value)" class="w-full accent-primary h-2 bg-blush-soft/70 rounded-lg cursor-pointer"/>

          <div class="flex justify-between text-[11px] text-sand-neutral font-medium">
            <span>Rp {{ number_format($minPrice ?? 35000, 0, ',', '.') }} (Hemat)</span>
            <span>Rp {{ number_format(round((($minPrice ?? 35000) + ($maxPrice ?? 500000)) / 2, -4), 0, ',', '.') }} (Populer)</span>
            <span>Rp {{ number_format($maxPrice ?? 500000, 0, ',', '.') }}+ (Mewah)</span>
          </div>

          <!-- Pilihan Cepat Nominal (Grid 2x2 on Mobile, Flex on Tablet/Desktop) -->
          <div class="pt-1">
            <span class="text-[11px] text-sand-neutral font-semibold block sm:inline mr-1 mb-1 sm:mb-0">Pilihan Cepat:</span>
            <div class="grid grid-cols-2 sm:inline-flex sm:items-center gap-1.5">
              <button type="button" onclick="setPresetBudget({{ $minPrice ?? 65000 }})" class="px-2.5 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] hover:bg-[#FDF1EB] hover:border-primary/40 text-[11px] font-semibold text-espresso-deep transition-all text-center cursor-pointer">Hemat (&le; Rp {{ number_format($minPrice ?? 65000, 0, ',', '.') }})</button>
              <button type="button" onclick="setPresetBudget(150000)" class="px-2.5 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] hover:bg-[#FDF1EB] hover:border-primary/40 text-[11px] font-semibold text-espresso-deep transition-all text-center cursor-pointer">Rp 150.000</button>
              <button type="button" onclick="setPresetBudget(250000)" class="px-2.5 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] hover:bg-[#FDF1EB] hover:border-primary/40 text-[11px] font-semibold text-espresso-deep transition-all text-center cursor-pointer">Rp 250.000</button>
              <button type="button" onclick="setPresetBudget({{ $maxPrice ?? 450000 }})" class="px-2.5 py-1.5 rounded-lg bg-[#FCF7F0] border border-[#E3D5C9] hover:bg-[#FDF1EB] hover:border-primary/40 text-[11px] font-semibold text-espresso-deep transition-all text-center cursor-pointer">Sultan (&le; Rp {{ number_format($maxPrice ?? 450000, 0, ',', '.') }})</button>
            </div>
          </div>
        </div>

        <!-- 2. Kategori Produk Buket -->
        @php
          $selectedCatsList = isset($selectedCategories)
            ? array_values((array)$selectedCategories)
            : array_values(array_filter(array_map('trim', explode(',', (string)($selectedCategory ?? 'semua')))));
          if (empty($selectedCatsList)) {
            $selectedCatsList = ['semua'];
          }
          $isAllCatSelected = in_array('semua', $selectedCatsList);
        @endphp
        <div class="atelier-section bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate flex flex-col gap-2.5">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-[17px] shrink-0">category</span>
              <span>Pilih Kategori Buket (Bisa Pilih Lebih Dari 1):</span>
            </label>
            <span class="text-[11px] text-primary font-bold">Multi-Select Aktif</span>
          </div>
          <input type="hidden" name="kategori" id="categoryInput" value="{{ implode(',', $selectedCatsList) }}">
          <div class="flex flex-wrap gap-2" id="categoryChipsContainer">
            <button type="button" onclick="toggleCategory('semua')" class="category-chip px-4 py-1.5 rounded-full text-xs font-semibold border transition-all cursor-pointer {{ $isAllCatSelected ? 'bg-primary text-white border-primary shadow-xs' : 'bg-[#FCF7F0] text-espresso-deep border-[#E3D5C9] hover:bg-[#FDF1EB]' }}" data-key="semua">
              Semua Kategori
            </button>
            @if(isset($categories))
              @foreach($categories as $c)
                @php
                  $isCatSelected = in_array($c->slug, $selectedCatsList) || in_array((string)$c->id, $selectedCatsList);
                @endphp
                <button type="button" onclick="toggleCategory('{{ $c->slug }}')" class="category-chip px-4 py-1.5 rounded-full text-xs font-semibold border transition-all cursor-pointer {{ $isCatSelected ? 'bg-primary text-white border-primary shadow-xs' : 'bg-[#FCF7F0] text-espresso-deep border-[#E3D5C9] hover:bg-[#FDF1EB]' }}" data-key="{{ $c->slug }}">
                  {{ $c->name }}
                </button>
              @endforeach
            @endif
          </div>
        </div>

        <!-- 3. Hari / Momen Spesial (Hanya Hari Tertentu) -->
        <div class="atelier-section bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate flex flex-col gap-2.5">
          <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5">
              <span class="material-symbols-outlined text-secondary text-[17px] shrink-0">event</span>
              <span>Pilih Hari / Momen Spesial (Bisa Pilih Lebih Dari 1):</span>
            </label>
            <span class="text-[11px] text-primary font-bold">Multi-Select Aktif</span>
          </div>
          <input type="hidden" name="momen" id="momentInput" value="{{ is_array($selectedMoments) ? implode(',', $selectedMoments) : $moment }}">
          <div class="flex flex-wrap gap-2" id="momentChipsContainer">
            @php
              $allAvailableChips = [
                'semua' => 'Semua Momen',
                'wisuda' => 'Wisuda & Kelulusan',
                'ulang_tahun' => 'Ulang Tahun',
                'valentine' => 'Valentine & Pasangan',
                'hari_ibu' => 'Hari Ibu / Orang Tua',
                'pernikahan' => 'Pernikahan & Anniversary',
                'sempro' => 'Sempro & Sidang Skripsi',
              ];
            @endphp
            @foreach($allAvailableChips as $key => $label)
              @php
                $isSelected = in_array($key, (array)$selectedMoments) || ($key === 'semua' && in_array('semua', (array)$selectedMoments));
              @endphp
              <button type="button" onclick="toggleMoment('{{ $key }}')" class="moment-chip px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-all flex items-center gap-1.5 cursor-pointer {{ $isSelected ? 'bg-primary text-white border-primary shadow-xs' : 'bg-[#FCF7F0] text-espresso-deep border-[#E3D5C9] hover:bg-[#FDF1EB]' }}" data-key="{{ $key }}">
                <span>{{ $label }}</span>
              </button>
            @endforeach
          </div>
        </div>

        <!-- Submit CTA -->
        <div class="pt-3 border-t border-border-delicate flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="flex items-center gap-2 text-sand-neutral text-xs">
            <span class="material-symbols-outlined text-sage-deep text-[18px] shrink-0">verified</span>
            <span>Algoritma cerdas menyesuaikan stok buket &amp; harga resmi di Pati</span>
          </div>
          <button type="submit" name="terapkan" value="1" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 sm:py-2.5 rounded-full bg-primary text-white font-bold text-xs hover:bg-rose-accent active:bg-rose-accent shadow-md shadow-primary/20 transition-all hover:scale-102 cursor-pointer">
            <span class="material-symbols-outlined text-[16px] shrink-0">auto_awesome</span>
            <span>Terapkan Rekomendasi AI</span>
          </button>
        </div>
        </div>
      </form>
    </div>
  </section>

  @if($hasApplied)
    <!-- RECOMMENDATION RESULTS HEADER -->
    <section class="scroll-reveal max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-6 pb-2 w-full">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-blush-soft/50 rounded-2xl p-4 border border-border-delicate">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-surface-elevated text-primary flex items-center justify-center shadow-xs shrink-0">
            <span class="material-symbols-outlined text-[20px]">interests</span>
          </div>
          <div>
            <span class="text-[10px] font-bold text-primary uppercase tracking-wider block">Hasil Rekomendasi Cerdas</span>
            <p class="text-xs sm:text-sm font-bold text-espresso-deep">
              Menampilkan {{ $recommendations->count() }} buket pilihan untuk budget s/d Rp {{ number_format($budget, 0, ',', '.') }}
              @if($moment && $moment !== 'semua')
                • Momen {{ ucwords(str_replace(['_', ','], [' ', ', '], $moment)) }}
              @endif
            </p>
          </div>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center shrink-0">
          <span class="inline-block w-2 h-2 rounded-full bg-whatsapp-green animate-ping"></span>
          <span class="text-xs font-semibold text-espresso-deep">Fast Response WhatsApp</span>
        </div>
      </div>

      @if(!empty($aiAdvice))
        <!-- Smart AI Advice Banner -->
        <div class="scroll-reveal mt-4 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-surface-elevated via-surface-cream to-blush-soft border border-primary/20 shadow-sm flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0 shadow-xs">
            <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
          </div>
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-1 flex-wrap">
              <span class="text-xs font-bold text-espresso-deep uppercase tracking-wider">Saran Florist AI</span>
            </div>
            <p class="text-xs sm:text-sm text-espresso-deep font-medium leading-relaxed italic">
              "{{ $aiAdvice }}"
            </p>
          </div>
        </div>
      @endif
    </section>

    <!-- RECOMMENDATIONS GRID (Compact, Proportionate & Matching Dashboard) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-6 w-full">
      @if($recommendations->isEmpty())
        <div class="scroll-reveal bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm luxe-card overflow-hidden text-center relative mb-8">
          <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-secondary animate-shimmer-bar"></div>
          <div class="p-8 sm:p-12 flex flex-col items-center relative z-10">
            <div class="w-16 h-16 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mb-4 shadow-xs border border-border-delicate animate-float-slow">
              <span class="material-symbols-outlined text-3xl">auto_awesome</span>
            </div>
            <span class="text-[11px] font-bold text-rose-accent uppercase tracking-widest mb-1">Smart AI Gift Assistant</span>
            <h3 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep mb-2">Konsultasi Custom Sesuai Budget Anda</h3>
            <p class="text-xs sm:text-sm text-sand-neutral max-w-lg mb-6 leading-relaxed">
              Toko AYE Bouquet & Gift Pati siap merangkai buket custom istimewa sesuai budget Rp {{ number_format($budget, 0, ',', '.') }} untuk momen {{ ucwords(str_replace(['_', ','], [' ', ', '], $moment)) }}. Sampaikan preferensi warna bunga, pita, dan kartu ucapan Anda langsung ke florist kami!
            </p>

            @php
              $waCustom = "Halo Admin AYE Bouquet Pati, saya ingin memesan buket custom dengan budget sekitar Rp " . number_format($budget, 0, ',', '.') . " untuk momen " . ucwords(str_replace(['_', ','], [' ', ', '], $moment)) . ". Apakah bisa dibuatkan?";
            @endphp
            <div class="flex flex-col sm:flex-row items-center gap-3">
              <a href="https://wa.me/628988049690?text={{ urlencode($waCustom) }}" target="_blank" rel="noopener noreferrer" class="px-6 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-all shadow-xs flex items-center gap-2">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                  <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                </svg>
                <span>Konsultasi Budget via WhatsApp</span>
              </a>
              <a href="{{ route('etalase') }}" class="px-6 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors border border-border-delicate flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-primary">arrow_back</span>
                <span>Kembali ke Etalase</span>
              </a>
            </div>
          </div>
        </div>
      @else
        <div class="stagger-container grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          @foreach($recommendations as $prod)
            <article class="scroll-reveal bg-surface-elevated rounded-2xl border border-border-delicate p-3 flex flex-col justify-between card-hover-luxe group">
              <div>
                <!-- Compact Photo matching Dashboard and Etalase (h-44 sm:h-48) -->
                <div class="h-44 sm:h-48 w-full rounded-xl overflow-hidden bg-surface-cream mb-2.5 relative">
                  <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                  
                  <div class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-white/95 backdrop-blur-md text-[9px] font-bold text-primary flex items-center gap-1 shadow-xs">
                    <span class="material-symbols-outlined text-[12px] shrink-0">auto_awesome</span>
                    <span>AI Match</span>
                  </div>

                  <span class="absolute bottom-2 right-2 px-2.5 py-0.5 rounded-full text-[9px] font-bold shadow-xs bg-amber-100 text-amber-900 border border-amber-300/60 flex items-center gap-0.5">
                    <span class="material-symbols-outlined text-[11px]">schedule</span>
                    <span>PO {{ $prod->estimated_days ?: '5 hari' }}</span>
                  </span>
                </div>

                <div class="flex items-center justify-between mb-0.5">
                  <span class="text-[10px] uppercase tracking-wider text-rose-accent font-bold truncate">
                    {{ $prod->category->name ?? 'Buket' }}
                  </span>
                  @if($prod->active_promo)
                    <span class="text-[9px] text-secondary font-bold truncate">Promo Aktif</span>
                  @endif
                </div>

                <h3 class="font-serif text-xs sm:text-sm font-bold text-espresso-deep line-clamp-1 mb-1 group-hover:text-primary transition-colors" title="{{ $prod->name }}">
                  {{ $prod->name }}
                </h3>

                <div class="flex items-baseline gap-1.5 mb-2 flex-wrap">
                  <span class="text-sm sm:text-base font-bold {{ $prod->discount_badge ? 'text-primary' : 'text-espresso-deep' }}">{{ $prod->formatted_price }}</span>
                  @if($prod->formatted_strike_price)
                    <span class="text-[10px] text-sand-neutral line-through">{{ $prod->formatted_strike_price }}</span>
                  @endif
                </div>

                <p class="text-[11px] text-sand-neutral line-clamp-2 mb-3 leading-relaxed">
                  {{ $prod->description }}
                </p>
              </div>

              @php
                $waText = rawurlencode("Saya ingin memesan produk " . $prod->name . ".");
              @endphp
              <div class="pt-2.5 border-t border-border-delicate flex items-center gap-1.5">
                <a href="https://wa.me/628988049690?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2 px-2.5 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-all flex items-center justify-center gap-1 shadow-xs">
                  <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                  </svg>
                  <span>Pesan</span>
                </a>

                <button type="button" onclick="openDetailModal({{ $prod->toJson() }})" class="w-8 h-8 rounded-full bg-surface-cream text-espresso-deep hover:bg-blush-soft transition-colors flex items-center justify-center shrink-0" title="Lihat Detail">
                  <span class="material-symbols-outlined text-[16px]">info</span>
                </button>
              </div>
            </article>
          @endforeach
        </div>
      @endif

      @if(isset($upsellProducts) && $upsellProducts->isNotEmpty())
        <div class="scroll-reveal mt-12 pt-8 border-t border-border-delicate">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
              <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold mb-1 shadow-2xs">
                <span class="material-symbols-outlined text-[15px] text-amber-600">magic_button</span>
                <span>Pilihan Spesial Sedikit di Atas Budget</span>
              </div>
              <h2 class="font-serif text-lg sm:text-xl font-bold text-espresso-deep">Hanya Selisih Sedikit, Hasil Jauh Lebih Mewah</h2>
              <p class="text-xs text-sand-neutral mt-0.5">Koleksi favorit di Pati yang sangat layak dipertimbangkan jika Anda ingin buket yang lebih berkesan.</p>
            </div>
            <span class="text-xs text-amber-800 font-semibold bg-amber-50 px-3 py-1 rounded-full border border-amber-200">Selisih tipis dari budget yang dicari</span>
          </div>

          <div class="stagger-container grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($upsellProducts as $up)
              <article class="scroll-reveal bg-surface-elevated rounded-2xl border-2 border-amber-200/80 p-3 flex flex-col justify-between card-hover-luxe group relative shadow-xs">
                <div class="absolute -top-2.5 right-3 px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[9px] font-extrabold shadow-xs z-10 flex items-center gap-0.5">
                  <span class="material-symbols-outlined text-[11px]">grade</span>
                  <span>Upgrade Pilihan</span>
                </div>
                <div>
                  <div class="h-44 sm:h-48 w-full rounded-xl overflow-hidden bg-surface-cream mb-2.5 relative">
                    <img src="{{ $up->image_url }}" alt="{{ $up->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
                    @if($up->is_featured)
                      <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-white/95 backdrop-blur-md text-[9px] font-bold text-primary shadow-xs">
                        Favorit
                      </span>
                    @endif
                    <span class="absolute bottom-2 right-2 px-2.5 py-0.5 rounded-full text-[9px] font-bold shadow-xs bg-amber-100 text-amber-900 border border-amber-300/60 flex items-center gap-0.5">
                      <span class="material-symbols-outlined text-[11px]">schedule</span>
                      <span>PO {{ $up->estimated_days ?: '5 hari' }}</span>
                    </span>
                  </div>

                  <div class="flex items-center justify-between mb-0.5">
                    <span class="text-[10px] uppercase tracking-wider text-sand-neutral font-semibold truncate">{{ $up->category->name ?? 'Buket' }}</span>
                  </div>

                  <h3 class="font-serif text-xs sm:text-sm font-bold text-espresso-deep line-clamp-1 mb-1 group-hover:text-primary transition-colors" title="{{ $up->name }}">
                    {{ $up->name }}
                  </h3>

                  <div class="flex items-baseline gap-1.5 mb-2 flex-wrap">
                    <span class="text-sm sm:text-base font-bold text-primary">{{ $up->formatted_price }}</span>
                    <span class="text-[10px] text-amber-800 font-bold bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">(+Rp {{ number_format($up->price - $budget, 0, ',', '.') }})</span>
                  </div>

                  <p class="text-[11px] text-sand-neutral line-clamp-2 mb-3 leading-relaxed">
                    {{ $up->description }}
                  </p>
                </div>

                @php
                  $upWaText = rawurlencode("Saya tertarik dengan rekomendasi buket " . $up->name . " dari Rekomendasi AI.");
                @endphp
                <div class="pt-2.5 border-t border-border-delicate flex items-center gap-1.5">
                  <a href="https://wa.me/628988049690?text={{ $upWaText }}" target="_blank" rel="noopener noreferrer" class="flex-1 py-2 px-2.5 rounded-full bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold transition-all flex items-center justify-center gap-1 shadow-xs">
                    <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                      <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
                    </svg>
                    <span>Pesan Upgrade</span>
                  </a>

                  <button type="button" onclick="openDetailModal({{ $up->toJson() }})" class="w-8 h-8 rounded-full bg-surface-cream text-espresso-deep hover:bg-blush-soft transition-colors flex items-center justify-center shrink-0" title="Lihat Detail">
                    <span class="material-symbols-outlined text-[16px]">info</span>
                  </button>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      @endif
    </section>
  @else
    <!-- PANDUAN AWAL (SEBELUM TEKAN TOMBOL TERAPKAN REKOMENDASI AI) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-10 w-full text-center">
      <div class="scroll-reveal max-w-xl mx-auto bg-surface-elevated rounded-3xl p-8 sm:p-10 border border-border-delicate shadow-xs card-hover-luxe">
        <div class="w-16 h-16 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mx-auto mb-4 border border-border-delicate animate-float-slow">
          <span class="material-symbols-outlined text-3xl">auto_awesome</span>
        </div>
        <span class="text-[11px] font-bold text-rose-accent uppercase tracking-widest mb-1 block">Asisten Cerdas Florist Toko Pati</span>
        <h3 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep mb-2">Tentukan Preferensi Buket Anda</h3>
        <p class="text-xs sm:text-sm text-sand-neutral leading-relaxed mb-6">
          Atur maksimal budget, pilih kategori buket, dan centang momen spesial Anda pada formulir di atas. Setelah preferensi Anda sesuai, klik tombol <strong class="text-espresso-deep font-semibold">"Terapkan Rekomendasi AI"</strong> untuk menampilkan saran buket yang pas.
        </p>
        <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-surface-cream text-xs font-semibold text-espresso-deep border border-border-delicate">
          <span class="material-symbols-outlined text-rose-accent text-[18px]">ads_click</span>
          <span>Klik tombol merah <strong>"Terapkan Rekomendasi AI"</strong> di atas</span>
        </div>
      </div>
    </section>
  @endif

</div>

<!-- PRODUCT DETAIL MODAL (Matching Etalase) -->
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
          <p id="modalDesc" class="text-xs text-sand-neutral leading-relaxed mb-3 text-justify"></p>
          <div id="modalVariations" class="space-y-1 mb-3 text-xs"></div>

          <!-- Pre-Order Notice Badge -->
          <div class="mb-2 py-1.5 px-3 rounded-xl bg-amber-50 border border-amber-200/80 flex items-center gap-2 text-[11px] text-amber-900 font-bold">
            <span class="material-symbols-outlined text-[15px] text-amber-700 shrink-0">schedule</span>
            <span id="modalEstDays">Estimasi Normal: 1-3 hari</span>
          </div>

          <!-- Mendesak Notice Badge -->
          <div class="mb-2.5 py-1.5 px-3 rounded-xl bg-blush-soft/90 border border-primary/25 flex items-start gap-2 text-[10px] text-espresso-deep">
            <span class="material-symbols-outlined text-[14px] text-primary shrink-0 mt-0.5">bolt</span>
            <span><strong>Bisa pesan mendesak</strong> asalkan ketersediaan stok &amp; bahan masih ada (bisa ditanyakan dulu ke admin via WhatsApp).</span>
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
  let activeCategories = {!! json_encode(array_values($selectedCatsList ?? ['semua'])) !!};
  if (!activeCategories || activeCategories.length === 0) activeCategories = ['semua'];

  let activeMoments = {!! json_encode(array_values((array)$selectedMoments)) !!};
  if (!activeMoments || activeMoments.length === 0) activeMoments = ['wisuda'];

  const minAvailablePrice = {{ $minPrice ?? 35000 }};
  let currentMaxPrice = {{ $maxPrice ?? 500000 }};

  function updateFromSlider(val) {
    const num = parseInt(val, 10) || minAvailablePrice;
    document.getElementById('budgetHiddenInput').value = num;
    document.getElementById('budgetInputDisplay').value = num.toLocaleString('id-ID');
  }

  function handleManualBudgetInput(el) {
    let cleanVal = el.value.replace(/[^0-9]/g, '');
    let num = parseInt(cleanVal, 10);
    if (isNaN(num) || num <= 0) {
      document.getElementById('budgetHiddenInput').value = minAvailablePrice;
      return;
    }

    const slider = document.getElementById('budgetRange');
    if (num > parseInt(slider.max, 10)) {
      slider.max = num;
    }
    slider.value = num;
    document.getElementById('budgetHiddenInput').value = num;
    el.value = num.toLocaleString('id-ID');
  }

  function setPresetBudget(val) {
    const slider = document.getElementById('budgetRange');
    if (val > parseInt(slider.max, 10)) {
      slider.max = val;
    }
    slider.value = val;
    document.getElementById('budgetHiddenInput').value = val;
    document.getElementById('budgetInputDisplay').value = Number(val).toLocaleString('id-ID');
  }

  function toggleCategory(key) {
    if (key === 'semua') {
      activeCategories = ['semua'];
    } else {
      activeCategories = activeCategories.filter(k => k !== 'semua');
      const idx = activeCategories.indexOf(key);
      if (idx > -1) {
        activeCategories.splice(idx, 1);
      } else {
        activeCategories.push(key);
      }
      if (activeCategories.length === 0) {
        activeCategories = ['semua'];
      }
    }

    document.getElementById('categoryInput').value = activeCategories.join(',');

    document.querySelectorAll('.category-chip').forEach(btn => {
      const chipKey = btn.getAttribute('data-key');
      const isSelected = activeCategories.includes(chipKey);
      if (isSelected) {
        btn.className = 'category-chip px-4 py-1.5 rounded-full text-xs font-semibold border transition-all cursor-pointer bg-primary text-white border-primary shadow-xs';
      } else {
        btn.className = 'category-chip px-4 py-1.5 rounded-full text-xs font-semibold border transition-all cursor-pointer bg-[#FCF7F0] text-espresso-deep border-[#E3D5C9] hover:bg-[#FDF1EB]';
      }
    });
  }

  function toggleMoment(key) {
    if (key === 'semua') {
      activeMoments = ['semua'];
    } else {
      activeMoments = activeMoments.filter(k => k !== 'semua');
      const idx = activeMoments.indexOf(key);
      if (idx > -1) {
        activeMoments.splice(idx, 1);
      } else {
        activeMoments.push(key);
      }
      if (activeMoments.length === 0) {
        activeMoments = ['semua'];
      }
    }

    document.getElementById('momentInput').value = activeMoments.join(',');

    document.querySelectorAll('.moment-chip').forEach(btn => {
      const chipKey = btn.getAttribute('data-key');
      const isSelected = activeMoments.includes(chipKey);
      if (isSelected) {
        btn.className = 'moment-chip px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-all flex items-center gap-1.5 cursor-pointer bg-primary text-white border-primary shadow-xs';
      } else {
        btn.className = 'moment-chip px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-all flex items-center gap-1.5 cursor-pointer bg-[#FCF7F0] text-espresso-deep border-[#E3D5C9] hover:bg-[#FDF1EB]';
      }
    });
  }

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
    if (varContainer) {
      varContainer.innerHTML = '';
      if (product.variations && Object.keys(product.variations).length > 0) {
        for (const [key, options] of Object.entries(product.variations)) {
          const div = document.createElement('div');
          div.innerHTML = `<span class="font-bold text-espresso-deep">${key}:</span> <span class="text-sand-neutral">${Array.isArray(options) ? options.join(', ') : options}</span>`;
          varContainer.appendChild(div);
        }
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
