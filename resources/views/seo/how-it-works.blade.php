<x-layouts.app :seo="\App\Support\Seo::page(
    'How Tenantism Works for Renters and Landlords | Tenantism',
    'Learn how to find and apply for a rental, publish a listing, and manage rent records and maintenance in Tenantism.',
    \App\Support\Seo::url('seo.how-it-works'),
)">
    <header class="rounded-card bg-brand-700 p-6 text-white sm:p-10">
        <h1 class="text-3xl font-black tracking-tight sm:text-5xl">How Tenantism works</h1>
        <p class="mt-4 max-w-2xl leading-relaxed text-slate-200">Browse rental properties, connect with an owner and keep rental records in one place once a tenancy starts.</p>
        <a class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-slate-900" href="{{ route('listings.index') }}">Browse available rentals</a>
    </header>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <section class="card p-6">
            <h2 class="text-xl font-bold">For renters</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-slate-600">
                <li>Search by area or city, then compare monthly rent, property photos and amenities.</li>
                <li>Sign in to save listings, submit an application and follow up through messages.</li>
                <li>Once a tenancy begins, view monthly records, submit payment proof and report maintenance issues from your renter workspace.</li>
            </ol>
        </section>
        <section class="card p-6">
            <h2 class="text-xl font-bold">For landlords</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-slate-600">
                <li>Create a property record and publish it when the rental becomes available.</li>
                <li>Review applications and invite a renter to a tenancy when you agree on terms.</li>
                <li>Review rent submissions and track maintenance requests from your owner workspace.</li>
            </ol>
            <a class="link mt-4 inline-block" href="{{ route('seo.property-management') }}">Explore landlord tools</a>
        </section>
    </div>
</x-layouts.app>
