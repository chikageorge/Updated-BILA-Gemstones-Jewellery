# BILA Gemstones & Jewellery — Plugin Documentation

**Version:** 1.0.0  
**Author:** BILA Gemstones & Jewellery  
**Compatibility:** WordPress 6.0+  
**PHP:** 8.0+

---

## A. Project Overview

### Purpose

The BILA Gemstones & Jewellery WordPress plugin is a complete content management system built for a premium luxury gemstone and jewellery brand. It adds custom post types, admin management interfaces, an animated splash screen, WhatsApp ordering, and a full set of frontend shortcodes — all without requiring any third-party page builders.

### Main Features

| Feature | Description |
|---|---|
| Gallery CMS | Manage gemstones and jewellery with rich product metadata |
| Taxonomy System | Gemstone categories, jewellery categories, item types |
| Collection Flags | Featured, New Arrival, Handmade, Bespoke |
| Certifications | Store and display gemstone lab certificates |
| Events & News | Announce exhibitions, launches, and news |
| Splash Screen | Cinematic animated intro with the transparent BILA logo |
| WhatsApp Ordering | Floating button + per-product enquiry links |
| Admin Dashboard | Counts, quick actions, shortcode reference |
| Settings Pages | Homepage hero, About Us, Contact, General/Splash |
| Shortcodes | 10 shortcodes for embedding content anywhere |
| Demo Content | Auto-inserts sample data on first activation |

### Architecture Overview

```
bila-gemstones-jewellery/
│
├── bila-gemstones-jewellery.php   ← Plugin entry, autoloader, hooks
│
├── includes/                      ← PHP class files (autoloaded)
│   ├── class-bila-admin.php       ← Admin menus and pages
│   ├── class-bila-certifications.php  ← Certifications admin columns + shortcode
│   ├── class-bila-demo-content.php    ← Sample data installer
│   ├── class-bila-events.php          ← Events admin columns + filters
│   ├── class-bila-frontend.php        ← Shortcodes, templates, public scripts
│   ├── class-bila-gallery.php         ← Gallery admin columns + filters
│   ├── class-bila-meta-boxes.php      ← Post-type meta boxes
│   ├── class-bila-post-types.php      ← CPT and taxonomy registration
│   ├── class-bila-settings.php        ← Options storage and save handlers
│   ├── class-bila-splash.php          ← Animated splash screen renderer
│   └── class-bila-whatsapp.php        ← WhatsApp URL builder + shortcode
│
├── admin/
│   ├── css/admin.css              ← Admin interface styles
│   ├── js/admin.js                ← Media picker, JS helpers
│   └── views/                     ← Admin page templates
│       ├── dashboard.php
│       ├── general-settings.php
│       ├── homepage-settings.php
│       ├── about-us.php
│       └── contact-settings.php
│
├── public/
│   ├── css/bila-public.css        ← All frontend styles (splash, cards, grid)
│   └── js/
│       ├── bila-public.js         ← Frontend JS helpers
│       └── bila-splash.js         ← Splash animation controller
│
├── templates/
│   ├── archive-bila_gallery.php   ← Gallery archive page template
│   └── single-bila_gallery.php    ← Individual gallery item template
│
├── assets/
│   └── bila-logo.png              ← Default transparent BILA logo (plugin default)
│
└── DOCUMENTATION.md               ← This file
```

---

## B. WordPress Admin Configuration

### 1. BILA Dashboard

**Location:** WordPress Admin → BILA → Dashboard

The dashboard provides a quick overview of your content:

- **Gallery Items** — Total published gallery items
- **Gemstones** — Items with type = gemstone
- **Jewellery** — Items with type = jewellery
- **Certifications** — Published certification records
- **Events & News** — Published events and news posts

**Quick Actions:**  
Add Gallery Item | Add Event/News | WhatsApp Settings

**Shortcode Reference Table:** Lists all available shortcodes with descriptions.

---

### 2. Gallery

**Location:** WordPress Admin → BILA → Gallery

The gallery list shows all items with custom admin columns:
- **Item Type** (Gemstone / Jewellery)
- **Item Code** (e.g. BILA-GEM-001)
- **Availability** (Available / Enquire / Sold — colour-coded)
- **Flags** (Featured, New, Handmade, Bespoke)

A filter dropdown above the list allows filtering by item type.

**Sorting:** Click column headers to sort by Type or Availability.

---

### 3. Add Gallery Item

