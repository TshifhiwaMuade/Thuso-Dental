<?php
require __DIR__ . '/inc/bootstrap.php';
http_response_code(404);
$title = 'Page not found';
$description = 'This page doesn’t exist.';
$base = '/'; // the missing address may be in a subfolder
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>Page not found</h1>
    <p>The address may have changed. Try <a href="index.php">the home page</a> or <a href="treatments.php">treatments</a>.</p>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php';
