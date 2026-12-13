@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Manajemen Pesanan</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Antrean & Jadwal Pesanan Toko</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Pantau jadwal serah terima, status pengerjaan florist, dan konfirmasi pelunasan.</p>
    </div>

    <div class="shrink-0">
      <button type="button" onclick="openOrderDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Catat Pesanan Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Antrean -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Antrean</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $counts['semua'] }} <span class="text-xs font-normal text-sand-neutral">Pesanan</span></div>
          <p class="text-xs text-sand-neutral mt-1">Akumulasi antrean toko Pati</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index', ['status' => 'semua']) }}" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Semua Data</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
          <button type="button" onclick="openOrderDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group cursor-pointer">
            <span>Catat Pesanan</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Card 2: Menunggu Pembayaran -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Menunggu Bayar</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">pending_actions</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $counts['menunggu_pembayaran'] }} <span class="text-xs font-normal text-sand-neutral">Buket</span></div>
          <p class="text-xs text-sand-neutral mt-1">Konfirmasi DP 50% atau lunas</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index', ['status' => 'menunggu_pembayaran']) }}" class="text-amber-800 font-semibold hover:underline flex items-center gap-1">
            <span>Filter Status</span>
            <span class="material-symbols-outlined text-[13px]">filter_list</span>
          </a>
          <span class="text-sand-neutral text-[11px]">DP / QRIS</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Dalam Pengerjaan Florist -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Diproses Florist</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">palette</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $counts['diproses'] }} <span class="text-xs font-normal text-sand-neutral">Buket</span></div>
          <p class="text-xs text-sand-neutral mt-1">Sedang dirangkai di toko</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index', ['status' => 'diproses']) }}" class="text-primary font-semibold hover:underline flex items-center gap-1">
            <span>Antrean Studio</span>
            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Wedarijaksa</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Siap Serah Terima -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Siap Diambil di Toko</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">local_shipping</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $counts['siap_diambil'] }} <span class="text-xs font-normal text-sand-neutral">Buket</span></div>
          <p class="text-xs text-sand-neutral mt-1">Siap diserahkan ke pelanggan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.orders.index', ['status' => 'siap_diambil']) }}" class="text-secondary font-semibold hover:underline flex items-center gap-1 group">
            <span class="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Siap Handover</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Ambil Langsung di Toko</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Status Filter Tabs -->
  <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-border-delicate scrollbar-none">
    @php
      $statusTabs = [
        'semua' => ['label' => 'Semua Antrean', 'count' => $counts['semua']],
        'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'count' => $counts['menunggu_pembayaran']],
        'diproses' => ['label' => 'Diproses Florist', 'count' => $counts['diproses']],
        'siap_diambil' => ['label' => 'Siap Diambil', 'count' => $counts['siap_diambil']],
        'selesai' => ['label' => 'Selesai', 'count' => $counts['selesai']],
        'dibatalkan' => ['label' => 'Dibatalkan', 'count' => $counts['dibatalkan']],
      ];
    @endphp

    @foreach($statusTabs as $tabKey => $tab)
      @php
        $isActive = ($status === $tabKey) || (empty($status) && $tabKey === 'semua');
      @endphp
      <a href="{{ route('admin.orders.index', ['status' => $tabKey, 'cari' => $search]) }}" class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-all flex items-center gap-2 {{ $isActive ? 'bg-blush-soft text-primary font-bold shadow-sm' : 'text-sand-neutral hover:bg-surface-cream hover:text-espresso-deep' }}">
        <span>{{ $tab['label'] }}</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] {{ $isActive ? 'bg-primary text-white' : 'bg-surface-cream text-espresso-deep' }} font-bold">
          {{ $tab['count'] }}
        </span>
      </a>
    @endforeach
  </div>

  <!-- Search & Toolbar -->
  <div class="bg-surface-elevated p-4 rounded-3xl border border-border-delicate shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 scroll-reveal">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="relative w-full sm:w-96">
      @if($status)
        <input type="hidden" name="status" value="{{ $status }}">
      @endif
      <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-sand-neutral text-[18px]">search</span>
      <input type="text" name="cari" value="{{ $search }}" placeholder="Cari nama pelanggan / no. pesanan..." class="w-full pl-10 pr-4 py-2.5 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
    </form>
    <div class="text-xs text-sand-neutral">
      Total {{ $orders->total() }} pesanan terdaftar
    </div>
  </div>

  <!-- Orders Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">No. Pesanan</th>
            <th class="py-3.5 px-4">Pelanggan & Kontak</th>
            <th class="py-3.5 px-4">Detail Buket</th>
            <th class="py-3.5 px-4">Jadwal & Metode</th>
            <th class="py-3.5 px-4">Status & Bayar</th>
            <th class="py-3.5 px-4">Florist Bertugas</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($orders as $order)
            <tr class="hover:bg-surface-cream/30 transition-colors">
              <td class="py-4 px-4 font-bold text-espresso-deep">
                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="hover:text-primary hover:underline">
                  {{ $order->order_number }}
                </a>
                <span class="block text-[11px] text-sand-neutral font-sans">{{ $order->created_at->format('d/m/Y H:i') }}</span>
              </td>

              <td class="py-4 px-4">
                <div class="font-bold text-espresso-deep">{{ $order->customer_name }}</div>
                <div class="text-sand-neutral flex items-center gap-1 mt-0.5">
                  <span class="text-xs">{{ $order->customer_phone }}</span>
                </div>
                @php
                  $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                  if(str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                  } elseif(str_starts_with($cleanPhone, '8')) {
                    $cleanPhone = '62' . $cleanPhone;
                  }
                  $waChatText = "Halo kak *" . $order->customer_name . "*, konfirmasi pesanan dari AYE Bouquet & Gift Pati dengan No. Pesanan *" . $order->order_number . "*. Status pengerjaan saat ini: *" . ucwords(str_replace('_', ' ', $order->status)) . "*";

                  $itemsSummary = "";
                  foreach($order->items as $it) {
                    $itemsSummary .= "- " . $it->product_name . " (x" . $it->quantity . ") - " . $it->formatted_price . ($it->variation_notes ? " (" . $it->variation_notes . ")" : "") . "\n";
                  }

                  $formattedPickupTime = ($order->pickup_time && strtolower(trim($order->pickup_time)) !== 'fleksibel')
                    ? (str_contains(strtoupper($order->pickup_time), 'WIB') ? $order->pickup_time : $order->pickup_time . ' WIB')
                    : 'Fleksibel';
                  $pickupSchedule = \Carbon\Carbon::parse($order->pickup_or_delivery_date)->translatedFormat('d M Y') . " (" . $formattedPickupTime . ")";
                  $methodLabel = "Ambil Langsung di Toko (Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati)";

                  $notaText = "*NOTA PESANAN - AYE BOUQUET & GIFT PATI*\n"
                    . "----------------------------------------\n"
                    . "No. Pesanan : *" . $order->order_number . "*\n"
                    . "Pelanggan   : *" . $order->customer_name . "*\n"
                    . "Tanggal     : " . $order->created_at->format('d/m/Y') . "\n\n"
                    . "*Rincian Rangkaian:*\n" . $itemsSummary . "\n"
                    . "*Status Pembayaran:*\n"
                    . "- Total Biaya   : " . $order->formatted_total . "\n"
                    . "- Pembayaran    : " . strtoupper($order->payment_status) . " (" . ($order->bank_name ?: strtoupper($order->payment_method)) . ")\n"
                    . ($order->payment_status === 'dp' ? "- DP Diterima   : " . $order->formatted_dp . "\n- Sisa Bayar    : " . $order->formatted_remaining . "\n" : "")
                    . "\n*Jadwal Serah Terima:*\n"
                    . "Tanggal : " . $pickupSchedule . "\n"
                    . "Lokasi  : " . $methodLabel . "\n"
                    . ($order->greeting_card ? "\n*Kartu Ucapan:* \"" . $order->greeting_card . "\"\n" : "")
                    . "----------------------------------------\n"
                    . "Lihat Nota Digital: " . route('admin.orders.invoice', $order->id) . "\n\n"
                    . "Terima kasih banyak atas kepercayaannya memesan di AYE Bouquet Pati.";
                @endphp
                <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                  <a href="https://wa.me/{{ $cleanPhone }}?text={{ rawurlencode($notaText) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-whatsapp-green text-white font-bold text-[10px] hover:bg-whatsapp-dark shadow-xs transition-transform hover:scale-105" title="Kirim Rincian Nota Lengkap via WhatsApp">
                    <span class="material-symbols-outlined text-[13px]">send</span>
                    <span>Kirim Nota WA</span>
                  </a>
                  <a href="https://wa.me/{{ $cleanPhone }}?text={{ rawurlencode($waChatText) }}" target="_blank" class="text-sand-neutral hover:text-espresso-deep text-[10px] font-semibold underline px-1" title="Chat WhatsApp">
                    Chat
                  </a>
                </div>
                @if($order->customer_address)
                  <p class="text-[11px] text-sand-neutral line-clamp-1 mt-0.5">Alamat: {{ $order->customer_address }}</p>
                @endif
              </td>

              <td class="py-4 px-4">
                @foreach($order->items as $item)
                  <div class="font-semibold text-espresso-deep">{{ $item->product_name }} (x{{ $item->quantity }})</div>
                  @if($item->variation_notes)
                    <div class="text-[11px] text-sand-neutral">{{ $item->variation_notes }}</div>
                  @endif
                @endforeach
                <div class="mt-1 font-bold text-espresso-deep">{{ $order->formatted_total }}</div>
                @if($order->greeting_card)
                  <div class="text-[11px] text-sand-neutral italic line-clamp-1 mt-0.5">Kartu: "{{ $order->greeting_card }}"</div>
                @endif
              </td>

              <td class="py-4 px-4">
                <div class="font-semibold text-espresso-deep">{{ \Carbon\Carbon::parse($order->pickup_or_delivery_date)->translatedFormat('d M Y') }}</div>
                <div class="text-[11px] text-sand-neutral">{{ ($order->pickup_time && strtolower(trim($order->pickup_time)) !== 'fleksibel') ? (str_contains(strtoupper($order->pickup_time), 'WIB') ? $order->pickup_time : $order->pickup_time . ' WIB') : 'Fleksibel' }}</div>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-surface-cream text-espresso-deep">
                  Ambil Langsung di Toko
                </span>
              </td>

              <td class="py-4 px-4 space-y-1">
                @php
                  $statusClasses = [
                    'menunggu_pembayaran' => 'bg-surface-cream text-sand-neutral',
                    'diproses' => 'bg-blush-soft text-primary font-bold',
                    'siap_diambil' => 'bg-secondary-container text-secondary font-bold',
                    'selesai' => 'bg-surface-cream text-espresso-deep',
                    'dibatalkan' => 'bg-surface-cream text-error',
                  ][$order->status] ?? 'bg-surface-cream text-espresso-deep';
                @endphp
                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] {{ $statusClasses }}">
                  {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </span>
                
                <div class="text-[11px]">
                  @if($order->payment_status === 'lunas')
                    <span class="text-secondary font-bold">
                      LUNAS ({{ $order->payment_method === 'transfer_bank' || $order->payment_method === 'bca' ? 'Bank ' . ($order->bank_name ?: '') : ($order->payment_method === 'cash' ? 'Kas Tunai' : 'QRIS') }})
                    </span>
                  @elseif($order->payment_status === 'dp')
                    <span class="text-primary font-bold">
                      DP: {{ $order->formatted_dp }} ({{ $order->payment_method === 'transfer_bank' || $order->payment_method === 'bca' ? 'Bank ' . ($order->bank_name ?: '') : ($order->payment_method === 'cash' ? 'Kas Tunai' : 'QRIS') }})
                    </span>
                    <span class="block text-sand-neutral">Sisa: {{ $order->formatted_remaining }}</span>
                  @else
                    <span class="text-sand-neutral font-bold">BELUM LUNAS</span>
                  @endif

                  @if($order->transfer_proof)
                    <button type="button" onclick="showTransferProofModal('{{ $order->transfer_proof }}', '{{ $order->order_number }}', '{{ $order->customer_name }}')" class="mt-1 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blush-soft text-primary font-bold text-[10px] hover:bg-blush-medium transition-colors shadow-sm">
                      <span class="material-symbols-outlined text-[13px]">receipt_long</span>
                      <span>Bukti TF</span>
                    </button>
                  @endif
                </div>
              </td>

              <td class="py-4 px-4">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="inline">
                  @csrf
                  @method('PUT')
                  <input type="hidden" name="status" value="{{ $order->status }}"/>
                  <input type="hidden" name="payment_status" value="{{ $order->payment_status }}"/>
                  <input type="hidden" name="notes" value="{{ $order->notes }}"/>
                  <select name="assigned_florist_id" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-full bg-surface-cream border border-border-delicate text-xs font-semibold text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent cursor-pointer hover:bg-surface-elevated transition-all shadow-xs" title="Klik untuk pilih/ganti Florist Bertugas">
                    <option value="">-- Pilih Florist --</option>
                    @foreach($florists as $f)
                      <option value="{{ $f->id }}" {{ $order->assigned_florist_id == $f->id ? 'selected' : '' }}>
                        {{ $f->role === 'owner' ? 'Owner (' . $f->name . ')' : $f->name . ' (Karyawan)' }}
                      </option>
                    @endforeach
                  </select>
                </form>
              </td>

              <td class="py-4 px-4 text-right whitespace-nowrap space-x-1">
                <button type="button" onclick="openUpdateModal({{ $order->toJson() }})" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-espresso-deep cursor-pointer" title="Perbarui Status & Pembayaran">
                  <span class="material-symbols-outlined text-[16px]">edit</span>
                </button>
                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-espresso-deep inline-flex items-center" title="Cetak Struk / Invoice">
                  <span class="material-symbols-outlined text-[16px]">receipt</span>
                </a>
                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline" data-confirm="Hapus pesanan {{ $order->order_number }} atas nama '{{ $order->customer_name }}'?" data-confirm-title="Hapus Pesanan">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary cursor-pointer" title="Hapus Pesanan">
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
                    <span class="material-symbols-outlined text-2xl">receipt_long</span>
                  </div>
                  <p class="font-bold text-espresso-deep">Belum Ada Pesanan</p>
                  <p class="text-xs text-sand-neutral max-w-sm">Data antrean pesanan bersih. Klik tombol di bawah untuk mencatat pesanan buket baru.</p>
                  <button type="button" onclick="openOrderDrawer()" class="mt-2 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container">
                    + Catat Pesanan Baru
                  </button>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-border-delicate">
      {{ $orders->withQueryString()->links() }}
    </div>
  </div>
</div>

<!-- DRAWER CATAT PESANAN BARU (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="orderDrawer" class="fixed inset-0 z-50 hidden">
  <div id="orderDrawerBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeOrderDrawer()"></div>
  <div id="orderDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-xl bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Catat Pesanan Buket Baru</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Pencatatan langsung pesanan dari pelanggan atau chat WhatsApp.</p>
      </div>
      <button type="button" onclick="closeOrderDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="createOrderForm" method="POST" action="{{ route('admin.orders.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- 1. Informasi Pelanggan & Jadwal -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">person</span>
            <span>1. Informasi Pelanggan & Jadwal Ambil</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Pelanggan *</label>
                <input type="text" name="customer_name" required placeholder="Contoh: Nabila Putri" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">No. WhatsApp / HP *</label>
                <input type="text" name="customer_phone" required placeholder="08988049690" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Metode Penyerahan *</label>
                <input type="hidden" name="delivery_method" value="pickup">
                <div class="w-full px-3.5 py-2.5 rounded-xl bg-surface-cream/70 border border-border-delicate text-xs text-espresso-deep font-medium flex items-center justify-between gap-2 select-none">
                  <span class="truncate">Pick-Up Langsung di Toko</span>
                  <span class="material-symbols-outlined text-[16px] text-sage-accent shrink-0">storefront</span>
                </div>
              </div>
              <!-- Tanggal Pengambilan * - Custom Aesthetic Date Picker -->
              <div class="relative" id="customDateWrapper">
                <label class="block text-xs font-semibold text-espresso-deep mb-1" for="datePickerTrigger">
                  Tanggal Pengambilan *
                </label>

                @php
                  $defaultPickupDate = old('pickup_or_delivery_date', \Carbon\Carbon::now('Asia/Jakarta')->toDateString());
                @endphp
                <input type="hidden" name="pickup_or_delivery_date" id="createPickupDate" value="{{ $defaultPickupDate }}" required>

                <button type="button" id="datePickerTrigger"
                  onclick="toggleOrderCustomPopover('datePickerTrigger', 'datePickerDropdown', renderPickupCalendar);"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-left flex items-center justify-between gap-2 hover:bg-[#FDF1EB] hover:border-primary/60 focus:outline-none focus:ring-2 focus:ring-rose-accent transition-all group cursor-pointer shadow-xs">
                  <span id="dateDisplayText" class="text-espresso-deep font-semibold truncate">{{ \Carbon\Carbon::parse($defaultPickupDate, 'Asia/Jakarta')->translatedFormat('d M Y') }}</span>
                  <span class="material-symbols-outlined text-[16px] text-sand-neutral group-hover:text-primary transition-colors shrink-0">calendar_month</span>
                </button>

                <!-- Popover Kalender Estetik -->
                <div id="datePickerDropdown"
                  class="hidden fixed w-72 sm:w-80 rounded-2xl bg-surface-ivory border border-[#E3D5C9] shadow-2xl z-[99999] p-3">
                  
                  <!-- Header Navigasi Bulan & Tahun -->
                  <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-border-delicate">
                    <div>
                      <p id="calendarMonthYear" class="font-serif text-xs font-bold text-espresso-deep">Desember 2026</p>
                      <p class="text-[10px] text-sand-neutral">Pilih tanggal ambil pesanan</p>
                    </div>
                    <div class="flex items-center gap-1">
                      <button type="button" onclick="changeCalendarMonth(-1)"
                        class="w-7 h-7 rounded-lg bg-white border border-border-delicate flex items-center justify-center text-espresso-deep hover:border-primary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                      </button>
                      <button type="button" onclick="changeCalendarMonth(1)"
                        class="w-7 h-7 rounded-lg bg-white border border-border-delicate flex items-center justify-center text-espresso-deep hover:border-primary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                      </button>
                    </div>
                  </div>

                  <!-- Pilihan Cepat Tanggal -->
                  <div class="grid grid-cols-3 gap-1.5 mb-3">
                    <button type="button" onclick="setQuickPickupDate(0)" class="py-1.5 rounded-lg text-[11px] font-semibold bg-[#FCF7F0] border border-[#E3D5C9] text-espresso-deep hover:border-primary hover:bg-[#FDF1EB] transition-all cursor-pointer">Hari Ini</button>
                    <button type="button" onclick="setQuickPickupDate(1)" class="py-1.5 rounded-lg text-[11px] font-semibold bg-[#FCF7F0] border border-[#E3D5C9] text-espresso-deep hover:border-primary hover:bg-[#FDF1EB] transition-all cursor-pointer">Besok (H+1)</button>
                    <button type="button" onclick="setQuickPickupDate(2)" class="py-1.5 rounded-lg text-[11px] font-semibold bg-[#FCF7F0] border border-[#E3D5C9] text-espresso-deep hover:border-primary hover:bg-[#FDF1EB] transition-all cursor-pointer">Lusa (H+2)</button>
                  </div>

                  <!-- Nama Hari -->
                  <div class="grid grid-cols-7 gap-1 text-center mb-1">
                    <span class="text-[10px] font-bold text-sand-neutral">Min</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Sen</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Sel</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Rab</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Kam</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Jum</span>
                    <span class="text-[10px] font-bold text-sand-neutral">Sab</span>
                  </div>

                  <!-- Grid Tanggal (Otomatis diisi JS) -->
                  <div id="calendarDaysGrid" class="grid grid-cols-7 gap-1 text-center mb-3"></div>

                  <!-- Footer Preview -->
                  <div class="flex items-center justify-between pt-2.5 border-t border-border-delicate">
                    <div class="text-[11px]">
                      <span class="text-sand-neutral">Terpilih: </span>
                      <span id="previewSelectedDate" class="font-bold text-espresso-deep">-</span>
                    </div>
                    <button type="button" onclick="document.getElementById('datePickerDropdown').classList.add('hidden')"
                      class="px-3.5 py-1.5 rounded-xl bg-primary text-white text-[11px] font-semibold hover:opacity-90 transition-opacity shadow-sm">
                      Terapkan
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Jam Pengambilan (WIB) *</label>
                <input type="hidden" name="pickup_time" id="createPickupTime" value="{{ old('pickup_time') }}"/>
                <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] hover:bg-[#FDF1EB] focus-within:bg-[#FFFDFB] focus-within:ring-2 focus-within:ring-rose-accent transition-all min-h-[38px]">
                  <div class="flex items-center gap-1.5 flex-1 min-w-0">
                    <select id="createPickupHour" onchange="onPickupHourChange('create')" class="w-16 px-2 py-1 rounded-lg bg-blush-soft/50 hover:bg-blush-soft/80 border border-[#E7D9CE] text-xs text-espresso-deep font-semibold focus:outline-none cursor-pointer transition-colors">
                    </select>
                    <span id="createPickupSep" class="text-xs font-bold text-sand-neutral select-none">:</span>
                    <select id="createPickupMinute" onchange="syncPickupHiddenValue('create')" class="w-16 px-2 py-1 rounded-lg bg-blush-soft/50 hover:bg-blush-soft/80 border border-[#E7D9CE] text-xs text-espresso-deep font-semibold focus:outline-none cursor-pointer transition-colors">
                    </select>
                  </div>
                  <span id="createPickupZone" class="px-2 py-0.5 rounded-md bg-blush-soft text-[10px] font-bold text-primary shrink-0 select-none">WIB</span>
                </div>
              </div>

              <!-- Florist Bertugas - Custom Aesthetic Dropdown -->
              <div class="relative" id="customFloristWrapper">
                <label class="block text-xs font-semibold text-espresso-deep mb-1" for="floristPickerTrigger">
                  Florist Bertugas
                </label>

                <input type="hidden" name="assigned_florist_id" id="createFloristInput" value="{{ old('assigned_florist_id') }}">

                <!-- Tombol Trigger Utama -->
                <button type="button" id="floristPickerTrigger"
                  onclick="toggleOrderCustomPopover('floristPickerTrigger', 'floristPickerDropdown');"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] text-xs text-left flex items-center justify-between gap-2 hover:bg-[#FDF1EB] hover:border-primary/60 focus:outline-none focus:ring-2 focus:ring-rose-accent transition-all group cursor-pointer shadow-xs">
                  <span id="floristDisplayText" class="text-sand-neutral truncate">-- Pilih Florist Bertugas --</span>
                  <span class="material-symbols-outlined text-[18px] text-sand-neutral group-hover:text-primary transition-colors shrink-0">expand_more</span>
                </button>

                <!-- Popover Pilihan Florist -->
                <div id="floristPickerDropdown"
                  class="hidden fixed w-72 sm:w-80 rounded-2xl bg-surface-ivory border border-[#E3D5C9] shadow-2xl z-[99999] p-3">
                  
                  <!-- Header -->
                  <div class="flex items-center justify-between pb-2 mb-2 border-b border-border-delicate">
                    <div>
                      <p class="font-serif text-xs font-bold text-espresso-deep">Pilih Florist Bertugas</p>
                      <p class="text-[10px] text-sand-neutral">Penanggung jawab perangkaian buket</p>
                    </div>
                    <button type="button" onclick="selectCreateFlorist('', '', '')" class="text-[11px] font-semibold text-primary hover:underline cursor-pointer">
                      Reset
                    </button>
                  </div>

                  <!-- Daftar Florist -->
                  <div class="space-y-1.5 max-h-56 overflow-y-auto">
                    @foreach($florists as $f)
                      @php
                        $words = preg_split('/\s+/', trim($f->name));
                        $initials = strtoupper(mb_substr($words[0] ?? 'F', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
                        $roleLabel = $f->role === 'owner' ? 'Owner • AYE Bouquet' : 'Karyawan • Tim Florist';
                        $roleShort = $f->role === 'owner' ? 'Owner' : 'Karyawan';
                      @endphp
                      <button type="button"
                        data-florist-id="{{ $f->id }}"
                        data-florist-name="{{ $f->name }}"
                        data-florist-role="{{ $roleShort }}"
                        onclick="selectCreateFlorist('{{ $f->id }}', '{{ addslashes($f->name) }}', '{{ $roleShort }}')"
                        class="florist-option-btn w-full p-2.5 rounded-xl bg-[#FFFCF8] border border-[#E7D9CE] hover:border-primary hover:bg-[#FDF1EB] text-left flex items-center justify-between gap-2.5 transition-all cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                          <span class="w-8 h-8 rounded-full {{ $f->role === 'owner' ? 'bg-primary/10 text-primary' : 'bg-surface-cream text-espresso-deep border border-border-delicate' }} font-serif font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                          </span>
                          <div class="min-w-0">
                            <p class="text-xs font-bold text-espresso-deep truncate">{{ $f->name }}</p>
                            <p class="text-[10px] text-sand-neutral">{{ $roleLabel }}</p>
                          </div>
                        </div>
                        <span class="florist-check material-symbols-outlined text-[16px] text-primary hidden shrink-0">check_circle</span>
                      </button>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Produk & Rincian Pesanan -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">local_florist</span>
            <span>2. Produk Buket & Rincian Pesanan</span>
          </h3>

          <div class="space-y-3">
            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-espresso-deep">Pilih Produk Buket *</label>
                <button type="button" id="toggleCustomProductBtn" onclick="switchToCustomProductMode()" class="text-[11px] font-bold text-primary hover:underline cursor-pointer">
                  + Input Custom Manual
                </button>
              </div>
              <select id="productSelect" required onchange="autoFillProduct(this)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent">
                <option value="">Pilih dari katalog produk...</option>
                @foreach($products as $p)
                  <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->price }}">{{ $p->name }} - {{ $p->formatted_price }}</option>
                @endforeach
                <option value="__custom__" data-name="" data-price="">+ Pesanan Buket Custom (Input Nama &amp; Harga Manual)</option>
              </select>
              <input type="hidden" name="items[0][product_id]" id="itemProductId" value=""/>
              <div id="customProductFields" class="hidden grid grid-cols-3 gap-2 mt-2">
                <div class="col-span-2">
                  <label class="block text-[11px] text-sand-neutral mb-0.5">Nama Buket Custom *</label>
                  <input type="text" name="items[0][product_name]" id="itemProductName" placeholder="Nama buket / item custom" class="w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep"/>
                </div>
                <div>
                  <label class="block text-[11px] text-sand-neutral mb-0.5">Harga Satuan (Rp) *</label>
                  <input type="number" name="items[0][price]" id="itemPrice" min="0" step="1" placeholder="Harga (Rp)" class="no-negative-number w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep" oninput="sanitizeNonNegativeInt(this, 0); calculateTotal()"/>
                </div>
              </div>
              <div class="grid grid-cols-3 gap-2 mt-2">
                <div>
                  <label class="block text-[11px] text-sand-neutral mb-0.5">Jumlah (Qty)</label>
                  <input type="number" name="items[0][quantity]" id="itemQuantity" value="1" min="1" step="1" required class="no-negative-number w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep" oninput="sanitizeNonNegativeInt(this, 1); calculateTotal()" onblur="enforceMinNumber(this, 1); calculateTotal()"/>
                </div>
                <div class="col-span-2">
                  <label class="block text-[11px] text-sand-neutral mb-0.5">Catatan Variasi (Warna Pita/Wrap)</label>
                  <input type="text" name="items[0][variation_notes]" placeholder="Pita Blush, Wrap Korean Sage" class="w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep"/>
                </div>
              </div>
            </div>

            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-espresso-deep">Teks Kartu Ucapan</label>
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-secondary text-[10px] font-bold">100% Gratis (Rp 0)</span>
              </div>
              <textarea name="greeting_card" rows="2" placeholder="Happy Graduation..." class="w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"></textarea>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Catatan Lokasi Pembeli (Opsional)</label>
              <textarea name="customer_address" rows="2" placeholder="Contoh: Ds. Ngulaan / dekat gapura..." class="w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"></textarea>
            </div>
          </div>
        </div>

        <!-- 3. Pelunasan / Uang Muka (DP) & Pembayaran -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">payments</span>
            <span>3. Rincian Biaya, DP & Saluran Bayar</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Total Biaya (Rp) *</label>
                <input type="number" name="total_amount" id="totalAmount" min="0" step="1" required value="0" class="no-negative-number w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs font-bold text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent" oninput="sanitizeNonNegativeInt(this, 0)"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Status Pembayaran</label>
                <select name="payment_status" id="paymentStatus" onchange="toggleDpField(this.value)" class="w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="dp">DP (Uang Muka)</option>
                  <option value="lunas">Lunas 100%</option>
                  <option value="belum_lunas">Belum Bayar</option>
                </select>
              </div>
              <div id="dpContainer">
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Nominal DP (Rp)</label>
                <input type="number" name="dp_amount" id="dpAmount" min="0" step="1" value="0" class="no-negative-number w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent" oninput="sanitizeNonNegativeInt(this, 0)"/>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Metode Pembayaran *</label>
                <select name="payment_method" id="orderPaymentMethod" onchange="toggleOrderBank(this.value)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="qris">QRIS</option>
                  <option value="transfer_bank">Transfer Bank</option>
                  <option value="cash">Kas Tunai</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Status Antrean *</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="diproses">Diproses Florist</option>
                  <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
                  <option value="siap_diambil">Siap Diambil</option>
                  <option value="selesai">Selesai</option>
                </select>
              </div>
            </div>

            <div id="orderBankContainer" class="hidden">
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Pilihan Bank Transfer *</label>
              <select name="bank_name" id="orderBankSelect" disabled class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                @if(isset($availableBanks) && $availableBanks->isNotEmpty())
                  @foreach($availableBanks as $bank)
                    <option value="{{ $bank->name }}">{{ $bank->name }}{{ $bank->account_number ? ' (' . $bank->account_number . ')' : '' }}</option>
                  @endforeach
                @else
                  <option value="Bank BCA">Bank BCA</option>
                  <option value="SeaBank">SeaBank</option>
                @endif
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Unggah Bukti Transfer (Opsional)</label>
              <input type="file" name="transfer_proof" accept="image/*" class="w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep file:mr-3 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blush-soft file:text-primary cursor-pointer"/>
              <p class="text-[10px] text-sand-neutral mt-1">Lampirkan foto struk ATM atau screenshot m-banking bukti pembayaran pelanggan.</p>
            </div>
          </div>
        </div>

      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeOrderDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="createOrderForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Pesanan</span>
      </button>
    </div>
  </div>
</div>

<!-- UPDATE STATUS MODAL -->
<div id="updateStatusModal" class="fixed inset-0 z-50 luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-md w-full border border-border-delicate shadow-2xl relative overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate mb-4">
        <h3 class="font-serif text-lg font-bold text-espresso-deep">Perbarui Status Pesanan</h3>
        <button onclick="closeUpdateModal()" class="w-7 h-7 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>

      <form id="updateOrderForm" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Status Pengerjaan</label>
          <select name="status" id="modalOrderStatus" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold">
            <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
            <option value="diproses">Diproses Florist</option>
            <option value="siap_diambil">Siap Diambil</option>
            <option value="selesai">Selesai</option>
            <option value="dibatalkan">Dibatalkan</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Status Pembayaran</label>
          <select name="payment_status" id="modalPaymentStatus" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold">
            <option value="belum_lunas">Belum Lunas</option>
            <option value="dp">DP (Uang Muka)</option>
            <option value="lunas">Lunas</option>
          </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Tanggal Pengambilan</label>
            <input type="date" name="pickup_or_delivery_date" id="modalPickupDate" onchange="refreshPickupPicker('modal', currentEditingPickupTime)" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1" for="modalPickupTime">Jam Pengambilan (WIB)</label>
            <input type="time" name="pickup_time" id="modalPickupTime" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            <p id="modalPickupTimeError" class="hidden text-[10px] text-primary font-semibold mt-1"></p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Florist Bertugas</label>
          <select name="assigned_florist_id" id="modalAssignedFlorist" class="w-full px-3 py-2.5 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold">
            <option value="">-- Pilih Florist Bertugas --</option>
            @foreach($florists as $f)
              <option value="{{ $f->id }}">
                {{ $f->role === 'owner' ? 'Owner (' . $f->name . ')' : $f->name . ' (Karyawan)' }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Catatan Tambahan</label>
          <textarea name="notes" id="modalOrderNotes" rows="2" class="w-full px-3 py-2 rounded-xl bg-surface-cream border border-border-delicate text-xs text-espresso-deep"></textarea>
        </div>

        <div class="pt-3 border-t border-border-delicate flex items-center justify-end gap-2">
          <button type="button" onclick="closeUpdateModal()" class="px-4 py-2 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- TRANSFER PROOF LIGHTBOX MODAL -->
<div id="proofModal" class="fixed inset-0 z-50 luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-lg w-full border border-border-delicate shadow-2xl relative overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate mb-4">
        <div>
          <h3 class="font-serif text-base font-bold text-espresso-deep">Bukti Pembayaran / Transfer</h3>
          <p id="proofSubtitle" class="text-xs text-sand-neutral"></p>
        </div>
        <button onclick="closeProofModal()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      <div class="w-full max-h-[70vh] overflow-auto rounded-2xl bg-surface-cream border border-border-delicate flex items-center justify-center p-2">
        <img id="proofImage" src="" alt="Bukti Transfer" class="max-w-full max-h-full object-contain rounded-xl"/>
      </div>
      <div class="pt-4 flex justify-end">
        <a id="proofOpenNewTab" href="#" target="_blank" class="px-5 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all flex items-center gap-1.5 shadow-sm">
          <span class="material-symbols-outlined text-[15px]">open_in_new</span>
          <span>Buka Gambar Asli</span>
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  window.bulanIndo = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

  window.getCreateNowWibParts = function() {
    const now = new Date();
    const fmt = new Intl.DateTimeFormat('en-CA', {
      timeZone: 'Asia/Jakarta',
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    });
    const map = {};
    fmt.formatToParts(now).forEach(p => { map[p.type] = p.value; });
    const hourNum = Number(map.hour) === 24 ? 0 : Number(map.hour);
    const minuteNum = Number(map.minute);
    return {
      dateStr: `${map.year}-${map.month}-${map.day}`,
      hour: hourNum,
      minute: minuteNum
    };
  };

  window.parseYMD = function(ymd) {
    const m = String(ymd || '').match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (!m) return new Date();
    return new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]));
  };

  const initialDateVal = document.getElementById('createPickupDate')?.value;
  window.selectedPickupDateObj = initialDateVal ? window.parseYMD(initialDateVal) : new Date();
  window.currentCalendarYear = window.selectedPickupDateObj.getFullYear();
  window.currentCalendarMonth = window.selectedPickupDateObj.getMonth();

  window.formatYMD = function(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  };

  window.formatIndoDate = function(date) {
    return `${String(date.getDate()).padStart(2, '0')} ${window.bulanIndo[date.getMonth()]} ${date.getFullYear()}`;
  };

  window.renderPickupCalendar = function() {
    const grid = document.getElementById('calendarDaysGrid');
    const title = document.getElementById('calendarMonthYear');
    const hiddenInput = document.getElementById('createPickupDate');
    const displayText = document.getElementById('dateDisplayText');
    const previewText = document.getElementById('previewSelectedDate');
    if (!grid) return;

    title.textContent = `${window.bulanIndo[window.currentCalendarMonth]} ${window.currentCalendarYear}`;
    grid.innerHTML = '';

    const firstDay = new Date(window.currentCalendarYear, window.currentCalendarMonth, 1).getDay();
    const daysInMonth = new Date(window.currentCalendarYear, window.currentCalendarMonth + 1, 0).getDate();
    const selectedYMD = window.formatYMD(window.selectedPickupDateObj);
    const todayYMD = window.getCreateNowWibParts().dateStr;

    for (let i = 0; i < firstDay; i++) grid.innerHTML += `<span></span>`;

    for (let day = 1; day <= daysInMonth; day++) {
      const cellDate = new Date(window.currentCalendarYear, window.currentCalendarMonth, day);
      const cellYMD = window.formatYMD(cellDate);
      const isSelected = cellYMD === selectedYMD;
      const isToday = cellYMD === todayYMD;
      const isPast = cellYMD < todayYMD;

      let btnClass = 'py-1.5 rounded-lg text-[11px] font-semibold transition-all ';
      if (isPast) {
        btnClass += 'bg-surface-cream/40 text-sand-neutral/40 border border-transparent cursor-not-allowed';
      } else if (isSelected) {
        btnClass += 'bg-primary text-white shadow-sm cursor-pointer';
      } else if (isToday) {
        btnClass += 'bg-blush-soft/75 text-primary border border-primary/40 hover:bg-primary/15 cursor-pointer';
      } else {
        btnClass += 'bg-[#FCF7F0] text-espresso-deep border border-[#E7D9CE] hover:bg-[#FDF1EB] hover:border-primary cursor-pointer';
      }

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = day;
      btn.disabled = isPast;
      btn.className = btnClass;
      if (!isPast) {
        btn.onclick = function(e) {
          e.stopPropagation();
          window.selectedPickupDateObj = cellDate;
          window.renderPickupCalendar();
        };
      }
      grid.appendChild(btn);
    }

    hiddenInput.value = selectedYMD;
    const formatted = window.formatIndoDate(window.selectedPickupDateObj);
    displayText.textContent = formatted;
    previewText.textContent = formatted;
    if (typeof refreshPickupPicker === 'function') {
      refreshPickupPicker('create');
    }
  };

  window.toggleOrderCustomPopover = function(triggerId, dropId, beforeShow) {
    const trigger = document.getElementById(triggerId);
    const drop = document.getElementById(dropId);
    const drawerHost = document.getElementById('orderDrawer');
    if (!trigger || !drop) return;

    const otherId = dropId === 'datePickerDropdown' ? 'floristPickerDropdown' : 'datePickerDropdown';
    document.getElementById(otherId)?.classList.add('hidden');

    const willShow = drop.classList.contains('hidden');
    if (!willShow) {
      drop.classList.add('hidden');
      return;
    }

    if (typeof beforeShow === 'function') beforeShow();
    if (drawerHost && drop.parentNode !== drawerHost) {
      drawerHost.appendChild(drop);
    }

    drop.classList.remove('hidden');
    const rect = trigger.getBoundingClientRect();
    const dropW = drop.offsetWidth || 320;
    const dropH = drop.offsetHeight || 320;
    const vw = window.innerWidth;
    const vh = window.innerHeight;

    let left = Math.max(12, Math.min(rect.right - dropW, vw - dropW - 12));
    if (vw < 640) {
      left = Math.max(12, Math.round((vw - dropW) / 2));
    }

    let top;
    const spaceBelow = vh - rect.bottom - 14;
    const spaceAbove = rect.top - 14;
    if (spaceBelow >= dropH || spaceBelow >= spaceAbove) {
      top = Math.min(rect.bottom + 6, vh - dropH - 12);
    } else {
      top = Math.max(12, rect.top - dropH - 6);
    }

    drop.style.left = left + 'px';
    drop.style.top = top + 'px';
  };

  window.changeCalendarMonth = function(step) {
    window.currentCalendarMonth += step;
    if (window.currentCalendarMonth < 0) { window.currentCalendarMonth = 11; window.currentCalendarYear--; }
    else if (window.currentCalendarMonth > 11) { window.currentCalendarMonth = 0; window.currentCalendarYear++; }
    window.renderPickupCalendar();
  };

  window.setQuickPickupDate = function(daysToAdd) {
    const todayDate = window.parseYMD(window.getCreateNowWibParts().dateStr);
    todayDate.setDate(todayDate.getDate() + daysToAdd);
    window.selectedPickupDateObj = todayDate;
    window.currentCalendarYear = todayDate.getFullYear();
    window.currentCalendarMonth = todayDate.getMonth();
    window.renderPickupCalendar();
    document.getElementById('datePickerDropdown')?.classList.add('hidden');
  };

  // === Florist Picker ===
  window.selectCreateFlorist = function(floristId, floristName, floristRole) {
    const hiddenInput = document.getElementById('createFloristInput');
    const displayText = document.getElementById('floristDisplayText');
    const dropdown = document.getElementById('floristPickerDropdown');
    if (!hiddenInput || !displayText) return;

    hiddenInput.value = floristId || '';

    document.querySelectorAll('.florist-option-btn').forEach(btn => {
      const isMatch = floristId !== '' && String(btn.dataset.floristId) === String(floristId);
      btn.classList.toggle('border-primary', isMatch);
      btn.classList.toggle('bg-primary/5', isMatch);
      const checkIcon = btn.querySelector('.florist-check');
      if (checkIcon) checkIcon.classList.toggle('hidden', !isMatch);
    });

    if (floristId && floristName) {
      displayText.textContent = floristRole === 'Owner' ? `Owner (${floristName})` : `${floristName} (${floristRole})`;
      displayText.classList.remove('text-sand-neutral');
      displayText.classList.add('text-espresso-deep', 'font-bold');
    } else {
      displayText.textContent = '-- Pilih Florist Bertugas --';
      displayText.classList.add('text-sand-neutral');
      displayText.classList.remove('text-espresso-deep', 'font-bold');
    }

    if (dropdown) dropdown.classList.add('hidden');
  };

  // Restore old florist selection if present (after validation error)
  const initialFloristId = document.getElementById('createFloristInput')?.value;
  if (initialFloristId) {
    const matchingBtn = document.querySelector(`.florist-option-btn[data-florist-id="${initialFloristId}"]`);
    if (matchingBtn) {
      window.selectCreateFlorist(matchingBtn.dataset.floristId, matchingBtn.dataset.floristName, matchingBtn.dataset.floristRole);
    }
  }

  // Render awal tanggal & tutup otomatis dropdown saat klik di luar
  window.renderPickupCalendar();
  document.addEventListener('click', function(e) {
    const dateWrap = document.getElementById('customDateWrapper');
    const dateDrop = document.getElementById('datePickerDropdown');
    if (dateWrap && dateDrop && !dateWrap.contains(e.target) && !dateDrop.contains(e.target)) dateDrop.classList.add('hidden');

    const floristWrap = document.getElementById('customFloristWrapper');
    const floristDrop = document.getElementById('floristPickerDropdown');
    if (floristWrap && floristDrop && !floristWrap.contains(e.target) && !floristDrop.contains(e.target)) floristDrop.classList.add('hidden');
  });
</script>
<script>
  function toggleOrderBank(method) {
    const bankContainer = document.getElementById('orderBankContainer');
    const bankSelect = document.getElementById('orderBankSelect');
    if (method === 'transfer_bank' || method === 'bank') {
      bankContainer.classList.remove('hidden');
      if (bankSelect) bankSelect.disabled = false;
    } else {
      bankContainer.classList.add('hidden');
      if (bankSelect) bankSelect.disabled = true;
    }
  }

  function showTransferProofModal(imgUrl, orderNum, customerName) {
    document.getElementById('proofImage').src = imgUrl;
    document.getElementById('proofSubtitle').textContent = `Pesanan: ${orderNum} - ${customerName}`;
    document.getElementById('proofOpenNewTab').href = imgUrl;
    document.getElementById('proofModal').classList.remove('hidden');
    document.getElementById('proofModal').classList.add('flex');
  }

  function closeProofModal() {
    document.getElementById('proofModal').classList.add('hidden');
    document.getElementById('proofModal').classList.remove('flex');
  }

  let currentEditingPickupTime = null;
  let currentEditingPickupDate = null;
  const pickupTypingState = { create: false, modal: false };
  const pickupTypingTimers = { create: null, modal: null };

  function preventInvalidNumberKey(e) {
    if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) {
      e.preventDefault();
      return false;
    }
    return true;
  }

  function sanitizeNonNegativeInt(el, minVal = 0) {
    if (!el) return;
    const cleaned = String(el.value || '').replace(/[^0-9]/g, '');
    if (el.value !== cleaned) {
      el.value = cleaned;
    }
    if (cleaned !== '' && Number(cleaned) < minVal) {
      el.value = String(minVal);
    }
  }

  function enforceMinNumber(el, minVal = 1) {
    if (!el) return;
    const cleaned = String(el.value || '').replace(/[^0-9]/g, '');
    if (cleaned === '' || Number(cleaned) < minVal) {
      el.value = String(minVal);
    } else {
      el.value = String(Number(cleaned));
    }
  }

  function getNowWibParts() {
    const now = new Date();
    const fmt = new Intl.DateTimeFormat('en-CA', {
      timeZone: 'Asia/Jakarta',
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    });
    const parts = fmt.formatToParts(now);

    const map = {};
    parts.forEach(p => { map[p.type] = p.value; });

    const tomorrowParts = fmt.formatToParts(new Date(now.getTime() + 86400000));
    const tMap = {};
    tomorrowParts.forEach(p => { tMap[p.type] = p.value; });

    const hourNum = Number(map.hour) === 24 ? 0 : Number(map.hour);
    const minuteNum = Number(map.minute);
    return {
      dateStr: `${map.year}-${map.month}-${map.day}`,
      tomorrowStr: `${tMap.year}-${tMap.month}-${tMap.day}`,
      hour: hourNum,
      minute: minuteNum,
      timeLabel: `${String(hourNum).padStart(2, '0')}:${String(minuteNum).padStart(2, '0')}`
    };
  }

  function parseSavedTime(val) {
    if (!val) return null;
    const match = String(val).trim().match(/^(\d{1,2}):(\d{2})/);
    if (!match) return null;
    return {
      hour: Number(match[1]),
      minute: Number(match[2]),
      hh: String(Number(match[1])).padStart(2, '0'),
      mm: String(Number(match[2])).padStart(2, '0')
    };
  }

  function validatePickupDateAndTime(prefix, resetOnInvalidTime = false) {
    const dateInput = document.getElementById(`${prefix}PickupDate`);
    const timeInput = document.getElementById(`${prefix}PickupTime`);
    const errEl = document.getElementById(`${prefix}PickupTimeError`);
    if (!dateInput || !timeInput) return true;

    const wib = getNowWibParts();

    if (prefix === 'create') {
      dateInput.min = wib.dateStr;
      if (dateInput.value && dateInput.value < wib.dateStr) {
        dateInput.value = wib.dateStr;
      }
    } else {
      const minDate = (currentEditingPickupDate && currentEditingPickupDate < wib.dateStr)
        ? currentEditingPickupDate
        : wib.dateStr;
      dateInput.min = minDate;
      if (dateInput.value && dateInput.value < minDate) {
        dateInput.value = wib.dateStr;
      }
    }

    const selectedDate = dateInput.value || wib.dateStr;
    const isToday = selectedDate === wib.dateStr;
    const savedParsed = prefix === 'modal' ? parseSavedTime(currentEditingPickupTime) : null;
    const savedTimeStr = savedParsed ? `${savedParsed.hh}:${savedParsed.mm}` : null;
    const isUnchangedModalTime = prefix === 'modal'
      && savedTimeStr !== null
      && timeInput.value === savedTimeStr
      && selectedDate === currentEditingPickupDate;

    if (isToday && !isUnchangedModalTime) {
      let nextHour = wib.hour;
      let nextMinute = wib.minute + 1;
      if (nextMinute >= 60) {
        nextHour += 1;
        nextMinute = 0;
      }
      const minTimeStr = nextHour >= 24
        ? '23:59'
        : `${String(nextHour).padStart(2, '0')}:${String(nextMinute).padStart(2, '0')}`;

      timeInput.min = minTimeStr;
      if (timeInput.value && (nextHour >= 24 || timeInput.value <= wib.timeLabel)) {
        const msg = `Jam pengambilan hari ini harus setelah pukul ${wib.timeLabel} WIB.`;
        if (errEl) {
          errEl.textContent = msg;
          errEl.classList.remove('hidden');
        }
        if (resetOnInvalidTime) {
          timeInput.value = '';
          timeInput.setCustomValidity('');
        } else {
          timeInput.setCustomValidity(msg);
          timeInput.reportValidity();
        }
        return false;
      }
    } else {
      timeInput.removeAttribute('min');
    }

    timeInput.setCustomValidity('');
    if (errEl) {
      errEl.textContent = '';
      errEl.classList.add('hidden');
    }
    return true;
  }

  function populatePickupMinutes(prefix, preserveMinute = null) {
    const dateInput = document.getElementById(`${prefix}PickupDate`);
    const hourSelect = document.getElementById(`${prefix}PickupHour`);
    const minSelect = document.getElementById(`${prefix}PickupMinute`);
    const sepEl = document.getElementById(`${prefix}PickupSep`);
    const zoneEl = document.getElementById(`${prefix}PickupZone`);
    if (!hourSelect || !minSelect) return;

    const selectedHourStr = hourSelect.value;
    if (!selectedHourStr) {
      hourSelect.classList.remove('w-16');
      hourSelect.classList.add('w-full');
      minSelect.classList.add('hidden');
      if (sepEl) sepEl.classList.add('hidden');
      if (zoneEl) zoneEl.classList.add('hidden');
      minSelect.innerHTML = '';
      syncPickupHiddenValue(prefix);
      return;
    }

    hourSelect.classList.remove('w-full');
    hourSelect.classList.add('w-16');

    const wib = getNowWibParts();
    const selectedDate = dateInput?.value || wib.dateStr;
    const isToday = selectedDate === wib.dateStr;
    const isPastDate = selectedDate < wib.dateStr;
    const selectedHour = Number(selectedHourStr);

    const saved = parseSavedTime(prefix === 'modal' ? currentEditingPickupTime : null);
    const currentMinVal = preserveMinute !== null ? preserveMinute : minSelect.value;

    let minMinute = 0;
    if (isToday && selectedHour === wib.hour) {
      minMinute = wib.minute + 1;
    }

    minSelect.innerHTML = '';
    let selectedSet = false;
    for (let m = 0; m <= 59; m++) {
      const mm = String(m).padStart(2, '0');
      const isSavedMinute = saved && saved.hour === selectedHour && saved.minute === m;
      if (!isSavedMinute && (isPastDate || m < minMinute)) {
        continue; // Do not render passed minutes
      }
      const opt = document.createElement('option');
      opt.value = mm;
      opt.textContent = mm;
      if (currentMinVal === mm) {
        opt.selected = true;
        selectedSet = true;
      }
      minSelect.appendChild(opt);
    }

    if (!selectedSet && minSelect.options.length > 0) {
      minSelect.options[0].selected = true;
    }

    minSelect.classList.remove('hidden');
    if (sepEl) sepEl.classList.remove('hidden');
    if (zoneEl) zoneEl.classList.remove('hidden');
    syncPickupHiddenValue(prefix);
  }

  function syncPickupHiddenValue(prefix) {
    const hourSelect = document.getElementById(`${prefix}PickupHour`);
    const minSelect = document.getElementById(`${prefix}PickupMinute`);
    const hidden = document.getElementById(`${prefix}PickupTime`);
    if (!hourSelect || !hidden) return;

    if (!hourSelect.value) {
      hidden.value = '';
    } else {
      const mm = (minSelect && minSelect.value) ? minSelect.value : '00';
      hidden.value = `${hourSelect.value}:${mm}`;
    }
  }

  function onPickupHourChange(prefix) {
    populatePickupMinutes(prefix);
  }

  function refreshPickupPicker(prefix, preserveValue = null) {
    const dateInput = document.getElementById(`${prefix}PickupDate`);
    const hourSelect = document.getElementById(`${prefix}PickupHour`);
    if (!dateInput) return;

    if (!hourSelect) {
      const timeInput = document.getElementById(`${prefix}PickupTime`);
      if (!timeInput) return;
      if (prefix === 'modal' && preserveValue !== null) {
        const parsed = parseSavedTime(preserveValue);
        timeInput.value = parsed ? `${parsed.hh}:${parsed.mm}` : '';
      }
      validatePickupDateAndTime(prefix, false);
      return;
    }

    const wib = getNowWibParts();
    let selectedDate = dateInput.value || wib.dateStr;
    let isToday = selectedDate === wib.dateStr;
    let isPastDate = selectedDate < wib.dateStr;

    let minHour = 5;
    if (isToday) {
      minHour = wib.minute >= 59 ? wib.hour + 1 : Math.max(5, wib.hour);
      if (prefix === 'create' && minHour > 23) {
        dateInput.min = wib.tomorrowStr;
        dateInput.value = wib.tomorrowStr;
        selectedDate = wib.tomorrowStr;
        isToday = false;
        isPastDate = false;
        minHour = 5;
      }
    }

    const currentHidden = document.getElementById(`${prefix}PickupTime`)?.value || '';
    const parsed = parseSavedTime(preserveValue !== null ? preserveValue : currentHidden);
    const savedForEdit = preserveValue !== null ? parseSavedTime(preserveValue) : null;

    hourSelect.innerHTML = '';

    // Tampilkan opsi Fleksibel di modal edit saat pesanan tersimpan sebagai fleksibel/kosong
    const isFlexibleValue = preserveValue !== null && (preserveValue === '' || String(preserveValue).trim().toLowerCase() === 'fleksibel');
    if (prefix === 'modal' && isFlexibleValue) {
      const defaultOpt = document.createElement('option');
      defaultOpt.value = '';
      defaultOpt.textContent = 'Fleksibel';
      hourSelect.appendChild(defaultOpt);
    }

    let matchedHour = false;

    for (let h = 5; h <= 23; h++) {
      const hh = String(h).padStart(2, '0');
      const isSavedHour = savedForEdit && savedForEdit.hour === h;
      if (!isSavedHour && (isPastDate || (isToday && h < minHour))) {
        continue; // Do not show passed hours at all
      }
      const opt = document.createElement('option');
      opt.value = hh;
      opt.textContent = hh;
      if (parsed && parsed.hh === hh) {
        opt.selected = true;
        matchedHour = true;
      }
      hourSelect.appendChild(opt);
    }

    if (!matchedHour && !(prefix === 'modal' && isFlexibleValue) && hourSelect.options.length > 0) {
      hourSelect.options[0].selected = true;
    }

    populatePickupMinutes(prefix, matchedHour && parsed ? parsed.mm : null);
  }

  function openOrderDrawer() {
    document.getElementById('orderPaymentMethod').value = 'qris';
    toggleOrderBank('qris');
    const createDateEl = document.getElementById('createPickupDate');
    const wib = getNowWibParts();
    if (createDateEl) {
      createDateEl.min = wib.dateStr;
      if (!createDateEl.value || createDateEl.value < wib.dateStr) {
        createDateEl.value = wib.dateStr;
      }
    }
    refreshPickupPicker('create');
    const drawer = document.getElementById('orderDrawer');
    const backdrop = document.getElementById('orderDrawerBackdrop');
    const panel = document.getElementById('orderDrawerPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeOrderDrawer() {
    document.getElementById('datePickerDropdown')?.classList.add('hidden');
    document.getElementById('floristPickerDropdown')?.classList.add('hidden');
    const drawer = document.getElementById('orderDrawer');
    const backdrop = document.getElementById('orderDrawerBackdrop');
    const panel = document.getElementById('orderDrawerPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  function switchToCustomProductMode() {
    const sel = document.getElementById('productSelect');
    if (sel) {
      sel.value = '__custom__';
      sel.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }

  function autoFillProduct(sel) {
    const opt = sel.options[sel.selectedIndex];
    const customFields = document.getElementById('customProductFields');
    const idInput = document.getElementById('itemProductId');
    const nameInput = document.getElementById('itemProductName');
    const priceInput = document.getElementById('itemPrice');
    const toggleBtn = document.getElementById('toggleCustomProductBtn');

    if (opt && opt.value === '__custom__') {
      idInput.value = '';
      if (customFields && customFields.classList.contains('hidden')) {
        nameInput.value = '';
        priceInput.value = '';
      }
      customFields?.classList.remove('hidden');
      if (nameInput) nameInput.required = true;
      if (priceInput) priceInput.required = true;
      if (toggleBtn) toggleBtn.classList.add('hidden');
      nameInput?.focus();
      calculateTotal();
    } else if (opt && opt.value) {
      idInput.value = opt.value;
      nameInput.value = opt.getAttribute('data-name') || '';
      priceInput.value = opt.getAttribute('data-price') || 0;
      customFields?.classList.add('hidden');
      if (nameInput) nameInput.required = false;
      if (priceInput) priceInput.required = false;
      if (toggleBtn) toggleBtn.classList.remove('hidden');
      calculateTotal();
    } else {
      idInput.value = '';
      nameInput.value = '';
      priceInput.value = '';
      customFields?.classList.add('hidden');
      if (nameInput) nameInput.required = false;
      if (priceInput) priceInput.required = false;
      if (toggleBtn) toggleBtn.classList.remove('hidden');
      calculateTotal();
    }
  }

  function calculateTotal() {
    const price = Math.max(0, Number(document.getElementById('itemPrice').value) || 0);
    const qty = Math.max(1, Number(document.getElementById('itemQuantity').value) || 1);
    const total = price * qty;
    document.getElementById('totalAmount').value = total;
    if (document.getElementById('paymentStatus').value === 'dp') {
      document.getElementById('dpAmount').value = Math.round(total / 2);
    } else if (document.getElementById('paymentStatus').value === 'lunas') {
      document.getElementById('dpAmount').value = total;
    }
  }

  function toggleDpField(val) {
    const total = Number(document.getElementById('totalAmount').value) || 0;
    if (val === 'dp') {
      document.getElementById('dpContainer').classList.remove('hidden');
      document.getElementById('dpAmount').value = Math.round(total / 2);
    } else if (val === 'lunas') {
      document.getElementById('dpContainer').classList.remove('hidden');
      document.getElementById('dpAmount').value = total;
    } else {
      document.getElementById('dpContainer').classList.add('hidden');
      document.getElementById('dpAmount').value = 0;
    }
  }

  function openUpdateModal(order) {
    document.getElementById('updateOrderForm').action = `/admin/pesanan/${order.id}`;
    document.getElementById('modalOrderStatus').value = order.status;
    document.getElementById('modalPaymentStatus').value = order.payment_status;
    currentEditingPickupDate = order.pickup_or_delivery_date ? order.pickup_or_delivery_date.substring(0, 10) : '';
    document.getElementById('modalPickupDate').value = currentEditingPickupDate;
    currentEditingPickupTime = order.pickup_time || '';
    refreshPickupPicker('modal', currentEditingPickupTime);
    document.getElementById('modalAssignedFlorist').value = order.assigned_florist_id || '';
    document.getElementById('modalOrderNotes').value = order.notes || '';

    document.getElementById('updateStatusModal').classList.remove('hidden');
    document.getElementById('updateStatusModal').classList.add('flex');
  }

  function closeUpdateModal() {
    document.getElementById('updateStatusModal').classList.add('hidden');
    document.getElementById('updateStatusModal').classList.remove('flex');
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.no-negative-number').forEach(el => {
      el.addEventListener('keydown', preventInvalidNumberKey);
      el.addEventListener('paste', (e) => {
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        if (/[^0-9]/.test(pasted)) {
          e.preventDefault();
          const cleaned = pasted.replace(/[^0-9]/g, '');
          if (cleaned) {
            el.value = cleaned;
            el.dispatchEvent(new Event('input', { bubbles: true }));
          }
        }
      });
    });

    refreshPickupPicker('create');
    setInterval(function() {
      refreshPickupPicker('create');
    }, 15000);
  });
</script>
@endsection
