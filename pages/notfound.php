<?php
// Fallback-Seite: unbekannte URL / Statuscode ohne eigene Seite (wie 404, mit Hinweis).
$page404 = require __DIR__ . '/404.php';
$page404['css'] .= <<<'CSS'

        .modal-content a {
            color: #ff99cc;
            text-decoration: none;
        }

        .modal-content a:hover {
            text-decoration: underline;
        }
CSS;

return $page404;
