<?php 
	$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); 
	if ($base === '/') $base = '';
?>
<?php
// phone-generator/index.php
// Refactored: use raw q= when querying (no redirect), but still serve pretty URLs when visited directly.

require_once("includes/config.php");
require_once("includes/helpers.php");

require_once("includes/inputs.php");
require_once("includes/routes.php");

require_once("includes/export.php");
require_once("includes/seo.php");


require_once("includes/flag.php");

  
// ---------- HTML Output ----------
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?= htmlspecialchars($page_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($meta_desc) ?>" />
<link rel="canonical" href="http://<?= htmlspecialchars($canonical) ?>" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= $base; ?>/assets/css/claim-form.css">
<link rel="stylesheet" href="<?= $base; ?>/assets/css/side-bar.css">
<link rel="stylesheet" href="<?= $base; ?>/assets/css/option-panel.css">
<?php include 'components/seo-json.php'; ?>
<script>
  window.APP_CONFIG = Object.freeze({
    BASE_PATH: "<?= $base ?>",
    API_ROOT: "<?= $base ?>/api"
  });
</script>
</head>
<body>


<div class="container-fluid">

<?php include 'components/hero.php'; ?>
<?php //include 'components/form.php'; ?>


<?php include 'components/overview.php'; ?>
<?php include 'components/claim-form.php'; ?>
</div>
<?php include 'components/script.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base; ?>/assets/js/lazy-loader.js"></script>
<script src="<?= $base; ?>/assets/js/carousel-and-sticky-nav.js"></script>
<script src="<?= $base; ?>/assets/js/category-autosuggest.js"></script>
<script src="<?= $base; ?>/assets/js/option-panel.js"></script>
<script src="<?= $base; ?>/assets/js/side-bar.js"></script>
<script src="<?= $base; ?>/assets/js/claim-form.js"></script>
</body>
</html>
