<?php
declare(strict_types=1);

date_default_timezone_set('Africa/Johannesburg');

/** A value from content/practice.php that is missing or has not been checked. */
final class Unconfirmed
{
    public function __construct(public readonly mixed $value, public readonly string $what) {}
}

function unconfirmed(mixed $value, string $what): Unconfirmed
{
    return new Unconfirmed($value, $what);
}

function practice(?string $key = null): mixed
{
    static $practice = null;
    $practice ??= require __DIR__ . '/../content/practice.php';
    return $key === null ? $practice : $practice[$key];
}

function treatments(string $kind): array
{
    static $treatments = null;
    $treatments ??= require __DIR__ . '/../content/treatments.php';
    return $treatments[$kind];
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** The usable value: unconfirmed ones count only while the site is a draft. */
function value(mixed $field): mixed
{
    if ($field instanceof Unconfirmed) {
        return practice('draft') ? $field->value : null;
    }
    return $field;
}

/** Whether a page should show this field at all. */
function shows(mixed $field): bool
{
    return value($field) !== null || ($field instanceof Unconfirmed && practice('draft'));
}

/** The field as HTML, marked if it still needs checking. */
function field(mixed $field): string
{
    if (!$field instanceof Unconfirmed) {
        return e((string) $field);
    }
    if (!practice('draft')) {
        return '';
    }
    return $field->value === null
        ? '<span class="tbc">' . e($field->what) . ' to come</span>'
        : '<span class="tbc" title="Please confirm: ' . e($field->what) . '">' . e((string) $field->value) . '</span>';
}

/** A South African number in international form: 015 123 4567 becomes 27151234567. */
function international(string $number): string
{
    return preg_replace('/^0/', '27', preg_replace('/\D/', '', $number));
}

function phone_link(): string
{
    $phone = value(practice('phone'));
    return $phone === null
        ? field(practice('phone'))
        : '<a href="tel:+' . e(international($phone)) . '">' . field(practice('phone')) . '</a>';
}

function whatsapp_link(): string
{
    $number = value(practice('whatsapp'));
    return $number === null
        ? field(practice('whatsapp'))
        : '<a href="https://wa.me/' . e(international($number)) . '">' . field(practice('whatsapp')) . '</a>';
}

/** Opening hours with neighbouring days that match joined up: ['Monday to Friday' => '08:00 to 17:00']. */
function hours_by_range(): array
{
    $days = [1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $groups = [];
    foreach (value(practice('hours')) ?? [] as $day => $times) {
        $text = $times ? "$times[0] to $times[1]" : 'Closed';
        $last = array_key_last($groups);
        if ($last !== null && $groups[$last]['text'] === $text) {
            $groups[$last]['to'] = $days[$day];
        } else {
            $groups[] = ['from' => $days[$day], 'to' => $days[$day], 'text' => $text];
        }
    }
    $ranges = [];
    foreach ($groups as $group) {
        $label = $group['from'] === $group['to'] ? $group['from'] : "$group[from] to $group[to]";
        $ranges[$label] = $group['text'];
    }
    return $ranges;
}

/** A link to the address on Google Maps, or nothing while there is no address. */
function map_link(string $class = ''): string
{
    $address = value(practice('address'));
    if ($address === null) {
        return '';
    }
    $class = $class === '' ? '' : ' class="' . e($class) . '"';
    return "<a$class href=\"https://www.google.com/maps/search/?api=1&amp;query="
        . rawurlencode(practice('name') . ', ' . $address) . '">Get directions</a>';
}

function hours_table(): string
{
    if (!shows(practice('hours'))) {
        return '';
    }
    $class = practice('hours') instanceof Unconfirmed ? 'hours tbc-block' : 'hours';
    $rows = '';
    foreach (hours_by_range() as $days => $times) {
        $rows .= '<div><dt>' . e($days) . '</dt><dd>' . e($times) . '</dd></div>';
    }
    if (!practice('open_on_public_holidays')) {
        $rows .= '<div><dt>Public holidays</dt><dd>Closed</dd></div>';
    }
    return "<dl class=\"$class\">$rows</dl>";
}

/** When to skip us and go to a hospital. */
function emergency_notice(): string
{
    return '<p class="emergency"><strong>Go to a hospital, not to us,</strong> if swelling makes it hard to breathe or swallow, '
        . 'or if bleeding won’t stop. Call 112 from a cellphone or 10177 for an ambulance.</p>';
}

require __DIR__ . '/structured-data.php';
