/*!
 * Lemonade Article API Demo
 *
 * Prepina soubory a odpovedi ukazkoveho clankoveho API
 */
import { byId } from "../shared/dom.js";
import { paint } from "../shared/paint.js";
import { cs, en } from "../locales/article.js";
const text = document.documentElement.lang === "en" ? en : cs;
const initialized = new WeakSet();
const examples = [
    [
        "app/Config/Routing.php",
        String.raw`<?php
declare(strict_types=1);

use App\Controllers\ArticleController;
use Lemonade\Framework\Routing\ControllerAction;
use Lemonade\Framework\Routing\Router;

return static function (Router $router): void {
    $router->get(
        '/api/articles/{id}',
        ControllerAction::for(
            ArticleController::class, 'show'
        )
    );
};`,
        text.route,
    ],
    [
        "app/Controllers/ArticleController.php",
        String.raw`<?php
namespace App\Controllers;

use App\Services\ArticleService;
use Lemonade\Framework\Http\Response\Responses;
use Psr\Http\Message\ResponseInterface;

final readonly class ArticleController
{
    public function __construct(
        private ArticleService $articles,
        private Responses $responses
    ) {}

    public function show(int $id): ResponseInterface
    {
        $item = $this->articles->find($id);
        if ($item === null) {
            return $this->responses->json(
                ['error' => '${text.notFound}'], 404
            );
        }
        return $this->responses->json(['data' => $item]);
    }
}`,
        text.controller,
    ],
    [
        "app/Services/ArticleService.php",
        String.raw`<?php
namespace App\Services;

use App\Models\Article;

final class ArticleService
{
    public function find(int $id): ?Article
    {
        return match ($id) {
            42 => new Article(42, '${text.articleTitle}'),
            default => null,
        };
    }
}`,
        text.service,
    ],
    [
        "app/Models/Article.php",
        String.raw`<?php
namespace App\Models;

final readonly class Article
{
    public function __construct(
        public int $id,
        public string $title
    ) {}
}`,
        text.model,
    ],
    [
        "GET /api/articles/42",
        `HTTP/1.1 200 OK
Content-Type: application/json

{
    "data": {
        "id": 42,
        "title": "${text.articleTitle}"
    }
}`,
        text.ok,
    ],
    [
        "GET /api/articles/99",
        `HTTP/1.1 404 Not Found
Content-Type: application/json

{
    "error": "${text.notFound}"
}`,
        text.missing,
    ],
];
/**
 * Aktivuje ukazku clankoveho API
 *
 * @param {HTMLElement} root
 * @returns {void}
 */
export function initialize(root) {
    if (initialized.has(root)) return;

    const file = byId("file");
    const source = byId("source");
    const note = byId("note");
    const responses = byId("responses");
    const request = root.querySelector(".story p");
    if (
        !(file instanceof HTMLElement) ||
        !(source instanceof HTMLElement) ||
        !(note instanceof HTMLElement) ||
        !(responses instanceof HTMLElement) ||
        !(request instanceof HTMLElement)
    )
        return;

    initialized.add(root);
    const steps = [...root.querySelectorAll(".choices button")].filter(
        (button) => button instanceof HTMLButtonElement,
    );
    const statuses = [...responses.querySelectorAll("button")].filter(
        (button) => button instanceof HTMLButtonElement,
    );

    /**
     * Zobrazi jeden soubor nebo odpoved ukazky
     *
     * @param {number} index
     * @returns {void}
     */
    function show(index) {
        const [filename, code, description] = examples[index];
        file.textContent = index < 4 ? filename : "application/json";
        request.textContent =
            index === 5 ? "GET /api/articles/99" : "GET /api/articles/42";
        paint(source, code);
        note.textContent = description;
        steps.forEach((button, stepIndex) =>
            button.setAttribute(
                "aria-pressed",
                String(stepIndex === Math.min(index, 4)),
            ),
        );
        responses.hidden = index < 4;
        statuses.forEach((button, statusIndex) =>
            button.setAttribute(
                "aria-pressed",
                String(index === statusIndex + 4),
            ),
        );
    }

    steps.forEach((button, index) =>
        button.addEventListener("click", () => show(index)),
    );
    statuses.forEach((button, index) =>
        button.addEventListener("click", () => show(index + 4)),
    );
    if (steps.length > 0) show(0);
}
