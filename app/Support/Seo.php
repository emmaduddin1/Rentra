<?php

namespace App\Support;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Seo
{
    public const LANDINGS = [
        'seo.property-management',
        'seo.how-it-works',
    ];

    public const SITEMAP_ROUTES = ['home', 'listings.index', ...self::LANDINGS];

    public const HOME_DESCRIPTION = 'Find rental properties, manage tenants, track rent records and simplify property management with Tenantism. Built for landlords and renters.';

    public static function production(Request $request): bool
    {
        return config('app.env') === 'production'
            && self::origin() === 'https://tenantism.com'
            && in_array($request->getHost(), ['tenantism.com', 'www.tenantism.com'], true);
    }

    public static function indexable(Request $request): bool
    {
        return self::production($request) && config('seo.indexable');
    }

    public static function origin(): string
    {
        return rtrim(config('app.url'), '/');
    }

    public static function url(string $route, array $parameters = []): string
    {
        return self::origin().route($route, $parameters, absolute: false);
    }

    public static function home(bool $alternate = false): array
    {
        $url = self::url('home');

        return self::page(
            'Tenantism | Property & Rental Management Platform',
            self::HOME_DESCRIPTION,
            $alternate ? null : $url,
            indexable: ! $alternate,
            schema: [
                self::schema('Organization', ['@id' => $url.'#organization', 'name' => 'Tenantism', 'url' => $url, 'logo' => self::origin().'/icons/favicon-512.png']),
                self::schema('WebSite', ['@id' => $url.'#website', 'name' => 'Tenantism', 'url' => $url, 'publisher' => ['@id' => $url.'#organization']]),
            ],
        );
    }

    public static function page(string $title, string $description, ?string $canonical, bool $indexable = true, ?string $image = null, array $schema = []): array
    {
        request()->attributes->set('seo.indexable', $indexable);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'indexable' => $indexable && self::indexable(request()),
            'image' => $image ?? self::origin().'/images/tenantism-hero.webp',
            'type' => 'website',
            'schema' => $schema,
        ];
    }

    public static function listing(Property $property): ?array
    {
        if (! $property->isPubliclyVisible()) {
            return null;
        }

        $location = collect([$property->area, $property->city])
            ->filter(fn ($part) => filled($part))
            ->unique(fn ($part) => Str::lower(trim($part)))
            ->map(fn ($part) => Str::squish(strip_tags($part)))
            ->implode(', ');
        $category = Str::squish(strip_tags($property->categoryLabel()));
        $purpose = $property->isForRent() ? 'for rent' : 'for sale';
        $beds = isset($property->visibleSpecifications()['bedrooms']) && $property->bedrooms > 0
            ? $property->bedrooms.'-bedroom '
            : '';
        $label = Str::ucfirst($beds.$category.' '.$purpose.($location !== '' ? ' in '.$location : ''));
        $price = $property->price();
        $hasPrice = is_numeric($price->amount) && (float) $price->amount > 0;
        $description = $label.'. '.($hasPrice ? $price->formatted().' on Tenantism.' : 'Explore this listing on Tenantism.');
        $url = self::url('listings.show', [$property->getRouteKey()]);
        $photo = $property->images->firstWhere('is_primary', true) ?? $property->images->first();
        $image = $photo?->disk === 'public' ? $photo->url() : null;
        if ($image && str_starts_with($image, '/') && ! str_starts_with($image, '//')) {
            $image = self::origin().$image;
        }
        if (! $image || ! in_array(parse_url($image, PHP_URL_SCHEME), ['http', 'https'], true)) {
            $image = null;
        }

        $listing = ['name' => $label, 'description' => $description, 'url' => $url];
        if ($image) {
            $listing['image'] = $image;
        }
        if ($hasPrice) {
            $listing['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => $price->amount,
                    'priceCurrency' => Money::code(),
                    ...($property->isForRent() ? ['unitCode' => 'MON'] : []),
                ],
            ];
        }

        return self::page(Str::limit($label, 68).' | Tenantism', Str::limit($description, 160), $url, image: $image, schema: [
            self::schema('RealEstateListing', $listing),
            self::schema('BreadcrumbList', [
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => self::url('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Available properties', 'item' => self::url('listings.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $label, 'item' => $url],
                ],
            ]),
        ]);
    }

    public static function schema(string $type, array $data): array
    {
        return ['@context' => 'https://schema.org', '@type' => $type, ...$data];
    }
}
