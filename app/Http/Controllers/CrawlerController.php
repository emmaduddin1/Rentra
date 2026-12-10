<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use XMLWriter;

class CrawlerController extends Controller
{
    private const PAGE_SIZE = 10000;

    public function robots(Request $request): Response
    {
        // Crawlers need access to read the noindex response header on non-production.
        $body = "User-agent: *\nDisallow:\n";
        if (Seo::indexable($request)) {
            $body .= "\nSitemap: ".Seo::url('seo.sitemap')."\n";
        } else {
            $body .= "\n# Indexing disabled via X-Robots-Tag.\n";
        }

        return response($body)->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    public function sitemap(Request $request): StreamedResponse
    {
        abort_unless(Seo::indexable($request), 404);

        $parts = (int) ceil(Property::publiclyVisible()->count() / self::PAGE_SIZE);
        if ($parts <= 1) {
            return $this->urlset(1);
        }

        return $this->xml('sitemapindex', function (XMLWriter $xml) use ($parts) {
            for ($part = 1; $part <= $parts; $part++) {
                $xml->startElement('sitemap');
                $xml->writeElement('loc', Seo::url('seo.sitemap.part', [$part]));
                $xml->endElement();
            }
        });
    }

    public function part(Request $request, int $part): StreamedResponse
    {
        abort_unless(Seo::indexable($request) && $part >= 1, 404);
        abort_if($part > (int) ceil(Property::publiclyVisible()->count() / self::PAGE_SIZE), 404);

        return $this->urlset($part);
    }

    private function urlset(int $part): StreamedResponse
    {
        return $this->xml('urlset', function (XMLWriter $xml) use ($part) {
            if ($part === 1) {
                foreach (Seo::SITEMAP_ROUTES as $route) {
                    $this->entry($xml, Seo::url($route));
                }
            }

            $properties = Property::publiclyVisible()->select(['id', 'updated_at'])
                ->orderBy('id')->forPage($part, self::PAGE_SIZE)->cursor();

            foreach ($properties as $property) {
                $this->entry($xml, Seo::url('listings.show', [$property->id]), $property->updated_at?->toAtomString());
            }
        });
    }

    private function entry(XMLWriter $xml, string $url, ?string $updated = null): void
    {
        $xml->startElement('url');
        $xml->writeElement('loc', $url);
        if ($updated) {
            $xml->writeElement('lastmod', $updated);
        }
        $xml->endElement();
    }

    private function xml(string $root, callable $entries): StreamedResponse
    {
        return response()->stream(function () use ($root, $entries) {
            $xml = new XMLWriter;
            $xml->openMemory();
            $xml->startDocument('1.0', 'UTF-8');
            $xml->startElement($root);
            $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            $entries($xml);
            $xml->endElement();
            $xml->endDocument();
            echo $xml->outputMemory();
        }, 200, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'no-store']);
    }
}
