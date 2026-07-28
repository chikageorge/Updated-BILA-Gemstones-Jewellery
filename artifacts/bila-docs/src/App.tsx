import { useState } from 'react';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

const queryClient = new QueryClient({
  defaultOptions: { queries: { staleTime: 5 * 60 * 1000, refetchOnWindowFocus: false } },
});

// ── Brand palette ────────────────────────────────────────────────────────────
const GOLD = '#C9A84C';

// ── Data: navigation ────────────────────────────────────────────────────────
const NAV = [
  { id: 'overview',       label: 'Overview' },
  { id: 'splash',         label: 'Splash Screen' },
  { id: 'admin-guide',    label: 'Admin Guide' },
  { id: 'homepage',       label: 'Homepage Setup' },
  { id: 'gallery',        label: 'Gallery' },
  { id: 'certifications', label: 'Certifications' },
  { id: 'events',         label: 'Events & News' },
  { id: 'contact',        label: 'Contact' },
  { id: 'shortcodes',     label: 'Shortcodes' },
  { id: 'technical',      label: 'Technical Reference' },
];

// ── Shared components ────────────────────────────────────────────────────────

function SectionHeader({ title, subtitle }: { title: string; subtitle?: string }) {
  return (
    <div className="mb-8">
      <h2 className="text-2xl font-light tracking-widest text-foreground uppercase mb-2">{title}</h2>
      <div className="h-px bg-gradient-to-r from-transparent via-primary/50 to-transparent mb-3" />
      {subtitle && <p className="text-muted-foreground text-sm leading-relaxed">{subtitle}</p>}
    </div>
  );
}

function Card({ children, className = '' }: { children: React.ReactNode; className?: string }) {
  return (
    <div className={`bg-card border border-card-border rounded-lg p-5 shadow-sm ${className}`}>
      {children}
    </div>
  );
}

function Badge({ text, variant = 'gold' }: { text: string; variant?: 'gold' | 'blue' | 'muted' }) {
  const cls = variant === 'gold'
    ? 'bg-primary/15 text-primary border border-primary/30'
    : variant === 'blue'
    ? 'bg-accent/15 text-accent border border-accent/30'
    : 'bg-muted text-muted-foreground border border-muted-border';
  return <span className={`inline-block text-xs px-2 py-0.5 rounded font-medium tracking-wide ${cls}`}>{text}</span>;
}

function CodeBlock({ code }: { code: string }) {
  return (
    <div className="bg-sidebar rounded-md p-3 font-mono text-sm text-sidebar-foreground overflow-x-auto">
      <code className="whitespace-pre">{code}</code>
    </div>
  );
}

