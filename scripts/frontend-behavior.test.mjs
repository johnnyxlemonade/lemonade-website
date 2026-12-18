import assert from "node:assert/strict";
import { JSDOM, VirtualConsole } from "jsdom";

let sequence = 0;
let currentDom;

function page(html, url = "https://example.test/") {
    currentDom?.window.close();
    const dom = new JSDOM(html, {
        url,
        pretendToBeVisual: true,
        virtualConsole: new VirtualConsole(),
    });
    currentDom = dom;
    for (const key of [
        "window",
        "document",
        "navigator",
        "location",
        "history",
        "localStorage",
        "Event",
        "KeyboardEvent",
        "Option",
        "Element",
        "Node",
        "DOMException",
        "HTMLElement",
        "HTMLAnchorElement",
        "HTMLButtonElement",
        "HTMLDetailsElement",
        "HTMLFormElement",
        "HTMLImageElement",
        "HTMLInputElement",
        "HTMLSelectElement",
        "HTMLTableElement",
        "SVGElement",
        "StorageEvent",
    ])
        Object.defineProperty(globalThis, key, {
            value: dom.window[key],
            configurable: true,
        });
    globalThis.getSelection = dom.window.getSelection.bind(dom.window);
    globalThis.innerHeight = 800;
    globalThis.addEventListener = dom.window.addEventListener.bind(dom.window);
    return dom;
}

async function load(path) {
    sequence++;
    return import(
        new URL(
            `../source/frontend/js/${path}?test=${sequence}`,
            import.meta.url,
        )
    );
}

page(`<!doctype html><html><body>
  <div data-test-component="first"></div><div data-test-component="second"></div>
  </body></html>`);
const componentLoader = await load("components/component-loader.js");
let componentLoads = 0;
const initializedComponents = [];
await componentLoader.initializeComponents([
    {
        name: "missing",
        selector: "[data-missing-component]",
        load: async () => {
            componentLoads += 1;
            return { initialize() {} };
        },
    },
    {
        name: "test",
        selector: "[data-test-component]",
        load: async () => {
            componentLoads += 1;
            return {
                initialize(element) {
                    initializedComponents.push(element.dataset.testComponent);
                },
            };
        },
    },
]);
assert.equal(componentLoads, 1);
assert.deepEqual(initializedComponents, ["first", "second"]);

page(`<!doctype html><html><body>
  <div data-failing-component><a href="/documentation/">Documentation</a></div>
  <div data-working-component></div></body></html>`);
const importFailure = new Error("import failed");
const reportedFailures = [];
const nativeConsoleError = console.error;
console.error = (...values) => reportedFailures.push(values);
let workingComponentInitialized = false;
await componentLoader.initializeComponents([
    {
        name: "documentation-search",
        selector: "[data-failing-component]",
        load: async () => {
            throw importFailure;
        },
    },
    {
        name: "working-component",
        selector: "[data-working-component]",
        load: async () => ({
            initialize() {
                workingComponentInitialized = true;
            },
        }),
    },
]);
console.error = nativeConsoleError;
assert.equal(workingComponentInitialized, true);
assert.equal(reportedFailures.length, 1);
assert.match(reportedFailures[0][0], /documentation-search/);
assert.equal(reportedFailures[0][1], importFailure);
assert.equal(
    document
        .querySelector("[data-failing-component] a")
        .href.endsWith("/documentation/"),
    true,
);

page(`<!doctype html><html lang="cs"><body>
  <input type="search" value="omezeni"><div data-group id="http"><a data-find="routing" data-doc="documentation.routing">Routing</a></div>
  <div data-group><a data-find="omezeni" data-doc="documentation.limit">Omezeni</a></div>
  <div data-group><a data-find="cache" data-doc="documentation.cache">Cache</a></div>
  <div id="empty" hidden><button>clear</button></div></body></html>`);
