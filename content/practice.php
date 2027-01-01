<?php
/**
 * This practice’s details live here, its treatments in treatments.php.
 *
 * unconfirmed('value', 'what it is')  a value nobody has checked yet
 * unconfirmed(null, 'what it is')     a value we do not have yet
 *
 * While 'draft' is true, unconfirmed values show with a dotted outline.
 * Once 'draft' is false they are left off the site completely, so nothing
 * unchecked can go live. To confirm a value, replace unconfirmed(...) with it.
 *
 * Only these can be wrapped: street, town, province, postcode, phone, whatsapp, email, facebook,
 * url, hours (the whole block), access, payment, booking_to, booking_from, reply_time,
 * information_officer, booking_kept, and a team member’s name, role, bio, qualifications and
 * practice_number. Wrapping anything else breaks the site.
 * Write apostrophes inside values as ’ (a straight one breaks the file).
 */
return [
    'draft' => true,

    'name'     => 'Thuso Dental Services',
    'tagline'  => 'Smile with pride and talk with confidence.',
    // The home page headline: the slogan, then "since" and the year the practice started.
    'slogan'   => 'Taking care of your smile',
    'founded'  => 1994,
    'url'      => unconfirmed(null, 'domain name'),       // full address, e.g. https://www.example.co.za
    'summary'  => 'A family dental practice in Rustenburg for check-ups, toothache, fillings, extractions, scaling, whitening, dentures and braces.',
    // The practice's story on the About us page, one line per paragraph.
    'story'    => [
        'Thuso Dental Services is a family-run practice in Rustenburg, started in 1994. We’ve been looking after people’s teeth ever since, from small children at their first check-up to grandparents who need dentures.',
        'If something hurts, come in. You never need a booking to see us. We’ll find out what’s causing the problem, talk you through how it can be treated, and go over the cost with you before we start.',
        'Some treatments take longer: scaling, whitening, dentures, fillings, crowns, bridges and braces. You can walk in for those too, but you may have to wait. If you’d rather not wait, book a time before you come.',
    ],
    'town'     => 'Rustenburg',
    'province' => 'North West',
    'street'   => '28 Fatima Bhayat Street',
    'postcode' => '0300',
    'phone'    => '079 242 7343',
    'whatsapp' => '079 242 7343',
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
    'team_photo_alt' => 'Dr Rotshidzwa Muade Jnr and Dr Elphus Muade Snr in the surgery',
    // The short version on the home page.
    'team_intro' => 'Dr Elphus Muade Snr started the practice in 1994, straight after South Africa’s first democratic election. Dr Rotshidzwa Muade Jnr joined in 2023, the second generation of the family to look after patients here.',
    'team' => [
        [
            // BDT is a dental therapy degree. Don't write "dentist" here unless the practice confirms it.
            'name'            => 'Dr Elphus Muade Snr',
            'photo'           => 'assets/images/photos/elphus-muade.jpg',
            'role'            => 'Founder',
            'qualifications'  => 'BDT (MEDUNSA), MPhil (Stell), MSc Med (Wits), PhD (UKZN)',
            'practice_number' => '9500022',
            'bio'             => 'Dr Elphus Muade Snr worked in government hospitals before going into private practice. Under apartheid, laws that favoured a chosen few did not allow him to practise in town. Straight after South Africa’s first democratic election, in 1994, he started his own practice. He has been in private practice for more than 30 years and still treats patients here. Over the years he has watched his young patients grow up. Some of them are parents now, and they bring their own children to him.',
        ],
        [
            'name'            => 'Dr Rotshidzwa Muade Jnr',
            'photo'           => 'assets/images/photos/rotshidzwa-muade.jpg',
            'role'            => 'Dentist',
            'qualifications'  => 'BDS (SMU)',
            'practice_number' => '1192930',
            'bio'             => 'Dr Rotshidzwa Muade Jnr is the second generation of his family to look after patients at this practice. He studied dentistry at Sefako Makgatho Health Sciences University, joined in 2023 and has brought new energy to the work. If you or your child needs braces, he’s the one you’ll see. We’re a family taking care of families in Rustenburg, whether yours has been coming for years or this is your first visit.',
        ],
    ],

    'payment'      => 'You can pay with your medical aid, cash or card.',
    // Some of the medical aids we accept, for the home page. Empty the list to remove that section.
    // With logo set to null, the name shows as text.
    'medical_aids' => [
        ['name' => 'Discovery Health Medical Scheme', 'logo' => 'assets/images/medical-aids/discovery.svg'],
        ['name' => 'GEMS', 'logo' => 'assets/images/medical-aids/gems.png'],
        ['name' => 'Bonitas', 'logo' => 'assets/images/medical-aids/bonitas.png'],
        ['name' => 'Polmed', 'logo' => 'assets/images/medical-aids/polmed.png'],
        ['name' => 'LA Health', 'logo' => 'assets/images/medical-aids/la-health.svg'],
        ['name' => 'Momentum Medical Scheme', 'logo' => 'assets/images/medical-aids/momentum.svg'],
        ['name' => 'Bestmed', 'logo' => 'assets/images/medical-aids/bestmed.svg'],
        ['name' => 'Bankmed', 'logo' => 'assets/images/medical-aids/bankmed.png'],
        ['name' => 'Medihelp', 'logo' => 'assets/images/medical-aids/medihelp.png'],
        ['name' => 'Medshield', 'logo' => 'assets/images/medical-aids/medshield.png'],
    ],
    'access'       => 'Parking available. Wheelchair accessible.',

    // Where booking requests are sent. The sending address must be on the site's own domain.
    'booking_to'   => unconfirmed(null, 'mailbox for booking requests'),
    'booking_from' => unconfirmed(null, 'sending address'),
    'reply_time'   => unconfirmed('one working day', 'reply time'),
    // For the privacy notice, e.g. 'six months'.
    'booking_kept' => unconfirmed(null, 'how long booking emails are kept'),

    // Named in the privacy notice, as POPIA requires.
    'information_officer' => unconfirmed(null, 'information officer'),
];
