IKI Mall WordPress Theme
=========================

REQUIREMENTS
- WordPress 6.4+
- PHP 7.4+
- Elementor (free) for editable page content
- WooCommerce for products, product archives, cart and checkout

INSTALLATION
1. Upload iki-mall-wordpress-theme.zip from Appearance > Themes > Add New.
2. Activate IKI Mall.
3. Install and activate Elementor and WooCommerce.
4. The build workflow extracts the bundled data.rar into /data/ when packaging the theme.
5. Upload the original images/assets into /assets/ (keep their original filenames and folder structure); those image files are supplied separately.
6. Create the Home, Shop, Cart, Checkout, About, Contact and FAQ pages as needed. Assign the Cart Page and Checkout Page templates to the matching WooCommerce pages, or use WooCommerce's default page content.
7. To build a page with Elementor, edit that page with Elementor and save. Elementor-built pages automatically render through the theme's Elementor content template.
8. Set the homepage in Settings > Reading. In WooCommerce > Settings > Advanced, assign the Cart and Checkout pages.
9. In Appearance > Customize > Site Identity, set the IKI Mall logo and site title; create and assign Primary, Footer Shop Links and Footer Help Links menus under Appearance > Menus.
10. In WooCommerce > Settings > General, confirm the store address and PKR currency. Set the WordPress Administration Email under Settings > General for contact-form enquiries.

ELEMENTOR
- Elementor content is rendered from the WordPress page content, not embedded in a single HTML widget.
- Import the starter homepage from templates/iki-mall-homepage-elementor.json using Elementor > Templates > Saved Templates > Import Templates. Insert the imported IKI Mall Homepage template into the Home page, then set that page as the static homepage in Settings > Reading.
- The imported homepage contains 11 separate editable IKI widgets; each section is independently movable and editable. Set its images and links in Elementor after importing.
- The IKI Mall category in Elementor includes:
  * IKI Hero Slider: repeatable slides with background/product images, callouts, heading, labels and links; supports vertical drag and slide dots.
  * IKI Announcement Marquee: repeatable announcement text items.
  * IKI Category Carousel: repeatable category cards with image, caption, product-count label and link.
  * IKI Editorial Section: editable eyebrow, heading, rich text, image and button.
  * IKI Promotion Panels: editable three-panel offer with left/right product images, background, copy and CTA.
  * IKI WooCommerce Products: live WooCommerce product query with editable count, columns, order and optional category slug.
  * IKI Store Statistics: repeatable number/label counters.
  * IKI Why Choose Us: editable intro sentence and four-column store counters.
  * IKI Testimonials Carousel: repeatable customer quotes, ratings, customer photos and product images.
  * IKI Latest Blog Posts: live WordPress posts grid.
  * IKI Instagram Gallery: repeatable images in a continuous strip with a center CTA card.
  * IKI Membership CTA: editable background image, copy and CTA.
- Elementor Theme Builder core locations are registered for header/footer templates.
- Existing IKI templates remain available as legacy fallbacks. They are not automatically converted into Elementor sections; rebuild a legacy page in Elementor to make its content editable.

WOOCOMMERCE
WooCommerce native rendering is enabled. Run the IKI catalogue importer from WooCommerce > Import IKI Mall Catalogue to create real WooCommerce products; the importer can be safely re-run to update products by slug. Product catalog, single product, cart and checkout content use WooCommerce when the corresponding WooCommerce pages are assigned in WooCommerce settings. Configure shipping and at least one payment method (for example Cash on Delivery) in WooCommerce before taking orders. The contact form sends enquiries to the WordPress Administration Email using wp_mail; configure SMTP if the hosting server does not deliver mail.

ASSETS AND DATA
The images and banners are intentionally referenced by the existing IKI scripts and data. Upload the original assets later without renaming their files or changing the directory structure. Missing assets do not prevent installing the theme, but image-dependent legacy sections will not display correctly until assets are uploaded.

PACKAGE
The repository workflow builds a downloadable ZIP containing only this theme folder after changes are pushed to the elementor-conversion-work branch.
