<?php
/** Lists what the practice still has to confirm:  php tools/check.php */
require __DIR__ . '/../inc/bootstrap.php';

$open = [];
$walk = function (array $fields, string $path) use (&$walk, &$open): void {
    foreach ($fields as $key => $field) {
        if ($field instanceof Unconfirmed) {
            $open[] = "$path$key: $field->what" . ($field->value === null ? ' (missing)' : ' (needs a check)');
        } elseif (is_array($field)) {
            $walk($field, "$path$key.");
        }
    }
};
$walk(practice(), '');

echo $open ? "Still to confirm in content/practice.php:\n  " . implode("\n  ", $open) . "\n" : "Every detail in content/practice.php is confirmed.\n";
if (!value(practice('booking_to')) || !value(practice('booking_from'))) {
    echo "Online booking stays off on the live site until both mailboxes are set.\n";
}
echo "Have the practice approve content/treatments.php and privacy.php before launch.\n";
if (practice('draft')) {
    echo "The site is still a draft and hidden from search engines.\n";
}
exit($open || practice('draft') ? 1 : 0);
