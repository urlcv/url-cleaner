{{--
  URL Cleaner — fully client-side Alpine.js tool.
  Strips tracking parameters from URLs without a server round-trip.
--}}
<div x-data="urlCleaner()" class="space-y-6">

    {{-- Input --}}
    <div>
        <label for="url-input" class="block text-sm font-medium text-gray-700 mb-2">
            Paste your URL
        </label>
        <div class="flex gap-2">
            <input
                id="url-input"
                type="url"
                x-model="input"
                @input="clean()"
                @paste="$nextTick(() => clean())"
                placeholder="https://www.linkedin.com/jobs/view/123?trk=abc&li_fat_id=xyz"
                class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                autocomplete="off"
                spellcheck="false"
            />
            <button
                @click="input = ''; cleaned = ''; removed = []; error = ''"
                x-show="input.length > 0"
                class="flex-shrink-0 px-3 py-2 text-sm text-gray-500 hover:text-gray-700 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition-colors"
                title="Clear"
            >
                Clear
            </button>
        </div>
    </div>

    {{-- Error --}}
    <template x-if="error">
        <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" x-text="error"></div>
    </template>

    {{-- Result — tracking found --}}
    <template x-if="cleaned && removed.length > 0">
        <div class="space-y-4">

            {{-- Cleaned URL --}}
            <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-700">Cleaned URL</span>
                    <button
                        @click="copyUrl()"
                        class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-md border transition-colors"
                        :class="copied ? 'bg-green-50 border-green-300 text-green-700' : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50'"
                    >
                        <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                    </button>
                </div>
                <p class="text-sm font-mono text-gray-900 break-all leading-relaxed" x-text="cleaned"></p>
            </div>

            {{-- Removed params --}}
            <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-700">Removed tracking</span>
                    <span class="text-xs font-medium px-2 py-0.5 bg-red-100 text-red-700 rounded-full" x-text="removed.length + ' parameter' + (removed.length === 1 ? '' : 's')"></span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="item in removed" :key="item.param">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border"
                            :class="sourceColor(item.source)">
                            <span x-text="item.param"></span>
                            <span class="opacity-60" x-text="'· ' + item.source"></span>
                        </span>
                    </template>
                </div>
            </div>

        </div>
    </template>

    {{-- Result — already clean --}}
    <template x-if="cleaned && removed.length === 0">
        <div class="rounded-xl bg-green-50 border border-green-200 p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-green-800">Already clean</p>
                <p class="text-sm text-green-700 mt-0.5">No tracking parameters found in this URL.</p>
            </div>
        </div>
    </template>

    {{-- Empty state --}}
    <template x-if="!input && !cleaned">
        <div class="text-center py-8 text-gray-400 text-sm">
            Paste a URL above to remove tracking parameters instantly.
        </div>
    </template>

    {{-- Info callout --}}
    <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800">
        <span class="font-semibold">What gets removed?</span>
        UTM analytics tags, Facebook <code class="font-mono text-xs bg-blue-100 px-1 rounded">fbclid</code>,
        Google <code class="font-mono text-xs bg-blue-100 px-1 rounded">gclid</code>,
        LinkedIn <code class="font-mono text-xs bg-blue-100 px-1 rounded">trk</code>,
        Instagram <code class="font-mono text-xs bg-blue-100 px-1 rounded">igshid</code>,
        and 40+ other tracking parameters — without breaking the link.
    </div>

</div>

