import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import { runInNewContext } from 'node:vm';

const source = readFileSync(new URL('../../../resources/js/analytics.js', import.meta.url), 'utf8');

const signupReceipt = '71b60483-a04a-4f64-950f-2ec49d46af00';

function runAnalytics({
    preference, event = 'search', navigation = 'navigate', signup, locks = true,
    storage = new Map([['tenantism.analytics.preference', preference]]),
} = {}) {
    const scripts = [];
    const handlers = {};
    const window = { location: { origin: 'https://tenantism.com' } };
    const settings = { addEventListener: (_, callback) => { handlers.settings = callback; } };
    const options = { addEventListener: (_, callback) => { handlers.options = callback; } };
    const element = {
        dataset: { measurementId: 'G-SEO123', event, signup },
        querySelector: (selector) => selector.includes('settings') ? settings : options,
    };
    runInNewContext(source, {
        window,
        location: { hostname: 'tenantism.com' },
        performance: { getEntriesByType: () => [{ type: navigation }] },
        localStorage: { getItem: (key) => storage.get(key), setItem: (key, value) => storage.set(key, value) },
        navigator: locks ? { locks: { request: async (_key, callback) => Promise.resolve().then(callback) } } : {},
        document: {
            querySelector: () => element,
            createElement: () => ({}),
            head: { append: (script) => scripts.push(script) },
            cookie: '',
        },
    });
    const choose = (choice) => handlers.options({
        target: { closest: () => ({ dataset: { analyticsDecision: choice } }) },
    });
    const queued = () => Array.from(window.dataLayer ?? [], (entry) => Array.from(entry));

    return { scripts, choose, queued, window };
}

test('analytics only loads on opt-in and sends a fixed event once', () => {
    const { scripts, choose, queued, window } = runAnalytics();
    assert.equal(scripts.length, 0);
    choose('no');
    assert.equal(scripts.length, 0);
    choose('yes');
    choose('yes');
    assert.equal(scripts.length, 1);
    assert.equal(scripts[0].referrerPolicy, 'no-referrer');
    const config = queued().find(([command]) => command === 'config')[2];
    assert.equal(config.send_page_view, false);
    assert.equal(config.page_location, 'https://tenantism.com/');
    assert.equal(config.page_referrer, '');
    const events = queued().filter(([command]) => command === 'event');
    assert.equal(events.length, 1);
    assert.equal(events[0][1], 'search');
    assert.deepEqual(Object.keys(events[0][2]), ['send_to']);
    choose('no');
    assert.equal(window['ga-disable-G-SEO123'], true);
});

test('successful signup is queued once across duplicate pages and repeated consent', async () => {
    const storage = new Map();
    const first = runAnalytics({ storage, event: '', signup: signupReceipt });
    const duplicate = runAnalytics({ storage, event: '', signup: signupReceipt });
    assert.equal(first.scripts.length, 0);

    first.choose('yes');
    duplicate.choose('yes');
    first.choose('yes');
    await Promise.resolve();

    const queued = [...first.queued(), ...duplicate.queued()].filter(([command]) => command === 'event');
    assert.equal(queued.length, 1);
    assert.equal(queued[0][1], 'sign_up');
    assert.equal(queued[0][2].method, 'password');
    assert.deepEqual(Object.keys(queued[0][2]), ['send_to', 'method']);
});

test('signup ignores generic events, invalid receipts, history and missing locks', async () => {
    const pages = [
        runAnalytics({ preference: 'yes', event: 'sign_up' }),
        runAnalytics({ preference: 'yes', event: '', signup: 'invalid' }),
        runAnalytics({ preference: 'yes', event: '', signup: signupReceipt, navigation: 'reload' }),
        runAnalytics({ preference: 'yes', event: '', signup: signupReceipt, navigation: 'back_forward' }),
        runAnalytics({ preference: 'yes', event: '', signup: signupReceipt, locks: false }),
    ];
    const revoked = runAnalytics({ event: '', signup: signupReceipt });
    revoked.choose('yes');
    revoked.choose('no');
    pages.push(revoked);
    await Promise.resolve();

    assert.equal(pages.flatMap(page => page.queued()).filter(([command]) => command === 'event').length, 0);
});

test('analytics ignores unknown events and reloads', () => {
    for (const options of [{ event: 'private-information' }, { navigation: 'reload' }, { navigation: 'back_forward' }]) {
        const { queued } = runAnalytics({ preference: 'yes', ...options });
        assert.equal(queued().filter(([command]) => command === 'event').length, 0);
    }
});