**Location:** WordPress Admin → BILA → + Add Gallery Item

When creating a new item, you will see these meta box sections:

#### Product Details (required)

| Field | Description |
|---|---|
| Item Type | Gemstone or Jewellery — determines which spec panel is shown |
| Item Code | Internal reference (e.g. BILA-GEM-001). Included in WhatsApp messages |
| Short Description | Brief 1–2 line summary shown on product cards |
| Price | Optional. Only displayed if "Show Price on Website" is checked |
| Show Price on Website | Checkbox. By default prices are hidden |
| Availability | Available / Enquire / Sold — shown as a badge on product cards |

#### Gemstone Specifications (only fill for gemstone items)

| Field | Description |
|---|---|
| Gemstone Type | e.g. Sapphire, Ruby, Emerald, Tanzanite |
| Colour | e.g. Cornflower Blue, Pigeon Blood Red |
| Cut | e.g. Oval Brilliant, Emerald Cut, Cushion |
| Shape | e.g. Oval, Round, Cushion |
| Carat / Weight | e.g. 4.85 |
| Origin | e.g. Sri Lanka (Ceylon), Colombia (Muzo) |
| Treatment | e.g. Unheated / No Treatment, Minor Oil |
| Certificate Number | Lab certificate reference |
| Issuing Laboratory | e.g. GRS, AGL, GIA |

#### Jewellery Specifications (only fill for jewellery items)

| Field | Description |
|---|---|
| Jewellery Type | e.g. Ring, Necklace, Earrings, Bracelet |
| Metal | e.g. 18k Yellow Gold, 18k White Gold, 22k Yellow Gold |
| Gemstones Used | e.g. Ceylon Blue Sapphire (3.00ct), Brilliant-cut Diamonds |
| Size | Ring size, length, etc. |
| Collection | e.g. BILA Signature Collection, Heritage Collection |
| Craftsmanship Details | Bespoke description of the making process |

#### Gallery Images (sidebar)

Click **Add / Remove Images** to open the WordPress Media Library and select multiple additional product images. These are stored separately from the featured image.

#### Collection Flags (sidebar)

| Flag | Description |
|---|---|
| Featured | Appears in `[bila_featured]` shortcode |
| New Arrival | Appears in `[bila_new_arrivals]` shortcode |
| Handmade | Appears in `[bila_handmade]` shortcode |
| Bespoke | Appears in `[bila_bespoke]` shortcode |

**Recommended usage:** Mark your finest items as Featured. Mark newly received stock as New Arrival. Use Handmade for artisan pieces and Bespoke for custom-commission work.

---

### 4. Certifications

**Location:** WordPress Admin → BILA → Certifications

Add gemstone laboratory certificates. Each certification record has:

| Field | Description |
|---|---|
| Title | Certificate description (e.g. "GRS Certificate – Burmese Ruby") |
| Certificate No. | The laboratory certificate number |
| Laboratory | e.g. Gem Research Swisslab (GRS), American Gemological Laboratories (AGL), GIA |
| Related Gemstone | The gemstone type this certificate covers |
| Certificate Date | Date issued (YYYY-MM-DD) |
| Certificate Image URL | URL to a scan/image of the certificate |

The admin list shows columns for Certificate No., Laboratory, Date, and Gemstone for easy reference.

**Frontend display:** Use `[bila_certifications limit="6"]` to display certification cards.

---

### 5. Events & News

**Location:** WordPress Admin → BILA → Events & News

Use this for exhibitions, product launches, announcements, and news posts.

| Field | Description |
|---|---|
| Title | Event or news headline |
| Content (editor) | Full description of the event or news |
| Excerpt | Short summary shown on the events grid |
| Featured Image | Displayed as the card image |
| Event Date | Date of the event (YYYY-MM-DD) |
| Event Location | e.g. Ikoyi, Lagos |
| Category | News / Event / Exhibition / Product Launch / Announcement |

The admin list shows Event Date, Location, and Category columns. A filter dropdown lets you filter by category.

**Frontend display:** Use `[bila_events limit="3"]` to show the latest events.

---

### 6. Homepage Settings

**Location:** WordPress Admin → BILA → Homepage Settings

Controls the main hero section at the top of your homepage.

| Field | Description |
|---|---|
| Hero Headline | Main heading text (e.g. "Exceptional Gemstones. Timeless Jewellery.") |
| Hero Supporting Text | Subheading / introduction below the headline |
| Hero Background Image | Background image URL. Use WordPress Media Library picker |

