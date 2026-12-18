/*!
 * Lemonade Runtime Switch
 *
 * Prepina souvisejici vetve a panely jedne ukazky
 */
const initialized = new WeakSet();

/**
 * Aktivuje prepinac variant ukazky
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const buttons = [...root.querySelectorAll("[data-runtime]")].filter(
        (button) => button instanceof HTMLButtonElement,
    );
    if (buttons.length === 0) return;

    initialized.add(root);

    /**
     * Zobrazi vetve a panely vybrane varianty
     *
     * @param {HTMLButtonElement} chosen
     * @returns {void}
     */
    const choose = (chosen) => {
        const runtime = chosen.dataset.runtime;
        buttons.forEach((button) =>
            button.setAttribute("aria-pressed", String(button === chosen)),
        );

        document.querySelectorAll("[data-branch]").forEach((branch) => {
            const active = branch.dataset.branch === runtime;
            branch.classList.toggle("on", active);
            if (active) branch.parentNode?.append(branch);
        });
        document.querySelectorAll("[data-panel]").forEach((panel) => {
            if (panel instanceof HTMLElement)
                panel.hidden = panel.dataset.panel !== runtime;
        });
    };

    buttons.forEach((button) =>
        button.addEventListener("click", () => choose(button)),
    );
    choose(buttons[0]);
    root.hidden = false;
}
