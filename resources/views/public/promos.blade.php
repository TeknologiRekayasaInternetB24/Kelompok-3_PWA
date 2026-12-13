@extends('layouts.app')

@section('title', 'Promo & Flash Sale Spesial - AYE Bouquet & Gift Pati')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-8">
  <div class="mb-6">
    <a href="{{ route('etalase') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-elevated text-espresso-deep border border-border-delicate hover:bg-blush-soft text-xs font-semibold shadow-xs transition-all hover:-translate-x-1 group">
      <span class="material-symbols-outlined text-[16px] text-primary group-hover:-translate-x-0.5 transition-transform">arrow_back</span>
      <span>Kembali ke Etalase Toko</span>
    </a>
  </div>

  <div class="text-center max-w-2xl mx-auto mb-10">
    <div class="hero-entrance-badge inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blush-soft text-primary text-xs font-bold mb-3 border border-border-delicate">
      <span class="material-symbols-outlined text-[15px] shrink-0">bolt</span>
      <span>Flash Sale & Diskon Spesial Toko</span>
    </div>
    <h1 class="hero-entrance-title font-serif text-3xl sm:text-4xl font-bold text-espresso-deep">Diskon & Promo Berlangsung</h1>
    <p class="hero-entrance-desc text-xs sm:text-sm text-sand-neutral mt-1">Potongan harga langsung berlaku pada koleksi buket favorit Anda tanpa ribet memasukkan kode kupon.</p>
  </div>

  @if($promos->isEmpty())
    <div class="scroll-reveal bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm luxe-card overflow-hidden text-center relative mb-8">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-8 sm:p-12 flex flex-col items-center relative z-10">
        <div class="w-16 h-16 rounded-2xl bg-blush-soft text-primary flex items-center justify-center mb-4 shadow-xs border border-border-delicate animate-float-slow">
          <span class="material-symbols-outlined text-3xl">bolt</span>
        </div>
        <span class="text-[11px] font-bold text-rose-accent uppercase tracking-widest mb-1">AYE Bouquet Deals</span>
        <h3 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep mb-2">Belum Ada Flash Sale yang Aktif</h3>
        <p class="text-xs sm:text-sm text-sand-neutral max-w-lg mb-6 leading-relaxed">
          Nantikan promo potongan harga dan diskon kilat momen wisuda atau hari perayaan spesial berikutnya. Hubungi admin WhatsApp untuk penawaran paket bundling buket & kartu ucapan custom!
        </p>

        <div class="flex flex-col sm:flex-row items-center gap-3">
          <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20apakah%20ada%20promo%20spesial%20saat%20ini%3F" target="_blank" rel="noopener noreferrer" class="px-6 py-2.5 rounded-full bg-whatsapp-green text-white text-xs font-bold hover:bg-whatsapp-dark transition-all flex items-center gap-2 shadow-xs">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.76.814 2.79.814 3.18 0 5.767-2.587 5.768-5.766.001-3.181-2.585-5.767-5.767-5.767zm0-2c4.28 0 7.768 3.488 7.768 7.768 0 4.28-3.488 7.768-7.768 7.768-1.34 0-2.601-.344-3.702-.951l-4.329 1.134 1.155-4.221c-.689-1.153-1.055-2.483-1.055-3.73 0-4.28 3.488-7.768 7.768-7.768z"></path>
            </svg>
            <span>Tanya Promo WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  @else
    <div class="stagger-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($promos as $promo)
        <div class="scroll-reveal promo-card bg-surface-elevated rounded-3xl p-6 border-2 border-rose-accent/30 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group">
          <div class="absolute -right-8 -top-8 w-24 h-24 rounded-full bg-blush-soft opacity-60 pointer-events-none"></div>

          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="px-3 py-1 rounded-full bg-primary text-white text-xs font-bold shadow-sm flex items-center gap-1">
                <span class="material-symbols-outlined text-[13px]">bolt</span>
                <span>{{ $promo->type === 'percent' ? 'Diskon ' . $promo->amount . '%' : 'Potongan Rp ' . number_format($promo->amount, 0, ',', '.') }}</span>
              </span>
              <span class="text-[11px] text-secondary font-bold">
                @if($promo->days_remaining === 0)
                  Berakhir Hari Ini!
                @else
                  Sisa {{ $promo->days_remaining }} hari lagi
                @endif
              </span>
            </div>

            <h3 class="font-serif text-base sm:text-lg font-bold text-espresso-deep mb-1">{{ $promo->title }}</h3>
            
            <p class="text-xs text-sand-neutral leading-relaxed mb-4 text-justify">
              @if($promo->product)
                Berlaku khusus untuk: <span class="font-bold text-espresso-deep">{{ $promo->product->name }}</span>.
              @elseif($promo->category)
                Berlaku untuk seluruh produk kategori: <span class="font-bold text-espresso-deep">{{ $promo->category->name }}</span>.
              @else
                Berlaku untuk seluruh koleksi buket etalase.
              @endif
              Masa berlaku {{ $promo->duration_days }} hari (s/d {{ $promo->end_date ? \Carbon\Carbon::parse($promo->end_date)->translatedFormat('d M Y') : 'Seterusnya' }}).
            </p>
          </div>

          <div class="pt-4 border-t border-border-delicate flex items-center justify-between">
            <span class="text-xs font-semibold text-espresso-deep">Diskon Langsung</span>
            <a href="https://wa.me/628988049690?text=Halo%20Admin%20AYE%20Bouquet%20Pati%2C%20saya%20tertarik%20dengan%20promo%20*{{ urlencode($promo->title) }}*" target="_blank" class="px-4 py-2 rounded-full bg-whatsapp-green text-white text-xs font-semibold hover:bg-whatsapp-dark transition-colors flex items-center gap-1.5 shadow-sm">
              <span>Pesan via WhatsApp</span>
              <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
