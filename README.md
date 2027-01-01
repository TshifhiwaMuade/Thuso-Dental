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

## Closed days

Public holidays are handled by `open_on_public_holidays`. Add any other closed day, such as an election day, to `closed_dates` as `'YYYY-MM-DD'`, and the form will refuse it.

## Updating the site

1. Edit a copy of the file and keep the working one.
2. Write apostrophes as `’`. A straight one can break the whole site.
3. Run `php tools/check.php` before you upload.
4. Upload only the files you changed, not `.htaccess`: the one on the server may have lines turned on that yours doesn’t.
5. Open every page. If one is blank or stops partway, put the old file back, then read the error log in the xneelo control panel ([how](https://xneelo.co.za/help-centre/control-panel/how-to-view-your-error-logs-in-the-xneelo-control-panel/)).

A new treatment that can be booked also needs a drawing at `assets/images/treatments/<slug>.svg` and an entry in `groups` in `content/treatments.php`.

## Look at it locally

```bash
php -S localhost:8000
```

`php tools/build-preview.php preview` writes a plain HTML copy to show someone. Its booking form sends nothing.

## Going live on xneelo

1. Register the domain and hosting, and choose PHP 8.3 or newer in the control panel.
2. Get the SSL certificate first ([how](https://xneelo.co.za/help-centre/website/activate-ssl/)).
3. Create two mailboxes on the domain, one to receive bookings and one to send from. Forward the sending one (`booking_from`) to a mailbox staff read, because bounced bookings come back to it.
4. Fill in `content/practice.php`, including `booking_to`, `booking_from` and `url` (with `https://`). Clear everything `php tools/check.php` lists, then set `draft` to `false`. Anything left unconfirmed disappears from the live site.
5. Have the practice read the treatment text and the privacy notice.
6. Check these with the practice: that its information officer is registered with the Information Regulator, and that it has a PAIA manual, linked in the footer (`inc/footer.php`).
7. Upload to `public_html`. Include the `.htaccess` files, which file managers often hide. Don’t upload `.git`, `.gitignore`, `preview`, `tools` or `README.md`.
8. Turn on the HTTPS lines in `.htaccess`. Then send one of `www` and no `www` to the other, whichever `url` uses, by adding this under them (here to `www`, with your domain):

   ```
   RewriteCond %{HTTP_HOST} ^example\.co\.za$ [NC]
   RewriteRule ^ https://www.example.co.za%{REQUEST_URI} [R=301,L]
   ```

9. Send a test booking and check that it arrives, including in the spam folder. If it doesn't, ask xneelo support about sending mail from PHP. Also check that an `http://` address redirects to `https://`.
10. Add a `sitemap.xml` with the site's page addresses and submit it in Google Search Console.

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
