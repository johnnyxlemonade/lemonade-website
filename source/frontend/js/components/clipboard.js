/*!
 * Lemonade Clipboard
 *
 * Kopiruje obsah ukazky a zobrazuje vysledek operace
 */
import { cs, en } from "../locales/clipboard.js";

const initialized = new WeakSet();
const text = document.documentElement.lang === "en" ? en : cs;

/**
 * Zkopiruje text pomoci nahradniho vyberu dokumentu
 *
 * @param {HTMLElement} target
 * @returns {boolean}
 */
function copyFallback(target) {
    const selection = window.getSelection();
    if (selection === null) return false;

    const range = document.createRange();
    range.selectNodeContents(target);
    selection.removeAllRanges();
    selection.addRange(range);

    try {
        const copied = document.execCommand("copy");
        selection.removeAllRanges();
        return copied;
    } catch {
        return false;
    }
}

/**
 * Aktivuje tlacitko pro kopirovani jedne ukazky
 *
 * @param {HTMLButtonElement} button
 * @returns {void}
 */
export function initialize(button) {
    if (initialized.has(button)) return;

    const target = document.getElementById(button.dataset.target ?? "");
    const message = document.getElementById("message");
    if (!(target instanceof HTMLElement) || !(message instanceof HTMLElement))
        return;

    initialized.add(button);
    let timer = null;

    button.addEventListener("click", async () => {
        let result = text.copied;

        try {
            await navigator.clipboard.writeText(target.textContent ?? "");
        } catch {
            if (!copyFallback(target)) result = text.copyFailed;
        }

        message.textContent = result;
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            message.textContent = "";
        }, 2400);
    });
}
