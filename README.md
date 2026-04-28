# New Items Carousel

Displays a horizontal scrolling carousel of recently published WooCommerce products. Fully respects WooCommerce visibility rules including CommerceBuild group and role restrictions. Embed anywhere with the `[new_items_carousel]` shortcode.

## Features

- **New Arrivals Carousel** — Automatically surfaces the most recently published products in a horizontal scroll layout
- **Role & Group Visibility** — Respects WooCommerce product visibility and CommerceBuild customer group/role restrictions; customers only see products they are permitted to view
- **Guest Control** — Configurable option to show or hide the carousel for logged-out visitors
- **Horizontal Scroll** — Smooth left/right scroll with momentum; scrollbar visually hidden for clean presentation
- **Configurable Product Count** — Set the maximum number of products shown via the admin settings panel
- **Settings Page** — Configure product count, guest visibility, and display options under **Settings → New Items Carousel**
- **Shortcode** — Embed on any page, post, or widget with `[new_items_carousel]`
- **WooCommerce Query** — Uses `wc_get_products()` with `orderby: date` to respect all WooCommerce query filters

## Requirements

- WordPress 5.8+
- PHP 7.4+
- WooCommerce 6.0+

## Installation

1. Upload the `new-items-carsosel` folder to `/wp-content/plugins/`
2. Activate via **Plugins → Installed Plugins**
3. Go to **Settings → New Items Carousel** to configure

## Configuration

| Setting | Description |
|---------|-------------|
| Product Count | Maximum number of new products to display |
| Show to Guests | Whether logged-out users see the carousel |
| Desktop Columns | Number of product cards visible at once on desktop |
| Mobile Columns | Number of product cards visible at once on mobile |

## Shortcode

```
[new_items_carousel]
```

Place this shortcode on any page or in any widget area to display the carousel.

## Shortcode Reference (Admin Panel)

The admin settings page includes a full shortcode reference table explaining all available shortcode attributes and their descriptions.

## Author

Domonique Dantu
