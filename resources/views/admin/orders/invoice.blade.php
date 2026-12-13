<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Invoice {{ $order->order_number }} - AYE Bouquet & Gift Pati</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}"/>
  <link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}"/>
  
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>

  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* ========================================================
       UNIVERSAL ZERO-I-BEAM CURSOR & SELECTION LOCK
       ======================================================== */
    *, *::before, *::after {
      cursor: default;
      user-select: none !important;
      -webkit-user-select: none !important;
      -moz-user-select: none !important;
      -ms-user-select: none !important;
      -webkit-user-drag: none !important;
    }

    a, a *, button, button * {
      cursor: pointer !important;
    }

    @media print {
      body { background: #fff !important; }
      .no-print { display: none !important; }
      .print-box { border: none !important; box-shadow: none !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
    }
  </style>
</head>
<body class="bg-[#FCFBF7] font-['Plus_Jakarta_Sans',sans-serif] text-[#251912] p-4 sm:p-8 min-h-screen flex flex-col items-center">

  <!-- Print Button Bar -->
  <div class="no-print max-w-2xl w-full mb-6 flex items-center justify-between">
    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-full bg-white text-xs font-semibold shadow-sm hover:bg-gray-50 border border-gray-200">
      ← Kembali ke Antrean
    </a>
    <button onclick="window.print()" class="px-6 py-2 rounded-full bg-[#944745] text-white text-xs font-bold hover:bg-[#662423] shadow-md transition-all flex items-center gap-1.5">
      <span>Cetak Nota / Struk Buket</span>
    </button>
  </div>

  <!-- Main Invoice Sheet -->
  <div class="print-box max-w-2xl w-full bg-white rounded-3xl p-8 sm:p-10 border border-[#EFE9DE] shadow-xl">
    <!-- Header with Logo & Toko Details -->
    <div class="flex items-center justify-between pb-6 border-b border-[#EFE9DE]">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo.jpg') }}" alt="AYE Bouquet Logo" class="w-16 h-16 rounded-full object-contain p-0.5 bg-white ring-2 ring-[#FCEEE9] shadow-sm" onerror="this.onerror=null;this.src='{{ asset('images/logo.jpg') }}';"/>
        <div>
          <h1 class="font-['Playfair_Display',serif] text-xl font-bold text-[#4A3E39]">AYE Bouquet & Gift</h1>
          <p class="text-xs text-[#8C7A70]">Artisanal Bouquet, Hampers & Gift Pati</p>
          <p class="text-[11px] text-[#8C7A70]">Ds. Sukoharjo Ngulaan, Wedarijaksa, Pati • WA: +62 898-8049-690</p>
        </div>
      </div>
      <div class="text-right">
        <span class="text-xs font-bold text-[#944745] px-3 py-1 bg-[#FCEEE9] rounded-full inline-block mb-1">
          {{ $order->order_number }}
        </span>
        <p class="text-xs text-[#8C7A70]">Tanggal: {{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') : date('d/m/Y') }}</p>
      </div>
    </div>

    <!-- Customer & Delivery Info -->
    <div class="grid grid-cols-2 gap-6 py-6 border-b border-[#EFE9DE] text-xs">
      <div>
        <span class="uppercase tracking-wider font-bold text-[#8C7A70] text-[10px]">Data Pelanggan:</span>
        <p class="font-bold text-sm text-[#4A3E39] mt-0.5">{{ $order->customer_name }}</p>
        <p class="text-[#8C7A70]">{{ $order->customer_phone }}</p>
        @if($order->customer_address)
          <p class="text-[#8C7A70] mt-1">{{ $order->customer_address }}</p>
        @endif
      </div>
      <div class="text-right">
        <span class="uppercase tracking-wider font-bold text-[#8C7A70] text-[10px]">Jadwal Penyerahan:</span>
        <p class="font-bold text-sm text-[#4A3E39] mt-0.5">{{ \Carbon\Carbon::parse($order->pickup_or_delivery_date)->translatedFormat('l, d F Y') }}</p>
        <p class="text-[#8C7A70]">Jam: {{ ($order->pickup_time && strtolower(trim($order->pickup_time)) !== 'fleksibel') ? (str_contains(strtoupper($order->pickup_time), 'WIB') ? $order->pickup_time : $order->pickup_time . ' WIB') : 'Fleksibel' }}</p>
        <p class="font-medium text-[#4d644c] mt-1">Ambil Langsung di Toko (Pati)</p>
      </div>
    </div>

    <!-- Items Table -->
    <div class="py-6 border-b border-[#EFE9DE]">
      <table class="w-full text-left text-xs">
        <thead>
          <tr class="text-[#8C7A70] border-b border-[#EFE9DE] font-semibold uppercase text-[10px]">
            <th class="py-2">Item Rangkaian Buket</th>
            <th class="py-2 text-center">Qty</th>
            <th class="py-2 text-right">Harga</th>
            <th class="py-2 text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#EFE9DE]/60">
          @foreach($order->items as $item)
            <tr>
              <td class="py-3">
                <span class="font-bold text-[#4A3E39]">{{ $item->product_name }}</span>
                @if($item->variation_notes)
                  <p class="text-[11px] text-[#8C7A70]">{{ $item->variation_notes }}</p>
                @endif
              </td>
              <td class="py-3 text-center font-medium">{{ $item->quantity }}</td>
              <td class="py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
              <td class="py-3 text-right font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Totals & Payment Summary -->
    <div class="py-6 border-b border-[#EFE9DE] flex justify-between items-start text-xs">
      <div class="max-w-xs">
        @if($order->greeting_card)
          <div class="p-3 bg-[#FCFBF7] rounded-2xl border border-[#EFE9DE] mb-2">
            <span class="text-[10px] uppercase font-bold text-[#8C7A70] block">Kartu Ucapan:</span>
            <p class="italic text-[#4A3E39] mt-0.5">"{{ $order->greeting_card }}"</p>
          </div>
        @endif
        @if($order->notes)
          <p class="text-[11px] text-[#8C7A70]">Catatan: {{ $order->notes }}</p>
        @endif
      </div>

      <div class="w-64 space-y-2">
        <div class="flex justify-between">
          <span class="text-[#8C7A70]">Total Tagihan:</span>
          <span class="font-bold text-sm text-[#4A3E39]">{{ $order->formatted_total }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-[#8C7A70]">Pembayaran DP / Awal:</span>
          <span class="font-semibold text-[#4d644c]">{{ $order->formatted_dp }}</span>
        </div>
        <div class="flex justify-between pt-2 border-t border-[#EFE9DE]">
          <span class="font-bold text-[#4A3E39]">Sisa Pelunasan:</span>
          <span class="font-bold text-sm text-[#944745]">{{ $order->formatted_remaining }}</span>
        </div>
        <div class="pt-1 text-right">
          <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $order->payment_status === 'lunas' ? 'bg-[#cfeacb] text-[#536a51]' : 'bg-[#FCEEE9] text-[#944745]' }}">
            {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
          </span>
        </div>
      </div>
    </div>

    <!-- Footer Signatures -->
    <div class="pt-8 flex justify-between items-end text-xs text-[#8C7A70]">
      <div class="text-center w-36">
        <p class="mb-14">Pelanggan,</p>
        <p class="font-bold text-[#4A3E39] border-t border-[#8C7A70] pt-1">{{ $order->customer_name }}</p>
      </div>

      <div class="text-center w-48">
        <p class="mb-14">Toko AYE Bouquet Pati,</p>
        <p class="font-bold text-[#4A3E39] border-t border-[#8C7A70] pt-1">Ananda Yosy Dea Kartika</p>
      </div>
    </div>
  </div>

</body>
</html>
