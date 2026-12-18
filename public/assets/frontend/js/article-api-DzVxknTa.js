import{t as e}from"./dom-BPagW8u8.js";import{t}from"./paint-DfUHG3si.js";var n=document.documentElement.lang===`en`?{route:`This route matches the GET request. ArticleController::show() receives 42 from the URL as $id.`,notFound:`Article not found`,controller:`The controller calls find($id). A null result returns a 404. Otherwise the article goes in the data field.`,articleTitle:`New timetable`,service:`This example stores a single article with ID 42. The method can read from a database later without changing the controller.`,model:`The article has two public properties, so both id and title appear in the JSON response.`,ok:`Article 42 returns a 200 and the title. Choose 404 to see what happens with ID 99.`,missing:`There is no article 99. The API returns a 404 with a message in the error field.`}:{route:`Routa odpovídá požadavku GET. Číslo 42 z adresy dostane metoda ArticleController::show() jako parametr $id.`,notFound:`Článek nenalezen`,controller:`Controller zavolá find($id). Pokud dostane null, vrátí chybu 404. Jinak pošle klientovi článek v poli data.`,articleTitle:`Nový jízdní řád`,service:`V ukázce je uložený jediný článek s ID 42. Stejná metoda může později číst z databáze, aniž by se měnil controller.`,model:`Článek má dvě veřejné vlastnosti. V odpovědi JSON se proto objeví id a title.`,ok:`Pro ID 42 vrací API stav 200 a název článku. Pod záložkou 404 najdete odpověď pro ID 99.`,missing:`Pro ID 99 v ukázce žádný článek není. Odpověď má stav 404 a místo dat obsahuje zprávu v poli error.`},r=new WeakSet,i=[[`app/Config/Routing.php`,String.raw`<?php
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
};`,n.route],[`app/Controllers/ArticleController.php`,String.raw`<?php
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
                ['error' => '${n.notFound}'], 404
            );
        }
        return $this->responses->json(['data' => $item]);
    }
}`,n.controller],[`app/Services/ArticleService.php`,String.raw`<?php
namespace App\Services;

use App\Models\Article;

final class ArticleService
{
    public function find(int $id): ?Article
    {
        return match ($id) {
            42 => new Article(42, '${n.articleTitle}'),
            default => null,
        };
    }
}`,n.service],[`app/Models/Article.php`,String.raw`<?php
namespace App\Models;

final readonly class Article
{
    public function __construct(
        public int $id,
        public string $title
    ) {}
}`,n.model],[`GET /api/articles/42`,`HTTP/1.1 200 OK
Content-Type: application/json

{
    "data": {
        "id": 42,
        "title": "${n.articleTitle}"
    }
}`,n.ok],[`GET /api/articles/99`,`HTTP/1.1 404 Not Found
Content-Type: application/json

{
    "error": "${n.notFound}"
}`,n.missing]];function a(n){if(r.has(n))return;let a=e(`file`),o=e(`source`),s=e(`note`),c=e(`responses`),l=n.querySelector(`.story p`);if(!(a instanceof HTMLElement)||!(o instanceof HTMLElement)||!(s instanceof HTMLElement)||!(c instanceof HTMLElement)||!(l instanceof HTMLElement))return;r.add(n);let u=[...n.querySelectorAll(`.choices button`)].filter(e=>e instanceof HTMLButtonElement),d=[...c.querySelectorAll(`button`)].filter(e=>e instanceof HTMLButtonElement);function f(e){let[n,r,f]=i[e];a.textContent=e<4?n:`application/json`,l.textContent=e===5?`GET /api/articles/99`:`GET /api/articles/42`,t(o,r),s.textContent=f,u.forEach((t,n)=>t.setAttribute(`aria-pressed`,String(n===Math.min(e,4)))),c.hidden=e<4,d.forEach((t,n)=>t.setAttribute(`aria-pressed`,String(e===n+4)))}u.forEach((e,t)=>e.addEventListener(`click`,()=>f(t))),d.forEach((e,t)=>e.addEventListener(`click`,()=>f(t+4))),u.length>0&&f(0)}export{a as initialize};