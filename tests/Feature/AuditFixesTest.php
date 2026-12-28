<?php

namespace Tests\Feature;

use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_impressum_uses_ddg_and_includes_owner_name(): void
    {
        $response = $this->get('/impressum');

        $response->assertOk();
        $response->assertSee('§ 5 DDG', false);
        $response->assertSee('Ahmed Shehata', false);
        $response->assertDontSee('§ 5 TMG', false);
    }

    public function test_datenschutz_contains_mandatory_gdpr_disclosures(): void
    {
        $response = $this->get('/datenschutz');

        $response->assertOk();
        $response->assertSee('Cloudflare', false);
        $response->assertSee('WhatsApp', false);
        $response->assertSee('Google Fonts', false);
        $response->assertSee('Art. 6', false);
        $response->assertSee('Art. 15', false);
        $response->assertSee('Art. 21', false);
        $response->assertSee('Art. 77', false);
    }

    public function test_legacy_urls_return_301_redirects(): void
    {
        $this->get('/about')->assertStatus(301)->assertRedirect('/ueber-uns');
        $this->get('/excursions/cairo-day-trip')->assertStatus(301)->assertRedirect('/ausfluege');
        $this->get('/packages/7-day-egypt')->assertStatus(301)->assertRedirect('/ausfluege?cat=multiday');
        $this->get('/category/luxor')->assertStatus(301)->assertRedirect('/ausfluege?cat=luxor');
        $this->get('/category/unknown')->assertStatus(301)->assertRedirect('/ausfluege');
    }

    public function test_cairo_tour_meta_description_is_not_truncated_mid_word(): void
    {
        $response = $this->get('/ausfluege/privater-ausflug-kairo');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('/<meta name="description" content="([^"]+)"/', $html);
        preg_match('/<meta name="description" content="([^"]+)"/', $html, $matches);
        $desc = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');

        $this->assertLessThanOrEqual(155, mb_strlen($desc));
        $this->assertStringNotContainsString('Verkaufsst', $desc);
    }

    public function test_homepage_payload_is_single_language_and_compact(): void
    {
        $deResponse = $this->get('/');
        $deResponse->assertOk();
        $deHtml = $deResponse->getContent();
        $this->assertStringContainsString('"payloadLang":"de"', $deHtml);
        $this->assertLessThan(120000, strlen($deHtml));

        $enResponse = $this->get('/en');
        $enResponse->assertOk();
        $this->assertStringContainsString('"payloadLang":"en"', $enResponse->getContent());
    }

    public function test_inquiry_form_accepts_email_phone_and_french_language(): void
    {
        $this->postJson('/api/inquiries', [
            'language' => 'de',
            'guest_name' => 'Max Mustermann',
            'item_requested' => 'Privater Ausflug Kairo',
            'guests_count' => 2,
            'channel' => 'form',
        ])->assertStatus(422);

        $response = $this->postJson('/api/inquiries', [
            'language' => 'fr',
            'guest_name' => 'Marie Dupont',
            'guest_email' => 'marie@example.fr',
            'guest_phone' => '+33 6 12 34 56 78',
            'region' => 'Hurghada',
            'hotel' => 'Steigenberger',
            'item_requested' => 'Excursion privée Le Caire',
            'guests_count' => 2,
            'channel' => 'form',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('saved', true);
        $response->assertJsonPath('inquiry.guest_email', 'marie@example.fr');
        $response->assertJsonPath('inquiry.guest_phone', '+33 6 12 34 56 78');
    }

    public function test_region_images_are_contextually_matched(): void
    {
        $makadi = Destination::query()->where('slug', 'makadi-bay')->first();
        $safaga = Destination::query()->where('slug', 'safaga-hafen')->first();

        $this->assertNotNull($makadi);
        $this->assertNotNull($safaga);
        $this->assertStringNotContainsString('karkadeh', $makadi->image);
        $this->assertStringNotContainsString('karnak', $safaga->image);
    }
}
