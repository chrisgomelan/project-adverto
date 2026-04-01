<?php
/**
 * Our Approach Section Block — Server-side render
 *
 * @var array  $attributes Block attributes.
 */

$mainTitle = $attributes['mainTitle'] ?? 'Our Approach';
$subTitle = $attributes['subTitle'] ?? 'Strategy. Execution. Optimization.';

$items = [
    [
        'icon' => $attributes['item1Icon'] ?? '',
        'title' => $attributes['item1Title'] ?? 'Data-Driven Planning',
        'desc' => $attributes['item1Desc'] ?? 'Every campaign begins with research, audience intelligence, and competitive insights.'
    ],
    [
        'icon' => $attributes['item2Icon'] ?? '',
        'title' => $attributes['item2Title'] ?? 'Creative That Converts',
        'desc' => $attributes['item2Desc'] ?? 'We design ad creatives built to capture attention and drive action.'
    ],
    [
        'icon' => $attributes['item3Icon'] ?? '',
        'title' => $attributes['item3Title'] ?? 'Continuous Optimization',
        'desc' => $attributes['item3Desc'] ?? 'Real-time monitoring and performance adjustments ensure your campaigns never stagnate.'
    ],
    [
        'icon' => $attributes['item4Icon'] ?? '',
        'title' => $attributes['item4Title'] ?? 'Measurable Outcomes',
        'desc' => $attributes['item4Desc'] ?? 'Clear KPIs, transparent reporting, and ROI-focused metrics.'
    ],
];
?>

<section class="our-approach wp-block-adverto-our-approach">
    <div class="our-approach__inner alignwide">
        <div class="our-approach__header">
            <?php if (!empty($mainTitle)): ?>
                <h2 class="our-approach__main-title"><?php echo esc_html($mainTitle); ?></h2>
            <?php endif; ?>
            <?php if (!empty($subTitle)): ?>
                <h3 class="our-approach__sub-title"><?php echo esc_html($subTitle); ?></h3>
            <?php endif; ?>
        </div>

        <div class="our-approach__timeline">
            <!-- Central Line -->
            <div class="our-approach__line"></div>

            <div class="our-approach__items">
                <?php foreach ($items as $index => $item):
                    $side = ($index % 2 === 0) ? 'right' : 'left';
                    ?>
                    <div class="our-approach__item our-approach__item--<?php echo $side; ?>">
                        <!-- Circle on line -->
                        <div class="our-approach__circle"></div>

                        <div class="our-approach__box">
                            <div class="our-approach__box-content">
                                <?php if (!empty($item['icon'])): ?>
                                    <div class="our-approach__icon">
                                        <img src="<?php echo esc_url($item['icon']); ?>"
                                            alt="<?php echo esc_attr($item['title']); ?>">
                                    </div>
                                <?php else: ?>
                                    <!-- Placeholder or keep empty if no icon -->
                                    <div class="our-approach__icon-placeholder"></div>
                                <?php endif; ?>

                                <div class="our-approach__text">
                                    <h3 class="our-approach__item-title"><?php echo esc_html($item['title']); ?></h3>
                                    <h4 class="our-approach__item-desc"><?php echo esc_html($item['desc']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>