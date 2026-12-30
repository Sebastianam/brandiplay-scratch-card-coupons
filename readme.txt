=== Brandiplay Scratch Card Coupons ===
Contributors: brandiplay
Tags: scratch card, coupon, gamification, woocommerce, promotion
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Digital scratch cards with your logo, prizes and coupon codes. You set the odds, visitors scratch and win.

== Description ==

Give visitors a reason to stay, come back and buy. They scratch a card in your colours with a finger or the mouse and find a prize and a coupon code.

**What you get**

* As many scratch cards as you like, for as many players as you like
* Up to 12 prizes per card, each with its own chance and coupon code
* Your logo, colours, headline and a button to your shop
* 30 pictures in five sets: bakery, gifts, flowers, Valentine's Day and Easter
* A limit per visitor: one card, one a day, one a week or no limit
* Results: cards played and how often each prize was given
* Card texts in English, German, French, Spanish, Dutch, Norwegian and Swedish
* A block, a shortcode and a live preview while you edit
* Works with the keyboard, on phones and with reduced motion

**Made for real promotions**

The prize is drawn on your server. Prizes and codes are not in the page source, so nobody can read them before scratching.

**Works with WooCommerce coupons**

Type the code of any coupon you have created. If WooCommerce is active, your newest coupons are suggested while you type.

**More games**

You can also show games made on [brandiplay.com](https://brandiplay.com/wordpress), such as catching, tapping and finding pairs, with the `[brandiplay_game]` shortcode. Publishing one of those games is a paid service. The scratch cards in this plugin do not need it.

== Installation ==

1. Install and activate the plugin.
2. Open "Scratch cards" in the menu and add a card.
3. Enter your prizes and their chances, choose your logo and colours, and publish.
4. Add the "Scratch card" block to any page and choose your card, or paste the shortcode, for example `[scratch_card id="12"]`.

== Frequently Asked Questions ==

= How do the chances work? =

They are percentages. With 10% for a free gift and 60% for a discount, the other 30% of the cards have no prize. If you want every card to win, let the chances add up to 100.

= Can someone play again to get a better prize? =

By default each visitor gets one card, and opening the page again shows the same prize. The plugin remembers this with a cookie, so a visitor who deletes cookies or uses another device can play again. Limit the use of the coupon itself in your shop.

= Does it work with caching plugins? =

The prize is requested separately when a visitor starts scratching, so pages can be cached.

= Which cookies does it set? =

One cookie per scratch card, named `bpsc_` and the number of the card, set when a visitor starts scratching. It holds the prize that was drawn and lasts a day, a week or a year, depending on your limit. With "No limit" no cookie is set. No personal data is stored or sent anywhere.

= Does it collect email addresses? =

No. Visitors can play straight away.

= What happens to my cards if I delete the plugin? =

They are removed together with their results. Deactivating the plugin keeps them.

== External services ==

Scratch cards run entirely on your own site and contact no other server.

If you add the `[brandiplay_game]` shortcode to a page, that page shows a game from brandiplay.com in a frame. The visitor's browser then loads the game from brandiplay.com, which receives the visitor's IP address, browser type and the address of your site, and counts plays, wins and button clicks. Nothing is loaded from brandiplay.com unless you use this shortcode.

The service is provided by ORIGX Limited: [terms of service](https://brandiplay.com/terms), [privacy policy](https://brandiplay.com/privacy).

== Screenshots ==

1. Prizes, odds and look, with a live preview.
2. A card after scratching.

== Changelog ==

= 1.0.1 =
* Updated the note about Brandiplay games in the settings.

= 1.0.0 =
* First release.
