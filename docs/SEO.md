# SEO foundation – checklist, keyword plan, production steps

Client review 30.11.2026, point 7. The code is in `wordpress/themes/gadgero/inc/seo.php`. No SEO plugin is needed. If the client later installs one (Yoast, Rank Math), disable the matching parts of `seo.php` first, so nothing is output twice.

## 1. Checklist

| # | Requirement | Status | How / where |
|---|---|---|---|
| 1 | Crawlable code | ✅ | Server-rendered HTML; product grid, filters, specs and prices are in the HTML (no JS-only content). The 3D Duo stage has a text heading, a description and a link. |
| 2 | Fast loading, optimised images | ✅ / 🔶 | Images are WebP (max. 1000 px, q80, never upscaled) with lazy loading; three.js is deferred and loads on the homepage only; the emoji script and generator tag are removed. 🔶 Google Fonts are still loaded from Google: we recommend self-hosting them (also for GDPR), which needs one approval to download the two font families (Manrope, Sora; open-source OFL licence). |
| 3 | Descriptive URLs | ✅ | `/produkt/galaxy-s25-ultra/`, `/kategorie/smartphones/`, `/kategorie/tablets/` (they were `/product/…` and `/product-category/phones/`) |
| 4 | Headings | ✅ | One H1 per page. Homepage H1 "Neue Smartphones & Tablets von Apple und Samsung" (the Duo name is now an understated H2). Product name = H1 on product pages; category name = H1 on category pages. |
| 5 | Internal links | ✅ | Header → shop; homepage → both categories + featured products; breadcrumbs on product and category pages; "Das könnte Sie auch interessieren" on product pages. |
| 6 | Unique titles + meta descriptions | ✅ | Product: "Samsung Galaxy S25 Ultra neu kaufen \| Gadgero" + a description built from the model's highlight line. Category, shop and homepage each have their own text. Legal pages use their own content. |
| 7 | German product + category content | ✅ | Every model except the Duo has a German short description, a long description and a full spec table. Both categories have a German intro. |
| 8 | Product / Offer structured data | ✅ / 🔶 | `ProductGroup` with one `Product` per variant (SKU, colour, size, storage, own image, brand). An `Offer` (price, EUR, availability, condition) is output **only for variants with a price**. Until prices are entered, Google shows no price snippet. That is intentional: we never publish a false 0 €. |
| 9 | Breadcrumb structured data | ✅ | `BreadcrumbList` (WooCommerce) on product and category pages. |
| 10 | Organization / WebSite | ✅ | Homepage. Address and phone are added automatically once the company details are entered. |
| 11 | Canonicals | ✅ | WordPress' canonical on products and pages; our own canonical on shop and category pages. Variant URLs (`?attribute_pa_colour=…`) and sorting URLs point to the clean page. |
| 12 | Variants, filters, duplicates | ✅ | One URL per model (variants are options, not separate pages). `noindex, follow` on sorted or filtered URLs (`orderby`, `filter_*`, `attribute_*`), search, basket, checkout, account, 404, attachment pages and empty categories (Laptops, Desktops, Smartwatches, Zubehör). |
| 13 | XML sitemap | ✅ | `/wp-sitemap.xml` (WordPress core) with pages, products, categories and brands only. Users, tags, attributes, basket and checkout are removed. Active once indexing is allowed. |
| 14 | robots.txt | ✅ | Production: basket, checkout, account and add-to-cart URLs are disallowed, plus the sitemap line. Staging: blocked by the `noindex, nofollow` meta tag on every page (WordPress no longer uses "Disallow: /" for this). |
| 15 | Staging stays noindex | ✅ | Settings → Reading → "Suchmaschinen davon abhalten…" stays ON on staging (outputs `noindex, nofollow`). Our code only ever **adds** noindex. |
| 16 | Search Console under the client's ownership | 🔶 client | Customizer → "Gadgero – SEO" has a verification field (HTML-tag method). Steps in section 3. |
| 17 | Open Graph | ✅ | Title, description, URL and product image for sharing (WhatsApp, Facebook). |
| 18 | Image alt texts | ✅ | "Samsung Galaxy S26 Ultra in Cobalt Violet" (brand + model + German colour name). |

## 2. Production go-live (indexing)

