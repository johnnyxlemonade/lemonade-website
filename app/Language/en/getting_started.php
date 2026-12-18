<?php

declare(strict_types=1);

return [
    'intro_aria_label' => 'On this page',
    'intro_link' => 'Installation',
    'intro_link_2' => 'Entry point',
    'intro_link_3' => 'Route',
    'intro_link_4' => 'Running the application',
    'intro_title' => 'Getting started',
    'intro_paragraph' => 'This small site has one route and returns a page with a heading. Download the ZIP or build it from the four files below.',
    'intro_link_5' => 'Download project (ZIP)',
    'project_directory' => 'first-app',
    'installation_requirements' => 'You need PHP 8.3–8.6 with {fileinfo}, {mbstring} and {xmlwriter} enabled, plus Composer 2.2 or later. Extract the ZIP, open {project} and run {install}. Then skip to {server}.',
    'instalace_link' => 'starting the server',
    'manual_project' => 'To build it by hand, create {project} and save {composer} there. The PSR-4 mapping tells Composer to look for classes in the {namespace} namespace under {app}.',
    'instalace_aria_label' => 'Copy code',
    'terminal' => 'Terminal',
    'public_entry' => 'Only {public} is public. The entry point {index} loads Composer’s autoloader, creates the kernel and hands it the request.',
    'route_binding' => 'The {home} route maps {request} to {controller}.',
    'controller_response' => 'The container injects {responses} into the controller. {html} turns a short string into an HTTP response, so we don’t need a template yet.',
    'server_start' => 'Start the development server from {project}, the directory containing {composer}.',
    'server_verify' => 'Visit {url} to see “My first Lemonade page”. Check the terminal for {status}. Edit the heading in {controller} and refresh the page. Press {stop} to stop the server.',
    'next_examples' => 'The {route_example} reads an article ID from the URL. Move longer HTML into a {view_documentation}.',
    'spusteni_link' => 'route parameter example',
    'spusteni_link_3' => 'PHP template',
];
