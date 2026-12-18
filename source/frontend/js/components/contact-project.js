/*!
 * Lemonade Contact Project
 *
 * Synchronizuje odkaz na hlaseni chyby s vybranym projektem
 */
import { cs, en } from "../locales/contact.js";

const initialized = new WeakSet();
const text = document.documentElement.lang === "en" ? en : cs;

/**
 * Aktivuje vyber projektu pro odkaz na GitHub issues
 *
 * @param {HTMLSelectElement} chooser
 * @returns {void}
 */
export function initialize(chooser) {
    if (initialized.has(chooser)) return;

    const issues = document.getElementById("issues");
    if (!(issues instanceof HTMLAnchorElement)) return;

    initialized.add(chooser);

    /**
     * Promitne vybrany projekt do ciloveho odkazu
     *
     * @returns {void}
     */
    const synchronize = () => {
        issues.href = chooser.value;
        issues.setAttribute(
            "aria-label",
            text.issuesFor + chooser.selectedOptions[0].text,
        );
    };

    chooser.hidden = false;
    chooser.addEventListener("change", synchronize);
    window.addEventListener("pageshow", synchronize);
    synchronize();
}
