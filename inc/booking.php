<?php
/**
 * Checks and sends booking requests. A request is emailed, not saved. The server
 * keeps only the form's session and a short-lived record of send times.
 */

require __DIR__ . '/holidays.php';

const TIMES_OF_DAY = ['morning' => 'Morning', 'afternoon' => 'Afternoon', 'any' => 'Any time'];
const VISIT_FOR = ['me' => 'Me', 'other' => 'Someone else'];
const CONTACT_BY = ['call' => 'Phone call', 'whatsapp' => 'WhatsApp', 'email' => 'Email'];

/** One trimmed line of input, with line breaks and control characters removed. */
function input_line(array $post, string $key, int $max): string
{
    $text = is_string($post[$key] ?? null) ? $post[$key] : '';
    $text = mb_scrub($text, 'UTF-8');
    return mb_substr(trim(preg_replace('/[\p{Cc}\s]+/u', ' ', $text)), 0, $max);
}

function read_booking(array $post): array
{
    $note = is_string($post['note'] ?? null) ? mb_scrub($post['note'], 'UTF-8') : '';
    $visit_for = input_line($post, 'visit_for', 20);
    return [
        'treatment' => input_line($post, 'treatment', 40),
        'date'      => input_line($post, 'date', 10),
        'time'      => input_line($post, 'time', 20),
        'visit_for' => $visit_for,
        'patient'   => $visit_for === 'other' ? input_line($post, 'patient', 100) : '',
        'name'      => input_line($post, 'name', 100),
        'phone'     => input_line($post, 'phone', 25),
        'email'     => input_line($post, 'email', 150),
        'contact'   => input_line($post, 'contact', 20),
        'note'      => mb_substr(trim(preg_replace('/[^\P{Cc}\n]/u', '', $note)), 0, 500),
        'consent'   => ($post['consent'] ?? '') === 'yes',
    ];
}

