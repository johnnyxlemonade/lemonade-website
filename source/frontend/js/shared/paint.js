/*!
 * Lemonade Code Paint
 *
 * Zvraznuje zakladni tokeny kratkych PHP ukazek
 */

/**
 * Vykresli jednoduchym zpusobem tokeny PHP kodu
 *
 * @param {HTMLElement} element
 * @param {string} code
 * @returns {void}
 */
export function paint(element, code) {
    element.replaceChildren();
    const parts = code.split(
        /(<\?php|\b(?:namespace|use|class|static|return|function|final|readonly|private|public|int|void|string|match|default|null|if|declare)\b|'[^']*'|"[^"]*"|\$\w+)/g,
    );
    parts.forEach((s, j) => {
        if (j % 2 === 0) {
            element.append(s);
            return;
        }
        const el = document.createElement(
            s[0] === "$" ? "em" : /^['"]/.test(s) ? "span" : "b",
        );
        el.textContent = s;
        element.append(el);
    });
}
