<?php

declare(strict_types=1);

return [
    'title' => 'About',
    'introduction' => 'My name is Jan Mudrák, but everyone calls me Honza. I’ve been programming for over twenty years. I work on Lemonade in Děčín, Czechia.',
    'github_profile' => 'On GitHub I go by {profile}. I borrowed the last part of that nickname for my PHP framework.',
    'source_code' => 'Source on GitHub',
    'history_heading' => 'Before Lemonade',
    'predecessor' => 'I spent more than ten years developing and refining the system that came before Lemonade. I’d revisited some parts so often that I had a pretty good idea of what I’d do differently next time.',
    'admin_experience' => 'The admin panel taught me quite a bit. Adding a field to a form is usually easy. What interests me is what happens a year later, when the editors want to search by that field, sort by it or change it on fifty records at once.',
    'framework_design' => 'That experience shaped my design for Lemonade Framework and {admin_platform}.',
    'experience_heading' => 'How I like to work in PHP',
    'frameworks' => 'Over the years I’ve worked with CodeIgniter, Nette, Symfony, Zend Framework, Laminas and Laravel. One simple question tells me a lot about how a framework feels to use. How much work does it take to reuse a piece of the website in a console command?',
    'import_example' => 'Say an editor enters a book by hand and the nightly import adds another hundred. In both cases I need to know whether the publisher is already in the catalog. I want to write that lookup once. The import has no business knowing where I redirect the editor after a save.',
    'architecture_link' => 'How the web, console and queue fit together',
    'fields_heading' => 'One field in the admin panel',
    'publisher_example' => 'Take that publisher again. To edit a book, the editor needs a list of publishers. To find every book by one publisher, they need the same list in a filter.',
    'content_types_relationship' => 'In {content_types} I define the relationship between books and publishers once. The admin panel uses it for the form field, the list column and the filter. Try adding the relationship in the example and watch what changes.',
    'demo_link' => 'Add a publisher to the catalog',
];
