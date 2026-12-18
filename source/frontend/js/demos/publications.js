/*!
 * Lemonade Publications Demo
 *
 * Simuluje konfigurovatelny editor a tabulku publikaci
 */
import { byId } from "../shared/dom.js";
import { cs, en } from "../locales/catalog.js";
const text = document.documentElement.lang === "en" ? en : cs;
const initialized = new WeakSet();

/**
 * Vytvori HTML prvek s volitelnym textem
 *
 * @param {string} tag
 * @param {string} [textContent]
 * @returns {HTMLElement}
 */
const el = (tag, textContent) => {
    const node = document.createElement(tag);
    if (textContent !== undefined) node.textContent = textContent;
    return node;
};
/**
 * Aktivuje interaktivni editor publikaci
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const editor = byId("book-editor");
    const grid = byId("book-table");
    const picker = byId("field-options");
    const filter = byId("publisher-filter");
    const form = byId("field-form");
    const name = byId("field-name");
    const details = byId("add-field");
    const message = byId("catalog-message");
    if (
        !(editor instanceof HTMLElement) ||
        !(grid instanceof HTMLTableElement) ||
        !(picker instanceof HTMLElement) ||
        !(filter instanceof HTMLSelectElement) ||
        !(form instanceof HTMLFormElement) ||
        !(name instanceof HTMLInputElement) ||
        !(details instanceof HTMLDetailsElement) ||
        !(message instanceof HTMLElement)
    )
        return;

    initialized.add(root);

    /**
     * Zobrazi stavovou zpravu ukazky
     *
     * @param {string} value
     * @returns {void}
     */
    const tell = (value) => {
        message.textContent = value;
    };
    const publishers = { north: text.north, river: text.river, oak: text.oak };
    const choices = {
        relation: publishers,
        boolean: { yes: text.yes, no: text.no },
    };
    const fixed = {
        id: "title",
        label: text.title,
        kind: "text",
        active: true,
    };
    const presets = [
        { id: "year", label: text.year, kind: "integer", active: true },
        { id: "pages", label: text.pages, kind: "integer", active: true },
        { id: "publisher", label: text.publisher, kind: "relation" },
        { id: "isbn", label: "ISBN", kind: "text" },
        { id: "sold", label: text.sold, kind: "boolean" },
    ];
    const sample = [
        {
            title: text.bookCity,
            year: "2025",
            pages: "184",
            publisher: "north",
            isbn: "978-80-000-0142-8",
            sold: "no",
        },
        {
            title: text.bookCliffs,
            year: "2023",
            pages: "96",
            publisher: "river",
            isbn: "978-80-000-0114-5",
            sold: "yes",
        },
        {
            title: text.bookHouses,
            year: "2026",
            pages: "248",
            publisher: "north",
            isbn: "978-80-000-0186-2",
            sold: "no",
        },
        {
            title: text.bookRoads,
            year: "2024",
            pages: "152",
            publisher: "oak",
            isbn: "978-80-000-0121-3",
            sold: "no",
        },
    ];
    let fields;
    let books;
    let current;

    /**
     * Vrati pole zobrazena v editoru a tabulce
     *
     * @returns {object[]}
     */
    const activeFields = () => [
        fixed,
        ...fields.filter((field) => field.active),
    ];

    /**
     * Overi zda publikace odpovida filtru vydavatele
     *
     * @param {object} book
     * @returns {boolean}
     */
    const isVisible = (book) =>
        !filter.value || book.publisher === filter.value;

    /**
     * Vrati zobrazovany nazev publikace
     *
     * @param {object} book
     * @returns {string}
     */
    const bookTitle = (book) => book.title.trim() || text.untitled;

    /**
     * Prida polozky do vyberoveho pole
     *
     * @param {HTMLSelectElement} select
     * @param {object} values
     * @returns {void}
     */
    function addOptions(select, values) {
        for (const [id, label] of Object.entries(values))
            select.add(new Option(label, id));
    }
    addOptions(filter, { "": text.publishers, ...publishers });

    /**
     * Vykresli prepinac jednoho volitelneho pole
     *
     * @param {object} field
     * @returns {void}
     */
    function renderField(field) {
        const row = el("label");
        const check = el("input");
        check.type = "checkbox";
        check.checked = !!field.active;
        check.setAttribute("aria-label", field.label);
        check.setAttribute("aria-controls", "book-editor book-table");
        const type = el("code", field.kind);
        type.setAttribute("aria-hidden", "true");
        row.append(check, el("span", field.label), type);
        check.addEventListener("change", () => {
            field.active = check.checked;
            refresh(field.active ? field.id : "");
            tell(
                field.label +
                    (field.active ? text.fieldAdded : text.fieldHidden),
            );
        });
        picker.append(row);
    }

    /**
     * Vykresli editor aktualni publikace
     *
     * @returns {void}
     */
    function renderEditor() {
        editor.replaceChildren();
        const book = books[current];
        for (const { id, label, kind } of activeFields()) {
            const col = el("div");
            col.className = id === "title" ? "col-12" : "col-sm-6";
            const caption = el("label", label);
            const select = choices[kind];
            const control = el(select ? "select" : "input");
            control.id = "publication-" + id;
            caption.htmlFor = control.id;
            if (select) {
                control.className = "form-select";
                if (!book[id]) control.add(new Option(text.select, ""));
                addOptions(control, select);
            } else {
                control.className = "form-control";
                control.type = kind === "integer" ? "number" : kind;
                if (kind === "integer") {
                    control.step = "1";
                    if (id === "pages" || id === "year") control.min = "1";
                    if (id === "year") control.max = "9999";
                }
                control.maxLength = id === "title" ? 255 : 96;
                control.autocomplete = "off";
            }
            control.value = book[id] ?? "";
            control.addEventListener(select ? "change" : "input", () => {
                if (!control.validity.valid) return;
                book[id] = control.value;
                if (!isVisible(book)) filter.value = "";
                renderGrid(id);
            });
            control.addEventListener("change", () => {
                if (!control.validity.valid) {
                    control.reportValidity();
                    control.value = book[id] ?? "";
                }
            });
            col.append(caption, control);
            editor.append(col);
        }
    }

    /**
     * Zformatuje hodnotu publikace pro tabulku
     *
     * @param {object} book
     * @param {object} field
     * @returns {string}
     */
    function formatted(book, field) {
        const value = book[field.id];
        if (!value) return "—";
        if (field.kind === "date")
            return new Date(value + "T00:00:00").toLocaleDateString(
                text.dateLocale,
            );
        return choices[field.kind]?.[value] ?? value;
    }

    /**
     * Vykresli tabulku publikaci a zachova viditelnost zmeneneho sloupce
     *
     * @param {string} changed
     * @returns {void}
     */
    function renderGrid(changed) {
        const columns = activeFields();
        const header = el("tr");
        for (const field of columns) {
            const th = el("th", field.label);
            th.scope = "col";
            header.append(th);
        }
        grid.tHead.replaceChildren(header);
        const body = grid.tBodies[0];
        body.replaceChildren();
        books.forEach((book, index) => {
            if (!isVisible(book)) return;
            const row = body.insertRow();
            const choose = el("button", bookTitle(book));
            choose.type = "button";
            row.dataset.book = index;
            choose.setAttribute("aria-controls", "book-editor");
            choose.addEventListener("click", () => {
                current = index;
                renderEditor();
                markCurrent();
                byId("publication-title")?.focus();
                tell(text.editing + bookTitle(book) + ".");
            });
            const heading = el("th");
            heading.scope = "row";
            heading.append(choose);
            row.append(heading);
            for (const field of columns.slice(1)) {
                const cell = row.insertCell();
                cell.dataset.label = field.label;
                cell.append(el("span", formatted(book, field)));
            }
        });
        /**
         * Oznaci aktualne editovanou publikaci
         *
         * @returns {void}
         */
        function markCurrent() {
            [...body.querySelectorAll("button")].forEach((btn) => {
                const selected =
                    Number(btn.closest("tr").dataset.book) === current;
                btn.setAttribute("aria-pressed", String(selected));
                btn.closest("tr").classList.toggle("is-current", selected);
            });
        }
        markCurrent();
        const col = columns.findIndex((field) => field.id === changed);
        const region = byId("book-scroll");
        if (col >= 0 && region instanceof HTMLElement) {
            const th = header.cells[col];
            const start = th.offsetLeft - header.cells[0].offsetWidth;
            const end = th.offsetLeft + th.offsetWidth;
            if (col === 0 || start < region.scrollLeft)
                region.scrollLeft = Math.max(0, start);
            else if (end > region.scrollLeft + region.clientWidth)
                region.scrollLeft = end - region.clientWidth;
        }
    }

    /**
     * Obnovi editor i tabulku po zmene konfigurace
     *
     * @param {string} changed
     * @returns {void}
     */
    function refresh(changed) {
        filter.hidden = !fields.find((field) => field.id === "publisher")
            .active;
        if (filter.hidden) filter.value = "";
        renderEditor();
        renderGrid(changed);
    }

    filter.addEventListener("change", () => {
        if (!isVisible(books[current])) current = books.findIndex(isVisible);
        refresh("publisher");
        tell(
            text.shown +
                books.filter(isVisible).length +
                text.editingAfterCount +
                bookTitle(books[current]) +
                ".",
        );
    });

    name.addEventListener("input", () => name.setCustomValidity(""));
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        const label = name.value.trim().replace(/\s+/g, " ");
        const duplicate = [fixed, ...fields].some(
            (item) =>
                item.label.localeCompare(label, text.locale, {
                    sensitivity: "accent",
                }) === 0,
        );
        if (!label || duplicate) {
            name.setCustomValidity(
                !label ? text.missingLabel : text.duplicateLabel,
            );
            name.reportValidity();
            return;
        }
        const field = {
            id: "extra" + fields.length,
            kind: byId("field-type")?.value ?? "text",
            label,
            active: true,
        };
        fields.push(field);
        renderField(field);
        form.reset();
        details.open = false;
        refresh(field.id);
        byId("publication-" + field.id)?.focus();
        tell(label + text.fieldAdded);
    });

    /**
     * Obnovi puvodni pole a publikace ukazky
     *
     * @returns {void}
     */
    function reset() {
        fields = presets.map((field) => ({ ...field }));
        books = sample.map((book) => ({ ...book }));
        current = 0;
        filter.value = "";
        name.setCustomValidity("");
        form.reset();
        details.open = false;
        picker.replaceChildren();
        fields.forEach(renderField);
        refresh("title");
    }
    byId("demo-reset")?.addEventListener("click", () => {
        reset();
        picker.querySelector("input")?.focus();
        tell(text.reset);
    });
    root.hidden = false;
    reset();
}
