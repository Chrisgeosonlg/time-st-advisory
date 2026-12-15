<?php $title = 'Who we are | Time ST Advisory'; $description = 'Time ST Advisory is an HR advisory firm in Dar es Salaam, built on about eight years of professional Human Resources experience.';
require 'includes/header.php';
$icon = array_column($services, 4, 0); ?>
<section class="hero has-photo who">
  <img class="photo" src="assets/img/intro.jpg" alt="">
  <div class="wrap"><div class="card">
    <h1>Who we are</h1><p>We are an HR advisory firm in Dar es Salaam. We bridge the gap between business goals and the people who deliver them.</p>
    <a class="btn" href="contact.php">Get in touch</a>
    <div class="popular"><span>Popular links</span><ul><li><a href="#why">Why us?</a></li><li><a href="services.php">HR services</a></li><li><a href="industries.php">Industries</a></li></ul></div>
  </div></div>
</section>
<section class="pad" id="story"><div class="wrap">
  <nav class="jump" aria-label="On this page"><ul><li><a href="#story-title">Our story</a></li><li><a href="#values">Values</a></li><li><a href="#work">What we do</a></li><li><a href="contact.php">Contact us</a></li></ul></nav>
  <ul class="figures"><?php foreach ([
    ['About 8 years', 'Professional HR experience', 'Practical knowledge gained by handling real workplace matters.'],
    ['3 industries', 'Where we gained it', 'Oil and gas, construction and banking.'],
    [count($services) . ' services', 'From hiring to reporting', 'Choose one, or combine several.'],
    ['Dar es Salaam', 'Where we are based', 'HR support for employers in Tanzania.'],
  ] as [$big, $name, $text]): ?><li><strong><?= $big ?></strong><b><?= $name ?></b><?= $text ?></li><?php endforeach ?></ul>
  <div class="split story"><div><h2 id="story-title">Our story</h2>
    <p class="lead">Time ST Advisory was founded on a simple belief: strong organisations are built through effective people management.</p>
    <p>Behind every organisation are people. Managing them well takes more than policies and procedures. It takes sound judgement, confidentiality, professionalism and a practical understanding of the business.</p>
    <p>That is why we keep our HR solutions practical and reliable, so businesses can manage their people with confidence.</p></div>
  <ol class="steps"><?php foreach ([
    ['Learning in demanding industries', 'Our professional journey took us through different organisations, particularly in oil and gas, construction and banking.'],
    ['Solving real workplace problems', 'We handled a wide range of HR matters, resolved workplace challenges, supported management decisions and strengthened the way people were managed.'],
    ['Starting Time ST Advisory', 'That experience inspired us to open an advisory firm that connects what an organisation wants to achieve with how it manages its people.'],
    ['Today', 'We support employers with recruitment, onboarding, payroll, leave, performance and monthly HR reports.'],
  ] as [$head, $text]): ?><li><h3><?= $head ?></h3><p><?= $text ?></p></li><?php endforeach ?></ol></div>
</div></section>
<?php $principles_title = 'Our values'; require 'includes/principles.php' ?>
<section class="pad sand" id="work"><div class="wrap"><h2>People. Performance. Progress</h2>
  <p class="lead after">Effective HR is not just about managing employees. It is about building workplaces where people, businesses and organisations can thrive. Our services work towards that in three ways.</p>
  <ul class="ways"><?php foreach ([
    ['People', 'Find the right people and give them a clear start.', ['recruitment-support', 'employee-onboarding']],
    ['Performance', 'Set clear expectations and plan well around absences.', ['performance-management', 'leave-management']],
    ['Progress', 'Keep pay organised and give managers the facts they need.', ['payroll-administration', 'monthly-hr-reports']],
  ] as [$head, $text, $links]): ?><li><h3><?= $head ?></h3><p><?= $text ?></p><?php foreach ($links as $link): ?><a class="more" href="<?= $link ?>.php"><?= array_column($services, 1, 0)[$link] ?></a><?php endforeach ?></li><?php endforeach ?></ul>
</div></section>
<section class="pad" id="why"><div class="wrap"><h2 class="mid">Why work with Time ST Advisory</h2>
  <p class="lead mid">You get practical support from people who have dealt with HR problems first-hand.</p>
  <ul class="reasons"><?php foreach ([
    ['Hands-on experience', 'Our advice comes from about eight years of handling HR matters inside organisations.', '<circle cx="32" cy="24" r="17"/><path d="M22 39l-4 20 14-7 14 7-4-20"/><path class="g" d="M24 24l6 6 11-12"/>'],
    ['One partner for HR', 'Recruitment, onboarding, payroll, leave, performance and reporting can all sit with one team.', '<rect x="8" y="8" width="20" height="20" rx="4"/><rect class="g" x="36" y="8" width="20" height="20" rx="4"/><rect x="8" y="36" width="20" height="20" rx="4"/><rect x="36" y="36" width="20" height="20" rx="4"/>'],
    ['Solutions that fit your goals', 'We start with your business objectives and shape our support around them.', '<circle cx="32" cy="32" r="25"/><circle cx="32" cy="32" r="14"/><circle class="g" cx="32" cy="32" r="4"/>'],
    ['Confidential by habit', 'We handle employee and company matters with discretion.', '<rect x="11" y="28" width="42" height="29" rx="5"/><path d="M20 28v-8a12 12 0 0 1 24 0v8"/><path class="g" d="M32 39v8"/>'],
    ['Clear facts every month', 'A monthly HR report helps your managers see what is happening and decide what to do.', $icon['monthly-hr-reports']],
    ['Help beyond daily HR', 'We can also advise on employee relations, HR policies and wider HR questions.', '<path d="M6 10h38v26H24L13 46V36H6z"/><path class="g" d="M50 22h8v24h-7v9l-10-9H28"/>'],
  ] as [$head, $text, $draw]): ?><li><svg class="icon" viewBox="0 0 64 64" aria-hidden="true"><?= $draw ?></svg><h3><?= $head ?></h3><p><?= $text ?></p></li><?php endforeach ?></ul>
</div></section>
<?php require 'includes/ready.php'; require 'includes/footer.php';
