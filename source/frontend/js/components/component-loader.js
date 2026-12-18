/*!
 * Lemonade Frontend Component Loader
 *
 * Nacita pouze komponenty pritomne v aktualnim dokumentu
 */

/**
 * Najde HTML koreny komponenty v zadanem kontejneru
 *
 * @param {ParentNode} container
 * @param {string} selector
 * @returns {HTMLElement[]}
 */
function findElements(container, selector) {
    return [...container.querySelectorAll(selector)].filter(
        (element) => element instanceof HTMLElement,
    );
}

/**
 * Zapise chybu jedne komponenty bez preruseni inicializace ostatnich
 *
 * @param {string} name
 * @param {unknown} cause
 * @returns {void}
 */
function reportFailure(name, cause) {
    console.error(
        `Inicializace frontendove komponenty "${name}" selhala.`,
        cause,
    );
}

/**
 * Nacte a inicializuje komponenty pritomne v dokumentu
 *
 * @param {Array<{ name: string, selector: string, load: () => Promise<object> }>} definitions
 * @param {ParentNode} [container]
 * @returns {Promise<void>}
 */
export async function initializeComponents(definitions, container = document) {
    await Promise.all(
        definitions.map(async ({ name, selector, load }) => {
            const elements = findElements(container, selector);
            if (elements.length === 0) return;

            try {
                const module = await load();
                await Promise.all(
                    elements.map((element) => module.initialize(element)),
                );
            } catch (cause) {
                reportFailure(name, cause);
            }
        }),
    );
}
