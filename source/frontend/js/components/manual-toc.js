/*!
 * Lemonade Manual Table of Contents
 *
 * Oznacuje kapitolu odpovidajici aktualni pozici dokumentu
 */
const initialized = new WeakSet();

/**
 * Aktivuje sledovani nadpisu pro obsah prirucky
 *
 * @param {HTMLElement} navigation
 * @returns {void}
 */
export function initialize(navigation) {
    if (
        initialized.has(navigation) ||
        document.querySelector("[data-variants]") !== null
    )
        return;

    const links = [...navigation.querySelectorAll("a")].filter(
        (link) => link instanceof HTMLAnchorElement,
    );
    const headings = links.map((link) =>
        document.getElementById(link.hash.slice(1)),
    );
    if (
        links.length === 0 ||
        headings.some((heading) => !(heading instanceof HTMLElement))
    )
        return;

    initialized.add(navigation);

    /**
     * Oznaci odkaz na posledni dosazeny nadpis
     *
     * @returns {void}
     */
    const mark = () => {
        const atEnd =
            window.scrollY + window.innerHeight >=
            document.documentElement.scrollHeight - 3;
        const position = atEnd
            ? headings.length - 1
            : Math.max(
                  0,
                  headings.findLastIndex(
                      (heading) =>
                          heading.getBoundingClientRect().top <=
                          window.innerHeight / 4,
                  ),
              );

        links.forEach((link, index) => {
            if (position === index) {
                link.setAttribute("aria-current", "location");
            } else {
                link.removeAttribute("aria-current");
            }
        });
    };

    window.addEventListener("scroll", mark, { passive: true });
    window.addEventListener("resize", mark);
    window.addEventListener("pageshow", mark);
    mark();
}
