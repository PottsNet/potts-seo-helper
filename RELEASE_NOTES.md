# Potts SEO Helper 1.0.1

Privacy maintenance update to the live 1.0.0 build. Public SEO person entries and legacy redirects now require visitor-level visibility even when an administrator is signed in; legacy individual redirects are not shared-cacheable. Includes all 1.0.0 canonical sitemap and migration improvements below.

# Potts SEO Helper 1.0.0

Potts SEO Helper 1.0.0 is the first stable release of the module.

## Main changes

- Person entries in the sitemap now always use the canonical webtrees individual profile URL.
- Legacy Potts SEO Helper person URLs now return a permanent 301 redirect to the matching webtrees profile.
- Older saved `people_sitemap_target=seo` settings are automatically migrated to `webtrees`.
- The obsolete sitemap target selector has been removed from the settings page.
- The SEO health page now reports total sitemap URLs, canonical person URLs and any legacy helper person URLs.
- Sitemap generation now uses one deduplicated URL collection method for both XML output and diagnostics.
- Version and release documentation updated for 1.0.0.

## Why this matters

Earlier releases could publish helper person pages in the sitemap. Google could treat those URLs as separate from the normal webtrees person pages. Version 1.0.0 consolidates indexing signals on the canonical webtrees profile and redirects any older helper URLs.

## Upgrade notes

Install over the existing `potts_seo_helper` module folder, then clear the webtrees cache. Open the SEO health page and confirm that **Legacy person URLs** is `0` before resubmitting the sitemap in Google Search Console.
