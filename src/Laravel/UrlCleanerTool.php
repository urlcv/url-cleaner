<?php

declare(strict_types=1);

namespace URLCV\UrlCleaner\Laravel;

use App\Tools\Contracts\ToolInterface;

class UrlCleanerTool implements ToolInterface
{
    public function slug(): string
    {
        return 'url-cleaner';
    }

    public function name(): string
    {
        return 'URL Cleaner';
    }

    public function summary(): string
    {
        return 'Remove tracking parameters from any URL — UTM, fbclid, gclid, LinkedIn, Instagram and more.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## URL Cleaner

Paste any URL and instantly strip all tracking parameters — without breaking the link.

Removes tracking added by:

- **Google Analytics & Ads** — `utm_*`, `gclid`, `dclid`, `gbraid`, `wbraid`, `_ga`
- **Meta / Facebook** — `fbclid`, `_fbp`, `fb_source`
- **LinkedIn** — `trk`, `li_fat_id`, `lipi`
- **Instagram** — `igshid`, `igsh`
- **Microsoft / Bing Ads** — `msclkid`
- **Twitter / X** — `twclid`
- **HubSpot** — `_hsenc`, `_hsmi`, `hsa_*`
- **Mailchimp** — `mc_cid`, `mc_eid`
- **Marketo** — `mkt_tok`
- **Klaviyo** — `_kx`
- **TikTok** — `tt_medium`, `tt_content`
- **Pinterest** — `epik`
- And many more...

The cleaned URL works exactly the same — it just doesn't tell the recipient which campaign, platform, or person sent you there.

### Use cases
- Share job postings without leaking your sourcing channel
- Send candidates clean links without campaign metadata
- Post on LinkedIn or Twitter without the tracking baggage
MD;
    }

    public function categories(): array
    {
        return ['productivity'];
    }

    public function tags(): array
    {
        return ['url', 'privacy', 'tracking', 'links'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'url-cleaner::url-cleaner';
    }

    public function rateLimitPerMinute(): int
    {
        return 60;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 20;
    }
}