**Recommended:** Use the shortcodes on your homepage page in WordPress to build the gallery sections (see Section J for page configuration).

---

### 7. About Us

**Location:** WordPress Admin → BILA → About Us

| Field | Description |
|---|---|
| Our Story | Rich text — the BILA founding story and heritage. Supports HTML |
| About Image | URL of an image for the about section |
| Vision | One-sentence vision statement |
| Mission | One-sentence mission statement |

---

### 8. Contact Settings

**Location:** WordPress Admin → BILA → Contact Settings

| Field | Description |
|---|---|
| Address | Physical address — displayed in `[bila_contact]` shortcode |
| Business Hours | Opening hours text — supports line breaks |
| Google Maps Embed URL | Paste the embed URL from Google Maps for an embedded map |

**Note:** Phone, email, and WhatsApp number are configured under General Settings.

---

### 9. General Settings

**Location:** WordPress Admin → BILA → General Settings

#### WhatsApp Configuration

| Field | Description |
|---|---|
| WhatsApp Number | Full international number (e.g. +2348012345678) |
| Default WhatsApp Message | Message pre-filled for the floating button |

#### Contact Details

| Field | Description |
|---|---|
| Phone Number | Displayed in the `[bila_contact]` shortcode |
| Email Address | Displayed in the `[bila_contact]` shortcode |

#### Splash Screen / Intro Animation

See Section I for full splash screen documentation.

---

## C. Homepage Configuration

The homepage is built using WordPress pages + shortcodes. Create a page in WordPress and use the following shortcodes to build each section:

### Hero Section
Configure via **BILA → Homepage Settings** (headline, subtext, hero image).

### Gallery Sections (using shortcodes)

| Section | Shortcode | Description |
|---|---|---|
| Full Gallery | `[bila_gallery]` | All items |
| Gemstones Only | `[bila_gallery type="gemstone"]` | Filtered to gemstones |
| Jewellery Only | `[bila_gallery type="jewellery"]` | Filtered to jewellery |
| Featured | `[bila_featured limit="6"]` | Items with Featured flag |
| New Arrivals | `[bila_new_arrivals limit="6"]` | Items with New Arrival flag |
| Handmade | `[bila_handmade limit="6"]` | Items with Handmade flag |
| Bespoke | `[bila_bespoke limit="6"]` | Items with Bespoke flag |

### How product sections are controlled

Each gallery item has **Collection Flags** (checkboxes) in the WordPress editor sidebar. Checking "Featured" makes that item appear in `[bila_featured]`. Checking "New Arrival" makes it appear in `[bila_new_arrivals]`, and so on. This gives you full editorial control over which products appear in each homepage section.

---

## D. Gallery Management

### Adding a Gallery Item

1. Go to **BILA → + Add Gallery Item**
2. Enter a **Title** (product name)
3. Set the **Featured Image** (main product photo)
4. Complete the **Product Details** meta box — especially Item Type, Item Code, and Availability
5. Fill in the relevant specification meta box (Gemstone or Jewellery)
6. Add additional images via the **Gallery Images** sidebar panel
7. Check the relevant **Collection Flags** in the sidebar
8. Add product description in the WordPress content editor
9. Click **Publish**

The item immediately appears in gallery shortcodes on the frontend.

---

## E. About Us

Configure via **BILA → About Us**:

- **Our Story** — Full brand narrative. Supports WordPress editor formatting.
- **About Image** — A brand/studio photograph
- **Vision** — Short, powerful vision statement
- **Mission** — Short, clear mission statement

Embed on a page using WordPress's native editor or your theme's about page.

---

## F. Certifications

Each certification record represents an independent laboratory certificate for a specific gemstone. Add them under **BILA → Certifications**.

Display on a page with: `[bila_certifications limit="6"]`

The certification card shows: the title, gemstone type, laboratory name, certificate number, and date issued.

---

## G. Events & News

Use **BILA → Events & News** for any time-sensitive content: exhibitions, new arrivals announcements, product launches, or general brand news.

Display on a page with: `[bila_events limit="6"]`

The events card shows: featured image, title, date, location, excerpt, and a "Read More" link.

---

## H. Contact Settings

Contact information is split across two settings pages:

**General Settings:**
- WhatsApp Number
- Default WhatsApp Message
- Phone Number
- Email Address

