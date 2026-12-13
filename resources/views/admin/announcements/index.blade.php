@extends('layouts.admin')

@section('title', 'Pengumuman Toko & Status Libur - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Komunikasi Toko</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Pengumuman Toko & Status Libur</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Kelola pemberitahuan resmi dan status operasional toko yang tampil di Landing Page pengunjung.</p>
    </div>

    <div class="shrink-0 flex items-center gap-2">
      <a href="{{ route('etalase') }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep border border-border-delicate hover:bg-blush-soft text-xs font-semibold transition-all shadow-xs cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[16px] text-primary">visibility</span>
        <span>Lihat di Landing Page</span>
      </a>
      <button type="button" onclick="openAnnouncementDrawer('create')" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Buat Pengumuman Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards (Bento with Animated Shimmer Gradient Bars matching Keuangan & Kas) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Status di Landing Page -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full {{ $isHolidayActive ? 'bg-gradient-to-r from-rose-accent via-blush-medium to-primary' : 'bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep' }} animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Status di Landing Page</span>
            <div class="w-10 h-10 rounded-2xl {{ $isHolidayActive ? 'bg-blush-soft text-primary' : 'bg-secondary-container text-secondary' }} flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">{{ $isHolidayActive ? 'event_busy' : 'storefront' }}</span>
            </div>
          </div>
          <div class="text-3xl font-bold {{ $isHolidayActive ? 'text-primary' : 'text-espresso-deep' }}">
            {{ $isHolidayActive ? 'Toko Libur' : 'Buka Normal' }}
          </div>
          <p class="text-xs text-sand-neutral mt-1">
            {{ $isHolidayActive ? 'Pengunjung web melihat badge Toko Sedang Libur.' : 'Jam operasional: 08:00 - 20:00 WIB di Pati' }}
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="{{ $isHolidayActive ? 'text-primary font-bold flex items-center gap-1' : 'text-secondary font-semibold flex items-center gap-1' }}">
            <span class="w-2 h-2 rounded-full {{ $isHolidayActive ? 'bg-primary animate-ping' : 'bg-secondary' }}"></span>
            <span>{{ $isHolidayActive ? 'Mode Tutup Aktif' : 'Operasional Normal' }}</span>
          </span>
          <button type="button" onclick="openAnnouncementDrawer('create')" class="text-primary font-bold hover:underline flex items-center gap-1 group cursor-pointer">
            <span>Set Libur</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Card 2: Pengumuman Aktif (ON) -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Pengumuman Aktif</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">notifications_active</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ $activeCount }}</div>
          <p class="text-xs text-sand-neutral mt-1">Pemberitahuan aktif memicu badge merah lonceng</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Status Notifikasi:</span>
          <span class="font-bold {{ $activeCount > 0 ? 'text-secondary' : 'text-sand-neutral' }}">{{ $activeCount > 0 ? 'Tampil di Web' : 'Tidak Ada' }}</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Total Riwayat Pengumuman -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-emerald-500/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 via-teal-400 to-secondary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Riwayat</span>
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 shadow-xs border border-emerald-100">
              <span class="material-symbols-outlined text-[20px]">history_edu</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-secondary">{{ $announcements->count() }}</div>
          <p class="text-xs text-sand-neutral mt-1">Dapat diaktifkan/dinonaktifkan kapan saja</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Kontrol Sakelar:</span>
          <span class="font-bold text-secondary">1-Klik ON/OFF</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Distribusi Landing Page (Matching Saldo Tersebar) -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Distribusi Web</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">devices</span>
            </div>
          </div>
          <div class="space-y-1.5 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-accent"></span>Badge Lonceng:</span>
              <span class="font-bold text-espresso-deep">{{ $activeCount > 0 ? $activeCount . ' Aktif' : 'Normal' }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span>Banner Libur:</span>
              <span class="font-bold text-espresso-deep">{{ $isHolidayActive ? 'Tampil' : 'Sembunyi' }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sand-neutral flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Zona Waktu:</span>
              <span class="font-bold text-espresso-deep">WIB (Pati)</span>
            </div>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">Sinkronisasi:</span>
          <span class="font-bold text-espresso-deep">Otomatis Realtime</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Announcement List Table Card (Matching Keuangan & Kas) -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="p-4 border-b border-border-delicate flex flex-col sm:flex-row items-center justify-between gap-3">
      <div>
        <h3 class="font-serif text-base font-bold text-espresso-deep">Daftar Pengumuman Toko</h3>
        <p class="text-xs text-sand-neutral mt-0.5">Kelola visibilitas pengumuman di Landing Page dengan sakelar ON/OFF 1-klik.</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" onclick="openAnnouncementDrawer('create')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-xs transition-all cursor-pointer hover:scale-102">
          <span class="material-symbols-outlined text-[16px]">add</span>
          <span>Buat Pengumuman</span>
        </button>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Tipe & Judul</th>
            <th class="py-3.5 px-4">Isi Pemberitahuan</th>
            <th class="py-3.5 px-4 text-center">Sakelar Status (ON/OFF)</th>
            <th class="py-3.5 px-4">Waktu Dibuat (WIB)</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($announcements as $item)
            <tr class="hover:bg-surface-cream/50 transition-colors {{ $item->is_active ? 'bg-blush-soft/20' : '' }}">
              <!-- Tipe & Judul -->
              <td class="py-3.5 px-4">
                <div class="flex flex-col gap-1 items-start">
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold flex items-center gap-1 {{ $item->badge_class }}">
                    <span class="material-symbols-outlined text-[12px]">{{ $item->icon }}</span>
                    <span>{{ $item->type_label }}</span>
                  </span>
                  <span class="font-bold text-espresso-deep text-sm line-clamp-1">{{ $item->title }}</span>
                </div>
              </td>

              <!-- Isi Pesan -->
              <td class="py-3.5 px-4 max-w-xs">
                <p class="text-sand-neutral text-xs line-clamp-2 leading-relaxed">{{ $item->content }}</p>
              </td>

              <!-- Sakelar ON / OFF -->
              <td class="py-3.5 px-4 text-center">
                <form method="POST" action="{{ route('admin.announcements.toggle', $item->id) }}" class="inline-block">
                  @csrf
                  <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition-all shadow-xs {{ $item->is_active ? 'bg-secondary text-white hover:bg-secondary/90' : 'bg-surface-cream text-sand-neutral hover:bg-border-delicate' }}" title="Klik untuk mengubah status ON / OFF">
                    <span class="w-2 h-2 rounded-full {{ $item->is_active ? 'bg-white' : 'bg-sand-neutral' }}"></span>
                    <span>{{ $item->is_active ? 'ON (Aktif di Web)' : 'OFF (Sembunyi)' }}</span>
                  </button>
                </form>
              </td>

              <!-- Waktu Dibuat (WIB) -->
              <td class="py-3.5 px-4 whitespace-nowrap text-sand-neutral">
                <div class="font-medium text-espresso-deep">{{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                <div class="text-[11px]">{{ $item->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
              </td>

              <!-- Aksi -->
              <td class="py-3.5 px-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button" onclick="openEditModal({{ json_encode($item) }})" class="p-1.5 rounded-lg bg-surface-cream text-espresso-deep hover:bg-blush-soft hover:text-primary transition-colors cursor-pointer" title="Edit Pengumuman">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                  </button>
                  <form method="POST" action="{{ route('admin.announcements.destroy', $item->id) }}" data-confirm="Apakah Anda yakin ingin menghapus pengumuman '{{ $item->title }}'? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Pengumuman Toko" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg bg-surface-cream text-sand-neutral hover:bg-primary hover:text-white transition-colors cursor-pointer" title="Hapus Pengumuman">
                      <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-14 text-center text-sand-neutral">
                <div class="flex flex-col items-center justify-center">
                  <div class="w-14 h-14 rounded-2xl bg-surface-cream text-sand-neutral flex items-center justify-center mb-3 shadow-xs border border-border-delicate">
                    <span class="material-symbols-outlined text-2xl">campaign</span>
                  </div>
                  <p class="font-serif font-bold text-espresso-deep text-base">Belum Ada Pengumuman Toko</p>
                  <p class="text-xs text-sand-neutral max-w-sm mt-1 leading-relaxed">Buat pengumuman baru untuk menyampaikan info jam operasional khusus, libur toko, atau promo spesial kepada calon pembeli.</p>
                  <button type="button" onclick="openAnnouncementDrawer('create')" class="mt-4 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-white text-xs font-bold shadow-sm hover:bg-on-primary-container transition-all hover:scale-102 cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">add_circle</span>
                    <span>Buat Pengumuman Perdana</span>
                  </button>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- ANNOUNCEMENT DRAWER (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="announcementDrawer" class="fixed inset-0 z-50 hidden">
  <div id="announcementDrawerBackdrop" class="fixed inset-0 luxe-backdrop transition-opacity duration-500 ease-out opacity-0 cursor-pointer" onclick="closeAnnouncementDrawer()"></div>
  <div id="announcementDrawerPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden flex flex-col justify-between z-10 luxe-floating-sheet luxe-kinetic-out luxe-spring">
    
    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Glassmorphic Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 id="announcementDrawerTitle" class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Buat Pengumuman Baru</h2>
        <p id="announcementDrawerSubtitle" class="text-xs text-sand-neutral mt-0.5">Pemberitahuan resmi dan status operasional toko di Landing Page.</p>
      </div>
      <button type="button" onclick="closeAnnouncementDrawer()" class="w-8 h-8 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft flex items-center justify-center transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body with Slim Luxury Scrollbar -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="announcementDrawerForm" method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-4">
        @csrf
        <div id="announcementMethodField"></div>

        <!-- 1. Tipe Pengumuman & Status Toko -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">campaign</span>
            <span>1. Tipe Pengumuman & Status Toko</span>
          </h3>

          <div class="space-y-3">
            <div class="grid grid-cols-3 gap-2">
              <label id="typeCard_info" onclick="setAnnouncementType('info')" class="announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-secondary bg-secondary/10 cursor-pointer text-center transition-all select-none">
                <input type="radio" name="type" id="typeInfo" value="info" checked class="sr-only"/>
                <span class="material-symbols-outlined text-secondary text-[22px]">campaign</span>
                <span class="text-[11px] font-bold text-espresso-deep">Info Umum</span>
              </label>

              <label id="typeCard_promo" onclick="setAnnouncementType('promo')" class="announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-[#E3D5C9] bg-[#FCF7F0] hover:bg-[#FDF1EB] cursor-pointer text-center transition-all select-none">
                <input type="radio" name="type" id="typePromo" value="promo" class="sr-only"/>
                <span class="material-symbols-outlined text-rose-accent text-[22px]">local_offer</span>
                <span class="text-[11px] font-bold text-espresso-deep">Promo</span>
              </label>

              <label id="typeCard_libur" onclick="setAnnouncementType('libur')" class="announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-[#E3D5C9] bg-[#FCF7F0] hover:bg-[#FDF1EB] cursor-pointer text-center transition-all select-none">
                <input type="radio" name="type" id="typeLibur" value="libur" class="sr-only"/>
                <span class="material-symbols-outlined text-primary text-[22px]">storefront</span>
                <span class="text-[11px] font-bold text-espresso-deep">Toko Libur</span>
              </label>
            </div>
            <p class="text-[11px] text-sand-neutral leading-relaxed">
              Pilih <strong>Toko Libur</strong> jika toko sedang tutup sementara sehingga status di Landing Page berubah otomatis menjadi <em>Toko Sedang Libur</em>.
            </p>
          </div>
        </div>

        <!-- 2. Isi Pesan & Visibilitas Web -->
        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-3">
          <h3 class="font-serif text-xs font-bold text-espresso-deep uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>2. Detail Judul & Pesan Pemberitahuan</span>
          </h3>

          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Judul Pengumuman *</label>
              <input type="text" name="title" id="announcementTitle" required placeholder="Contoh: Info Toko Libur / Buka Spesial Sampai 21:00 WIB" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
            </div>

            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Isi Pesan Pengumuman *</label>
              <textarea name="content" id="announcementContent" rows="4" required placeholder="Tuliskan penjelasan detail kepada calon pembeli di landing page..." class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-border-delicate text-xs text-espresso-deep focus:outline-none focus:ring-2 focus:ring-rose-accent leading-relaxed"></textarea>
            </div>

            <!-- Sakelar ON / OFF -->
            <div class="p-3.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9] flex items-center justify-between">
              <div>
                <span class="text-xs font-semibold text-espresso-deep block">Tampilkan di Landing Page? (ON)</span>
                <span class="text-[10px] text-sand-neutral">Jika ON, pengunjung web akan langsung melihat notifikasi ini.</span>
              </div>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" id="announcementIsActive" value="1" checked class="sr-only peer cursor-pointer"/>
                <div class="w-11 h-6 bg-border-delicate peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-border-delicate after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary"></div>
              </label>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Glassmorphic Action Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-3.5 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-[0_-4px_16px_rgba(74,62,57,0.05)]">
      <button type="button" onclick="closeAnnouncementDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="announcementDrawerForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span id="announcementSubmitBtnText">Simpan Pengumuman</span>
      </button>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function setAnnouncementType(type) {
    const cardInfo = document.getElementById('typeCard_info');
    const cardPromo = document.getElementById('typeCard_promo');
    const cardLibur = document.getElementById('typeCard_libur');
    const radioInfo = document.getElementById('typeInfo');
    const radioPromo = document.getElementById('typePromo');
    const radioLibur = document.getElementById('typeLibur');

    // Reset all to default unselected border & bg
    [cardInfo, cardPromo, cardLibur].forEach(card => {
      card.className = 'announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-[#E3D5C9] bg-[#FCF7F0] hover:bg-[#FDF1EB] cursor-pointer text-center transition-all select-none';
    });

    if (type === 'libur') {
      radioLibur.checked = true;
      cardLibur.className = 'announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-primary bg-primary/10 cursor-pointer text-center transition-all select-none';
    } else if (type === 'promo') {
      radioPromo.checked = true;
      cardPromo.className = 'announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-rose-accent bg-rose-accent/10 cursor-pointer text-center transition-all select-none';
    } else {
      radioInfo.checked = true;
      cardInfo.className = 'announcement-type-card flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2 border-secondary bg-secondary/10 cursor-pointer text-center transition-all select-none';
    }
  }

  function openAnnouncementDrawer(mode = 'create', data = null) {
    const drawer = document.getElementById('announcementDrawer');
    const backdrop = document.getElementById('announcementDrawerBackdrop');
    const panel = document.getElementById('announcementDrawerPanel');
    const form = document.getElementById('announcementDrawerForm');
    const methodField = document.getElementById('announcementMethodField');
    const titleEl = document.getElementById('announcementDrawerTitle');
    const subtitleEl = document.getElementById('announcementDrawerSubtitle');
    const submitText = document.getElementById('announcementSubmitBtnText');

    if (mode === 'edit' && data) {
      titleEl.textContent = 'Edit Pengumuman Toko';
      subtitleEl.textContent = 'Perbarui informasi atau status operasional toko.';
      submitText.textContent = 'Simpan Perubahan';
      form.action = '/admin/pengumuman/' + data.id;
      methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
      document.getElementById('announcementTitle').value = data.title;
      document.getElementById('announcementContent').value = data.content;
      document.getElementById('announcementIsActive').checked = Boolean(data.is_active);
      setAnnouncementType(data.type || 'info');
    } else {
      titleEl.textContent = 'Buat Pengumuman Baru';
      subtitleEl.textContent = 'Pemberitahuan resmi dan status operasional toko di Landing Page.';
      submitText.textContent = 'Simpan Pengumuman';
      form.action = "{{ route('admin.announcements.store') }}";
      methodField.innerHTML = '';
      document.getElementById('announcementTitle').value = '';
      document.getElementById('announcementContent').value = '';
      document.getElementById('announcementIsActive').checked = true;
      setAnnouncementType('info');
    }

    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
  }

  function closeAnnouncementDrawer() {
    const drawer = document.getElementById('announcementDrawer');
    const backdrop = document.getElementById('announcementDrawerBackdrop');
    const panel = document.getElementById('announcementDrawerPanel');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');
    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  // Alias functions
  function openCreateModal() { openAnnouncementDrawer('create'); }
  function closeCreateModal() { closeAnnouncementDrawer(); }
  function openEditModal(item) { openAnnouncementDrawer('edit', item); }
  function closeEditModal() { closeAnnouncementDrawer(); }
</script>
@endsection
