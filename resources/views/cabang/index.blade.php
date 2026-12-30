@extends('layouts.app')
@section('title', 'Cabang Workshop')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Sistem</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Cabang workshop</h1>
    </div>
    <button type="button" onclick="openCabangModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-accent-600 hover:bg-accent-700
                   text-white text-[13px] font-semibold shadow-md shadow-accent-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah cabang
    </button>
</div>

<section class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 p-4" aria-labelledby="map-heading">
    <h2 id="map-heading" class="text-lg font-bold text-gray-900">Peta cabang</h2>
    <p class="text-sm text-gray-500 mb-3">Pilih satu lokasi publik untuk memusatkan peta. Alamat dan tautan Google Maps mengikuti data landing page.</p>
    @php($selectedPublicBranch = $publicBranches[0] ?? null)
    @if($selectedPublicBranch)
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,1fr)] gap-4">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                <iframe id="public-branch-map"
                        class="block w-full border-0"
                        style="height:340px"
                        title="Peta {{ $selectedPublicBranch['name'] }}"
                        src="https://maps.google.com/maps?q={{ urlencode($selectedPublicBranch['query']) }}&t=&z=16&ie=UTF8&iwloc=&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
            </div>
            <div class="flex min-h-[340px] flex-col rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="mb-3">
                    <p id="public-branch-name" class="font-bold text-gray-900">{{ $selectedPublicBranch['name'] }}</p>
                    <p id="public-branch-area" class="mt-1 text-sm font-semibold text-accent-700">{{ $selectedPublicBranch['area'] }}</p>
                    <p id="public-branch-address" class="mt-2 text-sm leading-relaxed text-gray-600">{{ $selectedPublicBranch['address'] }}</p>
                    <a id="public-branch-link" href="{{ $selectedPublicBranch['maps'] }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-accent-700 hover:underline">
                        Buka di Google Maps <span aria-hidden="true">↗</span>
                    </a>
                </div>
                <p class="mb-2 mt-1 text-xs font-semibold uppercase tracking-wide text-gray-400">Lokasi dari landing page</p>
                <div class="grid gap-2 overflow-y-auto pr-1" style="max-height:170px">
                    @foreach($publicBranches as $index => $branch)
                        <button type="button"
                                data-public-branch="{{ $index }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                class="rounded-lg border px-3 py-2 text-left text-xs transition-colors {{ $index === 0 ? 'border-accent-500 bg-accent-50 text-accent-800' : 'border-gray-200 bg-white text-gray-700 hover:border-accent-300' }}">
                            <span class="block font-semibold">{{ $branch['name'] }}</span>
                            <span class="mt-0.5 block text-gray-500">{{ $branch['area'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <p class="text-xs text-gray-500 mt-2">Peta memerlukan koneksi internet. Pin berasal dari pencarian alamat Google Maps; gunakan tombol untuk membuka lokasi atau petunjuk arah.</p>
</section>

<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 px-4 py-3 animate-slide-up">
    <form action="{{ route('cabang.index') }}" method="GET"
          class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9 w-full sm:w-72
                 focus-within:bg-white focus-within:border-accent-600 focus-within:ring-2 focus-within:ring-accent-500/15 transition-all">
        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama cabang…"
               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
    </form>
</div>

<div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-1">
    @if($cabangs->isEmpty())
        <div class="py-16 text-center text-[13px] text-gray-400">
            {{ $q ? 'Cabang tidak ditemukan.' : 'Belum ada data cabang.' }}
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nama cabang</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Alamat workshop</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">No. telepon</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Statistik</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($cabangs as $c)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $c->nama_cabang }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500 max-w-xs">{{ $c->alamat }}</td>
                            <td class="px-5 py-3.5 font-mono text-[12px] font-semibold text-gray-700 tabular-nums">{{ $c->no_telp }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500">
                                <span class="font-semibold text-gray-900">{{ $c->akun_count }}</span> staf ·
                                <span class="font-semibold text-gray-900">{{ $c->pesanan_count }}</span> pesanan
                            </td>
                            <td class="px-5 py-3.5">
                                @if($c->status_aktif)
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="editCabangById({{ $c->id_cabang }})"
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <button type="button" data-name="{{ $c->nama_cabang }}" onclick="confirmDeleteCabang({{ $c->id_cabang }}, this.dataset.name)"
                                            class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">{{ $cabangs->links() }}</div>
    @endif
</div>

{{-- Modal Tambah/Ubah --}}
<div id="cabang-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 id="cabang-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah cabang workshop</h3>
        <form id="cabang-form" action="{{ route('cabang.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="cabang-method" name="_method" value="POST">
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nama cabang</label>
                <input id="c-nama" name="nama_cabang" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 focus:ring-2 focus:ring-accent-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Alamat lengkap</label>
                <textarea id="c-alamat" name="alamat" rows="3" required
                          class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                 focus:outline-none focus:bg-white focus:border-accent-600 transition-all resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">No. telepon</label>
                <input id="c-telp" name="no_telp" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-700 mb-1">Titik lokasi cabang</p>
                <p class="text-xs text-gray-500 mb-2">Klik peta untuk memasang pin atau geser pin yang sudah ada.</p>
                <div id="branch-picker" class="rounded-xl border border-gray-200" style="height:220px; isolation:isolate" aria-label="Pilih titik lokasi cabang"></div>
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <label class="text-xs text-gray-600">Latitude
                        <input id="c-latitude" name="latitude" type="number" step="any" min="-90" max="90" class="w-full border border-gray-200 rounded-lg p-2 text-sm">
                    </label>
                    <label class="text-xs text-gray-600">Longitude
                        <input id="c-longitude" name="longitude" type="number" step="any" min="-180" max="180" class="w-full border border-gray-200 rounded-lg p-2 text-sm">
                    </label>
                </div>
                <button type="button" onclick="clearBranchPin()" class="text-xs text-accent-700 mt-2">Hapus pin</button>
                <a id="branch-address-link" href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer" class="block text-xs text-accent-700 mt-2">Cari alamat di Google Maps ↗</a>
            </div>
            <div>
                <input type="hidden" name="status_aktif" value="0">
                <label class="inline-flex items-center gap-2 text-[13px] font-semibold text-gray-700 cursor-pointer">
                    <input id="c-status-aktif" name="status_aktif" type="checkbox" value="1" class="w-4 h-4 rounded border-gray-300 text-[#e5253b] focus:ring-[#e5253b]">
                    Cabang aktif (dapat dipilih saat membuat pesanan &amp; akun)
                </label>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('cabang-modal')"
                        class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit"
                        class="h-9 px-5 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-sm shadow-accent-500/20 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Hapus --}}
<div id="delete-cabang-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 class="font-bold text-[16px] text-gray-900">Hapus cabang?</h3>
        <p class="mt-1.5 text-[13px] text-gray-500">Yakin menghapus cabang <span id="del-cabang-label" class="font-semibold text-gray-900"></span>?</p>
        <form id="del-cabang-form" method="POST" class="mt-6 flex justify-end gap-2">
            @csrf @method('DELETE')
            <button type="button" onclick="closeModal('delete-cabang-modal')"
                    class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
            <button type="submit"
                    class="h-9 px-4 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-semibold transition-all">Ya, hapus</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const branchLocations = window.branchLocations = @json($mapBranches);
    const publicBranchLocations = @json($publicBranches);
    document.querySelectorAll('[data-public-branch]').forEach((button) => {
        button.addEventListener('click', () => {
            const branch = publicBranchLocations[Number(button.dataset.publicBranch)];
            if (!branch) return;
            document.querySelectorAll('[data-public-branch]').forEach((item) => {
                const active = item === button;
                item.setAttribute('aria-pressed', active ? 'true' : 'false');
                item.classList.toggle('border-accent-500', active);
                item.classList.toggle('bg-accent-50', active);
                item.classList.toggle('text-accent-800', active);
                item.classList.toggle('border-gray-200', !active);
                item.classList.toggle('bg-white', !active);
                item.classList.toggle('text-gray-700', !active);
            });
            document.getElementById('public-branch-map').src = `https://maps.google.com/maps?q=${encodeURIComponent(branch.query)}&t=&z=16&ie=UTF8&iwloc=&output=embed`;
            document.getElementById('public-branch-map').title = `Peta ${branch.name}`;
            document.getElementById('public-branch-name').textContent = branch.name;
            document.getElementById('public-branch-area').textContent = branch.area;
            document.getElementById('public-branch-address').textContent = branch.address;
            document.getElementById('public-branch-link').href = branch.maps;
        });
    });
    function editCabangById(id) {
        const branch = branchLocations.find(c => Number(c.id_cabang) === Number(id));
        if (branch) editCabang(branch);
    }
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
    function openCabangModal() {
        document.getElementById('cabang-modal-title').innerText = 'Tambah cabang workshop';
        document.getElementById('cabang-form').action = "{{ route('cabang.store') }}";
        document.getElementById('cabang-method').value = 'POST';
        document.getElementById('c-nama').value = '';
        document.getElementById('c-alamat').value = '';
        document.getElementById('c-telp').value = '';
        document.getElementById('c-status-aktif').checked = true;
        openModal('cabang-modal');
        window.branchMap?.openPicker(null, null);
    }
    function editCabang(c) {
        document.getElementById('cabang-modal-title').innerText = 'Ubah cabang workshop';
        document.getElementById('cabang-form').action = `/cabang/${c.id_cabang}`;
        document.getElementById('cabang-method').value = 'PUT';
        document.getElementById('c-nama').value = c.nama_cabang;
        document.getElementById('c-alamat').value = c.alamat;
        document.getElementById('c-telp').value = c.no_telp;
        document.getElementById('c-status-aktif').checked = !!c.status_aktif;
        openModal('cabang-modal');
        window.branchMap?.openPicker(c.latitude, c.longitude);
    }
    function clearBranchPin() { window.branchMap?.clearPin(); }
    function confirmDeleteCabang(id, label) {
        document.getElementById('del-cabang-label').innerText = label;
        document.getElementById('del-cabang-form').action = `/cabang/${id}`;
        openModal('delete-cabang-modal');
    }
</script>
@endpush
@endsection
