<?php
function validPushEndpoint($endpoint)
{
    if (!is_string($endpoint) || strlen($endpoint) > 2048) return false;
    $parts = parse_url($endpoint);
    if (!$parts || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])
        || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])
        || (isset($parts['port']) && (int) $parts['port'] !== 443)) return false;
    $host = strtolower($parts['host']);
    $exact = array('fcm.googleapis.com', 'updates.push.services.mozilla.com', 'web.push.apple.com');
    if (in_array($host, $exact, true)) return true;
    foreach (array('.push.apple.com', '.notify.windows.com', '.wns.windows.com') as $suffix) {
        if (strlen($host) > strlen($suffix) && substr($host, -strlen($suffix)) === $suffix) return true;
    }
    return false;
}
