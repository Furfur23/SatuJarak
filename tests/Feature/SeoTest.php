<?php

namespace Tests\Feature;

use App\Models\PotensiDesa;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_sitemap_xml_lists_public_pages_and_active_umkm_only(): void
    {
        $activeUmkm = PotensiDesa::create([
            'nama' => 'Jamu Tradisional Mbah Sari',
            'slug' => 'jamu-tradisional-mbah-sari',
            'kategori' => 'UMKM',
            'jenis_produk' => 'Kuliner',
            'pemilik' => 'Mbah Sari',
            'lokasi' => 'Dusun Jarak Lor',
            'deskripsi' => 'Jamu tradisional khas Desa Jarak.',
            'status' => 'Aktif',
        ]);

        PotensiDesa::create([
            'nama' => 'Produk Draft Rahasia',
            'slug' => 'produk-draft-rahasia',
            'kategori' => 'UMKM',
            'jenis_produk' => 'Kerajinan',
            'pemilik' => 'Draft Owner',
            'lokasi' => 'Desa Jarak',
            'deskripsi' => 'Tidak boleh muncul di sitemap.',
            'status' => 'Draft',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xml = simplexml_load_string((string) $response->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml harus berupa dokumen XML yang valid');

        $response->assertSee(route('home'), false);
        $response->assertSee(route('potensi-desa'), false);
        $response->assertSee(route('laman-umkm'), false);
        $response->assertSee(route('wisata.index'), false);
        $response->assertSee(route('detail-produk', $activeUmkm->slug), false);

        $response->assertDontSee('produk-draft-rahasia', false);
        $response->assertDontSee('/admin', false);
        $response->assertDontSee('/login', false);
        $response->assertDontSee(route('admin.login.form'), false);
    }

    public function test_homepage_renders_complete_seo_meta_open_graph_and_json_ld(): void
    {
        config(['services.google.site_verification' => 'sample-gsc-token-123']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical" href="'.route('home').'"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta property="og:description"', false);
        $response->assertSee('<meta property="og:image"', false);
        $response->assertSee('<meta name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('<meta name="google-site-verification" content="sample-gsc-token-123"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('GovernmentOrganization', false);
        $response->assertSee('Pemerintah Desa Jarak', false);
    }

    public function test_umkm_detail_page_renders_dynamic_product_seo_and_schema(): void
    {
        $produk = PotensiDesa::create([
            'nama' => 'Keripik Pisang Renyah',
            'slug' => 'keripik-pisang-renyah',
            'kategori' => 'UMKM',
            'jenis_produk' => 'Kuliner',
            'pemilik' => 'Bu Tin',
            'lokasi' => 'Dusun Jarak Kidul',
            'deskripsi' => 'Keripik pisang gurih dan renyah buatan warga Desa Jarak.',
            'harga_mulai' => 15000,
            'harga_teks' => 'Rp 15.000',
            'status' => 'Aktif',
        ]);

        $response = $this->get(route('detail-produk', $produk->slug));

        $response->assertOk();
        $response->assertSee('Keripik Pisang Renyah — UMKM Desa Jarak | SatuJarak', false);
        $response->assertSee('<link rel="canonical" href="'.route('detail-produk', $produk->slug).'"', false);
        $response->assertSee('Keripik pisang gurih dan renyah buatan warga Desa Jarak.', false);
        $response->assertSee('"@type":"Product"', false);
        $response->assertSee('"price":"15000"', false);
    }

    public function test_wisata_and_potensi_pages_render_canonical_and_structured_data(): void
    {
        $potensiResponse = $this->get('/potensi');
        $potensiResponse->assertOk();
        $potensiResponse->assertSee('<link rel="canonical" href="'.route('potensi-desa').'"', false);
        $potensiResponse->assertSee('CollectionPage', false);

        $wisataResponse = $this->get(route('wisata.index'));
        $wisataResponse->assertOk();
        $wisataResponse->assertSee('TouristAttraction', false);
        $wisataResponse->assertSee('Wisata Sumber Ubalan Desa Jarak', false);
    }

    public function test_private_auth_pages_render_noindex_meta(): void
    {
        $this->get(route('admin.login.form'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
