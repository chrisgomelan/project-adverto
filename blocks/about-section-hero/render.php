<?php
/**
 * About Section Hero Block — Server-side render
 *
 * @var array $attributes Block attributes.
 */

$title = $attributes['title'] ?? 'Performance Advertising That Moves Brands Forward';
$description = $attributes['description'] ?? 'We combine strategy, creativity, and data intelligence to transform advertising into a scalable growth engine.';
$primary_button_text = $attributes['primaryButtonText'] ?? 'Work With Us';
$primary_button_url = $attributes['primaryButtonUrl'] ?? '#';
$secondary_button_text = $attributes['secondaryButtonText'] ?? 'Explore Our Services';
$secondary_button_url = $attributes['secondaryButtonUrl'] ?? '#';
$image_url = $attributes['imageUrl'] ?? '/wp-content/uploads/2026/03/business-people-having-discussion-meeting-scaled.webp';
?>

<section class="adverto-about-hero alignfull" style="background-image: url('<?php echo esc_url($image_url); ?>');">
    <div class="adverto-about-hero__overlay"></div>

    <div class="adverto-about-hero__content">
        <h1 class="adverto-about-hero__title">
            <?php echo wp_kses_post($title); ?>
        </h1>

        <h3 class="adverto-about-hero__description">
            <?php echo wp_kses_post(nl2br($description)); ?>
        </h3>

        <div class="wp-block-buttons adverto-about-hero__buttons">
            <div class="wp-block-button is-style-fill">
                <a href="<?php echo esc_url($primary_button_url); ?>" class="wp-block-button__link wp-element-button">
                    <?php echo esc_html($primary_button_text); ?>
                </a>
            </div>
            <div class="wp-block-button is-style-secondary">
                <a href="<?php echo esc_url($secondary_button_url); ?>" class="wp-block-button__link wp-element-button">
                    <?php echo esc_html($secondary_button_text); ?>
                </a>
            </div>
        </div>
    </div>
</section>