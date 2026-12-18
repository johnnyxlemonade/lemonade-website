/*!
 * Lemonade Frontend Entry
 *
 * Inicializuje spolecne prvky a nacita volitelne komponenty podle DOM
 */
import { initialize as initializeFeatureDetection } from "../components/feature-detection.js";
import { initialize as initializeFooter } from "../components/footer.js";
import { initialize as initializeLanguage } from "../components/language.js";
import { initialize as initializeNavigation } from "../components/navigation.js";
import { initializeComponents } from "../components/component-loader.js";

initializeFeatureDetection(document.documentElement);
initializeLanguage(document.documentElement);

const navigation = document.getElementById("nav");
if (navigation instanceof HTMLElement) initializeNavigation(navigation);

const footer = document.querySelector("[data-footer-navigation]");
if (footer instanceof HTMLElement) initializeFooter(footer);

void initializeComponents([
    {
        name: "clipboard",
        selector: ".copy",
        load: () => import("../components/clipboard.js"),
    },
    {
        name: "search",
        selector: "input[type=search]:not([data-documentation-query])",
        load: () => import("../components/search.js"),
    },
    {
        name: "documentation-search",
        selector: "[data-documentation-search]",
        load: () => import("../components/documentation-search.js"),
    },
    {
        name: "code-paint",
        selector: "pre .sample-code",
        load: () => import("../components/code-paint.js"),
    },
    {
        name: "file-tabs",
        selector: ".file-tabs, [data-variants]",
        load: () => import("../components/file-tabs.js"),
    },
    {
        name: "manual-toc",
        selector: ".manual-toc",
        load: () => import("../components/manual-toc.js"),
    },
    {
        name: "runtime",
        selector: ".runtime-switch",
        load: () => import("../components/runtime.js"),
    },
    {
        name: "contact-project",
        selector: "#issue-project",
        load: () => import("../components/contact-project.js"),
    },
    {
        name: "photo-gallery",
        selector: "[data-component-photo-gallery]",
        load: () => import("../components/photo-gallery.js"),
    },
    {
        name: "article-api",
        selector: "#priklad",
        load: () => import("../demos/article-api.js"),
    },
    {
        name: "publications",
        selector: "#catalog-demo",
        load: () => import("../demos/publications.js"),
    },
    {
        name: "upload",
        selector: "#upload-demo",
        load: () => import("../demos/upload.js"),
    },
    {
        name: "rate-limit",
        selector: "#limit-demo",
        load: () => import("../demos/rate-limit.js"),
    },
    {
        name: "email-demo",
        selector: "[data-email-demo]",
        load: () => import("../components/email-demo.js"),
    },
]);
