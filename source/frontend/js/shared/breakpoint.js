/*!
 * Lemonade Breakpoints
 *
 * Sdili stav desktopoveho Bootstrap layoutu
 */
const lgBreakpoint = getComputedStyle(document.documentElement)
    .getPropertyValue("--bs-breakpoint-lg")
    .trim();
export const desktopLayout = matchMedia("(min-width: " + lgBreakpoint + ")");