1. Production domain final, HTTPS active.
2. WordPress → Einstellungen → Lesen: **untick** "Suchmaschinen davon abhalten, diese Website zu indexieren". Do this on **production only**, never on staging.
3. Check `https://<domain>/robots.txt` (must show the sitemap line and no "Disallow: /") and `https://<domain>/wp-sitemap.xml`.
4. Search Console: verify (section 3), submit `wp-sitemap.xml`, and request indexing for the homepage and both category pages.
5. Rich Results Test (https://search.google.com/test/rich-results) on one product URL. Expected: Product (ProductGroup) + Breadcrumb valid. "Offers missing" warnings are expected only while no prices are set.
6. Staging remains noindex (check again after every deploy: the page source must contain `noindex, nofollow`).

## 3. Search Console (owned by the client)

1. The **client** signs in at https://search.google.com/search-console with the company's Google account and adds a **Domain property** for the production domain (DNS TXT record, preferred) or a **URL-prefix property** (HTML tag).
2. For the HTML-tag method, paste only the `content="…"` value into Customizer → "Gadgero – SEO" and publish.
3. The client adds us as a **user** (not owner) under Settings → Users and permissions, so the property stays theirs.
4. Submit the sitemap; after 2–4 weeks, check "Pages" (indexing), "Core Web Vitals" and "Enhancements → Products / Breadcrumbs".

## 4. Validation results

| Check | Result |
|---|---|
| Robots / canonical / title / description, tested on home, product, category, shop, filtered and sorted URLs, basket and 404 (local, with indexing temporarily allowed) | ✅ as in the checklist: filtered/sorted, basket and empty categories → `noindex, follow`; home, categories and products indexable |
| Sitemap index | ✅ pages, products, product_cat, product_brand only; basket, checkout and account excluded |
| JSON-LD | ✅ well-formed ProductGroup / Product / BreadcrumbList / WebSite / Organization in the page source. Google's Rich Results Test needs a public, indexable URL, so it runs once production is live (section 2, step 5). |
| Mobile performance (PageSpeed) | To be measured on the production URL after go-live (PageSpeed Insights, mobile). Staging can be tested too (noindex does not affect PageSpeed); results will be added here. Expected main levers: self-hosted fonts and the 3D model size on the homepage. |

## 5. Keyword plan (Germany, German)

Search volumes could not be pulled automatically: the connected Semrush account has no API units left. The plan below is built from search intent and the real catalogue. Before go-live, fill the volume column from Google Keyword Planner (client's Google Ads account) or, after 4–6 weeks, from Search Console.

| Cluster | Main keywords (examples) | Target page | Intent |
|---|---|---|---|
| Brand + model + "kaufen" | "galaxy s25 ultra kaufen", "iphone 17 pro kaufen", "iphone 16e kaufen", "ipad air m4 kaufen" | each product page (title "… neu kaufen") | transactional – highest priority |
| Model + storage / colour | "galaxy s26 ultra 512gb", "iphone 17 pro max 256 gb cosmic orange", "s25 ultra titanium silverblue" | product page (variants are on the same URL; colour names are in the content and structured data) | transactional |
| Model + "technische daten" / "maße" / "akku" | "galaxy s25 technische daten", "iphone 17 maße gewicht" | product page "Technische Daten" table | informational → buy |
| Category | "smartphone kaufen neu", "samsung galaxy s serie kaufen", "ipad kaufen" | /kategorie/smartphones/, /kategorie/tablets/ | commercial |
| Brand | "samsung smartphone kaufen", "apple iphone neu" | brand archives (WooCommerce Brands) and category pages | commercial |
| Campaign | "iphone duo", "faltbares iphone" | Duo product page + homepage | depends on the product's real availability; needs the client's data sheet first |
| Local / service | "handy ankauf" + city, "smartphone verkaufen" | homepage "Gerät verkaufen" section; a separate page once the buyback service is final | client decision |

**Rules for new content:** one keyword cluster per URL; the model name always exactly as the manufacturer writes it; no claims (warranty, delivery time, prices) until confirmed.

## 6. Ongoing SEO plan (after go-live)

| When | Task |
|---|---|
| Week 1 | Search Console verified, sitemap submitted, Rich Results Test on 3 products, PageSpeed (mobile) for home, one product and one category; fix anything flagged. |
| Weeks 2–6 | Watch indexing ("Pages" report). Replace AI renders with original photos (better image search and trust). Add prices, so Offers appear. |
| Monthly | Search Console queries → adjust titles and descriptions of pages with many impressions but a low CTR; check Core Web Vitals. |
| Each new model | Add it via the catalogue (own SKU per variant), with official spec source, German description, original photos and a price before publishing. |
| Quarterly | Category texts (new models), broken-link check, remove sold-out models or mark them out of stock (do not delete the URLs). |
