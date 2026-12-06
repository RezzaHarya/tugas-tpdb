@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-[#64748B] mb-1">Sistem</p>
        <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Manajemen akun</h1>
    </div>
    <button type="button" onclick="openAkunModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8]
                   text-white text-[13px] font-semibold transition-colors shrink-0 cursor-pointer">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah akun
    </button>
</div>

<div class="bg-white rounded-2xl border border-[#E2E8F0] mb-4 px-4 py-3">
    <form action="{{ route('akun.index') }}" method="GET"
          class="flex items-center gap-2 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-4 h-9 w-full sm:w-80
                 focus-within:bg-white focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/15 transition-colors">
        <svg class="text-[#64748B] shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau username…"
               class="bg-transparent text-[13px] text-[#475569] placeholder-[#64748B] focus:outline-none w-full">
    </form>
</div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        @if($akuns->isEmpty())
            <div class="py-16 text-center text-[13px] text-[#64748B]">{{ $q ? 'Akun tidak ditemukan.' : 'Belum ada data akun.' }}</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Nama</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Username &amp; email</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Peran</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Cabang</th>
                            <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach($akuns as $a)
                            <tr class="hover:bg-[#F8FAFC] transition-colors group">
                                <td class="px-5 py-3.5 text-[13px] font-semibold text-[#0F172A]">{{ $a->nama }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-mono text-[12px] font-bold text-[#0F172A]">{{ $a->username }}</div>
                                    <div class="text-[11px] text-[#64748B]">{{ $a->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($a->isOwner())
                                        <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold">Owner</span>
                                    @else
                                        <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-[#F8FAFC] text-[#475569] text-[11px] font-semibold">Admin</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[12px] text-[#475569]">
                                    {{ $a->cabang ? $a->cabang->nama_cabang : 'Semua cabang' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($a->isAktif())
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button type="button" onclick='editAkun(@json($a))'
                                                class="h-7 px-3 rounded-xl bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold hover:bg-[#DBEAFE] transition-colors cursor-pointer">Ubah</button>
                                        <button class="cursor-pointer" type="button" onclick="openResetModal({{ $a->id_akun }}, '{{ $a->username }}')"
                                                class="h-7 px-3 rounded-xl border border-[#CBD5E1] text-[#475569] text-[12px] font-semibold hover:bg-[#F8FAFC] transition-colors">Reset sandi</button>
                                        <button class="cursor-pointer" type="button" onclick="confirmDeleteAkun({{ $a->id_akun }}, '{{ $a->nama }}')"
                                                class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600 text-[12px] font-semibold hover:bg-rose-50 transition-colors">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 border-t border-[#E2E8F0] text-[13px]">{{ $akuns->links() }}</div>
        @endif
    </div>

    {{-- Modal Tambah / Ubah Akun --}}
    <div id="akun-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2563EB]/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
            <h3 id="akun-modal-title" class="font-bold text-[16px] text-[#0F172A] mb-5">Tambah akun petugas</h3>
            <form id="akun-form" action="{{ route('akun.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="akun-method" name="_method" value="POST">
                <div>
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Nama lengkap</label>
                    <input id="f-nama" name="nama" type="text" required
                           class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                                  focus:outline-none focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Username</label>
                        <input id="f-username" name="username" type="text" required
                               class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] font-mono text-[#0F172A]
                                      focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Email</label>
                        <input id="f-email" name="email" type="email" required
                               class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                                      focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                    </div>
                </div>
                <div id="f-password-wrap">
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Kata sandi (min. 8 karakter)</label>
                    <input id="f-password" name="password" type="password"
                           class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                                  focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Peran</label>
                        <select id="f-peran" name="peran" onchange="toggleCabangSelect()"
                                class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                                       focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                            <option value="Admin">Admin cabang</option>
                            <option value="Owner">Owner</option>
                        </select>
                    </div>
                    <div id="f-cabang-wrap">
                        <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Cabang penugasan</label>
                        <select id="f-cabang" name="id_cabang"
                                class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                                       focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                            <option value="">Pilih cabang</option>
                            @foreach($cabangs as $c)
                                <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div id="f-status-wrap" class="hidden">
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Status akun</label>
                    <select id="f-status" name="status"
                            class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                                   focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('akun-modal')"
                            class="h-9 px-4 rounded-xl border border-[#CBD5E1] text-[13px] font-semibold text-[#475569] hover:bg-[#F8FAFC] transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-9 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold
                                   transition-colors cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Reset Password --}}
    <div id="reset-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2563EB]/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
            <h3 class="font-bold text-[16px] text-[#0F172A]">Reset kata sandi</h3>
            <p class="mt-1.5 text-[13px] text-[#475569]">Atur ulang untuk akun <span id="reset-uname" class="font-mono font-bold text-[#0F172A]"></span>.</p>
            <form id="reset-form" method="POST" class="mt-5 space-y-4">
                @csrf @method('PATCH')
                <input name="password" type="password" required placeholder="Kata sandi baru (min. 8 huruf+angka)"
                       class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                              focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('reset-modal')"
                            class="h-9 px-4 rounded-xl border border-[#CBD5E1] text-[13px] font-semibold text-[#475569] hover:bg-[#F8FAFC] transition-colors cursor-pointer">Batal</button>
                    <button type="submit"
                            class="h-9 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold shadow-sm transition-colors cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2563EB]/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
            <h3 class="font-bold text-[16px] text-[#0F172A]">Hapus akun?</h3>
            <p class="mt-1.5 text-[13px] text-[#475569]">Yakin menghapus akun <span id="delete-label" class="font-semibold text-[#0F172A]"></span> secara permanen?</p>
            <form id="delete-form" method="POST" class="mt-6 flex justify-end gap-2">
                @csrf @method('DELETE')
                <button type="button" onclick="closeModal('delete-modal')"
                        class="h-9 px-4 rounded-xl border border-[#CBD5E1] text-[13px] font-semibold text-[#475569] hover:bg-[#F8FAFC] transition-colors cursor-pointer">Batal</button>
                <button type="submit"
                        class="h-9 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-semibold transition-colors cursor-pointer">Ya, hapus</button>
            </form>
        </div>
    </div>
            <h3 id="akun-modal-title" class="font-bold text-[16px] text-[#0F172A] mb-5">Tambah akun petugas</h3>

    @push('scripts')
    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
        function toggleCabangSelect() {
            const p = document.getElementById('f-peran').value;
            document.getElementById('f-cabang-wrap').style.display = p === 'Owner' ? 'none' : 'block';
        }
        function openAkunModal() {
            document.getElementById('akun-modal-title').innerText = 'Tambah akun petugas';
            document.getElementById('akun-form').action = "{{ route('akun.store') }}";
            document.getElementById('akun-method').value = 'POST';
            document.getElementById('f-nama').value = '';
            document.getElementById('f-username').value = '';
            document.getElementById('f-email').value = '';
            document.getElementById('f-password').required = true;
            document.getElementById('f-password-wrap').classList.remove('hidden');
            document.getElementById('f-status-wrap').classList.add('hidden');
            document.getElementById('f-peran').value = 'Admin';
            toggleCabangSelect();
            openModal('akun-modal');
        }
        function editAkun(a) {
            document.getElementById('akun-modal-title').innerText = 'Ubah akun petugas';
            document.getElementById('akun-form').action = `/akun/${a.id_akun}`;
            document.getElementById('akun-method').value = 'PUT';
            document.getElementById('f-nama').value = a.nama;
            document.getElementById('f-username').value = a.username;
            document.getElementById('f-email').value = a.email;
            document.getElementById('f-password').required = false;
            document.getElementById('f-password-wrap').classList.add('hidden');
            document.getElementById('f-status-wrap').classList.remove('hidden');
            document.getElementById('f-peran').value = a.peran;
            document.getElementById('f-cabang').value = a.id_cabang || '';
            document.getElementById('f-status').value = a.status;
            toggleCabangSelect();
            openModal('akun-modal');
        }
        function openResetModal(id, uname) {
            document.getElementById('reset-uname').innerText = uname;
            document.getElementById('reset-form').action = `/akun/${id}/reset-password`;
            openModal('reset-modal');
        }
        function confirmDeleteAkun(id, label) {
            document.getElementById('delete-label').innerText = label;
            document.getElementById('delete-form').action = `/akun/${id}`;
            openModal('delete-modal');
        }
    </script>
    @endpush
@endsection
