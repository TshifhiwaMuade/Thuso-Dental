<?php
/** The practice's confirmed details in the form search engines read (schema.org). */
function structured_data(): string
{
    $confirmed = fn (string $key): mixed => practice($key) instanceof Unconfirmed ? null : practice($key);

    $hours = [];
    foreach ($confirmed('hours') ?? [] as $day => $times) {
        if ($times) {
            $hours[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => WEEKDAYS[$day], 'opens' => $times[0], 'closes' => $times[1]];
        }
    }
    $phone = $confirmed('phone');
    $address = address() instanceof Unconfirmed ? null : address();

    return json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Dentist',
        'name' => practice('name'),
        'description' => practice('summary'),
        'foundingDate' => (string) practice('founded'),
        'url' => $confirmed('url'),
        'telephone' => $phone ? '+' . international($phone) : null,
        'email' => $confirmed('email'),
        'address' => $address ? array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => practice('street'),
            'addressLocality' => practice('town'),
            'addressRegion' => $confirmed('province'),
            'postalCode' => practice('postcode'),
            'addressCountry' => 'ZA',
        ]) : null,
        'openingHoursSpecification' => $hours ?: null,
        'sameAs' => $confirmed('facebook'),
    ]), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
}
