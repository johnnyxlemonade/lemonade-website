<?php

declare(strict_types=1);

return [
    'intro' => 'The basket and a partner feed use the same price list. Then the partner negotiates wholesale rates. I’d rather settle that choice once than have every price calculation check who happens to be asking.',
    'sections' => [
        'binding' => [
            'title' => 'A different price list for the feed',
            'blocks' => [
                '<p>Both services ask for the same interface in their constructors. I use <code>when()</code> to choose an implementation for the feed. The basket keeps the original price list. Later, if I want to count price lookups, I can wrap the service in a counter with <code>decorate()</code>.</p>',
                '<p>For export formats, each package can mark its own service with <code>tag()</code>. When building the format selector I iterate over <code>tagged()</code> in registration order. Installing a package can then add a format to the list.</p>',
            ],
        ],
        'events' => [
            'title' => 'Who needs the result?',
            'blocks' => [
                '<p>I need a price to finish an order, so I call a service and use its return value. Publishing a new price list is different. Several parts of the application may be interested. One clears cached prices and another schedules the feed.</p>',
                '<p>That’s where I use an event. Priority determines listener order, and dependencies are resolved in the scope that dispatched the event. Putting work on a queue is an explicit action taken by one of those listeners.</p>',
            ],
        ],
    ],
];
