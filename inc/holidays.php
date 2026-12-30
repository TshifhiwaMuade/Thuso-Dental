<?php
/** Whether a date is one of South Africa's yearly public holidays. */
function is_public_holiday(DateTimeImmutable $date): bool
{
    $fixed = ['01-01', '03-21', '04-27', '05-01', '06-16', '08-09', '09-24', '12-16', '12-25', '12-26'];
    if (in_array($date->format('m-d'), $fixed, true)) {
        return true;
    }
    // When a holiday falls on a Sunday, the Monday after it is one too.
    if ($date->format('N') === '1' && in_array($date->modify('-1 day')->format('m-d'), $fixed, true)) {
        return true;
    }
    $easter = easter_sunday((int) $date->format('Y'));
    return in_array($date->format('Y-m-d'), [
        $easter->modify('-2 days')->format('Y-m-d'), // Good Friday
        $easter->modify('+1 day')->format('Y-m-d'),  // Family Day
    ], true);
}

/** The anonymous Gregorian algorithm, so PHP's optional calendar extension isn't needed. */
function easter_sunday(int $year): DateTimeImmutable
{
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $h = (19 * $a + $b - intdiv($b, 4) - intdiv($b - intdiv($b + 8, 25) + 1, 3) + 15) % 30;
    $l = (32 + 2 * ($b % 4) + 2 * intdiv($c, 4) - $h - $c % 4) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $n = $h + $l - 7 * $m + 114;
    return new DateTimeImmutable(sprintf('%d-%02d-%02d', $year, intdiv($n, 31), $n % 31 + 1));
}
