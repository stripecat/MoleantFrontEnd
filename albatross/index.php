<?php

# The start page of Albatross, the system: what it is, for a curious visitor.
#
# A public page like /support/: it does not load config.php or inc/security.php, so no credentials are in memory and
# it does not depend on the API being up. Claims about memory and disk are goals until they have been measured on the
# test computer (see docs/goals.md in the albatross repository), so the page calls them goals.

define("INMOLEANT", "TRUE");

# Settings for the header: sections edge to edge, none of the old scripts.
$pagetitle = "Albatross: an easy, light and private system";
$pagedesc = "Albatross is a system built on Debian Linux that gives older computers new life. Easy to use with keyboard and mouse, touch or a gamepad, and with no telemetry.";
$pageclass = "site-main-wide";
$lightpage = TRUE;
$albatrosspage = "index";

include __DIR__ . "/../inc/header.php";
include __DIR__ . "/inc/bar.php";

# The apps around the bird in the picture of the home screen, clockwise from the top, in the order of the real ring.
$ringapps = array(
	array("app-folders.png", "Files and folders"),
	array("app-terminal.svg", "Terminal"),
	array("app-inks.png", "Inks"),
	array("app-cells.png", "Cells"),
	array("app-apps.png", "Apps"),
	array("app-settings.svg", "Settings"),
	array("app-email.svg", "Emails"),
	array("app-squid.png", "Squid"),
	array("app-ondeck.svg", "On Deck"),
	array("app-clock.svg", "Tick Tock"),
);

# The three ways to use Albatross, in the film and in the section about the controls. The icons are drawn like the
# app icons of Albatross: a white symbol on a circle in one of its colours (Fjord, Aurora Green, Cloudberry), with the
# cut-outs in the circle's colour.
$ways = array(
	"keyboard" => array(
		"name" => "Keyboard and mouse",
		"colour" => "#466b8f",
		"text" => "The arrows and Enter reach everything, and Space starts a search. Hold Esc to go home.",
		"icon" => '<svg viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#466b8f"/><rect x="9" y="23" width="32" height="19" rx="3" fill="#fff"/><g fill="#466b8f"><rect x="13" y="27" width="4" height="3" rx="1"/><rect x="19" y="27" width="4" height="3" rx="1"/><rect x="25" y="27" width="4" height="3" rx="1"/><rect x="31" y="27" width="6" height="3" rx="1"/><rect x="13" y="32" width="6" height="3" rx="1"/><rect x="21" y="32" width="4" height="3" rx="1"/><rect x="27" y="32" width="4" height="3" rx="1"/><rect x="33" y="32" width="4" height="3" rx="1"/><rect x="17" y="37" width="16" height="2.5" rx="1"/></g><rect x="45" y="24" width="11" height="18" rx="5.5" fill="#fff"/><rect x="49.75" y="27" width="1.5" height="5" rx="0.75" fill="#466b8f"/></svg>',
	),
	"touch" => array(
		"name" => "Touch",
		"colour" => "#397b70",
		"text" => "Large targets, and a keyboard on the screen when there is no other. Hold the bird in the corner to go home.",
		"icon" => '<svg viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#397b70"/><rect x="18.5" y="12.5" width="27" height="39" rx="4" fill="none" stroke="#fff" stroke-width="3"/><circle cx="32" cy="31" r="4.5" fill="#fff"/><circle cx="32" cy="31" r="9.5" fill="none" stroke="#fff" stroke-width="2" opacity="0.6"/><rect x="28" y="45.5" width="8" height="2" rx="1" fill="#fff"/></svg>',
	),
	"gamepad" => array(
		"name" => "Gamepad",
		"colour" => "#b8692a",
		"text" => "Move with the pad, choose with A and go back with B. The middle button takes you home.",
		"icon" => '<svg viewBox="0 0 64 64" width="64" height="64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#b8692a"/><path d="M21 22h22a10 10 0 0 1 9.7 7.6l2.9 11.6a5 5 0 0 1-8.7 4.4L42.5 41h-21l-4.4 4.6a5 5 0 0 1-8.7-4.4l2.9-11.6A10 10 0 0 1 21 22z" fill="#fff"/><g fill="#b8692a"><rect x="17.5" y="29.5" width="11" height="3.5" rx="1"/><rect x="21.25" y="25.75" width="3.5" height="11" rx="1"/><circle cx="43" cy="28" r="2.2"/><circle cx="47.5" cy="32" r="2.2"/><circle cx="38.5" cy="32" r="2.2"/><circle cx="43" cy="36" r="2.2"/></g></svg>',
	),
);

?>

