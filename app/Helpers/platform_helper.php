<?php

/** Simple line icons, drawn for this site. */
function glyph(string $name): string
{
    static $g = [
        'play'  => '<path d="M9 7.5v9l7.5-4.5z" fill="currentColor"/>',
        'photo' => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.4" cy="7.6" r=".6"/>',
        'chat'  => '<path d="M5 6h14v10H11l-4 3v-3H5z"/>',
        'music' => '<path d="M9 18V6l10-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/>',
        'shop'  => '<path d="M6 8h12l-1 12H7zM9 8a3 3 0 016 0"/>',
        'cal'   => '<rect x="4" y="6" width="16" height="14" rx="3"/><path d="M4 11h16M9 3v5M15 3v5"/>',
        'mail'  => '<rect x="3.5" y="6" width="17" height="12" rx="2.5"/><path d="M4 8l8 6 8-6"/>',
        'phone' => '<path d="M6 4h4l1.5 5-2.5 1.5a11 11 0 004.500 4.500L15 12.500l5 1.500v4a2 2 0 01-2 2A14 14 0 014 6a2 2 0 012-2z"/>',
        'code'  => '<path d="M9 8l-4 4 4 4M15 8l4 4-4 4"/>',
        'pen'   => '<path d="M5 19l1-4L16 5l3 3L9 18z"/>',
        'link'  => '<path d="M10 14a4 4 0 005.700 0l3-3a4 4 0 00-5.700-5.700l-1 1M14 10a4 4 0 00-5.700 0l-3 3a4 4 0 005.700 5.700l1-1"/>',
    ];

    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ($g[$name] ?? $g['link']) . '</svg>';
}

/** Colour and icon for a link, chosen from its address: [css class, icon]. */
function platform(string $url): array
{
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    if ($scheme === 'mailto') {
        return ['blue', 'mail'];
    }
    if ($scheme === 'tel') {
        return ['green', 'phone'];
    }
    $host = preg_replace('/^www\./', '', strtolower((string) parse_url($url, PHP_URL_HOST)));
    $map  = [
        'youtube.com' => ['red', 'play'], 'youtu.be' => ['red', 'play'], 'instagram.com' => ['pink', 'photo'],
        'x.com' => ['blue', 'chat'], 'twitter.com' => ['blue', 'chat'], 'facebook.com' => ['blue', 'chat'],
        'wa.me' => ['green', 'chat'], 'whatsapp.com' => ['green', 'chat'], 't.me' => ['blue', 'chat'],
        'spotify.com' => ['green', 'music'], 'soundcloud.com' => ['orange', 'music'], 'github.com' => ['grey', 'code'],
        'calendly.com' => ['blue', 'cal'], 'cal.com' => ['blue', 'cal'], 'medium.com' => ['grey', 'pen'],
        'substack.com' => ['orange', 'pen'], 'linkedin.com' => ['blue', 'chat'], 'amazon.in' => ['orange', 'shop'],
    ];
    foreach ($map as $domain => $look) {
        if ($host === $domain || str_ends_with($host, '.' . $domain)) {
            return $look;
        }
    }

    return ['violet', 'link'];
}
