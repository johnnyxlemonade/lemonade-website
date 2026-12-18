/*!
 * Lemonade Package Screens
 *
 * Prepina obrazky balicku pomoci pristupnych tlacitek
 */
const initialized = new WeakSet();

/**
 * Aktivuje jednu galerii obrazku balicku
 *
 * @param {HTMLElement} figure
 * @returns {void}
 */
export function initialize(figure) {
    if (initialized.has(figure)) return;

    const image = figure.querySelector("img");
    if (!(image instanceof HTMLImageElement)) return;

    initialized.add(figure);
    const buttons = [...figure.querySelectorAll("a[data-alt]")].map((link) => {
        const button = document.createElement("button");
        button.type = "button";
        button.textContent = link.textContent;
        button.setAttribute("aria-pressed", String(link.href === image.src));
        button.addEventListener("click", () => {
            image.alt = link.dataset.alt ?? "";
            image.src = link.href;
            if (image.parentElement instanceof HTMLAnchorElement)
                image.parentElement.href = link.href;
            buttons.forEach((item) =>
                item.setAttribute("aria-pressed", String(item === button)),
            );
        });
        link.replaceWith(button);
        return button;
    });
}
