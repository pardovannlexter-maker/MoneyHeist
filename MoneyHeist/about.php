<?php
$topics = [
    [
        'number' => '01 / THE TWO OPERATIONS',
        'title' => 'From the Mint to the Bank',
        'text' => 'The story begins with a plan to enter the Royal Mint of Spain and print money. Later, the crew reunites for a second operation at the Bank of Spain, where the goal and the stakes are different.'
    ],
    [
        'number' => '02 / THE CITY NAMES',
        'title' => 'A name that protects identity',
        'text' => 'The crew uses city names as codenames so they do not have to share their real identities. The names also become a shared identity for the group.'
    ],
    [
        'number' => '03 / THE PROFESSOR’S METHOD',
        'title' => 'Planning for surprises',
        'text' => 'The Professor prepares detailed plans, rehearses possible situations, and builds backup options. The drama often comes from the gap between the plan and people’s unpredictable choices.'
    ],
    [
        'number' => '04 / THE CREW DYNAMIC',
        'title' => 'A team under pressure',
        'text' => 'Each member brings a different skill and personal history. Their disagreements, loyalties, and relationships can affect the operation as much as the police response.'
    ],
    [
        'number' => '05 / THE VISUAL SYMBOLS',
        'title' => 'Red suits and masks',
        'text' => 'The red jumpsuits and Salvador Dalí masks make the crew instantly recognizable. Together, they turn the heist into a public image that means different things to different people.'
    ],
    [
        'number' => '06 / THE BIG QUESTIONS',
        'title' => 'Justice, power, and resistance',
        'text' => 'The series asks viewers to think about who holds power, what makes an act seem justified, and how people respond when institutions are under pressure.'
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#100e0e">
  <title>More About the Series — Paper Heist Fan Archive</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="wrap nav">
      <a class="brand" href="index.html">PAPER <b>✦</b> HEIST</a>
      <nav class="links" aria-label="Main navigation">
        <a href="index.html#story">The story</a>
        <a href="index.html#crew">The crew</a>
        <a href="index.html#episodes">Chapters</a>
        <a href="index.html#themes">Themes</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="info-hero">
      <div class="wrap">
        <div class="eyebrow">A closer look at the series</div>
        <h1>Inside the world of <span>Money Heist</span></h1>
        <p class="intro">Explore the operations, the crew’s codenames, and the ideas that give the story its distinctive identity.</p>
      </div>
    </section>

    <section class="info-section">
      <div class="wrap">
        <div class="section-head">
          <div>
            <div class="kicker">Additional information</div>
            <h2>More than the plan.</h2>
          </div>
          <p class="section-note">The heists provide the setting; relationships and choices drive the story forward.</p>
        </div>

        <div class="info-grid">
          <?php foreach ($topics as $topic): ?>
            <article class="info-card">
              <div class="kicker"><?= htmlspecialchars($topic['number'], ENT_QUOTES, 'UTF-8') ?></div>
              <h3><?= htmlspecialchars($topic['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars($topic['text'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="info-fact">
          <strong>Fan note:</strong> The series is also known by its Spanish title, <em>La Casa de Papel</em>, which translates as “The House of Paper.”
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="wrap foot">
      <span>Unofficial fan-made guide · La Casa de Papel / Money Heist</span>
      <a href="index.html">Back to the homepage</a>
    </div>
  </footer>
</body>
</html>
