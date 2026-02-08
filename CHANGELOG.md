# Changelog

All notable changes to this project will be documented in this file.

## [1.1.0] - 2026-02-08

### Added
- Settings now live under **WooCommerce → Settings → My Account Menu** tab (proper WC integration)
- Separator / divider support for grouping menu items
- Static badge text (New, Pro, Hot, etc.) per item
- Dynamic badge counters (order count, download count)
- Description / subtitle text per menu item
- Custom CSS class per item
- Duplicate item with one click
- Auto-generate endpoint slug from title
- White-label: hide plugin from Plugins list
- Plugin action link for quick Settings access
- Frontend JS for reliable new-tab handling, icon injection, badges
- Quick tips panel in sidebar

### Fixed
- **Critical:** Endpoint URLs now use the endpoint slug (not the internal item ID), so custom endpoints register at `/my-account/your-slug/` instead of random IDs
- **Critical:** New tab (`target="_blank"`) now works reliably via dedicated frontend JavaScript instead of fragile inline script
- Missing method `add_item_classes` causing fatal error on some configurations
- Array key safety checks for forward-compatibility

### Changed
- Complete plugin architecture rewrite for stability
- Refactored frontend class to use proper WooCommerce menu key mapping
- Improved validation in modal editor (required field indicators)
- Expanded icon picker to 36 icons (Dashicons + Font Awesome 6)
- Better responsive layout for admin builder

## [1.0.0] - 2026-02-08

### Added
- Initial release
- Visual drag & drop menu builder
- Custom endpoint and external link support
- Icon support (Dashicons + Font Awesome)
- Role-based visibility
- Export / Import JSON
- White-label mode
- Live preview sidebar
