/*!
 * Lemonade Email Generator Demo
 *
 * Nacita predvolene ukazky z generickeho katalogu a zobrazuje jejich skutecny vystup
 */
const initialized = new WeakSet();
const blockedPreviewElements =
    "script, iframe, object, embed, form, base, meta[http-equiv], link";
const previewIsolationCss = ":host{display:block;min-width:0;color-scheme:light}"
    + ".email-document{min-width:0}"
    + ".email-document>table[role=\"presentation\"]{background:transparent!important}"
    + "a{pointer-events:none!important;cursor:default!important}";

/**
 * Najde povinny prvek uvnitr komponenty
 *
 * @param {HTMLElement} root
 * @param {string} selector
 * @returns {HTMLElement}
 */
function requiredElement(root, selector) {
    const found = root.querySelector(selector);
    if (!(found instanceof HTMLElement)) {
        throw new Error(`Email demo element ${selector} is missing.`);
    }

    return found;
}

/**
 * Pripravi bezpecny dokument pro nahled ve Shadow DOMu
 *
 * @param {string} html
 * @returns {Document}
 */
function preparePreview(html) {
    const previewDocument = new DOMParser().parseFromString(html, "text/html");

    for (const element of previewDocument.querySelectorAll("*")) {
        if (element.matches(blockedPreviewElements)) {
            element.remove();
            continue;
        }

        for (const attribute of Array.from(element.attributes)) {
            if (attribute.name.toLowerCase().startsWith("on")) {
                element.removeAttribute(attribute.name);
            }
        }

        if (element instanceof HTMLAnchorElement) {
            element.removeAttribute("href");
            element.removeAttribute("target");
        }
    }

    return previewDocument;
}

/**
 * Vykresli pripraveny dokument do uzavreneho Shadow DOMu
 *
 * @param {HTMLElement} container
 * @param {Document} previewDocument
 * @param {string} title
 * @returns {void}
 */
function renderPreview(container, previewDocument, title) {
    const host = document.createElement("div");
    host.className = "email-demo-document";
    host.setAttribute("role", "document");
    host.setAttribute("aria-label", title);

    const shadow = host.attachShadow({mode: "closed"});
    const fragment = document.createDocumentFragment();
    for (const style of previewDocument.head.querySelectorAll("style")) {
        fragment.append(document.importNode(style, true));
    }

    const content = document.createElement("div");
    content.className = "email-document";
    content.lang = previewDocument.documentElement.lang;
    content.dir = previewDocument.documentElement.dir;
    for (const node of previewDocument.body.childNodes) {
        content.append(document.importNode(node, true));
    }

    const isolation = document.createElement("style");
    isolation.textContent = previewIsolationCss;
    fragment.append(content, isolation);
    shadow.append(fragment);
    container.replaceChildren(host);
}

/**
 * Vykresli seznam sablon a vrati aktivni tlacitko
 *
 * @param {HTMLElement} container
 * @param {Array<{id: string, label: string, section?: string}>} examples
 * @param {string} selectedId
 * @param {(key: string) => string} translate
 * @returns {HTMLButtonElement|null}
 */
function renderExampleList(container, examples, selectedId, translate) {
    const fragment = document.createDocumentFragment();
    let activeButton = null;
    let firstButton = null;
    let currentSectionId = null;
    let currentSection = null;

    for (const example of examples) {
        const sectionId = String(example.section ?? "other");
        if (sectionId !== currentSectionId) {
            currentSectionId = sectionId;
            currentSection = document.createElement("section");
            currentSection.className = "side-group email-demo-example-section";

            const heading = document.createElement("strong");
            heading.textContent = translate(`section_${sectionId}`);
            currentSection.append(heading);
            fragment.append(currentSection);
        }

        const button = document.createElement("button");
        button.type = "button";
        button.dataset.example = example.id;
        button.className = "email-demo-example";
        button.setAttribute(
            "aria-pressed",
            example.id === selectedId ? "true" : "false",
        );

        const name = document.createElement("span");
        name.textContent = example.label;
        button.append(name);
        currentSection.append(button);

        firstButton ??= button;
        if (example.id === selectedId) {
            activeButton = button;
        }
    }

    if (activeButton === null && firstButton !== null) {
        firstButton.setAttribute("aria-pressed", "true");
        activeButton = firstButton;
    }

    container.replaceChildren(fragment);
    return activeButton;
}