<!-- The film: the albatross from the login screen of Albatross stays in the background while the story scrolls past
     over it, one scene at a time. Without JavaScript the film does not play and the still of the bird is shown;
     js/albatross-film.js starts it, pauses it when it is out of view, and fades in each scene. -->
<section class="albatross-film" aria-labelledby="albatross-title">
	<div class="albatross-film-media">
		<video class="albatross-film-video" muted playsinline preload="metadata" poster="/image/albatross/film-bird.jpg" aria-hidden="true">
			<source src="/image/albatross/albatross-flight.mp4#t=0.15" type="video/mp4">
		</video>
		<div class="albatross-film-veil"></div>
		<!-- With the film, so they stay in view through every scene. -->
		<div class="albatross-film-controls">
			<a class="albatross-film-skip" href="#albatross-overview">Skip to the overview <i class="zmdi zmdi-long-arrow-down" aria-hidden="true"></i></a>
			<button type="button" class="albatross-film-toggle" hidden><i class="zmdi zmdi-pause" aria-hidden="true"></i> <span>Pause film</span></button>
		</div>
	</div>

	<div class="albatross-film-scenes">
		<div class="albatross-scene albatross-scene-title">
			<div class="albatross-scene-text">
				<h1 id="albatross-title">Albatross Linux</h1>
				<p class="albatross-film-tagline">Lightweight. Private. Built to last.</p>
				<span class="albatross-film-cue" aria-hidden="true"><i class="zmdi zmdi-chevron-down"></i></span>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">The albatross is one of nature's most remarkable travelers.</p>
				<p>It glides effortlessly across vast oceans, travels extraordinary distances, and thrives where others struggle. It is built for endurance, efficiency, and freedom.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">That's the spirit behind Albatross Linux.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">Everything around us keeps getting more complicated.</p>
				<p>Phones, computers and the programs on them ask for more every year. What we bought a few years ago is thrown away and replaced, although it still works.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-huge">Why?</p>
				<p class="albatross-film-big">It isn't needed.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">You can use modern technology without buying the latest.</p>
				<p class="albatross-film-lines"><span>Without giving up security.</span> <span>Without giving up simplicity.</span></p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">We believe technology should last longer, do less harm, and put people first.</p>
				<p>That's why we're building a system that gives old computers a new purpose and a new lease on life.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-lines albatross-film-big"><span>Simple by nature.</span> <span>Lightweight by design.</span> <span>Private by principle.</span></p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">Albatross Linux is designed to run smoothly on older hardware, without unnecessary bloat or complexity.</p>
				<p class="albatross-film-lines"><span>No endless background processes.</span> <span>No unnecessary tracking.</span> <span>No telemetry collecting data about how you use your computer.</span></p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<!-- The three ways in ($ways above) come together as the bird. -->
				<div class="albatross-merge" role="img" aria-label="Keyboard and mouse, touch and gamepad come together as the Albatross logo">
					<span class="albatross-merge-item" style="--x:-1">
						<?php echo $ways["keyboard"]["icon"]; ?>
						<span class="albatross-merge-label">Keyboard and mouse</span>
					</span>
					<span class="albatross-merge-item" style="--x:0">
						<?php echo $ways["touch"]["icon"]; ?>
						<span class="albatross-merge-label">Touch</span>
					</span>
					<span class="albatross-merge-item" style="--x:1">
						<?php echo $ways["gamepad"]["icon"]; ?>
						<span class="albatross-merge-label">Gamepad</span>
					</span>
					<span class="albatross-merge-arrow" aria-hidden="true"><i class="zmdi zmdi-long-arrow-right"></i></span>
					<span class="albatross-merge-logo"><img src="/image/albatross/mark-pine.svg" width="48" height="48" alt=""></span>
				</div>
				<p class="albatross-film-big">The only system that works just as well with a keyboard and mouse, touch or a gamepad.</p>
				<p>Not added afterwards. Built for it from the ground up.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">Giving old hardware new life means using what you have.</p>
				<p class="albatross-film-lines"><span>An old computer.</span> <span>A gamepad.</span> <span>A tablet.</span></p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-lines albatross-film-big"><span>Your computer is yours.</span> <span>Your data is yours.</span></p>
				<p>Your privacy should never be the price of using a system.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">We believe a good system shouldn't demand more from your hardware, your time, or your trust than necessary.</p>
				<p>It should simply work &mdash; quietly, efficiently, and reliably.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-big">Like the bird it's named after, Albatross is made to go the distance.</p>
			</div>
		</div>

		<div class="albatross-scene">
			<div class="albatross-scene-text">
				<p class="albatross-film-lines"><span>Breathe new life into old machines.</span> <span>Keep technology useful for longer.</span> <span>Enjoy a simpler, lighter, more private computing experience.</span></p>
			</div>
		</div>

		<div class="albatross-scene albatross-scene-final">
			<div class="albatross-scene-text">
				<img src="/image/albatross/mark-pine.svg" width="72" height="72" alt="">
				<p class="albatross-film-huge">Albatross Linux.</p>
				<p class="albatross-film-big">Give old hardware new wings.</p>
			</div>
		</div>
	</div>
