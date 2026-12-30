# Brandiplay Scratch Card Coupons for WordPress

Digital scratch cards with your logo, prizes and coupon codes. You set the odds, visitors scratch and win. Free, GPL, with a Gutenberg block and a shortcode.

![Brandiplay scratch cards](docs/banner-1544x500.png)

**[Try it in your browser](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fbrandiplay.com%2Fwordpress-demo.json)** (opens a temporary WordPress site, nothing to install) · **[Download the plugin](https://github.com/Sebastianam/brandiplay-scratch-card-coupons/releases/latest/download/brandiplay-scratch-card-coupons.zip)** · [Plugin page](https://brandiplay.com/wordpress) · [Deutsch](https://brandiplay.com/de/wordpress)

## What you get

- As many scratch cards as you like, for as many players as you like
- Up to 12 prizes per card, each with its own chance and coupon code
- Your logo, colours, headline and a button to your shop
- 30 pictures in five sets: bakery, gifts, flowers, Valentine's Day and Easter
- A limit per visitor: one card, one a day, one a week or no limit
- Results: cards played and how often each prize was given
- Card texts in English, German, French, Spanish, Dutch, Norwegian and Swedish
- WooCommerce: your newest coupons are suggested while you type a code
- Works with the keyboard, on phones and with reduced motion

| Setting up a card | What visitors see |
| --- | --- |
| <img src="docs/screenshot-1.png" alt="Card editor with prizes, odds, colours and a live preview" width="560"> | <img src="docs/screenshot-2.png" alt="A scratched card that shows a prize and a coupon code" width="220"> |

## Install

1. [Download the ZIP](https://github.com/Sebastianam/brandiplay-scratch-card-coupons/releases/latest/download/brandiplay-scratch-card-coupons.zip).
2. In WordPress, open **Plugins → Add New Plugin → Upload Plugin** and choose the ZIP.
3. Activate it, open **Scratch cards** in the menu and add a card.
4. Add the **Scratch card** block to a page, or paste the shortcode: `[scratch_card id="12"]`

Needs WordPress 6.3 and PHP 7.4 or newer.

## How it works

**Prizes are drawn on your server.** Prizes and codes are not in the page source, so nobody can read them before scratching. The prize is requested when a visitor starts scratching, so pages can be cached.

**The chances are percentages.** With 10% for a free gift and 60% for a discount, the other 30% of the cards have no prize. Let the chances add up to 100 if every card should win.

**One cookie per card, no personal data.** The cookie remembers the prize. A visitor who deletes cookies can play again, so limit the use of the coupon itself in your shop.

**No outside servers.** Scratch cards run entirely on your own site. Only the optional `[brandiplay_game]` shortcode loads something from brandiplay.com.

## More games

Want a catching, tapping or memory game with your logo? Make one at [brandiplay.com](https://brandiplay.com/make), play it for free, and pay once to publish it: $49 for 12 months online, no subscription. Show it in WordPress with `[brandiplay_game]`.

## Licence and contact

GPL-2.0-or-later. Published by ORIGX Limited. Questions: [contact form](https://brandiplay.com/contact).
