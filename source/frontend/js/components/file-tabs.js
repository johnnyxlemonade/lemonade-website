/*!
 * Lemonade File Tabs
 *
 * Prepina soubory a varianty jedne ukazky
 */
const initialized = new WeakSet();

/**
 * Aktivuje jednu skupinu zalozek ukazky
 *
 * @param {HTMLElement} group
 * @returns {void}
 */
export function initialize(group) {
    if (initialized.has(group)) return;

    const buttons = [...group.querySelectorAll("button")].filter(
        (button) => button instanceof HTMLButtonElement,
    );
    if (buttons.length === 0) return;

    initialized.add(group);

    /**
     * Zobrazi panel ovladany vybranym tlacitkem
     *
     * @param {HTMLButtonElement} chosen
     * @returns {void}
     */
    const select = (chosen) => {
        buttons.forEach((button) => {
            button.setAttribute("aria-pressed", String(button === chosen));
            const panel = document.getElementById(
                button.getAttribute("aria-controls") ?? "",
            );
            if (panel instanceof HTMLElement) panel.hidden = button !== chosen;
        });
    };

    buttons.forEach((button) =>
        button.addEventListener("click", () => select(button)),
    );
    select(buttons[0]);
    group.hidden = false;
}
