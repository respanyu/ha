<?php

return [
    'routes' => require __DIR__ . '/routes.php',
    'hooks' => [
        'page.create:after' => function ($page) {
            if (in_array($page->template()->name(), ['category', 'blog-post'], true)) {
                try {
                    $page->changeStatus('listed');
                } catch (Exception $e) {
                }
            }

            if ($page->template()->name() === 'blog-post') {
                $selectedCategory = $page->category()->toPage();
                if ($selectedCategory && $selectedCategory->id() !== $page->parent()->id()) {
                    try {
                        $page->changeParent($selectedCategory);
                    } catch (Exception $e) {
                    }
                }
            }
        },

        'page.update:after' => function ($page) {
            if ($page->template()->name() === 'blog-post') {
                $selectedCategory = $page->category()->toPage();
                if ($selectedCategory && $selectedCategory->id() !== $page->parent()->id()) {
                    try {
                        $page->changeParent($selectedCategory);
                    } catch (Exception $e) {
                    }
                }

                if ($page->status() !== 'listed') {
                    try {
                        $page->changeStatus('listed');
                    } catch (Exception $e) {
                    }
                }
            }
        },
    ],
];
