<?php
/**
 * BILA Settings – options management.
 *
 * @package BILA_Gemstones_Jewellery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BILA_Settings {

    private static $instance  = null;
    const OPTION_GENERAL      = 'bila_general_settings';
    const OPTION_HOMEPAGE     = 'bila_homepage_settings';
    const OPTION_ABOUT        = 'bila_about_settings';
    const OPTION_CONTACT      = 'bila_contact_settings';

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_post_bila_save_general',  [ $this, 'save_general' ] );
        add_action( 'admin_post_bila_save_homepage', [ $this, 'save_homepage' ] );
        add_action( 'admin_post_bila_save_about',    [ $this, 'save_about' ] );
        add_action( 'admin_post_bila_save_contact',  [ $this, 'save_contact' ] );
    }

    // ── Default values ────────────────────────────────────────────────────────

    public static function get_defaults() {
        return [
            // Contact & WhatsApp
            'whatsapp_number'    => '',
            'whatsapp_message'   => 'Hello BILA Gemstones & Jewellery, I am interested in your collection.',
            'phone'              => '',
            'email'              => '',
            'address'            => 'Ikoyi, Lagos State, Nigeria',
            'business_hours'     => 'Monday – Saturday: 9:00 AM – 6:00 PM',
            'google_maps_url'    => '',

            // Splash screen — core
            'splash_enabled'      => '1',
            'splash_duration'     => '3',

            // Splash screen — logo (admin-uploaded transparent PNG)
            'splash_logo'         => '',   // URL of selected logo image
            'splash_logo_id'      => '',   // Attachment ID (for wp_get_attachment_image)

            // Splash screen — animation style
            // 'luxury-gold' | 'elegant-fade' | 'cinematic'
            'splash_style'        => 'luxury-gold',

            // Splash screen — display mode
            // 'first-visit' | 'every-page' | 'homepage-only'
            'splash_display_mode' => 'first-visit',

            // Homepage / hero
            'hero_headline'      => 'Exceptional Gemstones. Timeless Jewellery.',
            'hero_subtext'       => 'Discover rare stones of extraordinary character and bespoke jewellery crafted to endure generations.',
            'hero_image'         => '',

            // About us
            'about_story'        => 'BILA Gemstones & Jewellery was founded on the belief that every exceptional stone deserves to be seen by the world. Based in Ikoyi, Lagos, we source and craft with uncompromising standards.',
            'about_image'        => '',
            'about_vision'       => 'To become Africa\'s most trusted luxury gemstone and jewellery house.',
            'about_mission'      => 'To connect the world with the finest gemstones from Africa and beyond, crafted into pieces that endure.',
        ];
    }

    public static function maybe_insert_defaults() {
        $existing = get_option( self::OPTION_GENERAL );
        if ( ! $existing ) {
            update_option( self::OPTION_GENERAL, self::get_defaults() );
        }
    }

    // ── Getters ───────────────────────────────────────────────────────────────

    public static function get( $key, $default = '' ) {
        $options = get_option( self::OPTION_GENERAL, [] );
        if ( isset( $options[ $key ] ) && $options[ $key ] !== '' ) {
            return $options[ $key ];
        }
        $defaults = self::get_defaults();
        if ( isset( $defaults[ $key ] ) ) {
            return $defaults[ $key ];
        }
        return $default;
    }

    public static function get_homepage( $key, $default = '' ) {
        $options = get_option( self::OPTION_HOMEPAGE, [] );
        return isset( $options[ $key ] ) ? $options[ $key ] : self::get( $key, $default );
    }

    public static function get_all() {
        return wp_parse_args( get_option( self::OPTION_GENERAL, [] ), self::get_defaults() );
    }

    // ── Save handlers ─────────────────────────────────────────────────────────

    public function save_general() {
        check_admin_referer( 'bila_save_general' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $opts = self::get_all();

        // WhatsApp & contact
        $opts['whatsapp_number']  = sanitize_text_field( wp_unslash( $_POST['whatsapp_number'] ?? '' ) );
        $opts['whatsapp_message'] = sanitize_textarea_field( wp_unslash( $_POST['whatsapp_message'] ?? '' ) );
        $opts['phone']            = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
        $opts['email']            = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

        // Splash — core
        $opts['splash_enabled']  = isset( $_POST['splash_enabled'] ) ? '1' : '0';
        $opts['splash_duration'] = absint( $_POST['splash_duration'] ?? 3 );

        // Splash — logo (admin media picker)
        $opts['splash_logo']    = esc_url_raw( wp_unslash( $_POST['splash_logo'] ?? '' ) );
        $opts['splash_logo_id'] = absint( $_POST['splash_logo_id'] ?? 0 );

        // Splash — style
        $allowed_styles         = [ 'luxury-gold', 'elegant-fade', 'cinematic' ];
        $raw_style              = sanitize_key( wp_unslash( $_POST['splash_style'] ?? 'luxury-gold' ) );
        $opts['splash_style']   = in_array( $raw_style, $allowed_styles, true ) ? $raw_style : 'luxury-gold';

        // Splash — display mode
        $allowed_modes               = [ 'first-visit', 'every-page', 'homepage-only' ];
        $raw_mode                    = sanitize_key( wp_unslash( $_POST['splash_display_mode'] ?? 'first-visit' ) );
        $opts['splash_display_mode'] = in_array( $raw_mode, $allowed_modes, true ) ? $raw_mode : 'first-visit';

        update_option( self::OPTION_GENERAL, $opts );
        wp_redirect( admin_url( 'admin.php?page=bila-settings&saved=1' ) );
        exit;
    }

    public function save_homepage() {
        check_admin_referer( 'bila_save_homepage' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $opts = self::get_all();
        $opts['hero_headline'] = sanitize_text_field( wp_unslash( $_POST['hero_headline'] ?? '' ) );
        $opts['hero_subtext']  = sanitize_textarea_field( wp_unslash( $_POST['hero_subtext'] ?? '' ) );
        $opts['hero_image']    = esc_url_raw( wp_unslash( $_POST['hero_image'] ?? '' ) );
        update_option( self::OPTION_GENERAL, $opts );
        wp_redirect( admin_url( 'admin.php?page=bila-homepage&saved=1' ) );
        exit;
    }

    public function save_about() {
        check_admin_referer( 'bila_save_about' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $opts = self::get_all();
        $opts['about_story']  = wp_kses_post( wp_unslash( $_POST['about_story'] ?? '' ) );
        $opts['about_image']  = esc_url_raw( wp_unslash( $_POST['about_image'] ?? '' ) );
        $opts['about_vision'] = sanitize_text_field( wp_unslash( $_POST['about_vision'] ?? '' ) );
        $opts['about_mission']= sanitize_text_field( wp_unslash( $_POST['about_mission'] ?? '' ) );
        update_option( self::OPTION_GENERAL, $opts );
        wp_redirect( admin_url( 'admin.php?page=bila-about&saved=1' ) );
        exit;
    }

    public function save_contact() {
        check_admin_referer( 'bila_save_contact' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $opts = self::get_all();
        $opts['address']        = sanitize_textarea_field( wp_unslash( $_POST['address'] ?? '' ) );
        $opts['business_hours'] = sanitize_textarea_field( wp_unslash( $_POST['business_hours'] ?? '' ) );
        $opts['google_maps_url']= esc_url_raw( wp_unslash( $_POST['google_maps_url'] ?? '' ) );
        update_option( self::OPTION_GENERAL, $opts );
        wp_redirect( admin_url( 'admin.php?page=bila-contact&saved=1' ) );
        exit;
    }
}
