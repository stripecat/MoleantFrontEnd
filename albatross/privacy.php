<?php

# The privacy policy of Albatross, the operating system. It is a summary for the public of docs/privacy.md in the
# albatross repository, which is the full list: when that list changes, change this page too.
#
# This page covers the operating system. Visiting www.moleant.com is covered by /privacy.php and /cookies.php.
# A public page like /support/: no config.php, no inc/security.php.

define("INMOLEANT", "TRUE");

$pagetitle = "Privacy policy - Albatross";
$pagedesc = "Albatross has no telemetry. What the operating system connects to, what stays on your computer, and how to turn things off.";
$pageclass = "site-main-wide";
$lightpage = TRUE;
$albatrosspage = "privacy";

include __DIR__ . "/../inc/header.php";
include __DIR__ . "/inc/bar.php";

?>

<section class="about-hero albatross-hero albatross-hero-small" aria-labelledby="privacy-title">
	<div class="site-section-inner">
		<span class="site-eyebrow">Albatross</span>
		<h1 id="privacy-title">Privacy policy</h1>
		<p class="about-lead">Albatross sends no telemetry, usage statistics or anything like it. This page says what the system connects to, what stays on your computer, and how to turn things off.</p>
		<p class="albatross-updated">Last updated 25 December 2026</p>
	</div>
</section>

