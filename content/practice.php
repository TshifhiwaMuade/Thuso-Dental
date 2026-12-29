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

    'name'     => 'Thuso Dental Services',
    'tagline'  => 'Smile with pride and talk with confidence.',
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

    'team_photos' => [
        'home'     => 'assets/images/photos/doctors-surgery.jpg',
        'practice' => 'assets/images/photos/doctors.jpg',
    ],
    'team' => [
        [
            'name'           => 'Dr Rotshidzwa Muade',
            'photo'          => 'assets/images/photos/rotshidzwa-muade.jpg',
            'role'           => 'Dentist',
            'qualifications' => 'BDS (SMU)',
            'hpcsa'          => unconfirmed(null, 'HPCSA number'),
            'bio'            => unconfirmed(null, 'short biography'),
        ],
        [
            // BDT is a dental therapy degree. Don't write "dentist" here unless the practice confirms it.
            'name'           => 'Dr Ndivhoniswani Elphus Muade',
            'photo'          => 'assets/images/photos/ndivhoniswani-muade.jpg',
            'role'           => unconfirmed(null, 'professional title'),
            'qualifications' => 'BDT (MEDUNSA), MPhil (Stell), MSc Med (Wits), PhD (UKZN)',
            'hpcsa'          => unconfirmed(null, 'HPCSA number'),
            'bio'            => unconfirmed(null, 'short biography'),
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
