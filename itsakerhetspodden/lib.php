<?php

# Prototype: a simple site for the podcast IT-säkerhetspodden, built from its Libsyn RSS feed.
#
# The site is self-contained on purpose: it does not use ../inc/ or ../css/, and every page, including each episode's own
# page, is made from the feed. There is one page template for all of the episodes (episode.php?e=<id>), not one file each.
#   lib.php       Fetches and caches the feed, cleans the text, and draws the parts the pages share.
#   index.php     The start page: the carousel of the latest episodes, and all episodes by year.
#   episode.php   One episode: the player, the show notes and the neighbouring episodes.
#   podcast.css   The look.
#   podcast.js    The carousel, the year buttons and the audio player.
#
# The feed is read on the server and kept in a cache file for an hour, so a visit normally costs no request. If Libsyn
# cannot be reached the last good copy is used. Everything in the feed is treated as untrusted: audio and images are only
# accepted from https hosts that belong to Libsyn or the podcast, show notes are rebuilt from a short list of safe tags,
# and every value is escaped with H() where it is written.

const FEED_URL = "https://rss.libsyn.com/shows/142877/destinations/901466.xml";
const CACHE_SECONDS = 3600;
const RETRY_SECONDS = 300;
const MAX_BYTES = 8388608;
const LATEST = 4;

# Escapes text for HTML output.
function H($text)
{
	return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

# True if $url is an https URL on one of the domains in $domains (or a subdomain of one).
function Url_Ok($url, $domains)
{
	$parts = parse_url((string) $url);
	if (!is_array($parts) || !isset($parts["scheme"], $parts["host"]) || strtolower($parts["scheme"]) !== "https") {
		return false;
	}
	$host = strtolower($parts["host"]);
	foreach ($domains as $domain) {
		if ($host === $domain || substr($host, -strlen($domain) - 1) === "." . $domain) {
			return true;
		}
	}
	return false;
}

# A Swedish date, for example "22 nov 2026".
function Swedish_Date($timestamp)
{
	$months = array("jan", "feb", "mar", "apr", "maj", "jun", "jul", "aug", "sep", "okt", "nov", "dec");
	return gmdate("j", $timestamp) . " " . $months[(int) gmdate("n", $timestamp) - 1] . " " . gmdate("Y", $timestamp);
}

# The length of an episode as "53:03" or "1:02:03". The feed gives either that or a number of seconds.
function Clean_Duration($value)
{
	$value = trim((string) $value);
	if (preg_match('/^\d+$/', $value)) {
		$seconds = (int) $value;
		$hours = intdiv($seconds, 3600);
		$minutes = intdiv($seconds % 3600, 60);
		return $hours > 0 ? sprintf("%d:%02d:%02d", $hours, $minutes, $seconds % 60) : sprintf("%d:%02d", $minutes, $seconds % 60);
	}
	return preg_match('/^\d{1,2}(:\d{2}){1,2}$/', $value) ? $value : "";
}

# Plain text from the HTML of a description, cut at a word.
function Excerpt($html, $max)
{
	$text = trim(preg_replace('/\s+/u', " ", html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, "UTF-8")));
	if (mb_strlen($text) > $max) {
		$text = rtrim(mb_substr($text, 0, $max), " ,.;:-");
		$text = preg_replace('/\s+\S*$/u', "", $text) . "...";
	}
	return $text;
}

# A stable id for an episode, readable in a URL: the title as a slug plus four characters of a hash of the feed's own id,
# for example "344-hoten-mot-mobila-kortbetalningar-1a2b". The hash keeps ids unique when two titles are alike.
function Episode_Id($title, $guid)
{
	$slug = strtolower(strtr($title, array("å" => "a", "ä" => "a", "ö" => "o", "Å" => "a", "Ä" => "a", "Ö" => "o", "é" => "e", "è" => "e", "ü" => "u")));
	$slug = trim(preg_replace('/[^a-z0-9]+/', "-", $slug), "-");
	$slug = trim(substr($slug, 0, 60), "-");
	return ($slug !== "" ? $slug . "-" : "") . substr(md5($guid), 0, 4);
}

# The address of an episode's own page.
function Episode_Url($episode)
{
	return "episode.php?e=" . rawurlencode($episode["id"]);
}

# The show notes: HTML rebuilt from a short list of safe tags. Links keep only an http or https address; scripts, styles,
# attributes and every other tag are dropped (their text stays). The result is safe to write out as it is.
function Clean_Html($html)
{
	$html = trim((string) $html);
	if ($html === "") {
		return "";
	}
	$previous = libxml_use_internal_errors(true);
	$dom = new DOMDocument();
	$dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_HTML_NODEFDTD);
	libxml_clear_errors();
	libxml_use_internal_errors($previous);
	$root = $dom->getElementsByTagName("div")->item(0);
	if ($root === null) {
		return "";
	}
	$out = "";
	foreach ($root->childNodes as $child) {
		$out .= Clean_Node($child);
	}
	return mb_substr(trim($out), 0, 20000);
}

