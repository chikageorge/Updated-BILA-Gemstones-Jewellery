<?php
/**
 * BILA Events – admin column enhancements for the bila_event post type.
 *
 * Adds admin list columns (Date, Location, Category) and a filter
 * dropdown for event category on the post list screen.
 *
 * @package BILA_Gemstones_Jewellery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BILA_Events {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Admin columns
        add_filter( 'manage_bila_event_posts_columns',       [ $this, 'add_columns' ] );
        add_action( 'manage_bila_event_posts_custom_column', [ $this, 'render_column' ], 10, 2 );
        add_filter( 'manage_edit-bila_event_sortable_columns', [ $this, 'sortable_columns' ] );

        // Category filter dropdown
        add_action( 'restrict_manage_posts', [ $this, 'filter_dropdown' ] );
        add_filter( 'parse_query',           [ $this, 'apply_filter' ] );
    }

    // ── Admin columns ─────────────────────────────────────────────────────────

    public function add_columns( $columns ) {
        $new = [];
        foreach ( $columns as $key => $label ) {
            $new[ $key ] = $label;
            if ( 'title' === $key ) {
                $new['bila_event_date']           = __( 'Event Date', BILA_TEXT_DOMAIN );
                $new['bila_event_location']       = __( 'Location', BILA_TEXT_DOMAIN );
                $new['bila_event_category_label'] = __( 'Category', BILA_TEXT_DOMAIN );
            }
        }
        return $new;
    }

    public function render_column( $column, $post_id ) {
        switch ( $column ) {
            case 'bila_event_date':
                $val = get_post_meta( $post_id, 'bila_event_date', true );
                if ( $val ) {
                    echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $val ) ) );
                } else {
                    echo '—';
                }
                break;

            case 'bila_event_location':
                $val = get_post_meta( $post_id, 'bila_event_location', true );
                echo $val ? esc_html( $val ) : '—';
                break;

            case 'bila_event_category_label':
                $val = get_post_meta( $post_id, 'bila_event_category_label', true );
                $labels = [
                    'news'         => __( 'News', BILA_TEXT_DOMAIN ),
                    'event'        => __( 'Event', BILA_TEXT_DOMAIN ),
                    'exhibition'   => __( 'Exhibition', BILA_TEXT_DOMAIN ),
                    'launch'       => __( 'Product Launch', BILA_TEXT_DOMAIN ),
                    'announcement' => __( 'Announcement', BILA_TEXT_DOMAIN ),
                ];
                echo isset( $labels[ $val ] ) ? esc_html( $labels[ $val ] ) : ( $val ? esc_html( ucfirst( $val ) ) : '—' );
                break;
        }
    }

    public function sortable_columns( $columns ) {
        $columns['bila_event_date'] = 'bila_event_date';
        return $columns;
    }

    // ── Category filter dropdown ──────────────────────────────────────────────

    public function filter_dropdown( $post_type ) {
        if ( 'bila_event' !== $post_type ) {
            return;
        }
        $current = sanitize_text_field( $_GET['bila_event_cat_filter'] ?? '' );
        $options = [
            'news'         => __( 'News', BILA_TEXT_DOMAIN ),
            'event'        => __( 'Event', BILA_TEXT_DOMAIN ),
            'exhibition'   => __( 'Exhibition', BILA_TEXT_DOMAIN ),
            'launch'       => __( 'Product Launch', BILA_TEXT_DOMAIN ),
            'announcement' => __( 'Announcement', BILA_TEXT_DOMAIN ),
        ];
        ?>
        <select name="bila_event_cat_filter">
            <option value=""><?php esc_html_e( 'All Categories', BILA_TEXT_DOMAIN ); ?></option>
            <?php foreach ( $options as $val => $label ) : ?>
                <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current, $val ); ?>>
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    public function apply_filter( $query ) {
        global $pagenow;
        if (
            ! is_admin() ||
            'edit.php' !== $pagenow ||
            ! $query->is_main_query() ||
            ( $query->get( 'post_type' ) !== 'bila_event' )
        ) {
            return;
        }

        $filter = sanitize_text_field( $_GET['bila_event_cat_filter'] ?? '' );
        if ( ! $filter ) {
            return;
        }

        $meta_query   = (array) $query->get( 'meta_query' );
        $meta_query[] = [
            'key'     => 'bila_event_category_label',
            'value'   => $filter,
            'compare' => '=',
        ];
        $query->set( 'meta_query', $meta_query );
    }
}
