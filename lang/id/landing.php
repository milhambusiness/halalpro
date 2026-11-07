<?php

declare(strict_types=1);

return [
    'meta' => [
        'title' => 'PT. Halal Pro Indonesia — Pendampingan Sertifikasi Halal Reguler & Self Declare',
        'description' => 'Fasilitasi dan pendampingan pengurusan sertifikasi halal jalur Reguler maupun Self Declare mulai dari analisis awal, penyusunan dokumen SJPH, pendaftaran SIHALAL, hingga pengawalan sidang fatwa.',
        'og_title' => 'PT. Halal Pro Indonesia — Fasilitasi Sertifikasi Halal',
        'og_description' => 'Profesional dalam pendampingan. Berintegritas dalam pelayanan. Konsultasi jalur sertifikasi halal Reguler & Self Declare bersama konsultan pendamping.',
    ],

    'disclaimer' => 'Kami penyedia jasa pendampingan swasta, bukan instansi pemerintah dan bukan penerbit sertifikat halal.',

    'nav' => [
        'services' => 'Layanan',
        'services_subtitle' => 'Pendampingan sertifikasi halal & legalitas usaha',
        'workflow' => 'Alur',
        'advantages' => 'Keunggulan',
        'about' => 'Tentang',
        'faq' => 'FAQ',
        'cta_wa' => 'Chat WhatsApp',
        'cta_wa_mobile' => 'WhatsApp',
        'menu_open' => 'Buka menu navigasi',
        'menu_close' => 'Tutup menu navigasi',
        'mega_halal_heading' => 'Pendampingan Sertifikasi Halal',
        'mega_other_heading' => 'Layanan Legalitas Pendukung',
        'mega_cta_label' => 'Belum tahu jalur yang tepat?',
        'mega_cta_action' => 'Cek jalur sertifikasi saya',
    ],

    'hero' => [
        'eyebrow' => 'FASILITASI SERTIFIKASI HALAL',
        'title' => 'Reguler & Self Declare, didampingi dari awal.',
        'subtitle' => 'Profesional dalam pendampingan. Berintegritas dalam pelayanan. Kami membantu pelaku usaha menyiapkan dokumen, audit, hingga proses sertifikat.',
        'cta_primary' => 'Konsultasi via WhatsApp',
        'cta_secondary' => 'Cek jalur saya',
    ],

    'schemes' => [
        'self_declare' => [
            'badge' => 'JALUR 1',
            'title' => 'Self Declare',
            'summary' => 'Untuk usaha mikro dan kecil dengan bahan dan proses sederhana, tanpa audit LPH.',
            'mobile_summary' => 'Usaha mikro dan kecil, proses sederhana.',
            'icon' => 'storefront',
            'criteria_label' => 'Kriteria utama jalur Self Declare:',
            'criteria' => [
                'Pelaku Usaha Mikro dan Kecil (UMK) dengan NIB aktif.',
                'Bahan baku sudah dipastikan kehalalannya dan tidak berisiko kritis.',
                'Proses produksi sederhana, manual/semi-otomatis, dan terverifikasi P3H.',
            ],
            'cta' => 'Tanya jalur Self Declare',
        ],
        'reguler' => [
            'badge' => 'JALUR 2',
            'title' => 'Reguler',
            'summary' => 'Untuk usaha menengah dan besar atau proses kompleks, melalui audit LPH dan sidang fatwa.',
            'mobile_summary' => 'Melalui audit LPH dan sidang fatwa.',
            'icon' => 'buildings',
            'criteria_label' => 'Kriteria utama jalur Reguler:',
            'criteria' => [
                'Usaha kecil, menengah, hingga besar dengan variasi bahan atau lini produksi kompleks.',
                'Produk makanan-minuman berbahan kritis, kosmetik, obat bahan alam, atau barang gunaan.',
                'Pemeriksaan dokumen dan pengujian/audit lapangan dilakukan bersama LPH pilihan.',
            ],
            'cta' => 'Tanya jalur Reguler',
        ],
    ],

    'highlights' => [
        'obligation' => [
            'eyebrow' => 'KEWAJIBAN',
            'title' => 'Wajib halal produk UMK berlaku sejak 18 Oktober 2026.',
            'source' => 'Sumber: BPJPH (PP No. 42 Tahun 2024)',
        ],
        'assistance' => [
            'eyebrow' => 'PENDAMPINGAN',
            'title' => 'SIHALAL, audit LPH, sampai pengawalan sidang fatwa.',
            'subtitle' => 'Durasi tahapan menyesuaikan ketentuan regulasi dan kesiapan dokumen usaha.',
        ],
        'activity_preview' => [
            'caption' => 'Kegiatan sosialisasi & edukasi SJPH',
            'action' => 'Lihat dokumentasi kegiatan',
        ],
    ],

    'services' => [
        'eyebrow' => 'LAYANAN',
        'title' => 'Dari analisis awal sampai sertifikat terbit',
        'subtitle' => 'Pendampingan terstruktur di setiap tahap agar tim Anda fokus menjalankan operasional usaha.',
        'items' => [
            [
                'slug' => 'gap-analysis',
                'title' => 'Konsultasi Awal & Gap Analysis',
                'short_title' => 'Gap analysis',
                'description' => 'Identifikasi kesiapan perusahaan serta analisis bahan baku, fasilitas, dan proses produksi terhadap standar SJPH.',
                'icon' => 'magnifying-glass',
                'featured' => true,
            ],
            [
                'slug' => 'dokumen-sjph',
                'title' => 'Dokumen SJPH',
                'short_title' => 'Dokumen SJPH',
                'description' => 'Penyusunan manual SJPH, prosedur operasional baku, form pendukung, matriks bahan, dan kebijakan halal.',
                'icon' => 'file-text',
                'featured' => false,
            ],
            [
                'slug' => 'pendaftaran-sihalal',
                'title' => 'Pendaftaran SIHALAL',
                'short_title' => 'Pendaftaran SIHALAL',
                'description' => 'Pendampingan registrasi akun, pengunggahan dokumen persyaratan, serta koordinasi administrasi di sistem SIHALAL.',
                'icon' => 'clipboard-text',
                'featured' => false,
            ],
            [
                'slug' => 'pendampingan-audit',
                'title' => 'Pendampingan Audit',
                'short_title' => 'Pendampingan audit LPH',
                'description' => 'Simulasi pra-audit, pendampingan saat pemeriksaan oleh auditor LPH, serta penyusunan tindak lanjut temuan.',
                'icon' => 'shield-check',
                'featured' => false,
            ],
            [
                'slug' => 'sidang-fatwa',
                'title' => 'Sidang Fatwa & Penerbitan Sertifikat',
                'short_title' => 'Sidang fatwa & terbit',
                'description' => 'Pemantauan tahapan pengajuan sidang fatwa dan kelengkapan klarifikasi teknis hingga sertifikat halal diterbitkan.',
                'icon' => 'seal-check',
                'featured' => false,
            ],
            [
                'slug' => 'pelatihan-internal',
                'title' => 'Pelatihan & Internal Audit',
                'short_title' => 'Pelatihan & internal audit',
                'description' => 'Penguatan kompetensi penyelia halal dan tim internal perusahaan agar penerapan SJPH terjaga konsisten.',
                'icon' => 'graduation-cap',
                'featured' => false,
            ],
            [
                'slug' => 'pembaruan-sertifikat',
                'title' => 'Pembaruan Sertifikat',
                'short_title' => 'Renewal sertifikat',
                'description' => 'Pendampingan pemutakhiran data bahan, pengembangan produk baru, maupun pembaruan (renewal) sertifikat halal.',
                'icon' => 'arrows-clockwise',
                'featured' => false,
            ],
        ],
    ],

    'workflow' => [
        'eyebrow' => 'ALUR KERJA',
        'title' => 'Lima langkah terarah menuju kepatuhan halal',
        'note' => 'Estimasi waktu setiap tahapan menyesuaikan ketentuan regulasi serta kelengkapan dokumen pelaku usaha.',
        'steps' => [
            [
                'number' => '01',
                'title' => 'Konsultasi & gap analysis',
                'description' => 'Pemetaan kategori produk, daftar bahan, fasilitas produksi, dan penentuan jalur Self Declare atau Reguler.',
            ],
            [
                'number' => '02',
                'title' => 'Susun dokumen SJPH',
                'description' => 'Penyiapan manual Sistem Jaminan Produk Halal, SOP produksi halal, dan bukti ketertelusuran bahan.',
            ],
            [
                'number' => '03',
                'title' => 'Daftar di SIHALAL',
                'description' => 'Pengajuan permohonan pada portal resmi SIHALAL beserta verifikasi kelengkapan berkas administrasi.',
            ],
            [
                'number' => '04',
                'title' => 'Pendampingan audit',
                'description' => 'Verifikasi pendamping P3H (jalur Self Declare) atau pemeriksaan auditor LPH serta perbaikan temuan (jalur Reguler).',
            ],
            [
                'number' => '05',
                'title' => 'Sidang fatwa & terbit',
                'description' => 'Pemantauan proses penetapan kehalalan hingga sertifikat halal resmi dapat diunduh pelaku usaha.',
            ],
        ],
    ],

    'advantages' => [
        'eyebrow' => 'KEUNGGULAN PENDAMPINGAN',
        'title' => 'Mengapa menyiapkan sertifikasi bersama HalalPro',
        'items' => [
            [
                'title' => 'Pemetaan jalur yang objektif',
                'description' => 'Kami membantu menilai kesesuaian usaha Anda terhadap regulasi Self Declare maupun Reguler sejak awal agar tidak salah langkah.',
                'icon' => 'magnifying-glass',
            ],
            [
                'title' => 'Dokumen SJPH rapi & siap pakai',
                'description' => 'Format dokumen disusun sistematis menyesuaikan alur produksi aktual usaha Anda sehingga mudah diterapkan tim harian.',
                'icon' => 'file-text',
            ],
            [
                'title' => 'Komunikasi responsif satu pintu',
                'description' => 'Konsultasi bahan baku baru, perbaikan berkas, dan tanya jawab teknis terhubung langsung melalui WhatsApp bersama konsultan.',
                'icon' => 'whatsapp-logo',
            ],
            [
                'title' => 'Simulasi kesiapan pra-audit',
                'description' => 'Tinjauan lapangan dan daftar periksa internal membantu tim Anda lebih siap menghadapi verifikasi maupun audit LPH.',
                'icon' => 'shield-check',
            ],
            [
                'title' => 'Berbadan hukum & berintegritas',
                'description' => 'Dikelola oleh entitas perseroan resmi dengan ruang lingkup KBLI jasa konsultan sertifikasi halal yang transparan.',
                'icon' => 'identification-card',
            ],
        ],
    ],

    'activities' => [
        'eyebrow' => 'KEGIATAN & EDUKASI',
        'title' => 'Dokumentasi sosialisasi & pendampingan SJPH',
        'subtitle' => 'Komitmen literasi halal bersama pelaku UMK dan produsen daerah dalam memahami standar Sistem Jaminan Produk Halal.',
        'items' => [
            [
                'title' => 'Sosialisasi Kewajiban Sertifikasi Halal UMK',
                'caption' => 'Edukasi pemetaan bahan baku positif dan alur pengajuan SIHALAL bagi pelaku usaha makanan-minuman.',
                'tag' => 'Edukasi UMK',
            ],
            [
                'title' => 'Bimbingan Teknis Penyusunan Dokumen SJPH',
                'caption' => 'Pendampingan praktik pengisian matriks bahan, prosedur pencucian fasilitas, dan pencatatan produksi.',
                'tag' => 'Workshop SJPH',
            ],
            [
                'title' => 'Tinjauan Kesiapan Fasilitas Produksi',
                'caption' => 'Peninjauan tata letak ruang produksi dan pemisahan penyimpanan bahan sesuai kriteria kehalalan.',
                'tag' => 'Kunjungan Lapangan',
            ],
        ],
    ],

    'legality' => [
        'eyebrow' => 'LEGALITAS',
        'consultant_eyebrow' => 'KONSULTAN',
        'consultant_bio' => 'Mendampingi pelaku usaha dalam penyusunan Sistem Jaminan Produk Halal (SJPH), kepatuhan regulasi, dan tata kelola dokumen sertifikasi.',
    ],

    'other_services' => [
        'eyebrow' => 'LAYANAN LAINNYA',
        'title' => 'Pendampingan legalitas usaha pendukung',
        'subtitle' => 'Lengkapi fondasi perizinan usaha Anda untuk memperlancar proses sertifikasi maupun ekspansi pasar. Minta penawaran sesuai kebutuhan.',
        'cta' => 'Minta penawaran',
        'items' => [
            [
                'slug' => 'merek-djki',
                'title' => 'Pendaftaran Merek (DJKI)',
                'description' => 'Pendampingan penelusuran kelas merek dan pengajuan permohonan perlindungan merek dagang usaha Anda.',
                'icon' => 'trademark-registered',
            ],
            [
                'slug' => 'p-irt',
                'title' => 'Fasilitasi SPP-IRT',
                'description' => 'Pendampingan pengurusan izin edar Pangan Industri Rumah Tangga untuk produk pangan olahan berisiko rendah.',
                'icon' => 'fork-knife',
            ],
            [
                'slug' => 'pt-perorangan',
                'title' => 'Pendirian PT Perorangan',
                'description' => 'Fasilitasi pembentukan badan hukum Perseroan Perorangan bagi pelaku usaha mikro dan kecil.',
                'icon' => 'briefcase',
            ],
            [
                'slug' => 'nib-oss',
                'title' => 'Pengurusan NIB (OSS)',
                'description' => 'Pendampingan penerbitan dan pemutakhiran Nomor Induk Berusaha berbasis risiko serta pemilihan KBLI yang tepat.',
                'icon' => 'identification-badge',
            ],
        ],
    ],

    'faq' => [
        'eyebrow' => 'PERTANYAAN UMUM',
        'title' => 'Hal yang sering ditanyakan pelaku usaha',
        'items' => [
            [
                'question' => 'Apa perbedaan jalur Self Declare dan jalur Reguler?',
                'answer' => 'Jalur Self Declare diperuntukkan bagi pelaku Usaha Mikro dan Kecil (UMK) yang menggunakan bahan baku tidak berisiko kritis dengan proses produksi sederhana, diverifikasi oleh Pendamping Proses Produk Halal (P3H) tanpa audit LPH. Jalur Reguler diperuntukkan bagi usaha kecil, menengah, maupun besar atau produk dengan bahan/proses kompleks yang memerlukan pemeriksaan serta pengujian melalui Lembaga Pemeriksa Halal (LPH).',
            ],
            [
                'question' => 'Apakah semua produk makanan dan minuman UMK wajib bersertifikat halal?',
                'answer' => 'Berdasarkan ketentuan regulasi penyelenggaraan jaminan produk halal (PP No. 42 Tahun 2024 / informasi resmi BPJPH), penahapan kewajiban bersertifikat halal bagi produk makanan, minuman, hasil sembelihan, dan jasa penyembelihan pelaku UMK berlaku sejak 18 Oktober 2026.',
            ],
            [
                'question' => 'Berapa lama proses pengurusan sertifikasi halal berlangsung?',
                'answer' => 'Durasi penyelesaian menyesuaikan ketentuan regulasi yang berlaku pada sistem SIHALAL, antrean verifikasi/pemeriksaan LPH, serta kecepatan kelengkapan dokumen SJPH dan klarifikasi bahan baku dari pihak pelaku usaha.',
            ],
            [
                'question' => 'Berapa biaya jasa pendampingan di PT. Halal Pro Indonesia?',
                'answer' => 'Komponen biaya menyesuaikan jalur pengajuan (Self Declare atau Reguler), jumlah varian produk, kompleksitas bahan baku, dan lokasi fasilitas produksi. Silakan isi formulir di bawah untuk meminta penawaran yang transparan sesuai profil usaha Anda.',
            ],
            [
                'question' => 'Apakah PT. Halal Pro Indonesia yang menerbitkan sertifikat halal?',
                'answer' => 'Tidak. PT. Halal Pro Indonesia adalah perusahaan swasta penyedia jasa konsultasi dan pendampingan teknis. Penerbitan sertifikat halal sepenuhnya merupakan kewenangan instansi resmi sesuai peraturan perundang-undangan.',
            ],
            [
                'question' => 'Dokumen awal apa saja yang sebaiknya disiapkan sebelum konsultasi?',
                'answer' => 'Untuk diskusi awal, Anda cukup menyiapkan informasi jenis produk, daftar bahan baku yang digunakan saat ini, serta Nomor Induk Berusaha (NIB) bila sudah ada. Apabila belum memiliki NIB atau dokumen SJPH, tim kami dapat mendampingi penyusunannya dari awal.',
            ],
            [
                'question' => 'Apakah melayani pelaku usaha di luar Kabupaten Sukabumi?',
                'answer' => 'Ya. Konsultasi dokumen, analisis bahan, dan pendampingan administrasi SIHALAL dapat dilakukan secara daring untuk berbagai wilayah di Indonesia, sementara kunjungan lapangan dikoordinasikan sesuai kebutuhan.',
            ],
        ],
    ],

    'form' => [
        'card_title' => 'Minta penawaran, lanjut ke WhatsApp.',
        'card_subtitle' => 'Isi data singkat. Pesan akan terisi otomatis saat WhatsApp terbuka.',
        'direct_wa_hint' => 'Ingin bertanya langsung tanpa mengisi form?',
        'direct_wa_cta' => 'Chat langsung dengan konsultan',
        'fields' => [
            'name' => 'Nama*',
            'business_name' => 'Nama usaha',
            'whatsapp' => 'Nomor WhatsApp*',
            'product_type' => 'Jenis produk*',
            'scheme_interest' => 'Jalur yang diminati*',
            'message' => 'Catatan singkat (opsional)',
            'consent' => 'Saya setuju data saya disimpan untuk keperluan konsultasi sesuai',
            'privacy_link' => 'Kebijakan Privasi',
        ],
        'product_options' => [
            'Makanan/minuman' => 'Makanan/minuman',
            'Kosmetik' => 'Kosmetik',
            'Obat bahan alam' => 'Obat bahan alam',
            'Barang gunaan' => 'Barang gunaan',
            'Jasa penyembelihan / logistik / lainnya' => 'Jasa penyembelihan / logistik / lainnya',
        ],
        'scheme_options' => [
            'Belum tahu' => 'Belum tahu',
            'Self Declare' => 'Self Declare',
            'Reguler' => 'Reguler',
        ],
        'submit' => 'Kirim & buka WhatsApp',
        'submit_mobile_cta' => 'Isi form & buka WhatsApp',
    ],

    'floating_wa' => [
        'tooltip' => 'Chat sekarang',
        'label' => 'Chat WhatsApp',
    ],

    'whatsapp_templates' => [
        'generic' => 'Halo PT. Halal Pro Indonesia, saya ingin berkonsultasi mengenai pendampingan sertifikasi halal.',
        'self_declare' => 'Halo PT. Halal Pro Indonesia, saya ingin bertanya mengenai pendampingan sertifikasi halal jalur Self Declare.',
        'reguler' => 'Halo PT. Halal Pro Indonesia, saya ingin bertanya mengenai pendampingan sertifikasi halal jalur Reguler.',
        'service_prefix' => 'Halo PT. Halal Pro Indonesia, saya ingin meminta penawaran terkait layanan: :service.',
    ],

    'privacy' => [
        'title' => 'Kebijakan Privasi',
        'updated_notice' => 'Terakhir diperbarui: 7 November 2026. Mengacu pada prinsip pelindungan data pribadi UU No. 27 Tahun 2022 (UU PDP). Redaksi final dikonfirmasi bersama penasihat hukum perusahaan.',
        'toc_heading' => 'DAFTAR ISI',
        'sections' => [
            [
                'id' => 'data-dikumpulkan',
                'title' => 'Data yang kami kumpulkan',
                'body' => 'Kami mengumpulkan data yang Anda berikan secara sukarela pada formulir konsultasi, meliputi: nama lengkap, nama usaha, nomor WhatsApp, jenis produk, jalur sertifikasi yang diminati, pesan tambahan, waktu persetujuan, serta metadata teknis terbatas (parameter kampanye UTM, user-agent browser, dan hash satu arah dari alamat IP untuk pencegahan penyalahgunaan/spam).',
            ],
            [
                'id' => 'tujuan-penggunaan',
                'title' => 'Tujuan penggunaan',
                'body' => 'Data tersebut digunakan semata-mata untuk menghubungi Anda kembali terkait konsultasi sertifikasi halal maupun layanan legalitas usaha, memetakan jalur pengajuan yang sesuai, menyusun penawaran jasa pendampingan, dan mengevaluasi efektivitas kanal layanan kami secara agregat.',
            ],
            [
                'id' => 'penyimpanan-keamanan',
                'title' => 'Penyimpanan & keamanan',
                'body' => 'Data disimpan pada basis data server kami dengan pengendalian akses terbatas, enkripsi jalur transmisi (HTTPS), dan pencatatan alamat IP dalam bentuk ter-hash (tidak disimpan dalam teks terang). Kami tidak memperjualbelikan data pribadi Anda kepada pihak ketiga. Masa retensi data ditetapkan selama diperlukan untuk tindak lanjut konsultasi atau hingga ada permintaan penghapusan dari pemilik data.',
            ],
            [
                'id' => 'hak-anda',
                'title' => 'Hak Anda',
                'body' => 'Sesuai ketentuan UU Pelindungan Data Pribadi (UU No. 27 Tahun 2022), Anda berhak meminta informasi akses, pembaruan/perbaikan data yang tidak akurat, penarikan persetujuan pemrosesan, maupun penghapusan data konsultasi Anda dari sistem kami melalui kontak resmi di bawah.',
            ],
            [
                'id' => 'kontak-privasi',
                'title' => 'Kontak',
                'body' => 'Permintaan terkait pelindungan data pribadi dapat disampaikan kepada PT. Halal Pro Indonesia melalui alamat surel resmi atau WhatsApp layanan kami.',
            ],
        ],
    ],

    'thank_you' => [
        'eyebrow' => 'PERMINTAAN TERCATAT',
        'title' => 'Terima kasih, data konsultasi Anda sudah kami terima.',
        'description' => 'Apabila jendela percakapan WhatsApp belum terbuka secara otomatis di perangkat Anda, silakan gunakan tombol di bawah ini untuk langsung terhubung dengan konsultan kami.',
        'cta_wa' => 'Buka Percakapan WhatsApp',
        'back_home' => 'Kembali ke Beranda',
    ],

    'error_404' => [
        'eyebrow' => 'HALAMAN TIDAK DITEMUKAN · 404',
        'title' => 'Maaf, halaman yang Anda tuju tidak tersedia.',
        'description' => 'Tautan mungkin telah berubah atau salah ketik. Anda dapat kembali ke halaman utama atau langsung menghubungi tim konsultan kami melalui WhatsApp.',
        'back_home' => 'Kembali ke Beranda',
        'cta_wa' => 'Hubungi via WhatsApp',
    ],
];
