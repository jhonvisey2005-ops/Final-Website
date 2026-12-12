<?php
// Image API settings (edit here)
return [
    // Terraria Wiki (MediaWiki) API - free, no API key needed
    'api_url'      => 'https://terraria.wiki.gg/api.php',
    'user_agent'   => 'TerrariaEncyclopedia/1.0 (student fan project; educational use)',
    'thumb_width'  => 500,          // pixel width of the thumbnails requested
    'cache_ttl'    => 60 * 60 * 24 * 30,  // keep found images for 30 days
    'miss_ttl'     => 60 * 60 * 12,       // retry images that were not found after 12 hours
    'timeout'      => 8,            // seconds to wait for the API
    // If XAMPP shows an SSL certificate error, set this to false (local testing only)
    'verify_ssl'   => true,
];
