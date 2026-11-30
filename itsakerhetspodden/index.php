<?php

# The start page: the carousel of the latest episodes, and all episodes by year. See lib.php for how the feed is read.

require __DIR__ . "/lib.php";

$data = Feed_Load();
$show = $data["show"] ?? null;
$episodes = $data["episodes"] ?? array();
$latest = array_slice($episodes, 0, LATEST);

# The years of the episodes, newest first, with the number of episodes in each.
$years = array();
foreach ($episodes as $episode) {
	$year = gmdate("Y", $episode["date"]);
	$years[$year] = ($years[$year] ?? 0) + 1;
}
krsort($years);
$currentyear = count($years) > 0 ? (string) array_key_first($years) : "";

Page_Open(array(
	"title" => "IT-säkerhetspodden: alla avsnitt",
	"description" => $show["description"] ?? "Podcasten om IT-säkerhet som varvar intervjuer med säkerhetssnack på djup eller högtflygande nivå.",
	"image" => $show["image"] ?? "",
));

?>
<?php if (count($episodes) === 0) { ?>
		<section class="notice">
			<h1>IT-säkerhetspodden</h1>
			<p>Vi kunde inte hämta avsnitten just nu. Försök igen om en stund.</p>
		</section>
<?php } else { ?>
		<section class="hero" aria-labelledby="hero-title">
			<div class="hero-inner">
				<p class="eyebrow">Podcast om IT-säkerhet</p>
				<h1 id="hero-title">IT-säkerhetspodden</h1>
<?php if ($show["description"] !== "") { ?>
				<p class="lead"><?php echo H($show["description"]); ?></p>
<?php } ?>

				<h2 class="section-label" id="latest-title">Senaste avsnitten</h2>
				<div class="carousel" role="region" aria-roledescription="karusell" aria-labelledby="latest-title">
					<div class="carousel-track" tabindex="0">
<?php foreach ($latest as $i => $episode) { ?>
						<article class="slide" role="group" aria-roledescription="bild" aria-label="<?php echo $i + 1; ?> av <?php echo count($latest); ?>">
							<div class="slide-cover">
<?php if ($episode["image"] !== "") { ?>
								<img src="<?php echo H($episode["image"]); ?>" alt="" width="320" height="320"<?php echo $i > 0 ? ' loading="lazy"' : ''; ?>>
<?php } ?>
								<?php echo Play_Button($episode, "play-big", ""); ?>
							</div>
							<div class="slide-body">
								<p class="meta"><time datetime="<?php echo H(gmdate("Y-m-d", $episode["date"])); ?>"><?php echo H(Swedish_Date($episode["date"])); ?></time><?php if ($episode["duration"] !== "") { ?> &middot; <?php echo H($episode["duration"]); ?><?php } ?></p>
								<h3><a href="<?php echo H(Episode_Url($episode)); ?>"><?php echo H($episode["title"]); ?></a></h3>
<?php if ($episode["excerpt"] !== "") { ?>
								<p class="excerpt"><?php echo H($episode["excerpt"]); ?></p>
<?php } ?>
								<div class="slide-actions">
									<?php echo Play_Button($episode, "play-pill", "Spela"); ?>
<a class="more" href="<?php echo H(Episode_Url($episode)); ?>">Läs mer<span class="visually-hidden"> om <?php echo H($episode["title"]); ?></span></a>
								</div>
							</div>
						</article>
<?php } ?>
					</div>

					<div class="carousel-controls">
						<button type="button" class="arrow" data-carousel="prev" aria-label="Föregående avsnitt"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.4 14 4l-8 8 8 8 1.4-1.4L8.8 12z"/></svg></button>
						<div class="dots" aria-hidden="true">
<?php foreach ($latest as $i => $episode) { ?>
							<span class="dot<?php echo $i === 0 ? ' is-active' : ''; ?>"></span>
<?php } ?>
						</div>
						<button type="button" class="arrow" data-carousel="next" aria-label="Nästa avsnitt"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8.6 5.4 10 4l8 8-8 8-1.4-1.4 6.6-6.6z"/></svg></button>
					</div>
				</div>
			</div>
		</section>

		<section class="all" aria-labelledby="all-title">
			<div class="all-inner">
				<h2 id="all-title">Alla avsnitt</h2>
				<div class="years" role="group" aria-label="Välj år">
<?php foreach ($years as $year => $count) { ?>
					<button type="button" class="year<?php echo (string) $year === $currentyear ? ' is-current' : ''; ?>" data-year="<?php echo H($year); ?>" aria-pressed="<?php echo (string) $year === $currentyear ? 'true' : 'false'; ?>"><?php echo H($year); ?> <span class="year-count"><?php echo (int) $count; ?></span></button>
<?php } ?>
				</div>
				<p class="count" id="year-count" role="status"></p>

				<ol class="ep-list">
<?php foreach ($episodes as $episode) { $year = gmdate("Y", $episode["date"]); ?>
					<li class="ep<?php echo $year === $currentyear ? ' on' : ''; ?>" data-year="<?php echo H($year); ?>">
						<?php echo Play_Button($episode, "play-small", ""); ?>
						<div class="ep-body">
							<h3><a href="<?php echo H(Episode_Url($episode)); ?>"><?php echo H($episode["title"]); ?></a></h3>
							<p class="meta"><time datetime="<?php echo H(gmdate("Y-m-d", $episode["date"])); ?>"><?php echo H(Swedish_Date($episode["date"])); ?></time><?php if ($episode["duration"] !== "") { ?> &middot; <?php echo H($episode["duration"]); ?><?php } ?></p>
<?php if ($episode["excerpt"] !== "") { ?>
							<p class="excerpt"><?php echo H($episode["excerpt"]); ?></p>
<?php } ?>
						</div>
<a class="more" href="<?php echo H(Episode_Url($episode)); ?>">Läs mer<span class="visually-hidden"> om <?php echo H($episode["title"]); ?></span></a>
					</li>
<?php } ?>
				</ol>
			</div>
		</section>
<?php } ?>
<?php

Page_Close();