</section>

<section class="about-hero albatross-hero" id="albatross-overview" aria-labelledby="overview-title" tabindex="-1">
	<div class="site-section-inner albatross-hero-grid">
		<div>
			<span class="site-eyebrow">A system from Moleant</span>
			<h2 class="albatross-hero-title" id="overview-title">New life for an old computer</h2>
			<p class="about-lead">Albatross is a system built on Debian Linux. Your apps sit in a ring around a bird, and everything works with a keyboard and mouse, touch or a gamepad. It is made for computers about ten years old, and it has no telemetry.</p>

			<p class="albatross-status"><span class="albatross-status-dot" aria-hidden="true"></span> In development. Not yet available for download.</p>

			<div class="price-actions">
				<a class="site-button" href="#albatross-apps">See what is inside <i class="zmdi zmdi-long-arrow-down" aria-hidden="true"></i></a>
				<a class="site-button site-button-outline" href="/Albatross/privacy.php">The privacy promise</a>
			</div>

			<div class="about-stats">
				<div class="about-stat"><strong>2 GB</strong><span>Disk space it is built for</span></div>
				<div class="about-stat"><strong>&lt; 500 MB</strong><span>Goal for memory in use when idle</span></div>
				<div class="about-stat"><strong>0</strong><span>Telemetry</span></div>
			</div>
		</div>

		<div class="albatross-ring" role="img" aria-label="The Albatross home screen: app icons in a ring around the bird">
<?php foreach ($ringapps as $i => $app) { ?>
			<span class="albatross-ring-app<?php echo $i === 0 ? ' albatross-ring-focus' : ''; ?>" style="--i:<?php echo $i; ?>"><img src="/image/albatross/<?php echo H($app[0]); ?>" width="64" height="64" alt="" title="<?php echo H($app[1]); ?>"></span>
<?php } ?>
			<span class="albatross-ring-bird"><img src="/image/albatross/mark-pine.svg" width="96" height="96" alt=""></span>
		</div>
	</div>
</section>

<section class="site-section albatross-light" aria-labelledby="principles-title">
	<div class="site-section-inner">
		<div class="site-section-head">
			<span class="site-eyebrow">Three principles</span>
			<h2 id="principles-title">Every change must pass all three</h2>
			<p>Albatross is built around three rules. A feature that breaks one of them does not get in.</p>
		</div>

		<ul class="price-grid">
			<li class="price-card">
				<span class="about-point-icon" aria-hidden="true"><i class="zmdi zmdi-memory"></i></span>
				<h3>Light on resources</h3>
				<p>Built for 2 GB of memory, with the goal of using less than 500 MB when idle, so a computer about ten years old feels quick again. Every new part is weighed against that budget.</p>
			</li>
			<li class="price-card">
				<span class="about-point-icon" aria-hidden="true"><i class="zmdi zmdi-gamepad"></i></span>
				<h3>Easy to use</h3>
				<p>Built from the ground up to work just as well with a keyboard and mouse, touch or a gamepad. Only one thing is highlighted at a time, so you always know where you are.</p>
			</li>
			<li class="price-card">
				<span class="about-point-icon" aria-hidden="true"><i class="zmdi zmdi-shield-security"></i></span>
				<h3>Private</h3>
				<p>No telemetry, no usage statistics, no ads. Every connection the system makes on its own is listed, with how to turn it off.</p>
			</li>
		</ul>
	</div>
</section>

<!-- Light on resources: what a typical system keeps for itself, against Albatross, as shares and not as figures.
     A typical system: about 16 GB of memory and 30 to 35 GB of space. Albatross: its goals, 500 MB of memory when
     nothing else runs and 2 GB of space, which is 3 % and 6 %. The bars grow when they come into view. -->