**Contact Settings:**
- Physical Address
- Business Hours
- Google Maps Embed URL

Display all contact info on a page with: `[bila_contact]`

This shortcode renders the address, phone, email, business hours, a WhatsApp button, and an embedded Google Maps iframe if configured.

---

## I. Splash Screen / Animation

### What It Does

The BILA splash screen is a full-screen cinematic introduction displayed when a visitor first arrives on the website. It features:
- A deep black luxury background with ambient gold lighting
- Subtle animated gold dust particles
- The BILA logo with a sophisticated fade-in and gold light sweep
- An elegant thin gold rule
- A "Click anywhere to enter" hint
- Auto-dismiss after the configured duration
- Smooth fade-out transition to the website

### Enable / Disable

Go to **BILA → General Settings → Splash Screen**

Check/uncheck **Enable Splash Screen**. When disabled, the website loads immediately with no intro.

### Uploading the Transparent BILA Logo

1. Go to **BILA → General Settings → Splash Screen → Splash Logo**
2. Click **Select Logo from Media Library**
3. Upload or select the transparent BILA logo PNG file
4. Click **Select**
5. A preview will appear with the logo shown on a dark background
6. Save settings

**Recommended logo:** PNG format with transparent background, minimum 600px wide. The logo will display at up to 340px wide on desktop and scales down responsively on mobile.

If no logo is configured, the plugin uses the bundled `assets/bila-logo.png` as the default. If that is also unavailable, the animated BILA wordmark text fallback is shown.

### Animation Duration

Set under **Auto-dismiss After (seconds)**. The default is 3 seconds. Visitors can also click or press Enter/Space/Escape to skip the intro immediately.

### Animation Style

| Style | Description |
|---|---|
| **Luxury Gold** | Gold light sweep animation, ambient glow, gold particles — recommended |
| **Elegant Fade** | Soft fade-in only — minimal, no light sweep |
| **Cinematic Reveal** | Slower, more dramatic entrance |

All three styles use the dark luxury background.

### Display Mode

| Mode | Behaviour |
|---|---|
| **First visit only** (recommended) | Uses `localStorage` so visitors see the intro once, then never again unless they clear their browser data |
| **First visit — Homepage only** | Same as above, but only shown when visiting the homepage |
| **Every page load** | Shows on every browser navigation (uses `sessionStorage` to avoid repetition within a single tab) |

### Testing / Resetting

Click **▶ Preview Splash on Website** in General Settings. This opens the homepage with `?bila_reset_splash=1` in the URL, which clears the "seen" state so the animation plays again.

To reset for all your site visitors (e.g. after a major rebrand), change the display mode to **Every page load** temporarily, then switch it back.

### Reduced-Motion Accessibility

The plugin respects the browser's `prefers-reduced-motion` media query. When a visitor has enabled "Reduce motion" in their operating system, all animations are disabled. The logo and background still appear and the site becomes accessible after the configured duration.

### JavaScript Failsafe

If JavaScript fails to load or execute, the splash screen is hidden via a CSS `<noscript>` rule so the website is always accessible.

---

## J. Frontend Page Configuration

Build pages in WordPress (Pages → Add New) and embed shortcodes in the content:

### Home Page

```
[bila_featured limit="6"]
[bila_new_arrivals limit="6"]
[bila_gallery type="gemstone" limit="8"]
[bila_gallery type="jewellery" limit="8"]
[bila_events limit="3"]
[bila_contact]
```

### Gallery Page

```
[bila_gallery limit="24"]
```

Or split into types:
```
[bila_gallery type="gemstone" limit="12"]
[bila_gallery type="jewellery" limit="12"]
```

### Certifications Page

```
[bila_certifications limit="12"]
```

### Events & News Page

```
[bila_events limit="12"]
```

### Contact Page

```
[bila_contact]
```

---

## K. Technical Documentation

### WordPress Options / Settings Stored

All plugin settings are stored in a single WordPress option:

**Option key:** `bila_general_settings`

