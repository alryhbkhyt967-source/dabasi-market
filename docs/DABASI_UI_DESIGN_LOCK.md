# DABASI UI Design Lock

Status: approved visual direction from the owner on 2026-12-02.
This document locks the approved eight-screen visual reference. It is a product/UI specification, not a claim that the app implementation is complete.

## Non-negotiable visual rules
- Product name shown in the app: دباسي (DABASI). Do not display "Dabasi Global" in the UI.
- Preserve the approved reference composition and screen flow; do not redesign or introduce alternate themes.
- Palette: deep black / charcoal surfaces with gold accents and restrained warm highlights. No purple theme.
- Arabic-first right-to-left layout. Use a consistent Arabic typeface and RTL-aware spacing, navigation, forms, and icons.
- Keep the night-time river/city and illuminated world-map visual language from the approved reference. Use real photographic/cinematic imagery, not cartoons.
- Consistent bottom navigation and shared header, cards, buttons, fields, and icon treatment across the app.
- Responsive mobile-first design, with Android as the first installable target.

## Approved screen sequence
1. Splash: DABASI mark over the night river/city and illuminated global-map visual.
2. Authentication: sign in / create account, matching the black-and-gold reference.
3. Home: country selector, search, hero area, two primary destinations (marketplace and business directory), categories, and bottom navigation.
4. Categories: shops, restaurants, car services, pharmacies, home services, real estate, and related directory categories.
5. Country and city selection: world map and searchable country/city selection.
6. Marketplace: product discovery and product cards, retaining the approved visual system.
7. Business profile: business imagery, details, location/contact actions, and directory presentation.
8. Account: profile and user account actions, retaining the same visual system.

## Product behavior required behind the screens
- One app with two connected areas: product marketplace and business/service directory.
- Account creation/login before entering the main app.
- Country/city context must be available to search, listings, currency display, and local results.
- Directory listings and marketplace seller stores are distinct record types; a directory listing must not silently become a seller store.
- All user-facing content and forms must support Arabic RTL. Keep architecture ready for additional languages and countries.
- Do not display invented businesses, products, ratings, prices, or reviews as real data. Empty states and clearly marked sample content are preferable during development.
- Payment and shipping options must be configured per country. Do not assume Bankak is a global payment method; it may be enabled for Sudan after its flow is implemented and verified.
- Administrative approval is required for manually reviewed payment receipts; an uploaded receipt alone is not proof of payment.

## Implementation acceptance checks
- Every screen follows the approved reference's visual identity; no unapproved color or layout changes.
- Login/register gate appears before the main home screen.
- Marketplace and directory are both reachable from the home screen and bottom navigation.
- Country/city selection affects the relevant discovery context.
- RTL works on small Android screens without clipped text or reversed controls.
- No fabricated live listings or payment-success states.
- Build and smoke-test the web/API foundation and Android app separately; do not claim an APK exists until an installable APK has actually been built and tested.

## Delivery truth
The current repository is the Bagisto/Laravel commerce foundation. This UI lock does not itself create the screens, API modules, Android client, backend integrations, or APK. Those must be implemented and tested in subsequent commits on a feature branch, without modifying the base branch until reviewed.
