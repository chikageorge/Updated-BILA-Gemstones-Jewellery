<?php
/**
 * BILA Gallery – admin column enhancements for the bila_gallery post type.
 *
 * Adds sortable admin columns (Item Type, Item Code, Availability, Flags)
 * and a quick filter dropdown for Item Type on the post list screen.
 *
 * @package BILA_Gemstones_Jewellery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BILA_Gallery {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Admin columns
        add_filter( 'manage_bila_gallery_posts_columns',       [ $this, 'add_columns' ] );
        add_action( 'manage_bila_gallery_posts_custom_column', [ $this, 'render_column' ], 10, 2 );
        add_filter( 'manage_edit-bila_gallery_sortable_columns', [ $this, 'sortable_columns' ] );

        // Filter dropdown by item type
        add_action( 'restrict_manage_posts', [ $this, 'filter_dropdown' ] );
        add_filter( 'parse_query',           [ $this, 'apply_filter' ] );
    }

    // ── Admin columns ─────────────────────────────────────────────────────────

    public function add_columns( $columns ) {
        $new = [];
        foreach ( $columns as $key => $label ) {
            $new[ $key ] = $label;
            if ( 'title' === $key ) {
                $new['bila_item_type']   = __( 'Type', BILA_TEXT_DOMAIN );
                $new['bila_item_code']   = __( 'Item Code', BILA_TEXT_DOMAIN );
                $new['bila_availability']= __( 'Availability', BILA_TEXT_DOMAIN );
                $new['bila_flags']       = __( 'Flags', BILA_TEXT_DOMAIN );
            }
        }
        return $new;
    }

    public function render_column( $column, $post_id ) {
        switch ( $column ) {
            case 'bila_item_type':
                $type = get_post_meta( $post_id, 'bila_item_type', true );
                echo $type ? esc_html( ucfirst( $type ) ) : '—';
                break;

            case 'bila_item_code':
                $code = get_post_meta( $post_id, 'bila_item_code', true );
                echo $code ? '<code>' . esc_html( $code ) . '</code>' : '—';
                break;

            case 'bila_availability':
                $avail = get_post_meta( $post_id, 'bila_availability', true );
                $labels = [
                    'available' => '<span style="color:#28a745;">Available</span>',
                    'enquire'   => '<span style="color:#fd7e14;">Enquire</span>',
                    'sold'      => '<span style="color:#dc3545;text-decoration:line-through;">Sold</span>',
                ];
                echo isset( $labels[ $avail ] ) ? wp_kses_post( $labels[ $avail ] ) : '—';
                break;

            case 'bila_flags':
                $flags = [];
                if ( get_post_meta( $post_id, 'bila_featured',    true ) === '1' ) $flags[] = 'Featured';
                if ( get_post_meta( $post_id, 'bila_new_arrival', true ) === '1' ) $flags[] = 'New';
                if ( get_post_meta( $post_id, 'bila_handmade',    true ) === '1' ) $flags[] = 'Handmade';
                if ( get_post_meta( $post_id, 'bila_bespoke',     true ) === '1' ) $flags[] = 'Bespoke';
                echo $flags ? esc_html( implode( ', ', $flags ) ) : '—';
                break;
        }
    }

    public function sortable_columns( $columns ) {
        $columns['bila_item_type']    = 'bila_item_type';
        $columns['bila_availability'] = 'bila_availability';
        return $columns;
    }

    // ── Item-type filter dropdown ─────────────────────────────────────────────

    public function filter_dropdown( $post_type ) {
        if ( 'bila_gallery' !== $post_type ) {
            return;
        }
        $current = sanitize_text_field( $_GET['bila_item_type_filter'] ?? '' );
        ?>
        <select name="bila_item_type_filter">
            <option value=""><?php esc_html_e( 'All Types', BILA_TEXT_DOMAIN ); ?></option>
            <option value="gemstone"  <?php selected( $current, 'gemstone' ); ?>><?php esc_html_e( 'Gemstone', BILA_TEXT_DOMAIN ); ?></option>
            <option value="jewellery" <?php selected( $current, 'jewellery' ); ?>><?php esc_html_e( 'Jewellery', BILA_TEXT_DOMAIN ); ?></option>
        </select>
        <?php
    }

    public function apply_filter( $query ) {
        global $pagenow;
        if (
            ! is_admin() ||
            'edit.php' !== $pagenow ||
            ! $query->is_main_query() ||
            ( $query->get( 'post_type' ) !== 'bila_gallery' )
        ) {
            return;
        }

        $filter = sanitize_text_field( $_GET['bila_item_type_filter'] ?? '' );
        if ( ! $filter ) {
            return;
        }

        $meta_query   = (array) $query->get( 'meta_query' );
        $meta_query[] = [
            'key'     => 'bila_item_type',
            'value'   => $filter,
            'compare' => '=',
        ];
        $query->set( 'meta_query', $meta_query );
    }
}
