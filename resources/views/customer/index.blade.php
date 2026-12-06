@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-[#64748B] mb-1">CRM</p>
        <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Pelanggan</h1>
    </div>
    <button type="button" onclick="openCustomerModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8]
                   text-white text-[13px] font-semibold transition-colors shrink-0 cursor-pointer">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah pelanggan
    </button>
</div>

{{-- Search --}}
<div class="bg-white rounded-2xl border border-[#E2E8F0] mb-4 px-4 py-3">
    <form action="{{ route('customer.index') }}" method="GET"
          class="flex items-center gap-2 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-4 h-9 w-full sm:w-80
                 focus-within:bg-white focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/15 transition-colors">
        <svg class="text-[#64748B] shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau nomor WhatsApp…"
               class="bg-transparent text-[13px] text-[#475569] placeholder-[#64748B] focus:outline-none w-full">
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
    @if($customers->isEmpty())
        <div class="py-16 text-center text-[13px] text-[#64748B]">
            {{ $q ? 'Pelanggan tidak ditemukan.' : 'Belum ada data pelanggan.' }}
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Pelanggan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">WhatsApp &amp; email</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Alamat</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Kategori</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-[#64748B]">Order</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @foreach($customers as $c)
                        @php
                            $avColors=['#2563EB','#1D4ED8','#D99B26','#1D4ED8','#2B547E','#0891b2'];
                            $avBg=$avColors[$c->id_customer%count($avColors)];
                            $words=explode(' ',$c->nama);
                            $av=strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                        @endphp
                        <tr class="hover:bg-[#F8FAFC] transition-colors group">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[11px] font-bold
                                                flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avBg }}">{{ $av }}</div>
                                    <span class="text-[13px] font-semibold text-[#0F172A]">{{ $c->nama }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-[12px] font-semibold text-[#0F172A] tabular-nums">{{ $c->no_whatsapp }}</div>
                                <div class="text-[11px] text-[#64748B]">{{ $c->email ?? '—' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[12px] text-[#475569] max-w-xs truncate">{{ $c->alamat ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if($c->isMember())
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-[#EFF6FF] text-[#2563EB] text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-xl bg-[#2563EB]"></span>Member
                                    </span>
                                @else
                                    <span class="text-[12px] text-[#64748B]">Non-Member</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[12px] font-semibold text-[#475569] tabular-nums">
                                {{ $c->pesanan_count }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button type="button" onclick='editCustomer(@json($c))'
                                            class="h-7 px-3 rounded-xl bg-[#EFF6FF] text-[#2563EB] text-[12px] font-semibold
                                                   hover:bg-[#DBEAFE] transition-colors cursor-pointer">
                                        Ubah
                                    </button>
                                    <form action="{{ route('customer.destroy', $c->id_customer) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="h-7 px-3 rounded-xl border border-rose-200 text-rose-600
                                                       text-[12px] font-semibold hover:bg-rose-50 transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-[#E2E8F0] text-[13px]">{{ $customers->links() }}</div>
    @endif
</div>

{{-- Modal tambah/ubah --}}
<div id="customer-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-[#2563EB]/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
        <h3 id="cust-modal-title" class="font-bold text-[16px] text-[#0F172A] mb-5">Tambah pelanggan</h3>
        <form id="cust-form" action="{{ route('customer.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="cust-method" name="_method" value="POST">
            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Nama pelanggan</label>
                <input id="cu-nama" name="nama" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                              focus:outline-none focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 transition-colors">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Nomor WhatsApp</label>
                <input id="cu-wa" name="no_whatsapp" type="text" required placeholder="081234567890"
                       class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] font-mono text-[#0F172A]
                              focus:outline-none focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 transition-colors">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Email</label>
                <input id="cu-email" name="email" type="email"
                       class="w-full h-10 px-3.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                              focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Alamat</label>
                <textarea id="cu-alamat" name="alamat" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#0F172A]
                                 focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Kategori</label>
                <select id="cu-kat" name="kategori"
                        class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                               focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                    <option value="Non-Member">Non-Member</option>
                    <option value="Member">Member (diskon otomatis)</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCustomerModal()"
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

@push('scripts')
<script>
function openCustomerModal() {
    document.getElementById('cust-modal-title').innerText = 'Tambah pelanggan';
    document.getElementById('cust-form').action = "{{ route('customer.store') }}";
    document.getElementById('cust-method').value = 'POST';
    ['cu-nama','cu-wa','cu-email','cu-alamat'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('cu-kat').value = 'Non-Member';
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
function closeCustomerModal() {
    const m=document.getElementById('customer-modal'); m.classList.add('hidden'); m.classList.remove('flex');
}
function editCustomer(c) {
    document.getElementById('cust-modal-title').innerText = 'Ubah data pelanggan';
    document.getElementById('cust-form').action = `/customer/${c.id_customer}`;
    document.getElementById('cust-method').value = 'PUT';
    document.getElementById('cu-nama').value = c.nama;
    document.getElementById('cu-wa').value = c.no_whatsapp;
    document.getElementById('cu-email').value = c.email||'';
    document.getElementById('cu-alamat').value = c.alamat||'';
    document.getElementById('cu-kat').value = c.kategori;
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
</script>
@endpush
@endsection
