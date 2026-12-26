<?php

namespace Tests\Feature;

use Tests\TestCase;

class HostAgnosticTest extends TestCase
{
    /**
     * Simulate Alecz sharing his Laragon site through ngrok:
     * Apache sees the local vhost, the tunnel forwards the public
     * host/scheme. The page must not bake the local vhost into
     * assets or links, or it renders unstyled through the tunnel.
     */
    private function viaTunnel(string $uri)
    {
        return $this->call('GET', 'http://alecz-dev.test'.$uri, [], [], [], [
            'HTTP_X_FORWARDED_HOST' => 'tunnel.example',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.10',
        ]);
    }

    public function test_home_assets_and_links_are_host_relative_via_tunnel(): void
    {
        $html = $this->viaTunnel('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('alecz-dev.test', $html);
        $this->assertStringNotContainsString('tunnel.example', $html);
        $this->assertMatchesRegularExpression('#href="/build/assets/[^"]+\.css"#', $html);
        $this->assertMatchesRegularExpression('#src="/build/assets/[^"]+\.js"#', $html);
        $this->assertStringContainsString('src="/media/projects/', $html);
        $this->assertStringContainsString('href="/cotizar"', $html);
        $this->assertStringContainsString('href="/proyectos/doctotal"', $html);
        $this->assertStringContainsString('src="/contacto-qr.svg"', $html);
    }

    public function test_seo_urls_stay_on_canonical_origin_via_tunnel(): void
    {
        $this->viaTunnel('/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://alecz.dev">', false)
            ->assertSee('property="og:url" content="https://alecz.dev"', false)
            ->assertSee('hreflang="en" href="https://alecz.dev/en"', false)
            ->assertSee('"url":"https://alecz.dev"', false);

        $this->viaTunnel('/en/projects/doctotal')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://alecz.dev/en/projects/doctotal">', false);

        $sitemap = $this->viaTunnel('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('<loc>https://alecz.dev</loc>', $sitemap);
        $this->assertStringNotContainsString('tunnel.example', $sitemap);
        $this->assertStringNotContainsString('alecz-dev.test', $sitemap);
    }

    public function test_contact_qr_follows_forwarded_tunnel_host(): void
    {
        $local = $this->call('GET', 'http://alecz-dev.test/contacto-qr.svg')
            ->assertOk()->getContent();
        $tunnel = $this->viaTunnel('/contacto-qr.svg')->assertOk()->getContent();

        // Different encoded vCard URLs (local vhost vs tunnel host)
        // must produce different QR artwork.
        $this->assertNotSame($local, $tunnel);
    }
}
