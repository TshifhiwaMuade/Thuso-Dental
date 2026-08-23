# Thuso Dental — website template

A single-page website template for Thuso Dental, built with plain HTML/CSS
(no build step, no framework) so it can be hosted anywhere, including
Xneelo shared hosting.

## Folder structure

```
thuso-dental/
├── index.html                        ← the website
├── contact.php                       ← contact form handler (PHP mail())
├── README.md
└── assets/
    └── images/
        ├── hero/
        │   └── hero-placeholder.svg      ← homepage hero image
        ├── procedures/
        │   ├── cleaning-checkup.svg
        │   ├── braces-orthodontics.svg
        │   ├── fillings-restorations.svg
        │   ├── root-canal.svg
        │   ├── tooth-extractions.svg
        │   └── paediatric-dentistry.svg
        └── providers/
            ├── dr-ndivhoniswani-muade.svg
            └── dr-rotshidzwa-muade.svg
```

## Replacing the placeholder graphics with real photos

Every image on the site currently points to a `.svg` illustration in
`assets/images/...`. To swap in a real photo:

1. Add your photo to the matching folder (`hero`, `procedures`, or
   `providers`) — JPG or PNG both work. Recommended sizes:
   - **Hero image:** portrait, roughly 960×1200px (4:5 ratio)
   - **Procedure photos:** landscape, roughly 800×600px (4:3 ratio)
   - **Provider photos:** square, roughly 800×800px (1:1 ratio)
2. Open `index.html` and find the matching `<img src="...">` tag — a quick
   search (Ctrl/Cmd+F) for the filename (e.g. `cleaning-checkup.svg`) will
   take you straight to it.
3. Update the `src` attribute to point at your new file, e.g.:
   ```html
   <!-- before -->
   <img src="assets/images/procedures/cleaning-checkup.svg" alt="Routine check-up and cleaning" ...>
   <!-- after -->
   <img src="assets/images/procedures/cleaning-checkup.jpg" alt="Routine check-up and cleaning" ...>
   ```
4. It's fine to leave any image as the placeholder SVG for now — the site
   will keep working, it just won't have a real photo there yet.

Note on sourcing photos: if you buy or download stock photography, make
sure the license covers commercial/business website use before publishing.
Free, commercial-use-friendly sources include Unsplash and Pexels.

## Setting up the contact form (Xneelo hosting)

`contact.php` uses PHP's built-in `mail()` function, which works on Xneelo
shared hosting without any extra setup.

1. Upload the whole folder (including `contact.php`) to your Xneelo
   hosting, in the same directory as `index.html`.
2. In your Xneelo cPanel / email manager, create a mailbox on your domain
   to receive enquiries (e.g. `bookings@thusodental.co.za`).
3. Open `contact.php` and update:
   - `$recipient` — the mailbox you just created
   - `$fromAddress` — an address on your own domain (this improves
     deliverability; mail "from" your own domain is less likely to be
     flagged as spam than mail from an unrelated address)
4. Update the phone number in `index.html` (search for `555-0148`) with
   your real business number.

If `mail()` ever proves unreliable on your hosting plan, the more robust
alternative is sending via SMTP with your mailbox credentials (e.g. using
PHPMailer) — worth switching to if messages aren't arriving.

## Publishing to GitHub

```bash
cd thuso-dental
git init
git add .
git commit -m "Initial commit: Thuso Dental website"
git branch -M main
git remote add origin https://github.com/<your-username>/<repo-name>.git
git push -u origin main
```

If you want to host the site itself via GitHub Pages, note that GitHub
Pages does **not** run PHP — the contact form's `contact.php` will not
work there. GitHub Pages is fine for browsing/sharing the static design,
but for the live site with a working contact form, host on Xneelo (or
any host that supports PHP).

## Editing the rest of the content

Everything else — practice name, address, hours, service descriptions,
dentist bios, and the testimonial — is plain text inside `index.html`.
Open it in any text editor and search for the text you want to change.
