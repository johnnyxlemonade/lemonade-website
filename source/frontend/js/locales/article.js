/*!
 * Lemonade Article Demo Texts
 *
 * Obsahuje ceske a anglicke texty ukazky clankoveho API
 */

export const cs = {
    route: "Routa odpovídá požadavku GET. Číslo 42 z adresy dostane metoda ArticleController::show() jako parametr $id.",
    notFound: "Článek nenalezen",
    controller:
        "Controller zavolá find($id). Pokud dostane null, vrátí chybu 404. Jinak pošle klientovi článek v poli data.",
    articleTitle: "Nový jízdní řád",
    service:
        "V ukázce je uložený jediný článek s ID 42. Stejná metoda může později číst z databáze, aniž by se měnil controller.",
    model: "Článek má dvě veřejné vlastnosti. V odpovědi JSON se proto objeví id a title.",
    ok: "Pro ID 42 vrací API stav 200 a název článku. Pod záložkou 404 najdete odpověď pro ID 99.",
    missing:
        "Pro ID 99 v ukázce žádný článek není. Odpověď má stav 404 a místo dat obsahuje zprávu v poli error.",
};

export const en = {
    route: "This route matches the GET request. ArticleController::show() receives 42 from the URL as $id.",
    notFound: "Article not found",
    controller:
        "The controller calls find($id). A null result returns a 404. Otherwise the article goes in the data field.",
    articleTitle: "New timetable",
    service:
        "This example stores a single article with ID 42. The method can read from a database later without changing the controller.",
    model: "The article has two public properties, so both id and title appear in the JSON response.",
    ok: "Article 42 returns a 200 and the title. Choose 404 to see what happens with ID 99.",
    missing:
        "There is no article 99. The API returns a 404 with a message in the error field.",
};
