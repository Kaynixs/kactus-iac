<?php
add_action('wp_footer', function () {
    echo '<p style="text-align:center">Kactus – version ' . esc_html(getenv('APP_VERSION')) . '</p>';
});