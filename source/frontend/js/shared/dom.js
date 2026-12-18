/*!
 * Lemonade DOM
 *
 * Poskytuje zakladni vyhledani prvku podle identifikatoru
 */

/**
 * Najde prvek podle identifikatoru
 *
 * @param {string} id
 * @returns {HTMLElement|null}
 */
export function byId(id) {
    return document.getElementById(id);
}
