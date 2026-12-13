@extends('layouts.admin')

@section('title', 'Manajemen Tag Produk - AYE Bouquet & Gift Pati')

@section('content')
<div class="px-4 sm:px-8 py-6 max-w-7xl mx-auto w-full space-y-6">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="max-w-2xl">
      <div class="flex items-center gap-1.5 text-xs text-sand-neutral uppercase tracking-wider mb-1 font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-espresso-deep">Dashboard</a>
        <span>/</span>
        <span class="text-primary">Tag Produk</span>
      </div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-deep">Manajemen Tag & Momen Produk</h1>
      <p class="text-xs text-sand-neutral mt-0.5">Kelola label tag momen (Wisuda, Ulang Tahun, Valentine, dll) untuk mempermudah pencarian dan integrasi rekomendasi AI.</p>
    </div>

    <div class="flex items-center gap-3 shrink-0">
      <a href="{{ route('rekomendasi.ai') }}" target="_blank" class="px-4 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors border border-border-delicate flex items-center gap-1.5 whitespace-nowrap shrink-0">
        <span class="material-symbols-outlined text-[16px]">auto_awesome</span>
        <span>Tes Rekomendasi AI</span>
      </a>
      <button type="button" onclick="openCreateTagDrawer()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container transition-all shadow-md shrink-0 whitespace-nowrap cursor-pointer hover:scale-102">
        <span class="material-symbols-outlined text-[18px] shrink-0">add_circle</span>
        <span>Tambah Tag Baru</span>
      </button>
    </div>
  </div>

  <!-- KPI Overview 4 Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Tag -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-rose-accent/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-rose-accent via-blush-medium to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Total Tag Momen</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">sell</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">{{ count($tags) }} <span class="text-xs font-normal text-sand-neutral">Tag</span></div>
          <p class="text-xs text-sand-neutral mt-1">Label aktif untuk pencarian katalog</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <button type="button" onclick="openCreateTagDrawer()" class="text-primary font-semibold hover:underline flex items-center gap-1 group">
            <span>Tambah Tag Baru</span>
            <span class="material-symbols-outlined text-[13px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </button>
          <span class="text-sand-neutral text-[11px]">Katalog Momen</span>
        </div>
      </div>
    </div>

    <!-- Card 2: Rekomendasi AI Multiple Selection -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-secondary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-secondary via-emerald-400 to-sage-deep animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Multiple Selection AI</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">checklist</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Multi <span class="text-xs font-normal text-secondary">Pilihan</span></div>
          <p class="text-xs text-sand-neutral mt-1">Pembeli dapat memilih lebih dari 1 tag</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('rekomendasi.ai') }}" target="_blank" class="text-secondary font-semibold hover:underline flex items-center gap-1">
            <span>Lihat Tampilan AI</span>
            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Interaktif</span>
        </div>
      </div>
    </div>

    <!-- Card 3: Integrasi Produk -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-primary/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-primary via-rose-accent to-primary animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Integrasi Produk</span>
            <div class="w-10 h-10 rounded-2xl bg-blush-soft text-primary flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">hub</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">Otomatis <span class="text-xs font-normal text-primary">Tersambung</span></div>
          <p class="text-xs text-sand-neutral mt-1">Sinkron ke form tambah/edit produk</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <a href="{{ route('admin.products.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1">
            <span>Katalog Produk</span>
            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
          </a>
          <span class="text-sand-neutral text-[11px]">Sinkron</span>
        </div>
      </div>
    </div>

    <!-- Card 4: Kemudahan Penggunaan -->
    <div class="bg-surface-elevated rounded-3xl border border-border-delicate hover:border-amber-400/50 shadow-sm luxe-card overflow-hidden flex flex-col justify-between">
      <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-600 animate-shimmer-bar"></div>
      <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs uppercase tracking-wider text-sand-neutral font-semibold">Alur Praktis</span>
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
              <span class="material-symbols-outlined text-[20px]">tune</span>
            </div>
          </div>
          <div class="text-3xl font-bold text-espresso-deep">1 Klik <span class="text-xs font-normal text-amber-800">Filter</span></div>
          <p class="text-xs text-sand-neutral mt-1">Langsung filter buket sesuai kebutuhan</p>
        </div>
        <div class="mt-4 pt-3 border-t border-border-delicate flex items-center justify-between text-xs">
          <span class="text-sand-neutral">AYE Bouquet</span>
          <span class="font-bold text-espresso-deep">Pati Florist</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="bg-surface-elevated rounded-3xl border border-border-delicate shadow-sm overflow-hidden scroll-reveal">
    <div class="p-5 border-b border-border-delicate flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-[20px]">label</span>
        <h2 class="font-serif text-lg font-bold text-espresso-deep">Daftar Tag Produk & Momen</h2>
      </div>
      <span class="text-xs text-sand-neutral">Total {{ count($tags) }} Tag Terdaftar</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-surface-cream text-sand-neutral font-semibold uppercase tracking-wider border-b border-border-delicate">
            <th class="py-3.5 px-4">Nama Tag</th>
            <th class="py-3.5 px-4">Slug</th>
            <th class="py-3.5 px-4 text-center">Preview Badge</th>
            <th class="py-3.5 px-4 text-center">Produk Terkait</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border-delicate">
          @forelse($tags as $tag)
            <tr class="hover:bg-surface-cream/40 transition-colors">
              <td class="py-3.5 px-4">
                <div class="font-bold text-espresso-deep text-sm flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px]" style="color: {{ $tag->color }}">{{ $tag->icon ?: 'label' }}</span>
                  <span>{{ $tag->name }}</span>
                </div>
              </td>

              <td class="py-3.5 px-4 text-sand-neutral">
                {{ $tag->slug }}
              </td>

              <td class="py-3.5 px-4 text-center">
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-white text-[11px] font-bold shadow-2xs" style="background-color: {{ $tag->color ?: '#88393e' }}">
                  <span class="material-symbols-outlined text-[13px]">{{ $tag->icon ?: 'sell' }}</span>
                  <span>{{ $tag->name }}</span>
                </span>
              </td>

              <td class="py-3.5 px-4 text-center">
                <span class="px-2.5 py-0.5 rounded-full bg-surface-cream text-espresso-deep font-bold text-xs">
                  {{ $tag->products_count }} Buket
                </span>
              </td>

              <td class="py-3.5 px-4 text-right">
                <div class="flex items-center justify-end gap-1.5">
                  <button type="button" onclick="openEditTagModal({{ json_encode($tag) }})" class="p-1.5 rounded-lg bg-surface-cream hover:bg-surface-cream/80 text-espresso-deep transition-colors" title="Edit Tag">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                  </button>
                  <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" class="inline" data-confirm="Hapus tag '{{ $tag->name }}'? Produk dengan tag ini tidak akan terhapus." data-confirm-title="Hapus Tag Momen">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg bg-surface-cream hover:bg-blush-soft text-primary transition-colors" title="Hapus Tag">
                      <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center text-sand-neutral">
                <span class="material-symbols-outlined text-4xl text-sand-neutral/60 mb-2 block">sell</span>
                <p class="font-bold text-espresso-deep">Belum Ada Tag Terdaftar</p>
                <p class="text-xs text-sand-neutral mt-0.5">Tambahkan tag untuk memudahkan filter produk dan rekomendasi AI.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- CREATE TAG DRAWER (BESPOKE FLOATING ATELIER SHEET & 3D KINETIC POP) -->
