/*!
 * Lemonade Upload Demo
 *
 * Simuluje prerusitelne nahravani souboru po castech
 */
import { byId as el } from "../shared/dom.js";
import { segments } from "../shared/segments.js";
import { cs, en } from "../locales/upload.js";
const text = document.documentElement.lang === "en" ? en : cs;
const initialized = new WeakSet();

/**
 * Spusti lokalni simulaci prenosu a zachova posledni potvrzeny offset
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const size = el("upload-size");
    const action = el("upload-action");
    const track = el("upload-track");
    const status = el("upload-status");
    const count = el("upload-count");
    const bytes = el("upload-bytes");
    const resetButton = el("upload-reset");
    if ([size, action, track, status, count, bytes, resetButton].includes(null))
        return;
    initialized.add(root);

    const partSize = 2;
    let total;
    let confirmed;
    let parts;
    let state;
    let timer;

    /**
     * Vrati vizualni stav jedne casti prenosu
     *
     * @param {number} index
     * @returns {string}
     */
    function partState(index) {
        if (index < confirmed) return "done";
        if (index > confirmed) return "";
        if (state === "sending") return "pending";
        if (state === "paused") return "retry";
        return "";
    }

    /**
     * Vykresli aktualni stav prenosu
     *
     * @returns {void}
     */
    function draw() {
        const transferred = Math.min(confirmed * partSize, total);
        count.textContent = text.chunks + confirmed + text.of + parts.length;
        bytes.textContent = transferred + text.of + total + " MiB";
        track.setAttribute("aria-valuenow", transferred);
        track.setAttribute(
            "aria-valuetext",
            transferred + text.of + total + " MiB",
        );
        parts.forEach((part, index) => {
            part.className = partState(index);
        });
    }

    /**
     * Obnovi prenos podle aktualni zvolene velikosti
     *
     * @returns {void}
     */
    function reset() {
        clearTimeout(timer);
        total = Number(size.value);
        confirmed = 0;
        state = "idle";
        parts = segments(track, Math.ceil(total / partSize));
        const last = total % partSize || partSize;
        const finalPart = parts.at(-1);
        if (finalPart !== undefined) finalPart.style.flexGrow = last / partSize;
        track.setAttribute("aria-valuemax", total);
        size.disabled = false;
        action.textContent = text.start;
        status.textContent = text.lastSize + last + " MiB.";
        draw();
    }

    /**
     * Naplanuje potvrzeni dalsi casti prenosu
     *
     * @returns {void}
     */
    function schedulePart() {
        timer = setTimeout(
            () => {
                confirmed += 1;
                if (confirmed === parts.length) {
                    state = "done";
                    size.disabled = false;
                    action.textContent = text.restart;
                    status.textContent = text.complete;
                } else {
                    schedulePart();
                }
                draw();
            },
            Math.max(230, Math.min(1050, 9000 / parts.length)),
        );
    }
    action.addEventListener("click", () => {
        if (state === "sending") {
            clearTimeout(timer);
            state = "paused";
            action.textContent = text.resume;
            status.textContent =
                text.interrupted + (confirmed + 1) + text.resend;
        } else {
            if (state === "done") reset();
            status.textContent =
                state === "paused"
                    ? text.resuming + confirmed * partSize + text.stored
                    : text.sending;
            state = "sending";
            size.disabled = true;
            action.textContent = text.pause;
            schedulePart();
        }
        draw();
    });
    resetButton.addEventListener("click", reset);
    size.addEventListener("change", reset);
    reset();
    root.hidden = false;
}
