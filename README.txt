ASCENDANCY NETWORKS — REPUBLIC UPLINK V13
Garry's Mod loading screen — GitHub Pages / keyless Steam profiles

INSTALL OR UPDATE
1. Extract the ZIP. Upload the contents of ascncwrp_load-main/ to your existing
   GitHub Pages publishing folder. Keep the music/ folder and logo beside
   index.html. If updating V12, only index.html needs replacement.
   Old profile.php and static-hosting/worker.mjs can be deleted; they are unused.
2. Keep your existing GitHub Pages URL. In garrysmod/cfg/autoexec.cfg, set
   sv_loadingurl to the actual URL with ?steamid=%s (or &steamid=%s if the URL
   already has a query string). See autoexec-example.cfg.
3. Commit and wait for GitHub Pages to publish, then reconnect to GMod.
   Do not include ?demo=1 in your real loading URL.

KEYLESS STEAM PROFILES
The page obtains the connecting SteamID64 from GameDetails or the loading URL.
It requests the public Steam Community XML profile through https://proxy.cors.dev/.
No Steam Web API key, PHP, Cloudflare Worker or new hosting account is needed.
The page only displays the name and avatar, never the ID. The proxy receives
the SteamID64 and may process or log it; the GitHub Pages URL may also be logged.
No cookies or API keys are sent by the lookup. The page does not persist IDs.
Inform players of this third-party lookup in your server privacy notice.
Disable the lookup by setting STEAM_PROFILE_CONFIG.enabled=false in index.html.
Revoke any previously shared API key; this version does not use it.

LIMITATIONS
Valve marks Community XML deprecated, and the public proxy can be unavailable,
rate-limited, or blocked. No live profile retrieval is guaranteed. If the
profile cannot be parsed or the request fails within nine seconds, the page
shows Republic Trooper with the local helmet avatar. A missing/failed avatar
uses the same fallback while keeping the retrieved display name.
Steam's docs: https://partner.steamgames.com/documentation/community_data
Proxy docs: https://cors.dev/docs/

PREVIEW AND TEST
Use ?demo=1 for a simulated loading session (no lookup unless a valid ID is
also supplied). To test the live lookup, open your published page with
?steamid=YOUR_OWN_STEAMID64 (replace with your actual SteamID64). Join GMod to
verify GameDetails and the loading URL. A proxy failure is not an API key issue.

OTHER FEATURES
All V12 rules, layout, transparent animated logo, background, loading progress,
and seven OGG tracks are retained. Default volume is 25% of the in-game music
setting when supplied. Music plays automatically where autoplay is allowed; player controls have been removed. If autoplay is blocked, music may not play.
Edit MUSIC_CONFIG and CONFIG in index.html to customize. Use music you have
permission to distribute publicly. File progress is not overall game startup.
Official GMod docs: https://wiki.facepunch.com/gmod/Loading_URL

TEST STATUS
V13 ZIP, JavaScript and simulated music playback checks are local only. V12 profile logic is unchanged.
Live Steam/proxy network requests and actual GMod behavior are not verified.
