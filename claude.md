# Grah Kalyan — Developer Guide & Project Blueprint

Welcome to the **Grah Kalyan** workspace. This documentation serves as a comprehensive technical guide for developers and AI assistants (like Claude/Gemini) to understand the project architecture, design system, WooCommerce customisations, and the custom plugin suite.

---

## 🌌 1. Brand Identity & Design System

The Grah Kalyan brand is built around a **Premium, Spiritual, Trustworthy, Traditional-Modern blend** archetype. Every frontend asset must adhere strictly to these principles.

### 🎨 Color Palette
*   **Primary (Devotional Maroon): `#6B1313`**
    *   *Usage:* Primary button background, main headings (H1, H2), icon accents, text links.
    *   *Role:* Conveys tradition, deep-rooted spiritual stability, and premium heritage.
*   **Secondary (Sacred Gold): `#F4A623`**
    *   *Usage:* Highlights, text accents (e.g., "Om" symbol), active states, button hover effects, decorative dividers.
    *   *Role:* Symbolises divine radiance, prosperity, and spiritual energy.
*   **Tertiary (Om Orange): `#F97316`**
    *   *Usage:* Sparingly for calls to action (CTAs), special announcements, and accent lines.
    *   *Role:* Bridges maroon and gold with vibrant, warm energy.
*   **Background (Temple Cream): `#FFF9F1`**
    *   *Usage:* Main page background, cards base, letterhead, and content containers.
    *   *Role:* Soft, warm alternative to harsh white; creates a welcoming, calm, artisanal atmosphere.
*   **Surface (Purity White): `#FFFFFF`**
    *   *Usage:* Card containers, inputs, active blocks.
*   **Text (Spirituality Dark): `#2A1B1B`**
    *   *Usage:* Body text, labels, and secondary headings. High contrast but softer than pure black.

### ✍️ Typography
*   **Headings (H1, H2, H3):** `Playfair Display` (Serif)
    *   *Weights:* Medium (500), Semi-Bold (600), Bold (700)
    *   *Feel:* High-contrast classic serif conveying Vedic wisdom and elegance.
*   **Body Text & UI Elements:** `Outfit` or `Inter` (Sans-Serif)
    *   *Weights:* Light (300), Regular (400), Medium (500)
    *   *Feel:* Clean, modern, highly legible across all device sizes.

---

## 📂 2. Directory & File Architecture

Here is the directory structure of the custom theme and its accompanying plugins.

```yaml
advanced-slider-theme/
├── additional.css                 # Main frontend stylesheet overrides & WooCommerce adjustments
├── style.css                      # Base theme stylesheet (WordPress standard header)
├── functions.php                  # Theme initialization, customizer options, page builders, & AJAX hook handlers
├── header.php                     # Header template with google fonts & meta hooks
├── footer.php                     # Footer template & customizer scripts
├── front-page.php                 # Home page structure with custom transition slider
├── index.php / page.php / single.php # Standard WordPress templates
├── chadava.php                    # Reference implementation of Chadava shortcode & AJAX
├── chadava.js                     # Reference implementation of Chadava floating bar & cart updates
├── assets/
│   ├── js/
│   │   └── main.js                # Core JS for the interactive destination slider
│   └── css/
│       └── ...
│
# Custom WordPress Plugins Suite
├── gk-hero-slider/                # Elementor widget version of the main slider
├── gk-my-account/                 # Custom login/dashboard plugin for customer accounts
├── gk-premium-faq/                # Premium Accordion FAQ widget plugin
├── gkhome-custom-widgets/         # Core collection of custom Elementor components
├── grah-kalyan-dispatcher/        # Backend dispatcher & order routing integration
├── grah-kalyan-elementor-plugin/  # Custom Elementor layouts & scripts
├── grah-kalyan-hero-plugin/       # Custom Hero Section widget
└── grah-kalyan-how-it-works-plugin/ # "How It Works" 3-step section widget
```

---

## ⚡ 3. Key Features & Implementations

### 🎪 A. The Destination Hero Slider
The `front-page.php` and `assets/js/main.js` implement a premium, high-performance, dynamic transition slider. 
*   **Customizer Controlled:** Headings, descriptions, background images, and card visuals for four initial presets (**Petra, Cappadocia, Santorini, Bali**) are customizable via the WordPress Customizer admin panel.
*   **Interactive Transitions:** Clicking a destination card expands the item into full page view, updating paragraph contents and shifting backgrounds with zero page reload.

### 📜 B. "How It Works" Vedic Journey
Registered via the shortcode `[gk_how_it_works]` in `functions.php`:
*   **3-Step Ceremony:** 
    1.  *Choose Your Puja* (Phase 01)
    2.  *Offer Dakshina and Sankalp* (Phase 02)
    3.  *Receive Blessings & Puja Video* (Phase 03)
*   **Micro-Animations:** Contains highly premium sequential delay animations (`gkFadeInUp`), hover glow filters, and scales images dynamically (`transform: scale(1.15) rotate(2deg)`).

### 🛒 C. Custom WooCommerce Chadava Offering System
To let devotees select holy offerings (e.g. flowers, sweets, fruits) dynamically, the theme uses a custom shortcode `[chadava_items]` and an ultra-reliable AJAX system.

#### ⚠️ Critical Gotcha: WooCommerce AJAX Handlers
> [!IMPORTANT]
> Standard WordPress AJAX (`wp_ajax_*`) does not reliably load the full WooCommerce cart session inside template pages. 
> To guarantee that sessions remain intact, **always use WooCommerce AJAX hooks**:
> *   `wc_ajax_gk_update_cart`
> *   `wc_ajax_nopriv_gk_update_cart`
>
> These hooks execute on `/?wc-ajax=gk_update_cart` which loads WooCommerce first.

