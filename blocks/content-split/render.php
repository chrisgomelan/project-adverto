<?php
/**
 * Content Split Section Block — Server-side render (adverto/content-split)
 *
 * Structure:
 *  <section>                          ← outer wrapper (optional bg colour)
 *    <div class="__header">           ← optional h2 + h3 above the split
 *    <div class="__inner alignwide">  ← two-column split (image | content)
 *      LEFT:  image (optional width/height)
 *      RIGHT: plain title/desc/button  OR  2×2 services grid
 *
 * @var array $attributes Block attributes.
 */

// ── Section header ───────────────────────────────────────────────────────────
$show_section_header = $attributes['showSectionHeader'] ?? false;
$section_heading = $attributes['sectionHeading'] ?? '';
$section_description = $attributes['sectionDescription'] ?? '';

// ── Background ───────────────────────────────────────────────────────────────
$background_color = $attributes['backgroundColor'] ?? '';

// ── Image ────────────────────────────────────────────────────────────────────
$image_url = $attributes['imageUrl'] ?? '';
$image_alt = $attributes['imageAlt'] ?? '';
$image_width = $attributes['imageWidth'] ?? '';
$image_height = $attributes['imageHeight'] ?? '';

// ── Plain content ─────────────────────────────────────────────────────────────
$title = $attributes['title'] ?? '';
$description = $attributes['description'] ?? '';
$description2 = $attributes['description2'] ?? '';
$description3 = $attributes['description3'] ?? '';
$button_text = $attributes['buttonText'] ?? 'Learn More';
$button_url = $attributes['buttonUrl'] ?? '#';
$show_button = $attributes['showButton'] ?? false;
$heading_level = $attributes['headingLevel'] ?? 2;
$description_tag = in_array($attributes['descriptionTag'] ?? 'p', array('p', 'h2', 'h3', 'h4'), true)
    ? $attributes['descriptionTag']
    : 'p';

// ── Services grid ────────────────────────────────────────────────────────────
$show_services = $attributes['showServices'] ?? false;

$services = array(
    array(
        'icon' => $attributes['service1Icon'] ?? '',
        'title' => $attributes['service1Title'] ?? '',
        'description' => $attributes['service1Description'] ?? '',
    ),
    array(
        'icon' => $attributes['service2Icon'] ?? '',
        'title' => $attributes['service2Title'] ?? '',
        'description' => $attributes['service2Description'] ?? '',
    ),
    array(
        'icon' => $attributes['service3Icon'] ?? '',
        'title' => $attributes['service3Title'] ?? '',
        'description' => $attributes['service3Description'] ?? '',
    ),
    array(
        'icon' => $attributes['service4Icon'] ?? '',
        'title' => $attributes['service4Title'] ?? '',
        'description' => $attributes['service4Description'] ?? '',
    ),
);

// ── Contact card ─────────────────────────────────────────────────────────────
$show_contact_card = $attributes['showContactCard'] ?? false;
$contact_address = $attributes['contactAddress'] ?? '';
$contact_phone = $attributes['contactPhone'] ?? '';
$contact_email = $attributes['contactEmail'] ?? '';

// ── Layout ───────────────────────────────────────────────────────────────────
$reverse_layout = $attributes['reverseLayout'] ?? false;

$container_classes = array(
    'adverto-split-section',
    'wp-block-adverto-content-split',
    $reverse_layout ? 'is-reversed' : 'is-normal',
);

$outer_style = $background_color
    ? 'background-color:' . esc_attr($background_color) . ';'
    : '';

// Build image inline style from optional width/height attributes
$img_style_parts = array();
if ($image_width)
    $img_style_parts[] = 'width:' . esc_attr($image_width);
if ($image_height)
    $img_style_parts[] = 'height:' . esc_attr($image_height);
$img_style = !empty($img_style_parts) ? implode(';', $img_style_parts) : '';

$tag = 'h' . (int) $heading_level;
?>

