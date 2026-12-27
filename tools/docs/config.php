<?php

return [
    'output' => 'docs/backend',
    'namespace' => 'LakM\\Commenter\\',
    'source_root' => 'src',

    'pages' => [
        'README' => [
            'title' => 'Backend Overview',
            'description' => 'Using Commenter backend features directly from PHP.',
            'intro' => 'tools/docs/content/overview.md',
            'sources' => [],
        ],
        'actions' => [
            'title' => 'Actions',
            'description' => 'Create, update, delete, pin, and verify comments and replies directly.',
            'intro' => 'tools/docs/content/actions.md',
            'sources' => ['src/Actions'],
        ],
        'queries' => [
            'title' => 'Queries',
            'description' => 'Query comments, replies, reactions, and users from the backend.',
            'intro' => 'tools/docs/content/queries.md',
            'sources' => [
                'src/Queries.php',
                'src/Abstracts/AbstractQueries.php',
            ],
        ],
        'traits' => [
            'title' => 'Traits',
            'description' => 'Commentable and Commenter model traits and helper concerns.',
            'intro' => 'tools/docs/content/traits.md',
            'sources' => [
                'src/Concerns',
                'src/Models/Concerns',
            ],
        ],
        'models' => [
            'title' => 'Models',
            'description' => 'Comment, reply, reaction, guest, and message models.',
            'intro' => 'tools/docs/content/models.md',
            'sources' => [
                'src/Models/Message.php',
                'src/Models/Comment.php',
                'src/Models/Reply.php',
                'src/Models/Reaction.php',
                'src/Models/Guest.php',
            ],
        ],
        'builders' => [
            'title' => 'Builders',
            'description' => 'Custom Eloquent query builders used by Commenter models.',
            'intro' => 'tools/docs/content/builders.md',
            'sources' => ['src/Builders'],
        ],
        'events' => [
            'title' => 'Events',
            'description' => 'Events dispatched during comment and reply lifecycle operations.',
            'intro' => 'tools/docs/content/events.md',
            'sources' => ['src/Events'],
        ],
        'data-enums' => [
            'title' => 'Data & Enums',
            'description' => 'Data transfer objects and enums used by backend APIs.',
            'intro' => 'tools/docs/content/data-enums.md',
            'sources' => [
                'src/Data',
                'src/Enums',
            ],
        ],
        'contracts-policies' => [
            'title' => 'Contracts & Policies',
            'description' => 'Contracts and authorization policies for comments and replies.',
            'intro' => 'tools/docs/content/contracts-policies.md',
            'sources' => [
                'src/Contracts',
                'src/Policies/CommentPolicy.php',
                'src/Policies/ReplyPolicy.php',
                'src/Policies/PinMessagePolicy.php',
            ],
        ],
        'reactions' => [
            'title' => 'Reactions & Secure Guest Mode',
            'description' => 'Reaction handlers, reaction manager, and secure guest mode.',
            'intro' => 'tools/docs/content/reactions.md',
            'sources' => [
                'src/Reactions',
                'src/Facades/SecureGuestMode.php',
                'src/SecureGuestModeManager.php',
            ],
        ],
        'utilities' => [
            'title' => 'Utilities & Exceptions',
            'description' => 'Model resolution, validation, sanitization, rate limiting, helpers, and exceptions.',
            'intro' => 'tools/docs/content/utilities.md',
            'sources' => [
                'src/ModelResolver.php',
                'src/Helpers.php',
                'src/Purifier.php',
                'src/ValidationRules.php',
                'src/GuestModeRateLimiter.php',
                'src/Exceptions',
            ],
        ],
    ],

    'exclude' => [
        'LakM\Commenter\Policies\Concerns\CanManipulate',
    ],
];
