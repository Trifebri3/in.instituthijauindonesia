<?php

namespace App\Http\Controllers;

use App\Models\PortalApplication;
use App\Models\PortalCategory;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) config('app.url', 'https://in.instituthijauindonesia.or.id'), '/');
        $now = now()->toAtomString();

        $urls = [
            ['loc' => $baseUrl . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
        ];

        $categories = PortalCategory::whereIn('mode', ['public', 'both'])->get();
        foreach ($categories as $cat) {
            $urls[] = [
                'loc' => $baseUrl . '/?category=' . urlencode($cat->slug),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . $now . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function llms(): Response
    {
        $apps = PortalApplication::where('is_active', true)
            ->whereIn('visibility', ['public_only', 'both'])
            ->orderBy('sort_order')
            ->get();

        $lines = [
            '# IN — Institut Hijau Indonesia (Portal Satu Pintu)',
            '',
            '> Portal satu pintu resmi (Smart Digital Access Portal) untuk seluruh ekosistem aplikasi dan layanan digital Institut Hijau Indonesia.',
            '',
            '- URL Utama: https://in.instituthijauindonesia.or.id/',
            '- Website Resmi: https://instituthijauindonesia.or.id/',
            '- Pusat Bantuan & Panduan (DTI): https://dti.instituthijauindonesia.or.id/',
            '- Lokasi: Jakarta Selatan, DKI Jakarta, Indonesia',
            '',
            '## Aplikasi & Layanan Publik Terintegrasi',
            '',
        ];

        foreach ($apps as $app) {
            $lines[] = "- **{$app->name}** ({$app->url}): {$app->tagline} — {$app->description}";
        }

        $lines[] = '';
        $lines[] = '## Pertanyaan Umum';
        $lines[] = '- Bagaimana cara mengakses layanan Institut Hijau Indonesia dalam satu pintu? Kunjungi https://in.instituthijauindonesia.or.id/ untuk membuka direktori aplikasi E-Learning, Portal Program, Green Forum, Portal Alumni, dan CARE Institute.';
        $lines[] = '- Di mana mencari panduan dan bantuan teknis aplikasi IHI? Kunjungi https://dti.instituthijauindonesia.or.id/ atau hubungi itsupport@instituthijauindonesia.or.id.';

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}