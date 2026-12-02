=== CardFaro – Digital Business Cards · NFC & QR ===
Contributors: bonanno
Tags: business card, vcard, qr code, nfc, contact
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 2.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create and self-host digital business cards on your WordPress site. Keep control of your contact data. Share via NFC, QR code or vCard.

== Description ==

**Your business card. Your website. Your data.**

CardFaro turns your WordPress site into a self-hosted digital business card. Your contact data stays in your own installation instead of a central card-hosting platform, so you keep control of hosting, content and publication.

Design a card with contact details, an introduction, portrait, logo and custom colors. Share it by link, NFC tag or QR code. Visitors can open it in any browser, save the vCard and add your details to their address book. When you update the card, the public URL stays the same, so printed QR codes and NFC tags keep working.

**Who is it for?**

* Freelancers, consultants and coaches who want one professional contact page on their own domain.
* Small businesses and local services that print QR codes on cards, signs or invoices.
* Agencies that manage a client's digital business card without an external SaaS account.

**What's new in 2.0.0**

* Removing a portrait or logo now works reliably, including on cards that are already published. The editor sends an explicit removal flag; no Media Library file is deleted by that action.
* Invalid email addresses, URLs, page names, additional links and a missing name on publish are shown directly at the form instead of failing silently.
* PHP 8.3 is the minimum supported version. Existing 1.2.5 data and card URLs are preserved; there is no database schema change.

**Features**

* Self-hosted card record in your WordPress database; no central CardFaro cloud and no external account.
* No visitor tracking, no analytics and no remotely loaded fonts.
* QR codes generated locally in the browser; no external QR-code service.
* Portrait, logo, contact details, organization, introduction and up to 20 additional links.
* Custom colors, brand text and a two-line slogan.
* German and English contact pages, with browser language detection and manual switching.
* Public, non-indexed or protected visibility with a separate NFC/QR key and a manual access code.
* vCard 3.0 download, QR code display and SVG download, native sharing or clipboard support.
* Optional links to your privacy policy and legal notice.

**How it works**

1. Install and activate CardFaro.
2. Open CardFaro in the WordPress admin menu and fill in your card.
3. Publish the card and share its URL, QR code or NFC tag.

**Requirements**

* WordPress 6.4 or later.
* PHP 8.3 or later.
* A single WordPress site. Multisite was not part of the 2.0.0 test run.
* No CardFaro account, subscription or external service is required for the free single-card edition.

**Free and Pro**

CardFaro Free is designed for one digital business card and has no trial expiry or paid feature gates. If you need multiple cards for a team, several locations or several people, CardFaro Pro is the matching solution. It adds multiple cards, roles, card assignments and a global logo and is licensed and updated separately via Freemius.

Learn more: https://cardfaro.de/versionen/

**Privacy and data control**

The card record is stored in your WordPress database. CardFaro does not send stored card records to CardFaro servers, includes no visitor tracking or analytics, loads no external fonts and generates QR codes locally.

Public cards may be indexed. "Do not index" asks search engines not to index the page but is not access protection. Protected cards require the NFC/QR key or manual code and remember access in that browser for 30 days. Unpublish the card to stop CardFaro from serving its contact details.

Portraits and logos are selected from the WordPress Media Library. Media files remain directly accessible through their file URL even when used on a protected card. Remove a file from the Media Library if it must no longer be publicly accessible. CardFaro deletes a local file only after explicit confirmation and only when no other CardFaro card or global setting still uses it; it cannot detect every use by posts, themes or other plugins.

Deactivating or deleting the plugin preserves the saved contact record. To remove it permanently, unpublish the card, clear its fields and save before removing the plugin.

The privacy properties of the complete website also depend on your hosting provider, WordPress configuration, theme and other plugins. CardFaro does not claim that installing the plugin alone makes a website compliant with any particular privacy law.

Documentation and support: https://cardfaro.de/support/

== Installation ==

1. Install and activate CardFaro.
2. Open CardFaro in your WordPress administration menu.
3. Enter your contact details and choose a URL name using lowercase letters, numbers and hyphens.
4. Select "Make this contact page public" and save.
5. Open the contact page to download its QR code as an SVG for printing and download the vCard.

If a contact URL returns a 404 after activation, visit Settings > Permalinks and save once. No changes to the permalink structure are required.

== Frequently Asked Questions ==

= Does the free version stop working after a trial? =

No. This standalone single-contact plugin has no trial expiry or paid feature gates.

= Can I use CardFaro for more than one card? =

CardFaro Free is designed for one card. If you need more than one card, CardFaro Pro is the matching solution: it supports multiple cards, roles, card assignments and a global logo. The free single-card features remain complete and are not time-limited.

= Do I need an external account? =

No. The free contact page is managed and hosted by your WordPress installation.

= Where is my business card data stored? =

The card record is stored in your own WordPress installation. A central CardFaro cloud is not required to store or publish the card. Your hosting provider and other components of your WordPress website may process data under their own terms.

= Does upgrading from 1.x keep my card? =

Yes. CardFaro keeps the existing card record, page name (slug) and public URL. The upgrade from 1.2.5 and from 2.0.0-beta2.3 to 2.0.0 was tested; there is no database schema change.

= Which PHP version is required? =

PHP 8.3 or later. The plugin header and this readme both declare PHP 8.3 as the minimum.

= Is CardFaro a privacy-friendly alternative to cloud-hosted business card services? =

CardFaro takes a data-conscious, self-hosted approach: card records stay in your WordPress database, QR codes are generated locally, and CardFaro includes no visitor tracking, analytics or remotely loaded fonts. This gives you more direct control than a centrally hosted card platform. The privacy compliance of your website still depends on your hosting, configuration, theme, other plugins and how you use and publish personal data.

= Can I change details after printing a QR code? =

Yes. Edit your contact details and keep the existing page URL. Changing your domain or moving your WordPress site may require redirects or rewriting your tags.

= Does this plugin write an NFC tag? =

No. Use an NFC writing app or compatible writer to store the contact-page URL on your tag.

= Is the editor available in English? =

Yes. The editor, live preview and public contact page support German and English. The editor language is stored per WordPress user only after a manual choice and does not change the WordPress user language.

= Does unpublishing delete my contact? =

No. The saved contact remains in the editor, but the public contact endpoint stops serving it.

== Screenshots ==

1. The public contact page with vCard download, QR code and sharing controls.
2. The responsive contact page on a phone.
3. Protected access settings: visibility, NFC/QR key and manual code.
4. The contact-page QR code for NFC tags and printed business cards.

== Changelog ==

= 2.0.1 =
* Updated the plugin description and screenshots. No functional changes.

= 2.0.0 =
* Reliable removal of the portrait and logo, including on already published cards. The editor sends an explicit removal flag, so the stored image reference is cleared even when the optional image URL is not part of the submitted form. The flag only clears this card's reference and never deletes a file from the Media Library.
* Visible validation for the email address, URLs, page name (slug), additional links and the required name on publish. Invalid input now blocks saving with a message directly at the form instead of failing unannounced.
* A draft may still be saved without a name; publishing without a name is blocked.
* PHP 8.3 is the minimum supported version.
* Compatible with data from CardFaro 1.2.5 and later. No database schema change.

= 1.2.5 =
* Clarified in the Free description that CardFaro Pro is the matching solution when more than one card is needed.
* Updated the Free package metadata for CardFaro 1.2.5.

== Third-party code ==

QR code generation uses the MIT-licensed QR Code generator library by Project Nayuki, bundled locally. Source and license: https://www.nayuki.io/page/qr-code-generator-library
