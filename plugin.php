<?php
/*
Plugin Name: Stapleport Tips
Plugin URI: https://github.com/ZWJKFLC/yourls-stapleport
Description: Share a fixed USD or EUR tip page on your short domain.
Version: 1.0.0
Author: Stapleport
Author URI: https://stapleport.com
*/

defined('YOURLS_ABSPATH') or exit;

yourls_add_action('pre_load_template', static function (): void {
    if (explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0] !== '/support/tip') {
        return;
    }
    require_once __DIR__.'/src/Tips.php';
    header('Cache-Control: private, no-store');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: DENY');
    header('X-Robots-Tag: noindex, nofollow');
    \Stapleport\Tips\Tips::route();
    $button = \Stapleport\Tips\Tips::button();
    if ($button === '' || $_GET || $_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(404);
        exit;
    }
    $host = htmlspecialchars($_SERVER['HTTP_HOST'], ENT_QUOTES, 'UTF-8');
    $note = getenv('SP_MODE') === 'live'
        ? 'USDT on BNB Smart Chain. Network fees apply. Payments are irreversible.'
        : 'Free test USDSP on Stapleport Testnet. Never send real funds.';
    header('Content-Type: text/html; charset=UTF-8');
    echo <<<HTML
<!doctype html>
<html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Support $host</title>
<style>
body{background:#f0f5f4;color:#153f3a;font:1.05rem/1.55 system-ui;margin:0;padding:7vw}
main{max-width:28rem;margin:6vh auto;background:white;border-radius:20px;padding:clamp(1.3rem,5vw,3rem);overflow-wrap:anywhere}
h1{font-size:2rem;line-height:1.2}button{font:inherit;background:#096658;color:white;border:0;border-radius:10px;padding:1rem;width:100%;cursor:pointer}small{display:block;margin-top:1.3rem}
</style>
<main><strong>$host</strong><h1>Support this site</h1>
<p>$note</p>$button
<small>Voluntary tip only. No product or access is included. Opening checkout requests a payment address from Stapleport. Transfers are public.</small></main></html>
HTML;
    exit;
});