@push('scripts')
<script>
function urlCleaner() {
    return {
        input:   '',
        cleaned: '',
        removed: [],
        error:   '',
        copied:  false,

        // Map param name → source label
        PARAMS: {
            // UTM (universal)
            utm_source:            'UTM',
            utm_medium:            'UTM',
            utm_campaign:          'UTM',
            utm_term:              'UTM',
            utm_content:           'UTM',
            utm_id:                'UTM',
            utm_source_platform:   'UTM',
            utm_creative_format:   'UTM',
            utm_marketing_tactic:  'UTM',
            // Google
            gclid:   'Google Ads',
            gclsrc:  'Google Ads',
            dclid:   'Google Ads',
            gbraid:  'Google Ads',
            wbraid:  'Google Ads',
            _ga:     'Google Analytics',
            _gid:    'Google Analytics',
            _gac:    'Google Analytics',
            // Meta / Facebook
            fbclid:          'Meta',
            fb_action_ids:   'Meta',
            fb_action_types: 'Meta',
            fb_source:       'Meta',
            fb_ref:          'Meta',
            _fbp:            'Meta',
            _fbc:            'Meta',
            // LinkedIn
            trk:       'LinkedIn',
            li_fat_id: 'LinkedIn',
            lipi:      'LinkedIn',
            // Instagram
            igshid: 'Instagram',
            igsh:   'Instagram',
            // TikTok
            tt_medium:  'TikTok',
            tt_content: 'TikTok',
            // Twitter / X
            twclid:  'Twitter/X',
            ref_src: 'Twitter/X',
            ref_url: 'Twitter/X',
            // Microsoft / Bing
            msclkid: 'Bing Ads',
            // Yahoo
            yclid: 'Yahoo Ads',
            // HubSpot
            _hsenc:       'HubSpot',
            _hsmi:        'HubSpot',
            hsctaTracking:'HubSpot',
            hsa_acc:      'HubSpot',
            hsa_cam:      'HubSpot',
            hsa_grp:      'HubSpot',
            hsa_ad:       'HubSpot',
            hsa_src:      'HubSpot',
            hsa_tgt:      'HubSpot',
            hsa_kw:       'HubSpot',
            hsa_mt:       'HubSpot',
            hsa_net:      'HubSpot',
            hsa_ver:      'HubSpot',
            // Marketo
            mkt_tok: 'Marketo',
            // Adobe / Omniture
            s_cid:   'Adobe',
            s_kwcid: 'Adobe',
            // Pinterest
            epik: 'Pinterest',
            // Mailchimp
            mc_cid: 'Mailchimp',
            mc_eid: 'Mailchimp',
            // Drip
            __s: 'Drip',
            // Klaviyo
            _kx: 'Klaviyo',
            // ActiveCampaign
            vgo_ee: 'ActiveCampaign',
            // ConvertKit
            ck_subscriber_id: 'ConvertKit',
            // Other ad platforms
            zanpid:  'Zanox',
            ef_id:   'Adobe Advertising',
            pcrid:   'Google Ads',
            mkwid:   'Marin',
            mkcid:   'Marin',
        },

        SOURCE_COLORS: {
            'UTM':              'bg-purple-50 border-purple-200 text-purple-800',
            'Google Ads':       'bg-blue-50 border-blue-200 text-blue-800',
            'Google Analytics': 'bg-blue-50 border-blue-200 text-blue-800',
            'Meta':             'bg-indigo-50 border-indigo-200 text-indigo-800',
            'LinkedIn':         'bg-sky-50 border-sky-200 text-sky-800',
            'Instagram':        'bg-pink-50 border-pink-200 text-pink-800',
            'TikTok':           'bg-gray-50 border-gray-200 text-gray-700',
            'Twitter/X':        'bg-gray-50 border-gray-200 text-gray-700',
            'Bing Ads':         'bg-teal-50 border-teal-200 text-teal-800',
            'Yahoo Ads':        'bg-violet-50 border-violet-200 text-violet-800',
            'HubSpot':          'bg-orange-50 border-orange-200 text-orange-800',
            'Marketo':          'bg-red-50 border-red-200 text-red-800',
            'Mailchimp':        'bg-yellow-50 border-yellow-200 text-yellow-800',
        },

        sourceColor(source) {
            return this.SOURCE_COLORS[source] ?? 'bg-gray-50 border-gray-200 text-gray-700';
        },

        clean() {
            this.error   = '';
            this.cleaned = '';
            this.removed = [];

            const raw = this.input.trim();
            if (!raw) return;

            let url;
            try {
                url = new URL(raw);
            } catch {
                // Don't show error while they're still typing
                if (raw.includes('.') && (raw.startsWith('http://') || raw.startsWith('https://'))) {
                    this.error = 'Could not parse this URL — check it is complete and valid.';
                }
                return;
            }

            const params  = new URLSearchParams(url.search);
            const toRemove = [];

            for (const [key] of params) {
                const lower = key.toLowerCase();
                if (lower.startsWith('utm_') || lower in this.PARAMS) {
                    const source = lower.startsWith('utm_')
                        ? 'UTM'
                        : (this.PARAMS[lower] ?? 'Tracking');
                    toRemove.push({ param: key, source });
                }
            }

            for (const item of toRemove) {
                params.delete(item.param);
                this.removed.push(item);
            }

            // Rebuild — drop trailing ? if no params remain
            url.search = params.toString();
            this.cleaned = url.toString();
        },

        copyUrl() {
            navigator.clipboard.writeText(this.cleaned).then(() => {
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            });
        },
    };
}
</script>
@endpush
