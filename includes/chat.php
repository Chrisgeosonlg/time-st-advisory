<?php
// Career assistant. assets/chat.js holds the guided conversation and compares the answers with the open jobs on the portal.
// $answers are for other questions: words that trigger each one, reply, links. Nothing the visitor types is sent.
$person = ['contact.php' => 'Send us a message'] + ($cfg['whatsapp'] ? ['https://wa.me/' . preg_replace('/\D/', '', $cfg['whatsapp']) => 'Chat on WhatsApp'] : []) + ($cfg['phone'] ? ['tel:' . preg_replace('/[^+\d]/', '', $cfg['phone']) => 'Call us'] : []);
$words = [
  'recruitment-support' => 'recruit, hire, hiring, find staff, find employees, candidates, need staff, need employees, need workers',
  'payroll-administration' => 'payroll, salary, salaries, wages, pay staff, pay employees, mshahara, mishahara',
  'employee-onboarding' => 'onboard, new employee, new staff, induction, employment contract',
  'leave-management' => 'leave, holiday, absence, days off, likizo',
  'performance-management' => 'performance, appraisal, review, kpi, targets',
  'monthly-hr-reports' => 'report, hr data, headcount',
];
$places = [
  'oil-and-gas' => 'oil, gas, petroleum, energy, offshore', 'construction' => 'construction, building, builder, contractor, engineering', 'banking' => 'bank, banks, banking, finance, microfinance, insurance',
  'mining' => 'mine, mines, mining, gold, minerals, quarry', 'agriculture' => 'agriculture, farm, farms, farming, farmers, plantation, kilimo', 'tourism-and-hospitality' => 'tourism, hospitality, hotel, hotels, lodge, safari, restaurant, utalii',
  'manufacturing' => 'manufacturing, factory, factories, production, kiwanda', 'transport-and-logistics' => 'transport, logistics, trucks, warehouse, shipping, delivery', 'telecoms-and-it' => 'telecom, telecoms, software, technology, tech, ict',
  'healthcare' => 'healthcare, hospital, hospitals, clinic, pharmacy, nurses, afya', 'education' => 'education, school, schools, college, university, teachers, shule', 'retail' => 'retail, trade, shop, shops, supermarket, wholesale, duka',
];
$answers = [
  ['hello, hi, hey, good morning, good afternoon, good evening, habari, mambo, hujambo, salaam', 'Hello! Ask me about our services, industries or vacancies.', []],
  ['job, jobs, vacancy, vacancies, career, work for, looking for work, apply, application, cv, kazi, ajira', 'You can search open roles and see how to prepare your application on our Careers page.', [$openings => 'See vacancies', 'careers.php#prepare' => 'Prepare to apply']],
  ['services, service, what do you do, what do you offer, offer, can you help, help me, huduma', 'We offer ' . count($services) . ' HR services, from recruitment to monthly reports. You can choose one or combine several.', ['services.php' => 'See all services']],
  ['industry, industries, sector, sectors', 'Our professional experience is in oil and gas, construction and banking, and we support employers in other industries too.', ['industries.php' => 'See industries']],
  ['price, prices, pricing, expensive, cheap, cost, costs, how much, fee, fees, charge, quote, quotation, bei, gharama', 'The cost depends on the service and the size of your team. Tell us what you need and we will send you a quote.', ['contact.php' => 'Request a quote']],
  ['where, location, located, office, address, dar es salaam, wapi', 'We are based in ' . e($cfg['office']) . '.', ['contact.php' => 'Contact us']],
  ['person, human, someone, speak, talk, call, phone, whatsapp, email, contact, number, simu, mawasiliano', 'Send us a message and a person from our team will read it.', $person],
  ['about, who are you, company, experience, background', 'Time ST Advisory gives employers practical, confidential HR support, backed by about 8 years of professional HR experience.', ['about.php' => 'About us']],
  ['privacy, cookies, cookie, personal data, my data', 'Our Privacy page explains what this website does with your details.', ['privacy.php' => 'Read about privacy']],
  ['research, insight, insights, labour market, statistics', 'We summarise trusted workplace research for employers in Tanzania.', ['insights.php' => 'See the research']],
  ['thanks, thank you, asante', 'You are welcome. Is there anything else you would like to know?', []],
];
if ($cfg['portal_url']) $answers[] = ['update my cv, update cv, upload cv, upload my cv, change my cv, my cv, create account, create an account, sign up, register, certificates', 'Create an account on our careers portal to add your CV and certificates. You can update them at any time and use them for every application.', ["$cfg[portal_url]/register" => 'Create an account', "$cfg[portal_url]/me/profile" => 'Update my CV']];
if ($cfg['portal_url']) $answers[] = ['post a job, post job, post jobs, advertise, advertise a job, job advert, publish a job, register employer, employer account, tangaza kazi', 'Employers can register on our careers portal, post openings and review applicants online. Our team approves each new employer and opening.', ["$cfg[portal_url]/employers" => 'Post a job', "$cfg[portal_url]/login" => 'Sign in']];
foreach ($services as $s) $answers[] = [$words[$s[0]] . ', ' . strtolower($s[1]), "<strong>$s[1]</strong><br>$s[2]", ["$s[0].php" => 'Learn more', "contact.php?service=$s[0]" => 'Request a quote']];
foreach ($sectors as $s) $answers[] = [$places[$s[0]], "<strong>$s[1]</strong><br>$s[2]", ["$s[0].php" => 'Learn more']];
$reply = function (array $a, string $attr) { ?><template <?= $attr ?>><p><?= $a[1] ?></p><?php if ($a[2]): ?><p class="go"><?php foreach ($a[2] as $link => $label): ?><a href="<?= e($link) ?>"><?= $label ?></a><?php endforeach ?></p><?php endif ?></template>
<?php }; ?>
<?php $data = [
  'portal' => $cfg['portal_url'], 'openings' => $openings, 'regions' => require __DIR__ . '/regions.php', 'industries' => array_column($sectors, 1),
  // The same job fields and types as in the portal's settings
  'fields' => ['Accounting & Finance', 'Administration', 'Customer Service', 'Engineering', 'Health', 'Hospitality', 'Human Resources', 'IT & Software', 'Logistics & Transport', 'Marketing & Communications', 'NGO & Development', 'Sales', 'Other'],
  'types' => ['Full-time', 'Part-time', 'Contract', 'Internship', 'Volunteer'],
]; ?>
<div class="chat" id="chat" hidden>
  <section class="chat-box" id="chat-box" role="dialog" aria-labelledby="chat-title" tabindex="-1" hidden>
    <header><div><h2 id="chat-title">Career assistant</h2><p>Automatic, from Time ST Advisory</p></div><button type="button" class="chat-close" aria-label="Close career assistant"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></header>
    <div class="chat-bar" hidden><button type="button" class="chat-back" hidden>Back</button><progress max="100" value="0" aria-label="Progress"></progress><span aria-hidden="true"></span></div>
    <div class="chat-log" role="log" tabindex="0" aria-label="Messages"></div>
    <form><input type="text" aria-label="Your reply" placeholder="Type your reply" maxlength="200" autocomplete="off" enterkeyhint="send"><button aria-label="Send"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></button></form>
  </section>
  <button type="button" class="chat-open" aria-expanded="false" aria-controls="chat-box" aria-label="Open career assistant"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4.5h16v12H8.5L4 20.5z"/><path d="M8.5 10.5h.01M12 10.5h.01M15.5 10.5h.01"/></svg></button>
  <?php foreach ($answers as $a) $reply($a, 'data-words="' . e($a[0]) . '"'); $reply(['', 'I do not have an answer for that. Send us a message and a person from our team will read it.', $person], 'data-none');
  $reply(['', 'Please read our <a href="privacy.php">Privacy page</a>. Do you agree to continue?', []], 'data-privacy'); ?>
</div>
<script type="application/json" id="chat-data"><?= json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script src="assets/chat.js" defer></script>
