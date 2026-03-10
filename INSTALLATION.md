# Installation Guide for SahiRastha WordPress Website

## 1) Prepare a WordPress Installation
1. Install WordPress on your hosting/server.
2. Confirm WordPress admin access.
3. Set site URL temporarily if needed; final URL should be `https://sahirastha.in`.

## 2) Copy the Theme
1. From this repository, locate:
   `wp-content/themes/sahirastha-theme/`
2. Copy that folder into your WordPress installation at:
   `your-wordpress/wp-content/themes/sahirastha-theme/`
3. In WordPress admin: **Appearance → Themes**.
4. Activate **SahiRastha Theme**.

## 3) Import Starter Content
1. In WordPress admin, go to **Tools → Import**.
2. Install and run the WordPress importer plugin if prompted.
3. Import file:
   `starter-content/sahirastha-starter-content.xml`
4. Assign content to desired admin user.
5. Import attachments if using media links (optional).

## 4) Configure Menus and Reading Settings
1. Go to **Appearance → Menus**.
2. Create and assign Primary and Footer menus.
3. Go to **Settings → Reading**.
4. Set Homepage to page **Home**.
5. Set Posts page to **Blog**.

## 5) Replace Mock Download Files
1. Repository mock files are in:
   `mock-downloads/`
2. Upload final PDF/DOC assets to WordPress Media Library.
3. Update download card links in page/content/template blocks as needed.

## 6) Replace Janani Photo Placeholder
1. Upload Janani’s real profile image in Media Library.
2. Replace placeholder reference on About page (and featured image if desired).
3. Optional: add optimized WebP versions for performance.

## 7) Update Core Contact Settings (Customizer)
1. Go to **Appearance → Customize → SahiRastha Contact Settings**.
2. Update:
   - WhatsApp number
   - Contact email (`janani.barath@gmail.com` by default)
   - Footer disclaimer text

## 8) Configure Site URL + Canonical
1. In **Settings → General**, set:
   - WordPress Address: `https://sahirastha.in`
   - Site Address: `https://sahirastha.in`
2. Ensure SSL is active.
3. Keep non-www as canonical.

## 9) Configure www to non-www Redirect Later
At server level (Apache/Nginx/CDN), add a permanent redirect:
- `https://www.sahirastha.in` → `https://sahirastha.in`

## 10) Contact Form / Reminder Form Configuration
Current form UI is intentionally lightweight placeholder markup.
To make submissions functional:
1. Install a form plugin (for example, Contact Form 7, WPForms, or Fluent Forms).
2. Configure destination email: `janani.barath@gmail.com`.
3. Configure SMTP plugin for reliable delivery.
4. Optionally connect reminder form to CRM/Sheets/automation tools.

## 11) Future Hindi Subdomain Expansion
When ready:
1. Create Hindi subdomain (e.g., `hi.sahirastha.in`).
2. Duplicate page/post structure with translated content.
3. Add language switcher in header.
4. Maintain separate SEO metadata per language.
