<?php

# The terms of use of Albatross, the operating system. The terms of this website are /termsofuse.php.
# Governing law and the consumer clause follow those terms, so the two do not contradict each other.
# A public page like /support/: no config.php, no inc/security.php.

define("INMOLEANT", "TRUE");

$pagetitle = "Terms of use - Albatross";
$pagedesc = "The terms for using Albatross, the operating system from Moleant AB.";
$pageclass = "site-main-wide";
$lightpage = TRUE;
$albatrosspage = "terms";

include __DIR__ . "/../inc/header.php";
include __DIR__ . "/inc/bar.php";

?>

<section class="about-hero albatross-hero albatross-hero-small" aria-labelledby="terms-title">
	<div class="site-section-inner">
		<span class="site-eyebrow">Albatross</span>
		<h1 id="terms-title">Terms of use</h1>
		<p class="about-lead">The terms for using Albatross, the operating system. By installing or using it, you accept them.</p>
		<p class="albatross-updated">Last updated 25 December 2026</p>
	</div>
</section>

<section class="site-section albatross-light" aria-label="The terms">
	<div class="site-section-inner">
		<article class="albatross-legal">

			<div class="albatross-summary">
				<h2>In short</h2>
				<ul>
					<li>Albatross is in development. Back up what matters before you try it.</li>
					<li>It is built on free software, which keeps its own licences.</li>
					<li>Services and apps from other companies have their own terms.</li>
					<li>Swedish law applies, and your rights as a consumer are not affected.</li>
				</ul>
			</div>

			<h2>1. About these terms</h2>
			<p>These terms apply to Albatross, the operating system, including its updates. Albatross is made by Moleant AB ("we", "us"), Långholmsgatan 7A, 117 33 Stockholm, Sweden, VAT number SE559197098201.</p>
			<p>This website has its own <a href="/termsofuse.php">terms of use</a>. How Albatross handles your data is described in its <a href="/Albatross/privacy.php">privacy policy</a>.</p>

			<h2>2. A system in development</h2>
			<p>Albatross is not finished. It may contain errors, change between versions, and lack functions you expect. Use it on a computer where nothing important is at risk, and keep a copy of your files elsewhere.</p>
			<p>Putting Albatross on a computer can replace what is on its disk. Back up first.</p>

			<h2>3. Price</h2>
			<p>Albatross is free of charge. Services and apps from others that you use in it may cost money; that is between you and them.</p>

			<h2>4. Free software and licences</h2>
			<p>Albatross is built on Debian and other free and open source software, such as the Linux kernel, labwc, Qt and Firefox. Each part comes with its own licence, and the licences are on the system under <code>/usr/share/doc</code>. Nothing in these terms limits the rights those licences give you.</p>
			<p>The name Albatross, its logo and the icons drawn for it belong to Moleant AB.</p>

			<h2>5. Services and apps from others</h2>
			<p>Albatross lets you use services from other companies, such as Gmail, Outlook, iCloud Mail, Yahoo Mail, WhatsApp, Messenger, OneDrive, Google Drive, Dropbox, Steam and Xbox cloud gaming, and install apps from Flathub and Debian. Each of these has its own terms and privacy policy, which you accept with them, and often needs an account of its own.</p>
			<p>We do not control these services or apps and are not responsible for them, for what they collect, or for changes that stop them from working in Albatross.</p>
			<p>WhatsApp's own view in Albatross connects as a linked device through a program that is not made by Meta. Meta may change or limit how such programs work.</p>
			<p>Names and logos of other companies belong to them. Showing them does not mean that they support Albatross.</p>

			<h2>6. Your part</h2>
			<ul>
				<li>Use Albatross lawfully, and follow the terms of the services you use in it.</li>
				<li>Keep your passwords to yourself. An owner of the computer can add profiles and decide what they may do.</li>
				<li>You decide which apps to install, and you are responsible for them.</li>
			</ul>

			<h2>7. Updates</h2>
			<p>Updates of Albatross and Debian are installed when you choose, under <strong>Settings, About</strong>. Firefox is updated when it starts, unless you turn that off there. An update can change or remove functions.</p>

			<h2>8. No warranty</h2>
			<p>Albatross is provided as it is. To the extent the law allows, we give no warranty that it works without errors, suits a particular purpose, or works on your computer.</p>

			<h2>9. Limitation of liability</h2>
			<p>To the extent the law allows, we are not liable for lost data, lost profit or other indirect loss caused by using Albatross, or by being unable to use it. This does not limit liability that cannot be limited by law, such as for damage caused intentionally or through gross negligence.</p>

			<h2>10. Changes to these terms</h2>
			<p>We may change these terms. The new terms are published here with a new date, and apply from the next version of Albatross you install.</p>

			<h2>11. Governing law</h2>
			<p>These terms are governed by Swedish law. If you are a consumer living in the EU, you also keep the protection that the mandatory law of your country gives you. Disputes may be brought before the courts of Stockholm, or the courts of the EU country where you live.</p>

			<h2>12. Contact</h2>
			<p>Questions about these terms go to <a href="mailto:support@moleant.com?subject=Albatross%20terms">support@moleant.com</a>.</p>

		</article>
	</div>
</section>

<?php

include __DIR__ . "/../inc/footer.php";
