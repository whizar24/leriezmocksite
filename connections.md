# Website Connections & Infrastructure Checklist

Everything the site needs to plug into — grouped by category.

---

## 1. Core platform (the website itself)

| Service | Purpose | Recommendation |
|---------|---------|----------------|
| **Ecommerce platform** | Products, cart, checkout, admin | **Shopify** (best for her needs) |
| **Custom storefront** | Branded homepage, shop-by-look, custom pages | **Next.js** on Vercel, connected to Shopify |
| **Domain registrar** | Buy `.com` domain | Namecheap, Google Domains, or Cloudflare |
| **Hosting** | Serve the website | Vercel (frontend) + Shopify (store backend) |
| **SSL certificate** | HTTPS security | Included free with Vercel & Shopify |

**Note:** She does **not** need a separate database if using Shopify — Shopify handles products, orders, customers, and inventory internally.

---

## 2. Payment gateways

She wants: card payments, bank transfer, international buyers (UK, USA, Europe, Africa).

| Gateway | Regions | Notes |
|---------|---------|-------|
| **Shopify Payments** | UK, USA, most of Europe | Built-in if Shopify store is in supported country |
| **Stripe** | Global | Strong fallback; supports cards, Apple Pay, Google Pay |
| **PayPal** | Global | Many international customers expect it |
| **Paystack** | Nigeria, Ghana, South Africa, Kenya | Best for African card & bank payments |
| **Flutterwave** | Nigeria + pan-African | Cards, bank transfer, mobile money |
| **Manual bank transfer** | All regions | Customer pays via bank; order marked pending until confirmed |

**Setup needed:**
- Business bank account(s) for each region she sells in
- KYC documents for each payment provider (ID, business registration, bank details)
- Decide primary currency (GBP, USD, NGN) — Shopify supports multi-currency

---

## 3. Shipping & fulfilment

| Service | Purpose | Recommendation |
|---------|---------|----------------|
| **Shopify Shipping** | Rate calculation, labels | Built-in for supported regions |
| **Royal Mail / DPD** | UK domestic & international | If based in UK |
| **DHL / FedEx / UPS** | International (USA, Europe, Africa) | For tracked premium delivery |
| **Shippo or Easyship** | Compare carriers, print labels | Optional aggregator |
| **Local courier** | Nigeria / Africa last-mile | GIG, Kwik, etc. if shipping within Nigeria |

**Setup needed:**
- Shipping zones: UK, USA, Europe, Africa (with per-zone rates or flat fees)
- Packaging materials and weight/dimensions per product
- Customs info for international (HS codes, declared value)

---

## 4. Communication & support

| Service | Purpose | Recommendation |
|---------|---------|----------------|
| **WhatsApp Business** | Customer enquiries, order help, custom wig quotes | **Required** — she wants this |
| **WhatsApp Business API** | Click-to-chat button, automated replies | Meta Business Suite (free tier) or Twilio |
| **Business email** | Orders, contact form, professional replies | Google Workspace or Zoho Mail |
| **Contact form** | Website enquiries | Shopify form, Formspree, or custom |
| **Instagram** | Social proof, shop-by-look content | Link in header/footer; optional Instagram feed embed |

**Setup needed:**
- WhatsApp Business number (separate from personal if possible)
- Business email: `hello@brandname.com`
- Pre-written reply templates for common questions

---

## 5. Booking & appointments

| Service | Purpose | Recommendation |
|---------|---------|----------------|
| **Shopify booking app** | Install appointments | **Sesami**, **Appointo**, or **Calendly embed** |
| **Calendly** | Simple booking with deposit | Free tier available; embed on `/book` page |
| **Google Calendar** | Sync appointments | Connect to booking app |

**Setup needed:**
- Service list (install, consultation, maintenance)
- Available hours and walk-in policy
- Deposit amount and cancellation rules
- Reminder emails/SMS (optional)

---

## 6. Marketing & growth

| Service | Purpose | When |
|---------|---------|------|
| **Google Analytics 4** | Track visitors, sales, traffic sources | Launch |
| **Meta Pixel** | Instagram/Facebook ad tracking | Launch (if running ads) |
| **Google Search Console** | SEO, indexing | Launch |
| **Smile.io or LoyaltyLion** | Membership, points, referrals, unique member IDs | Launch |
| **Klaviyo or Mailchimp** | Email marketing, abandoned cart | Phase 2 (she said newsletter maybe later) |
| **Judge.me or Loox** | Product reviews on site | Launch (she wants reviews) |
| **Instagram Shopping** | Tag products in posts | After shop is live |

### Membership & rewards (new)

