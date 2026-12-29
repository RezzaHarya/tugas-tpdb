<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DaftarMemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\InvoiceWopController;
use App\Http\Controllers\KalkulatorHargaController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PengadaanKaosController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::post('/bahasa', function (\Illuminate\Http\Request $request) {
    $supported = array_keys(__('ui.languages'));
    $locale = $request->validate(['locale' => ['required', 'string', \Illuminate\Validation\Rule::in($supported)]])['locale'];
    $request->session()->put('locale', $locale);
    return redirect()->back();
})->name('locale.update');
Route::view('/hasil-produksi', 'galeri')->name('galeri.index');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('legal.privacy');
Route::view('/ketentuan-layanan', 'legal.terms')->name('legal.terms');

// Pendaftaran member online tanpa login (PC-003)
Route::get('/daftar-member', [DaftarMemberController::class, 'create'])->name('member.create');
Route::post('/daftar-member', [DaftarMemberController::class, 'store'])->name('member.store');
Route::get('/daftar-member/berhasil', [DaftarMemberController::class, 'berhasil'])->name('member.success');

// Autentikasi Pengguna Internal (PC-001)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirectForLogin'])->name('auth.google.redirect');
    Route::get('/lupa-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Callback OAuth Google dipakai bersama oleh login (guest) dan penautan akun (auth)
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware(['auth', 'role:Owner,Admin'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/auth/google/link', [GoogleAuthController::class, 'redirectForLink'])->name('profile.google.link');
    Route::delete('/profil/google', [ProfileController::class, 'unlinkGoogle'])->name('profile.google.unlink');

    Route::patch('/profil', [AkunController::class, 'updateProfile'])->name('profile.update');
    Route::get('/notifikasi/riwayat', [\App\Http\Controllers\NotificationHistoryController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotificationHistoryController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifikasi/{id}/baca', [\App\Http\Controllers\NotificationHistoryController::class, 'read'])->whereNumber('id')->name('notifications.read');
    Route::post('/notifikasi/{id}/buka', [\App\Http\Controllers\NotificationHistoryController::class, 'open'])->whereNumber('id')->name('notifications.open');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Portal Internal Khusus Owner (PC-001 & PC-002 Master Data)
Route::middleware(['auth', 'role:Owner'])->group(function () {
    // Kelola Akun
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
    Route::put('/akun/{id}', [AkunController::class, 'update'])->name('akun.update');
    Route::post('/akun/{id}/reset-password', [AkunController::class, 'resetPassword'])->name('akun.reset-password');
    Route::delete('/akun/{id}/google', [AkunController::class, 'unlinkGoogle'])->name('akun.google.unlink');
    Route::delete('/akun/{id}', [AkunController::class, 'destroy'])->name('akun.destroy');

    // Kelola Cabang
    Route::get('/cabang', [CabangController::class, 'index'])->name('cabang.index');
    Route::post('/cabang', [CabangController::class, 'store'])->name('cabang.store');
    Route::put('/cabang/{id}', [CabangController::class, 'update'])->name('cabang.update');
    Route::delete('/cabang/{id}', [CabangController::class, 'destroy'])->name('cabang.destroy');

    // Master Data Bahan, Ukuran, Sablon, & Potongan Member
    Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');
    Route::post('/master-data/bahan', [MasterDataController::class, 'storeBahan'])->name('master.bahan.store');
    Route::put('/master-data/bahan/{id}', [MasterDataController::class, 'updateBahan'])->name('master.bahan.update');
    Route::delete('/master-data/bahan/{id}', [MasterDataController::class, 'destroyBahan'])->name('master.bahan.destroy');
    Route::post('/master-data/ukuran', [MasterDataController::class, 'storeUkuran'])->name('master.ukuran.store');
    Route::put('/master-data/ukuran/{id}', [MasterDataController::class, 'updateUkuran'])->name('master.ukuran.update');
    Route::delete('/master-data/ukuran/{id}', [MasterDataController::class, 'destroyUkuran'])->name('master.ukuran.destroy');
    Route::post('/master-data/sablon', [MasterDataController::class, 'storeSablon'])->name('master.sablon.store');
    Route::put('/master-data/sablon/{id}', [MasterDataController::class, 'updateSablon'])->name('master.sablon.update');
    Route::delete('/master-data/sablon/{id}', [MasterDataController::class, 'destroySablon'])->name('master.sablon.destroy');
    Route::post('/master-data/potongan', [MasterDataController::class, 'storePotongan'])->name('master.potongan.store');
    Route::put('/master-data/potongan/{id}', [MasterDataController::class, 'updatePotongan'])->name('master.potongan.update');
    Route::delete('/master-data/potongan/{id}', [MasterDataController::class, 'destroyPotongan'])->name('master.potongan.destroy');
});

// Portal Internal Owner & Admin Cabang (PC-002 s.d. PC-006)
Route::middleware(['auth', 'role:Owner,Admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PC-002: Kalkulator Harga
    Route::get('/kalkulator-harga', [KalkulatorHargaController::class, 'index'])->name('kalkulator.index');
    Route::post('/kalkulator-harga/hitung', [KalkulatorHargaController::class, 'hitung'])->name('kalkulator.hitung');

    // PC-003: Customer & Pesanan
    Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
    Route::post('/customer', [CustomerController::class, 'store'])->name('customer.store');
    Route::put('/customer/{id}', [CustomerController::class, 'update'])->name('customer.update');
    Route::delete('/customer/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/buat', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::post('/pesanan/{id}/pembayaran', [PesananController::class, 'catatPembayaran'])->name('pesanan.pembayaran');
    Route::delete('/pesanan/{id}', [PesananController::class, 'destroy'])->name('pesanan.destroy');

    // PC-004: Pengadaan Kaos
    Route::get('/pengadaan-kaos', [PengadaanKaosController::class, 'index'])->name('pengadaan.index');
    Route::post('/pengadaan-kaos', [PengadaanKaosController::class, 'store'])->name('pengadaan.store');
    Route::patch('/pengadaan-kaos/{id}/status', [PengadaanKaosController::class, 'updateStatus'])->name('pengadaan.status');
    Route::delete('/pengadaan-kaos/{id}', [PengadaanKaosController::class, 'destroy'])->name('pengadaan.destroy');

    // PC-005: Invoice & Work Order Produksi (WOP)
    Route::get('/invoice', [InvoiceWopController::class, 'invoiceIndex'])->name('invoice.index');
    Route::get('/invoice/{idPesanan}/preview', [InvoiceWopController::class, 'previewInvoice'])->name('invoice.preview');
    Route::get('/invoice/{idPesanan}/pdf', [InvoiceWopController::class, 'downloadInvoicePdf'])->name('invoice.pdf');
    Route::post('/invoice/{idInvoice}/kirim', [InvoiceWopController::class, 'kirimInvoice'])->name('invoice.kirim');

    Route::get('/wop', [InvoiceWopController::class, 'wopIndex'])->name('wop.index');
    Route::get('/wop/{idPesanan}/preview', [InvoiceWopController::class, 'previewWop'])->name('wop.preview');
    Route::get('/wop/{idPesanan}/pdf', [InvoiceWopController::class, 'downloadWopPdf'])->name('wop.pdf');

    // PC-006: Laporan Keuangan & Operasional
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
});
