/*!
 * Lemonade Frontend Feature Detection
 *
 * Nastavuje tridu dostupnosti JavaScriptu na korenovem elementu
 */

/**
 * Oznaci dostupnost JavaScriptu
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    root.classList.replace("no-js", "js");
}