#### 🛡️ Floating Checkout Bar & CSS Transforms
> [!WARNING]
> Elementor sections and columns often apply CSS `transform` properties which reset `position: fixed` elements to be relative to the container rather than the viewport.
> *   **The Fix (`chadava.js`):** The JS initializes by moving `#gk-total-bar` out of its relative tree and appending it directly to `document.body`. This guarantees the floating bar remains sticky at the bottom of the screen.

```javascript
// Moves bar to body to avoid Elementor transform container trapping fixed position elements
function gkInitBar() {
    document.querySelectorAll('#gk-total-bar').forEach(el => el.remove());
    let bar = document.createElement('div');
    bar.id = 'gk-total-bar';
    bar.innerHTML = `
        <span id="gk-bar-info">0 items • ₹0</span>
        <button id="gk-bar-btn" onclick="gkGoCheckout()">Make Offering 🙏</button>
    `;
    document.body.appendChild(bar); 
}
```

### 🕉️ D. Grah Kalyan My Account (VAMA-Style Royal Dashboard)
The `gk-my-account` plugin replaces standard WooCommerce account views with a premium, royal, and sacred user space (styled similarly to premium astrology apps like VAMA).

#### 🗂️ Endpoints & Custom Navigation
It registers custom query variables and endpoints to partition Pooja bookings, Chadava bookings, and custom profiles:
*   **`dashboard`**: Custom Home Tab with a beautiful personalized hero welcome banner ("Namaste, {First Name}"), stats tiles (Pooja count, Chadava count, Gotram value), and quick booking CTAs.
*   **`gk-pooja`**: Lists all orders belonging to the `pooja` product category using custom cards that include product thumbnail, order ID, status badge, booking date, and quick actions (Pay Now, View Details, Rate Us, Book Again).
*   **`gk-chadava`**: Lists all orders belonging to `chadava` or `chadava-items` product categories with a similar custom offering-card style.
*   **`gk-profile`**: Renders a clean Profile Details view to display and update custom user meta fields:
    *   **Gotram (`gk_gotra`)**
    *   **Rashi (`gk_rashi`)**
    *   **Gender (`gk_gender`)**
    *   **Date of Birth (`gk_dob`)**
    *   **Time of Birth (`gk_tob`)**

#### ⏳ Sacred Order Details & Milestone Timeline Override
To replace default WooCommerce transaction details with a personalized spiritual record, the plugin hijacks standard table output using buffering hooks:
*   **The Hook Mechanism:**
    *   `woocommerce_order_details_before_order_table` is used to output the custom header (order ID, back button to Pooja list, status badge, ritual date banner) and calls `ob_start()` to intercept the standard table.
    *   `woocommerce_order_details_after_order_table` clears the buffer using `ob_end_clean()` (discarding the default table) and renders the premium booking detail blocks.
*   **VAMA-Style Puja Proof Video:**
    *   If a ritual video proof URL (`_ritual_proof_url`) exists, it renders a custom video section.
    *   Supports YouTube embeddings (automatically extracts the ID to fetch a high-definition thumbnail) and custom video links.
    *   Features a "Skip to my Sankalp name" link targeting the exact timecode of the video.
*   **Vedic Milestone Timeline:**
    *   Visualizes the journey: **Pooja Booking Confirmed** (loads a `_sankalp_certificate_url` if present) ➔ **Puja Offered** (displays up to 3 custom altars/photos from `_ritual_photos`) ➔ **Puja Video Delivered** (`_ritual_proof_url`).
    *   Automatically appends customer-facing order notes as custom timeline updates.
*   **Sticky Booking Actions:**
    *   Renders a fixed-position "Book Again" bar sticking to the bottom of the viewport for high conversion.

---

## 🛠️ 4. Essential Styles & Admin Patches

### 💻 Admin Fix
WordPress and third-party plugins occasionally force text-writing modes. To avoid broken admin panels:
```css
/* ================= ADMIN FIX ================= */
.wp-admin * {
  writing-mode: initial !important;
}
```

### 💳 Premium Checkout Card Style
`additional.css` overrides the default WooCommerce checkout style into a modern, serene, card-based interface matching high-end competitors:
*   Removes billing/shipping address columns on detail pages (keeping it clean).
*   Wraps forms in soft borders (`1.5px solid #e2c9b8`) with warm `#FFF8F0` highlights.
*   Enlarges the CTA button with brand maroon (`#8B1A1A`), giving it a premium feel.

---

## 📝 5. Guidelines for Future Development

When adding new sections or editing this codebase:
1.  **Maintain Design Tokens:** Do not introduce random hex colors. Use the CSS variables defined in `.gk-how-it-works-wrapper` or class names defined in `additional.css` (e.g. `--primary-maroon`, `--sacred-gold`).
2.  **Shortcodes vs Widgets:** Use simple shortcodes for page content that needs absolute styling control. Let plugins handle complex layout-specific options.
3.  **No Stock Images:** Grah Kalyan uses detailed, organic photography (Vedic altars, traditional havan ceremonies, holy flowers). Ensure the customizer values are populated with appropriate HD images.
4.  **Responsive Testing:** Verify all card designs on mobile, particularly ensuring touch-friendly sizes for `.gk-add-btn` and checking that the floating bottom bar doesn't overlap core footer menus.