function Clean_Node($node)
{
	if ($node->nodeType === XML_TEXT_NODE) {
		return H($node->nodeValue);
	}
	if ($node->nodeType !== XML_ELEMENT_NODE) {
		return "";
	}
	$tag = strtolower($node->nodeName);
	if ($tag === "script" || $tag === "style" || $tag === "iframe" || $tag === "object") {
		return "";
	}
	$inner = "";
	foreach ($node->childNodes as $child) {
		$inner .= Clean_Node($child);
	}
	if ($tag === "br") {
		return "<br>";
	}
	if (trim(strip_tags($inner)) === "" && $tag !== "a") {
		return "";
	}
	$map = array("p" => "p", "ul" => "ul", "ol" => "ol", "li" => "li", "em" => "em", "i" => "em", "strong" => "strong", "b" => "strong",
		"blockquote" => "blockquote", "h1" => "h3", "h2" => "h3", "h3" => "h3", "h4" => "h4");
	if (isset($map[$tag])) {
		return "<" . $map[$tag] . ">" . $inner . "</" . $map[$tag] . ">";
	}
	if ($tag === "a") {
		$href = trim($node->getAttribute("href"));
		if (preg_match('#^https?://#i', $href)) {
			return '<a href="' . H($href) . '" target="_blank" rel="noopener nofollow">' . $inner . '</a>';
		}
	}
	return $inner;
}

# Downloads the feed. Returns the XML, or an empty string on any failure. The certificate is verified.
function Feed_Download()
{
	if (!function_exists("curl_init")) {
		return "";
	}
	$ch = curl_init(FEED_URL);
	curl_setopt_array($ch, array(
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_MAXREDIRS => 3,
		CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
		CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_SSL_VERIFYHOST => 2,
		CURLOPT_CONNECTTIMEOUT => 3,
		CURLOPT_TIMEOUT => 10,
		CURLOPT_USERAGENT => "ITsakerhetspodden-prototype/0.1",
		# Stop reading if the answer is far larger than a feed should be.
		CURLOPT_NOPROGRESS => false,
		CURLOPT_PROGRESSFUNCTION => function ($handle, $total, $received) {
			return $received > MAX_BYTES ? 1 : 0;
		},
	));
	$body = curl_exec($ch);
	$status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
	return ($body !== false && $status === 200) ? (string) $body : "";
}

# The href of an <itunes:image> element, or "" if the element is missing.
function Image_Href($element)
{
	$attributes = $element->attributes();
	return $attributes === null ? "" : (string) $attributes->href;
}

# Turns the XML into array("show" => ..., "episodes" => [...]), newest episode first. Returns null if it is not a feed.
function Feed_Parse($xml)
{
	$itunes = "http://www.itunes.com/dtds/podcast-1.0.dtd";
	$libsyn = array("libsyn.com", "itsakerhetspodden.se");

	$previous = libxml_use_internal_errors(true);
	# LIBXML_NONET: never fetch anything the document points to.
	$doc = simplexml_load_string((string) $xml, "SimpleXMLElement", LIBXML_NONET | LIBXML_NOCDATA);
	libxml_clear_errors();
	libxml_use_internal_errors($previous);
	if ($doc === false || !isset($doc->channel->item)) {
		return null;
	}

	$channel = $doc->channel;
	$showimage = Image_Href($channel->children($itunes)->image);
	$show = array(
		"title" => trim((string) $channel->title),
		"description" => Excerpt((string) $channel->description, 300),
		"image" => Url_Ok($showimage, $libsyn) ? $showimage : "",
		"link" => Url_Ok((string) $channel->link, array("itsakerhetspodden.se")) ? (string) $channel->link : "",
	);

	$episodes = array();
	foreach ($channel->item as $item) {
		$title = trim((string) $item->title);
		$audio = (string) $item->enclosure["url"];
		$date = strtotime((string) $item->pubDate);
		if ($title === "" || $date === false || !Url_Ok($audio, array("libsyn.com"))) {
			continue;
		}
		$tags = $item->children($itunes);
		$image = Image_Href($tags->image);
		$content = trim((string) $item->children("http://purl.org/rss/1.0/modules/content/")->encoded);
		$notes = Clean_Html($content !== "" ? $content : (string) $item->description);
		$transcriptattrs = $item->children("https://podcastindex.org/namespace/1.0")->transcript->attributes();
		$transcript = $transcriptattrs === null ? "" : (string) $transcriptattrs->url;
		$episodes[] = array(
			"id" => Episode_Id($title, (string) $item->guid . $audio),
			"title" => $title,
			"date" => $date,
			"duration" => Clean_Duration((string) $tags->duration),
			"audio" => $audio,
			"image" => Url_Ok($image, $libsyn) ? $image : $show["image"],
			"excerpt" => Excerpt((string) $item->description, 280),
			"notes" => $notes,
			"transcript" => Url_Ok($transcript, array("libsyn.com")) ? $transcript : "",
		);
	}
	if (count($episodes) === 0) {
		return null;
	}
	usort($episodes, function ($a, $b) {
		return $b["date"] <=> $a["date"];
	});
	return array("show" => $show, "episodes" => $episodes);
}

