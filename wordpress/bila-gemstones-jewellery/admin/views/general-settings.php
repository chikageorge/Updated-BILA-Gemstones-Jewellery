<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

$opts        = BILA_Settings::get_all();
$reset_url   = add_query_arg( 'bila_reset_splash', '1', home_url( '/' ) );
$preview_url = add_query_arg( 'bila_reset_splash', '1', home_url( '/' ) );
?>
<div class="wrap bila-settings-wrap">
    <h1><?php esc_html_e( 'General Settings', BILA_TEXT_DOMAIN ); ?></h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="bila-save-notice"><?php esc_html_e( 'Settings saved successfully.', BILA_TEXT_DOMAIN ); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php wp_nonce_field( 'bila_save_general' ); ?>
        <input type="hidden" name="action" value="bila_save_general" />

        <!-- ── WhatsApp Configuration ──────────────────────────────────────── -->
        <div class="bila-settings-section">
            <h2><?php esc_html_e( 'WhatsApp Configuration', BILA_TEXT_DOMAIN ); ?></h2>
            <table class="form-table">
                <tr>
                    <th><label for="whatsapp_number"><?php esc_html_e( 'WhatsApp Number', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <input type="text" id="whatsapp_number" name="whatsapp_number"
                               value="<?php echo esc_attr( $opts['whatsapp_number'] ); ?>"
                               class="regular-text" placeholder="+2348000000000" />
                        <p class="description">
                            <?php esc_html_e( 'Include country code. Example: +2348012345678. Used for the floating WhatsApp button and all product enquiry links.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th><label for="whatsapp_message"><?php esc_html_e( 'Default WhatsApp Message', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <textarea id="whatsapp_message" name="whatsapp_message" rows="3" class="large-text"><?php echo esc_textarea( $opts['whatsapp_message'] ); ?></textarea>
                        <p class="description">
                            <?php esc_html_e( 'Default greeting message for the general floating WhatsApp button. Product-specific enquiry buttons automatically include the product name, item code, and URL.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ── Contact Details ──────────────────────────────────────────────── -->
        <div class="bila-settings-section">
            <h2><?php esc_html_e( 'Contact Details', BILA_TEXT_DOMAIN ); ?></h2>
            <table class="form-table">
                <tr>
                    <th><label for="phone"><?php esc_html_e( 'Phone Number', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <input type="text" id="phone" name="phone"
                               value="<?php echo esc_attr( $opts['phone'] ); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e( 'Displayed in the [bila_contact] shortcode block.', BILA_TEXT_DOMAIN ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><label for="email"><?php esc_html_e( 'Email Address', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <input type="email" id="email" name="email"
                               value="<?php echo esc_attr( $opts['email'] ); ?>" class="regular-text" />
                        <p class="description"><?php esc_html_e( 'Displayed in the [bila_contact] shortcode block.', BILA_TEXT_DOMAIN ); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ── Splash Screen ────────────────────────────────────────────────── -->
        <div class="bila-settings-section">
            <h2><?php esc_html_e( 'Splash Screen / Intro Animation', BILA_TEXT_DOMAIN ); ?></h2>
            <p class="description" style="margin-bottom:1.25rem;">
                <?php esc_html_e( 'The BILA animated intro displays a luxury dark screen with the BILA logo before the website loads. Configure it below.', BILA_TEXT_DOMAIN ); ?>
            </p>
            <table class="form-table">

                <!-- A. Enable/Disable -->
                <tr>
                    <th><?php esc_html_e( 'Enable Splash Screen', BILA_TEXT_DOMAIN ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="splash_enabled" value="1"
                                   <?php checked( $opts['splash_enabled'], '1' ); ?> />
                            <?php esc_html_e( 'Show the animated BILA intro screen to visitors', BILA_TEXT_DOMAIN ); ?>
                        </label>
                        <p class="description">
                            <?php esc_html_e( 'When disabled the splash screen is completely hidden and the site loads immediately.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>

                <!-- B. Splash Logo -->
                <tr>
                    <th><?php esc_html_e( 'Splash Logo', BILA_TEXT_DOMAIN ); ?></th>
                    <td>
                        <p class="description" style="margin-bottom:0.75rem;">
                            <?php esc_html_e( 'Select the transparent BILA logo PNG from the Media Library. If no logo is set the plugin uses the default BILA logo asset.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                        <div class="bila-media-picker">
                            <button type="button"
                                    class="button button-secondary bila-pick-image"
                                    data-target="#splash_logo"
                                    data-preview="#splash_logo_preview">
                                <?php esc_html_e( 'Select Logo from Media Library', BILA_TEXT_DOMAIN ); ?>
                            </button>
                            <?php if ( $opts['splash_logo'] ) : ?>
                                <button type="button" class="button bila-remove-splash-logo">
                                    <?php esc_html_e( 'Remove Logo', BILA_TEXT_DOMAIN ); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" id="splash_logo" name="splash_logo"
                               value="<?php echo esc_url( $opts['splash_logo'] ); ?>" />
                        <input type="hidden" id="splash_logo_id" name="splash_logo_id"
                               value="<?php echo esc_attr( $opts['splash_logo_id'] ); ?>" />
                        <?php if ( $opts['splash_logo'] ) : ?>
                            <div style="margin-top:0.75rem;">
                                <img id="splash_logo_preview"
                                     src="<?php echo esc_url( $opts['splash_logo'] ); ?>"
                                     alt="Splash logo preview"
                                     class="bila-media-preview visible"
                                     style="max-height:80px; background:#111; padding:0.5rem; border-radius:4px;" />
                            </div>
                        <?php else : ?>
                            <img id="splash_logo_preview"
                                 src=""
                                 alt=""
                                 class="bila-media-preview"
                                 style="max-height:80px; background:#111; padding:0.5rem; border-radius:4px; margin-top:0.75rem;" />
                        <?php endif; ?>
                        <p class="description" style="margin-top:0.5rem;">
                            <?php esc_html_e( 'Recommended: PNG with transparent background, minimum 600px wide. The logo will be displayed at up to 340px wide, responsive on mobile.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>

                <!-- C. Animation Duration -->
                <tr>
                    <th><label for="splash_duration"><?php esc_html_e( 'Auto-dismiss After (seconds)', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <input type="number" id="splash_duration" name="splash_duration"
                               value="<?php echo absint( $opts['splash_duration'] ); ?>"
                               min="1" max="10" class="small-text" />
                        <span style="margin-left:0.5rem;color:#888;">seconds</span>
                        <p class="description">
                            <?php esc_html_e( 'How long the intro stays visible before automatically transitioning to the website. Default: 3 seconds. Visitors can also click anywhere to skip it.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>

                <!-- D. Animation Style -->
                <tr>
                    <th><label for="splash_style"><?php esc_html_e( 'Animation Style', BILA_TEXT_DOMAIN ); ?></label></th>
                    <td>
                        <select id="splash_style" name="splash_style">
                            <option value="luxury-gold" <?php selected( $opts['splash_style'], 'luxury-gold' ); ?>>
                                <?php esc_html_e( 'Luxury Gold — Gold light sweep, ambient glow (recommended)', BILA_TEXT_DOMAIN ); ?>
                            </option>
                            <option value="elegant-fade" <?php selected( $opts['splash_style'], 'elegant-fade' ); ?>>
                                <?php esc_html_e( 'Elegant Fade — Soft fade-in, no sweep (minimalist)', BILA_TEXT_DOMAIN ); ?>
                            </option>
                            <option value="cinematic" <?php selected( $opts['splash_style'], 'cinematic' ); ?>>
                                <?php esc_html_e( 'Cinematic Reveal — Slower, dramatic entrance', BILA_TEXT_DOMAIN ); ?>
                            </option>
                        </select>
                        <p class="description">
                            <?php esc_html_e( 'All styles use the dark luxury background with the BILA logo. Choose the animation feel that best suits your brand presentation.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>

                <!-- F. Display Mode -->
                <tr>
                    <th><?php esc_html_e( 'Show Splash Screen On', BILA_TEXT_DOMAIN ); ?></th>
                    <td>
                        <fieldset>
                            <label style="display:block;margin-bottom:0.5rem;">
                                <input type="radio" name="splash_display_mode" value="first-visit"
                                       <?php checked( $opts['splash_display_mode'], 'first-visit' ); ?> />
                                <strong><?php esc_html_e( 'First visit only', BILA_TEXT_DOMAIN ); ?></strong>
                                — <?php esc_html_e( 'Shows once per browser. Uses localStorage so it does not repeat on return visits. (Recommended)', BILA_TEXT_DOMAIN ); ?>
                            </label>
                            <label style="display:block;margin-bottom:0.5rem;">
                                <input type="radio" name="splash_display_mode" value="homepage-only"
                                       <?php checked( $opts['splash_display_mode'], 'homepage-only' ); ?> />
                                <strong><?php esc_html_e( 'First visit — Homepage only', BILA_TEXT_DOMAIN ); ?></strong>
                                — <?php esc_html_e( 'Same as first-visit but restricted to the homepage.', BILA_TEXT_DOMAIN ); ?>
                            </label>
                            <label style="display:block;">
                                <input type="radio" name="splash_display_mode" value="every-page"
                                       <?php checked( $opts['splash_display_mode'], 'every-page' ); ?> />
                                <strong><?php esc_html_e( 'Every page load', BILA_TEXT_DOMAIN ); ?></strong>
                                — <?php esc_html_e( 'Shows on every page. Not recommended for general use as it interrupts navigation.', BILA_TEXT_DOMAIN ); ?>
                            </label>
                        </fieldset>
                    </td>
                </tr>

                <!-- Test / Reset -->
                <tr>
                    <th><?php esc_html_e( 'Test Animation', BILA_TEXT_DOMAIN ); ?></th>
                    <td>
                        <a href="<?php echo esc_url( $preview_url ); ?>"
                           class="button button-secondary"
                           target="_blank"
                           rel="noopener noreferrer">
                            <?php esc_html_e( '▶ Preview Splash on Website', BILA_TEXT_DOMAIN ); ?>
                        </a>
                        <p class="description">
                            <?php esc_html_e( 'Opens your homepage with the splash reset so you can preview the current animation settings. The reset only affects the browser opening this link.', BILA_TEXT_DOMAIN ); ?>
                        </p>
                    </td>
                </tr>

            </table>
        </div>

        <?php submit_button( __( 'Save Settings', BILA_TEXT_DOMAIN ) ); ?>
    </form>
</div>

<script>
// Remove splash logo
document.addEventListener('DOMContentLoaded', function () {
    var removeBtn = document.querySelector('.bila-remove-splash-logo');
    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            document.getElementById('splash_logo').value    = '';
            document.getElementById('splash_logo_id').value = '';
            var preview = document.getElementById('splash_logo_preview');
            if (preview) { preview.src = ''; preview.classList.remove('visible'); }
            removeBtn.style.display = 'none';
        });
    }

    // Keep logo_id in sync when media picker selects an image
    jQuery(document).on('bila_media_selected', '#splash_logo', function(e, att) {
        if (att && att.id) {
            document.getElementById('splash_logo_id').value = att.id;
        }
    });
});
</script>
