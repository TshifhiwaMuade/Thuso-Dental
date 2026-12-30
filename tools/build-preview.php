<?php
/**
 * Writes a click-through copy of the site as plain HTML, to show a client
 * before there is any hosting. The booking form in it sends nothing.
 *
 *   php tools/build-preview.php /path/to/output
 */
$out = $argv[1] ?? exit("Usage: php tools/build-preview.php <output folder>\n");
$root = dirname(__DIR__);
@mkdir($out, 0777, true);

$script = <<<'JS'
<script>
{
  const pick = document.getElementById('treatment-' + location.hash.slice(1));
  if (pick) pick.checked = true;
  const form = document.querySelector('form');
  form?.addEventListener('submit', event => {
    event.preventDefault();
    const note = document.createElement('p');
    note.className = 'problem';
    note.setAttribute('role', 'status');
    note.textContent = 'This is a preview, so nothing was sent. On the live site the practice would now receive this request.';
    form.querySelector('.problem')?.remove();
    form.prepend(note);
    note.scrollIntoView({block: 'center'});
  });
}
</script>
JS;

foreach (['index', 'about', 'treatments', 'contact', 'book', 'privacy'] as $page) {
    $code = '$_SERVER["REQUEST_METHOD"]="GET";$_SERVER["SCRIPT_NAME"]="/' . $page . '.php";require ' . var_export("$root/$page.php", true) . ';';
    exec(escapeshellarg(PHP_BINARY) . ' -d display_errors=stderr -r ' . escapeshellarg($code), $lines, $status);
    if ($status !== 0) {
        exit("Could not render $page.php\n");
    }
    $html = implode("\n", $lines);
    $lines = [];
    // A page opened from disk can't preload fonts, so leave that to the stylesheet.
    $html = preg_replace('/<link rel="preload"[^>]*>\n?/', '', $html);
    $html = preg_replace('/href="book\.php\?for=([a-z-]+)"/', 'href="book.html#$1"', $html);
    $html = preg_replace('/(href|action)="([a-z]+)\.php/', '$1="$2.html', $html);
    file_put_contents("$out/$page.html", str_replace('</body>', "$script\n</body>", $html));
}

$assets = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/assets", FilesystemIterator::SKIP_DOTS));
foreach ($assets as $file) {
    $target = $out . substr($file->getPathname(), strlen($root));
    @mkdir(dirname($target), 0777, true);
    copy($file->getPathname(), $target);
}
echo "Preview written to $out\n";
