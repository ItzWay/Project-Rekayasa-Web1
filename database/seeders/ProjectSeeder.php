<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk pengelolaan data mahasiswa, jadwal kuliah, dan nilai perkuliahan.',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project1.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading, sitemap, dan indexing pada website toko online.',
                'teknologi' => 'PHP & Google Search Console API',
                'image' => 'project2.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Sistem Kasir & Inventaris Toko',
                'description' => 'Point of Sale (POS) untuk pencatatan transaksi harian, manajemen stok barang, dan laporan penjualan.',
                'teknologi' => 'Laravel & Vue.js',
                'image' => 'project3.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Company Profile PT Jaya Abadi',
                'description' => 'Website profil perusahaan responsif yang dilengkapi dengan katalog produk dan formulir kontak.',
                'teknologi' => 'Tailwind CSS & JavaScript',
                'image' => 'project4.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Aplikasi Manajemen Tugas (Task Management)',
                'description' => 'Platform kolaborasi tim untuk pembagian tugas, tracking progress, dan sistem notifikasi deadline.',
                'teknologi' => 'React & Node.js',
                'image' => 'project5.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Sistem Informasi Hospital & Rekam Medis',
                'description' => 'Sistem digitalisasi antrean pasien, rekam medis elektronik, dan jadwal dokter rumah sakit.',
                'teknologi' => 'Laravel & Livewire',
                'image' => 'project6.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Portal Berita & Media Online',
                'description' => 'Website publikasi artikel berita dengan sistem multi-author, kategori, dan integrasi iklan.',
                'teknologi' => 'WordPress & PHP Custom',
                'image' => 'project7.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Aplikasi Rental Mobil Online',
                'description' => 'Sistem pemesanan sewa kendaraan berbasis web lengkap dengan sistem pembayaran otomatis.',
                'teknologi' => 'Laravel & Midtrans API',
                'image' => 'project8.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Dashboard Analisis Keuangan UMKM',
                'description' => 'Aplikasi visualisasi data arus kas harian, estimasi keuntungan, dan pembuatan grafik laporan.',
                'teknologi' => 'Python (Django) & Chart.js',
                'image' => 'project9.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Sistem Booking Lapangan Futsal',
                'description' => 'Aplikasi reservasi jam main futsal secara real-time dengan pemilihan modul pembayaran awal (DP).',
                'teknologi' => 'CodeIgniter & Bootstrap',
                'image' => 'project10.jpg',
                'status' => 'Selesai'
            ],
        ];
        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
