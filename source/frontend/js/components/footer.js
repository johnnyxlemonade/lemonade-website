/*!
 * Lemonade Footer Navigation
 *
 * Synchronizuje rozbaleni skupin odkazu mezi mobilnim a desktopovym layoutem
 */
import { desktopLayout } from "../shared/breakpoint.js";

const initialized = new WeakSet();

/**
 * Aktivuje responzivni navigaci v zapati
 *
 * @param {HTMLElement} navigation
 * @returns {void}
 */
export function initialize(navigation) {
    if (initialized.has(navigation)) return;

    const groups = [
        ...navigation.querySelectorAll("[data-footer-group]"),
    ].filter((group) => group instanceof HTMLDetailsElement);
    if (groups.length === 0) return;

    initialized.add(navigation);
    const mobileState = new Map(
        groups.map((group) => [group.dataset.footerGroup, group.open]),
    );
    let desktopMode = desktopLayout.matches;
    let synchronizing = false;

    /**
     * Otevre vsechny skupiny pro desktopovy layout
     *
     * @returns {void}
     */
    const showDesktop = () => {
        synchronizing = true;
        groups.forEach((group) => {
            group.open = true;
            const summary = group.querySelector("summary");
            if (summary instanceof HTMLElement) summary.tabIndex = -1;
        });
        synchronizing = false;
    };

    /**
     * Obnovi naposledy znamy stav mobilnich skupin
     *
     * @returns {void}
     */
    const restoreMobile = () => {
        synchronizing = true;
        groups.forEach((group) => {
            group.open = mobileState.get(group.dataset.footerGroup) === true;
            group.querySelector("summary")?.removeAttribute("tabindex");
        });
        synchronizing = false;
    };

    /**
     * Prepne navigaci do aktualniho responzivniho rezimu
     *
     * @param {boolean} useDesktop
     * @returns {void}
     */
    const setMode = (useDesktop) => {
        if (useDesktop === desktopMode) {
            if (useDesktop) showDesktop();
            return;
        }

        if (useDesktop) {
            groups.forEach((group) =>
                mobileState.set(group.dataset.footerGroup, group.open),
            );
            desktopMode = true;
            showDesktop();
            return;
        }

        desktopMode = false;
        restoreMobile();
    };

    groups.forEach((group) => {
        group.addEventListener("toggle", () => {
            if (!synchronizing && !desktopMode) {
                mobileState.set(group.dataset.footerGroup, group.open);
            }
        });
    });

    if (desktopMode) showDesktop();

    desktopLayout.addEventListener("change", (event) => setMode(event.matches));
    window.addEventListener("pageshow", () => setMode(desktopLayout.matches));
}