| Setting Key | Type | Default | Description |
|---|---|---|---|
| `whatsapp_number` | string | '' | WhatsApp phone number |
| `whatsapp_message` | string | (default text) | Default WhatsApp message |
| `phone` | string | '' | Phone number |
| `email` | string | '' | Email address |
| `address` | string | Ikoyi, Lagos... | Physical address |
| `business_hours` | string | Mon–Sat 9–6 | Business hours |
| `google_maps_url` | string | '' | Google Maps embed URL |
| `splash_enabled` | '1'/'0' | '1' | Splash screen on/off |
| `splash_duration` | int | 3 | Auto-dismiss seconds |
| `splash_logo` | string (URL) | '' | Admin-selected logo URL |
| `splash_logo_id` | int | 0 | WP attachment ID of logo |
| `splash_style` | string | 'luxury-gold' | Animation style |
| `splash_display_mode` | string | 'first-visit' | Display frequency |
| `hero_headline` | string | (default) | Homepage hero heading |
| `hero_subtext` | string | (default) | Homepage hero subtext |
| `hero_image` | string (URL) | '' | Hero background image |
| `about_story` | string | (default) | About us story text |
| `about_image` | string (URL) | '' | About us image |
| `about_vision` | string | (default) | Vision statement |
| `about_mission` | string | (default) | Mission statement |

### Custom Post Types

| Post Type | Slug | Archive | Description |
|---|---|---|---|
| `bila_gallery` | gallery | `/gallery/` | Gallery items (gemstones & jewellery) |
| `bila_certification` | certifications | `/certifications/` | Lab certificates |
| `bila_event` | events-news | `/events-news/` | Events and news |

### Custom Taxonomies

| Taxonomy | Post Type | Slug | Description |
|---|---|---|---|
| `bila_item_type` | bila_gallery | item-type | Gemstone / Jewellery |
| `bila_gemstone_category` | bila_gallery | gemstone-category | Ruby, Sapphire, etc. |
| `bila_jewellery_category` | bila_gallery | jewellery-category | Rings, Necklaces, etc. |
| `bila_event_category` | bila_event | event-category | Event categories |

### PHP Classes

| Class | File | Responsibility |
|---|---|---|
| `BILA_Post_Types` | `class-bila-post-types.php` | Register CPTs and taxonomies |
| `BILA_Meta_Boxes` | `class-bila-meta-boxes.php` | Add/save all meta boxes |
| `BILA_Admin` | `class-bila-admin.php` | Admin menu and page routing |
| `BILA_Gallery` | `class-bila-gallery.php` | Gallery admin columns, filters |
| `BILA_Certifications` | `class-bila-certifications.php` | Certifications columns + `[bila_certifications]` shortcode |
| `BILA_Events` | `class-bila-events.php` | Events columns, filters |
| `BILA_WhatsApp` | `class-bila-whatsapp.php` | WhatsApp URL builder, floating button, `[bila_whatsapp_button]` |
| `BILA_Settings` | `class-bila-settings.php` | Options storage, save handlers |
| `BILA_Splash` | `class-bila-splash.php` | Splash screen render and asset enqueue |
| `BILA_Frontend` | `class-bila-frontend.php` | All frontend shortcodes, template loader |
| `BILA_Demo_Content` | `class-bila-demo-content.php` | One-time sample data insertion |

### Shortcodes

| Shortcode | Attributes | Description |
|---|---|---|
| `[bila_gallery]` | `type, limit, class` | Gallery grid (all or filtered by type) |
| `[bila_featured]` | `limit` | Featured items grid |
| `[bila_new_arrivals]` | `limit` | New arrivals grid |
| `[bila_handmade]` | `limit` | Handmade items grid |
| `[bila_bespoke]` | `limit` | Bespoke items grid |
| `[bila_certifications]` | `limit` | Certifications grid |
| `[bila_events]` | `limit` | Events & news grid |
| `[bila_contact]` | — | Contact block with WhatsApp |
| `[bila_whatsapp_button]` | `post_id, label, class` | WhatsApp enquiry button |

### JavaScript Files

| File | Purpose |
|---|---|
| `public/js/bila-splash.js` | Splash screen controller — display logic, localStorage, dismiss |
| `public/js/bila-public.js` | General frontend helpers |
| `admin/js/admin.js` | Media picker (gallery images + settings), type-panel toggle |

### CSS Files

| File | Purpose |
|---|---|
| `public/css/bila-public.css` | All frontend styles: splash, product cards, gallery grid, events, contact |
| `admin/css/admin.css` | Admin dashboard, settings pages, meta boxes |

### WordPress Hooks

