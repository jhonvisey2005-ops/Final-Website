<?php
/*
 * Image helper - loads pictures from the Terraria Wiki API instead of local files.
 *
 *   wikiImages(['Guide', 'Moon Lord'])   -> ['Guide' => 'https://...png', ...]
 *   entryImage($entry, $map)             -> best image URL (or a placeholder)
 *
 * Results are cached in cache/images.json so the API is only called when
 * something new is needed (one batched request per page, not one per image).
 */

function imgConfig(): array
{
    static $cfg = null;
    return $cfg ??= require __DIR__ . '/config.php';
}

function imgCacheFile(): string
{
    $dir = __DIR__ . '/../cache';
    if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
    if (!is_writable($dir)) { $dir = sys_get_temp_dir(); }
    return $dir . '/images.json';
}

function imgCacheRead(): array
{
    $file = imgCacheFile();
    if (!is_file($file)) { return []; }
    $data = json_decode((string) @file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function imgCacheWrite(array $cache): void
{
    @file_put_contents(imgCacheFile(), json_encode($cache, JSON_UNESCAPED_SLASHES), LOCK_EX);
}

/** Small HTTP GET that works with cURL or file_get_contents. Returns body or null. */
function imgHttpGet(string $url): ?string
{
    $cfg = imgConfig();

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => $cfg['timeout'],
            CURLOPT_USERAGENT      => $cfg['user_agent'],
            CURLOPT_SSL_VERIFYPEER => $cfg['verify_ssl'],
            CURLOPT_SSL_VERIFYHOST => $cfg['verify_ssl'] ? 2 : 0,
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($body !== false && $code === 200) ? $body : null;
    }

    $ctx = stream_context_create([
        'http' => ['timeout' => $cfg['timeout'], 'header' => 'User-Agent: ' . $cfg['user_agent']],
        'ssl'  => ['verify_peer' => $cfg['verify_ssl'], 'verify_peer_name' => $cfg['verify_ssl']],
    ]);
    $body = @file_get_contents($url, false, $ctx);
    return $body === false ? null : $body;
}

/** Ask the wiki API for the picture of each page title (batched, max 25 per request). */
function imgFetchFromApi(array $titles): array
{
    $cfg   = imgConfig();
    $found = [];

    foreach (array_chunk($titles, 25) as $chunk) {
        // For every page also ask for the file "File:<title>.png" as a second chance.
        $query = [];
        foreach ($chunk as $t) {
            $query[] = $t;
            $query[] = 'File:' . $t . '.png';
        }

        $url = $cfg['api_url'] . '?' . http_build_query([
            'action'      => 'query',
            'format'      => 'json',
            'redirects'   => 1,
            'titles'      => implode('|', $query),
            'prop'        => 'pageimages|imageinfo',
            'piprop'      => 'thumbnail',
            'pithumbsize' => $cfg['thumb_width'],
            'iiprop'      => 'url',
            'iiurlwidth'  => $cfg['thumb_width'],
        ]);

        $body = imgHttpGet($url);
        $json = $body ? json_decode($body, true) : null;
        if (!is_array($json) || !isset($json['query'])) { continue; }

        // Follow normalisation / redirects so we can map results back to our titles.
        $alias = [];
        foreach (['normalized', 'redirects'] as $key) {
            foreach ($json['query'][$key] ?? [] as $m) { $alias[$m['from']] = $m['to']; }
        }
        $resolve = function (string $t) use ($alias): string {
            for ($i = 0; $i < 3 && isset($alias[$t]); $i++) { $t = $alias[$t]; }
            return $t;
        };

        $byTitle = [];
        foreach ($json['query']['pages'] ?? [] as $page) {
            $src = $page['thumbnail']['source'] ?? ($page['imageinfo'][0]['thumburl'] ?? ($page['imageinfo'][0]['url'] ?? null));
            if ($src) { $byTitle[$page['title']] = $src; }
        }

        foreach ($chunk as $t) {
            $found[$t] = $byTitle[$resolve($t)] ?? $byTitle[$resolve('File:' . $t . '.png')] ?? null;
        }
    }

    return $found;
}

/** Public: get image URLs for many wiki titles at once (uses cache first). */
function wikiImages(array $titles): array
{
    $cfg    = imgConfig();
    $titles = array_values(array_unique(array_filter($titles)));
    $cache  = imgCacheRead();
    $now    = time();
    $result = [];
    $need   = [];

    foreach ($titles as $t) {
        $hit = $cache[$t] ?? null;
        if ($hit) {
            $ttl = $hit['url'] ? $cfg['cache_ttl'] : $cfg['miss_ttl'];
            if ($now - $hit['time'] < $ttl) { $result[$t] = $hit['url']; continue; }
        }
        $need[] = $t;
    }

    if ($need) {
        $fresh = imgFetchFromApi($need);
        foreach ($need as $t) {
            // If the API itself failed, do not poison the cache with a "miss".
            if (!array_key_exists($t, $fresh)) { $result[$t] = $cache[$t]['url'] ?? null; continue; }
            $cache[$t]  = ['url' => $fresh[$t], 'time' => $now];
            $result[$t] = $fresh[$t];
        }
        imgCacheWrite($cache);
    }

    return $result;
}

/** Candidate wiki titles for an entry: optional 'wiki' key (string or array), then its name. */
function entryTitles(array $entry): array
{
    $titles = (array) ($entry['wiki'] ?? []);
    $titles[] = $entry['name'];
    return $titles;
}

/** Load the images for a whole list of entries with ONE API request. */
function entryImageMap(array $entries): array
{
    $all = [];
    foreach ($entries as $e) { $all = array_merge($all, entryTitles($e)); }
    return wikiImages($all);
}

/** Pick the first candidate title that has an image, otherwise a placeholder. */
function entryImage(array $entry, array $map): string
{
    foreach (entryTitles($entry) as $t) {
        if (!empty($map[$t])) { return $map[$t]; }
    }
    return imgPlaceholder($entry['name']);
}

/** Themed SVG placeholder (data URI) used when no image is found / the API is offline. */
function imgPlaceholder(string $label): string
{
    $first  = function_exists('mb_substr') ? mb_substr($label, 0, 1) : substr($label, 0, 1);
    $letter = htmlspecialchars(strtoupper($first), ENT_XML1);
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="500" height="300" viewBox="0 0 500 300">'
         . '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2e7138"/>'
         . '<stop offset="1" stop-color="#18351f"/></linearGradient></defs>'
         . '<rect width="500" height="300" fill="url(#g)"/>'
         . '<text x="250" y="190" font-family="Arial" font-weight="900" font-size="140" fill="#ffd76a" text-anchor="middle">'
         . $letter . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}
