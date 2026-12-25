<?php
// Sicherstellen, dass die Datei nicht direkt aufgerufen wurde
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

function render_news_overview_item($news, $is_first = false) {
    $postID = $news->ID;
    // Der erste Beitrag wird über die volle Breite angezeigt und ist sofort sichtbar
    $image_attributes = $is_first
        ? [
            'sizes'         => '(min-width: 1340px) 1340px, 100vw',
            'loading'       => 'eager',
            'fetchpriority' => 'high',
        ]
        : [
            'sizes'   => '(min-width: 1340px) 430px, (min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',
            'loading' => 'lazy',
        ];
    ?>
    <div class="news-overview-item">
        <div class="image">
            <?php
            // Gibt srcset und den Alt-Text aus der Mediathek mit aus
            echo wp_get_attachment_image(get_post_thumbnail_id($postID), $is_first ? 'full' : 'large', false, $image_attributes);
            ?>
        </div>
        <div class="content">
            <h2><?php echo get_the_title($postID); ?></h2>
            <p><?php echo get_the_excerpt($postID); ?></p>
            <a href="<?php echo esc_url(get_the_permalink($postID)); ?>" class="button">Weiterlesen</a>
        </div>
    </div>
    <?php
}
