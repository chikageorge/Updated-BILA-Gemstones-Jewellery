---
name: BILA plugin splash settings
description: New splash screen option keys added to bila_general_settings; allowlist values for style and display mode
---

## Rule
Any addition to the splash screen configuration must:
1. Add a default to `BILA_Settings::get_defaults()` in `class-bila-settings.php`
2. Sanitise and save the value in `save_general()` using an allowlist for enum fields
3. Add the corresponding form element in `admin/views/general-settings.php`
4. Pass the value to JS via `wp_localize_script` in `class-bila-splash.php` if JS needs it
5. Rebuild the ZIP after all changes

## Current splash keys in bila_general_settings
- `splash_enabled` — '1'/'0', default '1'
- `splash_duration` — int, default 3
- `splash_logo` — URL string, default ''
- `splash_logo_id` — int (WP attachment ID), default 0
- `splash_style` — allowed: ['luxury-gold', 'elegant-fade', 'cinematic'], default 'luxury-gold'
- `splash_display_mode` — allowed: ['first-visit', 'every-page', 'homepage-only'], default 'first-visit'

**Why:** The save handler allowlists enum fields explicitly; adding a new style or mode without updating the allowlist in save_general() will cause the value to silently fall back to the default.

**How to apply:** When extending splash options, update all 4 locations (defaults, save handler, admin view, splash PHP) and rebuild the ZIP.