# The parsed feed, from the cache when it is fresh. Returns null if there is nothing to show.
function Feed_Load()
{
	$file = rtrim(sys_get_temp_dir(), "/\\") . DIRECTORY_SEPARATOR . "itsakerhetspodden-prototype-feed-v2.json";
	$cache = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
	if (is_array($cache) && isset($cache["fetched"], $cache["data"]) && time() - $cache["fetched"] < CACHE_SECONDS && is_array($cache["data"])) {
		return $cache["data"];
	}

	$data = Feed_Parse(Feed_Download());
	if ($data !== null) {
		$cache = array("fetched" => time(), "data" => $data);
	} else {
		# The fetch failed. Keep showing the old copy, and try again in a few minutes instead of on every visit.
		$old = is_array($cache) && isset($cache["data"]) && is_array($cache["data"]) ? $cache["data"] : null;
		$cache = array("fetched" => time() - CACHE_SECONDS + RETRY_SECONDS, "data" => $old);
		$data = $old;
	}

	# Write to a temporary file first, so a visitor never reads half a cache.
	$tmp = $file . "." . getmypid() . ".tmp";
	if (@file_put_contents($tmp, json_encode($cache)) !== false) {
		@rename($tmp, $file);
	}
	return $data;
}

# The play button. A button of this kind is found by podcast.js through data-play.
function Play_Button($episode, $class, $label)
{
	return '<button type="button" class="play ' . H($class) . '" data-play data-id="' . H($episode["id"]) . '"'
		. ' data-src="' . H($episode["audio"]) . '" data-title="' . H($episode["title"]) . '" data-image="' . H($episode["image"]) . '"'
		. ' aria-label="Spela: ' . H($episode["title"]) . '">'
		. '<svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>'
		. '<svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg>'
		. ($label !== "" ? '<span class="play-label">' . H($label) . '</span>' : '')
		. '</button>';
}

# A time in seconds as "0:00" or "1:02:03", for the times in the transcript.
function Clock($seconds)
{
	$seconds = max(0, (int) $seconds);
	$hours = intdiv($seconds, 3600);
	$minutes = intdiv($seconds % 3600, 60);
	return $hours > 0 ? sprintf("%d:%02d:%02d", $hours, $minutes, $seconds % 60) : sprintf("%d:%02d", $minutes, $seconds % 60);
}

# Turns the text of an SRT file into the turns of a conversation: array(start in seconds, speaker, text). A block of an SRT
# file is a number, a time span and one or more lines, the first of which is usually the speaker in square brackets. Blocks
# of the same speaker are joined, so the transcript reads as speech and not as subtitles.
function Transcript_Parse($srt)
{
	$srt = str_replace(array("\r\n", "\r"), "\n", (string) $srt);
	$srt = preg_replace('/^\xEF\xBB\xBF/', "", $srt);
	$turns = array();
	foreach (preg_split('/\n{2,}/', trim($srt)) as $block) {
		$lines = array_values(array_filter(array_map("trim", explode("\n", $block)), function ($line) {
			return $line !== "";
		}));
		# Find the time line; the text is everything after it.
		$at = -1;
		foreach ($lines as $i => $line) {
			if (preg_match('/^(\d+):(\d{2}):(\d{2})[,.]\d+\s*-->/', $line, $m)) {
				$start = $m[1] * 3600 + $m[2] * 60 + $m[3];
				$at = $i;
				break;
			}
		}
		if ($at < 0) {
			continue;
		}
		$text = array_slice($lines, $at + 1);
		$speaker = "";
		if (count($text) > 0 && preg_match('/^\[([^\]]{1,60})\]$/u', $text[0], $m)) {
			$speaker = $m[1];
			array_shift($text);
		}
		$text = trim(preg_replace('/\s+/u', " ", implode(" ", $text)));
		if ($text === "") {
			continue;
		}
		$last = count($turns) - 1;
		if ($last >= 0 && ($speaker === "" || $turns[$last][1] === $speaker)) {
			$turns[$last][2] .= " " . $text;
		} else {
			$turns[] = array($start, $speaker, $text);
		}
		if (count($turns) >= 4000) {
			break;
		}
	}
	return $turns;
}

