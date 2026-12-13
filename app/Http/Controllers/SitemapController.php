<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Sitemap XML dibuat otomatis dari config('site.pages') + beranda,
     * jadi halaman baru yang ditambahkan di config langsung ikut masuk.
     */
    public function index(): Response
    {
        $urls = collect([['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly']]);

        foreach (config('site.pages') as $name => $page) {
            $urls->push([
                'loc' => route("pages.{$name}"),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ]);
        }

        $lastmod = now()->toAtomString();

        $xml = view('sitemap', ['urls' => $urls, 'lastmod' => $lastmod])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
