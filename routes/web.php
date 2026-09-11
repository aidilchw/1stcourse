    <?php

    use Illuminate\Support\Facades\Route;

    use App\Http\Controllers\UserController;
    use App\Http\Controllers\SiswaController;
    use App\Http\Controllers\PembayaranSppController;
    use App\Http\Controllers\PemasukanController;
    use App\Http\Controllers\ProfilSiswaController;
    use App\Http\Controllers\RiwayatPembayaranController;
    use App\Http\Controllers\AbsensiSiswaController;
    use App\Http\Controllers\PengeluaranController;
    use App\Http\Controllers\AbsensiController;
    use App\Http\Controllers\LaporanController;
    use App\Http\Controllers\ActivityLogController;

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    Route::get('/', function () {
        return redirect('/login');
    });

    Route::get('/login', [UserController::class, 'index'])
        ->name('login');

    Route::post('/login', [UserController::class, 'login'])
        ->name('login.process');

    Route::get('/logout', [UserController::class, 'logout'])
        ->name('logout');   

    /*
    |--------------------------------------------------------------------------
    | FITUR SISWA
    |--------------------------------------------------------------------------
    */

    Route::get('/profil-siswa', [ProfilSiswaController::class, 'index'])
        ->name('profil.siswa');

    Route::get('/profil-siswa/edit', [ProfilSiswaController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil-siswa/update', [ProfilSiswaController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil-siswa/password', [ProfilSiswaController::class, 'updatePassword'])
    ->name('profil.siswa.password');

    Route::get('/riwayat-pembayaran', [RiwayatPembayaranController::class, 'index'])
        ->name('riwayat.pembayaran');

    Route::get('/absensi-saya', [AbsensiSiswaController::class, 'index'])
        ->name('absensi.siswa');
    
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/dashboard', [UserController::class, 'dashboardAdmin'])
        ->name('admin.dashboard');

    Route::get('/pemilik/dashboard', [UserController::class, 'dashboardPemilik'])
        ->name('pemilik.dashboard');

    Route::get('/siswa/dashboard', [UserController::class, 'dashboardSiswa'])
        ->name('siswa.dashboard');

    /*
    |--------------------------------------------------------------------------
    | SISWA
    |--------------------------------------------------------------------------
    */
    Route::resource('siswa', SiswaController::class);

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN SPP
    |--------------------------------------------------------------------------
    */
    Route::resource('pembayaran', PembayaranSppController::class);

    /*
    |--------------------------------------------------------------------------
    | PEMASUKAN
    |--------------------------------------------------------------------------
    */
    Route::resource('pemasukan', PemasukanController::class);

    /*
    |--------------------------------------------------------------------------
    | PENGELUARAN
    |--------------------------------------------------------------------------
    */
    Route::resource('pengeluaran', PengeluaranController::class);

    /*
    |--------------------------------------------------------------------------
    | ABSENSI
    |--------------------------------------------------------------------------
    */
    Route::resource('absensi', AbsensiController::class);

    Route::get(
    '/laporan/absensi/export-excel',
    [LaporanController::class, 'exportAbsensi']
)->name('laporan.absensi.excel');

Route::get(
    '/laporan/absensi/pdf',
    [LaporanController::class, 'pdfAbsensi']
)->name('laporan.absensi.pdf');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */
    Route::get('/laporan/siswa', [LaporanController::class, 'siswa'])
        ->name('laporan.siswa');

    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])
        ->name('laporan.pembayaran');

    Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan'])
        ->name('laporan.keuangan');

    Route::get('/laporan/absensi', [LaporanController::class, 'absensi'])
        ->name('laporan.absensi');

    Route::get(
        '/laporan/siswa/export-excel',
        [LaporanController::class, 'exportSiswa']
    )->name('laporan.siswa.excel');
    Route::get(
        '/laporan/siswa/pdf',
        [LaporanController::class, 'pdfSiswa']
    )->name('laporan.siswa.pdf');

    Route::get(
        '/laporan/pembayaran/export-excel',
        [LaporanController::class, 'exportPembayaran']
    )->name('laporan.pembayaran.excel');

    Route::get(
        '/laporan/pembayaran/pdf',
        [LaporanController::class, 'pdfPembayaran']
    )->name('laporan.pembayaran.pdf');

    Route::get(
        '/laporan/keuangan/export-excel',
        [LaporanController::class, 'exportKeuangan']
    )->name('laporan.keuangan.excel');

    Route::get(
        '/laporan/pemasukan/export-excel',
        [LaporanController::class, 'exportPemasukan']
    )->name('laporan.pemasukan.excel');

    Route::get(
        '/laporan/pengeluaran/export-excel',
        [LaporanController::class, 'exportPengeluaran']
    )->name('laporan.pengeluaran.excel');

    Route::get(
        '/laporan/keuangan/pdf',
        [LaporanController::class, 'pdfKeuangan']
    )->name('laporan.keuangan.pdf');

    /*
    |--------------------------------------------------------------------------
    | SISWA
    |--------------------------------------------------------------------------
    */
    Route::get('/profil/password', [ProfilSiswaController::class, 'editPassword'])
        ->name('profil.password.edit');

    Route::put('/profil/password', [ProfilSiswaController::class, 'updatePassword'])
        ->name('profil.password');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/profil',
        [UserController::class, 'profilAdmin']
    )->name('admin.profil');

    Route::get(
        '/admin/password',
        [UserController::class, 'editPasswordAdmin']
    )->name('admin.password.edit');

    Route::put(
        '/admin/password',
        [UserController::class, 'updatePasswordAdmin']
    )->name('admin.password.update');


    /*
    |--------------------------------------------------------------------------
    | PEMILIK
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/pemilik/profil',
        [UserController::class, 'profilPemilik']
    )->name('pemilik.profil');

    Route::get(
        '/pemilik/password',
        [UserController::class, 'editPasswordPemilik']
    )->name('pemilik.password.edit');

    Route::put(
        '/pemilik/password',
        [UserController::class, 'updatePasswordPemilik']
    )->name('pemilik.password.update');

    /*
|--------------------------------------------------------------------------
| ACTIVITY LOG
|--------------------------------------------------------------------------
*/
Route::get(
    '/activity-log',
    [ActivityLogController::class, 'index']
)->name('activity-log.index');

/* PRINT */
Route::get(
    '/pembayaran/{id}/struk',
    [PembayaranSppController::class, 'struk']
)->name('pembayaran.struk');