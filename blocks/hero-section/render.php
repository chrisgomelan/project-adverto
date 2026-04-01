<?php
/**
 * Celestra Hero Section Block — Server-side render
 *
 * Attributes-driven: heading (h1), description (h3),
 * primary button, secondary button, background image.
 */

$heading = $attributes['heading'] ?? 'Advertise Smarter. Grow Faster.';
$description = $attributes['description'] ?? 'Data-driven strategies that turn clicks into lasting results.';
$primary_button_text = $attributes['primaryButtonText'] ?? 'Get a Free Strategy';
$primary_button_url = $attributes['primaryButtonUrl'] ?? '#';
$secondary_button_text = $attributes['secondaryButtonText'] ?? 'See How It Works';
$secondary_button_url = $attributes['secondaryButtonUrl'] ?? '#';
$image_url = $attributes['imageUrl'] ?? '/wp-content/uploads/2026/03/hero.webp';
$image_alt = $attributes['imageAlt'] ?? 'Advertising team reviewing data-driven marketing strategies';
$show_primary = $attributes['showPrimaryButton'] ?? true;
$show_secondary = $attributes['showSecondaryButton'] ?? true;

$container_classes = array(
    'celestra-hero',
    'wp-block-celestra-hero-section',
    'alignfull',
);
?>

<section class="<?php echo esc_attr(implode(' ', $container_classes)); ?>"
    style="background-image: url('<?php echo esc_url($image_url); ?>');"
    aria-label="<?php echo esc_attr($image_alt); ?>">

    <div class="celestra-hero__overlay"></div>

    <div class="celestra-hero__content alignwide">
        <div class="adverto-reveal adverto-reveal--col-1">
            <div class="adverto-reveal__inner">
                <div class="celestra-hero__text-wrapper">

                    <h1 class="celestra-hero__heading wp-block-heading has-dark-color has-text-color">
                        <?php echo wp_kses_post($heading); ?>
                    </h1>

                    <h3 class="celestra-hero__description wp-block-heading has-dark-color has-text-color">
                        <?php echo wp_kses_post($description); ?>
                    </h3>

                    <?php if ($show_primary || $show_secondary): ?>
                        <div class="wp-block-buttons celestra-hero__buttons">

                            <?php if ($show_primary): ?>
                                <div class="wp-block-button">
                                    <a href="<?php echo esc_url($primary_button_url); ?>"
                                        class="wp-block-button__link wp-element-button"
                                        title="<?php echo esc_attr($primary_button_text); ?>">
                                        <?php echo esc_html($primary_button_text); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if ($show_secondary): ?>
                                <div class="wp-block-button is-style-secondary">
                                    <a href="<?php echo esc_url($secondary_button_url); ?>"
                                        class="wp-block-button__link wp-element-button"
                                        title="<?php echo esc_attr($secondary_button_text); ?>">
                                        <?php echo esc_html($secondary_button_text); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

</section>