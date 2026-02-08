# Woo My Account Menu Builder

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-5.0%2B-96588a.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

A powerful, fully GUI-based builder for customizing the WooCommerce **My Account** navigation menu. No code required — just drag, drop, and configure.

![Menu Builder Screenshot](https://img.shields.io/badge/Plugin-v1.1.0-7c3aed?style=for-the-badge)

---

## ✨ Features

### Core
- **Visual Drag & Drop Builder** — Reorder menu items with an intuitive sortable interface
- **Add / Edit / Delete** items through a clean modal editor
- **Custom Endpoints** — Create new My Account pages with HTML/shortcode content
- **External Links** — Add links to any URL alongside account endpoints
- **Open in New Tab** — Per-item target control (same tab or new tab)
- **Live Preview** — See your menu in real-time as you build it

### Icons
- **Dashicons** support (WordPress native)
- **Font Awesome 6** support (solid + regular)
- **Visual Icon Picker** — Quick-pick grid with 36+ popular icons
- **Custom Icon Class** — Enter any icon class manually

### Access Control
- **Role-Based Visibility** — Show/hide items per WordPress user role
- **Enable / Disable** — Toggle items on/off without deleting them
- **Unlimited Roles** — Works with all default and custom roles

### Premium Features
- **Separator / Dividers** — Group menu items with visual separators
- **Badges** — Static text badges (New, Pro, Hot, etc.)
- **Dynamic Counters** — Show order count or download count automatically
- **Description / Subtitle** — Add explanatory text below menu item titles
- **Custom CSS Classes** — Per-item custom classes for advanced styling
- **Duplicate Items** — One-click item cloning

### Configuration
- **Export / Import JSON** — Migrate settings between sites
- **White-Label Mode** — Rebrand plugin name, author, menu title, and icon
- **Hide from Plugins List** — Complete white-label for client projects
- **Plugin Action Links** — Quick access to settings from Plugins page

---

## 📦 Installation

### From GitHub
1. Download the latest release as a `.zip` file
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
3. Upload the `.zip` file and activate

### Manual
1. Clone or download this repository
2. Upload the `woo-my-account-menu-builder` folder to `/wp-content/plugins/`
3. Activate through **Plugins** menu in WordPress

### Requirements
- WordPress 5.8+
- PHP 7.4+
- WooCommerce 5.0+

### Finding the Settings

After activation, go to **WooCommerce → Settings → My Account Menu** tab. You'll also find a quick **Settings** link on the Plugins page.

---

## 🚀 Usage

1. Go to **WooCommerce → Settings** in the WordPress admin
2. Click the **My Account Menu** tab (appears after the existing WooCommerce tabs)
3. Use the **Menu Builder** sub-tab to:
   - Click **Add Item** to create a new menu item
   - Choose between **Endpoint** (creates a new account page) or **Link** (external URL)
   - Set an icon, roles, badge, and other options
   - **Drag & drop** to reorder items
   - Click **Save Menu** to apply changes
4. Visit your WooCommerce My Account page to see the result

### Creating a Custom Endpoint

1. Click **Add Item**
2. Set type to **Endpoint**
3. Enter a title (e.g., "My Wishlist")
4. The endpoint slug auto-generates (e.g., `my-wishlist`)
5. Optionally add HTML/shortcode content for the page
6. Save and visit `/my-account/my-wishlist/`

> **Note:** After adding new endpoints, go to **Settings → Permalinks** and click Save to flush rewrite rules (the plugin also does this automatically).

### White-Label for Clients

1. Go to the **White Label** tab
2. Enable white-label mode
3. Set your custom plugin name, author, and branding
4. Optionally check **Hide from Plugins List** to fully conceal the plugin

---

## 🔧 Hooks & Filters

The plugin uses standard WooCommerce filters, so it works with any theme:

```php
// All items pass through WooCommerce's native filter
add_filter( 'woocommerce_account_menu_items', $callback, 999 );

// Custom endpoint content can be filtered
add_action( 'woocommerce_account_{endpoint-slug}_endpoint', $callback );
```

---

## 📁 File Structure

```
woo-my-account-menu-builder/
├── woo-my-account-menu-builder.php   # Main plugin file
├── includes/
│   ├── class-wmab-settings.php       # Admin GUI, AJAX handlers
│   ├── class-wmab-frontend.php       # Frontend menu override
│   └── class-wmab-endpoints.php      # Custom endpoint registration
├── assets/
│   ├── css/
│   │   ├── admin.css                 # Admin builder styles
│   │   └── frontend.css              # Frontend navigation styles
│   └── js/
│       ├── admin.js                  # Builder logic, sortable, modal
│       └── frontend.js               # New tab, icons, badges
├── languages/                        # Translation-ready
├── readme.txt                        # WordPress.org readme
├── README.md                         # This file
├── CHANGELOG.md                      # Version history
├── LICENSE                           # GPLv2
└── .gitignore
```

---

## 🤝 Contributing

Contributions are welcome! Please:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the **GNU General Public License v2.0** — see the [LICENSE](LICENSE) file for details.

---

## 👤 Author

**Nurkamol Vakhidov**

- Website: [nurkamol.com](https://nurkamol.com)
- Email: nurkamol@gmail.com
- GitHub: [@nurkamol](https://github.com/nurkamol)
