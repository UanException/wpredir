<?php
/**
 * @name WordPress redir directory installation to root
 * @version 1.0.0 (2022-01-05)
 * @author Juan Cimadevilla
 * @license MIT
 * @copyright Intervia IT (intervia.com)
 * @link https://github.com/intervia/wpredir
 * 
 * 1.- Edit wp-config.php and add to the beginning:
 * $_oldir = 'shop'; //change shop to your directory name
 * incluce "redirect.php";
 * 
 * 2.- Upload this file to your WP root
 * 
 */

$_uri = filter_var(getenv('REQUEST_URI'),FILTER_SANITIZE_URL);
$_size = strlen($_oldir)+2;
if (substr($_uri, 0, $_size) == "/$_oldir/") {
    $url = "/".substr($_uri, $_size);
    
    // Prevent browsers and intermediate proxies from caching redirects
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
    
    // Redirect
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: $url");
    die();
}