| Feature | How it works | Tool |
|---------|--------------|------|
| **Unique member number** | Auto-generated on signup, e.g. `GLAM-10847` | Smile.io / LoyaltyLion / custom Shopify metafield |
| **Points on purchase** | e.g. 1 point per £1 spent | Loyalty app (syncs with Shopify orders) |
| **Referral points** | Friend uses code → both earn points on first order | Smile.io Referrals or ReferralCandy |
| **Member dashboard** | Points balance, tier, referral link | Loyalty app customer portal |
| **Redeem points** | Discount codes at checkout | Built into loyalty app |

**Recommended:** **Smile.io** (Shopify-native, free tier available) or **LoyaltyLion** (more advanced tiers).

**Security notes:**
- Points calculated server-side only — never trust browser/client
- Referral credit only after friend's order is paid & not refunded
- Member IDs tied to verified email accounts
- Rate-limit referral signups to prevent abuse

### Hero blog rail (new)

| Feature | How it works | Tool |
|---------|--------------|------|
| **Pinned posts** | Tag posts `pinned` in Shopify blog | Shopify Blog + Storefront API |
| **Latest posts** | Fetch 3–4 most recent | Shopify Blog API or Next.js fetch |
| **Hero sidebar** | ~20% width rail beside hero | Custom Next.js component |

No extra service needed — pulls from Shopify's built-in blog.

---

## 7. Content & media

| Service | Purpose | Notes |
|---------|---------|-------|
| **Cloudinary or Shopify Files** | Host product & model photos | Shopify includes image hosting |
| **Canva** | Promo banners, social graphics | Optional |
| **Unsplash / own photos** | Placeholder vs real product shots | She has product + model photos |

**No separate CMS needed** if using Shopify — product descriptions, pages, and blog live in Shopify admin.

---

## 8. Legal & compliance

| Item | Purpose |
|------|---------|
| **Privacy Policy** | GDPR (EU/UK), data collection |
| **Terms of Service** | Order terms, liability |
| **Shipping & Returns Policy** | She said "with conditions" — must be written |
| **Cookie consent banner** | Required for UK/EU visitors |
| **Business registration** | May be required for payment gateways |

---

## 9. Accounts to create (master checklist)

### Must have at launch
- [ ] Shopify store account
- [ ] Domain name
- [ ] Vercel account (if custom frontend)
- [ ] Payment gateway(s): Shopify Payments and/or Stripe, Paystack/Flutterwave for Africa
- [ ] Business bank account
- [ ] WhatsApp Business
- [ ] Business email (`hello@domain.com`)
- [ ] Google Analytics
- [ ] Review app (Judge.me)
- [ ] Booking tool (Calendly or Shopify app)
- [ ] Shipping carrier account(s)

### Nice to have / phase 2
- [ ] Klaviyo / Mailchimp (newsletter)
- [ ] Instagram Shopping
- [ ] Meta Pixel (ads)
- [ ] Trustpilot (external reviews)

---

## 10. What she does NOT need separately

| Often assumed | Reality with Shopify |
|---------------|----------------------|
| Separate database (MySQL, PostgreSQL) | Shopify stores products, orders, customers |
| Custom backend / API server | Shopify Admin API handles it |
| Inventory system | Built into Shopify |
| Cart & checkout code | Shopify Checkout |
| User accounts | Shopify Customer accounts |
| Promo codes | Built into Shopify |
| Admin dashboard | Shopify Admin panel |

---

## 11. Recommended stack summary

```
┌─────────────────────────────────────────────────────────┐
│  CUSTOM FRONTEND (Next.js on Vercel)                    │
│  Homepage · Shop by Look · About · Booking · Blog       │
└──────────────────────┬──────────────────────────────────┘
                       │ Shopify Storefront API
┌──────────────────────▼──────────────────────────────────┐
│  SHOPIFY (backend)                                      │
│  Products · Cart · Checkout · Orders · Admin · Reviews  │
└──┬────────┬──────────┬──────────┬──────────┬────────────┘
   │        │          │          │          │
   ▼        ▼          ▼          ▼          ▼
 Stripe  Paystack  WhatsApp  Calendly  DHL/Royal Mail
 PayPal  Flutterwave Business           Shipping
```

---

## 12. Estimated monthly running costs (rough)

| Service | Cost |
|---------|------|
| Shopify Basic | ~$39/month |
| Domain | ~$12/year |
| Vercel (hobby) | Free |
| Calendly | Free–$12/month |
| Judge.me reviews | Free tier available |
| Google Workspace email | ~$6/month |
| **Total (launch)** | **~$50–60/month** |

Payment gateway fees are per transaction (typically 2–3% + fixed fee).

---

## 13. Still needed from her before setup

1. **Brand name** (for domain + logo placeholder)
2. **Business country** (determines which payment gateways are available)
3. **Bank account details** for each payment provider
4. **Walk-in address** for booking + contact page
5. **Shipping rates** per region (or we propose defaults)
6. **Return policy conditions** in writing
7. **WhatsApp Business number**
8. **Instagram handle**
