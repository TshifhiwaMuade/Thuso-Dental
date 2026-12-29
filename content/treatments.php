<?php
/**
 * 'booked' treatments can be requested online. 'walkin' ones cannot.
 * 'paint' is the panel colour, defined in assets/css/theme.css.
 */
return [
    'booked' => [
        'scaling' => [
            'name'  => 'Scaling and polishing',
            'short' => 'Scaling',
            'paint' => 'sky',
            'line'  => 'Hardened tartar removed from above and below the gum line.',
            'what'  => 'Tartar is plaque that has hardened. Brushing can’t shift it, and it irritates the gums until they bleed. We loosen it with an ultrasonic scaler and hand instruments, then polish the teeth smooth.',
            'visit' => 'Heavy build-up is sometimes cleaned over more than one visit. If your gums are tender, ask about numbing.',
            'prep'  => 'Tell us if you take blood thinners, have a heart condition or have been told to take antibiotics before dental work.',
            'after' => 'Teeth can feel sensitive to cold for a few days, and gums may bleed a little when you brush. Keep brushing gently.',
        ],
        'teeth-whitening' => [
            'name'  => 'Teeth whitening',
            'short' => 'Whitening',
            'paint' => 'navy',
            'line'  => 'Lightens natural teeth that have stained or darkened.',
            'what'  => 'A peroxide gel lightens the colour of natural enamel. We examine your teeth first, because decay or gum disease needs treating before any whitening.',
            'visit' => 'We cover your gums to protect them, apply the gel and check the shade as we go. How far teeth lighten differs from person to person.',
            'prep'  => 'Whitening doesn’t change the colour of fillings, crowns or dentures. Tell us about any you have in front, and if you are pregnant or breastfeeding.',
            'after' => 'Some sensitivity is common and usually settles within days. Go easy on coffee, tea, red wine and tobacco afterwards.',
        ],
        'dentures' => [
            'name'  => 'Dentures',
            'short' => 'Dentures',
            'paint' => 'red',
            'line'  => 'Full or partial sets made to fit, plus relines and repairs.',
            'what'  => 'Dentures replace some or all of your teeth. They are made from moulds of your mouth and adjusted until your bite is comfortable.',
            'visit' => 'New dentures take several appointments: moulds, bite, a try-in and the final fitting. We’ll set out the dates with you at the first one.',
            'prep'  => 'Bring any dentures you have now, even broken ones. If teeth have to come out first, we’ll plan the healing time.',
            'after' => 'Expect a few weeks to get used to eating and speaking. Come back if there’s a sore spot, and please don’t file the denture yourself.',
        ],
        'restorations' => [
            'name'  => 'Restorations',
            'short' => 'Restorations',
            'paint' => 'white',
            'line'  => 'Fillings, crowns and bridges for damaged or missing teeth.',
            'what'  => 'A restoration rebuilds a tooth that is decayed, cracked or worn. Small damage usually takes a filling. A weak tooth may need a crown, and a bridge can close a gap.',
            'visit' => 'We numb the tooth, clean out the damage and rebuild it. Crowns and bridges usually need a second visit to fit the finished piece.',
            'prep'  => 'If the tooth hurts now, don’t wait for a booking. Walk in and let us look at it.',
            'after' => 'Wait for the numbness to wear off before you eat, so you don’t bite your cheek. If your bite feels high, come back for an adjustment.',
        ],
        'orthodontics' => [
            'name'  => 'Orthodontics',
            'short' => 'Orthodontics',
            'paint' => 'sky',
            'photo' => ['file' => 'assets/images/photos/braces-model.jpg', 'alt' => 'A model of teeth with metal braces, on the counter at the practice'],
            'line'  => 'Braces and alignment for children, teenagers and adults.',
            'what'  => 'Braces move teeth slowly into a better position, which can make them easier to clean and improve the way you bite.',
            'visit' => 'The first appointment is an assessment. We examine the bite, take any records we need and talk through the options, the likely length of treatment and the cost.',
            'prep'  => 'Have decay treated first. For someone under 18, a parent or guardian needs to come along.',
            'after' => 'Braces need regular adjustment visits, careful brushing and, once they come off, a retainer to hold the result.',
        ],
    ],

    'walkin' => [
        'check-ups' => ['Check-ups', 'An examination of your teeth and gums, for any age.'],
        'childrens-visits' => ['Children’s visits', 'First check-ups, sore teeth and advice on brushing.'],
        'toothache' => ['Toothache', 'Come in as soon as you can. We’ll find the cause and explain what it needs.'],
        'extractions' => ['Extractions', 'For teeth that can’t be saved. If a removal will be complicated, we’ll plan it with you.'],
        'broken-teeth' => ['Broken or knocked-out teeth', 'Come straight in. Hold a knocked-out tooth by the white part, don’t scrub it, and carry it in milk.'],
        'root-canal' => ['Root canal assessment', 'We’ll check whether the tooth can be saved and arrange treatment from there.'],
    ],

    // The lists on the home page. Each line links to that part of the treatments page.
    'groups' => [
        'Stop pain and repair damage' => ['paint' => 'red', 'links' => [
            'toothache' => 'Toothache',
            'restorations' => 'Fillings, crowns and bridges',
            'root-canal' => 'Root canal assessment',
            'extractions' => 'Extractions',
            'broken-teeth' => 'Broken or knocked-out teeth',
        ]],
        'Keep teeth healthy' => ['paint' => 'navy', 'links' => [
            'check-ups' => 'Check-ups',
            'childrens-visits' => 'Children’s visits',
            'scaling' => 'Scaling and polishing',
        ]],
        'Restore your smile' => ['paint' => 'sky', 'links' => [
            'dentures' => 'Dentures',
            'orthodontics' => 'Braces and orthodontics',
            'teeth-whitening' => 'Teeth whitening',
        ]],
    ],
];
