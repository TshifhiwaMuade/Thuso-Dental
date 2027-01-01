<?php
/**
 * Patients can walk in for everything. 'booked' treatments take longer, so they can also be requested online.
 */
return [
    'booked' => [
        'scaling' => [
            'name'  => 'Scaling and polishing',
            'short' => 'Scaling',
            'line'  => 'Hardened tartar removed from above and below the gum line.',
            'what'  => 'Tartar is plaque that has hardened. Brushing can’t shift it, and it irritates the gums and can make them bleed. We loosen it with an ultrasonic scaler and hand instruments, then polish the teeth smooth.',
            'visit' => 'Heavy build-up is sometimes cleaned over more than one visit. If your gums are tender, ask about numbing.',
            'prep'  => 'Tell us if you take blood thinners, have a heart condition or have been told to take antibiotics before dental work. Don’t stop any medicine unless a doctor or dentist tells you to.',
            'after' => 'Teeth can feel sensitive to cold for a few days, and gums may bleed a little when you brush. Keep brushing gently.',
        ],
        'teeth-whitening' => [
            'name'  => 'Teeth whitening',
            'short' => 'Whitening',
            'line'  => 'Lightens natural teeth that have stained or darkened.',
            'what'  => 'A peroxide gel lightens the colour of natural enamel. We examine your teeth first, because decay or gum disease needs treating before any whitening.',
            'visit' => 'We cover your gums to protect them, apply the gel and check the shade as we go. How far teeth lighten differs from person to person.',
            'prep'  => 'Tell us about any fillings, crowns or dentures you have in front, because whitening doesn’t change their colour. We don’t advise whitening if you are pregnant, breastfeeding or under 18.',
            'after' => 'Some sensitivity is common and usually settles within days. Go easy on coffee, tea, red wine and tobacco afterwards.',
        ],
        'dentures' => [
            'name'  => 'Dentures',
            'short' => 'Dentures',
            'line'  => 'Full or partial sets made to fit, plus repairs and refitting loose ones.',
            'what'  => 'Dentures replace some or all of your teeth. They are made from moulds of your mouth and adjusted until your bite is comfortable.',
            'visit' => 'New dentures take several appointments: moulds of your mouth, checking your bite, a trial fitting and the final fitting. We’ll set out the dates with you at the first one.',
            'prep'  => 'Bring any dentures you have now, even broken ones. If teeth have to come out first, we’ll plan the healing time.',
            'after' => 'Expect a few weeks to get used to eating and speaking. Come back if there’s a sore spot, and please don’t file the denture yourself.',
        ],
        'restorations' => [
            'name'  => 'Fillings, crowns and bridges',
            'short' => 'Fillings and crowns',
            'line'  => 'Rebuilds damaged teeth or closes a gap left by a missing one.',
            'what'  => 'We rebuild a tooth that is decayed, cracked or worn. Small damage usually takes a filling. A weak tooth may need a crown, and a bridge can close a gap.',
            'visit' => 'We numb the tooth if needed, clean out the damage and rebuild it. Crowns and bridges usually need a second visit to fit the finished piece.',
            'prep'  => 'If the tooth hurts now, don’t wait for a booking. Walk in and let us look at it.',
            'after' => 'Wait for the numbness to wear off before you eat, so you don’t bite your cheek. If the tooth feels too high when you bite, come back for an adjustment.',
        ],
        'orthodontics' => [
            'name'  => 'Braces and orthodontics',
            'short' => 'Braces',
            'line'  => 'Moves teeth into a better position for children, teenagers and adults.',
            'what'  => 'Braces move teeth slowly into a better position, which can make them easier to clean and improve the way you bite.',
            'visit' => 'You’ll see Dr Rotshidzwa Muade Jnr. The first appointment is an assessment. He examines the bite, takes any records he needs and talks through the options, the likely length of treatment and the cost.',
            'prep'  => 'Have decay treated first. For someone under 18, a parent or guardian needs to come along.',
            'after' => 'Braces need regular adjustment visits, careful brushing and, once they come off, a retainer, which you wear to keep the teeth in place.',
        ],
    ],

    'walkin' => [
        'check-ups' => ['Check-ups', 'An examination of your teeth and gums, for any age.'],
        'childrens-visits' => ['Children’s visits', 'First check-ups, sore teeth and advice on brushing.'],
        'toothache' => ['Toothache', 'Come in as soon as you can. We’ll find the cause and explain what it needs.'],
        'extractions' => ['Extractions', 'For teeth that can’t be saved. Tell us first if you take blood thinners, but don’t stop any medicine unless a doctor or dentist tells you to. If a removal will be complicated, we’ll plan it with you.'],
        'broken-teeth' => ['Broken or knocked-out teeth', 'Come straight in, or call us on the way. Hold a knocked-out adult tooth by the white part. If it’s dirty, rinse it gently in milk, and don’t scrub it. If it goes back in easily, put it back and bite gently on a clean cloth. If not, carry it in milk. Never put a baby tooth back.'],
        'root-canal' => ['Root canal assessment', 'A root canal cleans out the inside of a tooth so you can keep it. We’ll check whether yours can be saved and arrange treatment from there.'],
    ],

    // The three lists on the home page. Each line links to that part of the treatments page.
    'groups' => [
        'Everyday care' => [
            'check-ups' => 'Check-ups',
            'childrens-visits' => 'Children’s visits',
            'scaling' => 'Scaling and polishing',
        ],
        'Pain and repair' => [
            'toothache' => 'Toothache',
            'restorations' => 'Fillings, crowns and bridges',
            'root-canal' => 'Root canal assessment',
            'extractions' => 'Extractions',
            'broken-teeth' => 'Broken or knocked-out teeth',
        ],
        'Restoring your smile' => [
            'dentures' => 'Dentures',
            'orthodontics' => 'Braces and orthodontics',
            'teeth-whitening' => 'Teeth whitening',
        ],
    ],
];
