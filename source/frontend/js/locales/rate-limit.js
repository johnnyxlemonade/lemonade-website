/*!
 * Lemonade Rate Limit Demo Texts
 *
 * Obsahuje ceske a anglicke texty ukazky omezeni pozadavku
 */

export const cs = {
    stopSeries: "Zastavit sérii",
    startSeries: "Spustit sérii",
    accepted: "Přijato ",
    reset: "Limit obnoven",
    ready: "Připraveno",
    firstRequest: "Odpočet začne prvním požadavkem.",
    nextWindow: "Další požadavek otevře nové časové okno.",
    exceeded: "HTTP 429 · Limit je vyčerpaný.",
    retry: " Po obnovení série zopakuje poslední požadavek.",
    full: "HTTP 200 · Další požadavek v tomto okně už neprojde.",
    success: "HTTP 200 · Požadavek prošel.",
    done: "Série skončila. Po obnovení limitu stejný požadavek prošel (HTTP 200).",
    stopped: "Série zastavena. Můžete pokračovat ručně.",
    window: (n, remaining) => n + ". okno · zbývá " + remaining + " s",
    attempts: (n, single) => n + ". okno · " + (single ? "pokus " : "pokusy "),
};

export const en = {
    stopSeries: "Stop sequence",
    startSeries: "Run sequence",
    accepted: "Accepted ",
    reset: "Limit reset",
    ready: "Ready",
    firstRequest: "The first request starts the clock.",
    nextWindow: "The next request starts a new window.",
    exceeded: "HTTP 429 · Rate limit exceeded.",
    retry: " The sequence will retry when the limit resets.",
    full: "HTTP 200 · Another request in this window will be rejected.",
    success: "HTTP 200 · Request accepted.",
    done: "Sequence complete. The retry succeeded after the limit reset (HTTP 200).",
    stopped: "Sequence stopped. You can send requests manually.",
    window: (n, remaining) => "Window " + n + " · seconds left: " + remaining,
    attempts: (n, single) =>
        "Window " + n + " · " + (single ? "attempt " : "attempts "),
};
