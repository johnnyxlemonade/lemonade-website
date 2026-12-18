/*!
 * Lemonade Language Links
 *
 * Zachovava kotvu pri prechodu mezi jazykovymi variantami stranky
 */
const initialized = new WeakSet();

/**
 * Aktivuje synchronizaci jazykovych odkazu v dokumentu
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;
    initialized.add(root);

    /**
     * Promitne aktualni kotvu do vsech jazykovych odkazu
     *
     * @returns {void}
     */
    const updateLinks = () => {
        document
            .querySelectorAll("[data-language-switch]")
            .forEach((element) => {
                if (!(element instanceof HTMLAnchorElement)) return;

                const destination = new URL(element.href, window.location.href);
                destination.hash = window.location.hash;
                destination.search = "";
                element.href = destination.href;
            });
    };

    updateLinks();

    ["hashchange", "pageshow", "popstate"].forEach((event) => {
        window.addEventListener(event, updateLinks);
    });
    ["change", "click", "focusin", "pointerdown"].forEach((event) => {
        document.addEventListener(event, updateLinks);
    });
}
