const analytics = document.querySelector('[data-tenantism-analytics]');

if (analytics) {
    const { measurementId, event, signup } = analytics.dataset;
    const key = 'tenantism.analytics.preference';
    const settings = analytics.querySelector('[data-analytics-settings]');
    const options = analytics.querySelector('[data-analytics-options]');
    const events = new Set([
        'login', 'search', 'view_property', 'start_property_listing',
        'property_listing_published', 'rental_application_submitted',
    ]);
    let loaded = false;
    let sent = false;

    function sendSignup() {
        if (!signup || !/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.test(signup)) {
            return;
        }

        const receipt = 'tenantism.analytics.signup.' + signup;
        // A browser-origin lock makes the receipt check and write atomic across tabs.
        navigator.locks?.request(receipt, () => {
            if (localStorage.getItem(key) !== 'yes' || localStorage.getItem(receipt)) {
                return;
            }
            localStorage.setItem(receipt, '1');
            window.gtag('event', 'sign_up', { send_to: measurementId, method: 'password' });
        }).catch(() => {
            // Without a durable receipt, do not risk sending a duplicate.
        });
    }

    function enableAnalytics() {
        window[`ga-disable-${measurementId}`] = false;

        if (!loaded) {
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { window.dataLayer.push(arguments); };
            window.gtag('consent', 'default', {
                analytics_storage: 'granted',
                ad_storage: 'denied',
                ad_user_data: 'denied',
                ad_personalization: 'denied',
            });
            window.gtag('js', new Date());
            window.gtag('config', measurementId, {
                send_page_view: false,
                allow_google_signals: false,
                allow_ad_personalization_signals: false,
                page_location: window.location.origin + '/',
                page_referrer: '',
                page_title: 'Tenantism',
            });

            const script = document.createElement('script');
            script.async = true;
            script.referrerPolicy = 'no-referrer';
            script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(measurementId);
            document.head.append(script);
            loaded = true;
            window.gtag('event', 'page_view', { send_to: measurementId });
        } else {
            window.gtag('consent', 'update', { analytics_storage: 'granted' });
        }

        const navigation = performance.getEntriesByType('navigation')[0]?.type;
        if (!sent && events.has(event) && !['reload', 'back_forward'].includes(navigation)) {
            window.gtag('event', event, { send_to: measurementId });
            sent = true;
        }
        if (!['reload', 'back_forward'].includes(navigation)) {
            sendSignup();
        }
    }

    try {
        if (localStorage.getItem(key) === 'yes') {
            enableAnalytics();
        }
        settings.hidden = false;
        settings.addEventListener('click', () => { options.hidden = !options.hidden; });
        options.addEventListener('click', (e) => {
            const choice = e.target.closest('[data-analytics-decision]')?.dataset.analyticsDecision;
            if (!choice) return;

            localStorage.setItem(key, choice);
            options.hidden = true;
            if (choice === 'yes') {
                enableAnalytics();
            } else {
                window[`ga-disable-${measurementId}`] = true;
                window.gtag?.('consent', 'update', { analytics_storage: 'denied' });
                for (const cookie of document.cookie.split(';')) {
                    const name = cookie.split('=')[0].trim();
                    if (name === '_ga' || name.startsWith('_ga_')) {
                        document.cookie = `${name}=; Max-Age=0; Path=/; Secure; SameSite=Lax`;
                        document.cookie = `${name}=; Max-Age=0; Path=/; Domain=${location.hostname}; Secure; SameSite=Lax`;
                    }
                }
            }
        });
    } catch {
        // With storage disabled, keep analytics disabled.
    }
}
