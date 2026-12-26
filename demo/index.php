<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/../index.php';

$link = fn (string $text, string $slug): array => [
  'type' => 'link',
  'content' => ['text' => $text, 'href' => '/' . $slug],
];

echo (new Kirby([
  'roots' => ['index' => __DIR__],
  'site' => [
    'content' => [
      'title' => 'Demo',
      'primaryNavigation' => json_encode([[
        'id' => 'main',
        'type' => 'navigation-menu-definer',
        'content' => [
          'brand' => [['type' => 'text', 'content' => ['text' => '<p><strong>Demo</strong></p>']]],
          'hasNavToggler' => 'true',
          'items' => [
            $link('Services', 'services'),
            $link('News', 'news'),
            $link('Contact', 'contact'),
          ],
        ],
      ]]),
    ],
    'children' => [
      ['slug' => 'home', 'template' => 'default', 'content' => ['title' => 'Home']],
    ],
  ],
]))->render();
