<?php
// Include parents style 
add_action( 'wp_enqueue_scripts', 'hello_child_enqueue_styles' );
function hello_child_enqueue_styles() {
    // Parent theme style
    wp_enqueue_style( 'hello-parent-style', get_template_directory_uri() . '/style.css' );
    
    // Child theme style
    wp_enqueue_style( 'hello-child-style', get_stylesheet_directory_uri() . '/style.css', array('hello-parent-style'), wp_get_theme()->get('Version') );
    
    // Custom JS
//     wp_enqueue_script( 'custom-script', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), wp_get_theme()->get('Version'), true );
   // 
   
	wp_enqueue_script(
    'hello-child-script',
    get_stylesheet_directory_uri() . '/assets/js/custom.js',
    array(),
    time(), // унікальне число на кожен запит
    true
);
}

// Reading time shortcode - Posts

function get_reading_time($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200);

    return $reading_time . ' minutes read ';
}

add_shortcode('reading_time', function () {
    return get_reading_time();
});

// Recent search

function save_search_query_to_database() {
    if (isset($_GET['s']) && !empty($_GET['s'])) {
        $query = sanitize_text_field($_GET['s']);
        $queries = get_option('site_recent_queries', []);

        $queries = array_filter($queries, fn($q) => $q !== $query);
        array_unshift($queries, $query);

        $queries = array_slice($queries, 0, 3);

        update_option('site_recent_queries', $queries);
    }
}
add_action('template_redirect', 'save_search_query_to_database');

function show_recent_search_queries() {
    $queries = get_option('site_recent_queries', []);
    if (empty($queries)) return '';

    $html = '<div class="recent-searches"><div>';
    foreach ($queries as $query) {
        $url = esc_url( home_url( '/' ) . '?s=' . urlencode($query) );
        $html .= '<a href="' . $url . '" class="recent-query-item">' . esc_html($query) . '</a>';
    }
    $html .= '</div></div>';

    return $html;
}
add_shortcode('recent_searches', 'show_recent_search_queries');

// Hide/Show Table of Content

add_filter('body_class', function($classes) {
    if (is_singular('post')) {
        $show_toc = get_field('view_table_of_content');
        if ($show_toc === 'No') {
            $classes[] = 'toc-hidden';
        }
    }
    return $classes;
});

// add_action('wp_enqueue_scripts', function () {
//     wp_enqueue_script('custom-pagination', get_stylesheet_directory_uri() . '/js/pagination.js', ['jquery'], null, true);

//     $total_posts = wp_count_posts('post')->publish;

//     wp_localize_script('custom-pagination', 'PaginationData', [
//         'totalPosts' => $total_posts
//     ]);
// });




// Validate URL parameters temp Fix
add_filter('the_content', 'sanitize_filter_params', 999);
function sanitize_filter_params($content) {
    if (isset($_GET['e-filter-3d7654c-category'])) {
        $_GET['e-filter-3d7654c-category'] = htmlspecialchars($_GET['e-filter-3d7654c-category'], ENT_QUOTES, 'UTF-8');
    }
    return $content;
}

// Protect URL
add_filter('request', function($vars){
    if ( isset($vars['s']) ) {
        $s = wp_strip_all_tags( wp_unslash( $vars['s'] ) );
        $s = sanitize_text_field( $s );
        $s = str_replace(array('<','>','"', "'"), '', $s); // агрессивно удаляем опасные символы
        $vars['s'] = $s;
    }
    return $vars;
});

add_filter( 'pre_get_posts', function( $query ) {
	if ( $query->is_search() && !is_admin() ) {
		$query->set( 's', sanitize_text_field( $query->get( 's' ) ) );
	}
	return $query;
});


add_filter( 'pre_get_posts', function( $query ) {
	if ( $query->is_search() && ! is_admin() ) {
		$clean_search = sanitize_text_field( $query->get( 's' ) );
		$query->set( 's', $clean_search );
	}
	return $query;
});

add_filter( 'get_search_query', function( $query ) {
	return esc_html( $query );
});
