<?php

return [
    [
        'pattern' => 'search',
        'method'  => 'GET',
        'action'  => function () {
            $kirby = kirby();
            $template = $kirby->template('search');
            
            if ($template->exists()) {
                return $kirby->response()->body($template->render([
                    'kirby' => $kirby,
                    'site' => $kirby->site(),
                    'page' => new Kirby\Cms\Page([
                        'slug' => 'search',
                        'template' => 'search',
                        'content' => [
                            'title' => 'Search'
                        ]
                    ])
                ]));
            }
            
            return $kirby->site()->errorPage();
        }
    ],
    [
        'pattern' => 'register',
        'method'  => 'GET|POST',
        'action'  => function () {
            $kirby = kirby();
            $page = new Kirby\Cms\Page([
                'slug' => 'register',
                'template' => 'register',
                'content' => [
                    'title' => 'Create Account'
                ]
            ]);
            return $kirby->response()->body($page->render());
        }
    ],
    [
        'pattern' => 'login',
        'method'  => 'GET|POST',
        'action'  => function () {
            $kirby = kirby();
            $page = new Kirby\Cms\Page([
                'slug' => 'login',
                'template' => 'login',
                'content' => [
                    'title' => 'Login'
                ]
            ]);
            return $kirby->response()->body($page->render());
        }
    ]
];

