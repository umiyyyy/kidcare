<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiziController extends Controller
{
    // Semua menu gizi anak, ID disesuaikan dengan Blade
    private $menus = [
        1 => [
            'judul' => 'Omelet Sayur Mini',
            'kategori' => 'Camilan Sehat',
            'usia' => '9–11 Bulan',
            'gambar' => 'omeletsayur.png',
            'gizi' => [
                ['label' => 'Energi', 'value' => '100–120 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '6–7 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '7 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                '2 butir telur ayam',
                '2 sdm wortel cincang halus (kukus dulu)',
                '2 sdm bayam cincang halus',
                '2 sdm susu full cream cair',
                '2 sdm keju parut',
                '½ sdt minyak zaitun atau mentega'
            ],
            'cara' => [
                'Kocok telur hingga berbusa sedikit.',
                'Masukkan wortel, bayam, keju, dan susu. Aduk rata.',
                'Oles wajan dengan minyak zaitun, gunakan api kecil.',
                'Tuang 1 sdm adonan, bentuk kecil seperti pancake mini.',
                'Masak hingga kecokelatan, balik, dan masak sisi lainnya.',
                'Dinginkan sebentar lalu potong kecil sesuai usia anak.'
            ]
        ],

        2 => [
            'judul' => 'Bubur Ayam Halus',
            'kategori' => 'Makanan Pokok',
            'usia' => '6–8 Bulan',
            'gambar' => 'buburayamhalus.png',
            'gizi' => [
                ['label' => 'Energi', 'value' => '90–110 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '5–6 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '4 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                '2 sdm beras halus',
                '25 ml kaldu ayam',
                '1 sdm wortel kukus',
                '1 sdm daging ayam cincang',
                '½ sdt minyak zaitun'
            ],
            'cara' => [
                'Masak beras dengan kaldu hingga lembut.',
                'Tambahkan wortel dan ayam.',
                'Tambahkan minyak zaitun, aduk, dan sajikan hangat.'
            ]
        ],

        3 => [
            'judul' => 'Rolade Ayam Sayur',
            'kategori' => 'Lauk',
            'usia' => '12+ Bulan',
            'gambar' => 'roladeayamsayur1.jpg',
            'gizi' => [
                ['label' => 'Energi', 'value' => '150–180 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '8–10 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '6 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                '100 gr ayam cincang',
                '50 gr wortel parut',
                '1 sdm tepung roti',
                '½ sdt minyak zaitun'
            ],
            'cara' => [
                'Campur ayam, wortel, tepung roti.',
                'Bentuk rolade, kukus hingga matang.',
                'Potong sesuai usia anak.'
            ]
        ],

        8 => [
            'judul' => 'Bubur Labu Bayi',
            'kategori' => 'Makanan Pokok',
            'usia' => '6–8 Bulan',
            'gambar' => 'buburlabubayi.png',
            'gizi' => [
                ['label' => 'Energi', 'value' => '100 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '3 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '2 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                'Bubur labu',
                'Air matang secukupnya'
            ],
            'cara' => [
                'Rebus labu hingga lembut.',
                'Haluskan dengan air matang.',
                'Sajikan hangat sesuai usia anak.'
            ]
        ],

        9 => [
            'judul' => 'Bubur Beras Merah',
            'kategori' => 'Makanan Pokok',
            'usia' => '6–8 Bulan',
            'gambar' => 'buburberasmerah.png',
            'gizi' => [
                ['label' => 'Energi', 'value' => '110 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '4 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '2 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                'Beras merah',
                'Air matang secukupnya'
            ],
            'cara' => [
                'Masak beras merah hingga lembut.',
                'Sajikan hangat sesuai usia anak.'
            ]
        ],

        10 => [
            'judul' => 'Puding Roti Bayi',
            'kategori' => 'Camilan Sehat',
            'usia' => '9–11 Bulan',
            'gambar' => 'https://www.masakapahariini.com/wp-content/uploads/2021/05/puding-roklet-bayi.jpg',
            'gizi' => [
                ['label' => 'Energi', 'value' => '90 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '2 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '1 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                'Roti tawar',
                'Susu',
                'Pisang matang'
            ],
            'cara' => [
                'Campur semua bahan.',
                'Kukus hingga puding set.',
                'Sajikan hangat.'
            ]
        ],

        11 => [
            'judul' => 'Nasi Ayam Bumbu',
            'kategori' => 'Lauk',
            'usia' => '12+ Bulan',
            'gambar' => 'https://www.masakapahariini.com/wp-content/uploads/2022/02/nasi-ayam-bumbu.jpg',
            'gizi' => [
                ['label' => 'Energi', 'value' => '200 kkal', 'emoji' => '⚡'],
                ['label' => 'Protein', 'value' => '8 gram', 'emoji' => '💧'],
                ['label' => 'Lemak Sehat', 'value' => '5 gram', 'emoji' => '❤️']
            ],
            'bahan' => [
                'Nasi',
                'Ayam',
                'Bumbu rempah'
            ],
            'cara' => [
                'Masak ayam dengan bumbu rempah.',
                'Sajikan dengan nasi hangat.'
            ]
        ],
        12 => [
    'judul' => 'Sup Sayur Bening',
    'kategori' => 'Makanan Pokok',
    'usia' => '12+ Bulan',
    'gambar' => 'sup_bening_sayur.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '80–100 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '3–4 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '2 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '100 gr wortel, potong dadu kecil',
        '50 gr labu, potong dadu kecil',
        '50 gr buncis, potong kecil',
        '500 ml air kaldu atau air matang',
        '½ sdt minyak zaitun',
        'Sejumput garam dan merica (opsional)'
    ],
    'cara' => [
        'Rebus semua sayur dengan air kaldu hingga empuk.',
        'Tambahkan minyak zaitun, aduk rata.',
        'Dinginkan sebentar sebelum disajikan sesuai usia anak.'
    ]
],

13 => [
    'judul' => 'Puding Buah Segar',
    'kategori' => 'Camilan Sehat',
    'usia' => '12+ Bulan',
    'gambar' => 'puding_buah_segar.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '90–110 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '1–2 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '1 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '100 gr buah segar (misal mangga, pepaya, atau pisang)',
        '100 ml air matang atau jus buah alami',
        '1 sdm agar-agar bubuk tanpa rasa',
        '1 sdt madu (opsional, jika anak > 1 tahun)'
    ],
    'cara' => [
        'Campur agar-agar dengan air dan masak hingga mendidih sesuai petunjuk kemasan.',
        'Haluskan buah dan campur dengan agar-agar hangat.',
        'Tuang ke cetakan, dinginkan hingga mengeras.',
        'Sajikan dingin sesuai usia anak.'
    ]
],
14 => [
    'judul' => 'Bolu Kukus Susu',
    'kategori' => 'Camilan Sehat',
    'usia' => '12+ Bulan',
    'gambar' => 'bolu_kukus_susu.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '120–150 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '3–4 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '4 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '3 butir telur',
        '100 gr gula pasir',
        '100 gr tepung terigu',
        '50 ml susu cair',
        '½ sdt vanili'
    ],
    'cara' => [
        'Kocok telur dan gula hingga mengembang.',
        'Masukkan tepung terigu dan vanili, aduk rata.',
        'Tambahkan susu cair, aduk perlahan.',
        'Tuang ke loyang, kukus 20–25 menit hingga matang.',
        'Dinginkan sebentar sebelum disajikan.'
    ]
],

15 => [
    'judul' => 'Puding Roti Marie',
    'kategori' => 'Camilan Sehat',
    'usia' => '12+ Bulan',
    'gambar' => 'pudding_roti_marie.jpg',
    'gizi' => [
        ['label' => 'Energi', 'value' => '100–130 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '2–3 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '2 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '5 lembar roti Marie',
        '200 ml susu cair',
        '1 sdm gula pasir',
        '1 sdt agar-agar bubuk',
        '1 sdt vanili'
    ],
    'cara' => [
        'Campur susu, gula, agar-agar, dan vanili, masak hingga mendidih.',
        'Celupkan roti Marie ke susu hangat, susun di cetakan.',
        'Tuang sisa susu agar-agar di atas roti.',
        'Dinginkan hingga puding set, sajikan.'
    ]
],

16 => [
    'judul' => 'Kue Talam Ubi',
    'kategori' => 'Camilan Sehat',
    'usia' => '12+ Bulan',
    'gambar' => 'kue_talam_ubi.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '130–160 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '2 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '3 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '200 gr ubi kukus, haluskan',
        '100 ml santan cair',
        '50 gr tepung tapioka',
        '½ sdt garam',
        '1 sdm gula pasir (opsional)'
    ],
    'cara' => [
        'Campur ubi halus, tepung tapioka, santan, gula, dan garam hingga rata.',
        'Tuang ke loyang, kukus 25–30 menit hingga matang.',
        'Dinginkan sebelum dipotong dan disajikan.'
    ]
],
17 => [
    'judul' => 'Bola-Bola Nasi Ayam Wortel',
    'kategori' => 'Camilan / Lauk',
    'usia' => '9–11 Bulan',
    'gambar' => 'bola_nasi_ayam_wortel.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '150–180 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '6–8 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '4–5 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '100 gr nasi matang',
        '50 gr ayam cincang',
        '2 sdm wortel kukus parut',
        '½ sdt minyak zaitun'
    ],
    'cara' => [
        'Campur semua bahan hingga rata.',
        'Bentuk bola-bola kecil sesuai genggaman anak.',
        'Kukus 10–15 menit hingga matang.',
        'Dinginkan sebentar, sajikan.'
    ]
],

18 => [
    'judul' => 'Stik Rol Kentang Daun Kelor Lele',
    'kategori' => 'Camilan / Lauk',
    'usia' => '9–11 Bulan',
    'gambar' => 'stik_kelor_lele.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '140–170 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '5–7 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '3–4 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '100 gr kentang kukus, haluskan',
        '1 sdm daun kelor cincang',
        '50 gr ikan lele kukus, suwir halus',
        '½ sdt minyak zaitun'
    ],
    'cara' => [
        'Campur semua bahan hingga rata.',
        'Bentuk stik atau gulungan kecil sesuai genggaman anak.',
        'Kukus 10–15 menit hingga matang.',
        'Dinginkan sebentar, sajikan.'
    ]
],

19 => [
    'judul' => 'Bola-Bola Nasi Ikan',
    'kategori' => 'Camilan / Lauk',
    'usia' => '9–11 Bulan',
    'gambar' => 'bola_nasi_ikan.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '140–170 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '5–7 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '3–4 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '100 gr nasi matang',
        '50 gr ikan kukus, suwir halus',
        '2 sdm sayuran kukus cincang (wortel, buncis, labu)',
        '½ sdt minyak zaitun'
    ],
    'cara' => [
        'Campur nasi, ikan, dan sayuran hingga rata.',
        'Bentuk bola-bola kecil.',
        'Kukus 10 menit hingga matang.',
        'Dinginkan sebelum disajikan.'
    ]
],
20 => [
    'judul' => 'Bubur Jagung Manis',
    'kategori' => 'Makanan Pokok',
    'usia' => '6–8 Bulan',
    'gambar' => 'bubur_jagung.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '100 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '2–3 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '1–2 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '2 sdm jagung manis pipil, kukus',
        '100 ml air matang',
        '½ sdt minyak zaitun'
    ],
    'cara' => [
        'Haluskan jagung dengan air matang hingga lembut.',
        'Tambahkan minyak zaitun, aduk rata.',
        'Sajikan hangat sesuai usia anak.'
    ]
],

21 => [
    'judul' => 'Bubur Labu Kuning Apel',
    'kategori' => 'Makanan Pokok',
    'usia' => '6–8 Bulan',
    'gambar' => 'bubur_labu_apel.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '90–110 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '1–2 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '1 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '50 gr labu kuning kukus',
        '1 buah apel kecil, kukus dan buang kulit',
        '50 ml air matang'
    ],
    'cara' => [
        'Haluskan labu dan apel bersama air matang hingga lembut.',
        'Sajikan hangat sesuai usia anak.'
    ]
],

