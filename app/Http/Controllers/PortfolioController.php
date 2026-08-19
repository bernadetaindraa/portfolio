<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    private function getProjects()
    {
        return [

            [
                'title' => 'Website Kalurahan Hargobinangun',
                'category' => 'Pengembangan Web',
                'period' => '2026',
                'description' => 'Website kalurahan yang didesain ulang dengan fokus pada peningkatan kemudahan penggunaan dan pelayanan administrasi publik.',
                'image' => 'hargobinangun.jpg',
                'technologies' => ['Laravel', 'PHP', 'Bootstrap', 'MySQL', 'JavaScript'],
                'github' => 'https://github.com/bernadetaindraa/backend-silakal.git',
                'demo' => 'https://hargobinangunkabsleman.com/',
            ],

            [
                'title' => 'SINKAL',
                'category' => 'Pengembangan Web',
                'period' => '2025 – 2026',
                'description' => 'Sistem informasi kalurahan yang mendukung pengelolaan data dan pelayanan publik.',
                'image' => 'sinkal.jpg',
                'technologies' => ['Laravel', 'PHP', 'MySQL'],
                'github' => null,
                'demo' => 'https://sinkal.jogjaprov.go.id/',
            ],

            [
                'title' => 'Beehive Drones',
                'category' => 'Pengembangan Web',
                'period' => '2025 – 2026',
                'description' => 'Proyek pengembangan dan pemeliharaan website untuk mendukung kebutuhan informasi dan layanan perusahaan.',
                'image' => 'beehive.jpg',
                'technologies' => ['Pengembangan Web'],
                'github' => 'https://github.com/bernadetaindraa/admin-beehive-backend.git',
                'demo' => 'https://beehivedrones.com/',
            ],

            [
                'title' => 'Lumbung Muncul',
                'category' => 'Pengembangan Web',
                'period' => '2025 – 2026',
                'description' => 'Proyek pengembangan dan pemeliharaan website untuk mendukung kebutuhan pengelolaan dan penyampaian informasi.',
                'image' => 'lumbung-muncul.jpg',
                'technologies' => ['Pengembangan Web'],
                'github' => 'https://github.com/bernadetaindraa/admin-lumbung-frontend.git',
                'demo' => 'https://lumbungmuncul.com/',
            ],

            [
                'title' => 'Website Reusemart',
                'category' => 'Pengembangan Perangkat Lunak',
                'period' => 'Februari – Juni 2025',
                'description' => 'Aplikasi berbasis web yang dikembangkan sebagai bagian dari proyek pengembangan perangkat lunak.',
                'image' => 'projects.jpg',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'JavaScript'],
                'github' => 'https://github.com/ssshinsky/Reusemart.git',
                'demo' => 'https://store6.reuse-mart.com/',
            ],

            [
                'title' => 'Reusemart Mobile',
                'category' => 'Pengembangan Perangkat Lunak',
                'period' => 'Februari – Juni 2025',
                'description' => 'Aplikasi mobile yang dikembangkan sebagai aplikasi pendamping untuk platform Reusemart.',
                'image' => 'projects.jpg',
                'technologies' => ['Pengembangan Aplikasi Mobile'],
                'github' => 'https://github.com/ssshinsky/Reusemart_Mobile',
                'demo' => 'https://bit.ly/reusemartapk',
            ],

            [
                'title' => 'Carave',
                'category' => 'Pemrograman Web',
                'period' => 'September 2024 – Januari 2025',
                'description' => 'Aplikasi penyewaan mobil berbasis web yang dikembangkan sebagai bagian dari proyek pemrograman web.',
                'image' => 'projects.jpg',
                'technologies' => ['Laravel', 'PHP', 'MySQL'],
                'github' => 'https://github.com/AgusFebrianto/PW_E_6_Laravel',
                'demo' => null,
            ],

            [
                'title' => 'Atma Salon',
                'category' => 'Pemrograman Berbasis Platform',
                'period' => 'September 2024 – Januari 2025',
                'description' => 'Aplikasi reservasi salon yang dikembangkan sebagai bagian dari proyek pemrograman berbasis platform.',
                'image' => 'projects.jpg',
                'technologies' => ['Pengembangan Aplikasi'],
                'github' => 'https://github.com/TesyaKell/3_A_Salon',
                'demo' => null,
            ],

        ];
    }


    public function index()
    {
        $projects = $this->getProjects();

        return view('home', compact('projects'));
    }


    public function projects()
    {
        $projects = $this->getProjects();

        return view('projects', compact('projects'));
    }
}