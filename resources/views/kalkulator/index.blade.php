@extends('layouts.app')
@section('title', 'Kalkulator Harga')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-[#64748B] mb-1">Estimasi harga</p>
        <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Kalkulator harga</h1>
    </div>
    <p class="text-[13px] text-[#475569] pb-0.5">Minimum 12 pcs per order</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

    {{-- Form --}}
    <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E2E8F0] px-6 py-6">
        <form action="{{ route('kalkulator.hitung') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Jumlah (pcs)</label>
                    <input name="jumlah" type="number" min="12" value="{{ old('jumlah', $input['jumlah']) }}" required
                           class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border {{ $errors->has('jumlah') ? 'border-rose-400' : 'border-[#CBD5E1]' }}
                                  text-[14px] font-mono font-bold text-[#0F172A] tabular-nums
                                  focus:outline-none focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 transition-colors">
                    @error('jumlah')<p class="mt-1 text-[12px] text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Keanggotaan</label>
                    <select name="kategori_customer"
                            class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                                   focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                        <option value="Member" {{ old('kategori_customer',$input['kategori_customer'])==='Member'?'selected':'' }}>Member (diskon otomatis)</option>
                        <option value="Non-Member" {{ old('kategori_customer',$input['kategori_customer'])==='Non-Member'?'selected':'' }}>Non-Member</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-2">Bahan kain</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($bahans as $b)
                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-colors
                            {{ (int)old('id_bahan',$input['id_bahan'])===$b->id_bahan
                                ? 'border-[#2563EB] bg-[#EFF6FF] ring-2 ring-[#2563EB]/15'
                                : 'border-[#CBD5E1] hover:border-[#94A3B8] bg-white' }}">
                            <input type="radio" name="id_bahan" value="{{ $b->id_bahan }}"
                                   class="mt-0.5 text-[#0F172A] shrink-0 accent-[#2563EB]"
                                   {{ (int)old('id_bahan',$input['id_bahan'])===$b->id_bahan?'checked':'' }}>
                            <div>
                                <div class="text-[13px] font-semibold text-[#0F172A]">{{ $b->nama_bahan }}</div>
                                <div class="text-[12px] text-[#64748B]">{{ $b->gramasi ?? '—' }}</div>
                                <div class="mt-1 font-mono text-[12px] font-bold text-[#0F172A] tabular-nums">
                                    Rp {{ number_format($b->hargaAktif->nilai_harga??32000,0,',','.') }}/pcs
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Ukuran acuan</label>
                    <select name="id_ukuran"
                            class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[13px] text-[#475569]
                                   focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                        @foreach($ukurans as $u)
                            <option value="{{ $u->id_ukuran }}" {{ (int)old('id_ukuran',$input['id_ukuran'])===$u->id_ukuran?'selected':'' }}>
                                {{ $u->nama_ukuran }}{{ $u->biaya_tambahan>0?' (+Rp '.number_format($u->biaya_tambahan,0,',','.').')':' (standar)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-[#475569] mb-1.5">Titik sablon</label>
                    <input name="titik_sablon" type="number" min="1" max="10"
                           value="{{ old('titik_sablon',$input['titik_sablon']) }}" required
                           class="w-full h-10 px-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]
                                  text-[14px] font-mono font-bold text-[#0F172A] tabular-nums
                                  focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-[#475569] mb-2">Teknik sablon</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($sablons as $s)
                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-colors
                            {{ (int)old('id_jenis_sablon',$input['id_jenis_sablon'])===$s->id_jenis_sablon
                                ? 'border-[#2563EB] bg-[#EFF6FF] ring-2 ring-[#2563EB]/15'
                                : 'border-[#CBD5E1] hover:border-[#94A3B8] bg-white' }}">
                            <input type="radio" name="id_jenis_sablon" value="{{ $s->id_jenis_sablon }}"
                                   class="mt-0.5 shrink-0 accent-[#2563EB]"
                                   {{ (int)old('id_jenis_sablon',$input['id_jenis_sablon'])===$s->id_jenis_sablon?'checked':'' }}>
                            <div>
                                <div class="text-[13px] font-semibold text-[#0F172A]">{{ $s->nama_sablon }}</div>
                                <div class="text-[12px] text-[#64748B]">{{ $s->area_cetak ?? '—' }}</div>
                                <div class="mt-1 font-mono text-[12px] font-bold text-[#0F172A] tabular-nums">
                                    Rp {{ number_format($s->tarif,0,',','.') }}/titik
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-[13px] font-semibold text-[#475569]">Margin (%)</label>
                    @if($user->isAdmin())
                        <span class="text-[12px] font-semibold text-amber-600">Terkunci 30% untuk Admin</span>
                    @else
                        <span class="text-[12px] font-semibold text-[#2563EB]">Owner: bebas atur</span>
                    @endif
                </div>
                <input name="margin_persen" type="number" min="0" max="200"
                       value="{{ $user->isAdmin()?30:old('margin_persen',$input['margin_persen']) }}"
                       {{ $user->isAdmin()?'readonly':'' }}
                       class="w-full h-10 px-3 rounded-xl border border-[#CBD5E1] text-[14px] font-mono font-bold
                              text-[#0F172A] tabular-nums focus:outline-none focus:bg-white focus:border-[#2563EB] transition-colors
                              {{ $user->isAdmin()?'bg-[#F8FAFC] text-[#64748B] cursor-not-allowed':'bg-[#F8FAFC]' }}">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="h-10 px-7 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold
                               transition-colors cursor-pointer">
                    Hitung estimasi
                </button>
            </div>
        </form>
    </div>

    {{-- Hasil --}}
    <div class="lg:col-span-5">
        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm px-6 py-6">
            <h2 class="font-bold text-[14px] text-[#0F172A] mb-5">Rincian kalkulasi</h2>

            @if($estimasi)
                <div class="space-y-2.5 text-[13px] pb-4 border-b border-[#E2E8F0]">
                    <div class="flex justify-between gap-4">
                        <span class="text-[#475569]">Bahan kaos ({{ $estimasi['qty'] }} pcs)</span>
                        <span class="font-mono font-bold text-[#0F172A] tabular-nums shrink-0">Rp {{ number_format($estimasi['total_biaya_kaos'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#475569]">Jasa sablon ({{ $estimasi['titik_sablon'] }} titik)</span>
                        <span class="font-mono font-bold text-[#0F172A] tabular-nums shrink-0">Rp {{ number_format($estimasi['total_biaya_sablon'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#475569]">Setting film &amp; afdruk</span>
                        <span class="font-mono font-bold text-[#0F172A] tabular-nums shrink-0">Rp {{ number_format($estimasi['biaya_setting_afdruk'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4 pt-2 border-t border-[#E2E8F0] font-bold">
                        <span class="text-[#0F172A]">Total HPP</span>
                        <span class="font-mono text-[#0F172A] tabular-nums shrink-0">Rp {{ number_format($estimasi['total_hpp'],0,',','.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#475569]">Margin {{ $estimasi['margin_persen'] }}%</span>
                        <span class="font-mono font-bold text-[#0F172A] tabular-nums shrink-0">+ Rp {{ number_format($estimasi['nominal_margin'],0,',','.') }}</span>
                    </div>
                    @if($estimasi['nominal_diskon'] > 0)
                        <div class="flex justify-between gap-4 text-emerald-600 font-bold">
                            <span>Diskon member {{ $estimasi['persen_diskon'] }}%</span>
                            <span class="font-mono tabular-nums shrink-0">− Rp {{ number_format($estimasi['nominal_diskon'],0,',','.') }}</span>
                        </div>
                    @endif
                </div>

                {{-- Per pcs --}}
                <div class="mt-4 flex items-center justify-between bg-[#F8FAFC] rounded-xl px-4 py-3">
                    <span class="text-[13px] text-[#475569]">Harga per pcs</span>
                    <span class="font-mono font-bold text-[15px] text-[#0F172A] tabular-nums">
                        Rp {{ number_format($estimasi['harga_per_pcs'],0,',','.') }}
                    </span>
                </div>

                {{-- Total — moment utama --}}
                <div class="mt-3 rounded-2xl bg-[#2563EB] px-5 py-5">
                    <div class="text-[12px] font-semibold text-[#f5f3ff] mb-1">Total estimasi ({{ $estimasi['qty'] }} pcs)</div>
                    <div class="font-mono font-bold text-[28px] text-white tabular-nums leading-none">
                        Rp {{ number_format($estimasi['total_estimasi'],0,',','.') }}
                    </div>
                    <div class="mt-3 font-mono text-[12px] text-[#ddd6fe] tabular-nums">
                        DP min. 50%:
                        <span class="font-bold text-white">Rp {{ number_format($estimasi['dp_minimal_50'],0,',','.') }}</span>
                    </div>
                </div>

                <a href="{{ route('pesanan.create', [
                    'id_bahan'        => $input['id_bahan'],
                    'id_ukuran'       => $input['id_ukuran'],
                    'id_jenis_sablon' => $input['id_jenis_sablon'],
                    'titik_sablon'    => $input['titik_sablon'],
                    'jumlah'          => $input['jumlah'],
                    'margin_persen'   => $estimasi['margin_persen'],
                ]) }}"
                   class="mt-4 w-full h-10 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px]
                          font-semibold flex items-center justify-center transition-colors">
                    Buat pesanan dengan nilai ini
                </a>
            @else
                <div class="py-12 text-center">
                    <div class="text-[13px] text-[#64748B]">
                        Isi spesifikasi di kiri, lalu tekan <span class="font-semibold text-[#475569]">Hitung estimasi</span>.
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
