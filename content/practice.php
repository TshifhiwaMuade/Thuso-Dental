<?php
/**
 * Everything specific to this practice lives here and in treatments.php.
 *
 * unconfirmed('value', 'what it is')  a value nobody has checked yet
 * unconfirmed(null, 'what it is')     a value we do not have yet
 *
 * While 'draft' is true, unconfirmed values show with a dotted outline.
 * Once 'draft' is false they are left off the site completely, so nothing
 * unchecked can go live. To confirm a value, replace unconfirmed(...) with it.
 */
return [
    'draft' => true,

    'name'     => 'Thuso Dental Services',
    'tagline'  => 'Smile with pride and talk with confidence.',
    // The big lettering and the slogan on the home page. The slogan ends with the year the practice started.
    'sign'     => 'Thuso',
    'slogan'   => 'Taking care of your smile',
    'founded'  => 1998,
    'url'      => unconfirmed(null, 'domain name'),
    'summary'  => 'A family dental practice in Rustenburg for check-ups, toothache, fillings, extractions, scaling, whitening, dentures and orthodontics.',
    'town'     => 'Rustenburg',
    'address'  => '28 Fatima Bhayat Street, Rustenburg, 0300',
    'phone'    => '079 242 7343',
    'whatsapp' => unconfirmed('079 242 7343', 'WhatsApp number'),
    'email'    => 'thusodental@yahoo.com',
    'facebook' => unconfirmed(null, 'Facebook page'),     // full https:// address

    // 1 = Monday ... 7 = Sunday. null means closed.
    'hours' => [
        1 => ['08:00', '17:00'],
        2 => ['08:00', '17:00'],
        3 => ['08:00', '17:00'],
        4 => ['08:00', '17:00'],
        5 => ['08:00', '17:00'],
        6 => ['08:00', '13:00'],
        7 => null,
    ],
    'open_on_public_holidays' => false,
    // Any other days the practice is closed, as 'YYYY-MM-DD'. Add one-off public holidays, such as election days, here.
    'closed_dates' => [],

    'team_photo' => 'assets/images/photos/doctors.jpg',
    'team' => [
        [
            // BDT is a dental therapy degree. Don't write "dentist" here unless the practice confirms it.
            'name'            => 'Dr Ndivhoniswani Elphus Muade',
            'photo'           => 'assets/images/photos/ndivhoniswani-muade.jpg',
            'role'            => 'Founder',
            'qualifications'  => 'BDT (MEDUNSA), MPhil (Stell), MSc Med (Wits), PhD (UKZN)',
            'practice_number' => '9500022',
            'bio'             => 'Started the practice in 1998.',
        ],
        [
            'name'            => 'Dr Rotshidzwa Muade',
            'photo'           => 'assets/images/photos/rotshidzwa-muade.jpg',
            'role'            => 'Dentist',
            'qualifications'  => 'BDS (SMU)',
            'practice_number' => '1192930',
            'bio'             => 'Joined the practice in 2023.',
        ],
    ],

    'medical_aids' => unconfirmed(null, 'list of medical aids accepted'),
    'payment'      => unconfirmed(null, 'ways to pay'),
    'access'       => unconfirmed(null, 'parking and wheelchair access'),

    // Where booking requests are sent. The sending address must be on the site's own domain.
    'booking_to'   => unconfirmed(null, 'mailbox for booking requests'),
    'booking_from' => unconfirmed(null, 'sending address'),
    'reply_time'   => unconfirmed('one working day', 'reply time'),

    // Named in the privacy notice, as POPIA requires.
    'information_officer' => unconfirmed(null, 'information officer'),
];
