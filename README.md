# urlcv/url-cleaner

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Strip tracking parameters from any URL — UTM, `fbclid`, `gclid`, LinkedIn `trk`, Instagram `igshid`, and 40+ more — without breaking the link.

> **Live tool:** [urlcv.com/tools/url-cleaner](https://urlcv.com/tools/url-cleaner)
> This package powers the free URL Cleaner tool on **[URLCV](https://urlcv.com)** — the recruitment platform for agencies.

---

## What it removes

| Source | Parameters |
|---|---|
| UTM (universal) | `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `utm_id`, and variants |
| Google Ads / Analytics | `gclid`, `dclid`, `gbraid`, `wbraid`, `_ga`, `_gid`, `_gac` |
| Meta / Facebook | `fbclid`, `_fbp`, `_fbc`, `fb_source`, `fb_ref` |
| LinkedIn | `trk`, `li_fat_id`, `lipi` |
| Instagram | `igshid`, `igsh` |
| Microsoft / Bing | `msclkid` |
| Twitter / X | `twclid`, `ref_src`, `ref_url` |
| HubSpot | `_hsenc`, `_hsmi`, `hsa_*` |
| Mailchimp | `mc_cid`, `mc_eid` |
| Marketo | `mkt_tok` |
| Klaviyo | `_kx` |
| TikTok | `tt_medium`, `tt_content` |
| Pinterest | `epik` |
| ActiveCampaign | `vgo_ee` |
| Adobe Advertising | `ef_id`, `s_kwcid`, `s_cid` |

---

## Use cases

- Share job postings without exposing your sourcing channel
- Send candidates clean links without campaign metadata attached
- Post on LinkedIn or Twitter without tracking baggage
- Strip Instagram share tracking before forwarding a link

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore all free tools at **[urlcv.com/tools](https://urlcv.com/tools)**.

---

## License

MIT
