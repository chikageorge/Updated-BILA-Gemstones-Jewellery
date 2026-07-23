<?php
/**
 * BILA Certifications – admin columns and frontend shortcode for certifications.
 *
 * Adds admin list columns (Certificate Number, Lab, Date) for the
 * bila_certification post type and registers the [bila_certifications]
 * shortcode for frontend display.
 *
 * @package BILA_Gemstones_Jewellery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BILA_Certifications {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Admin columns
        add_filter( 'manage_bila_certification_posts_columns',       [ $this, 'add_columns' ] );
        add_action( 'manage_bila_certification_posts_custom_column', [ $this, 'render_column' ], 10, 2 );

        // Frontend shortcode: [bila_certifications limit="6"]
        add_shortcode( 'bila_certifications', [ $this, 'sc_certifications' ] );
    }

    // ── Admin columns ─────────────────────────────────────────────────────────

    public function add_columns( $columns ) {
        $new = [];
        foreach ( $columns as $key => $label ) {
            $new[ $key ] = $label;
            if ( 'title' === $key ) {
                $new['bila_cert_number']  = __( 'Certificate No.', BILA_TEXT_DOMAIN );
                $new['bila_cert_lab']     = __( 'Laboratory', BILA_TEXT_DOMAIN );
                $new['bila_cert_date']    = __( 'Date', BILA_TEXT_DOMAIN );
                $new['bila_cert_gemstone']= __( 'Gemstone', BILA_TEXT_DOMAIN );
            }
        }
        return $new;
    }

    public function render_column( $column, $post_id ) {
        switch ( $column ) {
            case 'bila_cert_number':
                $val = get_post_meta( $post_id, 'bila_cert_number', true );
                echo $val ? '<code>' . esc_html( $val ) . '</code>' : '—';
                break;

            case 'bila_cert_lab':
                $val = get_post_meta( $post_id, 'bila_cert_lab', true );
                echo $val ? esc_html( $val ) : '—';
                break;

            case 'bila_cert_date':
                $val = get_post_meta( $post_id, 'bila_cert_date', true );
                echo $val ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $val ) ) ) : '—';
                break;

            case 'bila_cert_gemstone':
                $val = get_post_meta( $post_id, 'bila_cert_gemstone', true );
                echo $val ? esc_html( $val ) : '—';
                break;
        }
    }

    // ── Shortcode ─────────────────────────────────────────────────────────────

    /**
     * [bila_certifications limit="6"]
     * Renders a grid of certification cards.
     */
    public function sc_certifications( $atts ) {
        $atts = shortcode_atts( [ 'limit' => 6 ], $atts );

        $query = new WP_Query( [
            'post_type'      => 'bila_certification',
            'post_status'    => 'publish',
            'posts_per_page' => absint( $atts['limit'] ),
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        ob_start();
        if ( $query->have_posts() ) :
            echo '<div class="bila-certifications-grid">';
            while ( $query->have_posts() ) : $query->the_post();
                $cert_number  = get_post_meta( get_the_ID(), 'bila_cert_number',  true );
                $cert_lab     = get_post_meta( get_the_ID(), 'bila_cert_lab',     true );
                $cert_date    = get_post_meta( get_the_ID(), 'bila_cert_date',    true );
                $cert_gemstone= get_post_meta( get_the_ID(), 'bila_cert_gemstone',true );
                $cert_image   = get_post_meta( get_the_ID(), 'bila_cert_image',   true );
                ?>
                <article class="bila-cert-card">
                    <?php if ( $cert_image ) : ?>
                        <div class="bila-cert-card__image">
                            <a href="<?php the_permalink(); ?>">
                                <img src="<?php echo esc_url( $cert_image ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
                            </a>
                        </div>
                    <?php elseif ( has_post_thumbnail() ) : ?>
                        <div class="bila-cert-card__image">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
                        </div>
                    <?php endif; ?>
                    <div class="bila-cert-card__body">
                        <h3 class="bila-cert-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <?php if ( $cert_gemstone ) : ?>
                            <p class="bila-cert-card__gemstone"><?php echo esc_html( $cert_gemstone ); ?></p>
                        <?php endif; ?>
                        <?php if ( $cert_lab ) : ?>
                            <p class="bila-cert-card__lab"><?php echo esc_html( $cert_lab ); ?></p>
                        <?php endif; ?>
                        <?php if ( $cert_number ) : ?>
                            <p class="bila-cert-card__number">
                                <?php esc_html_e( 'Certificate No.', BILA_TEXT_DOMAIN ); ?>:
                                <code><?php echo esc_html( $cert_number ); ?></code>
                            </p>
                        <?php endif; ?>
                        <?php if ( $cert_date ) : ?>
                            <p class="bila-cert-card__date">
                                <?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $cert_date ) ) ); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </article>
                <?php
            endwhile;
            echo '</div>';
            wp_reset_postdata();
        else :
            echo '<p class="bila-empty-state">' . esc_html__( 'No certifications found.', BILA_TEXT_DOMAIN ) . '</p>';
        endif;
        return ob_get_clean();
    }
}
