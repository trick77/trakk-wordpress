<?php

/**
 * The browser script's tag, on the site's pages only: admin titles and addresses hold what is nobody's page view.
 */

namespace Trakk;

defined('ABSPATH') || exit;

const SCRIPT_HANDLE = 'trakk';

function enqueue_script(): void
{
    $settings = Settings::load();
    if ($settings->url === '' || is_customize_preview()) {
        return;
    }
    // Not defer: while the Trakk server is down, every deferred script after this one would wait for it.
    $args = ['strategy' => 'async','in_footer' => false];
    // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- another server's file, cached as it says
    wp_enqueue_script(SCRIPT_HANDLE, $settings->url . '/trakk.js', [], null, $args);
    // Custom events a theme sends before the script has loaded: it replays them.
    $stub = 'window.trakk=window.trakk||{q:[],event:function(){this.q.push(arguments)}};';
    wp_add_inline_script(SCRIPT_HANDLE, $stub, 'before');
}

/**
 * The script reads its collector off its own address: Cloudflare's Rocket Loader would load it from elsewhere.
 */
function script_tag(mixed $tag, mixed $handle): mixed
{
    if ($handle !== SCRIPT_HANDLE || !is_string($tag)) {
        return $tag;
    }
    return str_replace('<script ', '<script data-cfasync="false" ', $tag);
}
