<?php
/**
 * Coming Soon Block — Server-side render
 *
 * @var array  $attributes Block attributes.
 */

$title = $attributes['title'] ?? 'Performance Advertising, Reimagined';
$description = $attributes['description'] ?? 'We’re preparing high-impact campaigns designed to connect your brand with the right audience and drive measurable growth. Launching soon.';
$sub_title = $attributes['subTitle'] ?? 'Connect Before We Go Live';

$container_classes = array(
    'adverto-coming-soon',
    'wp-block-adverto-coming-soon',
    'alignfull'
);
?>

<section class="<?php echo esc_attr(implode(' ', $container_classes)); ?>">
    <canvas class="adverto-coming-soon__canvas" id="advertoMeshCanvas"></canvas>
    <div class="adverto-coming-soon__mesh-overlay"></div>

    <div class="adverto-coming-soon__content">

        <div class="adverto-coming-soon__description-container">
            <h1 class="adverto-coming-soon__title">
                <?php echo wp_kses_post($title); ?>
            </h1>
            <h2 class="adverto-coming-soon__description">
                <?php echo wp_kses_post($description); ?>
            </h2>
        </div>

        <div class="adverto-coming-soon__timer">
            <?php
            if (function_exists('sl_render_block_output')) {
                $timer_html = sl_render_block_output();
                $timer_html = str_replace('<span', '<h2', $timer_html);
                $timer_html = str_replace('</span>', '</h2>', $timer_html);
                $timer_html = str_replace('<p', '<h3', $timer_html);
                $timer_html = str_replace('</p>', '</h3>', $timer_html);
                echo $timer_html;
            }
            ?>
        </div>

        <div class="adverto-coming-soon__subscribe">
            <h4 class="adverto-coming-soon__subscribe-title">
                <?php echo wp_kses_post($sub_title); ?>
            </h4>
            <form action="#" method="post" class="adverto-coming-soon__form">
                <input type="email" placeholder="Enter Email Address" required class="adverto-coming-soon__input" />
                <div class="wp-block-button is-style-fill adverto-coming-soon__button-container">
                    <button type="submit" class="wp-block-button__link wp-element-button adverto-coming-soon__button">Be
                        First to Know</button>
                </div>
            </form>
            <div class="adverto-coming-soon__socials">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <script>
    (function() {
        const canvas = document.getElementById('advertoMeshCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        
        let width, height;
        let count = 0;
        // Increased density for a richer mesh feel
        const SEPARATION = 30, AMOUNTX = 100, AMOUNTY = 60;

        function init() {
            width = canvas.parentElement.offsetWidth;
            height = canvas.parentElement.offsetHeight;
            canvas.width = width;
            canvas.height = height;
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            
            for (let ix = 0; ix < AMOUNTX; ix++) {
                for (let iy = 0; iy < AMOUNTY; iy++) {
                    // 3D Grid positioning
                    const posX = (ix * SEPARATION) - ( (AMOUNTX * SEPARATION) / 2 );
                    const posY = (iy * SEPARATION) - ( (AMOUNTY * SEPARATION) / 2 );
                    
                    // Complex wave logic for "turbulent" mesh motion
                    const wave1 = Math.sin((ix + count) * 0.3) * 35;
                    const wave2 = Math.sin((iy + count) * 0.2) * 35;
                    const wave3 = Math.sin((ix + iy + count * 0.5) * 0.1) * 20;
                    const z = wave1 + wave2 + wave3;

                    // Perspective transformation
                    const perspective = 1000 / (1000 - z);
                    const x = (width / 2) + posX * perspective;
                    // Centered vertically but allowed to overflow for full coverage
                    const y = (height * 0.5) + (posY * perspective) + (z * 0.8);

                    // Skip drawing if far outside bounds
                    if (y < -50 || y > height + 50 || x < -50 || x > width + 50) continue;

                    // Particle size based on depth and vertical position
                    const verticalRatio = Math.max(0, Math.min(1, y / height));
                    const size = Math.max(0.3, (perspective * 0.8) + (verticalRatio * 1.5));
                    
                    // VERTICAL INTENSITY GRADIENT
                    // Dark at top (faint alpha), Vibrant at bottom
                    // Using pow(3) for a very dramatic "emergence" from darkness at the top
                    const alphaBase = Math.pow(verticalRatio, 2.5);
                    const alphaWave = (z + 90) / 180; // Normalize z range to 0-1
                    
                    const finalAlpha = Math.min(1, Math.max(0.01, alphaBase * (0.2 + alphaWave * 0.8) * 1.1));
                    
                    ctx.globalAlpha = finalAlpha;
                    ctx.fillStyle = '#00f2ff'; // Vibrant neon cyan
                    
                    // Add concentrated glow at the bottom
                    if (verticalRatio > 0.75) {
                        ctx.shadowBlur = 4 * verticalRatio;
                        ctx.shadowColor = '#00f2ff';
                    } else {
                        ctx.shadowBlur = 0;
                    }

                    ctx.beginPath();
                    ctx.arc(x, y, size, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            count += 0.035; // Calibrated speed for smooth mesmerization
            requestAnimationFrame(animate);
        }

        window.addEventListener('resize', init);
        init();
        animate();
    })();
    </script>
</section>