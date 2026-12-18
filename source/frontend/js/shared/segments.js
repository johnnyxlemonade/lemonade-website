/*!
 * Lemonade Demo Segments
 *
 * Vytvari vizualni segmenty interaktivnich ukazek
 */

/**
 * Nahradi obsah drahy zadanym poctem segmentu
 *
 * @param {HTMLElement} track
 * @param {number} count
 * @returns {HTMLSpanElement[]}
 */
export function segments(track, count) {
    const pieces = Array.from({ length: count }, () =>
        document.createElement("span"),
    );
    track.replaceChildren(...pieces);
    return pieces;
}
