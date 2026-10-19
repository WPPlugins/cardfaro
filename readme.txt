=== CardFaro – Digital Business Cards · NFC & QR ===
Contributors: bonanno
Tags: business card, vcard, qr code, nfc, contact
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create a digital business card with a contact page, QR code and vCard download. Share its URL via NFC or a printed QR code.

== Description ==

CardFaro connects your physical business card to an editable contact page on your own WordPress website.

Manage your contact details, introduction, portrait, branding and colors in the CardFaro editor. Publish your contact page and share its URL through an NFC tag, a message or a QR code printed on your business card. Visitors can download a vCard to add your details to their address book.

The page URL stays the same after contact updates. Its URL name becomes permanent when first published, helping existing NFC tags and printed QR codes keep working.

**Features**

* A standalone editor for your digital business card, with no account registration, subscription or trial expiry.
* Contact details, organization, introduction, portrait and logo from your Media Library.
* Custom colors, brand text and two-line slogan.
* German and English contact pages with browser language selection and manual switching.
* vCard 3.0 download, QR code display and SVG download, and native sharing or clipboard support.
* Optional links to your privacy policy and legal notice.
* No public card listing and no automatic menu links.
* No tracking, remote font loading, analytics or required external service.

**Editor language**

The CardFaro editor is available in German and English. Its language follows a saved manual CardFaro choice, then a supported WordPress user language, then the site language, and otherwise English. The editor, live preview and public contact page can use different languages without changing one another.

**NFC and printed cards**

CardFaro does not write NFC tags or provide physical cards. Write the contact page URL to a compatible tag with a suitable app or device, or print its QR code on your physical card. Hardware and NFC writing software are not included.

**Privacy**

Only information you choose to publish appears on the contact page. A published page is accessible to anyone who knows its URL. The page requests no indexing, but this is not access protection. Unpublish the card to stop serving its contact details.

The plugin stores the contact record in your WordPress database. It does not send it to an external service. Portrait and logo are selected from your Media Library. Deactivating or deleting the plugin preserves your contact data. To remove it permanently, unpublish and clear the fields before removing the plugin; remove any uploaded images separately if appropriate.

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

= Do I need an external account? =

No. The free contact page is managed and hosted by your WordPress installation.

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
