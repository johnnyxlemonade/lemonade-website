/*!
 * Lemonade Documentation Search
 *
 * Hleda v pripravenem indexu bez stahovani cele prirucky
 */
const initialized = new WeakSet();

/**
 * Aktivuje vzdalene hledani dokumentace v zadanem kontejneru
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const input = root.querySelector("[data-documentation-query]");
    const defaults = [...root.querySelectorAll("[data-search-default]")];
    const output = root.querySelector("[data-search-results]");
    if (
        !(input instanceof HTMLInputElement) ||
        defaults.length === 0 ||
        !(output instanceof HTMLElement)
    )
        return;

    initialized.add(root);
    let timer = null;
    let controller = null;
    let requestVersion = 0;
    let currentQuery = "";
    let currentResults = [];

    /**
     * Zneplatni cekajici i probihajici pozadavek
     *
     * @returns {void}
     */
    const cancelRequest = () => {
        if (timer !== null) {
            window.clearTimeout(timer);
            timer = null;
        }

        controller?.abort();
        controller = null;
        requestVersion += 1;
    };

    /**
     * Nastavi viditelnost vychozi navigace
     *
     * @param {boolean} hidden
     * @returns {void}
     */
    const hideDefaults = (hidden) => {
        defaults.forEach((element) => {
            element.hidden = hidden;
        });
    };

    /**
     * Obnovi puvodni navigaci dokumentace
     *
     * @returns {void}
     */
    const restore = () => {
        cancelRequest();
        currentQuery = "";
        currentResults = [];
        output.replaceChildren();
        output.hidden = true;
        hideDefaults(false);
    };

    /**
     * Zobrazi textovy stav hledani
     *
     * @param {string} message
     * @param {boolean} retry
     * @param {boolean} hideNavigation
     * @returns {void}
     */
    const showState = (message, retry = false, hideNavigation = true) => {
        const status = document.createElement("p");
        status.setAttribute("role", "status");
        status.textContent = message;
        output.replaceChildren(status);

        if (retry) {
            const button = document.createElement("button");
            button.type = "button";
            button.textContent = root.dataset.searchRetry;
            button.addEventListener("click", () => {
                input.focus();
                void load(input.value.trim());
            });
            output.append(" ", button);
        }

        hideDefaults(hideNavigation);
        output.hidden = false;
    };

    /**
     * Vykresli vysledky pouze pres textove DOM API
     *
     * @param {Array<object>} results
     * @returns {void}
     */
    const showResults = (results) => {
        currentResults = results;
        if (results.length === 0) {
            showState(root.dataset.searchEmpty);
            return;
        }

        const list = document.createElement("div");
        list.className = "documentation-search-results";

        results.forEach((result) => {
            const item = document.createElement("div");
            const link = document.createElement("a");
            const title = document.createElement("strong");
            const context = document.createElement("small");
            const excerpt = document.createElement("p");

            link.href = result.url;
            title.textContent = result.title;
            context.textContent =
                result.section === null
                    ? result.category
                    : `${result.category} · ${result.section}`;
            excerpt.textContent = result.excerpt;
            link.append(title, context);
            item.append(link, excerpt);
            list.append(item);
        });

        output.replaceChildren(list);
        hideDefaults(true);
        output.hidden = false;
    };

    /**
     * Nacte aktualni vysledky z API
     *
     * @param {string} query
     * @returns {Promise<void>}
     */
    const load = async (query) => {
        cancelRequest();
        const version = requestVersion;
        controller = new AbortController();
        currentQuery = query;
        currentResults = [];
        showState(root.dataset.searchLoading);

        const url = new URL(
            root.dataset.searchEndpoint,
            window.location.origin,
        );
        url.searchParams.set("q", query);
        url.searchParams.set("locale", root.dataset.searchLocale);

        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
                signal: controller.signal,
            });
            if (!response.ok)
                throw new Error(`Search returned HTTP ${response.status}`);

            const payload = await response.json();
            if (version !== requestVersion || input.value.trim() !== query)
                return;
            showResults(payload.data.results);
        } catch (error) {
            if (error instanceof DOMException && error.name === "AbortError")
                return;
            if (version === requestVersion)
                showState(root.dataset.searchError, true, false);
        } finally {
            if (version === requestVersion) controller = null;
        }
    };

    /**
     * Naplanuje hledani az po dokonceni rychleho psani
     *
     * @returns {void}
     */
    const schedule = () => {
        const query = input.value.trim();
        cancelRequest();
        if (query.length < 2) {
            restore();
            return;
        }

        timer = window.setTimeout(() => void load(query), 250);
    };

    input.addEventListener("input", schedule);
    input.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            input.value = "";
            restore();
            input.focus();
            return;
        }

        if (
            event.key === "Enter" &&
            input.value.trim() === currentQuery &&
            currentResults[0]
        ) {
            event.preventDefault();
            window.location.href = currentResults[0].url;
        }
    });
    window.addEventListener("pageshow", () => {
        if (input.value.trim().length < 2) restore();
    });
    schedule();
}
