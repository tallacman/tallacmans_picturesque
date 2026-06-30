### version 1.0.6 - June 30, 2026

- render the background on a fixed full-viewport layer so the image always fills the screen on mobile and desktop
- use dynamic viewport height (`100dvh`) so phones with browser chrome still cover the visible area
- keep the background immobile while scrolling on all screen sizes
- increase mobile fallback thumbnail size for better portrait viewport coverage

### version 1.0.5 - June 30, 2026

- drop block database tables on package uninstall
- added block controller `dropDatabaseTables()` and `uninstall()` cleanup for `btTallacmansPicturesque`
- package uninstall also removes legacy `btTallacmansBackgroundImage` table if it still exists

### version 1.0.4 - June 30, 2026

- fixed file loading by using the Concrete File facade instead of the entity class

### version 1.0.3 - June 30, 2026

- fixed block rendering by loading the selected file directly in the controller view method

### version 1.0.2 - June 30, 2026

- added responsive background images for screens 767px wide and below
- uses theme thumbnail breakpoints when available, with a 768px fallback thumbnail
- disables fixed background attachment on smaller screens for better mobile performance

### version 1.0.1 - June 30, 2026

- moved block into standalone package `tallacmans_picturesque` with install, upgrade, and uninstall handlers
- renamed block handle from `tallacmans_background_image` to `tallacmans_picturesque`
- renamed block display name to Tallacmans Picturesque
- renamed database table to `btTallacmansPicturesque` and simplified schema to active fields only
- updated CSS classes and custom property to `tallacmans-picturesque`
- added legacy migration that preserves existing block instances when upgrading from Tallacmans Background Image
- aligned package and block code with Concrete CMS coding standards

### version 1.0.0 - June 30, 2026

- initial release as Tallacmans Picturesque
- renamed from Tallacmans Background Image block and package
- migrated from the A Thousand Words theme package
