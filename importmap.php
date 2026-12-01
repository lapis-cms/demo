<?php

declare(strict_types=1);

/**
 * Import map: bare module names → files in /assets.
 * Manage remote packages with `./lapis importmap:require <name>`.
 */
return [
    'app' => ['path' => 'js/app.js', 'entrypoint' => true],
    'app.css' => ['path' => 'css/app.css'],
    'htmx.org' => ['version' => '2.0.11', 'integrity' => 'sha384-cR0TxbuofGreRXMI3JwEcpiJTJiGrwT7nxbXPTd4tB6Qq/XDeCjD+MwUAmjVnZ7g'],
];
