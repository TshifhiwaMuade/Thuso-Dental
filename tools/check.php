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

// Values the site would accept without a word, but that break something.
$wrong = [];
$raw = fn (mixed $field): mixed => $field instanceof Unconfirmed ? $field->value : $field;
foreach (['url', 'facebook'] as $key) {
    $value = $raw(practice($key));
    if ($value !== null && !str_starts_with((string) $value, 'https://')) {
        $wrong[] = "$key: write the full address, starting https://";
    }
}
foreach (['phone', 'whatsapp'] as $key) {
    $value = $raw(practice($key));
    if ($value !== null && !preg_match('/^27[1-8]\d{8}$/', international((string) $value))) {
        $wrong[] = "$key: not one South African number, written like 071 234 5678";
    }
}
$dates = practice('closed_dates');
foreach (is_array($dates) ? $dates : [$dates] as $date) {
    $parsed = is_string($date) ? DateTimeImmutable::createFromFormat('!Y-m-d', $date) : false;
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        $wrong[] = 'closed_dates: ' . var_export($date, true) . " is not a date written as 'YYYY-MM-DD'";
    }
}
if (!is_bool(practice('draft'))) {
    $wrong[] = 'draft: write true or false, without quotes';
}
$wrappable = '/^(street|town|province|postcode|phone|whatsapp|email|facebook|url|hours|access|payment|booking_to|booking_from|reply_time'
    . '|information_officer|booking_kept|team\.\d+\.(name|role|bio|qualifications|practice_number)):/';
foreach (preg_grep($wrappable, $open, PREG_GREP_INVERT) as $line) {
    $wrong[] = strstr($line, ':', true) . ': can’t be wrapped in unconfirmed()';
}
if ($wrong) {
    echo "Fix these in content/practice.php:\n  " . implode("\n  ", $wrong) . "\n";
}

echo $open ? "Still to confirm in content/practice.php:\n  " . implode("\n  ", $open) . "\n" : "Every detail in content/practice.php is confirmed.\n";
if (!value(practice('booking_to')) || !value(practice('booking_from'))) {
    echo "Online booking stays off on the live site until both mailboxes are set.\n";
}
echo "Have the practice approve content/treatments.php and privacy.php before launch.\n";
if (practice('draft')) {
    echo "The site is still a draft and hidden from search engines.\n";
}
exit($wrong || $open || practice('draft') ? 1 : 0);
