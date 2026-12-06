<?php

// Deklarasikan namespace agar controller ini dapat dipanggil sebagai App\Http\Controllers\Auth\AuthenticatedSessionController.
namespace App\Http\Controllers\Auth;

// Import base controller yang menyediakan fungsionalitas dasar untuk controller Laravel.
use App\Http\Controllers\Controller;
// Import LoginRequest untuk mengambil dan memvalidasi data autentikasi login.
use App\Http\Requests\Auth\LoginRequest;
// Import Request sebagai representasi permintaan HTTP dari pengguna.
use Illuminate\Http\Request;
// Import Auth untuk mengelola proses autentikasi dan logout pengguna.
use Illuminate\Support\Facades\Auth;
// Import Route untuk memeriksa apakah rute tertentu tersedia.
use Illuminate\Support\Facades\Route;
// Import Inertia untuk merender halaman dan melakukan redirect Inertia.
use Inertia\Inertia;
// Import tipe Response milik Inertia sebagai tipe kembalian create().
use Inertia\Response;
// Import tipe Response milik Symfony untuk mendefinisikan tipe kembalian destroy().
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

// Controller ini mengelola proses menampilkan login, melakukan login, dan logout.
class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login beserta konfigurasi yang dibutuhkan.
     */
    public function create(): Response
    {
        // Render komponen Inertia untuk halaman login.
        return Inertia::render('Auth/Login', [
            // Kirim status ketersediaan rute reset password ke halaman login.
            'canResetPassword' => Route::has('password.request'),
            // Kirim pesan status sesi, jika ada, ke halaman login.
            'status' => session('status'),
        ]);
    }

    /**
     * Tangani permintaan login yang masuk.
     */
    public function store(LoginRequest $request)
    {
        // Jalankan validasi kredensial dan autentikasi pengguna melalui LoginRequest.
        $request->authenticate();

        // Buat ulang session ID untuk mencegah serangan session fixation.
        $request->session()->regenerate();

        // Alihkan ke /posts melalui full page load agar halaman Blade dapat
        // merender ulang flag useBootstrap dan bukan sebagai navigasi SPA Inertia.
        return Inertia::location('/posts');
    }

    /**
     * Hancurkan sesi autentikasi pengguna yang sedang login.
     */
    public function destroy(Request $request): SymfonyResponse
    {
        // Logout pengguna dari guard web agar autentikasinya berakhir.
        Auth::guard('web')->logout();

        // Hapus seluruh data sesi yang masih tersimpan.
        $request->session()->invalidate();

        // Buat token CSRF baru untuk sesi berikutnya.
        $request->session()->regenerateToken();

        // Arahkan pengguna kembali ke halaman utama dengan full page load.
        return Inertia::location('/');
    }
}
