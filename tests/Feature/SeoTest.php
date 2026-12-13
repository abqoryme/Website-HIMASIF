<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_halaman_tidak_dikenal_menampilkan_404_khusus(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak', false)
            ->assertSee('noindex', false);
    }

    public function test_sitemap_berisi_semua_halaman(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $response->assertSee(route('home'), false);

        foreach (array_keys(config('site.pages')) as $name) {
            $response->assertSee(route("pages.{$name}"), false);
        }
    }

    public function test_beranda_punya_canonical_dan_meta_sosial(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false);
    }

    public function test_canonical_mengabaikan_query_string(): void
    {
        $uri = config('site.pages.struktur.uri');

        $this->get('/'.$uri.'?periode=2024-2025')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url($uri).'">', false);
    }
}