<div id="createTagDrawer" class="fixed inset-0 z-50 hidden">
  <div id="createTagBackdrop" onclick="closeCreateTagDrawer()" class="fixed inset-0 luxe-backdrop opacity-0 transition-opacity duration-500 ease-out cursor-pointer"></div>
  <div id="createTagPanel" class="fixed top-0 bottom-0 right-0 sm:top-3 sm:bottom-3 sm:right-3 w-full sm:max-w-md bg-surface-elevated sm:rounded-[32px] overflow-hidden luxe-floating-sheet luxe-kinetic-out luxe-spring flex flex-col justify-between z-10">

    <!-- Top Shimmer Gold Beam -->
    <div class="h-[2.5px] w-full shimmer-gold-beam shrink-0"></div>

    <!-- Sticky Header -->
    <div class="sticky top-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-b border-border-delicate flex items-center justify-between shadow-2xs">
      <div>
        <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Tambah Tag Baru</h2>
        <p class="text-xs text-sand-neutral mt-0.5">Tambahkan label momen atau tema untuk buket toko.</p>
      </div>
      <button type="button" onclick="closeCreateTagDrawer()" class="w-8 h-8 rounded-full bg-surface-cream flex items-center justify-center text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft transition-colors cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Scrollable Body -->
    <div class="flex-1 overflow-y-auto px-6 sm:px-8 py-5 luxe-scrollbar">
      <form id="createTagForm" method="POST" action="{{ route('admin.tags.store') }}" class="space-y-4">
        @csrf

        <div class="bg-surface-cream/50 rounded-2xl p-4 sm:p-5 border border-border-delicate space-y-4">
          <h3 class="font-serif text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 text-primary">
            <span class="material-symbols-outlined text-[16px]">sell</span>
            <span>1. Detail Tag &amp; Tema Buket</span>
          </h3>

          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Tag *</label>
            <input type="text" name="name" id="newTagName" required placeholder="Contoh: Buket Wisuda, Valentine, Sempro..." class="w-full px-3.5 py-2.5 rounded-xl border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent transition-all"/>
            <p class="text-[11px] text-sand-neutral mt-1">Cukup isi nama tag, slug dan warna akan otomatis diatur secara elegan.</p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Pilihan Warna Badge</label>
              <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9]">
                <input type="color" name="color" value="#88393e" class="w-8 h-8 p-0.5 rounded-lg border border-border-delicate bg-transparent cursor-pointer shrink-0"/>
                <span class="text-xs text-espresso-deep/80 font-medium font-sans">Palette</span>
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Ikon</label>
              <input type="text" name="icon" value="sell" placeholder="Contoh: sell, school, favorite" class="w-full px-3.5 py-2.5 rounded-xl border border-border-delicate text-xs text-espresso-deep"/>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Sticky Footer -->
    <div class="sticky bottom-0 z-20 px-6 sm:px-8 py-4 bg-surface-elevated/95 backdrop-blur-md border-t border-border-delicate flex items-center justify-end gap-3 shadow-2xs">
      <button type="button" onclick="closeCreateTagDrawer()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
      <button type="submit" form="createTagForm" class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[16px]">check_circle</span>
        <span>Simpan Tag</span>
      </button>
    </div>
  </div>
