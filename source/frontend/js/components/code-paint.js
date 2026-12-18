/*!
 * Lemonade Code Paint
 *
 * Zvrazni zakladni tokeny jedne PHP ukazky
 */
import { paint } from "../shared/paint.js";

const paintedCode = new WeakMap();

/**
 * Zvrazni obsah jednoho bloku kodu
 *
 * @param {HTMLElement} element
 * @returns {void}
 */
export function initialize(element) {
    const code = element.textContent ?? "";
    if (paintedCode.get(element) === code) return;

    paint(element, code);
    paintedCode.set(element, code);
}
