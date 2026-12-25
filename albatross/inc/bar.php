<?php

if (!defined("INMOLEANT") || INMOLEANT != "TRUE") {
	die("You may not directly reference this script.");
}

# The bar at the top of every Albatross page: the bird and the three pages. The menu on the left belongs to the whole
# site, and the footer's legal links are Moleant Discover's, so the Albatross pages find each other here.
# A page sets $albatrosspage to "index", "privacy" or "terms" before it includes this file.

$albatrosslinks = array(
	"index" => array("/Albatross/", "Overview"),
	"privacy" => array("/Albatross/privacy.php", "Privacy policy"),
	"terms" => array("/Albatross/termsofuse.php", "Terms of use"),
);
$albatrosspage = isset($albatrosspage) ? $albatrosspage : "";

?>
<nav class="albatross-bar" aria-label="Albatross">
	<div class="site-section-inner albatross-bar-inner">
		<span class="albatross-bar-brand"><img src="/image/albatross/mark-pine.svg" width="28" height="28" alt=""> Albatross</span>
		<ul>
<?php foreach ($albatrosslinks as $key => $link) { ?>
			<li><a href="<?php echo H($link[0]); ?>"<?php echo $albatrosspage === $key ? ' aria-current="page"' : ''; ?>><?php echo H($link[1]); ?></a></li>
<?php } ?>
		</ul>
	</div>
</nav>
