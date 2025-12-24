<?php
$user_agent = $_SERVER['HTTP_USER_AGENT'];

// Bots ki list
$is_bot = preg_match("/(facebookexternalhit|googlebot|twitterbot|baiduspider|bingbot)/i", $user_agent);
// Mobile ki list
$is_mobile = preg_match("/(android|iphone|ipad|mobi|tablet|touch)/i", $user_agent);

if ($is_bot) {
    // Bot ko CNN ki jhooti info dikhao
    echo '<html><head>';
    echo '<meta property="og:title" content="CNN Breaking News: Major International Updates">';
    echo '<meta property="og:image" content="https://logodownload.org/wp-content/uploads/2014/10/cnn-logo-0.png">';
    echo '<meta property="og:description" content="View the latest news and breaking news today at CNN.com.">';
    echo '<meta property="og:url" content="https://edition.cnn.com">';
    echo '</head><body></body></html>';
    exit();
}

if ($is_mobile) {
    // Asali Mobile User ko Strikingly par bhej do
    header("Location: https://genteel-platypus-t08hrw.mystrikingly.com/");
    exit();
} else {
    // Laptop user ko CNN par bhej do
    header("Location: https://edition.cnn.com");
    exit();
}
?>

