<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'app' => [
        'path' => './assets/app.js',
        'entrypoint' => true,
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@hotwired/turbo' => [
        'version' => '7.3.0',
    ],
    '@popperjs/core' => [
        'version' => '2.11.8',
    ],
    'bootstrap/dist/css/bootstrap.min.css' => [
        'version' => '5.3.8',
        'type' => 'css',
    ],
    'bootstrap' => [
        'version' => '5.3.8',
    ],
    'bootstrap-datepicker' => [
        'version' => '1.10.1',
    ],
    'jquery' => [
        'version' => '3.7.1',
    ],
    'air-datepicker' => [
        'version' => '3.6.0',
    ],
    'canvas-confetti' => [
        'version' => '1.9.4',
    ],
    'vanillajs-datepicker' => [
        'version' => '1.3.4',
    ],
    'vanillajs-datepicker/locales/ca.js'=>[
        'version' => '1.3.4',
    ],
];