const search = document.querySelector("input");
const localSearch = await load("components/search.js");
localSearch.initialize(search);
assert.equal(document.querySelector('[data-doc="documentation.limit"]').hidden, false);
assert.equal(document.querySelector('[data-doc="documentation.routing"]').hidden, true);
search.value = "routing";
search.dispatchEvent(new Event("input"));
assert.equal(
    document.querySelector('[data-doc="documentation.routing"]').hidden,
    false,
);
assert.equal(
    document.querySelector('[data-doc="documentation.cache"]').hidden,
    true,
);
document.querySelector("#empty button").click();
assert.equal(search.value, "");
assert.equal(document.querySelector("#http").hidden, false);

page(`<!doctype html><html lang="cs"><body>
  <input type="search"><div data-group><a data-find="routing">Routing</a></div>
  <div data-group><a data-find="cache">Cache</a></div>
  <div id="empty" hidden><button>clear</button></div></body></html>`);
let releaseLocalSearch;
const delayedLocalSearch = componentLoader.initializeComponents([
    {
        name: "search",
        selector: "input[type=search]",
        load: () =>
            new Promise((resolve) => {
                releaseLocalSearch = resolve;
            }),
    },
]);
const delayedLocalInput = document.querySelector("input");
delayedLocalInput.value = "routing";
delayedLocalInput.dispatchEvent(new Event("input"));
releaseLocalSearch(localSearch);
await delayedLocalSearch;
assert.equal(document.querySelector('[data-find="routing"]').hidden, false);
assert.equal(document.querySelector('[data-find="cache"]').hidden, true);

page(`<!doctype html><html lang="cs"><body>
  <section data-documentation-search data-search-endpoint="/api/documentation/search" data-search-locale="cs"
    data-search-loading="Hledám" data-search-empty="Nic" data-search-error="Chyba" data-search-retry="Znovu">
    <input type="search" data-documentation-query><div data-search-results hidden></div>
    <div data-search-default><a href="/dokumentace/">Přehled</a></div>
  </section></body></html>`);
const nativeSetTimeout = globalThis.setTimeout;
const nativeClearTimeout = globalThis.clearTimeout;
let scheduled;
globalThis.setTimeout = (callback) => {
    scheduled = callback;
    return 1;
};
globalThis.clearTimeout = () => {
    scheduled = undefined;
};
window.setTimeout = globalThis.setTimeout;
window.clearTimeout = globalThis.clearTimeout;
const requests = [];
globalThis.fetch = (url, options) =>
    new Promise((resolve, reject) => {
        requests.push({ url: String(url), options, resolve, reject });
    });
