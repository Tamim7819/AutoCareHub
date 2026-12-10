<?php
$pageScripts = ['slideshow.js'];
$slides = [
    ['sedan-blue',        'blue sedan',        'Every service, on record',        'Date, cost, mileage and notes for each visit.'],
    ['suv-red',           'red SUV',           'Never miss maintenance',          'Reminders turn amber, then red, before trouble starts.'],
    ['hatchback-amber',   'amber hatchback',   'See where the money goes',        'Spending by month, vehicle and service type.'],
    ['pickup-graphite',   'graphite pickup',   'All your vehicles in one place',  'Cars, bikes, pickups and vans, each with its own history.'],
    ['microbus-green',    'green microbus',    'Always know what is next',        'A dashboard that shows upcoming maintenance first.'],
    ['motorcycle-silver', 'silver motorcycle', 'Private by design',               'Your data is visible only to you.'],
];
$count = $photos ? count($photos) : count($slides);
?>
<section class="hero2">
  <div class="container hero2-inner">
    <div class="hero2-copy">
      <span class="eyebrow">Vehicle maintenance, organised</span>
      <h1>Keep every vehicle running on schedule.</h1>
      <p class="lead">Log services, track what you spend, and see which maintenance is coming due, for every car, bike or van you own.</p>
      <div class="hero-cta">
        <?php if (Auth::check()): ?>
          <a class="btn btn-accent btn-lg" href="<?= e(url('/dashboard')) ?>">Go to dashboard</a>
        <?php else: ?>
          <a class="btn btn-accent btn-lg" href="<?= e(url('/register')) ?>">Create free account</a>
          <a class="btn btn-ghost-light btn-lg" href="<?= e(url('/login')) ?>">Log in</a>
        <?php endif; ?>
      </div>
      <ul class="hero-points">
        <li><?= icon('check', 18) ?> Free to use</li>
        <li><?= icon('check', 18) ?> Your data stays private</li>
        <li><?= icon('check', 18) ?> Works on phone and desktop</li>
      </ul>
    </div>

    <div class="stage" data-slideshow data-interval="5000" role="group" aria-roledescription="carousel" aria-label="Vehicle showcase">
      <div class="progress" aria-hidden="true"><span data-progress></span></div>
      <div class="slides">
      <?php for ($i = 0; $i < $count; $i++):
            $cap = $slides[$i % count($slides)]; ?>
        <div class="slide <?= e(scene_class($i)) ?><?= $i === 0 ? ' active' : '' ?><?= $photos ? ' has-photo' : '' ?>" data-slide role="group" aria-roledescription="slide" aria-label="<?= e(($i + 1) . ' of ' . $count) ?>">
          <div class="slide-caption"><strong><?= e($cap[2]) ?></strong><span><?= e($cap[3]) ?></span></div>
          <?php if ($photos): ?>
            <img class="photo" src="<?= e($photos[$i]) ?>" alt="<?= e($cap[2]) ?>" <?= $i === 0 ? '' : 'loading="lazy"' ?>>
          <?php else: ?>
            <img class="car-img" src="<?= e(asset('images/cars/' . $cap[0] . '.svg')) ?>" alt="Illustration of a <?= e($cap[1]) ?>" width="480" height="230">
          <?php endif; ?>
        </div>
      <?php endfor; ?>
      </div>
      <div class="stage-controls">
        <button type="button" class="ctl" data-prev aria-label="Previous slide">‹</button>
        <div class="dots" data-dots></div>
        <button type="button" class="ctl" data-toggle aria-label="Pause slideshow">❚❚</button>
        <button type="button" class="ctl" data-next aria-label="Next slide">›</button>
      </div>
    </div>
  </div>
</section>

<section class="section" id="features">
  <div class="container">
    <h2 class="section-title">Everything you need to look after your vehicles</h2>
    <p class="section-sub">One simple place for the paperwork that usually ends up in a drawer.</p>
    <div class="features">
      <article class="feature"><span class="f-icon fi-blue"><?= icon('car', 24) ?></span><h3>Vehicle profiles</h3><p>Brand, model, year, registration number, type and current mileage for each vehicle.</p></article>
      <article class="feature"><span class="f-icon fi-teal"><?= icon('wrench', 24) ?></span><h3>Service history</h3><p>Record each service with its date, cost, mileage and notes, and look back any time.</p></article>
      <article class="feature"><span class="f-icon fi-amber"><?= icon('bell', 24) ?></span><h3>Maintenance reminders</h3><p>Oil, tyres, battery and brakes. See what is upcoming, due soon or overdue.</p></article>
      <article class="feature"><span class="f-icon fi-violet"><?= icon('chart', 24) ?></span><h3>Expense reports</h3><p>Total spending, spending per vehicle, and a month-by-month chart.</p></article>
      <article class="feature"><span class="f-icon fi-green"><?= icon('shield', 24) ?></span><h3>Private by design</h3><p>Your records are visible only to you. Passwords are stored as secure hashes.</p></article>
      <article class="feature"><span class="f-icon fi-rose"><?= icon('dashboard', 24) ?></span><h3>One dashboard</h3><p>Vehicles, recent services, upcoming maintenance and total cost in a single view.</p></article>
    </div>
  </div>
</section>

<section class="section section-alt" id="vehicles">
  <div class="container">
    <h2 class="section-title">For every kind of vehicle</h2>
    <p class="section-sub">Cars, bikes, pickups and vans, each with its own history and reminders.</p>
    <div class="types">
      <?php foreach ([['sedan-blue', 'Sedan'], ['hatchback-red', 'Hatchback'], ['suv-green', 'SUV'], ['microbus-amber', 'Microbus'], ['pickup-graphite', 'Pickup'], ['motorcycle-silver', 'Motorcycle']] as $i => [$img, $label]): ?>
        <figure class="type <?= e(scene_class($i)) ?>">
          <img src="<?= e(asset('images/cars/' . $img . '.svg')) ?>" alt="" width="480" height="230" loading="lazy">
          <figcaption><?= e($label) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="how">
  <div class="container">
    <h2 class="section-title">How it works</h2>
    <ol class="steps">
      <li><strong>Register</strong><span>Create your account in under a minute.</span></li>
      <li><strong>Add your vehicles</strong><span>Enter the details once.</span></li>
      <li><strong>Log and plan</strong><span>Record services and set reminders as you go.</span></li>
    </ol>
  </div>
</section>

<section class="cta-band">
  <div class="container cta-inner">
    <div><h2>Ready to stop guessing when the next service is due?</h2><p>Set up your first vehicle in a minute.</p></div>
    <?php if (Auth::check()): ?>
      <a class="btn btn-accent btn-lg" href="<?= e(url('/dashboard')) ?>">Go to dashboard</a>
    <?php else: ?>
      <a class="btn btn-accent btn-lg" href="<?= e(url('/register')) ?>">Create free account</a>
    <?php endif; ?>
  </div>
</section>
