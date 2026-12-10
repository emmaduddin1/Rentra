<x-layouts.app :seo="\App\Support\Seo::page(
    'Property Management Software for Landlords in Pakistan | Tenantism',
    'Manage rental listings, tenant applications, monthly rent records and maintenance requests in one landlord workspace with Tenantism.',
    \App\Support\Seo::url('seo.property-management'),
)">
    <header class="rounded-card bg-brand-700 p-6 text-white sm:p-10">
        <h1 class="text-3xl font-black tracking-tight sm:text-5xl">Property management software for landlords</h1>
        <p class="mt-4 max-w-2xl leading-relaxed text-slate-200">Tenantism helps landlords and property managers in Pakistan move from advertising a rental to managing the tenancy in one place.</p>
        <a class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-slate-900" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Create an account' }}</a>
    </header>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <section class="card p-6">
            <h2 class="text-xl font-bold">List available rentals</h2>
            <p class="mt-2 text-slate-600">Add photos, amenities and monthly rent. Publish an available listing when it is ready, then review applications and reply to renters in Tenantism.</p>
        </section>
        <section class="card p-6">
            <h2 class="text-xl font-bold">Manage tenants and rental terms</h2>
            <p class="mt-2 text-slate-600">Invite a renter to a tenancy with its rent, start date and agreed terms. Find current and past tenancies from your owner workspace.</p>
        </section>
        <section class="card p-6">
            <h2 class="text-xl font-bold">Track monthly rent and bills</h2>
            <p class="mt-2 text-slate-600">See what is due, what has been recorded and what is outstanding. Review the payment proofs renters submit before approving monthly records.</p>
        </section>
        <section class="card p-6">
            <h2 class="text-xl font-bold">Follow maintenance requests</h2>
            <p class="mt-2 text-slate-600">Review issues reported by renters, update their status and keep related comments and expense details together.</p>
        </section>
    </div>
    <p class="mt-6"><a class="link" href="{{ route('seo.how-it-works') }}">See how Tenantism works</a></p>
</x-layouts.app>
