=== CardFaro – Digital Business Cards · NFC & QR ===
Contributors: bonanno
Tags: business card, vcard, qr code, nfc, contact
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create and self-host digital business cards on your WordPress site. Keep control of your contact data. Share via NFC, QR code or vCard.

== Description ==

**Your business card. Your website. Your data.**

CardFaro creates digital business cards directly on your own WordPress website. Your contact data is stored and managed in your WordPress installation instead of on a central CardFaro card-hosting platform. You stay in control of your hosting, content and publication settings without needing an additional cloud platform or a mandatory subscription.

Design your digital business card with contact details, an introduction, portrait, logo and custom colors. Share it through NFC, a QR code or a link. Visitors can open the card in their browser and download a vCard to add your details to their address book.

Update your information at any time in the CardFaro editor. The published page URL stays the same, helping existing NFC tags and printed QR codes keep working.

**Features**

* Self-hosted card data in your own WordPress database, with no central CardFaro cloud required to publish the card.
* No transfer of stored card records to CardFaro servers, no built-in visitor tracking and no remotely loaded fonts.
* QR codes generated locally in the browser without an external QR-code service.
* A standalone editor for your digital business card, with no external CardFaro account registration or trial expiry. CardFaro Free requires no subscription.
* Contact details, organization, introduction, portrait and logo from your Media Library, with clear remove and optional permanent-delete actions.
* Custom colors, brand text and two-line slogan.
* German and English contact pages with browser language selection and manual switching.
* Public, non-indexed or protected visibility with a separate NFC/QR key and manual access code.
* vCard 3.0 download, QR code display and SVG download, and native sharing or clipboard support.
* Optional links to your privacy policy and legal notice.
* No public card listing and no automatic menu links.
* Control over the hosting, content and publication of your card through your WordPress installation.

**More than one card?**

CardFaro Free is designed for a single digital business card. If you need more than one card — for example for a team, several locations or several people — CardFaro Pro is the matching solution. It adds multiple cards, roles, card assignments and a global logo. Pro is a separate plugin licensed and updated via Freemius. The free single-card features remain complete and are not time-limited.

Learn more: https://cardfaro.de/versionen/

**Editor language**

The CardFaro editor is available in German and English. Its language follows a saved manual CardFaro choice, then a supported WordPress user language, then the site language, and otherwise English. The editor, live preview and public contact page can use different languages without changing one another.

**NFC and printed cards**

CardFaro does not write NFC tags or provide physical cards. Write the contact page URL to a compatible tag with a suitable app or device, or print its QR code on your physical card. Hardware and NFC writing software are not included.

**Privacy**

CardFaro follows a self-hosted, data-conscious approach. The card record is stored in your own WordPress database, and CardFaro does not require a central CardFaro cloud or external card-hosting platform to publish it. Stored card records are not sent to CardFaro servers. CardFaro includes no visitor tracking or analytics, loads no external fonts and generates QR codes locally without contacting an external QR-code provider.

This differs from card services that store and serve contact profiles through their own hosted platform. With CardFaro, you control the WordPress installation, hosting provider, content and publication settings. CardFaro Free has no recurring user fee or mandatory subscription. Your WordPress hosting and any separately purchased services remain subject to their own terms and costs.

Only information you choose to publish appears on the contact page. Public cards may be indexed. "Do not index" asks search engines not to index the page but is not access protection. Protected cards require their NFC/QR key or manual code and remember access in that browser for 30 days. Unpublish the card to stop CardFaro from serving its contact details.

Portraits and logos are selected from the WordPress Media Library. WordPress media files remain directly accessible through their file URL even when used on a protected card. Remove a file from the Media Library if it must no longer be publicly accessible. CardFaro removes a local file only after explicit confirmation and only when no other CardFaro card or global setting still uses it. CardFaro cannot detect every use by posts, themes or other plugins.

Deactivating or deleting the plugin preserves the saved contact record. To remove it permanently, unpublish the card, clear its fields and save before removing the plugin. Remove uploaded media separately when appropriate.

The privacy and data-sovereignty properties of the complete website also depend on your hosting provider, WordPress configuration, theme and other plugins. CardFaro does not claim that installing the plugin alone makes a website compliant with any particular privacy law.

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

1. Digital contact page with vCard download and sharing controls.
2. The responsive contact page on a phone.
3. The protected single-contact editor.
4. Contact-page QR code for NFC and printed business cards.

== Changelog ==

= 2.0.0 =
* Reliable removal of the portrait and logo, including on already published cards. The editor sends an explicit removal flag, so the stored image reference is cleared even when the optional image URL is not part of the submitted form. The flag only clears this card's reference and never deletes a file from the Media Library.
* Visible validation for the email address, URLs, page name (slug), additional links and the required name on publish. Invalid input now blocks saving with a message directly at the form instead of failing unannounced.
* A draft may still be saved without a name; publishing without a name is blocked.
* PHP 8.3 is the minimum supported version.
* Compatible with data from CardFaro 1.2.5 and later. No database schema change.

