<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $paginas = [
            ['url' => url('/'),             'freq' => 'weekly',  'prioridad' => '1.0'],
            ['url' => url('/servicio'),     'freq' => 'weekly',  'prioridad' => '0.9'],
            ['url' => url('/agendar-cita'), 'freq' => 'weekly',  'prioridad' => '0.9'],
            ['url' => url('/productos'),    'freq' => 'weekly',  'prioridad' => '0.7'],
            ['url' => url('/galeria'),      'freq' => 'monthly', 'prioridad' => '0.6'],
            ['url' => url('/nosotros'),     'freq' => 'monthly', 'prioridad' => '0.6'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
             . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paginas as $p) {
            $xml .= "  <url><loc>" . e($p['url']) . "</loc><changefreq>{$p['freq']}</changefreq><priority>{$p['prioridad']}</priority></url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
