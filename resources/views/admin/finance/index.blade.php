@extends('layouts.admin')

@section('title', 'Keuangan & Mutasi Kas - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Keuangan & Kas</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Buku Kas & Mutasi Finansial Toko</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Catatan arus kas masuk dari pelunasan buket, DP pesanan, dan pengeluaran belanja bahan.</p>
    </div>

    <div class="shrink-0 flex items-center gap-2">
      <button type="button" onclick="openBankManageModal()" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep border border-border-delicate hover:bg-blush-soft text-xs font-semibold transition-all shadow-xs cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[16px] text-primary">account_balance</span>
        <span>Kelola Rekening Bank</span>
      </button>
      <button type="button" onclick="openTransactionModal()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Catat Transaksi Kas</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Kas Masuk -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Kas Masuk</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">arrow_downward</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Rp {{ number_format($totalIn, 0, ',', '.') }}</div>
          <p class="text-xs text-sand-neutral mt-1">Pelunasan buket & DP pesanan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between gap-2 text-[11px] whitespace-nowrap">
          <span class="text-secondary font-semibold flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[13px]">verified</span>
            <span>Arus Masuk</span>
          </span>
          <button type="button" onclick="openTransactionModal('in')" class="text-secondary font-bold hover:underline flex items-center gap-1 group cursor-pointer shrink-0">
            <span>Catat Masuk</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Card 2: Kas Keluar -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Kas Keluar</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">arrow_upward</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Rp {{ number_format($totalOut, 0, ',', '.') }}</div>
          <p class="text-xs text-sand-neutral mt-1">Belanja pita satin, cellophane & box</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between gap-2 text-[11px] whitespace-nowrap">
          <span class="text-primary font-semibold flex items-center gap-1 shrink-0">
            <span class="material-symbols-outlined text-[13px] shrink-0">shopping_bag</span>
            <span>Bahan &amp; Ops</span>
          </span>
          <button type="button" onclick="openTransactionModal('out')" class="text-primary font-bold hover:underline flex items-center gap-1 group cursor-pointer shrink-0">
            <span>Catat Keluar</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Card 3: Keuntungan Bersih (Profit) -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-emerald-500/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 via-teal-400 to-secondary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-start justify-between gap-2 mb-3">
            <div class="min-w-0">
              <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold block">Keuntungan Bersih</span>
              <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-secondary-container text-secondary text-[10px] font-bold">Margin {{ $profitMargin }}%</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 shadow-xs border border-emerald-100">
              <span class="material-symbols-outlined text-[20px]">trending_up</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-secondary">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
          <div class="mt-2.5 w-full bg-surface-cream rounded-full h-1.5 overflow-hidden border border-border-delicate">
            <div class="bg-secondary h-full rounded-full transition-all duration-700" style="width: {{ min(100, max(0, $profitMargin)) }}%;"></div>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between gap-2 text-[11px] text-sand-neutral whitespace-nowrap">
          <span>Masuk − Keluar</span>
          <span class="font-bold text-secondary shrink-0">Margin {{ $profitMargin }}%</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Saluran Kas Aktif (Saldo Tersebar) -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Saldo Tersebar</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
            </div>
          </div>
          <div class="space-y-1.5 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-accent"></span>QRIS:</span>
              <span class="font-bold {{ $qrisBalance < 0 ? 'text-primary' : 'text-espresso-deep' }}">Rp {{ number_format($qrisBalance, 0, ',', '.') }}</span>
            </div>
            @if(isset($availableBanks) && $availableBanks->isNotEmpty())
              @foreach($availableBanks as $ab)
                @php $bVal = $bankBreakdown[$ab->name] ?? 0; @endphp
                <div class="flex items-center justify-between">
                  <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span>{{ $ab->name }}:</span>
                  <span class="font-bold {{ $bVal < 0 ? 'text-primary' : 'text-espresso-deep' }}">Rp {{ number_format($bVal, 0, ',', '.') }}</span>
                </div>
              @endforeach
            @else
              <div class="flex items-center justify-between">
                <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span>Bank:</span>
                <span class="font-bold {{ ($bankBalance ?? $bcaBalance) < 0 ? 'text-primary' : 'text-espresso-deep' }}">Rp {{ number_format($bankBalance ?? $bcaBalance, 0, ',', '.') }}</span>
              </div>
            @endif
            <div class="flex items-center justify-between">
              <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Kas Tunai:</span>
              <span class="font-bold {{ $cashBalance < 0 ? 'text-primary' : 'text-espresso-deep' }}">Rp {{ number_format($cashBalance, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Total Kas:</span>
          <span class="font-bold text-espresso-deep">Rp {{ number_format($qrisBalance + ($bankBalance ?? $bcaBalance) + $cashBalance, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Filters & Transactions Table -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="p-4 border-b border-border-delicate flex flex-col sm:flex-row items-center justify-between gap-3">
      <form method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
        <select name="channel" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep font-semibold">
          <option value="semua">Semua Saluran</option>
          <option value="qris" {{ $channel === 'qris' ? 'selected' : '' }}>QRIS</option>
          <option value="transfer_bank" {{ $channel === 'transfer_bank' || $channel === 'bca' || $channel === 'bank' ? 'selected' : '' }}>Bank</option>
          <option value="cash" {{ $channel === 'cash' ? 'selected' : '' }}>Kas Tunai</option>
        </select>

        <select name="type" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep">
          <option value="semua">Semua Jenis</option>
          <option value="in" {{ $type === 'in' ? 'selected' : '' }}>Kas Masuk (+)</option>
          <option value="out" {{ $type === 'out' ? 'selected' : '' }}>Kas Keluar (-)</option>
        </select>

        <div class="flex flex-wrap items-center gap-1.5">
          <label for="financeStartDate" class="text-[11px] font-semibold text-sand-neutral pl-1">Dari:</label>
          <input id="financeStartDate" type="date" name="start_date" value="{{ $startDate }}" title="Tanggal Mulai" onchange="this.form.submit()" class="px-3 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep"/>
          <label for="financeEndDate" class="text-[11px] font-semibold text-sand-neutral px-0.5">s/d</label>
          <input id="financeEndDate" type="date" name="end_date" value="{{ $endDate }}" title="Tanggal Akhir" onchange="this.form.submit()" class="px-3 py-2 rounded-full bg-surface-cream border border-border-delicate text-xs text-espresso-deep"/>
        </div>

        @if($channel || $type || $startDate || $endDate)
          <a href="{{ route('admin.finance.index') }}" class="px-3 py-2 rounded-full bg-surface-cream text-xs text-sand-neutral">Reset</a>
        @endif
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Tanggal & Ref</th>
            <th class="py-3.5 px-4">Kategori Transaksi</th>
            <th class="py-3.5 px-4">Keterangan / Pelanggan</th>
            <th class="py-3.5 px-4">Saluran</th>
            <th class="py-3.5 px-4 text-right">Nominal</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($transactions as $trx)
            <tr class="hover:bg-surface-cream/30 transition-colors">
              <td class="py-3.5 px-4">
                <span class="font-bold text-espresso-deep">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y') }}</span>
                <span class="block text-[11px] text-sand-neutral">{{ $trx->reference_number ?: '-' }}</span>
              </td>

              <td class="py-3.5 px-4">
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $trx->type === 'in' ? 'bg-secondary-container text-secondary' : 'bg-blush-soft text-primary' }}">
                  {{ $trx->category }}
                </span>
              </td>

              <td class="py-3.5 px-4">
                <p class="font-medium text-espresso-deep">{{ $trx->description }}</p>
                @if($trx->order)
                  <a href="{{ route('admin.orders.invoice', $trx->order->id) }}" target="_blank" class="text-[11px] text-primary hover:underline">
                    Pesanan: {{ $trx->order->order_number }} ({{ $trx->order->customer_name }})
                  </a>
                @endif
              </td>

              <td class="py-3.5 px-4">
                <span class="font-bold text-xs text-espresso-deep">
                  @if($trx->payment_channel === 'transfer_bank' || $trx->payment_channel === 'bca' || $trx->payment_channel === 'bank')
                    Bank {{ $trx->bank_name ? '(' . $trx->bank_name . ')' : '' }}
                  @elseif($trx->payment_channel === 'cash')
                    Kas Tunai
                  @else
                    QRIS
                  @endif
                </span>
                @if($trx->transfer_proof)
                  <button type="button" onclick="showFinanceProofModal('{{ $trx->transfer_proof }}', '{{ $trx->category }} ({{ $trx->formatted_amount }})')" class="mt-1 flex items-center gap-1 text-[10px] text-primary font-bold hover:underline">
                    <span class="material-symbols-outlined text-[13px]">image</span>
                    <span>Bukti Foto</span>
                  </button>
                @endif
              </td>

              <td class="py-3.5 px-4 text-right font-bold text-sm {{ $trx->type === 'in' ? 'text-secondary' : 'text-primary' }}">
                {{ $trx->type === 'in' ? '+' : '-' }} {{ $trx->formatted_amount }}
              </td>

              <td class="py-3.5 px-4 text-right">
                <form action="{{ route('admin.finance.destroy', $trx->id) }}" method="POST" class="inline" data-confirm="Apakah Anda yakin ingin menghapus catatan transaksi ini? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Transaksi Kas">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary" title="Hapus Transaksi">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-14 text-center text-sand-neutral">
                <div class="flex flex-col items-center justify-center">
                  <div class="w-14 h-14 rounded-2xl bg-surface-cream text-sand-neutral flex items-center justify-center mb-3 shadow-xs border border-border-delicate">
                    <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                  </div>
                  <p class="font-serif font-bold text-espresso-deep text-base">Buku Kas Bersih & Siap Digunakan</p>
                  <p class="text-xs text-sand-neutral max-w-sm mt-1 leading-relaxed">Belum ada mutasi kas masuk atau keluar yang tercatat. Anda dapat mencatat transaksi operasional toko kapan saja.</p>
                  <button type="button" onclick="openTransactionModal()" class="mt-4 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container transition-all hover:scale-102">
                    <span class="material-symbols-outlined text-[16px]">add_circle</span>
                    <span>Catat Transaksi Perdana</span>
                  </button>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-border-delicate">
      {{ $transactions->withQueryString()->links() }}
    </div>
  </div>
</div>

<!-- RECORD TRANSACTION DRAWER (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="transactionModal" class="fixed inset-0 z-50 hidden">
  <div id="transactionModalBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeTransactionModal()"></div>
  <div id="transactionModalPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Catat Transaksi Kas</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Pembukuan mutasi kas masuk dan keluar toko.</p>
      </div>
      <button type="button" onclick="closeTransactionModal()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft flex items-center justify-center transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="financeForm" method="POST" action="{{ route('admin.finance.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- 1. Arus Kas & Saluran Pembayaran -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">account_balance_wallet</span>
            <span>1. Arus Kas & Saluran Pembayaran</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-2 gap-2">
              <label class="flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] cursor-pointer text-xs font-bold text-secondary hover:bg-[#FDF1EB] transition-colors">
                <input type="radio" name="type" id="typeIn" value="in" checked class="accent-secondary cursor-pointer"/>
                <span>Kas Masuk</span>
              </label>
              <label class="flex items-center justify-center gap-1.5 p-2.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] cursor-pointer text-xs font-bold text-primary hover:bg-[#FDF1EB] transition-colors">
                <input type="radio" name="type" id="typeOut" value="out" class="accent-primary cursor-pointer"/>
                <span>Kas Keluar</span>
              </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Tanggal Transaksi *</label>
                <input type="date" name="transaction_date" required value="{{ \Carbon\Carbon::now('Asia/Jakarta')->toDateString() }}" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Saluran Pembayaran</label>
                <select name="payment_channel" id="financeChannel" onchange="toggleFinanceBank(this.value)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="qris">QRIS</option>
                  <option value="transfer_bank">Transfer Bank</option>
                  <option value="cash">Kas Tunai</option>
                </select>
              </div>
            </div>

            <div id="financeBankContainer" class="hidden">
              <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-espresso-deep">Pilihan Bank Transfer *</label>
                <button type="button" onclick="openBankManageModal()" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-1 cursor-pointer">
                  <span class="material-symbols-outlined text-[13px]">add_circle</span>
                  <span>Tambah Bank Baru</span>
                </button>
              </div>
              <select name="bank_name" id="financeBankSelect" disabled class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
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
          </div>
        </div>

        <!-- 2. Detail Finansial & Keterangan -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>2. Detail Nominal & Keterangan</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Kategori Transaksi *</label>
                <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent">
                  <option value="" disabled selected>-- Pilih Kategori Transaksi --</option>
                  <option value="Penjualan Produk">Penjualan Produk</option>
                  <option value="Pembelian Bahan Baku">Pembelian Bahan Baku</option>
                  <option value="Operasional">Operasional</option>
                  <option value="Packaging">Packaging</option>
                  <option value="Gaji / Upah">Gaji / Upah</option>
                  <option value="Transportasi">Transportasi</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-espresso-deep mb-1">Nominal (Rp) *</label>
                <input type="number" name="amount" min="0" required placeholder="Contoh: 150000" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs font-bold text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Deskripsi / Keterangan *</label>
              <input type="text" name="description" required placeholder="Contoh: Beli pita satin blush & lem tembak" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Unggah Bukti Struk / Transfer (Opsional)</label>
              <input type="file" name="transfer_proof" accept="image/*" class="w-full px-3.5 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:bg-blush-soft file:text-primary file:font-semibold cursor-pointer"/>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeTransactionModal()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="financeForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Transaksi</span>
      </button>
    </div>
  </div>
</div>

<!-- FINANCE PROOF LIGHTBOX MODAL -->
<div id="financeProofModal" class="fixed inset-0 z-50 luxe-backdrop hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-[28px] max-w-lg w-full border border-border-delicate shadow-2xl relative overflow-hidden luxe-modal-pop">
    <div class="h-[2px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate mb-4">
        <div>
          <h3 class="font-serif text-base font-bold text-espresso-deep">Bukti Transaksi Kas</h3>
          <p id="financeProofSubtitle" class="text-xs text-sand-neutral"></p>
        </div>
        <button onclick="closeFinanceProofModal()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      <div class="w-full max-h-[70vh] overflow-auto rounded-2xl bg-surface-cream border border-border-delicate flex items-center justify-center p-2">
        <img id="financeProofImage" src="" alt="Bukti Kas" class="max-w-full max-h-full object-contain rounded-xl"/>
      </div>
    </div>
  </div>
</div>
<!-- BANK ACCOUNTS MANAGEMENT MODAL -->
<div id="bankManageModal" class="fixed inset-0 z-50 bg-espresso-deep/60 backdrop-blur-xs hidden items-center justify-center p-4">
  <div class="bg-surface-elevated rounded-3xl max-w-lg w-full border border-border-delicate shadow-2xl relative overflow-hidden luxe-modal-pop">
    <div class="h-[2.5px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 mb-4 border-b border-border-delicate">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
            <span class="material-symbols-outlined text-[20px]">account_balance</span>
          </div>
          <div>
            <h3 class="font-serif text-lg font-bold text-espresso-deep">Rekening Bank & Opsi Transfer</h3>
            <p class="text-[11px] text-sand-neutral mt-0.5">Kelola bank yang tersedia untuk pembayaran transfer toko.</p>
          </div>
        </div>
        <button type="button" onclick="closeBankManageModal()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft flex items-center justify-center transition-colors cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>

      <!-- Current Banks List -->
      <div class="space-y-3 mb-5">
        <label class="block text-xs font-semibold text-espresso-deep uppercase tracking-wider">Bank Transfer Aktif:</label>
        <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
          @forelse($availableBanks as $bank)
            <div class="p-3 rounded-2xl bg-surface-cream/60 border border-border-delicate flex items-center justify-between">
              <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-surface-elevated text-secondary flex items-center justify-center border border-border-delicate">
                  <span class="material-symbols-outlined text-[16px]">account_balance</span>
                </div>
                <div>
                  <div class="font-bold text-xs text-espresso-deep">{{ $bank->name }}</div>
                  @if($bank->account_number)
                    <div class="text-[11px] text-sand-neutral">{{ $bank->account_number }} a.n. {{ $bank->account_holder }}</div>
                  @else
                    <div class="text-[10px] text-sand-neutral italic">Rekening operasional toko</div>
                  @endif
                </div>
              </div>

              <div>
                @if(!in_array($bank->code, ['BCA', 'SEABANK']))
                  <form method="POST" action="{{ route('admin.finance.bank.destroy', $bank->id) }}" class="inline" data-confirm="Hapus opsi transfer bank {{ $bank->name }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Rekening Bank">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1 rounded-lg text-sand-neutral hover:text-primary hover:bg-blush-soft transition-colors" title="Hapus Bank">
                      <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                  </form>
                @else
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-secondary">Default</span>
                @endif
              </div>
            </div>
          @empty
            <p class="text-xs text-sand-neutral text-center py-2">Belum ada bank.</p>
          @endforelse
        </div>
      </div>

      <!-- Add New Bank Form -->
      <form method="POST" action="{{ route('admin.finance.bank.store') }}" class="p-4 rounded-2xl bg-surface-cream/50 border border-border-delicate space-y-3">
        @csrf
        <div class="flex items-center gap-1.5 text-xs font-bold text-primary">
          <span class="material-symbols-outlined text-[16px]">add_circle</span>
          <span>Tambah Bank Baru Sendiri</span>
        </div>

        <div>
          <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Bank *</label>
          <input type="text" name="name" required placeholder="Misal: Bank Mandiri / Bank BNI / Bank BRI / Bank Jago" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Nomor Rekening (Opsional)</label>
            <input type="text" name="account_number" placeholder="Contoh: 1234567890" class="w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
          </div>
          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Atas Nama (Opsional)</label>
            <input type="text" name="account_holder" placeholder="Contoh: AYE Bouquet & Gift" class="w-full px-3 py-2 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
          </div>
        </div>

        <div class="pt-2 flex justify-end">
          <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-sm hover:scale-102 transition-all cursor-pointer">
            <span class="material-symbols-outlined text-[16px]">save</span>
            <span>Simpan Bank Baru</span>
          </button>
        </div>
      </form>

      <div class="pt-4 mt-4 border-t border-border-delicate flex justify-end">
        <button type="button" onclick="closeBankManageModal()" class="px-5 py-2 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">
          Selesai & Tutup
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  function openBankManageModal() {
    document.getElementById('bankManageModal').classList.remove('hidden');
    document.getElementById('bankManageModal').classList.add('flex');
  }

  function closeBankManageModal() {
    document.getElementById('bankManageModal').classList.add('hidden');
    document.getElementById('bankManageModal').classList.remove('flex');
  }
  function openTransactionModal(type = 'in') {
    document.getElementById('financeChannel').value = 'qris';
    toggleFinanceBank('qris');
    if (type === 'out') {
      document.getElementById('typeOut').checked = true;
    } else {
      document.getElementById('typeIn').checked = true;
    }

    const drawer = document.getElementById('transactionModal');
    const backdrop = document.getElementById('transactionModalBackdrop');
    const panel = document.getElementById('transactionModalPanel');
    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeTransactionModal() {
    const drawer = document.getElementById('transactionModal');
    const backdrop = document.getElementById('transactionModalBackdrop');
    const panel = document.getElementById('transactionModalPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  function toggleFinanceBank(val) {
    const container = document.getElementById('financeBankContainer');
    const select = document.getElementById('financeBankSelect');
    if (val === 'transfer_bank' || val === 'bank') {
      container.classList.remove('hidden');
      if (select) select.disabled = false;
    } else {
      container.classList.add('hidden');
      if (select) select.disabled = true;
    }
  }

  function showFinanceProofModal(imgUrl, subtitle) {
    document.getElementById('financeProofImage').src = imgUrl;
    document.getElementById('financeProofSubtitle').textContent = subtitle;
    document.getElementById('financeProofModal').classList.remove('hidden');
    document.getElementById('financeProofModal').classList.add('flex');
  }

  function closeFinanceProofModal() {
    document.getElementById('financeProofModal').classList.add('hidden');
    document.getElementById('financeProofModal').classList.remove('flex');
  }
</script>
@endsection