<section class="<?php echo esc_attr(implode(' ', $container_classes)); ?>" <?php if ($outer_style): ?>style="<?php echo $outer_style; ?>" <?php endif; ?>>

    <?php if ($show_section_header && ($section_heading || $section_description)): ?>
        <div class="adverto-split-section__header">
            <div class="adverto-split-section__header-inner alignwide">
                <?php if ($section_heading): ?>
                    <h2 class="adverto-split-section__section-heading wp-block-heading">
                        <?php echo wp_kses_post($section_heading); ?>
                    </h2>
                <?php endif; ?>
                <?php if ($section_description): ?>
                    <h3 class="adverto-split-section__section-description wp-block-heading">
                        <?php echo wp_kses_post($section_description); ?>
                    </h3>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="adverto-split-section__inner alignwide">

        <?php /* ── LEFT: Image ───────────────────────────────────────────── */ ?>
        <div class="adverto-split-section__image">
            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>"
                    title="<?php echo esc_attr($image_alt); ?>" loading="lazy" <?php if ($img_style): ?>style="<?php echo $img_style; ?>" <?php endif; ?>>
            <?php endif; ?>
        </div>

        <?php /* ── RIGHT: Content or Services grid ──────────────────────── */ ?>
        <div class="adverto-split-section__content">

            <?php if ($show_services): ?>

                <div class="adverto-split-section__services">

                    <?php /* Row 1 — left-aligned, space on right */ ?>
                    <div class="adverto-split-section__services-row adverto-split-section__services-row--1">
                        <?php foreach (array_slice($services, 0, 2) as $service):
                            if (!$service['title'] && !$service['description'])
                                continue; ?>
                            <div class="adverto-split-section__service-item">
                                <?php if ($service['icon']): ?>
                                    <div class="adverto-split-section__service-icon">
                                        <img src="<?php echo esc_url($service['icon']); ?>"
                                            alt="<?php echo esc_attr($service['title']); ?> icon"
                                            title="<?php echo esc_attr($service['title']); ?>" loading="lazy">
                                    </div>
                                <?php endif; ?>
                                <div class="adverto-split-section__service-body">
                                    <?php if ($service['title']): ?>
                                        <h4 class="adverto-split-section__service-title">
                                            <?php echo wp_kses_post($service['title']); ?>
                                        </h4>
                                    <?php endif; ?>
                                    <?php if ($service['description']): ?>
                                        <p class="adverto-split-section__service-description">
                                            <?php echo wp_kses_post($service['description']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php /* Row 2 — right-aligned, space on left */ ?>
                    <div class="adverto-split-section__services-row adverto-split-section__services-row--2">
                        <?php foreach (array_slice($services, 2, 2) as $service):
                            if (!$service['title'] && !$service['description'])
                                continue; ?>
                            <div class="adverto-split-section__service-item">
                                <?php if ($service['icon']): ?>
                                    <div class="adverto-split-section__service-icon">
                                        <img src="<?php echo esc_url($service['icon']); ?>"
                                            alt="<?php echo esc_attr($service['title']); ?> icon"
                                            title="<?php echo esc_attr($service['title']); ?>" loading="lazy">
                                    </div>
                                <?php endif; ?>
                                <div class="adverto-split-section__service-body">
                                    <?php if ($service['title']): ?>
                                        <h4 class="adverto-split-section__service-title">
                                            <?php echo wp_kses_post($service['title']); ?>
                                        </h4>
                                    <?php endif; ?>
                                    <?php if ($service['description']): ?>
                                        <p class="adverto-split-section__service-description">
                                            <?php echo wp_kses_post($service['description']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>

            <?php elseif ($show_contact_card): ?>

                <div class="adverto-split-section__contact-card">
                    <?php if ($contact_address): ?>
                        <p class="adverto-split-section__contact-address">
                            <?php echo wp_kses_post($contact_address); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($contact_phone): ?>
                        <p class="adverto-split-section__contact-phone">
                            <?php echo wp_kses_post($contact_phone); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($contact_email): ?>
                        <p class="adverto-split-section__contact-email">
                            <?php echo wp_kses_post($contact_email); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($show_button): ?>
                        <div class="wp-block-buttons adverto-split-section__cta">
                            <div class="wp-block-button">
                                <a href="<?php echo esc_url($button_url); ?>" class="wp-block-button__link wp-element-button"
                                    title="<?php echo esc_attr($button_text); ?>">
                                    <?php echo esc_html($button_text); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>

                <<?php echo esc_attr($tag); ?> class="adverto-split-section__title">
                    <?php echo wp_kses_post($title); ?>
                </<?php echo esc_attr($tag); ?>>
                <<?php echo esc_attr($description_tag); ?> class="adverto-split-section__description wp-block-paragraph">
                    <?php echo wp_kses_post($description); ?>
                </<?php echo esc_attr($description_tag); ?>>
                <?php if ($description2): ?>
                    <<?php echo esc_attr($description_tag); ?> class="adverto-split-section__description wp-block-paragraph">
                        <?php echo wp_kses_post($description2); ?>
                    </<?php echo esc_attr($description_tag); ?>>
                <?php endif; ?>
                <?php if ($description3): ?>
                    <<?php echo esc_attr($description_tag); ?> class="adverto-split-section__description wp-block-paragraph">
                        <?php echo wp_kses_post($description3); ?>
                    </<?php echo esc_attr($description_tag); ?>>
                <?php endif; ?>
                <?php if ($show_button): ?>
                    <div class="wp-block-buttons adverto-split-section__cta">
                        <div class="wp-block-button">
                            <a href="<?php echo esc_url($button_url); ?>" class="wp-block-button__link wp-element-button"
                                title="<?php echo esc_attr($button_text); ?>">
                                <?php echo esc_html($button_text); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</section>