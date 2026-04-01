<?php
// Child theme functions file

// ── Enqueue Styles ───────────────────────────────────────────────────────────
add_action('wp_enqueue_scripts', function () {
    // Parent style
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Child style
    wp_enqueue_style('child-style', get_stylesheet_uri(), array('parent-style'));

    // Google Fonts - Poppins
    wp_enqueue_style('adverto-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap', array(), null);

    // Header specific style
    wp_enqueue_style('adverto-header', get_stylesheet_directory_uri() . '/assets/css/header.css', array('child-style'));

    // Footer specific style
    wp_enqueue_style('adverto-footer', get_stylesheet_directory_uri() . '/assets/css/footer.css', array('child-style'));

    // Font Awesome 6 Free — for social media icons in footer
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    // Timer script
    wp_enqueue_script('adverto-timer', get_stylesheet_directory_uri() . '/assets/js/timer.js', array(), '1.0.0', true);
});

// ── Register Custom Blocks ───────────────────────────────────────────────────
add_action('init', function () {
    // Hero Section block — reads block.json, render.php, and style.css automatically
    register_block_type(get_stylesheet_directory() . '/blocks/hero-section');

    // Content Split block
    register_block_type(get_stylesheet_directory() . '/blocks/content-split');

    // Coming Soon block
    register_block_type(get_stylesheet_directory() . '/blocks/coming-soon');

    // About Section Hero block
    register_block_type(get_stylesheet_directory() . '/blocks/about-section-hero');

    // Our Approach block
    register_block_type(get_stylesheet_directory() . '/blocks/our-approach');

    // Register secondary button style so is-style-secondary resolves on the frontend
    register_block_style('core/button', array(
        'name' => 'secondary',
        'label' => __('Secondary', 'child-adverto'),
    ));
});

// ── Auto-inject title on nav links missing one ───────────────────────────────
// Covers block-based Navigation (wp:navigation) stored in the database.
// For any <a> inside the nav block that has no title="...", we use the
// link's visible text as the title fallback.
add_filter('render_block', function ($block_content, $block) {
    if ($block['blockName'] !== 'core/navigation') {
        return $block_content;
    }

    // Use DOMDocument to find <a> tags missing title attributes
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $block_content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $links = $dom->getElementsByTagName('a');
    foreach ($links as $link) {
        if (!$link->hasAttribute('title') || trim($link->getAttribute('title')) === '') {
            // Use the link's visible text as the title
            $text = trim($link->textContent);
            if ($text) {
                $link->setAttribute('title', $text);
            }
        }
    }

    $block_content = $dom->saveHTML();
    return $block_content;
}, 10, 2);

// ── Document Title (Browser Tab) ─────────────────────────────────────────────
add_filter('document_title_parts', function ($title) {
    if (is_front_page()) {
        $title['title'] = 'Adverto | Performance-Driven Digital Marketing Agency';
    } else {
        // Inner pages: "Page Name | Adverto"
        $title['site'] = 'Adverto';
    }
    return $title;
});

// ── SEO Meta Tags ────────────────────────────────────────────────────────────
add_action('wp_head', function () {

    // ── Site-wide defaults ────────────────────────────────────────────────────
    $site_name = get_bloginfo('name');                        // "Adverto"
    $site_description = get_bloginfo('description');                 // Tagline
    $site_url = home_url('/');
    $author = 'Adverto';
    $publisher = $site_name;

    // ── Per-page values ───────────────────────────────────────────────────────
    if (is_singular()) {
        $post = get_queried_object();
        $title = get_the_title($post);
        $excerpt = has_excerpt($post)
            ? strip_tags(get_the_excerpt($post))
            : $site_description;
        $canonical = get_permalink($post);
        $og_image = get_the_post_thumbnail_url($post, 'large') ?: '';
    } else {
        $title = $site_name;
        $excerpt = $site_description;
        $canonical = $site_url;
        $og_image = '';
    }

    // Custom description fallback if tagline/excerpt is still empty
    if (empty($excerpt)) {
        $excerpt = 'Adverto is a performance-driven digital marketing agency specialising in Social Media Ads, Google Ads, Brand Campaigns, and Analytics Optimization.';
    }

    // Default keywords — edit or extend as needed
    $keywords = 'digital marketing, social media ads, google ads, brand campaigns, analytics optimization, adverto';

    ?>
    <!-- Favicon / Tab Icon -->
    <link rel="icon" type="image/webp"
        href="<?php echo esc_url(home_url('/wp-content/uploads/2026/03/adverto-logo-no-word-e1772594509940.webp')); ?>">
    <link rel="apple-touch-icon"
        href="<?php echo esc_url(home_url('/wp-content/uploads/2026/03/adverto-logo-no-word-e1772594509940.webp')); ?>">

    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr($excerpt); ?>">
    <meta name="keywords" content="<?php echo esc_attr($keywords); ?>">
    <meta name="author" content="<?php echo esc_attr($author); ?>">
    <link rel="canonical" href="<?php echo esc_url($canonical); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo esc_attr($publisher); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($excerpt); ?>">
    <meta property="og:url" content="<?php echo esc_url($canonical); ?>">
    <?php if ($og_image): ?>
        <meta property="og:image" content="<?php echo esc_url($og_image); ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($excerpt); ?>">
    <?php if ($og_image): ?>
        <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">
    <?php endif; ?>
<?php
}, 1); // priority 1 — outputs before other plugins


/**
 * Enable SVG Upload Support & Fix Duplication Issue
 */
add_filter('upload_mimes', function ($mimes) {
    if (current_user_can('manage_options')) {
        $mimes['svg'] = 'image/svg+xml';
    }
    return $mimes;
});

add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
    $wp_filetype = wp_check_filetype($filename, $mimes);
    if ($wp_filetype['ext'] === 'svg') {
        $data['ext'] = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}, 10, 4);

// Prevent WordPress from creating "-scaled" versions of SVGs
add_filter('big_image_size_threshold', function ($threshold, $imagesize, $file, $attachment_id) {
    if ($file && pathinfo($file, PATHINFO_EXTENSION) === 'svg') {
        return false;
    }
    return $threshold;
}, 10, 4);

// Disable intermediate image sizes for SVGs to prevent duplicated metadata files
add_filter('intermediate_image_sizes_advanced', function ($sizes, $metadata) {
    if (isset($metadata['type']) && $metadata['type'] === 'image/svg+xml') {
        return array();
    }
    return $sizes;
}, 10, 2);