<section class="site-section albatross-light" aria-label="The policy">
	<div class="site-section-inner">
		<article class="albatross-legal">

			<div class="albatross-summary">
				<h2>In short</h2>
				<ul>
					<li>Moleant receives no information about you or your computer from Albatross.</li>
					<li>There is no account with us, no ads and no tracking.</li>
					<li>The connections the system makes on its own are listed below, with how to turn them off.</li>
					<li>Services you add, such as mail and chats, connect straight to the company behind them, and that company's own privacy policy applies.</li>
				</ul>
			</div>

			<h2>Who we are</h2>
			<p>Albatross is made by Moleant AB, Långholmsgatan 7A, 117 33 Stockholm, Sweden. Questions about this policy go to <a href="mailto:support@moleant.com?subject=Albatross%20privacy">support@moleant.com</a>.</p>
			<p>This policy covers Albatross, the operating system. Visiting this website is covered by Moleant's <a href="/privacy.php">privacy policy</a> and <a href="/cookies.php">cookie policy</a>.</p>

			<h2>What we collect</h2>
			<p>Nothing. Albatross has no telemetry, usage statistics, crash reports or advertising, and it does not report to Moleant. We do not know who uses it or how.</p>
			<p>If you write to us, we use your message and address only to answer you, as described in Moleant's <a href="/privacy.php">privacy policy</a>.</p>

			<h2>Connections the system makes</h2>
			<p>These are the connections Albatross makes on its own. Web pages you visit and programs you install make their own connections, which Albatross does not control.</p>

			<div class="albatross-table-wrap">
				<table>
					<thead>
						<tr><th scope="col">Connection</th><th scope="col">What for</th><th scope="col">How to turn it off</th></tr>
					</thead>
					<tbody>
						<tr>
							<td>Debian (deb.debian.org, security.debian.org) and GitHub (github.com, raw.githubusercontent.com)</td>
							<td>Updates of Albatross, Debian and Firefox. Only when you press <strong>Check for updates</strong> or <strong>Install</strong>, and when Firefox starts. Nothing about you or the computer is sent.</td>
							<td>Updates when Firefox starts: <strong>Settings, About</strong>. The rest only happens when you ask for it.</td>
						</tr>
						<tr>
							<td>DuckDuckGo, or Google if you choose it</td>
							<td>Search suggestions in the search box on the home screen. What you type there is sent once you have typed two letters or more and pause, also when it is the name of one of your files. No cookies are sent or kept.</td>
							<td><strong>Settings, Search</strong>. On from the start, with DuckDuckGo.</td>
						</tr>
						<tr>
							<td>Debian's time servers (the NTP Pool)</td>
							<td>Keeping the clock right, which secure web pages and sign-in codes depend on. Only the time is asked for.</td>
							<td><strong>Settings, Time and Date</strong>. On from the start.</td>
						</tr>
						<tr>
							<td>Firefox: Mozilla, and Cisco for the OpenH264 video codec</td>
							<td>Among other things protection from harmful sites, certificate checks, and the codec that live video on some web pages needs. Firefox's telemetry, suggestions, tips and AI chat are turned off.</td>
							<td>The codec: in Firefox, <strong>about:addons, Plugins</strong>.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<p>The network itself is handled by Debian's NetworkManager, which does not call out to check whether the internet can be reached. Bluetooth only looks for devices nearby while you search for them in Settings.</p>

			<h2>App stores</h2>
			<p>Each store is off until you turn it on under <strong>Settings, Apps, App stores</strong>. Turning one on contacts nothing; searching and installing do.</p>
			<ul>
				<li><strong>Flathub</strong> (dl.flathub.org): the catalogue and the apps you install. The catalogue is searched on your computer, so your search words are not sent.</li>
				<li><strong>Debian</strong>: the lists of packages and the apps you install, from Debian's own servers.</li>
				<li><strong>Steam</strong>: installed from Flathub. Steam is Valve's own program and connects to Valve whenever it runs, with a Valve account.</li>
				<li><strong>Cloud games</strong>: opens Microsoft's Xbox page in a Firefox profile of its own, with a Microsoft account. Optional cookies are rejected.</li>
			</ul>
			<p>An installed app is made by someone else and makes its own connections. Apps from Flathub only reach the folder <code>~/Albatross</code> of your files. That keeps a well-behaved app away from your accounts, chats and settings, but it is not a guarantee against an app that is made to break out.</p>

			<h2>Services you add</h2>
			<p>Mail, chats and cloud drives are all off until you add them. Once added, Albatross connects straight to the company behind each one, always encrypted, and does not pass anything on to us. The company can collect data about its users under its own privacy policy, which Albatross does not control.</p>
			<ul>
				<li><strong>Mail</strong>: Gmail (Google), Outlook (Microsoft), iCloud Mail (Apple) and Yahoo Mail. Albatross looks for new mail every 5 minutes. Pictures that a mail points to elsewhere are never fetched, so a sender cannot see that you opened it.</li>
				<li><strong>Cloud drives</strong>: OneDrive (Microsoft), Google Drive, Dropbox and Proton Drive, only while you use them.</li>
				<li><strong>Chats</strong>: WhatsApp and Messenger (Meta), Telegram, Discord, Slack, Google Messages and Element. With <strong>Show new messages on the home screen</strong> on, which it is from the start, the chats you have added connect when Albatross starts. It can be turned off in Settings.</li>
			</ul>
			<p>WhatsApp can be linked to Albatross as a device, as with WhatsApp on a computer. Meta then learns that a device called Albatross is linked, with your phone number, network address and when it is connected. Albatross does not say that you are online or typing. Pictures you send are redrawn first, so details the camera noted, such as where the picture was taken, do not go with them.</p>
			<p>Signing in to Outlook, Google and the cloud drives happens on the company's own page in the browser, so Albatross never sees that password.</p>

			<h2>What stays on your computer</h2>
			<p>Albatross keeps the following on your computer and sends it nowhere. Each profile has its own, in its own home folder, closed to the other profiles.</p>
			<ul>
				<li>Profile names and a salted hash of each password, never the password itself.</li>
				<li>Passwords and sign-in tokens for the mail, chats and cloud drives you add. Only your profile can read them.</li>
				<li>WhatsApp's keys, your chats and the pictures you have looked at or sent.</li>
				<li>On Deck, your settings, and your signature for mail.</li>
				<li>Wi-Fi passwords, kept by the system and shared by all profiles.</li>
				<li>A log of what Albatross and its programs report, in the system's journal.</li>
			</ul>
			<p>Albatross does not encrypt these files. An administrator of the computer, or anyone who takes the disk, can read them. Keep that in mind on a shared computer.</p>
			<p>The keys you type are not kept or sent. A small helper reads the keyboard only to notice when Esc is held, throws every other key away at once, and has no network.</p>
			<p>Removing an account removes its password or tokens. Unlinking WhatsApp removes its keys, chats and pictures.</p>

			<h2>The full list</h2>
			<p>This page is a summary. The full, technical list of connections and stored files is kept with the source code of Albatross, and says which parts have not yet been checked against the actual network traffic. Ask us for it at <a href="mailto:support@moleant.com?subject=Albatross%20privacy">support@moleant.com</a>.</p>

			<h2>Your rights</h2>
			<p>Since Moleant receives no personal data through Albatross, we have nothing about you from it to show, correct or remove. What is on your computer is yours to remove: remove the account in Settings, or the profile. For mail, chats and cloud drives, ask the company behind the service. You can always complain to the Swedish Authority for Privacy Protection (IMY).</p>

			<h2>Changes</h2>
			<p>When Albatross starts connecting to something new, it is added here first, and the date at the top changes.</p>

		</article>
	</div>
</section>

<?php

include __DIR__ . "/../inc/footer.php";
