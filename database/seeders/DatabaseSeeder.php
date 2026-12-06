<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'Andi Saputra', 'email' => 'andi@example.com'],
            ['name' => 'Bunga Lestari', 'email' => 'bunga@example.com'],
            ['name' => 'Citra Dewi', 'email' => 'citra@example.com'],
            ['name' => 'Dimas Prayoga', 'email' => 'dimas@example.com'],
            ['name' => 'Eka Wulandari', 'email' => 'eka@example.com'],
            ['name' => 'Fajar Ramadhan', 'email' => 'fajar@example.com'],
        ])->map(fn (array $user) => User::firstOrCreate(
            ['email' => $user['email']],
            [
                'name' => $user['name'],
                'password' => Hash::make('password'),
            ]
        ));

        $admin = User::firstOrCreate(
            ['email' => 'admin@laravel-inertia.test'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
            ]
        );

        $titles = [
            'Panduan Lengkap CRUD Laravel dengan Inertia.js dan Vue 3',
            'Memahami Component-Based Architecture di Vue 3',
            'Eloquent ORM: Memahami hasMany dan belongsTo',
            'Setup Vite untuk Project Laravel Modern',
            'State Management di Inertia: Kapan Pakai Props, Kapan Pakai Store',
            'Validasi Form Otomatis dengan Form Requests Laravel',
            'Membangun Layout Responsif dengan Tailwind CSS',
            'Deploy Aplikasi Laravel ke Shared Hosting dan VPS',
            'Tips Optimasi Query Database untuk Aplikasi Skala Besar',
            'Mengenal Middleware Autentikasi di Laravel 12',
            'Server-Driven UI: Membangun Halaman Dinamis dengan Inertia',
            'Debugging Aplikasi Inertia: Strategi dan Tools yang Efektif',
            'Routing Laravel: Dari Web Routes sampai Resource Controller',
            'Menyusun Struktur Folder Frontend yang Mudah Dirawat',
            'Autentikasi Siap Pakai dengan Laravel Breeze',
            'Best Practice Menangani Flash Message di Inertia.js',
            'Migrasi Database Laravel untuk Tim yang Bekerja Paralel',
            'Mengoptimalkan Performa Build Vite di Project Besar',
        ];

        foreach ($titles as $index => $title) {
            Post::firstOrCreate(
                ['title' => $title],
                [
                    'content' => $this->postContent($title),
                    'created_at' => now()->subDays(count($titles) - $index)->subMinutes(rand(0, 1400)),
                    'updated_at' => now()->subDays(max(0, count($titles) - $index - 2)),
                ]
            );
        }

        $this->command?->info('Seeder selesai. Akun demo: admin@laravel-inertia.test / password');
    }

    private function postContent(string $title): string
    {
        $intro = "Dalam artikel ini kita akan membahas {$title}. "
            .'Pendekatan yang dipakai adalah praktik nyata yang biasa kita temui di project produksi, '
            .'bukan sekadar teori, supaya kamu bisa langsung menerapkannya.';

        $body = collect([
            'Kami mulai dengan memahami alur kerja framework: bagaimana request masuk, diproses oleh route dan controller, '
            .'lalu dikirim ke komponen frontend melalui Inertia. Dengan memahami alur ini, kamu tidak lagi menebak-nebak '
            .'ketika menemukan error yang tampak membingungkan.',
            'Selanjutnya kita menyusun struktur data di sisi backend. Model, migration, dan factory dibuat rapi agar pengembangan '
            .'fitur baru tidak merusak fitur lama. Seeder dipakai untuk mengisi data uji yang realistis sehingga halaman tampil '
            .'layaknya kondisi asli.',
            'Di sisi frontend, komponen Vue dipecah menjadi bagian kecil yang mudah dipakai ulang: layout, navbar, form, dan tabel. '
            .'Data props dari controller membuat tampilan selalu sinkron dengan kondisi database tanpa perlu sinkronisasi manual.',
            'Terakhir, kita melakukan pengetesan menyeluruh: memastikan setiap halaman dapat diakses sesuai hak aksesnya, form '
            .'memvalidasi input dengan benar, dan halaman tetap tampil wajar ketika data masih kosong.',
        ])->implode("\n\n");

        $closing = "Kesimpulannya, {$title} bukan hal yang sulit jika kerjanya terstruktur. "
            .'Kuncinya: pahami alur data, jaga struktur folder tetap konsisten, dan uji setiap perubahan sekecil apa pun.';

        return $intro."\n\n".$body."\n\n".$closing;
    }
}
