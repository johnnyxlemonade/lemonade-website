/*!
 * Lemonade Theme
 *
 * Nastavi barevny rezim pred vykreslenim stranky a obslouzi jeho prepinac
 */

const root = document.documentElement;
const preferenceKey = "lemonade-theme";
const darkColorScheme = window.matchMedia("(prefers-color-scheme: dark)");
let control = null;

/**
 * Nacte platnou rucne ulozenou volbu motivu
 *
 * @returns {"dark"|"light"|null}
 */
function readPreference() {
    try {
        const preference = window.localStorage.getItem(preferenceKey);
        return preference === "dark" || preference === "light"
            ? preference
            : null;
    } catch {
        return null;
    }
}

/**
 * Ulozi rucne zvolenou variantu motivu
 *
 * @param {"dark"|"light"} theme
 * @returns {void}
 */
function savePreference(theme) {
    try {
        window.localStorage.setItem(preferenceKey, theme);
    } catch {
        // Zvoleny motiv zustane aktivni alespon pro aktualni stranku
    }
}

/**
 * Vrati rucni volbu nebo aktualni systemovy motiv
 *
 * @returns {"dark"|"light"}
 */
function resolveTheme() {
    return readPreference() ?? (darkColorScheme.matches ? "dark" : "light");
}

/**
 * Nastavi motiv stranky a pristupny popis prepinace
 *
 * @param {"dark"|"light"} theme
 * @returns {void}
 */
function applyTheme(theme) {
    root.dataset.bsTheme = theme;

    if (control === null) {
        return;
    }

    const label =
        theme === "dark"
            ? control.dataset.themeLightLabel
            : control.dataset.themeDarkLabel;

    if (label !== undefined) {
        control.setAttribute("aria-label", label);
        control.setAttribute("title", label);
    }
}

/**
 * Prepne mezi svetlym a tmavym motivem
 *
 * @returns {void}
 */
function handleControlClick() {
    const theme = root.dataset.bsTheme === "dark" ? "light" : "dark";
    applyTheme(theme);
    savePreference(theme);
}

/**
 * Promitne zmenu systemoveho motivu bez rucne ulozene volby
 *
 * @returns {void}
 */
function handleSystemThemeChange() {
    if (readPreference() === null) {
        applyTheme(resolveTheme());
    }
}

/**
 * Synchronizuje motiv se zmenou v jinem panelu prohlizece
 *
 * @param {StorageEvent} event
 * @returns {void}
 */
function handleStorage(event) {
    if (event.key === preferenceKey) {
        applyTheme(resolveTheme());
    }
}

/**
 * Naproji jediny ovladaci prvek motivu po vytvoreni obsahu stranky
 *
 * @returns {void}
 */
function initializeControl() {
    const element = document.querySelector("[data-theme-control]");
    if (!(element instanceof HTMLButtonElement)) {
        return;
    }

    control = element;
    applyTheme(resolveTheme());
    control.addEventListener("click", handleControlClick);
}

applyTheme(resolveTheme());

if (root.dataset.themeInitialized !== "true") {
    root.dataset.themeInitialized = "true";
    darkColorScheme.addEventListener("change", handleSystemThemeChange);
    window.addEventListener("storage", handleStorage);
    window.addEventListener("pageshow", () => applyTheme(resolveTheme()));

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeControl, {
            once: true,
        });
    } else {
        initializeControl();
    }
}
