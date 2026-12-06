<?php

namespace App\Http\Controllers;

use App\Models\PotensiDesa;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Menghasilkan sitemap.xml dinamis untuk mesin pencari (Google, Bing, dll.).
     */
    public function __invoke(): Response
    {
        $produks = PotensiDesa::query()
            ->aktif()
            ->umkm()
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at']);

        $latestUmkmUpdate = $produks->first()?->updated_at?->toAtomString()
            ?? now()->toAtomString();

        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => $latestUmkmUpdate,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('potensi-desa'),
                'lastmod' => $latestUmkmUpdate,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('laman-umkm'),
                'lastmod' => $latestUmkmUpdate,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('wisata.index'),
                'lastmod' => now()->startOfMonth()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
        ];

        foreach ($produks as $produk) {
            $urls[] = [
                'loc' => route('detail-produk', $produk->slug),
                'lastmod' => ($produk->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

        foreach ($urls as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $changefreq = htmlspecialchars($entry['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $priority = htmlspecialchars($entry['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8');

            $xml .= "    <url>\n";
            $xml .= "        <loc>{$loc}</loc>\n";
            $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "        <changefreq>{$changefreq}</changefreq>\n";
            $xml .= "        <priority>{$priority}</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