= 2.0.0-beta2.3 =
* Removing the portrait of a published card is now reliable. The editor sends an explicit removal flag when the media reference is cleared, so `photo_id` and `photo_url` are reset even if the optional image URL is not part of the submitted form. The same flag exists for the logo.
* The removal flag only clears this card's reference. It never deletes a file from the Media Library; permanent deletion still requires the separate delete option and its confirmation.
* Compatibility rule unchanged: if an older form omits the optional image URL without a removal flag, the stored value is kept, so existing cards and integrations do not lose data.
* No database schema change and no change to the server-side validation of names, email addresses, URLs or additional links.

= 2.0.0-beta2.2 =
* The editor now validates input in the browser and shows the reason directly at the form: an invalid email address, URL, page name, additional link or a missing name on publish blocks saving with a visible message instead of an unannounced block or a bare error page.
* Saving with invalid input no longer appears to "do nothing": removing the portrait or logo while another field is invalid is reported instead of silently staying unchanged. Valid saves still remove the portrait reliably, including on published cards.
* Drafts may still be saved without a name; publishing requires a first/last name or an organization (unchanged behaviour, now covered by tests).
* Raised the minimum PHP version to 8.3 in the plugin header and readme. PHP 8.0 and 8.1 are no longer advertised as supported; PHP 8.2 is not advertised either, because it leaves security support at the end of 2026 and was not part of this test run.
* No database schema change, no change to the stored record format and no change to the server-side validation.

= 2.0.0-beta2.1 =
* Protected-card cooldown resolves the client address through an optional trusted-proxy configuration (`cardfaro_trusted_proxies` / `cardfaro_proxy_header`). Without those filters `REMOTE_ADDR` is unchanged; wildcard proxies (`0.0.0.0/0`, `::/0`) are rejected.
* No UI or schema changes; default behaviour is unchanged.

= 2.0.0-beta2.0 =
* Robustness: incomplete or corrupt `cardfaro_contact_v1` data no longer causes a fatal error or HTTP 500. The admin editor shows a stable fallback and an explicit notice; the stored option is left unchanged.
* Version aligned with the Pro 2.0.0-beta3.4 public-beta hardening package. No feature changes.

= 2.0.0-beta1.0 =
* Beta release aligned with CardFaro Pro 2.0.0-beta1.0.
* New installations use an anonymous ID-based card URL (`/card/card-<id>/`) instead of a name-derived URL.
* Hardened URL and additional-link validation to absolute HTTP/HTTPS addresses.
* Kept the single-card, WordPress-admin-only architecture; no standalone CardFaro accounts, teams or license layer.
* Preserved the existing `cardfaro_contact_v1` record format and existing card URLs.

= 1.2.5 =
* Clarified in the Free description that CardFaro Pro is the matching solution when more than one card is needed.
* Updated the Free package metadata for CardFaro 1.2.5.

= 1.2.4 =
* Added clear portrait and logo actions for choosing, uploading and removing Media Library images.
* Preserved external image URLs as a fallback and kept existing cards and URL-only records unchanged.
* Added optional permanent Media Library deletion with a second confirmation and CardFaro reference checks.
* Added a discreet CardFaro Pro information section at the end of the Free editor only.

= 1.2.3 =
* Preserved the selected language when submitting a protected-card access code.
* Changed NFC/QR unlocking to submit the key by POST instead of placing it in the query string.
* Reloads the access page after the 15-second cooldown so the warning disappears automatically.
* Protected cards display portrait and logo after authorization and clarify that existing WordPress Media Library files remain directly public and should be removed when that is not intended.

= 1.2.2 =
* Fixed NFC/QR fragment unlocking and manual access-code verification.
* Added a card-specific 15-second cooldown after an incorrect manual code.
* Fixed the portrait position on cards without a cover slogan.

= 1.2.1 =
* Restored the historical noindex behavior as the default for new and legacy cards without an explicit visibility setting.

= 1.2.0 =
* Added public, non-indexed and protected card visibility in Free and Pro.
* Added cryptographically random NFC/QR keys, separate manual codes and card-specific 30-day browser grants.
* Added rate limiting, key rotation, vCard protection and strict no-cache/security headers.

= 1.1.1 =
* Updated the WordPress administration menu to use the current CardFaro logo.

= 1.1.0 =
* Added a complete German and English editor with per-user language selection.
* Added a shared live preview with an independent German/English switch.
* Added up to 20 bilingual additional links with optional English destination URLs.
* Made public pages, vCards, website and legal links use consistent language and URL rules.
* Preserved stable public card URLs and vCard UIDs during the upgrade.

= 1.0.1 =
* Updated product and support information and expanded NFC setup guidance.
* Clarified how public card URLs, search indexing and contact data work.

= 1.0.0 =
* Initial standalone single-contact release.

== Third-party code ==

QR code generation uses the MIT-licensed QR Code generator library by Project Nayuki, bundled locally. Source and license: https://www.nayuki.io/page/qr-code-generator-library