/**
 * Nacte jednu ukazku z existujiciho endpointu
 *
 * @param {string} endpoint
 * @param {string} exampleId
 * @param {AbortSignal} signal
 * @returns {Promise<{previewHtml: string}>}
 */
async function fetchExample(endpoint, exampleId, signal) {
    const url = new URL(endpoint, window.location.href);
    url.searchParams.set("example", exampleId);

    const response = await fetch(url, {
        credentials: "same-origin",
        signal,
        headers: {
            Accept: "application/json",
            "Accept-Language": document.documentElement.lang,
            "X-Requested-With": "XMLHttpRequest",
        },
    });
    const payload = await response.json();
    if (!response.ok) {
        throw new Error(
            payload?.detail ?? `Email demo returned HTTP ${response.status}`,
        );
    }

    const result = payload.data ?? payload;
    if (typeof result?.previewHtml !== "string") {
        throw new Error("Email demo response does not contain preview HTML.");
    }

    return result;
}

/**
 * Inicializuje katalog ukazkovych e-mailu
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) {
        return;
    }

    const stateElement = requiredElement(root, "[data-email-demo-state]");
    const exampleList = requiredElement(root, "[data-example-list]");
    const previewContainer = requiredElement(root, "[data-email-preview]");
    const status = requiredElement(root, "[data-status]");
    const config = JSON.parse(stateElement.textContent || "{}");
    const labels = config.labels ?? {};
    const examples = Array.isArray(config.examples) ? config.examples : [];
    const endpoint = root.dataset.endpoint ?? "";
    const selectedId = config.initialExample ?? examples[0]?.id ?? "";
    const previewTitle = previewContainer.dataset.previewTitle
        ?? String(labels.preview ?? "preview");
    let previewHtml = typeof config.initialResult?.previewHtml === "string"
        ? config.initialResult.previewHtml
        : "";
    let activeButton = null;
    let requestController = null;

    /**
     * Vrati lokalizovany text rozhrani
     *
     * @param {string} key
     * @returns {string}
     */
    const translate = (key) => String(labels[key] ?? key);

    /**
     * Pripravi a zobrazi aktualni HTML nahled
     *
     * @param {string} html
     * @returns {void}
     */
    function updatePreview(html) {
        renderPreview(previewContainer, preparePreview(html), previewTitle);
    }

    /**
     * Nastavi stav probihajiciho nacitani
     *
     * @param {boolean} loading
     * @returns {void}
     */
    function setLoading(loading) {
        root.classList.toggle("is-updating", loading);
        previewContainer.setAttribute("aria-busy", String(loading));
    }

    /**
     * Nacte a zobrazi vybranou sablonu
     *
     * @param {string} exampleId
     * @returns {Promise<void>}
     */
    async function loadExample(exampleId) {
        requestController?.abort();
        const controller = new AbortController();
        requestController = controller;
        status.textContent = translate("updating");
        setLoading(true);

        try {
            const result = await fetchExample(endpoint, exampleId, controller.signal);
            if (controller.signal.aborted || requestController !== controller) {
                return;
            }

            previewHtml = result.previewHtml;
            updatePreview(previewHtml);
            status.textContent = "";
        } catch (error) {
            const aborted = controller.signal.aborted
                || (error instanceof DOMException && error.name === "AbortError");
            if (aborted) {
                return;
            }

            status.textContent = translate("error");
        } finally {
            if (requestController === controller) {
                requestController = null;
                setLoading(false);
            }
        }
    }

    /**
     * Oznaci sablonu jako aktivni a zahaji jeji nacteni
     *
     * @param {HTMLButtonElement} button
     * @returns {void}
     */
    function selectExample(button) {
        const exampleId = button.dataset.example;
        if (exampleId === undefined || button === activeButton) {
            return;
        }

        activeButton?.setAttribute("aria-pressed", "false");
        button.setAttribute("aria-pressed", "true");
        activeButton = button;
        void loadExample(exampleId);
    }

    activeButton = renderExampleList(exampleList, examples, selectedId, translate);
    exampleList.addEventListener("click", (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        const button = target.closest("[data-example]");
        if (
            !(button instanceof HTMLButtonElement)
            || !exampleList.contains(button)
        ) {
            return;
        }

        selectExample(button);
    });

    if (previewHtml !== "") {
        updatePreview(previewHtml);
    }

    window.addEventListener("pageshow", (event) => {
        if (event.persisted && previewHtml !== "") {
            updatePreview(previewHtml);
        }
    });
    initialized.add(root);
}
