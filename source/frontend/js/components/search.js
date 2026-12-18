/*!
 * Lemonade Local Search
 *
 * Filtruje polozky aktualni stranky bez serveroveho pozadavku
 */
const initialized = new WeakSet();

/**
 * Normalizuje hledany text bez rozdilu velikosti a diakritiky
 *
 * @param {string} value
 * @returns {string}
 */
function normalize(value) {
    return value
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "");
}

/**
 * Aktivuje lokalni filtr pro jedno vyhledavaci pole
 *
 * @param {HTMLInputElement} input
 * @returns {void}
 */
export function initialize(input) {
    if (initialized.has(input)) return;

    const empty = document.getElementById("empty");
    const clear = empty?.querySelector("button");
    if (
        !(empty instanceof HTMLElement) ||
        !(clear instanceof HTMLButtonElement)
    )
        return;

    initialized.add(input);
    const items = [...document.querySelectorAll("[data-find]")].map(
        (element) => [
            element,
            normalize(
                `${element.textContent ?? ""} ${element.dataset.find ?? ""}`,
            ),
        ],
    );

    /**
     * Promitne aktualni dotaz do viditelnosti polozek a skupin
     *
     * @returns {void}
     */
    const filter = () => {
        const terms = normalize(input.value).trim().split(/\s+/);
        const searching = terms[0] !== "";
        const shortIndex = document.getElementById("short-index");
        if (shortIndex instanceof HTMLElement) shortIndex.hidden = searching;

        let count = 0;
        items.forEach(([element, words]) => {
            element.hidden =
                Boolean(shortIndex && !searching) ||
                !terms.every((term) => words.includes(term));
            if (!element.hidden) count += 1;
        });

        document.querySelectorAll("[data-group]").forEach((group) => {
            group.hidden =
                group.querySelector("[data-find]:not([hidden])") === null;
        });
        document.querySelectorAll(".manual-tree details").forEach((group) => {
            if (!(group instanceof HTMLDetailsElement)) return;

            if (searching && !group.hasAttribute("data-restore")) {
                group.dataset.restore = String(group.open);
            }
            if (searching) {
                group.open = !group.hidden;
            } else if (group.hasAttribute("data-restore")) {
                group.open = group.dataset.restore === "true";
                delete group.dataset.restore;
            }
        });

        const tableOfContents = document.querySelector(".mini-toc");
        if (tableOfContents instanceof HTMLElement)
            tableOfContents.hidden = searching;
        empty.hidden = !searching || count > 0;
    };

    input.addEventListener("input", filter);
    clear.addEventListener("click", () => {
        input.value = "";
        filter();
        input.focus();
    });
    window.addEventListener("pageshow", filter);
    filter();
}
