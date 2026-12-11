ASCENDANCY NETWORKS — REPUBLIC UPLINK
Animated Garry's Mod loading screen

INSTALL
1. Extract this ZIP. Upload index.html AND the music/ folder (keeping their relative paths) to a
   public static web host, for example
   https://your-domain.example/loading/index.html (replace with your real URL).
   The image, styles, and JavaScript are embedded; the seven OGG files are separate.
2. In your GMod server's garrysmod/cfg/autoexec.cfg, add or replace:
   sv_loadingurl "https://your-domain.example/loading/index.html"
3. Restart the server or run the same command in its server console. Join to test.
   The page must be accessible by connecting clients; a game server directory
   alone is not a web host. Keep FastDL settings separate.

PREVIEW
Open index.html locally in a browser for a clearly labeled simulated session.
To preview a hosted copy append ?demo=1. Do not include this in sv_loadingurl.
Real GMod callbacks automatically stop the preview simulation.

CUSTOMIZE
Open index.html in a plain-text editor. Search for EDITABLE SETTINGS near the
bottom of the file. CONFIG contains the brand, operation name, rain toggle and
rotating tips. The HTML above it contains headings and interface labels. The
background is the original supplied image embedded as a JPEG data URL.
The page streams the included local OGG files. There are no third-party requests,
analytics, or external dependencies.
The emblem is Republic-inspired; the branding is editable.

PROGRESS
The loading bar represents file synchronization, not overall game startup.
It displays an indeterminate animation until both file counts are received.
GameDetails, SetFilesTotal, SetFilesNeeded, DownloadingFile and SetStatusChanged
are implemented as global functions. No Steam ID is displayed or stored.

TESTING
Tested with desktop Chromium, simulated callbacks, several screen resolutions,
and animated rain frame changes. Not tested inside an actual GMod client.
Official setup/callback documentation: https://wiki.facepunch.com/gmod/Loading_URL

UPDATE: Original supplied Republic SVG embedded in index.html. Lower 16% of viewport (minimum 120px on normal displays, 96px on shorter displays, 76px on very short displays) reserved for native GMod loading UI. Actual engine overlay placement must be checked in game.

V3: Explicit top/left/right/bottom offsets for GMod browser compatibility.
Larger logo, headings, deployment manifest and progress panel. Main UI spans
92% of viewport width. Bottom 13% (105px for displays 780px high or less;
76px for 550px high or less) remains clear for engine loading UI.
Re-test in the actual GMod client after replacing the hosted file.

V4: REPUBLIC SOUNDTRACK
Seven original uploaded OGG files are included without re-encoding. The player
shuffles each cycle, advances automatically, and avoids repeating the last
track immediately. Only the selected track is loaded at a time. The header
has Play/Pause, Next, and Mute controls. Autoplay is attempted; browsers that
block it require clicking Play (actual GMod client behavior may vary).
Default volume is 25% of the player's GMod music-volume setting, when the
GameDetails callback provides it. Zero in-game music volume remains silent.
In browser preview the default is 25%. Edit MUSIC_CONFIG in index.html to
change volume, disable music, change track order, or turn shuffle off.

HOSTING: Keep music/ beside index.html, not in the GMod game server folder.
Serve OGG files with audio/ogg and preferably HTTP byte-range support.
Upload the entire web content and test the page and audio URLs before joining.
Use music you have permission to distribute publicly.

Playlist:
 - Star Wars Main Title & A Galaxy Divided
 - The Clone Wars Suite
 - The Clones Sacrifice
 - Republic Commando (Vode An)
 - Ahsoka Tano
 - The Clones
 - Victory on Ryloth

V5: Removed the large Star Wars / The Clone Wars headline. Replaced all seven
MP3 tracks with the supplied OGG audio files, without re-encoding.
Volume remains 25% of the GMod music-volume setting.