const documentationSearch = await load("components/documentation-search.js");
const documentationRoot = document.querySelector("[data-documentation-search]");
let releaseDocumentationSearch;
const delayedDocumentationSearch = componentLoader.initializeComponents([
    {
        name: "documentation-search",
        selector: "[data-documentation-search]",
        load: () =>
            new Promise((resolve) => {
                releaseDocumentationSearch = resolve;
            }),
    },
]);
const documentationInput = document.querySelector("[data-documentation-query]");
documentationInput.value = "first";
documentationInput.dispatchEvent(new Event("input"));
releaseDocumentationSearch(documentationSearch);
await delayedDocumentationSearch;
documentationSearch.initialize(documentationRoot);
assert.equal(requests.length, 0);
assert.equal(typeof scheduled, "function");
const initialSearch = scheduled;
documentationInput.focus();
initialSearch();
assert.equal(requests.length, 1);
window.dispatchEvent(new Event("pageshow"));
assert.equal(requests.length, 1);
documentationInput.value = "model";
documentationInput.dispatchEvent(new Event("input"));
scheduled();
assert.equal(requests.length, 2);
assert.equal(requests[0].options.signal.aborted, true);
requests[1].resolve({
    ok: true,
    json: async () => ({
        data: {
            results: [
                {
                    id: "documentation.models",
                    title: "Modely",
                    category: "Databáze",
                    section: "Uložení",
                    url: "#model",
                    excerpt: "firstOrCreate",
                },
            ],
        },
    }),
});
await Promise.resolve();
await Promise.resolve();
assert.equal(document.querySelector("[data-search-default]").hidden, true);
assert.equal(
    document
        .querySelector("[data-search-results] a")
        .textContent.includes("Modely"),
    true,
);
assert.equal(window.lemonadeManual, undefined);
const enter = new KeyboardEvent("keydown", {
    key: "Enter",
    bubbles: true,
    cancelable: true,
});
documentationInput.dispatchEvent(enter);
assert.equal(enter.defaultPrevented, true);
assert.equal(location.hash, "#model");
documentationInput.dispatchEvent(
    new KeyboardEvent("keydown", { key: "Escape", bubbles: true }),
);
assert.equal(documentationInput.value, "");
assert.equal(document.querySelector("[data-search-default]").hidden, false);
assert.equal(requests.length, 2);
documentationInput.value = "error";
documentationInput.dispatchEvent(new Event("input"));
scheduled();
requests.at(-1).reject(new Error("offline"));
await Promise.resolve();
await Promise.resolve();
assert.equal(
    document
        .querySelector("[data-search-results]")
        .textContent.includes("Chyba"),
    true,
);
assert.equal(document.querySelector("[data-search-default]").hidden, false);
assert.equal(documentationInput.value, "error");
assert.equal(document.activeElement, documentationInput);
const retryButton = document.querySelector("[data-search-results] button");
assert.ok(retryButton);
retryButton.click();
assert.equal(requests.length, 4);
assert.equal(document.activeElement, documentationInput);
globalThis.setTimeout = nativeSetTimeout;
globalThis.clearTimeout = nativeClearTimeout;

page(`<!doctype html><html><body><pre><code class="sample-code">&lt;?php $value = "first";</code></pre></body></html>`);
const codePaint = await load("components/code-paint.js");
const sampleCode = document.querySelector(".sample-code");
codePaint.initialize(sampleCode);
const paintedNode = sampleCode.firstElementChild;
codePaint.initialize(sampleCode);
assert.equal(sampleCode.firstElementChild, paintedNode);
sampleCode.textContent = '<?php $value = "second";';
codePaint.initialize(sampleCode);
assert.notEqual(sampleCode.firstElementChild, paintedNode);
assert.match(sampleCode.textContent, /second/);

page(
    `<!doctype html><html lang="cs"><body>
  <a data-language-switch href="https://example.test/en/documentation/http/request/">EN</a>
  <footer><a data-language-switch href="https://example.test/en/documentation/http/request/">EN</a></footer>
  </body></html>`,
    "https://example.test/dokumentace/http/request/#server-params",
);
const language = await load("components/language.js");
language.initialize(document.documentElement);
language.initialize(document.documentElement);
assert.deepEqual(
    [...document.querySelectorAll("[data-language-switch]")].map(
        (link) => link.hash,
    ),
    ["#server-params", "#server-params"],
);
location.hash = "#response";
window.dispatchEvent(new Event("hashchange"));
assert.deepEqual(
    [...document.querySelectorAll("[data-language-switch]")].map(
        (link) => link.hash,
    ),
    ["#response", "#response"],
);
window.dispatchEvent(new Event("pageshow"));
assert.deepEqual(
    [...document.querySelectorAll("[data-language-switch]")].map(
        (link) => link.hash,
    ),
    ["#response", "#response"],
);

const themeMediaListeners = new Set();
const themeMedia = {
    matches: false,
    addEventListener: (event, listener) => {
        if (event === "change") themeMediaListeners.add(listener);
    },
    setMatches(matches) {
        this.matches = matches;
        themeMediaListeners.forEach((listener) => listener({ matches }));
    },
};
page(`<!doctype html><html class="no-js"><body>
  <button data-theme-control data-theme-light-label="Switch to light" data-theme-dark-label="Switch to dark">
    <svg class="theme-icon theme-icon-light"></svg><svg class="theme-icon theme-icon-dark"></svg>
  </button>
  </body></html>`);
