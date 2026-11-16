<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class LandingAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_all_sections_disclaimer_legality_and_seo(): void
    {
        $response = $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=halal2026');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // Disclaimer & Company Data
        $response->assertSee('Kami penyedia layanan jasa konsultasi dan pendampingan pengajuan sertifikasi produk halal, bukan instansi pemerintah dan bukan penerbit sertifikat.');
        $response->assertSee('PT. Halal Pro Indonesia');
        $response->assertSee('AHU-012781.AH.01.30.Tahun 2026');
        $response->assertSee('1104260071054');
        $response->assertSee('No Reg BPJPH: 2507000255');

        // Section anchors & JSON-LD
        $response->assertSee('id="jalur"', false);
        $response->assertSee('id="keunggulan"', false);
        $response->assertSee('id="kegiatan"', false);
        $response->assertSee('id="legalitas"', false);
        $response->assertSee('id="faq"', false);
        $response->assertSee('id="penawaran"', false);
        $response->assertSee('"@type":"ProfessionalService"', false);

        // UTM prefilled into form hidden inputs
        $response->assertSee('name="utm_source" value="google"', false);
        $response->assertSee('name="utm_campaign" value="halal2026"', false);

        // Floating WhatsApp button is removed in favor of sticky header CTA
        $response->assertDontSee('floating-wa-anchor', false);

        // Sticky bottom-right floating button is removed; navbar Chat WhatsApp triggers the popup
        $response->assertDontSee('id="floating-lead-btn"', false);
        $response->assertSee('id="header-lead-btn"', false);
        $response->assertSee('Chat WhatsApp');
        $response->assertSee('id="modal-lead-form-heading"', false);

        // Open Graph & Social Share Preview (WhatsApp, Facebook, Twitter/X)
        $response->assertSee('property="og:site_name" content="Halal Pro Indonesia"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('images/og-cover.jpg', false);
        $response->assertSee('property="og:image:secure_url"', false);
        $response->assertSee('property="og:image:type" content="image/jpeg"', false);
        $response->assertSee('name="twitter:card" content="summary_large_image"', false);

        // Custom in-DOM select components to prevent mobile viewport overflow
        $response->assertSee('id="lead-product-type"', false);
        $response->assertSee('id="lead-product-type-btn"', false);
        $response->assertSee('id="lead-scheme"', false);
        $response->assertSee('id="lead-scheme-btn"', false);
        $response->assertSee('id="modal-lead-product-type"', false);
        $response->assertSee('id="modal-lead-scheme"', false);
        $response->assertSee('custom-select-menu', false);

        // Preloader branding verification
        $response->assertSee('id="site-preloader"', false);
        $response->assertSee('Memuat HalalPro Indonesia');
        $response->assertSee('data-is-home="1"', false);
    }

    public function test_dedicated_services_gallery_and_about_pages_render_properly(): void
    {
        $this->get('/layanan')
            ->assertOk()
            ->assertSee('Panduan lengkap pendampingan')
            ->assertSee('Persiapan dan Penyusunan Dokumen')
            ->assertSee('Sidang Fatwa (MUI) & Penerbitan Sertifikat Halal (BPJPH)')
            ->assertSee('id="skema-self-declare"', false)
            ->assertSee('id="skema-self-declare-mandiri"', false)
            ->assertSee('id="skema-self-declare-fasilitasi"', false)
            ->assertSee('id="skema-reguler"', false)
            ->assertSee('id="sertifikasi-barang"', false)
            ->assertSee('id="sertifikasi-jasa"', false)
            ->assertSee('id="legalitas-pendukung"', false)
            ->assertSee('id="ruang-lingkup"', false)
            ->assertSee('id="lingkup-gap-analysis"', false)
            ->assertSee('id="lingkup-sidang-fatwa"', false);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Dokumentasi Lapangan & Pendampingan Sertifikasi Halal')
            ->assertSee('Desa Ginanjar, Ciambar, Kab. Sukabumi')
            ->assertSee('Dapur Cangehgar')
            ->assertSee('24 Sep 2026')
            ->assertSee('Detail dokumentasi kegiatan');

        $this->get('/galeri?page=2')->assertOk();

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Mitra pendampingan teknis sertifikasi halal yang profesional')
            ->assertSee('No Reg BPJPH: 2507000255')
            ->assertSee('AHU-012781.AH.01.30.Tahun 2026')
            ->assertSee('WAHID, S.IP., MH')
            ->assertSee('PROFIL KONSULTAN UTAMA')
            ->assertSee('consultant-portrait.webp', false)
            ->assertDontSee('landing.legality.');
    }

    public function test_privacy_thank_you_sitemap_robots_and_branded_404_work(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('UU No. 27 Tahun 2022');

        $this->get('/terima-kasih')
            ->assertOk()
            ->assertSee('Terima kasih, data konsultasi Anda sudah kami terima.');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/layanan', false)
            ->assertSee('/galeri', false)
            ->assertSee('/tentang-kami', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:');

        $this->get('/rute-yang-tidak-tersedia-404')
            ->assertNotFound()
            ->assertSee('Maaf, halaman yang Anda tuju tidak tersedia.');
    }

    public function test_active_database_faqs_override_default_lang_faqs_in_sort_order(): void
    {
        Faq::query()->create([
            'question' => 'Pertanyaan Aktif Kedua',
            'answer' => 'Jawaban Aktif Kedua.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Faq::query()->create([
            'question' => 'Pertanyaan Aktif Pertama',
            'answer' => 'Jawaban Aktif Pertama.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Faq::query()->create([
            'question' => 'Pertanyaan Nonaktif Tersembunyi',
            'answer' => 'Tidak boleh tampil.',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeInOrder(['Pertanyaan Aktif Pertama', 'Pertanyaan Aktif Kedua']);
        $response->assertDontSee('Pertanyaan Nonaktif Tersembunyi');
    }

    public function test_ui_templates_and_language_files_contain_no_emojis_or_prohibited_guarantees(): void
    {
        $pathsToScan = [
            resource_path('views'),
            lang_path('id'),
        ];

        // Match common emoji Unicode blocks
        $emojiPattern = '/[\x{1F300}-\x{1F9FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u';
        $forbiddenPhrases = ['pasti terbit', 'pasti lolos', 'dijamin lolos', 'dijamin terbit'];

        foreach ($pathsToScan as $dir) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }
                $contents = (string) file_get_contents($file->getPathname());

                $this->assertDoesNotMatchRegularExpression(
                    $emojiPattern,
                    $contents,
                    'Emoji ditemukan pada file: '.$file->getPathname()
                );

                $lower = mb_strtolower($contents);
                foreach ($forbiddenPhrases as $phrase) {
                    $this->assertStringNotContainsString(
                        $phrase,
                        $lower,
                        "Kata jaminan terlarang '{$phrase}' ditemukan pada file: ".$file->getPathname()
                    );
                }

                // Ensure no inline style attributes in Blade views (PRD Section 12)
                if (str_ends_with($file->getFilename(), '.blade.php')) {
                    $this->assertDoesNotMatchRegularExpression(
                        '/\sstyle\s*=/i',
                        $contents,
                        'Inline style ditemukan pada file Blade: '.$file->getPathname()
                    );
                }
            }
        }
    }
}
