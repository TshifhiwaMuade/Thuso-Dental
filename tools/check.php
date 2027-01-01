<?php
/** Lists what the practice still has to confirm:  php tools/check.php */
// The site hides PHP’s messages, so a typo in content/ has to be shown from here.
try {
    require __DIR__ . '/../inc/bootstrap.php';
    treatments('booked');
} catch (Throwable $error) {
    echo "PHP can’t read {$error->getFile()}, line {$error->getLine()}: {$error->getMessage()}\n";
    exit(1);
}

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
if (!is_array($dates) || !array_is_list($dates)) {
    $wrong[] = 'closed_dates: write a list, like [\'2027-01-01\'], or [] for none';
}
foreach (is_array($dates) ? $dates : [$dates] as $date) {
    $parsed = is_string($date) ? DateTimeImmutable::createFromFormat('!Y-m-d', $date) : false;
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        $wrong[] = 'closed_dates: ' . var_export($date, true) . " is not a date written as 'YYYY-MM-DD'";
    }
}
$time = fn (mixed $t): bool => is_string($t) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $t);
$day = fn (mixed $d): bool => $d === null
    || (is_array($d) && array_keys($d) === [0, 1] && $time($d[0]) && $time($d[1]) && $d[0] < $d[1]);
$hours = $raw(practice('hours'));
if ($hours !== null && !(is_array($hours) && array_keys($hours) === range(1, 7) && count(array_filter($hours, $day)) === 7)) {
    $wrong[] = 'hours: give days 1 to 7 in order, each null or an opening and a later closing time, like [\'08:00\', \'17:00\']';
}
foreach (['email', 'booking_to', 'booking_from'] as $key) {
    $value = $raw(practice($key));
    if ($value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
        $wrong[] = "$key: not an email address";
    }
}
foreach (['draft', 'open_on_public_holidays'] as $key) {
    if (!is_bool(practice($key))) {
        $wrong[] = "$key: write true or false, without quotes";
    }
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
