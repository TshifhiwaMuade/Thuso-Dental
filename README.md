# Thuso Dental website

A small PHP site for Thuso Dental. There is no build step, framework or database, so it runs on ordinary xneelo web hosting. It needs PHP 8.1 or newer with the mbstring extension.

Patients can request a booking for five longer treatments only: scaling and polishing, teeth whitening, dentures, fillings, crowns and bridges, and braces and orthodontics. Booking is optional: patients can walk in for anything, but may wait.

## Where things are

| Change this | In this file |
| --- | --- |
| Address, phone, hours, team, photos, mailboxes. The braces and orthodontics text in `content/treatments.php` also names a doctor | `content/practice.php` |
| Medical aid logos: put the image in `assets/images/medical-aids/` and set that aid’s `logo` to its path | `content/practice.php` |
| Treatments and which ones can be booked | `content/treatments.php` |
| Colours and typefaces | `assets/css/theme.css` |
| Layout | `assets/css/site.css` |
| Header, menu and footer | `inc/header.php`, `inc/footer.php`, `assets/js/menu.js` |
| Doctor profiles and contact block | `inc/team.php`, `inc/contact-details.php` |
| Headlines and page text | `index.php`, `about.php`, `treatments.php`, `contact.php`, `privacy.php` |
| Booking rules and email | `inc/booking.php` |

## Draft and live

Details nobody has checked are wrapped in `unconfirmed(...)`. In draft mode they show with a dotted outline. In live mode they are left out, so an unchecked address or phone number can't be published by accident.

`php tools/check.php` lists what is still open.

## Look at it locally

```bash
php -S localhost:8000
```

`php tools/build-preview.php preview-folder` writes a plain HTML copy to show someone. Its booking form sends nothing.

## Going live on xneelo

1. Register the domain and hosting, and choose PHP 8.3 or newer in the control panel.
2. Create two mailboxes on the domain, one to receive bookings and one to send from.
3. Fill in `content/practice.php`, including `booking_to`, `booking_from` and `url`, then set `draft` to `false`.
4. Have the practice read the treatment text and the privacy notice.
5. Upload everything except `.git`, `tools` and `README.md` to the site's public folder. Include the `.htaccess` files, which file managers often hide.
6. Once the SSL certificate works, turn on the HTTPS lines in `.htaccess`.
7. Send a test booking and check that it arrives, including in the spam folder. If it doesn't, ask xneelo support about sending mail from PHP. Also check that an `http://` address redirects to `https://`.
8. Add a `sitemap.xml` with the site's page addresses and submit it in Google Search Console.

If every page gives a 500 error, remove the `Options -Indexes` line from `.htaccess`.

## Content rules for dentists

HPCSA rules forbid canvassing and touting. Leave out testimonials, star ratings, discounts, guarantees and words like "best". Use patient photos only with written consent.

## Booking requests

A request is emailed and the website keeps no copy of it. The server does keep a session for the form and, to limit spam, a record of send times under a coded form of the sender’s internet address, cleared after an hour the next time anyone opens the booking page. The practice contacts the person who sent it to agree on the time, so the form never promises a slot. The email names the treatment, which is health information under POPIA, so limit who can open that mailbox.

## Using this for another business

1. Copy the repository and replace the two files in `content/`.
2. Give it its own colours, typefaces and the `logo.png` and `icon.png` files in `assets/images`.
3. Rework the home page sections so they suit that business and what its customers look for first.
4. Rewrite the page text and check which advertising rules apply to that profession.
