<?php
/**
 * During maintenance this page goes out (503): ./lapis down --message="…", end: ./lapis up.
 * Editors still see the site. $state['message'] is the text of --message.
 * Not a Tempest view: plain PHP, because maintenance relies on as little as possible.
 */
$message = htmlspecialchars($state['message'] ?? 'Please try again in a few minutes.', ENT_QUOTES);
?><!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Maintenance – Crumb Bakery</title>
<style>
    body {
        margin: 0;
        min-height: 100vh;
        display: grid;
        place-content: center;
        background: #f6ecdd;
        color: #2b2118;
        font: 18px/1.6 system-ui, sans-serif;
        text-align: center;
        padding: 24px;

        h1 {
            font: 400 40px/1.2 Georgia, serif;
            margin: 0 0 12px;
        }
    }
</style>
<h1>The site is down for maintenance</h1>
<p><?= $message ?></p>