function Table({ headers, rows }: { headers: string[]; rows: string[][] }) {
  return (
    <div className="overflow-x-auto rounded-lg border border-card-border">
      <table className="w-full text-sm">
        <thead>
          <tr className="bg-muted/50 border-b border-card-border">
            {headers.map(h => (
              <th key={h} className="text-left px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                {h}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((row, i) => (
            <tr key={i} className="border-b border-card-border last:border-0 hover:bg-muted/30 transition-colors">
              {row.map((cell, j) => (
                <td key={j} className={`px-4 py-2.5 text-foreground ${j === 0 ? 'font-mono text-primary text-xs' : ''}`}>
                  {cell}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function Setting({ name, type, def, desc }: { name: string; type: string; def: string; desc: string }) {
  return (
    <div className="border-b border-card-border last:border-0 py-3 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
      <div>
        <code className="text-primary text-xs font-mono">{name}</code>
      </div>
      <div className="text-xs text-muted-foreground sm:text-center">{type} · <span className="text-accent">{def}</span></div>
      <div className="text-sm text-foreground/80">{desc}</div>
    </div>
  );
}

// ── Pages ────────────────────────────────────────────────────────────────────

function OverviewPage() {
  const features = [
    { icon: '💎', title: 'Gallery CMS', desc: 'Full product management for gemstones & jewellery with rich metadata, specifications, and collection flags.' },
    { icon: '🏷️', title: 'Collection Flags', desc: 'Tag items as Featured, New Arrival, Handmade, or Bespoke — each flag powers its own shortcode section.' },
    { icon: '📜', title: 'Certifications', desc: 'Store lab certificates from GRS, AGL, GIA and more, with certificate numbers and issue dates.' },
    { icon: '📅', title: 'Events & News', desc: 'Announce exhibitions, product launches, and news with location, date, and category.' },
    { icon: '✨', title: 'Luxury Splash Screen', desc: 'Cinematic animated intro using the transparent BILA logo on a dark luxury background.' },
    { icon: '💬', title: 'WhatsApp Ordering', desc: 'Floating contact button and per-product enquiry links with automatic product details pre-filled.' },
    { icon: '⚙️', title: 'Admin Dashboard', desc: 'Content counts, quick actions, and a complete shortcode reference table at a glance.' },
    { icon: '🔲', title: '10 Shortcodes', desc: 'Embed any content section — gallery, events, certifications, contact, WhatsApp — anywhere on the site.' },
  ];

  return (
    <div>
      <SectionHeader
        title="Plugin Overview"
        subtitle="The BILA Gemstones & Jewellery plugin is a complete content management system for a premium luxury brand. It adds custom post types, admin management, an animated splash screen, WhatsApp ordering, and a full shortcode library — all without requiring a page builder."
      />

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-10">
        {features.map(f => (
          <Card key={f.title}>
            <div className="text-2xl mb-2">{f.icon}</div>
            <h3 className="font-medium text-foreground mb-1 text-sm tracking-wide">{f.title}</h3>
            <p className="text-xs text-muted-foreground leading-relaxed">{f.desc}</p>
          </Card>
        ))}
      </div>

      <Card className="mb-6">
        <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-4">Plugin File Structure</h3>
        <CodeBlock code={`bila-gemstones-jewellery/
├── bila-gemstones-jewellery.php   ← Entry point, autoloader, activation hooks
├── assets/
│   └── bila-logo.png              ← Default transparent BILA logo
├── includes/                      ← PHP classes (autoloaded by BILA_ prefix)
│   ├── class-bila-admin.php       ← Admin menus & page routing
│   ├── class-bila-certifications.php
│   ├── class-bila-demo-content.php
│   ├── class-bila-events.php
│   ├── class-bila-frontend.php    ← All shortcodes & template loader
│   ├── class-bila-gallery.php
│   ├── class-bila-meta-boxes.php
│   ├── class-bila-post-types.php
│   ├── class-bila-settings.php    ← Options storage & save handlers
│   ├── class-bila-splash.php      ← Splash screen renderer
│   └── class-bila-whatsapp.php
├── admin/
│   ├── css/admin.css
│   ├── js/admin.js                ← Media picker, type-panel toggle
│   └── views/                     ← Admin page templates
├── public/
│   ├── css/bila-public.css        ← All frontend styles
│   └── js/
│       ├── bila-public.js
│       └── bila-splash.js         ← Splash controller (localStorage/session)
└── templates/
    ├── archive-bila_gallery.php
    └── single-bila_gallery.php`} />
      </Card>

      <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
        {[
          { label: 'Custom Post Types', value: '3' },
          { label: 'Custom Taxonomies', value: '4' },
          { label: 'Shortcodes', value: '9' },
          { label: 'Admin Pages', value: '7' },
        ].map(stat => (
          <Card key={stat.label} className="text-center">
            <div className="text-3xl font-light text-primary mb-1">{stat.value}</div>
            <div className="text-xs uppercase tracking-widest text-muted-foreground">{stat.label}</div>
          </Card>
        ))}
      </div>
    </div>
  );
}

function SplashPage() {
  return (
    <div>
      <SectionHeader
        title="Splash Screen"
        subtitle="The BILA animated intro displays a luxury dark cinematic screen with the transparent BILA logo before the website loads. All settings are under BILA → General Settings → Splash Screen."
      />

      <div className="space-y-6">
        <Card>
          <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-4">Animation Sequence</h3>
          <div className="space-y-3">
            {[
              { stage: '1', title: 'Dark Background', desc: 'Deep charcoal/black background with subtle radial gold ambient glow. Sets a premium luxury mood.' },
              { stage: '2', title: 'Logo Fade-In', desc: 'The BILA logo gradually appears with a sophisticated scale-and-fade animation. The gold lettering and blue sapphire gem are preserved perfectly.' },
              { stage: '3', title: 'Gold Light Sweep', desc: 'A subtle diagonal gold light pass sweeps across the logo — like light catching a precious stone.' },
              { stage: '4', title: 'Ambient Glow & Particles', desc: 'A soft pulsing gold halo around the logo, with 12 restrained gold dust particles floating in the background.' },
              { stage: '5', title: 'Auto-dismiss / Fade Out', desc: 'After the configured duration (default: 3 seconds), the screen fades away to reveal the website. Visitors can also click or press Escape/Enter to skip.' },
            ].map(s => (
              <div key={s.stage} className="flex gap-4">
                <div className="flex-shrink-0 w-7 h-7 rounded-full bg-primary/15 border border-primary/30 flex items-center justify-center text-primary text-xs font-semibold">
                  {s.stage}
                </div>
                <div>
                  <div className="text-sm font-medium text-foreground mb-0.5">{s.title}</div>
                  <div className="text-xs text-muted-foreground">{s.desc}</div>
                </div>
              </div>
            ))}
          </div>
        </Card>

        <Card>
          <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-4">Admin Settings</h3>
          <div className="space-y-1">
            <Setting name="Enable Splash Screen" type="checkbox" def="on" desc="Show/hide the intro. When off, the site loads immediately." />
            <Setting name="Splash Logo" type="Media Library" def="bila-logo.png" desc="Upload the transparent BILA logo PNG. Minimum 600px wide. Falls back to plugin default if not set." />
            <Setting name="Auto-dismiss After" type="integer (1–10)" def="3 seconds" desc="How long the intro shows before auto-transitioning. Visitors can always click to skip." />
            <Setting name="Animation Style" type="select" def="Luxury Gold" desc="Luxury Gold (sweep + glow) · Elegant Fade (soft only) · Cinematic Reveal (slower, dramatic)" />
            <Setting name="Show Splash Screen On" type="radio" def="First visit only" desc="First visit only (localStorage) · Homepage only · Every page load (sessionStorage)" />
          </div>
        </Card>

        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
          {[
            { style: 'Luxury Gold', desc: 'Gold light sweep, ambient pulse, particles. The full cinematic experience. Recommended.' },
            { style: 'Elegant Fade', desc: 'Soft fade-in only. No light sweep. Minimalist, understated.' },
            { style: 'Cinematic Reveal', desc: 'Slower entrance (2s). More dramatic — suited to event or launch contexts.' },
          ].map(s => (
            <Card key={s.style}>
              <Badge text={s.style} variant="gold" />
              <p className="text-xs text-muted-foreground mt-2">{s.desc}</p>
            </Card>
          ))}
        </div>

        <Card>
          <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-3">Testing the Animation</h3>
          <p className="text-sm text-muted-foreground mb-3">
            In General Settings, click <strong>▶ Preview Splash on Website</strong>. This opens the homepage with <code>?bila_reset_splash=1</code> which clears the "seen" state so the animation plays again regardless of display mode.
          </p>
          <CodeBlock code="https://yoursite.com/?bila_reset_splash=1" />
        </Card>

        <Card>
          <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-3">Accessibility & Fallbacks</h3>
          <ul className="space-y-1.5 text-sm text-muted-foreground">
            <li>• <strong className="text-foreground">Reduce Motion:</strong> All animations are disabled when the OS/browser "Prefer reduced motion" setting is active. The logo still appears and the site becomes accessible after the duration.</li>
            <li>• <strong className="text-foreground">No JavaScript:</strong> A <code>&lt;noscript&gt;</code> rule hides the splash immediately so the site is always accessible.</li>
            <li>• <strong className="text-foreground">Failsafe timeout:</strong> If JS errors occur, a hard timeout (duration + 3 seconds) forces the splash to dismiss.</li>
            <li>• <strong className="text-foreground">Keyboard accessible:</strong> The splash is focusable and responds to Enter, Space, and Escape keys.</li>
            <li>• <strong className="text-foreground">ARIA:</strong> role="dialog" aria-modal="true" with a descriptive label.</li>
          </ul>
        </Card>
      </div>
    </div>
  );
}

function AdminGuidePage() {
  const pages = [
    { path: 'BILA → Dashboard', desc: 'Content counts, quick actions, shortcode reference table.' },
    { path: 'BILA → Gallery', desc: 'All gallery items with Type, Item Code, Availability, and Flag columns. Filter by item type.' },
    { path: 'BILA → + Add Gallery Item', desc: 'Create gemstones and jewellery with full specifications and collection flags.' },
    { path: 'BILA → Certifications', desc: 'Lab certificate records with certificate number, lab, date columns.' },
    { path: 'BILA → Events & News', desc: 'Event posts with date, location, and category columns. Filter by category.' },
    { path: 'BILA → Homepage Settings', desc: 'Hero headline, supporting text, hero background image.' },
    { path: 'BILA → About Us', desc: 'Brand story (rich text), about image, vision, and mission.' },
    { path: 'BILA → Contact Settings', desc: 'Physical address, business hours, Google Maps embed URL.' },
    { path: 'BILA → General Settings', desc: 'WhatsApp number, contact details, splash screen configuration.' },
  ];

  return (
    <div>
      <SectionHeader
        title="Admin Guide"
        subtitle="Complete reference for every BILA admin page and what each one controls."
      />
      <div className="space-y-3 mb-8">
        {pages.map(p => (
          <Card key={p.path} className="flex gap-4 items-start">
            <div className="flex-1">
              <div className="font-mono text-primary text-xs mb-1">{p.path}</div>
              <div className="text-sm text-muted-foreground">{p.desc}</div>
            </div>
          </Card>
        ))}
      </div>

      <Card>
        <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-4">Gallery Item Fields</h3>
        <Table
          headers={['Field', 'Section', 'Description']}
          rows={[
            ['Title', 'WordPress', 'Product name displayed on cards and detail pages'],
            ['Featured Image', 'WordPress', 'Main product photo shown in gallery grids'],
            ['bila_item_type', 'Product Details', 'Gemstone or Jewellery — determines which spec section is relevant'],
            ['bila_item_code', 'Product Details', 'Internal reference (e.g. BILA-GEM-001) — appears in WhatsApp messages'],
            ['bila_short_description', 'Product Details', 'Brief summary on product cards'],
            ['bila_availability', 'Product Details', 'Available · Enquire · Sold — shown as a colour-coded badge'],
            ['bila_featured', 'Flags', 'Check to include in [bila_featured] shortcode'],
            ['bila_new_arrival', 'Flags', 'Check to include in [bila_new_arrivals] shortcode'],
            ['bila_handmade', 'Flags', 'Check to include in [bila_handmade] shortcode'],
            ['bila_bespoke', 'Flags', 'Check to include in [bila_bespoke] shortcode'],
          ]}
        />
      </Card>
    </div>
  );
}

function HomepagePage() {
  return (
    <div>
      <SectionHeader
        title="Homepage Setup"
        subtitle="The homepage is assembled using WordPress pages and shortcodes. Create a page in WordPress and paste the shortcodes below."
      />

      <Card className="mb-6">
        <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-3">Recommended Homepage Structure</h3>
        <CodeBlock code={`<!-- Hero is controlled by BILA → Homepage Settings -->

<!-- Featured collection (items with Featured flag) -->
[bila_featured limit="6"]

<!-- New arrivals -->
[bila_new_arrivals limit="6"]

<!-- Gemstones section -->
[bila_gallery type="gemstone" limit="8"]

<!-- Jewellery section -->
[bila_gallery type="jewellery" limit="8"]

<!-- Handmade pieces -->
[bila_handmade limit="4"]

<!-- Bespoke commissions -->
[bila_bespoke limit="4"]

<!-- Latest events & news -->
[bila_events limit="3"]

<!-- Contact block -->
[bila_contact]`} />
      </Card>

      <Card>
        <h3 className="text-sm font-semibold uppercase tracking-widest text-primary mb-4">Controlling Which Products Appear in Each Section</h3>
        <p className="text-sm text-muted-foreground mb-4">
          Each section is powered by <strong className="text-foreground">Collection Flags</strong> — checkboxes in the sidebar of each gallery item. Check the appropriate flag to include that product in the corresponding shortcode section.
        </p>
        <Table
          headers={['Section Shortcode', 'Flag to Check', 'Typical Usage']}
          rows={[
            ['[bila_featured]', 'Featured ☑', 'Your finest, signature pieces'],
            ['[bila_new_arrivals]', 'New Arrival ☑', 'Recently sourced or received items'],
            ['[bila_handmade]', 'Handmade ☑', 'Artisan-crafted jewellery'],
            ['[bila_bespoke]', 'Bespoke ☑', 'Custom commission work'],
            ['[bila_gallery type="gemstone"]', 'Item Type = Gemstone', 'All published gemstone items'],
            ['[bila_gallery type="jewellery"]', 'Item Type = Jewellery', 'All published jewellery items'],
          ]}
        />
      </Card>
    </div>
  );
}

function GalleryPage() {
  return (
    <div>
      <SectionHeader
        title="Gallery Management"
        subtitle="The gallery is the core of the BILA plugin. Each item is a custom post type with rich metadata for both gemstones and jewellery."
      />
      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Gemstone Fields</h3>
          <ul className="space-y-1 text-sm text-muted-foreground">
            {['Gemstone Type (Sapphire, Ruby…)', 'Colour (Cornflower Blue…)', 'Cut (Oval Brilliant…)', 'Shape (Oval, Cushion…)', 'Carat / Weight', 'Origin (Ceylon, Burma…)', 'Treatment (Unheated…)', 'Certificate Number', 'Issuing Laboratory'].map(f => (
              <li key={f} className="flex items-start gap-2"><span className="text-primary mt-0.5">·</span>{f}</li>
            ))}
          </ul>
        </Card>
        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Jewellery Fields</h3>
          <ul className="space-y-1 text-sm text-muted-foreground">
            {['Jewellery Type (Ring, Necklace…)', 'Metal (18k Yellow Gold…)', 'Gemstones Used', 'Size', 'Collection Name', 'Craftsmanship Details'].map(f => (
              <li key={f} className="flex items-start gap-2"><span className="text-primary mt-0.5">·</span>{f}</li>
            ))}
          </ul>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3 mt-4">Shared Fields</h3>
          <ul className="space-y-1 text-sm text-muted-foreground">
            {['Item Code', 'Short Description', 'Price (optional)', 'Show Price on Website', 'Availability (Available/Enquire/Sold)', 'Additional Gallery Images'].map(f => (
              <li key={f} className="flex items-start gap-2"><span className="text-primary mt-0.5">·</span>{f}</li>
            ))}
          </ul>
        </Card>
      </div>
      <Card>
        <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Frontend Card</h3>
        <p className="text-sm text-muted-foreground">Each gallery item renders as a product card showing: main image, availability badge, item type label, product name, excerpt, and a WhatsApp enquiry button. The WhatsApp button is pre-filled with the product name, item code, and URL.</p>
      </Card>
    </div>
  );
}

function CertificationsPage() {
  return (
    <div>
      <SectionHeader
        title="Certifications"
        subtitle="Store gemstone laboratory certificates from GRS, AGL, GIA, and other institutions."
      />
      <Card className="mb-4">
        <Table
          headers={['Field', 'Description']}
          rows={[
            ['Title', 'e.g. "GRS Certificate – Burmese Ruby"'],
            ['Certificate No.', 'Lab reference number (e.g. GRS2024-123456)'],
            ['Laboratory', 'Issuing lab name (e.g. Gem Research Swisslab)'],
            ['Related Gemstone', 'Stone type (e.g. Ruby, Sapphire)'],
            ['Certificate Date', 'Date of issue (YYYY-MM-DD)'],
            ['Certificate Image URL', 'URL to certificate scan/image'],
          ]}
        />
      </Card>
      <Card>
        <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-2">Shortcode</h3>
        <CodeBlock code="[bila_certifications limit=&quot;6&quot;]" />
        <p className="text-sm text-muted-foreground mt-2">Renders a responsive grid of certification cards showing the title, gemstone, lab, certificate number, and date.</p>
      </Card>
    </div>
  );
}

function EventsPage() {
  return (
    <div>
      <SectionHeader
        title="Events & News"
        subtitle="Post exhibitions, product launches, news, and announcements."
      />
      <Card className="mb-4">
        <Table
          headers={['Field', 'Description']}
          rows={[
            ['Title', 'Event or news headline'],
            ['Content', 'Full description (WordPress editor)'],
            ['Excerpt', 'Short summary for cards'],
            ['Featured Image', 'Card thumbnail'],
            ['Event Date', 'Date of event (YYYY-MM-DD)'],
            ['Event Location', 'e.g. Ikoyi, Lagos'],
            ['Category', 'News · Event · Exhibition · Product Launch · Announcement'],
          ]}
        />
      </Card>
      <Card>
        <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-2">Shortcode</h3>
        <CodeBlock code="[bila_events limit=&quot;6&quot;]" />
        <p className="text-sm text-muted-foreground mt-2">Renders the latest events sorted by publish date. Shows image, title, date, location, excerpt, and a Read More link.</p>
      </Card>
    </div>
  );
}

function ContactPage() {
  return (
    <div>
      <SectionHeader
        title="Contact"
        subtitle="Contact information is split across General Settings and Contact Settings."
      />
      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">General Settings</h3>
          <ul className="space-y-1.5 text-sm text-muted-foreground">
            <li><strong className="text-foreground">WhatsApp Number</strong> — Full international format (e.g. +2348012345678)</li>
            <li><strong className="text-foreground">Default WhatsApp Message</strong> — Used for the floating button</li>
            <li><strong className="text-foreground">Phone Number</strong> — Displayed in contact block</li>
            <li><strong className="text-foreground">Email Address</strong> — Displayed in contact block</li>
          </ul>
        </Card>
        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Contact Settings</h3>
          <ul className="space-y-1.5 text-sm text-muted-foreground">
            <li><strong className="text-foreground">Address</strong> — Physical address (multi-line)</li>
            <li><strong className="text-foreground">Business Hours</strong> — e.g. Monday–Saturday: 9AM–6PM</li>
            <li><strong className="text-foreground">Google Maps Embed URL</strong> — Iframe embed URL from Google Maps</li>
          </ul>
        </Card>
      </div>
      <Card>
        <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-2">Shortcodes</h3>
        <div className="space-y-2">
          <CodeBlock code="[bila_contact]" />
          <p className="text-xs text-muted-foreground">Full contact block: address, phone, email, hours, WhatsApp button, Google Maps.</p>
          <CodeBlock code='[bila_whatsapp_button label="Chat with Us"]' />
          <p className="text-xs text-muted-foreground">Standalone WhatsApp button. Use post_id="" to link to a specific product.</p>
        </div>
      </Card>
    </div>
  );
}

function ShortcodesPage() {
  const codes = [
    { code: '[bila_gallery]', attrs: 'type, limit, class', desc: 'All gallery items' },
    { code: '[bila_gallery type="gemstone"]', attrs: 'limit', desc: 'Gemstones only' },
    { code: '[bila_gallery type="jewellery"]', attrs: 'limit', desc: 'Jewellery only' },
    { code: '[bila_featured]', attrs: 'limit', desc: 'Featured items (Featured flag)' },
    { code: '[bila_new_arrivals]', attrs: 'limit', desc: 'New arrivals (New Arrival flag)' },
    { code: '[bila_handmade]', attrs: 'limit', desc: 'Handmade pieces (Handmade flag)' },
    { code: '[bila_bespoke]', attrs: 'limit', desc: 'Bespoke items (Bespoke flag)' },
    { code: '[bila_certifications]', attrs: 'limit', desc: 'Certifications grid' },
    { code: '[bila_events]', attrs: 'limit', desc: 'Events & news grid' },
    { code: '[bila_contact]', attrs: '—', desc: 'Full contact block with WhatsApp' },
    { code: '[bila_whatsapp_button]', attrs: 'post_id, label, class', desc: 'WhatsApp enquiry button' },
  ];

  return (
    <div>
      <SectionHeader
        title="Shortcodes"
        subtitle="All shortcodes can be placed in any WordPress page, post, or widget area. The limit attribute defaults to 6 or 12 depending on shortcode."
      />
      <div className="space-y-3">
        {codes.map(c => (
          <Card key={c.code} className="flex flex-col sm:flex-row sm:items-center gap-3">
            <div className="flex-1 min-w-0">
              <code className="text-primary text-sm font-mono">{c.code}</code>
              {c.attrs !== '—' && (
                <span className="ml-2 text-xs text-muted-foreground">attrs: {c.attrs}</span>
              )}
            </div>
            <div className="text-sm text-muted-foreground sm:text-right">{c.desc}</div>
          </Card>
        ))}
      </div>
    </div>
  );
}

function TechnicalPage() {
  return (
    <div>
      <SectionHeader
        title="Technical Reference"
        subtitle="File structure, WordPress hooks, options keys, and developer guidance."
      />

      <div className="space-y-6">
        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">WordPress Options</h3>
          <p className="text-xs text-muted-foreground mb-3">All settings stored under option key: <code>bila_general_settings</code></p>
          <Table
            headers={['Key', 'Type', 'Default', 'Description']}
            rows={[
              ['splash_enabled', "'1'/'0'", "'1'", 'Splash on/off'],
              ['splash_duration', 'integer', '3', 'Auto-dismiss seconds'],
              ['splash_logo', 'URL string', "''", 'Admin-selected logo URL'],
              ['splash_logo_id', 'integer', '0', 'WP attachment ID'],
              ['splash_style', 'string', "'luxury-gold'", 'luxury-gold · elegant-fade · cinematic'],
              ['splash_display_mode', 'string', "'first-visit'", 'first-visit · every-page · homepage-only'],
              ['whatsapp_number', 'string', "''", 'Full international WhatsApp number'],
              ['hero_headline', 'string', '(default)', 'Homepage hero heading'],
              ['about_story', 'string', '(default)', 'About us story (HTML allowed)'],
            ]}
          />
        </Card>

        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Key WordPress Hooks</h3>
          <Table
            headers={['Hook', 'Type', 'Class', 'Description']}
            rows={[
              ['plugins_loaded', 'action', 'Main file', 'Bootstrap all classes'],
              ['init', 'action', 'BILA_Post_Types', 'Register CPTs and taxonomies'],
              ['wp_body_open', 'action', 'BILA_Splash', 'Render splash HTML after <body>'],
              ['wp_enqueue_scripts', 'action', 'BILA_Splash, BILA_Frontend', 'Enqueue CSS/JS'],
              ['template_include', 'filter', 'BILA_Frontend', 'Load custom CPT templates'],
              ['wp_footer', 'action', 'BILA_WhatsApp', 'Floating WhatsApp button'],
              ['add_meta_boxes', 'action', 'BILA_Meta_Boxes', 'Register product meta boxes'],
              ['save_post', 'action', 'BILA_Meta_Boxes', 'Save all meta fields'],
              ['admin_menu', 'action', 'BILA_Admin', 'Register BILA admin menu'],
            ]}
          />
        </Card>

        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">JavaScript Config Object</h3>
          <p className="text-xs text-muted-foreground mb-3">Passed via <code>wp_localize_script</code> as <code>window.bilaConfig</code></p>
          <CodeBlock code={`window.bilaConfig = {
  splashDuration: 3000,       // milliseconds
  splashDisplay:  'first-visit', // display mode
  splashStyle:    'luxury-gold', // animation style
  isHomepage:     true          // true on front page
}`} />
        </Card>

        <Card>
          <h3 className="text-sm font-semibold text-primary uppercase tracking-widest mb-3">Autoloader</h3>
          <p className="text-xs text-muted-foreground mb-3">Classes prefixed with <code>BILA_</code> are autoloaded from the <code>includes/</code> directory:</p>
          <CodeBlock code={`// BILA_Gallery → includes/class-bila-gallery.php
// BILA_WhatsApp → includes/class-bila-whatsapp.php
// Pattern: class-{kebab-case-class-name}.php`} />
        </Card>
      </div>
    </div>
  );
}

const PAGES: Record<string, React.FC> = {
  overview:       OverviewPage,
  splash:         SplashPage,
  'admin-guide':  AdminGuidePage,
  homepage:       HomepagePage,
  gallery:        GalleryPage,
  certifications: CertificationsPage,
  events:         EventsPage,
  contact:        ContactPage,
  shortcodes:     ShortcodesPage,
  technical:      TechnicalPage,
};

// ── Layout ───────────────────────────────────────────────────────────────────

function Layout() {
  const [active, setActive] = useState('overview');
  const [mobileOpen, setMobileOpen] = useState(false);
  const Page = PAGES[active] ?? OverviewPage;

  return (
    <div className="flex min-h-screen bg-background">
      {/* Sidebar */}
      <aside className={`
        fixed inset-y-0 left-0 z-40 w-64 bg-sidebar flex flex-col
        transform transition-transform duration-200
        ${mobileOpen ? 'translate-x-0' : '-translate-x-full'}
        lg:relative lg:translate-x-0 lg:flex
      `}>
        {/* Brand header */}
        <div className="px-6 py-8 border-b border-sidebar-border">
          <div className="text-2xl font-light tracking-[0.3em] text-sidebar-primary uppercase mb-1">BILA</div>
          <div className="text-xs tracking-widest text-sidebar-foreground/50 uppercase">Plugin Documentation</div>
          <div className="mt-3 h-px bg-gradient-to-r from-sidebar-primary/40 to-transparent" />
        </div>

        {/* Nav */}
        <nav className="flex-1 overflow-y-auto py-4">
          {NAV.map(item => (
            <button
              key={item.id}
              onClick={() => { setActive(item.id); setMobileOpen(false); }}
              className={`w-full text-left px-6 py-2.5 text-sm transition-colors
                ${active === item.id
                  ? 'text-sidebar-primary bg-sidebar-accent border-l-2 border-sidebar-primary'
                  : 'text-sidebar-foreground/70 hover:text-sidebar-foreground hover:bg-sidebar-accent/50'
                }`}
            >
              {item.label}
            </button>
          ))}
        </nav>

        {/* Footer */}
        <div className="px-6 py-4 border-t border-sidebar-border">
          <div className="text-xs text-sidebar-foreground/40">Version 1.0.0</div>
          <div className="text-xs text-sidebar-foreground/30 mt-0.5">BILA Gemstones & Jewellery</div>
        </div>
      </aside>

      {/* Mobile overlay */}
      {mobileOpen && (
        <div
          className="fixed inset-0 bg-black/60 z-30 lg:hidden"
          onClick={() => setMobileOpen(false)}
        />
      )}

      {/* Main content */}
      <main className="flex-1 min-w-0">
        {/* Top bar (mobile) */}
        <div className="lg:hidden flex items-center gap-3 px-4 py-3 bg-sidebar border-b border-sidebar-border">
          <button
            onClick={() => setMobileOpen(true)}
            className="text-sidebar-foreground p-1"
            aria-label="Open menu"
          >
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
              <path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" fill="none" />
            </svg>
          </button>
          <span className="text-sidebar-primary text-sm font-light tracking-widest uppercase">BILA Docs</span>
        </div>

        {/* Page content */}
        <div className="max-w-4xl mx-auto px-6 py-10">
          {/* Gold top rule */}
          <div className="h-0.5 bg-gradient-to-r from-primary/60 via-primary/20 to-transparent mb-8 rounded-full" />
          <Page />
        </div>
      </main>
    </div>
  );
}

export default function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <Layout />
    </QueryClientProvider>
  );
}