<section class="site-section about-story albatross-grey" aria-labelledby="room-title">
	<div class="site-section-inner about-story-grid">
		<div>
			<span class="site-eyebrow">Light on resources</span>
			<h2 id="room-title">More of your computer, for you</h2>
			<p>A typical system today keeps a large part of the computer for itself, before you have opened a single thing. Albatross makes do with a small fraction.</p>
			<p>That leaves the power for what you actually want to do. When you play or create something, it gets as much of the computer as possible.</p>
		</div>

		<div class="albatross-meters albatross-reveal">
			<div class="albatross-meter-group">
				<h3>Memory</h3>
				<div class="albatross-meter">
					<span class="albatross-meter-label">A typical system</span>
					<span class="albatross-meter-track" aria-hidden="true"><span class="albatross-meter-fill" style="--w:100%"></span></span>
					<span class="albatross-meter-value">100%</span>
				</div>
				<div class="albatross-meter albatross-meter-ours">
					<span class="albatross-meter-label">Albatross</span>
					<span class="albatross-meter-track" aria-hidden="true"><span class="albatross-meter-fill" style="--w:3%"></span></span>
					<span class="albatross-meter-value">3%</span>
				</div>
			</div>
			<div class="albatross-meter-group">
				<h3>Space on the computer</h3>
				<div class="albatross-meter">
					<span class="albatross-meter-label">A typical system</span>
					<span class="albatross-meter-track" aria-hidden="true"><span class="albatross-meter-fill" style="--w:100%"></span></span>
					<span class="albatross-meter-value">100%</span>
				</div>
				<div class="albatross-meter albatross-meter-ours">
					<span class="albatross-meter-label">Albatross</span>
					<span class="albatross-meter-track" aria-hidden="true"><span class="albatross-meter-fill" style="--w:6%"></span></span>
					<span class="albatross-meter-value">6%</span>
				</div>
			</div>
			<p class="albatross-meters-note">Compared with a typical system today. For Albatross, what it aims for when nothing else is running.</p>
		</div>
	</div>
</section>

<!-- The three ways in: an icon and a description on each row. When the rows come into view the icons glide together
     into the bird beside them, as in the film, and leave the descriptions as three points. -->
<section class="site-section about-story" aria-labelledby="home-title">
	<div class="site-section-inner about-story-grid">
		<div>
			<span class="site-eyebrow">Easy to use</span>
			<h2 id="home-title">Three ways in, one system</h2>
			<p>Albatross is built from the ground up to work just as well with a keyboard and mouse, touch or a gamepad. Use what you have: an old computer, a tablet, or a gamepad on the sofa.</p>
			<p>It opens to a ring of apps around the bird, with a search at the top. Every app has the albatross button in its top left corner: hold it while a circle closes around it, and you are back home. Several people can share one computer, each with their own files, accounts and chats.</p>
		</div>

		<div class="albatross-ways albatross-reveal">
			<span class="albatross-ways-logo" aria-hidden="true"><img src="/image/albatross/mark-pine.svg" width="60" height="60" alt=""></span>
			<ul class="albatross-ways-list">
<?php foreach ($ways as $way) { ?>
				<li class="albatross-way" style="--c:<?php echo H($way["colour"]); ?>">
					<span class="albatross-way-icon" aria-hidden="true"><?php echo $way["icon"]; ?></span>
					<span class="albatross-way-dot" aria-hidden="true"></span>
					<span class="albatross-way-text"><strong><?php echo H($way["name"]); ?></strong><span><?php echo H($way["text"]); ?></span></span>
				</li>
<?php } ?>
			</ul>
		</div>
	</div>
</section>

<section class="site-section albatross-grey" id="albatross-apps" aria-labelledby="apps-title">
	<div class="site-section-inner">
		<div class="site-section-head">
			<span class="site-eyebrow">Apps</span>
			<h2 id="apps-title">What you need, and nothing more</h2>
			<p>The everyday apps are part of Albatross and share one look. More can be added from Flathub or Debian when you want them.</p>
		</div>

		<ul class="albatross-apps">
			<li class="albatross-app">
				<span class="albatross-app-glyph" aria-hidden="true"><i class="zmdi zmdi-globe-alt"></i></span>
				<span><strong>Web</strong><span>Firefox, without the clutter, with DuckDuckGo for search.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-folders.png" width="48" height="48" alt="">
				<span><strong>Files and folders</strong><span>Your files, and your OneDrive, Google Drive and Dropbox, in one place.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-inks.png" width="48" height="48" alt="">
				<span><strong>Inks</strong><span>Write documents. Saved automatically, as Word files or plain text.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-cells.png" width="48" height="48" alt="">
				<span><strong>Cells</strong><span>Simple spreadsheets. Opens and saves Excel files and CSV.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-email.svg" width="48" height="48" alt="">
				<span><strong>Emails</strong><span>Gmail, Outlook, iCloud Mail and Yahoo Mail. Senders cannot see when you open their mail.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-squid.png" width="48" height="48" alt="">
				<span><strong>Squid</strong><span>Your chats together: WhatsApp, Messenger, Telegram, Discord, Slack, Google Messages and Element.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-ondeck.svg" width="48" height="48" alt="">
				<span><strong>On Deck</strong><span>What there is to do: notes, starred mail, files and messages, with due dates.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-apps.png" width="48" height="48" alt="">
				<span><strong>Apps</strong><span>More from Flathub or Debian, games from Steam and cloud games. Each store is off until you turn it on.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-settings.svg" width="48" height="48" alt="">
				<span><strong>Settings</strong><span>Wi-Fi, Bluetooth, sound, updates, profiles and privacy, with a search of its own.</span></span>
			</li>
			<li class="albatross-app">
				<img src="/image/albatross/app-security-control.svg" width="48" height="48" alt="">
				<span><strong>Security Control</strong><span>What can be made safer, with the way to each fix. Run the firewall, and see in one place what companies collect through what you have turned on.</span></span>
			</li>
		</ul>
	</div>
