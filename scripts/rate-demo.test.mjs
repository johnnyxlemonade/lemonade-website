import { buildSync } from "esbuild";
import { strict as assert } from "node:assert";
import { runInNewContext } from "node:vm";

// Exercise the production handlers with a deterministic clock, including late wake-ups.
for (const en of [false, true]) {
    const script = buildSync({
        stdin: {
            contents: `import { initialize } from "./source/frontend/js/demos/rate-limit.js";
        const root = document.getElementById("limit-demo");
        initialize(root);
        initialize(root);`,
            resolveDir: ".",
        },
        bundle: true,
        write: false,
        format: "iife",
    }).outputFiles[0].text;
    const accepted = en ? "Accepted " : "Přijato ";
    const handlers = {},
        fields = {},
        log = [];
    let time = 0,
        timer;
    const el = (id) =>
        (fields[id] ??= {
            dataset: {},
            setAttribute() {},
            addEventListener(event, action) {
                assert.equal(
                    handlers[id + ":" + event],
                    undefined,
                    `duplicate handler ${id}:${event}`,
                );
                handlers[id + ":" + event] = action;
            },
            replaceChildren(...items) {
                this.children = items;
            },
            append(row) {
                this.children.push(row);
            },
            querySelectorAll() {
                return [];
            },
            querySelector() {
                return el("input");
            },
        });
    const sandbox = {
        document: {
            getElementById: el,
            querySelector: (selector) =>
                selector.startsWith("#") ? el(selector.slice(1)) : null,
            createElement: () => ({ style: {} }),
            addEventListener: () => {},
            documentElement: { lang: en ? "en" : "cs", scrollHeight: 1000 },
            querySelectorAll: () => [],
        },
        getComputedStyle: () => ({ getPropertyValue: () => "992px" }),
        matchMedia: () => ({ matches: false }),
        window: { addEventListener: () => {}, scrollY: 0 },
        innerHeight: 700,
        performance: { now: () => time },
        setTimeout(fn, delay) {
            timer = { fn, at: time + delay };
        },
        clearTimeout() {
            timer = null;
        },
    };
    const field = (key) => el("limit-" + key);
    const click = (key) => handlers["limit-" + key + ":click"]();
    const value = (key) => field(key).textContent;
    const advance = (target) => {
        time = target;
        if (timer && timer.at <= time) timer.fn();
    };
    const history = () => field("log").children.map((row) => row.textContent);
    el("upload-size").value = 8;
    field("max").value = 3;
    field("seconds").value = 15;
    runInNewContext(script, sandbox);
    for (const max of [2, 3, 5, 10]) {
        for (const seconds of [5, 15, 30, 60]) {
            const period = seconds * 1000;
            field("max").value = max;
            field("seconds").value = seconds;
            handlers["limit-seconds:change"]();
            assert.equal(value("left"), accepted + "0 / " + max);
            assert.equal(timer, null);
            const start = time;
            for (let n = 1; n <= max; n++) {
                click("action");
                assert.match(value("status"), /HTTP 200/);
            }
            advance(start + period - 1);
            click("action");
            assert.match(history().at(-1), /HTTP 429 .*Retry-After: 1$/);
            advance(start + period);
            assert.equal(timer, null);
            advance(time + period * 2);
            click("action");
            assert.match(value("clock"), en ? /^Window 2/ : /^2\. okno/);
            assert.equal(value("left"), accepted + "1 / " + max);
            click("series");
            assert.equal(field("action").disabled, true);
            const batch = time;
            advance(batch + period - 1);
            assert.equal(value("left"), accepted + max + " / " + max);
            assert.match(history().at(-1), /429/);
            advance(batch + period);
            assert.equal(field("action").disabled, false);
            assert.match(
                history().at(-1),
                en ? /Window 2 .*200 OK/ : /2\. okno .*200 OK/,
            );
            advance(batch + period * 3);
            assert.equal(timer, null);
            assert.equal(history().length, 3);
            click("series");
            click("series");
            advance(time + period * 3);
            assert.equal(history().length, 1);
            click("series");
            click("reset");
            assert.deepEqual(history(), log);
            assert.equal(timer, null);
        }
    }
}
console.log(
    "Both languages, 16 rate-limit settings: manual, auto, expiry, retry, stop and reset passed",
);
