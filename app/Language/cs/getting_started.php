<?php

declare(strict_types=1);

return [
    'intro_aria_label' => 'Na této stránce',
    'intro_link' => 'Instalace',
    'intro_link_2' => 'Vstupní soubor',
    'intro_link_3' => 'Routa',
    'intro_link_4' => 'Spuštění',
    'intro_title' => 'Začínáme',
    'intro_paragraph' => 'Ukázkový web má jedinou routu a vrací stránku s nadpisem. Projekt si můžete stáhnout v ZIPu nebo sestavit ze čtyř souborů uvedených níže.',
    'intro_link_5' => 'Stáhnout projekt (ZIP)',
    'project_directory' => 'prvni-web',
    'installation_requirements' => 'Potřebujete PHP 8.3 až 8.6 se zapnutými rozšířeními {fileinfo}, {mbstring} a {xmlwriter} a Composer 2.2 nebo novější. Po rozbalení ZIPu spusťte ve složce {project} příkaz {install}. Pak můžete přejít rovnou ke {server}.',
    'instalace_link' => 'spuštění serveru',
    'manual_project' => 'Pokud si chcete projekt sestavit ručně, založte adresář {project} a uložte do něj {composer}. Podle mapování PSR-4 bude Composer hledat třídy z jmenného prostoru {namespace} v adresáři {app}.',
    'instalace_aria_label' => 'Kopírovat kód',
    'terminal' => 'Terminál',
    'public_entry' => 'Z webu bude přístupný jen adresář {public}. Soubor {index} načte autoloader Composeru, vytvoří jádro aplikace a předá mu požadavek.',
    'route_binding' => 'Routa {home} spojuje požadavek {request} s metodou {controller}.',
    'controller_response' => 'Kontejner předá controlleru službu {responses}. Metoda {html} z krátkého řetězce vytvoří HTTP odpověď, takže pro tuto stránku zatím stačí samotný controller.',
    'server_start' => 'Vývojový server spusťte ze složky {project}, ve které je {composer}.',
    'server_verify' => 'Na adrese {url} se zobrazí „První stránka v Lemonade“. V terminálu uvidíte stav {status}. Když v {controller} změníte nadpis, stačí stránku obnovit. Server ukončíte pomocí {stop}.',
    'next_examples' => 'V ukázce {route_example} se z adresy načítá ID článku. Delší HTML můžete přesunout do {view_documentation}.',
    'spusteni_link' => 'routy s parametrem',
    'spusteni_link_3' => 'PHP šablony',
];
