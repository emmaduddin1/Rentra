<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.env' => 'production', 'app.url' => 'https://tenantism.com', 'seo.indexable' => true]);
    }

    public function test_home_and_public_landing_pages_render_canonical_metadata(): void
    {
        $home = $this->get('https://tenantism.com/?utm_source=example')
            ->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<title>Tenantism | Property &amp; Rental Management Platform</title>', false)
            ->assertSee('Find rental properties, manage tenants, track rent records')
            ->assertSee('<link rel="canonical" href="https://tenantism.com/">', false)
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('<meta name="twitter:card"', false);

        $this->assertSame(['Organization', 'WebSite'], array_column($this->schema($home->getContent()), '@type'));
        foreach (['property-management-software', 'how-it-works'] as $path) {
            $this->get('https://tenantism.com/'.$path)->assertOk()
                ->assertHeaderMissing('X-Robots-Tag')
                ->assertSee('<link rel="canonical" href="https://tenantism.com/'.$path.'">', false);
        }
    }

    public function test_sitemap_contains_only_live_public_urls_and_uses_real_lastmod(): void
    {
        $live = Property::factory()->published()->create();
        $archived = Property::factory()->published()->create();
        $archived->delete();
        $excluded = [
            $archived,
            Property::factory()->create(),
            Property::factory()->published()->occupied()->create(),
            Property::factory()->published()->inactive()->create(),
            Property::factory()->published()->splitIntoFloors()->create(['publication_status' => 'published']),
        ];

        $response = $this->get('https://tenantism.com/sitemap.xml')
            ->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->streamedContent());
        $this->assertNotFalse($xml);
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $xml->getDocNamespaces()['']);
        $urls = [];
        foreach ($xml->url as $entry) {
            $urls[(string) $entry->loc] = (string) $entry->lastmod;
        }
        $this->assertSame([
            'https://tenantism.com/' => '',
            'https://tenantism.com/listings' => '',
            'https://tenantism.com/property-management-software' => '',
            'https://tenantism.com/how-it-works' => '',
            'https://tenantism.com/listings/'.$live->id => $live->updated_at->toAtomString(),
        ], $urls);
        foreach ($excluded as $property) {
            $this->get('https://tenantism.com/listings/'.$property->id)->assertNotFound();
        }

        $live->delete();
        $this->assertStringNotContainsString('https://tenantism.com/listings/'.$live->id,
            $this->get('https://tenantism.com/sitemap.xml')->streamedContent());
    }

    public function test_production_robots_and_private_endpoints_have_the_expected_directives(): void
    {
        $this->get('https://tenantism.com/robots.txt')->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Sitemap: https://tenantism.com/sitemap.xml');
        $this->get('https://tenantism.com/login')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertDontSee('rel="canonical"', false);
        $this->get('https://tenantism.com/owner/dashboard')->assertRedirect()
            ->assertHeader('X-Robots-Tag', 'noindex, follow');
        $this->get('https://tenantism.com/not-a-page')->assertNotFound()
            ->assertHeader('X-Robots-Tag', 'noindex, follow');

        config(['seo.indexable' => false]);
        $this->get('https://tenantism.com/')->assertHeader('X-Robots-Tag', 'noindex, follow');
    }

    public function test_staging_uses_its_own_canonical_and_never_advertises_a_sitemap_or_analytics(): void
    {
        config(['app.env' => 'staging', 'app.url' => 'https://staging.tenantism.com', 'seo.ga4_measurement_id' => 'G-SEO123']);

        $this->get('https://staging.tenantism.com/')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="https://staging.tenantism.com/">', false)
            ->assertDontSee('G-SEO123');
        $this->get('https://staging.tenantism.com/robots.txt')->assertOk()->assertDontSee('Sitemap:');
        $this->get('https://staging.tenantism.com/sitemap.xml')->assertNotFound();

        config(['app.env' => 'production', 'app.url' => 'https://tenantism.com']);
        $this->get('https://staging.tenantism.com/')->assertHeader('X-Robots-Tag', 'noindex, follow');
    }

    public function test_search_filters_and_empty_pages_are_noindex_and_pagination_self_canonicalizes(): void
    {
        config(['rental.listings.per_page' => 1]);
        Property::factory()->published()->count(2)->create();

        $this->get('https://tenantism.com/listings?page=2&utm_source=example')->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<link rel="canonical" href="https://tenantism.com/listings?page=2">', false);
        foreach (['?area=Example', '?page=99'] as $query) {
            $this->get('https://tenantism.com/listings'.$query)->assertOk()
                ->assertHeader('X-Robots-Tag', 'noindex, follow')
                ->assertDontSee('rel="canonical"', false);
        }
    }

    public function test_listing_metadata_uses_public_attributes_and_preview_has_no_structured_data(): void
    {
        $property = Property::factory()->published()->create([
            'type' => 'house',
            'bedrooms' => 2,
            'area' => 'Gulshan-e-Iqbal',
            'city' => 'Karachi',
            'rent_amount' => 45000,
            'address' => 'Private address marker',
            'contact_email' => 'private-seo@example.test',
            'contact_phone' => '03211234567',
        ]);
        $url = 'https://tenantism.com/listings/'.$property->id;
        $response = $this->get($url.'?utm_source=example')->assertOk()->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('2-bedroom House for rent in Gulshan-e-Iqbal, Karachi', false)
            ->assertSee('<link rel="canonical" href="'.$url.'">', false)
            ->assertDontSee('Private address marker')->assertDontSee('private-seo@example.test')->assertDontSee('03211234567');
        $schema = $this->schema($response->getContent());
        $this->assertSame(['RealEstateListing', 'BreadcrumbList'], array_column($schema, '@type'));
        $this->assertSame('45000.00', $schema[0]['offers']['priceSpecification']['price']);
        $this->assertSame('PKR', $schema[0]['offers']['priceSpecification']['priceCurrency']);

        $property->update(['publication_status' => 'draft']);
        $this->get($url)->assertNotFound();
        $this->actingAs($property->owner)->get($url)->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertDontSee('application/ld+json', false)->assertDontSee('rel="canonical"', false);
    }

    public function test_ga4_is_opt_in_and_renders_only_a_named_event(): void
    {
        config(['seo.ga4_measurement_id' => 'G-SEO123']);

        $this->get('https://tenantism.com/listings?area=example')->assertOk()
            ->assertSee('data-measurement-id="G-SEO123" data-event="search"', false)
            ->assertDontSee('googletagmanager.com', false);
    }

    private function schema(string $html): array
    {
        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches);

        return array_map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR), $matches[1]);
    }
}
