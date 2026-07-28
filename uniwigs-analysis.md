# UniWigs Analysis — What We Took & What We Avoided

Reference: [uniwigs.com](https://www.uniwigs.com/)

---

## What UniWigs does well (we adopted)

| Pattern | Our version |
|---------|-------------|
| Trust bar (shipping, returns, social proof) | Top trust strip with secure checkout + WhatsApp support |
| Category exploration tabs | Ready-made, Custom, Bundles, New Arrivals |
| Beginner guides / Help me choose | Lace wig guide + Custom order guide |
| Shop by lifestyle | Everyday Glam, Owambe, Office, Travel (Nigerian context) |
| Customer photos / real life | "See it on real women" with names + locations |
| Featured products + sale section | Seasonal sale card + product grid |
| Blog / news section | Phase 2 in our sitemap |
| Partner / referral programs | Phase 2 — not on homepage (less aggressive) |

---

## UniWigs flaws we deliberately avoided

### Look & UX flaws

| UniWigs problem | Our fix |
|-----------------|---------|
| Intrusive pop-up video on entry (2+ hours!) | No auto-play video or modal on load |
| "Welcome Back!" sign-in popup blocking browse | Browse freely; account optional at checkout |
| Fake flash sale countdown (`12:12:12:12`) | Honest seasonal sale — no fake urgency timers |
| Awkward copy ("customer show", strange phrasing) | Professional, natural English throughout |
| Cluttered homepage with too many competing sections | Clear visual hierarchy, soft spacing, curved layout |
| Vague, gushing reviews | Verified purchase badges + specific, believable quotes |
| Long tariff/policy text on homepage | Policies live on dedicated pages, linked in footer |
| Generic international look | Nigerian glam identity — Owambe, skin-tone lace guides |

### Trust & business flaws (from reviews)

| UniWigs complaint pattern | Our prevention |
|---------------------------|----------------|
| Product colour doesn't match photos | "Honest photos" promise + real customer gallery |
| Slow / no customer service response | WhatsApp-first human support, prominently shown |
| Order confusion (multiple email accounts) | Single account system via Shopify |
| Hidden fees / tariff surprises | "No hidden fees" in trust bar + clear checkout |
| Difficult returns | Dedicated Shipping & Returns page with conditions |
| BBB F-rating, unresolved complaints | Build trust early with verified reviews + clear policies |

### Security flaws to avoid at build time

| Risk | Our approach |
|------|--------------|
| Custom checkout storing card data | **Shopify Checkout only** — PCI compliant, we never touch cards |
| No HTTPS | Force HTTPS via Vercel + Shopify (automatic) |
| No cookie consent (GDPR) | Bottom cookie banner — dismissible, links to Privacy Policy |
| Weak password / account security | Shopify customer accounts (hashed passwords, 2FA available) |
| XSS / injection on custom forms | Use Shopify forms or validated backend; sanitize all inputs |
| Fake review injection | Judge.me or Shopify reviews — verified purchase only |
| Third-party script bloat | Minimal scripts; no unknown ad trackers |
| Email phishing confusion | One official domain, one business email, SSL on mail |
| WhatsApp scams | Official number in header/footer only; warn customers in FAQ |
| Admin panel exposure | Strong Shopify admin password + 2FA; limit staff accounts |

---

## Security checklist for launch

- [ ] HTTPS everywhere (no mixed content)
- [ ] Shopify Checkout for all payments
- [ ] Paystack/Stripe via Shopify apps (not custom card forms)
- [ ] Privacy Policy + Terms + Cookie Policy published
- [ ] Cookie consent banner (UK/EU visitors)
- [ ] Shopify admin 2FA enabled
- [ ] Business email on Google Workspace (not free Gmail for orders)
- [ ] WhatsApp Business verified number
- [ ] Product images hosted on Shopify CDN (not hotlinked)
- [ ] No customer data in WhatsApp screenshots / spreadsheets
- [ ] Order confirmation emails from official domain
- [ ] Regular Shopify + app updates
- [ ] reCAPTCHA on contact/booking forms (spam prevention)

---

## Summary

**Emulate:** smart merchandising, education, lifestyle shopping, social proof structure.

**Don't emulate:** dark patterns, fake urgency, pop-up overload, vague trust signals, poor support, photo inaccuracy.

**Our edge:** Nigerian identity, feminine soft design, honest commerce, WhatsApp human support, Shopify security backbone.