Object.defineProperty(globalThis, "matchMedia", {
    value: () => themeMedia,
    configurable: true,
});
Object.defineProperty(window, "matchMedia", {
    value: () => themeMedia,
    configurable: true,
});
await load("entries/theme.js");
await load("entries/theme.js");
const themeControl = document.querySelector("[data-theme-control]");
assert.equal(document.documentElement.dataset.bsTheme, "light");
assert.equal(themeControl.getAttribute("aria-label"), "Switch to dark");
assert.equal(themeControl.querySelectorAll(".theme-icon").length, 2);
themeControl.click();
assert.equal(document.documentElement.dataset.bsTheme, "dark");
assert.equal(localStorage.getItem("lemonade-theme"), "dark");
assert.equal(themeControl.getAttribute("aria-label"), "Switch to light");
themeControl.click();
assert.equal(document.documentElement.dataset.bsTheme, "light");
localStorage.removeItem("lemonade-theme");
themeMedia.setMatches(true);
assert.equal(document.documentElement.dataset.bsTheme, "dark");
assert.equal(themeMediaListeners.size, 1);

const featureDetection = await import(
    new URL(
        `../source/frontend/js/components/feature-detection.js?test=${++sequence}`,
        import.meta.url,
    )
);
featureDetection.initialize(document.documentElement);
assert.equal(document.documentElement.classList.contains("no-js"), false);
assert.equal(document.documentElement.classList.contains("js"), true);

const footerMediaListeners = new Set();
const footerMedia = {
    matches: false,
    addEventListener: (event, listener) => {
        if (event === "change") footerMediaListeners.add(listener);
    },
    setMatches(matches) {
        this.matches = matches;
        footerMediaListeners.forEach((listener) => listener({ matches }));
    },
};
page(`<!doctype html><html><body><footer><nav data-footer-navigation>
  <details data-footer-group="framework"><summary>Framework</summary><a href="/features/">Features</a></details>
  <details data-footer-group="developers" open><summary>For developers</summary><a href="/documentation/">Documentation</a></details>
  <details data-footer-group="project"><summary>Project</summary><a href="/about/">About</a></details>
  </nav></footer></body></html>`);
Object.defineProperty(globalThis, "getComputedStyle", {
    value: window.getComputedStyle.bind(window),
    configurable: true,
});
Object.defineProperty(globalThis, "matchMedia", {
    value: () => footerMedia,
    configurable: true,
});
const footer = await load("components/footer.js");
const footerNavigation = document.querySelector("[data-footer-navigation]");
footer.initialize(footerNavigation);
footer.initialize(footerNavigation);
const footerGroups = [...document.querySelectorAll("[data-footer-group]")];
assert.deepEqual(
    footerGroups.map((group) => group.open),
    [false, true, false],
);
footerGroups[0].open = true;
footerGroups[0].dispatchEvent(new Event("toggle"));
footerGroups[1].open = false;
footerGroups[1].dispatchEvent(new Event("toggle"));
footerMedia.setMatches(true);
assert.deepEqual(
    footerGroups.map((group) => group.open),
    [true, true, true],
);
assert.deepEqual(
    footerGroups.map((group) => group.querySelector("summary").tabIndex),
    [-1, -1, -1],
);
footerMedia.setMatches(false);
assert.deepEqual(
    footerGroups.map((group) => group.open),
    [true, false, false],
);
assert.deepEqual(
    footerGroups.map((group) =>
        group.querySelector("summary").hasAttribute("tabindex"),
    ),
    [false, false, false],
);
assert.equal(footerMediaListeners.size, 1);

page(
    '<!doctype html><html lang="en"><body><button class="copy" data-target="code"></button><code id="code">echo 1;</code><div id="message"></div></body></html>',
);
globalThis.setTimeout = () => 1;
globalThis.clearTimeout = () => {};
let copied = "";
Object.defineProperty(navigator, "clipboard", {
    value: { writeText: async (value) => (copied = value) },
});
const clipboard = await load("components/clipboard.js");
clipboard.initialize(document.querySelector(".copy"));
document.querySelector(".copy").click();
await Promise.resolve();
assert.equal(copied, "echo 1;");
assert.match(document.querySelector("#message").textContent, /Copied/);