</div>

<!-- EDIT TAG MODAL WITH POP-UP SCALE ANIMATION -->
<div id="editTagModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
  <div id="editTagBackdrop" onclick="closeEditTagModal()" class="fixed inset-0 luxe-backdrop opacity-0 transition-opacity duration-400 ease-out cursor-pointer"></div>
  <div id="editTagPanel" class="luxe-modal-pop bg-surface-elevated rounded-3xl max-w-md w-full overflow-hidden border border-border-delicate shadow-2xl relative z-10 transform scale-95 opacity-0 transition-all duration-400 ease-out">
    <div class="h-[2.5px] w-full shimmer-gold-beam"></div>
    <div class="p-6">
      <div class="flex items-center justify-between pb-3 border-b border-border-delicate mb-4">
        <h3 class="font-serif text-lg font-bold text-espresso-deep">Edit Tag Produk</h3>
        <button type="button" onclick="closeEditTagModal()" class="w-7 h-7 rounded-full bg-surface-cream text-sand-neutral hover:text-espresso-deep hover:bg-blush-soft flex items-center justify-center transition-colors cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>

      <form id="editTagForm" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-surface-cream/50 rounded-2xl p-4 border border-border-delicate space-y-4">
          <div>
            <label class="block text-xs font-semibold text-espresso-deep mb-1">Nama Tag *</label>
            <input type="text" id="editTagName" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-border-delicate text-xs text-espresso-deep font-semibold focus:outline-none focus:ring-2 focus:ring-rose-accent"/>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Warna Badge</label>
              <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-[#FCF7F0] border border-[#E3D5C9]">
                <input type="color" id="editTagColor" name="color" class="w-8 h-8 p-0.5 rounded-lg border border-border-delicate bg-transparent cursor-pointer shrink-0"/>
                <span class="text-xs text-espresso-deep/80 font-medium font-sans">Palette</span>
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-espresso-deep mb-1">Ikon</label>
              <input type="text" id="editTagIcon" name="icon" class="w-full px-3.5 py-2.5 rounded-xl border border-border-delicate text-xs text-espresso-deep"/>
            </div>
          </div>
        </div>

        <div class="pt-4 border-t border-border-delicate flex items-center justify-end gap-3">
          <button type="button" onclick="closeEditTagModal()" class="px-5 py-2.5 rounded-full bg-surface-cream text-espresso-deep text-xs font-semibold hover:bg-blush-soft transition-colors cursor-pointer">Batal</button>
          <button type="submit" class="px-6 py-2.5 rounded-full bg-primary text-white text-xs font-bold hover:bg-on-primary-container shadow-md hover:scale-102 transition-all cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function openCreateTagDrawer() {
    const drawer = document.getElementById('createTagDrawer');
    const backdrop = document.getElementById('createTagBackdrop');
    const panel = document.getElementById('createTagPanel');

    drawer.classList.remove('hidden');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('luxe-kinetic-out');
      panel.classList.add('luxe-kinetic-in');
    });
    setTimeout(() => {
      document.getElementById('newTagName').focus();
    }, 200);
  }

  function closeCreateTagDrawer() {
    const drawer = document.getElementById('createTagDrawer');
    const backdrop = document.getElementById('createTagBackdrop');
    const panel = document.getElementById('createTagPanel');

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('luxe-kinetic-in');
    panel.classList.add('luxe-kinetic-out');

    setTimeout(() => {
      drawer.classList.add('hidden');
    }, 520);
  }

  function openEditTagModal(tag) {
    const modal = document.getElementById('editTagModal');
    const backdrop = document.getElementById('editTagBackdrop');
    const panel = document.getElementById('editTagPanel');
    const form = document.getElementById('editTagForm');

    form.action = `/admin/tags/${tag.id}`;
    document.getElementById('editTagName').value = tag.name;
    document.getElementById('editTagColor').value = tag.color || '#88393e';
    document.getElementById('editTagIcon').value = tag.icon || 'sell';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    requestAnimationFrame(() => {
      backdrop.classList.remove('opacity-0');
      backdrop.classList.add('opacity-100');
      panel.classList.remove('scale-95', 'opacity-0');
      panel.classList.add('scale-100', 'opacity-100');
    });
  }

  function closeEditTagModal() {
    const modal = document.getElementById('editTagModal');
    const backdrop = document.getElementById('editTagBackdrop');
    const panel = document.getElementById('editTagPanel');

    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');

    setTimeout(() => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }, 400);
  }
</script>
@endsection
