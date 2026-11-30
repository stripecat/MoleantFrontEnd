<?php

# One episode. This is the only template for every episode page: episode.php?e=<id> looks the episode up in the feed
# (see lib.php), so there is no file per episode and a new episode in the feed gets its page by itself.

require __DIR__ . "/lib.php";

$data = Feed_Load();
$show = $data["show"] ?? null;
$episodes = $data["episodes"] ?? array();

# The id is only a lookup key: it must have the shape of an id, and then it must exist in the feed.
$wanted = isset($_GET["e"]) && is_string($_GET["e"]) && preg_match('/^[a-z0-9-]{1,80}$/', $_GET["e"]) ? $_GET["e"] : "";
$position = -1;
foreach ($episodes as $i => $candidate) {
	if ($wanted !== "" && $candidate["id"] === $wanted) {
		$position = $i;
		break;
	}
}

if ($position < 0) {
	http_response_code(404);
	Page_Open(array("title" => "Avsnittet hittades inte: IT-säkerhetspodden", "description" => "Avsnittet hittades inte.", "image" => $show["image"] ?? ""));
	?>
		<section class="notice">
			<h1>Avsnittet hittades inte</h1>
			<p>Det kan ha flyttats. <a href="index.php">Gå till alla avsnitt</a>.</p>
		</section>
<?php
	Page_Close();
	exit;
}

$episode = $episodes[$position];
# The feed lists the newest episode first, so the one before in the list is the next newer one.
$newer = $position > 0 ? $episodes[$position - 1] : null;
$older = $position < count($episodes) - 1 ? $episodes[$position + 1] : null;
$year = gmdate("Y", $episode["date"]);
# The transcript is read from Libsyn when the page is opened (and kept in a cache), and shown under the text.
$turns = $episode["transcript"] !== "" ? Transcript_Load($episode["transcript"]) : array();

Page_Open(array(
	"title" => $episode["title"] . ": IT-säkerhetspodden",
	"description" => $episode["excerpt"] !== "" ? $episode["excerpt"] : "Ett avsnitt av IT-säkerhetspodden.",
	"image" => $episode["image"],
));

?>
		<article class="episode" aria-labelledby="episode-title">
			<div class="episode-inner">
				<p class="crumb"><a href="index.php#<?php echo H($year); ?>">&larr; Alla avsnitt <?php echo H($year); ?></a></p>

				<div class="episode-head">
					<div class="slide-cover">
<?php if ($episode["image"] !== "") { ?>
						<img src="<?php echo H($episode["image"]); ?>" alt="" width="320" height="320">
<?php } ?>
						<?php echo Play_Button($episode, "play-big", ""); ?>
					</div>
					<div class="slide-body">
						<p class="meta"><time datetime="<?php echo H(gmdate("Y-m-d", $episode["date"])); ?>"><?php echo H(Swedish_Date($episode["date"])); ?></time><?php if ($episode["duration"] !== "") { ?> &middot; <?php echo H($episode["duration"]); ?><?php } ?></p>
						<h1 id="episode-title"><?php echo H($episode["title"]); ?></h1>
						<div class="slide-actions">
							<?php echo Play_Button($episode, "play-pill", "Spela avsnittet"); ?>
<?php if (count($turns) > 0) { ?>
							<a class="more" href="#transkribering">Läs transkriberingen</a>
<?php } ?>
						</div>
					</div>
				</div>

<?php if ($episode["notes"] !== "") { ?>
				<div class="notes" lang="sv">
					<h2>Om avsnittet</h2>
					<?php echo $episode["notes"]; ?>

				</div>
<?php } ?>

<?php if (count($turns) > 0) { ?>
				<section class="transcript" id="transkribering" aria-labelledby="transcript-title" lang="sv">
					<details open>
						<summary><h2 id="transcript-title">Transkribering</h2></summary>
						<p class="transcript-hint">Välj en tidpunkt för att hoppa dit i avsnittet.</p>
<?php
	$speakers = array();
	foreach ($turns as $turn) {
		$speaker = $turn[1];
		if ($speaker !== "" && !isset($speakers[$speaker])) {
			$speakers[$speaker] = count($speakers);
		}
?>
						<div class="turn">
							<p class="turn-head"><?php if ($speaker !== "") { ?><span class="speaker speaker-<?php echo (int) ($speakers[$speaker] % 3); ?>"><?php echo H($speaker); ?></span> <?php } ?><button type="button" class="ts" data-seek="<?php echo (int) $turn[0]; ?>" aria-label="Hoppa till <?php echo H(Clock($turn[0])); ?>"><?php echo H(Clock($turn[0])); ?></button></p>
							<p class="turn-text"><?php echo H($turn[2]); ?></p>
						</div>
<?php } ?>
					</details>
				</section>
<?php } ?>

				<nav class="pager" aria-label="Fler avsnitt">
<?php if ($newer !== null) { ?>
					<a class="pager-link pager-newer" href="<?php echo H(Episode_Url($newer)); ?>"><span class="pager-label">&larr; Nyare avsnitt</span><span class="pager-title"><?php echo H($newer["title"]); ?></span></a>
<?php } ?>
<?php if ($older !== null) { ?>
					<a class="pager-link pager-older" href="<?php echo H(Episode_Url($older)); ?>"><span class="pager-label">Äldre avsnitt &rarr;</span><span class="pager-title"><?php echo H($older["title"]); ?></span></a>
<?php } ?>
				</nav>
			</div>
		</article>
<?php

Page_Close();
