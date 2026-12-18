/*!
 * Lemonade Rate Limit Demo
 *
 * Simuluje limity pozadavku vcetne obnovy casoveho okna
 */
import { byId as el } from "../shared/dom.js";
import { segments } from "../shared/segments.js";
import { cs, en } from "../locales/rate-limit.js";
const text = document.documentElement.lang === "en" ? en : cs;
const initialized = new WeakSet();

/**
 * Spusti simulaci limiteru kde nove okno otevre az prijaty pozadavek
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const max = el("limit-max");
    const duration = el("limit-seconds");
    const status = el("limit-status");
    const count = el("limit-left");
    const clock = el("limit-clock");
    const log = el("limit-log");
    const send = el("limit-action");
    const series = el("limit-series");
    if ([max, duration, status, count, clock, log, send, series].includes(null))
        return;
    initialized.add(root);

    let pieces;
    let period;
    let used;
    let end;
    let number;
    let requests;
    let next;
    let timer;
    let last;

    /**
     * Prepne rucni a automaticke odesilani pozadavku
     *
     * @param {boolean} enabled
     * @returns {void}
     */
    function autoMode(enabled) {
        send.disabled = enabled;
        series.textContent = enabled ? text.stopSeries : text.startSeries;
        if (!enabled) next = null;
    }

    /**
     * Vykresli aktualni stav limitu a naplanuje dalsi zmenu
     *
     * @param {number} now
     * @returns {void}
     */
    function render(now) {
        clearTimeout(timer);
        count.textContent = text.accepted + used + " / " + pieces.length;
        pieces.forEach((piece, index) => {
            piece.className = index < used ? "done" : "";
        });

        if (end === null) {
            clock.textContent = number > 0 ? text.reset : text.ready;
        } else {
            clock.textContent = text.window(
                number,
                Math.ceil((end - now) / 1000),
            );
        }
        if (end === null) return;

        const change = end - (Math.ceil((end - now) / 1000) - 1) * 1000;
        const wake = Math.min(change, next ?? Infinity);
        timer = setTimeout(tick, Math.max(1, Math.ceil(wake - now)));
    }

    /**
     * Obnovi simulaci podle aktualniho nastaveni
     *
     * @returns {void}
     */
    function reset() {
        autoMode(false);
        end = last = null;
        requests = number = used = 0;
        period = Number(duration.value) * 1000;
        pieces = segments(el("limit-track"), Number(max.value));
        log.replaceChildren();
        status.textContent = text.firstRequest;
        render(performance.now());
    }

    /**
     * Ukonci vyprsene casove okno
     *
     * @param {number} now
     * @returns {void}
     */
    function expire(now) {
        if (end === null || now < end) return;
        end = null;
        used = 0;
        status.textContent = text.nextWindow;
    }

    /**
     * Zapise vysledek pozadavku do zkraceneho protokolu
     *
     * @param {boolean} accepted
     * @param {number} retryAfter
     * @returns {void}
     */
    function record(accepted, retryAfter) {
        requests += 1;
        if (!last || last.number !== number || last.accepted !== accepted) {
            const row = document.createElement("li");
            last = { row, number, accepted, first: requests };
            log.append(row);
            if (log.children.length > 6) log.firstElementChild.remove();
        }
        const range =
            requests === last.first ? requests : last.first + "–" + requests;
        last.row.textContent =
            text.attempts(number, requests === last.first) +
            range +
            " · " +
            (accepted
                ? "HTTP 200 OK"
                : "HTTP 429 · Retry-After: " + retryAfter);
    }

    /**
     * Vyhodnoti jeden pozadavek na simulovane casove ose
     *
     * @param {number} at
     * @returns {boolean}
     */
    function request(at) {
        expire(at);
        if (end === null) {
            number += 1;
            end = at + period;
        }
        const accepted = used < pieces.length;
        if (accepted) used += 1;
        record(accepted, Math.ceil((end - at) / 1000));

        if (!accepted) {
            status.textContent =
                text.exceeded + (next !== null ? text.retry : "");
        } else {
            status.textContent =
                used === pieces.length ? text.full : text.success;
        }

        return accepted;
    }

    /**
     * Zpracuje udalosti splatne na simulovane casove ose
     *
     * @returns {void}
     */
    function tick() {
        const now = performance.now();
        // Po navratu z pozadi prehraje udalosti splatne na simulovane ose
        while (next !== null && next <= now) {
            const at = next;
            const accepted = request(at);
            if (!accepted) {
                next = end;
            } else if (number === 2) {
                autoMode(false);
                status.textContent = text.done;
            } else {
                next =
                    at +
                    Math.min(550, Math.floor((period * 0.65) / pieces.length));
            }
        }
        expire(now);
        render(now);
    }
    send.addEventListener("click", () => {
        const now = performance.now();
        request(now);
        render(now);
    });
    series.addEventListener("click", () => {
        if (next !== null) {
            autoMode(false);
            status.textContent = text.stopped;
        } else {
            reset();
            autoMode(true);
            next = performance.now();
        }
        tick();
    });
    el("limit-reset").addEventListener("click", reset);
    [max, duration].forEach((field) => field.addEventListener("change", reset));
    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            clearTimeout(timer);
        } else {
            tick();
        }
    });
    window.addEventListener("pageshow", tick);
    reset();
    root.hidden = false;
}