</section>

<section class="site-section albatross-dark" aria-labelledby="privacy-title">
	<div class="site-section-inner about-story-grid">
		<div>
			<span class="site-eyebrow">Privacy</span>
			<h2 id="privacy-title">No telemetry. None.</h2>
			<p>Albatross sends nothing about you or how you use it, to us or to anyone else. What it does connect to is written down, so you can check it.</p>
			<div class="price-actions">
				<a class="site-button" href="/Albatross/privacy.php">Read the privacy policy <i class="zmdi zmdi-long-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>

		<ul class="albatross-promises">
			<li><i class="zmdi zmdi-check" aria-hidden="true"></i> No usage statistics, crash reports or ads.</li>
			<li><i class="zmdi zmdi-check" aria-hidden="true"></i> No account with us. Mail, chats and cloud drives are off until you add them, and connect straight to the company behind them.</li>
			<li><i class="zmdi zmdi-check" aria-hidden="true"></i> Every connection the system makes on its own is listed, with how to turn it off.</li>
			<li><i class="zmdi zmdi-check" aria-hidden="true"></i> Pictures that a mail points to elsewhere are never fetched, so a sender cannot tell that you opened it.</li>
			<li><i class="zmdi zmdi-check" aria-hidden="true"></i> The keys you type are never kept. Albatross only listens for Esc.</li>
		</ul>
	</div>
</section>

<section class="site-section albatross-grey" aria-labelledby="stack-title">
	<div class="site-section-inner">
		<div class="site-section-head">
			<span class="site-eyebrow">Under the hood</span>
			<h2 id="stack-title">Debian with a new face</h2>
			<p>The parts are proven, free software, chosen for being light.</p>
		</div>

		<ul class="albatross-stack">
			<li><strong>Debian stable</strong><span>The base</span></li>
			<li><strong>labwc</strong><span>Windows, on Wayland</span></li>
			<li><strong>Qt 6</strong><span>The interface</span></li>
			<li><strong>Firefox ESR</strong><span>The browser</span></li>
			<li><strong>SDL</strong><span>Gamepads</span></li>
			<li><strong>64-bit x86</strong><span>The computers it runs on</span></li>
		</ul>
	</div>
</section>

<section class="site-section albatross-light" aria-labelledby="status-title">
	<div class="site-section-inner">
		<div class="site-section-head">
			<span class="site-eyebrow">Status</span>
			<h2 id="status-title">Made for one family first</h2>
			<p>Albatross is built in small steps. Today it starts from a USB stick on an old laptop and is tried there by its developer.</p>
		</div>

		<ol class="price-steps albatross-steps">
			<li class="albatross-step-now">
				<span class="price-step-number" aria-hidden="true">1</span>
				<h3>The developer <span class="albatross-step-tag">Now</span></h3>
				<p>Every change is tried on a real old computer.</p>
			</li>
			<li>
				<span class="price-step-number" aria-hidden="true">2</span>
				<h3>Family <span class="albatross-step-tag">Next</span></h3>
				<p>An installer, so Albatross can stay on a computer for good.</p>
			</li>
			<li>
				<span class="price-step-number" aria-hidden="true">3</span>
				<h3>Everyone</h3>
				<p>If it turns out well. Broad hardware support and translations come then.</p>
			</li>
		</ol>

		<div class="price-actions">
			<a class="site-button" href="mailto:support@moleant.com?subject=Albatross">Questions? Write to us <i class="zmdi zmdi-long-arrow-right" aria-hidden="true"></i></a>
		</div>
	</div>
</section>

<script src="<?php echo H(Site_Asset_Url("js/albatross-film.js")); ?>" defer></script>

<?php

include __DIR__ . "/../inc/footer.php";
