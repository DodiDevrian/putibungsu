<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemap extends CI_Controller {

    public function index() {
        $articles = $this->Article_model->get_published_articles(100, 0);

        $static_urls = [
            ['loc' => site_url(), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => site_url('fasilitas'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => site_url('jadwal-dokter'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => site_url('alur-pendaftaran'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => site_url('dokumentasi'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => site_url('artikel'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => site_url('tentang-kami'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($static_urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
            $xml .= "    <changefreq>" . $u['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($articles as $art) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . site_url('artikel/' . $art['slug']) . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d', strtotime($art['updated_at'] ?: $art['published_at'])) . "</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        $this->output
            ->set_content_type('text/xml')
            ->set_output($xml);
    }
}