| Hook | Type | Class | Description |
|---|---|---|---|
| `plugins_loaded` | action | Main file | Bootstrap all plugin classes |
| `init` | action | `BILA_Post_Types` | Register CPTs and taxonomies |
| `admin_menu` | action | `BILA_Admin` | Register admin menu pages |
| `admin_enqueue_scripts` | action | `BILA_Admin`, `BILA_Meta_Boxes` | Enqueue admin assets |
| `add_meta_boxes` | action | `BILA_Meta_Boxes` | Add meta boxes to CPTs |
| `save_post` | action | `BILA_Meta_Boxes` | Save meta box data |
| `wp_enqueue_scripts` | action | `BILA_Frontend`, `BILA_Splash` | Enqueue frontend CSS/JS |
| `wp_body_open` | action | `BILA_Splash` | Render splash HTML |
| `template_include` | filter | `BILA_Frontend` | Load custom CPT templates |
| `wp_footer` | action | `BILA_WhatsApp` | Render floating WhatsApp button |
| `admin_post_bila_save_*` | action | `BILA_Settings` | Handle settings form submissions |
| `restrict_manage_posts` | action | `BILA_Gallery`, `BILA_Events` | Admin filter dropdowns |
| `parse_query` | filter | `BILA_Gallery`, `BILA_Events` | Apply admin filter queries |

### Constants

| Constant | Value | Description |
|---|---|---|
| `BILA_VERSION` | `'1.0.0'` | Plugin version (used for asset versioning) |
| `BILA_PLUGIN_FILE` | `__FILE__` | Absolute path to main plugin file |
| `BILA_PLUGIN_DIR` | `plugin_dir_path(__FILE__)` | Absolute path to plugin directory |
| `BILA_PLUGIN_URL` | `plugin_dir_url(__FILE__)` | URL of plugin directory |
| `BILA_PREFIX` | `'bila_'` | Prefix for database keys |
| `BILA_TEXT_DOMAIN` | `'bila-gemstones-jewellery'` | Translation text domain |

---

## L. Maintenance Guide

### Updating Settings

All settings are stored in a single serialised WordPress option (`bila_general_settings`). Updates go through the save handlers in `BILA_Settings` which sanitise and validate all input before writing.

### Adding a New Shortcode

1. Add the `add_shortcode()` call in `BILA_Frontend::__construct()`
2. Implement the handler method in `BILA_Frontend`
3. Document the shortcode in the dashboard view (`admin/views/dashboard.php`)

### Adding a New Meta Field

1. Add the field renderer in the relevant `render_*` method in `BILA_Meta_Boxes`
2. Add the field key to the `$text_fields` or `$checkbox_fields` array in `save_meta()`
3. Add the key to `get_meta()` so it's fetched correctly

### Modifying the Splash Screen

- **CSS animations:** `public/css/bila-public.css` — all splash styles are in the `SPLASH SCREEN` section
- **JS behaviour:** `public/js/bila-splash.js` — display mode logic, dismiss, localStorage
- **PHP render:** `includes/class-bila-splash.php` — HTML structure, logo resolution, JS config
- **Settings:** `includes/class-bila-settings.php` — add new options to `get_defaults()` and `save_general()`
- **Admin UI:** `admin/views/general-settings.php` — add the corresponding form field

### Adding a New Animation Style

1. Add a CSS class rule in `bila-public.css` (e.g. `#bila-splash.bila-style--myname {}`)
2. Add the option to the `splash_style` select in `general-settings.php`
3. Add the value to the `$allowed_styles` allowlist in `BILA_Settings::save_general()`

### Resetting Demo Content

Demo content is controlled by the `bila_demo_content_installed` WordPress option. To force re-insertion:

```php
delete_option('bila_demo_content_installed');
```

Then deactivate and reactivate the plugin (or call `BILA_Demo_Content::maybe_insert()` directly). **Warning:** This will insert duplicate items if real content already exists.

### Resetting All Plugin Settings

```php
delete_option('bila_general_settings');
```

Then visit **BILA → General Settings** and save to restore defaults.

### Plugin Deactivation

On deactivation, `flush_rewrite_rules()` is called to clean up custom URL slugs. No data is deleted — all posts, terms, and settings remain intact.

### Plugin Uninstallation

The plugin does not currently include an uninstall hook. To fully remove BILA data after uninstalling, run:

```sql
DELETE FROM wp_options WHERE option_name LIKE 'bila_%';
DELETE FROM wp_posts WHERE post_type IN ('bila_gallery','bila_certification','bila_event');
```

(Adjust the `wp_` prefix to match your installation.)
