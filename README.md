# Time ST Advisory website

Website for Time ST Advisory, an HR advisory firm in Dar es Salaam. Draft for review.

## Run it

Plain PHP 8 with the `mbstring` extension. No database and no build step.

    php -S 127.0.0.1:8099

Then open http://127.0.0.1:8099

## Where things are

- `includes/config.php`: phone, email, office, portal link and the search engine setting
- `includes/data.php`: services and industries text
- `includes/jobs.php`: vacancies shown on the Careers page
- `assets/style.css`: all styling

## Still to do

- Add the phone, email and street address
- Set `email` and `mail_from` so the contact form can send, then test it on the real hosting
- Get the customer's approval of the text
- Set `live` to `true` at launch so search engines can list the site
- Add the recruitment portal and set `portal_url`

## Photo credit

`assets/img/hero.jpg`: photo 5398941 by kaboompics (Karola G) on Pexels, used under the Pexels License.
https://www.pexels.com/photo/woman-in-green-blazer-smiling-while-talking-on-cellphone-5398941/
