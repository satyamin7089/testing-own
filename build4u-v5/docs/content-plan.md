# Content plan — SEO architecture, outlines and the 12-week calendar

## Approach

Research first, then structure, then writing. Five stages, each with a deliverable:

1. **Query research** — commercial, long-tail, vertical, local and brand clusters mapped to pages (see `keyword-map.md`).
2. **Technical foundation** — crawl, indexation, internal links, schema, performance budget.
3. **Page architecture** — one primary query per URL, one H1, one action.
4. **Content production** — outlines approved before drafts; two drafts published per month after the first eight.
5. **Measurement** — enquiries and assisted conversions, not rankings alone; reviewed monthly.

## Honest timeline

Technical fixes can move within weeks. Content-led visibility usually shows in **3–6 months** and compounds from **6–12**. Any promise of "page one in 15 days" is a reason to walk away.

## Eight article outlines (800–1200 words each)

Each outline names the parent service page and one further commercial or case-study page it must link to.

### 1. Why is my WordPress site slow? A diagnostic order that saves money
*Primary query:* why is my WordPress site slow · *Intent:* problem research · *~1,100 words* · *Parent:* Website4U · *Also links:* Custom Development

Sections: the five usual causes ranked by frequency · how to measure before changing hosting · what plugin count actually tells you · a 30-minute diagnostic you can run today · when to rebuild instead of patch.

### 2. How many plugins should a WordPress site have?
*Primary:* how many plugins should a WordPress site have · *~950* · *Parent:* Custom Development · *Links:* Website4U, article 1

Sections: plugin count is the wrong metric · what each plugin really costs per page · the three jobs most SME plugins do · replacing plugins with theme modules · a decision checklist before installing anything.

### 3. Payment gateway without WooCommerce: when it is the right call
*Primary:* payment gateway without WooCommerce · *~1,200* · *Parent:* Custom Development · *Links:* Pricing

Sections: what you actually need to take one payment · where WooCommerce earns its weight · direct Razorpay / PayU / Stripe / Cashfree integration · PCI scope in plain language · migration path if you outgrow it.

### 4. Connect website forms to your CRM automatically (without embedding a vendor form)
*Primary:* connect website forms to CRM automatically · *~1,000* · *Parent:* CRM & Integrations · *Links:* Website4U, WhatsApp4U

Sections: why embedded CRM forms lose conversions · a REST lead endpoint with attribution · queue and retry so an outage loses nothing · the field map that makes reporting work · testing it before launch.

### 5. Why SEO takes months: an honest timeline for Indian SMEs
*Primary:* why SEO takes time · *~1,100* · *Parent:* SEO4U · *Links:* Pricing, article 12

Sections: what happens in month one · the three-to-six month reality · why compounding beats spikes · what can move faster (and what cannot) · how to judge an SEO report.

### 6. Local SEO for manufacturers and exporters in Uttar Pradesh
*Primary:* local SEO for manufacturers · *~1,200* · *Parent:* SEO4U · *Links:* Work, Contact

Sections: why product catalogues rank badly · locality pages without doorway spam · consistent NAP across directories · Google Business Profile for B2B · measuring enquiries, not clicks.

### 7. WhatsApp Business API for small businesses: what setup really involves
*Primary:* WhatsApp Business API integration India · *~1,150* · *Parent:* WhatsApp4U · *Links:* CRM & Integrations, article 4

Sections: Business app vs Business Platform · verification and template approval · conversation pricing explained · automation that does not annoy people · where conversations live afterwards.

### 8. Email marketing for SMEs: consent, segments and sequences that do not spam
*Primary:* email marketing for SMEs · *~1,000* · *Parent:* Marketing4U · *Links:* CRM & Integrations, Privacy Policy

Sections: building a list you are allowed to email · SPF, DKIM and DMARC without the jargon · three sequences worth writing first · measuring replies, not just opens · CRM sync and the single customer view.

## 12-week calendar

| Week | Topic | Intent | Format | Words | Internal links |
|------|-------|--------|--------|-------|----------------|
| 1 | Why is my WordPress site slow? | Problem | Long guide | 1,100 | Website4U + plugin post |
| 2 | How many plugins should a WordPress site have? | Problem | Guide + checklist | 950 | Custom Development + week 1 |
| 3 | Payment gateway without WooCommerce | Commercial | Comparison | 1,200 | Custom Development + week 2 |
| 4 | Connect website forms to your CRM | Solution | Explainer + diagram | 1,000 | CRM & Integrations + week 3 |
| 5 | Why SEO takes months | Problem | Essay | 1,100 | SEO4U + week 1 |
| 6 | Local SEO for manufacturers | Local | Long guide | 1,200 | SEO4U + Work |
| 7 | WhatsApp Business API setup | Commercial | Explainer | 1,150 | WhatsApp4U + week 4 |
| 8 | Email marketing for SMEs | Commercial | Guide | 1,000 | Marketing4U + week 7 |
| 9 | Website development cost in India | Commercial | Breakdown | 1,100 | Pricing + Website4U |
| 10 | B2B lead generation website structure | Solution | Framework | 1,200 | Website4U + CRM page |
| 11 | Social media automation without bots | Solution | Guide | 950 | SMO4U + week 8 |
| 12 | SEO report: the five numbers that matter | Trust | Checklist | 900 | SEO4U + week 5 |

Two drafts are already in the importer (weeks 1, 4, 5) so the journal is never empty on launch. Every post is reviewed against the same three questions before publishing: does it answer the query in the first 100 words, does it link onward, and does it claim anything we cannot evidence?

## Copy inventory

Every page's copy lives in its template (headings, body, FAQs, tables) plus `inc/content.php` for repeated data sets: FAQ answers for 10 contexts, 10 problem statements, the comparison table, 5 SEO stages, 8 outlines and the calendar. Metas and titles live in `inc/seo.php`. Nothing is duplicated between the two.

## Meta lengths

All 15 primary titles are written to ≤60 characters and descriptions to ≤155 (verified in `docs/qa-report.md`). No description repeats the title verbatim.
