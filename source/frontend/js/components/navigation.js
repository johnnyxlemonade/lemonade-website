/*!
 * Lemonade Navigation
 *
 * Zavira mobilni navigaci pred prechodem na kotvu a vystreduje aktualni kapitolu
 */
import Collapse from "bootstrap/js/dist/collapse";
import { desktopLayout } from "../shared/breakpoint.js";

const initialized = new WeakSet();

/**
 * Overi zda udalost pouziva modifikacni klavesu odkazu
 *
 * @param {MouseEvent} event
 * @returns {boolean}
 */
function hasModifier(event) {
    return event.ctrlKey || event.shiftKey || event.metaKey || event.altKey;
}

/**
 * Aktivuje hlavni a lokalni navigaci stranky
 *
 * @param {HTMLElement} navigation
 * @returns {void}
 */
export function initialize(navigation) {
    if (initialized.has(navigation)) return;
    initialized.add(navigation);

    navigation.addEventListener("click", (event) => {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest("a[href]");
        if (
            !(link instanceof HTMLAnchorElement) ||
            !link.getAttribute("href")?.startsWith("#") ||
            !navigation.classList.contains("show") ||
            hasModifier(event)
        )
            return;

        event.preventDefault();
        navigation.addEventListener(
            "hidden.bs.collapse",
            () => {
                window.location.hash = link.hash;
                const target = document.querySelector(link.hash);
                target?.focus({ preventScroll: true });
                target?.scrollIntoView();
            },
            { once: true },
        );
        Collapse.getOrCreateInstance(navigation, { toggle: false }).hide();
    });

    const current = document.querySelector(".book [aria-current]");
    const book = current?.closest(".book");
    if (
        current instanceof HTMLElement &&
        book instanceof HTMLElement &&
        desktopLayout.matches &&
        !current.closest(".pack-links")
    ) {
        if (
            current.getBoundingClientRect().bottom >
            book.getBoundingClientRect().bottom - 40
        ) {
            book.scrollTop = current.offsetTop - book.clientHeight / 2;
        }
    }

    const contents = document.getElementById("side");
    if (!(contents instanceof HTMLElement)) return;

    contents.addEventListener("click", (event) => {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest("a[href]");
        if (
            !(link instanceof HTMLAnchorElement) ||
            !link.getAttribute("href")?.startsWith("#") ||
            !contents.classList.contains("show") ||
            desktopLayout.matches ||
            hasModifier(event)
        )
            return;

        event.preventDefault();
        contents.addEventListener(
            "hidden.bs.collapse",
            () => {
                window.location.hash = link.hash;
                document.querySelector(link.hash)?.scrollIntoView();
            },
            { once: true },
        );
        Collapse.getOrCreateInstance(contents, { toggle: false }).hide();
    });
}
