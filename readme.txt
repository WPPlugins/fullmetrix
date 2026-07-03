=== Fullmetrix Reporting, Analytics & Marketing for WooCommerce ===
Contributors: fullmetrix
Tags: woocommerce, analytics, ecommerce, reporting, marketing
Requires at least: 6.2
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.6.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Boost your WooCommerce sales: track conversion, recover abandoned carts and grow revenue from one marketing analytics dashboard.

== Description ==

**Fullmetrix is the marketing analytics platform that helps WooCommerce store owners sell more, retain more, and grow faster.**

You are losing sales every single day. Visitors abandon their carts. First-time buyers never come back. Top-spending customers churn without warning. And you have no idea why — because your data is scattered across Google Analytics, spreadsheets, and ten different WooCommerce reports that nobody understands.

Fullmetrix fixes that. One dashboard. Every metric that actually matters. Built so you can take action today and see results this week.

[![Fullmetrix dashboard](https://ps.w.org/fullmetrix/assets/marketing-revenue.png)](https://fullmetrix.com)

= Stop guessing. Start growing. =

**Know exactly where your revenue comes from.** See which products drive your business, which customers spend the most, which countries convert best, and which campaigns actually pay for themselves. No more decisions based on gut feeling.

**Recover the sales you are losing right now.** Every abandoned cart is money walking out the door. Fullmetrix detects them in real time and helps you bring those shoppers back before they buy from a competitor.

**Turn one-time buyers into loyal customers.** Track customer lifetime value, see who is about to churn, and build the segments you need to talk to each group with the right message at the right time.

= Built for store owners who want to scale =

[![Cohort retention analysis](https://ps.w.org/fullmetrix/assets/marketing-cohorts.png)](https://fullmetrix.com)

**Cohort analysis that actually makes sense.** Stop wondering if your store is getting better. See month after month exactly how many customers come back, when they come back, and how much they spend. Spot what is working. Double down on it.

**Customer insights that drive decisions.** Who is your best customer? What did they buy first? What made them come back? Fullmetrix answers all of it without you having to write a single SQL query.

[![Customer analytics](https://ps.w.org/fullmetrix/assets/marketing-customers.png)](https://fullmetrix.com)

**Audience segmentation in one click.** Build powerful segments — VIP buyers, abandoned carts, sleeping customers, first-time visitors — and use them to launch campaigns that convert. Sync them straight to Meta Ads, Google Ads and TikTok Ads to slash your acquisition costs.

[![Audience segmentation](https://ps.w.org/fullmetrix/assets/marketing-segments.png)](https://fullmetrix.com)

= Every metric that matters, beautifully visualized =

[![Orders dashboard](https://ps.w.org/fullmetrix/assets/marketing-orders.png)](https://fullmetrix.com)

* **Revenue intelligence** — Net revenue, gross revenue, refunds, average order value, by day, by week, by month, by country, by customer type
* **Conversion tracking** — Where visitors come from, what they look at, what they add to cart, what they buy, what they abandon
* **Top sellers** — Your bestselling products, variations and categories ranked at a glance
* **Customer lifetime value** — Spot your VIPs, predict churn, increase repeat purchases
* **Cohort retention** — Track how each new customer cohort performs over time
* **Real-time visitor activity** — See what is happening on your store right now
* **Smart segments** — Build audiences for ads, email and SMS in seconds

[![Top sellers](https://ps.w.org/fullmetrix/assets/marketing-top-sellers.png)](https://fullmetrix.com)

= Why store owners switch to Fullmetrix =

* **One dashboard instead of ten tools** — Stop paying for 5 SaaS tools that do half the job
* **Numbers you can trust** — Built on your real WooCommerce data, not sampled estimates
* **Marketing-ready** — Every insight is built around the question "how do I sell more?"
* **No setup headaches** — Install the plugin, enter your code, and you are done
* **Made for WooCommerce** — Not a generic tool retrofitted to WooCommerce, built for it from day one

= Get started in 2 minutes =

1. Create your free account on [fullmetrix.com](https://fullmetrix.com)
2. Install this plugin and paste your connection code
3. Open your Fullmetrix dashboard and start growing

No credit card. No setup fee. Your store data, your decisions, your growth.

== Installation ==

1. In your WordPress dashboard, go to Plugins > Add New
2. Search for "Fullmetrix" and click Install
3. Activate the plugin
4. Go to WooCommerce > Fullmetrix
5. Enter your connection code from [fullmetrix.com](https://fullmetrix.com)
6. Your store data starts syncing automatically

== Frequently Asked Questions ==

= Is Fullmetrix free? =

Yes, you can get started for free at [fullmetrix.com](https://fullmetrix.com). No credit card required to create your account and connect your store.

= How long does setup take? =

Less than 2 minutes. Install the plugin, paste your connection code, and your store data starts flowing into your dashboard automatically.

= Will Fullmetrix slow down my store? =

No. All syncing happens silently in the background. Your customers will not notice anything and your site speed stays exactly the same.

= What kind of insights will I get? =

Revenue trends, conversion data, top-selling products, customer lifetime value, cohort retention, abandoned cart recovery, audience segments, and much more — everything you need to make smarter marketing decisions and grow your store.

= Can I use Fullmetrix to run ads? =

Yes. Build customer segments inside Fullmetrix and sync them directly to Meta Ads, Google Ads and TikTok Ads to lower your customer acquisition cost and reach the right audience.

= Does it work with WooCommerce Subscriptions? =

Yes. Subscription revenue and recurring customers are tracked automatically alongside your one-time orders.

= Is my data secure? =

Yes. Your data stays between your store and Fullmetrix and is never shared with third parties. All communications are encrypted and authenticated.

= Is it compatible with high-volume stores? =

Yes. Fullmetrix is built to handle stores from 10 orders a month to millions of orders, with no impact on your store performance.

== Screenshots ==

1. Dashboard overview with revenue, orders, top products and top categories
2. Detailed sales, orders, products and customers analytics
3. Revenue analytics with gross and net revenue breakdown
4. Revenue by country and customer type
5. Orders list with status, customer and value
6. Customers list with lifetime value and order history
7. Cohort analysis with retention curves
8. Custom segments builder for targeted audiences
9. Top sellers across products, variations and categories

== Changelog ==

= 1.6.2 =
* Added: customer WordPress role and roles are now included in customer sync payloads, enabling role-based segmentation
* Added: the tracking script now respects the tracker on/off toggle configured in the Fullmetrix dashboard

= 1.6.1 =
* Renamed: plugin title updated to comply with the WordPress.org plugin directory naming guidelines

= 1.6.0 =
* Fixed: stream truncation on long product catalogs caused by PHP ob_gzhandler; gzip is now delegated to the web server (Apache mod_deflate / nginx) like the PrestaShop connector already does

= 1.5.1 =
* Renamed: plugin title updated to reflect the full feature set

= 1.5.0 =
* Added: brand export from native product_brand taxonomy (WooCommerce 9.4+), Perfect Brands (pwb-brand) and YITH brands
* Added: fallback to _brand and pa_marque post meta, plus brand/marque product attributes
* Added: variations inherit the parent product brand

= 1.4.3 =
* Added: order line item defense — woocommerce_checkout_create_order_line_item hook forces gift line to qty=1 + total=0 even if the cart was tampered with before checkout

= 1.4.2 =
* Improved: Gift product line now displays at 0 EUR directly in the cart instead of full price plus a separate discount line

= 1.4.1 =
* Fixed: Gift coupons no longer set product_ids, so WooCommerce validation passes on an empty cart and the gift product is auto-added on apply
* Improved: only the flagged gift line receives the 100% discount, regardless of other items in the cart

= 1.4.0 =
* Fixed: Gift coupon now auto-adds the offered product to the cart on apply, instead of failing validation when the cart is empty
* Added: Anti-cheat for gift coupons — gift line is locked to quantity 1, only the flagged line receives the 100% discount, manually-added copies of the same product keep their full price
* Improved: Variation gift coupons store the variation ID directly so the correct variation is added to the cart

= 1.3.0 =
* Added: Native marketing consent checkbox on classic and Blocks checkout
* Added: Consent persisted as order meta `_fullmetrix_marketing_opt_in_consent` and forwarded to Fullmetrix
* Added: WC Blocks integration via Store API extension namespace `fullmetrix-checkout`
* Fixed: Signed plugin config endpoint used seconds instead of milliseconds for HMAC timestamp

= 1.2.1 =
* Added: Auto-add gift product to cart when a Fullmetrix gift coupon is applied
* Added: Coupon meta `_fullmetrix_gift_product` for marking gift coupons
* Improved: Only auto-added gift items are removed when the coupon is removed (manually-added items preserved)

= 1.1.0 =
* Added: Multi-language support (DE, ES, FR, IT, NL)
* Added: Permalink support for Fullmetrix dashboard URLs
* Added: External services documentation in readme
* Improved: SEO optimizations and admin UI polish
* Improved: Tracking and webhook reliability
* Improved: Plugin slug and text domain alignment
* Fixed: Removed unnecessary page auto-reload and verbose logs
* Fixed: PHP syntax error in API class
* Fixed: Summary cards padding

= 1.0.3 =
* Security: HMAC-SHA256 signed cart recovery URLs
* Improved: Cart recovery link validation

= 1.0.0 =
* Initial public release on WordPress.org
* Automatic sync of orders, customers, products, categories, coupons, and refunds
* High-performance streaming export with keyset pagination
* Incremental sync support for optimal performance
* Abandoned cart tracking
* HPOS (High-Performance Order Storage) fully compatible
* HMAC-SHA256 authenticated API communication
* WooCommerce Subscriptions support

== External services ==

This plugin connects your WooCommerce store to the Fullmetrix platform ([fullmetrix.com](https://fullmetrix.com)). It relies on the following external service:

= Fullmetrix API =

**What it is:** Fullmetrix is an e-commerce analytics platform that aggregates and analyzes your store data.

**What data is sent and when:**

* **On connection (one-time):** Your store URL, plugin version, WooCommerce version, currency, timezone, and locale are sent to `https://fullmetrix.com/api/plugin/register` when you enter your connection code and click "Connect".
* **On page load (frontend):** The plugin loads a JavaScript tracker (`t.js`) from `https://fullmetrix.com/t.js` on all public pages. This script collects anonymous visitor browsing data (page views, cart activity) and sends it to `https://fullmetrix.com/api/webhooks/events`.
* **On configuration check:** The plugin periodically fetches its remote configuration from `https://fullmetrix.com/api/plugin/config` (cached for 5 minutes).
* **On data sync (triggered from Fullmetrix dashboard):** Orders, customers, products, categories, coupons, refunds, and subscription data are exported to Fullmetrix when a sync is initiated.
* **On real-time changes:** When orders, customers, products, or coupons are created or updated in WooCommerce, a webhook notification is sent to `https://fullmetrix.com/api/webhooks/ecommerce`.

All communications use HTTPS and are authenticated with HMAC-SHA256 signatures. No data is sent to any third party other than the Fullmetrix service.

* [Fullmetrix Terms of Service](https://fullmetrix.com/terms)
* [Fullmetrix Privacy Policy](https://fullmetrix.com/privacy)

== Privacy Policy ==

This plugin connects your WooCommerce store to the Fullmetrix service ([fullmetrix.com](https://fullmetrix.com)). See the "External services" section above for full details on data transmission. See the [Fullmetrix Privacy Policy](https://fullmetrix.com/privacy) for more details.

== Upgrade Notice ==

= 1.3.0 =
Adds a native marketing consent checkbox on the WooCommerce checkout (classic and Blocks).

= 1.1.0 =
Adds multi-language support, permalink support, and several reliability improvements.

= 1.0.3 =
Security improvement: cart recovery URLs are now signed with HMAC-SHA256.

= 1.0.0 =
Initial public release on WordPress.org.
