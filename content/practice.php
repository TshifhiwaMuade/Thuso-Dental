<?php
/**
 * Everything specific to this practice lives here and in treatments.php.
 *
 * unconfirmed('value', 'what it is')  a value nobody has checked yet
 * unconfirmed(null, 'what it is')     a value we do not have yet
 *
 * While 'draft' is true, unconfirmed values show with a dotted highlight.
 * Once 'draft' is false they are left off the site completely, so nothing
 * unchecked can go live. To confirm a value, replace unconfirmed(...) with it.
 */
return [
    'draft' => true,

    'name'     => 'Thuso Dental',
    'url'      => unconfirmed(null, 'domain name'),
    'summary'  => 'A family dental practice. Walk in for most things, and book ahead for scaling, whitening, dentures, restorations and orthodontics.',
    'town'     => unconfirmed('Thohoyandou', 'town'),
    'address'  => unconfirmed('12 Church Street, Thohoyandou, Limpopo', 'street address'),
    'phone'    => unconfirmed(null, 'phone number'),      // e.g. '015 000 0000'
    'whatsapp' => unconfirmed(null, 'WhatsApp number'),   // e.g. '071 000 0000'
    'email'    => unconfirmed(null, 'email address'),
    'facebook' => unconfirmed(null, 'Facebook page'),     // full https:// address

    // 1 = Monday ... 7 = Sunday. null means closed.
    'hours' => unconfirmed([
        1 => ['08:00', '17:00'],
        2 => ['08:00', '17:00'],
        3 => ['08:00', '17:00'],
        4 => ['08:00', '17:00'],
        5 => ['08:00', '17:00'],
        6 => ['08:00', '12:00'],
        7 => null,
    ], 'opening hours'),

    'team' => [
        [
            'name'  => 'Dr Ndivhoniswani E. Muade',
            'role'  => 'Head dentist',
            'bio'   => unconfirmed('General dentistry, root canal treatment and restorative work.', 'biography'),
            'reg'   => unconfirmed(null, 'qualifications and HPCSA number'),
            'photo' => unconfirmed(null, 'portrait photo'),  // e.g. 'assets/images/team/n-muade.jpg'
        ],
        [
            'name'  => unconfirmed('Dr Rotshidzwa Muade', 'spelling of name'),
            'role'  => 'Dentist',
            'bio'   => unconfirmed('Check-ups, fillings, orthodontics and children’s dentistry.', 'biography'),
            'reg'   => unconfirmed(null, 'qualifications and HPCSA number'),
            'photo' => unconfirmed(null, 'portrait photo'),
        ],
    ],

    'medical_aids' => unconfirmed(null, 'list of medical aids accepted'),
    'payment'      => unconfirmed(null, 'ways to pay'),
    'access'       => unconfirmed(null, 'parking and wheelchair access'),

    // Where booking requests are sent. Both must be mailboxes on the site's own domain.
    'booking_to'   => unconfirmed(null, 'mailbox for booking requests'),
    'booking_from' => unconfirmed(null, 'sending address'),
    'reply_time'   => unconfirmed('one working day', 'reply time'),

    // Named in the privacy notice, as POPIA requires.
    'information_officer' => unconfirmed(null, 'information officer'),
];
