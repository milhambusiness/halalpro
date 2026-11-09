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
        'home' => 'Beranda',
        'services' => 'Layanan',
        'services_subtitle' => 'Pendampingan sertifikasi halal & legalitas usaha',
        'services_all' => 'Buka halaman rincian layanan lengkap',
        'gallery' => 'Galeri',
        'workflow' => 'Alur',
        'advantages' => 'Keunggulan',
        'about' => 'Tentang Kami',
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
        'title_main' => 'Fasilitasi Sertifikasi Halal',
        'title_highlight' => 'Reguler & Self Declare',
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
            'cta' => 'Pelajari syarat jalur Self Declare',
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
            'cta' => 'Pelajari prosedur jalur Reguler',
        ],
    ],

    'highlights' => [
        'obligation' => [
            'eyebrow' => 'KEWAJIBAN',
            'title' => 'Wajib halal produk UMK berlaku sejak 18 Oktober 2026.',
            'description' => 'Mencakup produk makanan, minuman, hasil sembelihan, serta jasa penyembelihan agar memiliki kepastian hukum dan daya saing pasar.',
            'source' => 'Sumber: BPJPH (PP No. 42 Tahun 2024)',
        ],
        'assistance' => [
            'eyebrow' => 'PENDAMPINGAN',
            'title' => 'SIHALAL, audit LPH, sampai pengawalan sidang fatwa.',
            'description' => 'Pendampingan terarah mulai dari pemetaan bahan baku, penyusunan dokumen SJPH, hingga pemantauan penerbitan sertifikat.',
            'subtitle' => 'Durasi tahapan menyesuaikan ketentuan regulasi dan kesiapan dokumen usaha.',
        ],
        'activity_preview' => [
            'eyebrow' => 'AKTIVITAS TERBARU',
            'action' => 'Lihat Galeri',
            'popup_cta' => 'Lihat Galeri',
            'prev_label' => 'Geser aktivitas sebelumnya',
            'next_label' => 'Geser aktivitas berikutnya',
            'close_hint' => 'Klik di mana saja untuk menutup',
        ],
    ],

    'services' => [
        'eyebrow' => 'LAYANAN',
        'title' => 'Dari analisis awal sampai sertifikat terbit',
        'subtitle' => 'Pendampingan terstruktur di setiap tahap sertifikasi halal, dilengkapi fasilitasi legalitas usaha pendukung.',
        'view_all_cta' => 'Lihat Selengkapnya',
        'halal_heading' => 'Pendampingan Sertifikasi Halal',
        'other_heading' => 'Layanan Legalitas Usaha Pendukung',
        'items' => [
            [
                'slug' => 'gap-analysis',
                'title' => 'Konsultasi Awal & Gap Analysis',
                'short_title' => 'Gap analysis',
                'description' => 'Identifikasi kesiapan perusahaan serta analisis bahan baku, fasilitas, dan proses produksi terhadap standar SJPH.',
                'icon' => 'magnifying-glass',
                'featured' => true,
                'deliverables' => [
                    'Pemetaan klasifikasi produk dan penentuan jalur sertifikasi (Self Declare atau Reguler).',
                    'Pemeriksaan daftar bahan baku, bahan tambahan, bahan penolong, serta kemasan terhadap titik kritis kehalalan.',
                    'Evaluasi tata letak fasilitas produksi dan potensi kontaminasi silang.',
                ],
                'output' => 'Ringkasan evaluasi kesiapan awal dan rekomendasi daftar dokumen perbaikan.',
            ],
            [
                'slug' => 'dokumen-sjph',
                'title' => 'Dokumen SJPH',
                'short_title' => 'Dokumen SJPH',
                'description' => 'Penyusunan manual SJPH, prosedur operasional baku, form pendukung, matriks bahan, dan kebijakan halal.',
                'icon' => 'file-text',
                'featured' => false,
                'deliverables' => [
                    'Penyusunan Manual Sistem Jaminan Produk Halal (SJPH) sesuai kriteria resmi.',
                    'Pembuatan Matriks Bahan Baku lengkap dengan dokumen pendukung kehalalan pemasok.',
                    'Standarisasi SOP pembelian, penerimaan bahan, produksi, pencucian fasilitas, dan penyimpanan.',
                ],
                'output' => 'Bundel dokumen Manual SJPH, SOP, dan formulir rekaman harian siap terap.',
            ],
            [
                'slug' => 'pendaftaran-sihalal',
                'title' => 'Pendaftaran SIHALAL',
                'short_title' => 'Pendaftaran SIHALAL',
                'description' => 'Pendampingan registrasi akun, pengunggahan dokumen persyaratan, serta koordinasi administrasi di sistem SIHALAL.',
                'icon' => 'clipboard-text',
                'featured' => false,
                'deliverables' => [
                    'Pendampingan pembuatan dan sinkronisasi akun pelaku usaha berdasarkan NIB pada portal SIHALAL.',
                    'Input data penyelia halal, daftar fasilitas produksi, matriks produk, serta rincian bahan.',
                    'Verifikasi kesesuaian berkas unggahan agar meminimalkan pengembalian dokumen administrasi.',
                ],
                'output' => 'Bukti pengajuan permohonan sertifikasi halal teregistrasi di SIHALAL.',
            ],
            [
                'slug' => 'pendampingan-audit',
                'title' => 'Pendampingan Audit',
                'short_title' => 'Pendampingan audit LPH',
                'description' => 'Simulasi pra-audit, pendampingan saat pemeriksaan oleh auditor LPH, serta penyusunan tindak lanjut temuan.',
                'icon' => 'shield-check',
                'featured' => false,
                'deliverables' => [
                    'Simulasi pra-audit lapangan dan pengecekan kesiapan rekaman implementasi SJPH.',
                    'Pendampingan koordinasi jadwal verifikasi P3H (Self Declare) atau pemeriksaan auditor LPH (Reguler).',
                    'Pendampingan penyusunan tindakan korektif apabila terdapat catatan hasil pemeriksaan.',
                ],
                'output' => 'Berita acara penyelesaian tindak lanjut pemeriksaan teknis.',
            ],
            [
                'slug' => 'sidang-fatwa',
                'title' => 'Sidang Fatwa & Penerbitan Sertifikat',
                'short_title' => 'Sidang fatwa & terbit',
                'description' => 'Pemantauan tahapan pengajuan sidang fatwa dan kelengkapan klarifikasi teknis hingga sertifikat halal diterbitkan.',
                'icon' => 'seal-check',
                'featured' => false,
                'deliverables' => [
                    'Pemantauan status pelimpahan berkas hasil verifikasi/audit menuju tahapan penetapan fatwa.',
                    'Pendampingan penyiapan jawaban teknis apabila diperlukan klarifikasi bahan atau proses.',
                    'Panduan pengunduhan sertifikat halal digital dan pemasangan label halal resmi sesuai ketentuan.',
                ],
                'output' => 'Sertifikat halal resmi terbit pada akun SIHALAL pelaku usaha.',
            ],
            [
                'slug' => 'pelatihan-internal',
                'title' => 'Pelatihan & Internal Audit',
                'short_title' => 'Pelatihan & internal audit',
                'description' => 'Penguatan kompetensi penyelia halal dan tim internal perusahaan agar penerapan SJPH terjaga konsisten.',
                'icon' => 'graduation-cap',
                'featured' => false,
                'deliverables' => [
                    'Pembekalan pemahaman 5 Kriteria SJPH bagi tim produksi, gudang, dan pengadaan.',
                    'Panduan pelaksanaan audit internal berkala serta kaji ulang manajemen.',
                    'Simulasi pengisian daftar periksa audit internal untuk pelaporan berkala.',
                ],
                'output' => 'Materi sosialisasi internal, daftar hadir pelatihan, dan laporan audit internal.',
            ],
            [
                'slug' => 'pembaruan-sertifikat',
                'title' => 'Pembaruan Sertifikat',
                'short_title' => 'Renewal sertifikat',
                'description' => 'Pendampingan pemutakhiran data bahan, pengembangan produk baru, maupun pembaruan (renewal) sertifikat halal.',
                'icon' => 'arrows-clockwise',
                'featured' => false,
                'deliverables' => [
                    'Evaluasi penambahan varian menu/produk baru atau pergantian pemasok bahan baku.',
                    'Pembaruan Matriks Bahan dan Manual SJPH tanpa mengganggu jalannya produksi.',
                    'Pendampingan administrasi pengembangan maupun perpanjangan di sistem SIHALAL.',
                ],
                'output' => 'Dokumen SJPH termutakhir dan pengajuan pengembangan/perpanjangan sertifikat.',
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
        'eyebrow' => 'DOKUMENTASI KEGIATAN',
        'title' => 'Dokumentasi sosialisasi & pendampingan SJPH',
        'subtitle' => 'Rekam kegiatan literasi halal, bimbingan teknis dokumen SJPH, dan peninjauan fasilitas produksi bersama pelaku usaha.',
        'view_all_cta' => 'Lihat halaman galeri dokumentasi',
        'items' => [
            [
                'image' => 'images/activity-1.webp',
                'title' => 'Sosialisasi Kewajiban Sertifikasi Halal UMK',
                'caption' => 'Edukasi pemetaan bahan baku positif dan alur pengajuan SIHALAL bagi pelaku usaha makanan-minuman daerah.',
                'place' => 'Parungkuda, Kab. Sukabumi',
                'date' => '14 Agustus 2026',
            ],
            [
                'image' => 'images/activity-2.webp',
                'title' => 'Bimbingan Teknis Penyusunan Dokumen SJPH',
                'caption' => 'Pendampingan praktik pengisian matriks bahan, prosedur pencucian fasilitas, dan pencatatan produksi harian.',
                'place' => 'Cisaat, Kab. Sukabumi',
                'date' => '28 September 2026',
            ],
            [
                'image' => 'images/activity-3.webp',
                'title' => 'Tinjauan Kesiapan Fasilitas & Dapur Produksi',
                'caption' => 'Peninjauan tata letak area pengolahan, alur sanitasi peralatan, serta pemisahan penyimpanan bahan baku.',
                'place' => 'Kota Sukabumi, Jawa Barat',
                'date' => '19 Oktober 2026',
            ],
        ],
    ],

    'legality' => [
        'eyebrow' => 'LEGALITAS & KREDIBILITAS RESMI',
        'profile_description' => 'Perusahaan penyedia jasa konsultasi dan pendampingan teknis sertifikasi halal berbadan hukum resmi yang berkomitmen membantu pelaku usaha memenuhi standar Sistem Jaminan Produk Halal (SJPH), pendaftaran SIHALAL, pendampingan audit LPH, hingga pengawalan sidang fatwa secara akuntabel dan transparan.',
        'view_about_cta' => 'Selengkapnya',
        'consultant_eyebrow' => 'PROFIL KONSULTAN UTAMA',
        'consultant_bio' => 'Praktisi pendampingan teknis Sistem Jaminan Produk Halal (SJPH), fasilitasi pemberkasan SIHALAL, serta pendampingan kesiapan audit lapangan bagi pelaku UMKM, restoran, dan industri pengolahan pangan.',
    ],

    'other_services' => [
        'eyebrow' => 'LAYANAN LAINNYA',
        'title' => 'Pendampingan legalitas usaha pendukung',
        'subtitle' => 'Lengkapi fondasi perizinan usaha Anda untuk memperlancar proses sertifikasi maupun ekspansi pasar.',
        'cta' => 'Lihat rincian & syarat',
        'view_all_cta' => 'Selengkapnya',
        'items' => [
            [
                'slug' => 'merek-djki',
                'title' => 'Pendaftaran Merek (DJKI)',
                'description' => 'Pendampingan penelusuran kelas merek dan pengajuan permohonan perlindungan merek dagang usaha Anda.',
                'icon' => 'trademark-registered',
                'requirements' => [
                    'Etiket/logo merek dagang dalam format digital beserta arti nama merek.',
                    'Identitas pemohon (KTP) atau akta badan usaha serta NIB aktif.',
                    'Surat pernyataan kepemilikan merek dan rekomendasi UMK (bila menggunakan tarif khusus UMK).',
                ],
            ],
            [
                'slug' => 'p-irt',
                'title' => 'Fasilitasi SPP-IRT',
                'description' => 'Pendampingan pengurusan izin edar Pangan Industri Rumah Tangga untuk produk pangan olahan berisiko rendah.',
                'icon' => 'fork-knife',
                'requirements' => [
                    'Nomor Induk Berusaha (NIB) dengan KBLI industri pangan rumah tangga yang sesuai.',
                    'Rancangan label kemasan produk sesuai ketentuan informasi nilai gizi dan komposisi.',
                    'Komitmen pemenuhan standar Cara Produksi Pangan Olahan yang Baik (CPPOB-IRT).',
                ],
            ],
            [
                'slug' => 'pt-perorangan',
                'title' => 'Pendirian PT Perorangan',
                'description' => 'Fasilitasi pembentukan badan hukum Perseroan Perorangan bagi pelaku usaha mikro dan kecil.',
                'icon' => 'briefcase',
                'requirements' => [
                    'KTP dan NPWP pendiri tunggal Warga Negara Indonesia.',
                    'Nama perseroan perorangan, alamat domisili usaha, dan besaran modal usaha.',
                    'Pemilihan kode KBLI bidang usaha yang akan dijalankan.',
                ],
            ],
            [
                'slug' => 'nib-oss',
                'title' => 'Pengurusan NIB (OSS)',
                'description' => 'Pendampingan penerbitan dan pemutakhiran Nomor Induk Berusaha berbasis risiko serta pemilihan KBLI yang tepat.',
                'icon' => 'identification-badge',
                'requirements' => [
                    'Data identitas pelaku usaha perorangan (NIK KTP) atau akta badan usaha.',
                    'Rincian kegiatan usaha, kapasitas produksi, dan alamat lokasi usaha.',
                    'Alamat surel dan nomor telepon aktif untuk verifikasi akun OSS RBA.',
                ],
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
        'eyebrow' => 'KONSULTASI & PENAWARAN',
        'card_title' => 'Minta Penawaran Pendampingan Sertifikasi Halal',
        'card_subtitle' => 'Lengkapi data usaha Anda di bawah ini untuk terhubung langsung dengan konsultan kami.',
        'callout_title' => 'Satu Langkah Menuju Usaha Halal & Terpercaya',
        'callout_subtitle' => 'Diskusikan kebutuhan sertifikasi usaha Anda. Kami siap memandu dari verifikasi bahan hingga sertifikat resmi terbit.',
        'callout_points' => [
            'Konsultasi awal & pemetaan jalur yang tepat',
            'Pendampingan penyusunan dokumen SJPH terstruktur',
            'Pengawalan administrasi SIHALAL sampai tuntas',
        ],
        'callout_footer' => 'Pendampingan terarah, transparan, dan terpercaya untuk kemajuan usaha Anda.',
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

    'services_page' => [
        'meta_title' => 'Layanan Pendampingan Sertifikasi Halal & Legalitas — PT. Halal Pro Indonesia',
        'meta_description' => 'Rincian layanan pendampingan sertifikasi halal jalur Self Declare dan Reguler, penyusunan dokumen SJPH, pendaftaran SIHALAL, pendampingan audit LPH, serta perizinan usaha pendukung.',
        'eyebrow' => 'RINCIAN LAYANAN & SKEMA',
        'title' => 'Panduan lengkap pendampingan sertifikasi halal & legalitas usaha',
        'subtitle' => 'Pelajari perbandingan skema pengajuan, ruang lingkup pekerjaan teknis di setiap tahapan, serta dokumen prasyarat sebelum memulai konsultasi.',
        'comparison_eyebrow' => 'PERBANDINGAN JALUR SERTIFIKASI',
        'comparison_title' => 'Memilih antara jalur Self Declare dan Reguler',
        'comparison_note' => 'Penentuan jalur mengacu pada kriteria regulasi penyelenggaraan jaminan produk halal berdasarkan profil usaha, tingkat risiko bahan, dan proses produksi.',
        'self_declare_details' => [
            'scale' => 'Usaha Mikro dan Kecil (UMK) dengan modal usaha sesuai ketentuan PP perizinan berusaha.',
            'materials' => 'Menggunakan bahan yang sudah dipastikan kehalalannya (daftar positif / bersertifikat halal) dan tidak menggunakan bahan berisiko kritis.',
            'process' => 'Proses produksi sederhana, menggunakan peralatan manual atau semi-otomatis dengan teknologi sederhana.',
            'verification' => 'Diverifikasi langsung oleh Pendamping Proses Produk Halal (P3H) teregistrasi tanpa melalui pengujian laboratorium LPH.',
            'documents' => [
                'Nomor Induk Berusaha (NIB) berbasis risiko yang aktif.',
                'Daftar bahan baku, bahan tambahan, dan kemasan beserta merek/nomor sertifikat halal.',
                'Diagram alir proses produksi dan foto fasilitas pengolahan.',
                'Manual SJPH sederhana dan ikrar pernyataan pelaku usaha.',
            ],
        ],
        'reguler_details' => [
            'scale' => 'Usaha kecil, menengah, hingga besar, atau pelaku usaha dengan kapasitas produksi dan lini distribusi luas.',
            'materials' => 'Mencakup bahan baku kompleks, bahan turunan hewani, perisa/aditif kritis, kosmetik, obat bahan alam, maupun barang gunaan.',
            'process' => 'Proses produksi berskala industri/pabrikasi, restoran multi-cabang, katering, rumah potong hewan, atau jasa logistik.',
            'verification' => 'Melalui pemeriksaan dokumen dan audit lapangan oleh auditor Lembaga Pemeriksa Halal (LPH) serta pengujian laboratorium bila diperlukan.',
            'documents' => [
                'NIB, izin edar/operasional pendukung, dan struktur organisasi perusahaan.',
                'Surat keputusan penetapan Penyelia Halal beserta sertifikat pelatihan/kompetensi.',
                'Manual SJPH lengkap, SOP produksi halal, matriks bahan baku, dan spesifikasi/CoA bahan.',
                'Tata letak (layout) fasilitas produksi dan rekaman audit internal.',
            ],
        ],
        'cta_banner_title' => 'Sudah mengetahui layanan atau skema yang dibutuhkan usaha Anda?',
        'cta_banner_subtitle' => 'Isi formulir permohonan penawaran atau diskusikan daftar bahan baku Anda bersama konsultan pendamping kami.',
        'cta_form' => 'Isi formulir penawaran',
        'cta_wa' => 'Konsultasi via WhatsApp',
    ],

    'gallery_page' => [
        'meta_title' => 'Galeri Dokumentasi Pendampingan Halal — PT. Halal Pro Indonesia',
        'meta_description' => 'Dokumentasi rekam jejak kegiatan sosialisasi Sistem Jaminan Produk Halal (SJPH), bimbingan teknis SIHALAL, dan proses audit fasilitas produksi bersama pelaku usaha.',
        'eyebrow' => 'DOKUMENTASI KEGIATAN',
        'title' => 'Dokumentasi Lapangan & Pendampingan Sertifikasi Halal',
        'subtitle' => 'Rekam jejak implementasi Sistem Jaminan Produk Halal (SJPH), bimbingan teknis pemberkasan SIHALAL, serta peninjauan fasilitas produksi bersama pelaku usaha.',
        'items' => [
            [
                'image' => 'images/foto-8.webp',
                'title' => 'Pendampingan Audit Halal Restoran Dapur Cangehgar',
                'caption' => 'Pendampingan peninjauan fasilitas saji dan dapur restoran, verifikasi bahan baku menu, serta pemenuhan standar SJPH bersama manajemen Restoran Dapur Cangehgar.',
                'place' => 'Citepus, Palabuhanratu, Kab. Sukabumi',
                'date' => '24 September 2026',
            ],
            [
                'image' => 'images/foto-1.webp',
                'title' => 'Sosialisasi Sertifikasi Produk Halal UMKM',
                'caption' => 'Kegiatan sosialisasi dan edukasi sertifikasi halal terpadu bersama 30 pelaku usaha mikro dan kecil (UMKM) mengenai tata kelola bahan baku dan alur SIHALAL.',
                'place' => 'Desa Ginanjar, Ciambar, Kab. Sukabumi',
                'date' => '12 Agustus 2026',
            ],
            [
                'image' => 'images/foto-4.webp',
                'title' => 'Proses Audit Halal SPPG (Area Pengolahan Dapur)',
                'caption' => 'Pemeriksaan higienitas area pengolahan dapur, validasi bahan bumbu masakan, dan verifikasi alur pencegahan kontaminasi silang bersama auditor halal.',
                'place' => 'Suwakan, Bayah, Kab. Lebak',
                'date' => '18 Juli 2026',
            ],
            [
                'image' => 'images/foto-3.webp',
                'title' => 'Pendampingan Audit Halal SPPG (Evaluasi Dokumen)',
                'caption' => 'Evaluasi berkas implementasi Sistem Jaminan Produk Halal (SJPH), pencocokan matriks bahan baku, serta rekapitulasi SOP penanganan bahan bersama manajemen SPPG.',
                'place' => 'Suwakan, Bayah, Kab. Lebak',
                'date' => '18 Juli 2026',
            ],
            [
                'image' => 'images/foto-2.webp',
                'title' => 'Pendampingan Audit Halal SPPG (Sentra Sawarna)',
                'caption' => 'Pendampingan peninjauan kelayakan dokumen operasional dan kesiapan penyelia halal dalam memenuhi kriteria pemeriksaan audit sertifikasi halal.',
                'place' => 'Sawarna, Bayah, Kab. Lebak',
                'date' => '18 Juli 2026',
            ],
            [
                'image' => 'images/foto-5.webp',
                'title' => 'Proses Audit Halal SPPG (Fasilitas Produksi)',
                'caption' => 'Peninjauan langsung alur proses produksi massal, sanitasi ruangan pengolahan, dan ketertelusuran bahan baku pangan bersama tim auditor halal.',
                'place' => 'Palabuhanratu, Kab. Sukabumi',
                'date' => '17 Juli 2026',
            ],
            [
                'image' => 'images/foto-6.webp',
                'title' => 'Proses Audit Halal SPPG (Penyimpanan Dingin)',
                'caption' => 'Verifikasi pemisahan penyimpanan bahan beku pada unit freezer, pemeriksaan label sertifikasi halal kemasan, dan peninjauan suhu penyimpanan.',
                'place' => 'Cikakak 1, Kab. Sukabumi',
                'date' => '12 Juni 2026',
            ],
            [
                'image' => 'images/foto-7.webp',
                'title' => 'Proses Audit Halal SPPG (Gudang & Kemasan)',
                'caption' => 'Pemeriksaan gudang penyimpanan kemasan higienis, pencatatan logistik distribusi, dan pemeriksaan kepatuhan fasilitas ruang kemas.',
                'place' => 'Cimaja, Cikakak, Kab. Sukabumi',
                'date' => '11 Juni 2026',
            ],
        ],
        'cta_banner_eyebrow' => 'KONSULTASI & PENDAMPINGAN',
        'cta_banner_title' => 'Siap Memulai Sertifikasi Halal untuk Usaha Anda?',
        'cta_banner_subtitle' => 'Konsultasikan pemetaan bahan baku, penyusunan dokumen SJPH, dan kesiapan fasilitas produksi Anda bersama konsultan resmi PT. Halal Pro Indonesia.',
        'cta_services' => 'Lihat Rincian Layanan',
        'cta_wa' => 'Konsultasi via WhatsApp',
    ],

    'about_page' => [
        'meta_title' => 'Tentang Kami & Legalitas Resmi — PT. Halal Pro Indonesia',
        'meta_description' => 'Profil PT. Halal Pro Indonesia, mitra fasilitasi dan pendampingan sertifikasi halal Reguler & Self Declare dengan No Reg BPJPH: 2507000255 di Sukabumi, Jawa Barat.',
        'eyebrow' => 'TENTANG PERUSAHAAN',
        'title' => 'Mitra pendampingan teknis sertifikasi halal yang profesional & berintegritas',
        'subtitle' => 'PT. Halal Pro Indonesia hadir membantu pelaku usaha memahami dan memenuhi standar Sistem Jaminan Produk Halal (SJPH) secara tertib, transparan, dan sesuai regulasi.',
        'overview_title' => 'Peran & Komitmen Pendampingan Kami',
        'overview_paragraphs' => [
            'PT. Halal Pro Indonesia adalah perusahaan penyedia jasa konsultasi dan pendampingan teknis sertifikasi halal yang berfokus pada ketertiban dokumen Sistem Jaminan Produk Halal (SJPH), ketertelusuran bahan baku, serta kesiapan fasilitas produksi.',
            'Kami mendampingi pelaku Usaha Mikro dan Kecil (UMK) pada skema Self Declare maupun perusahaan skala menengah dan besar pada skema Reguler agar setiap tahapan administrasi di SIHALAL, pemeriksaan LPH, hingga pengawalan sidang fatwa berjalan terarah.',
        ],
        'principles_eyebrow' => 'NILAI LAYANAN',
        'principles_title' => 'Prinsip kerja dalam mendampingi pelaku usaha',
        'principles' => [
            [
                'title' => 'Kepatuhan Regulasi & Syariat',
                'description' => 'Seluruh analisis bahan dan penyusunan dokumen mengacu pada ketentuan regulasi Jaminan Produk Halal serta standar SJPH yang berlaku.',
                'icon' => 'shield-check',
            ],
            [
                'title' => 'Transparansi Tanpa Janji Instan',
                'description' => 'Kami menyampaikan tahapan, syarat dokumen, dan estimasi proses secara jujur sesuai ketentuan regulasi tanpa menjanjikan kelulusan instan di luar prosedur.',
                'icon' => 'scales',
            ],
            [
                'title' => 'Pendampingan Edukatif & Aplikatif',
                'description' => 'Format dokumen SJPH dan SOP disusun agar mudah dipahami serta benar-benar dapat dijalankan secara konsisten oleh tim operasional harian Anda.',
                'icon' => 'graduation-cap',
            ],
        ],
        'office_eyebrow' => 'LOKASI & KONTAK RESMI',
        'office_title' => 'Kantor Operasional & Saluran Komunikasi',
        'office_subtitle' => 'Silakan hubungi tim kami untuk menjadwalkan diskusi awal, pemeriksaan daftar bahan baku, atau koordinasi kunjungan pendampingan ke lokasi usaha Anda.',
        'office_hours_label' => 'Jam Layanan Konsultasi',
        'office_hours_value' => 'Senin – Sabtu, 08.00 – 17.00 WIB',
        'service_area_label' => 'Cakupan Layanan',
        'service_area_value' => 'Pendampingan daring seluruh Indonesia & kunjungan lapangan sesuai koordinasi wilayah.',
    ],

    'error_404' => [
        'eyebrow' => 'HALAMAN TIDAK DITEMUKAN · 404',
        'title' => 'Maaf, halaman yang Anda tuju tidak tersedia.',
        'description' => 'Tautan mungkin telah berubah atau salah ketik. Anda dapat kembali ke halaman utama atau langsung menghubungi tim konsultan kami melalui WhatsApp.',
        'back_home' => 'Kembali ke Beranda',
        'cta_wa' => 'Hubungi via WhatsApp',
    ],
];
