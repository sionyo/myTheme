<?php
/**
 * custom functions for template tags basically
 * 
 * @package mytheme
 */
function mytheme_pagination() {
    $allowed_tags = [
        'span' => [
            'class' => []
        ],
        'a' => [
            'class' => [],
            'href' => [],
        ]
    ];
    $args = [
        'before_page_number' => '<span>',
        'after_page_number' => '</span>',
    ];
    printf('<section class="pagination">%s</section>', wp_kses( paginate_links ( $args ), $allowed_tags));
}
?>