/** @return array<string, string> messages by field name, empty when all is well */
function booking_errors(array $booking, DateTimeImmutable $today): array
{
    $errors = [];
    if (!isset(treatments('booked')[$booking['treatment']])) {
        $errors['treatment'] = 'Choose a treatment.';
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $booking['date']);
    if (!$date || $date->format('Y-m-d') !== $booking['date']) {
        $errors['date'] = 'Choose a date.';
    } elseif ($date <= $today) {
        $errors['date'] = 'Choose a date from tomorrow onwards.';
    } elseif ($date > $today->modify('+6 months')) {
        $errors['date'] = 'Choose a date within the next six months.';
    } else {
        $hours = value(practice('hours'));
        $open = $hours[(int) $date->format('N')] ?? null;
        if ($hours && !$open) {
            $errors['date'] = 'We’re closed on ' . $date->format('l') . 's. Choose another day.';
        } elseif (!practice('open_on_public_holidays') && is_public_holiday($date)) {
            $errors['date'] = 'We’re closed on ' . $date->format('j F') . ', a public holiday. Choose another day.';
        } elseif (in_array($booking['date'], practice('closed_dates'), true)) {
            $errors['date'] = 'We’re closed on ' . $date->format('j F') . '. Choose another day.';
        } elseif ($open && $open[1] <= '13:00' && $booking['time'] === 'afternoon') {
            $errors['time'] = 'We close at ' . $open[1] . ' on ' . $date->format('l') . 's. Choose a morning or another day.';
        }
    }
    if (!isset(TIMES_OF_DAY[$booking['time']])) {
        $errors['time'] = 'Choose a time of day.';
    }
    if (!isset(VISIT_FOR[$booking['visit_for']])) {
        $errors['visit_for'] = 'Tell us who the visit is for.';
    }
    if ($booking['visit_for'] === 'other' && mb_strlen($booking['patient']) < 2) {
        $errors['patient'] = 'Enter the patient’s name.';
    }
    if (mb_strlen($booking['name']) < 2) {
        $errors['name'] = 'Enter your name.';
    }
    $digits = preg_replace('/\D/', '', $booking['phone']);
    if (!preg_match('/^(0|(00)?270?)[1-8]\d{8}$/', $digits)) {
        $errors['phone'] = 'Enter a South African number, such as 071 234 5678.';
    } elseif ($booking['contact'] === 'whatsapp' && !preg_match('/[678]\d{8}$/', $digits)) {
        $errors['phone'] = 'WhatsApp needs a cellphone number. Enter one, or choose another way to reach you.';
    }
    if ($booking['email'] !== '' && !filter_var($booking['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Check the email address.';
    }
    if (!isset(CONTACT_BY[$booking['contact']])) {
        $errors['contact'] = 'Choose how we should contact you.';
    } elseif ($booking['contact'] === 'email' && $booking['email'] === '') {
        $errors['email'] = 'Enter an email address, or choose another way to reach you.';
    }
    if (!$booking['consent']) {
        $errors['consent'] = 'We need your consent to handle this request.';
    }
    return $errors;
}

function booking_message(array $booking): string
{
    $lines = [
        'Treatment' => treatments('booked')[$booking['treatment']]['name'],
        'Preferred' => (new DateTimeImmutable($booking['date']))->format('l j F Y') . ', ' . mb_strtolower(TIMES_OF_DAY[$booking['time']]),
        'Patient'   => $booking['visit_for'] === 'me' ? 'The person who sent this' : $booking['patient'],
        'Sent by'   => $booking['name'],
        'Phone'     => $booking['phone'],
        'Email'     => $booking['email'] ?: 'Not given',
        'Contact by' => CONTACT_BY[$booking['contact']],
        'Note'      => $booking['note'] ?: 'None',
    ];
    $text = "New booking request from the website.\nThis is not confirmed until you have agreed a time with the person who sent it.\n\n";
    foreach ($lines as $label => $line) {
        $text .= "$label: $line\n";
    }
    return $text . "\nThe person who sent this agreed to the privacy notice on " . date('j F Y \a\t H:i') . ".\n";
}

/** @return array{string, string}|null the to and from addresses, or null if either is missing */
function booking_mailboxes(): ?array
{
    $to = value(practice('booking_to'));
    $from = value(practice('booking_from'));
    return $to && $from ? [$to, $from] : null;
}

function send_booking(array $booking): bool
{
    $mailboxes = booking_mailboxes();
    if (!$mailboxes) {
        error_log('Booking not sent: set booking_to and booking_from in content/practice.php');
        return false;
    }
    [$to, $from] = $mailboxes;
    // The treatment stays out of the subject line, where it could show on a locked screen.
    $headers = [
        'From' => mb_encode_mimeheader(practice('name') . ' website', 'UTF-8') . " <$from>",
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if ($booking['email'] !== '') {
        $headers['Reply-To'] = $booking['email'];
    }
    $sent = mail(
        $to,
        mb_encode_mimeheader('Booking request from ' . $booking['name'], 'UTF-8'),
        chunk_split(base64_encode(booking_message($booking))),
        $headers,
        '-f' . $from
    );
    if (!$sent) {
        error_log('Booking not sent: mail() returned false');
    }
    return $sent;
}

/** Where send times are kept. The temporary folder may be shared, so the name says which site a file belongs to. */
function limit_file(string $name): string
{
    return sys_get_temp_dir() . '/booking-' . substr(hash('sha256', __DIR__), 0, 16) . '-' . $name;
}

/** Deletes send times older than an hour. */
function clear_old_limits(): void
{
    foreach (glob(limit_file('*')) ?: [] as $file) {
        if (@filemtime($file) < time() - 3600) {
            @unlink($file);
        }
    }
}

/**
 * Slows down floods from one address. The limit is generous because many
 * phones on the same mobile network can share an address.
 */
function too_many_requests(string $ip): bool
{
    $file = @fopen(limit_file(hash('sha256', __DIR__ . $ip)), 'c+');
    if (!$file) {
        error_log('Booking rate limit: could not write to the temporary folder');
        return false;
    }
    flock($file, LOCK_EX); // held until fclose, so requests sent together are all counted
    $recent = array_filter(
        explode("\n", stream_get_contents($file)),
        fn (string $time): bool => (int) $time > time() - 3600
    );
    $limited = count($recent) >= 20;
    if ($limited) {
        error_log('Booking not sent: rate limit reached');
    } else {
        $recent[] = (string) time();
        rewind($file);
        ftruncate($file, 0);
        fwrite($file, implode("\n", $recent));
    }
    fclose($file);
    return $limited;
}