22 => [
    'judul' => 'Bubur Wortel Kentang',
    'kategori' => 'Makanan Pokok',
    'usia' => '6–8 Bulan',
    'gambar' => 'bubur_wortel_kentang.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '95–115 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '2 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '1–2 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '25 gr kentang kukus',
        '25 gr wortel kukus',
        '50 ml air matang',
        '½ sdt minyak zaitun'
    ],
    'cara' => [
        'Haluskan kentang dan wortel dengan air matang hingga lembut.',
        'Tambahkan minyak zaitun, aduk rata.',
        'Sajikan hangat sesuai usia anak.'
    ]
],
23 => [
    'judul' => 'Bubur Kacang Hijau',
    'kategori' => 'Makanan Pokok',
    'usia' => '6–8 Bulan',
    'gambar' => 'bubur_kacang_hijau.png',
    'gizi' => [
        ['label' => 'Energi', 'value' => '100–120 kkal', 'emoji' => '⚡'],
        ['label' => 'Protein', 'value' => '3–4 gram', 'emoji' => '💧'],
        ['label' => 'Lemak Sehat', 'value' => '1–2 gram', 'emoji' => '❤️']
    ],
    'bahan' => [
        '2 sdm kacang hijau, rendam 2–3 jam dan kukus hingga lunak',
        '100 ml air matang atau ASI/susu formula',
        '½ sdt minyak zaitun atau margarin bayi'
    ],
    'cara' => [
        'Haluskan kacang hijau yang sudah dikukus dengan air matang hingga menjadi bubur lembut.',
        'Tambahkan minyak zaitun, aduk rata.',
        'Sajikan hangat sesuai usia anak.'
    ]
],


    ];

    // Halaman list/menu
    public function index()
    {
        $menus = $this->menus;
        return view('gizi.index', compact('menus'));
    }

    // Halaman detail menu
    public function show($id)
    {
        $id = (int)$id; // cast ke integer agar sesuai key array
        if (!isset($this->menus[$id])) {
            abort(404, 'Menu tidak ditemukan.');
        }

        $menu = $this->menus[$id];
        return view('gizi.show', compact('menu'));
    }
}