# The transcript of an episode, read from its SRT file on Libsyn. Returns the turns, or an empty array if there is none or
# it cannot be read. A transcript never changes once it is published, so the cache keeps it for a day.
function Transcript_Load($url)
{
	if (!Url_Ok($url, array("libsyn.com")) || !function_exists("curl_init")) {
		return array();
	}
	$file = rtrim(sys_get_temp_dir(), "/\\") . DIRECTORY_SEPARATOR . "itsakerhetspodden-prototype-srt-" . md5($url) . ".json";
	$cache = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
	if (is_array($cache) && isset($cache["fetched"], $cache["turns"]) && time() - $cache["fetched"] < (count($cache["turns"]) > 0 ? 86400 : RETRY_SECONDS)) {
		return $cache["turns"];
	}

	$ch = curl_init($url);
	curl_setopt_array($ch, array(
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_MAXREDIRS => 3,
		CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
		CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_SSL_VERIFYHOST => 2,
		CURLOPT_CONNECTTIMEOUT => 3,
		CURLOPT_TIMEOUT => 8,
		CURLOPT_USERAGENT => "ITsakerhetspodden-prototype/0.1",
		CURLOPT_NOPROGRESS => false,
		CURLOPT_PROGRESSFUNCTION => function ($handle, $total, $received) {
			return $received > 2097152 ? 1 : 0;
		},
	));
	$body = curl_exec($ch);
	$status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
	$turns = ($body !== false && $status === 200) ? Transcript_Parse((string) $body) : array();

	if (count($turns) === 0 && is_array($cache) && isset($cache["turns"])) {
		$turns = $cache["turns"];
	}
	$tmp = $file . "." . getmypid() . ".tmp";
	if (@file_put_contents($tmp, json_encode(array("fetched" => time(), "turns" => $turns))) !== false) {
		@rename($tmp, $file);
	}
	return $turns;
}

# The top of every page: <head> and the opening of <main>. $meta has title, description and (optional) image.
function Page_Open($meta)
{
	$cssversion = (int) @filemtime(__DIR__ . "/podcast.css");
	$jsversion = (int) @filemtime(__DIR__ . "/podcast.js");
	$image = $meta["image"] ?? "";
	?>
<!DOCTYPE html>
<html lang="sv">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo H($meta["title"]); ?></title>
	<meta name="description" content="<?php echo H($meta["description"]); ?>">
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?php echo H($meta["title"]); ?>">
	<meta property="og:description" content="<?php echo H($meta["description"]); ?>">
<?php if ($image !== "") { ?>
	<meta property="og:image" content="<?php echo H($image); ?>">
	<link rel="icon" href="<?php echo H($image); ?>">
<?php } ?>
	<link rel="stylesheet" href="podcast.css?v=<?php echo $cssversion; ?>">
	<!-- Lets the stylesheet hide the episodes of the other years only when the script that can show them will run. -->
	<script>document.documentElement.className += " js";</script>
	<script src="podcast.js?v=<?php echo $jsversion; ?>" defer></script>
</head>

<body>
	<a class="skip-link" href="#main">Hoppa till innehållet</a>

	<main id="main" tabindex="-1">
<?php
}

# The bottom of every page: the player, the audio element and the footer.
function Page_Close()
{
	?>
	</main>

	<!-- The player. It stays at the bottom of the window while an episode is playing, and podcast.js shows it on first play. -->
	<div class="player" id="player" role="region" aria-label="Spelare" hidden>
		<img class="player-cover" id="player-cover" src="" alt="" width="48" height="48">
		<div class="player-info">
			<p class="player-title" id="player-title"></p>
			<div class="player-bar">
				<span class="player-time" id="player-current">0:00</span>
				<input type="range" id="player-seek" min="0" max="1000" step="1" value="0" aria-label="Spola i avsnittet">
				<span class="player-time" id="player-total">0:00</span>
			</div>
		</div>
		<div class="player-buttons">
			<button type="button" class="skip" id="player-back" aria-label="Tillbaka 15 sekunder">&minus;15</button>
			<button type="button" class="play play-medium" id="player-toggle" aria-label="Spela eller pausa">
				<svg class="icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
				<svg class="icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg>
			</button>
			<button type="button" class="skip" id="player-forward" aria-label="Framåt 15 sekunder">+15</button>
		</div>
	</div>

	<audio id="audio" preload="none"></audio>

	<footer class="footer">
		<p>En prototyp. Avsnitten hämtas från podcastens RSS-flöde hos Libsyn.</p>
	</footer>
</body>

</html>
<?php
}