page(`<!doctype html><html><body>
  <button data-runtime="php" aria-pressed="false"></button><button data-runtime="json" aria-pressed="false"></button>
  <div><span data-branch="php"></span><span data-branch="json"></span></div>
  <section data-panel="php"></section><section data-panel="json"></section></body></html>`);
const runtime = await load("components/runtime.js");
runtime.initialize(document.body);
const runtimeButtons = document.querySelectorAll("[data-runtime]");
runtimeButtons[1].click();
assert.equal(runtimeButtons[1].getAttribute("aria-pressed"), "true");
assert.equal(document.querySelector('[data-panel="php"]').hidden, true);
assert.equal(document.querySelector('[data-panel="json"]').hidden, false);

page(`<!doctype html><html lang="cs"><body><div id="upload-demo" hidden>
  <select id="upload-size"><option value="6">6</option></select><button id="upload-action"></button><button id="upload-reset"></button>
  <div id="upload-track"></div><span id="upload-status"></span><span id="upload-count"></span><span id="upload-bytes"></span></div></body></html>`);
const upload = await import(
    new URL(
        `../source/frontend/js/demos/upload.js?test=${++sequence}`,
        import.meta.url,
    )
);
const uploadRoot = document.querySelector("#upload-demo");
upload.initialize(uploadRoot);
upload.initialize(uploadRoot);
const uploadAction = document.querySelector("#upload-action");
uploadAction.click();
uploadAction.click();
assert.match(
    document.querySelector("#upload-status").textContent,
    /část|part/i,
);
uploadAction.click();
assert.equal(document.querySelector("#upload-size").disabled, true);
document.querySelector("#upload-reset").click();
assert.equal(document.querySelector("#upload-size").disabled, false);

page(`<!doctype html><html lang="en"><body><div id="catalog-demo" hidden>
  <div id="book-editor"></div><div id="book-scroll"><table id="book-table"><thead></thead><tbody></tbody></table></div>
  <div id="field-options"></div><select id="publisher-filter"></select>
  <details id="add-field"><form id="field-form"><input id="field-name"><select id="field-type"><option value="text">text</option></select><button>add</button></form></details>
  <button id="demo-reset"></button><div id="catalog-message"></div></div></body></html>`);
const publications = await load("demos/publications.js");
const publicationsRoot = document.querySelector("#catalog-demo");
publications.initialize(publicationsRoot);
publications.initialize(publicationsRoot);
const initialFields = document.querySelectorAll("#field-options input").length;
document.querySelector("#field-name").value = "Subtitle";
document
    .querySelector("#field-form")
    .dispatchEvent(new Event("submit", { bubbles: true, cancelable: true }));
assert.equal(
    document.querySelectorAll("#field-options input").length,
    initialFields + 1,
);
assert.ok(document.querySelector("#publication-extra5"));
document.querySelector("#demo-reset").click();
assert.equal(
    document.querySelectorAll("#field-options input").length,
    initialFields,
);
assert.equal(document.querySelector("#publication-extra5"), null);

page(`<!doctype html><html><body><div class="file-tabs" hidden>
  <button aria-controls="tab-a"></button><button aria-controls="tab-b"></button></div>
  <div id="tab-a"></div><div id="tab-b"></div></body></html>`);
const fileTabs = await load("components/file-tabs.js");
fileTabs.initialize(document.querySelector(".file-tabs"));
const tabButtons = document.querySelectorAll(".file-tabs button");
tabButtons[1].click();
assert.equal(document.querySelector("#tab-a").hidden, true);
assert.equal(document.querySelector("#tab-b").hidden, false);
window.dispatchEvent(new Event("pageshow"));
assert.equal(document.querySelectorAll(".file-tabs button").length, 2);

console.log(
    "Search, language, clipboard, upload, publication fields/reset and tabs passed",
);
