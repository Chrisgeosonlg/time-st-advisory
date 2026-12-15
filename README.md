# Time ST Advisory website

Website for Time ST Advisory, an HR advisory firm in Dar es Salaam. Draft for review.

## Run it

Plain PHP 8 with the `mbstring` extension. No database and no build step.

    php -S 127.0.0.1:8099

Then open http://127.0.0.1:8099

## Where things are

- `includes/config.php`: phone, email, office, social links, portal link and the search engine setting
- `includes/data.php`: services and industries text
- `includes/values.php`: the five values and their drawings
- `about.php`: the "Who we are" page. Its timeline has no dates yet; add years to the step titles once the customer gives them
- `privacy.php`: privacy page; update it if the website starts storing data or using new cookies
- `includes/chat.php`, `assets/chat.js`: chat assistant with ready answers (edit the words and replies in `chat.php`)
- `includes/consent.php`, `assets/consent.js`: cookie banner. Load anything that sets optional cookies from `consent.js`, never directly on a page
- `includes/config.local.php`: optional settings for one computer, such as a local portal address; not in Git and never published
- `includes/insights.php`: research summaries, each with its source
- `includes/feedback.php`: customer feedback (real, approved comments only; hidden on the live site while empty)
- `includes/jobs.php`: vacancies shown on the Careers page
- `assets/style.css`: all styling

## Still to do

- Add the phone, email and street address
- Set `email` and `mail_from` so the contact form can send, then test it on the real hosting
- Get the customer's approval of the text
- Set `live` to `true` at launch so search engines can list the site
- Add the recruitment portal and set `portal_url`

## Photo credits

All from Pexels, used under the Pexels License.

`assets/img/hero.jpg`: photo 5398941 by kaboompics (Karola G) on Pexels, used under the Pexels License.
https://www.pexels.com/photo/woman-in-green-blazer-smiling-while-talking-on-cellphone-5398941/

- `intro.jpg`: photo 8547285 by Edmond Dantès, https://www.pexels.com/photo/a-man-sitting-between-two-women-in-an-office-8547285/
- `oil-and-gas.jpg`: photo 37510660, https://www.pexels.com/photo/industrial-workers-on-offshore-oil-platform-37510660/
- `construction.jpg`: photo 8487393 by Kindel Media, https://www.pexels.com/photo/women-in-yellow-hardhat-and-reflective-vest-8487393/
- `banking.jpg`: photo 7821524, https://www.pexels.com/photo/a-man-sitting-at-the-table-7821524/
- `mining.jpg`: photo 5125104, https://www.pexels.com/photo/5125104/
- `agriculture.jpg`: photo 20371811, https://www.pexels.com/photo/20371811/
- `tourism-and-hospitality.jpg`: photo 39177624, https://www.pexels.com/photo/39177624/
- `manufacturing.jpg`: photo 31212954, https://www.pexels.com/photo/31212954/
- `transport-and-logistics.jpg`: photo 6169652, https://www.pexels.com/photo/6169652/
- `telecoms-and-it.jpg`: photo 1181338, https://www.pexels.com/photo/1181338/
- `healthcare.jpg`: photo 29941468, https://www.pexels.com/photo/29941468/
- `education.jpg`: photo 5905956, https://www.pexels.com/photo/5905956/
- `retail.jpg`: photo 8475204, https://www.pexels.com/photo/8475204/
- `tanzania-labour-survey.jpg`: photo 8637299, https://www.pexels.com/photo/8637299/
- `mental-health-at-work.jpg`: photo 8549944, https://www.pexels.com/photo/8549944/
- `working-hours-and-productivity.jpg`: photo 5244034, https://www.pexels.com/photo/5244034/
- `skills-in-africa.jpg`: photo 17471222, https://www.pexels.com/photo/17471222/
