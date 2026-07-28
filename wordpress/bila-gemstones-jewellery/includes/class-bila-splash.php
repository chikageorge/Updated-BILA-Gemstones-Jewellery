<?php
/**
 * BILA Animated Splash Screen.
 *
 * Renders the luxury dark intro animation using the configured transparent
 * BILA logo. Supports Luxury Gold, Elegant Fade, and Cinematic Reveal styles,
 * as well as first-visit-only, every-page, and homepage-only display modes.
 *
 * @package BILA_Gemstones_Jewellery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BILA_Splash {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ] );
        add_action( 'wp_body_open',       [ $this, 'render' ] );
    }

    public function enqueue() {
        if ( ! BILA_Settings::get( 'splash_enabled', '1' ) ) return;

        wp_enqueue_style(
            'bila-public',
            BILA_PLUGIN_URL . 'public/css/bila-public.css',
            [],
            BILA_VERSION
        );
        wp_enqueue_script(
            'bila-splash',
            BILA_PLUGIN_URL . 'public/js/bila-splash.js',
            [],
            BILA_VERSION,
            true
        );

        $duration     = absint( BILA_Settings::get( 'splash_duration', 3 ) );
        $display_mode = sanitize_key( BILA_Settings::get( 'splash_display_mode', 'first-visit' ) );
        $style        = sanitize_key( BILA_Settings::get( 'splash_style', 'luxury-gold' ) );

        wp_localize_script( 'bila-splash', 'bilaConfig', [
            'splashDuration' => $duration * 1000,
            'splashDisplay'  => $display_mode,
            'splashStyle'    => $style,
            'isHomepage'     => is_front_page() || is_home(),
        ] );
    }

    public function render() {
        if ( ! BILA_Settings::get( 'splash_enabled', '1' ) ) return;
        if ( is_admin() ) return;

        // Resolve logo: admin-configured URL → plugin default asset → wordmark
        $splash_logo = BILA_Settings::get( 'splash_logo', '' );
        if ( ! $splash_logo ) {
            $default_asset = BILA_PLUGIN_DIR . 'assets/bila-logo.png';
            if ( file_exists( $default_asset ) ) {
                $splash_logo = BILA_PLUGIN_URL . 'assets/bila-logo.png';
            }
        }
        ?>
        <!-- BILA Splash Screen – noscript removes it immediately -->
        <noscript><style>#bila-splash{display:none!important}</style></noscript>

        <div id="bila-splash"
             class="bila-splash"
             role="dialog"
             aria-modal="true"
             aria-label="<?php esc_attr_e( 'BILA Gemstones & Jewellery — Welcome', BILA_TEXT_DOMAIN ); ?>"
             aria-hidden="false">

            <!-- Ambient dark background -->
            <div class="bila-splash__bg" aria-hidden="true"></div>

            <!-- Gold dust particles -->
            <div class="bila-splash__particles" aria-hidden="true">
                <?php for ( $i = 1; $i <= 12; $i++ ) :
                    $class = ( $i <= 6 ) ? 'bila-particle--glow' : 'bila-particle--spark';
                ?>
                    <span class="bila-particle <?php echo esc_attr( $class ); ?> bila-particle--<?php echo $i; ?>"></span>
                <?php endfor; ?>
            </div>

            <!-- Logo / wordmark -->
            <div class="bila-splash__inner">
                <?php if ( $splash_logo ) : ?>
                    <div class="bila-splash__logo">
                        <img
                            src="<?php echo esc_url( $splash_logo ); ?>"
                            alt="<?php esc_attr_e( 'BILA Gemstones & Jewellery', BILA_TEXT_DOMAIN ); ?>"
                            class="bila-splash__logo-img"
                            width="340"
                            height="auto"
                            loading="eager"
                            decoding="async"
                        />
                        <div class="bila-splash__sweep" aria-hidden="true"></div>
                    </div>
                <?php else : ?>
                    <div class="bila-splash__wordmark">
                        <span class="bila-splash__brand">BILA</span>
                        <span class="bila-splash__tagline">GEMSTONES &amp; JEWELLERY</span>
                        <div class="bila-splash__sweep" aria-hidden="true"></div>
                    </div>
                <?php endif; ?>

                <div class="bila-splash__rule" aria-hidden="true"></div>

                <p class="bila-splash__hint">
                    <?php esc_html_e( 'Click anywhere to enter', BILA_TEXT_DOMAIN ); ?>
                </p>
            </div>
        </div>
        <?php
    }
}
