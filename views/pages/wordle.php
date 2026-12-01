    <section class="section wordle-page" aria-labelledby="wordle-title">
      <div class="container container--sm">
        <header class="wordle-hero">
          <p class="wordle-hero__kicker">Mini-jeu officiel Flexarion</p>
          <h1 id="wordle-title" class="wordle-hero__title" aria-label="Wordle RPG">
            <span class="wordle-hero__word"><span class="wtile wtile--correct">W</span><span class="wtile wtile--absent">O</span><span class="wtile wtile--present">R</span><span class="wtile wtile--correct">D</span><span class="wtile wtile--absent">L</span><span class="wtile wtile--present">E</span></span>
            <span class="wordle-hero__word"><span class="wtile wtile--correct">R</span><span class="wtile wtile--correct">P</span><span class="wtile wtile--correct">G</span></span>
          </h1>
          <p class="game-tagline glow-dark-red">Le Wordle de magie et de RPG 100&nbsp;% en français</p>
          <p class="lead">Devinez le mot mystère de 5 lettres tiré de l'univers RPG, de la magie et de la dark fantasy en 6 essais maximum. Un nouveau mot chaque jour à minuit !</p>
        </header>

        <div class="wordle box-glow-red" data-wordle>
          <div class="wordle__toolbar">
            <p class="wordle__mode" data-wordle-mode>Mot du jour</p>
            <div class="wordle__toolbar-actions">
              <button class="btn btn--ghost btn--sm" type="button" data-wordle-daily hidden>
                <svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg> Mot du jour
              </button>
              <button class="btn btn--crimson btn--sm" type="button" data-wordle-practice>
                <svg class="icon" aria-hidden="true"><use href="#i-rotate-ccw"/></svg> Partie libre
              </button>
            </div>
          </div>

          <div class="wordle__board" aria-label="Grille du Wordle RPG">
<?php for ($r = 0; $r < 6; $r++): ?>
            <div class="wordle__row" role="group" aria-label="Essai <?= $r + 1 ?>">
<?php for ($c = 0; $c < 5; $c++): ?>
              <div class="wtile wordle__tile"></div>
<?php endfor; ?>
            </div>
<?php endfor; ?>
          </div>

          <p class="wordle__message" data-wordle-message role="status" aria-live="polite"></p>

          <div class="wordle__keyboard" data-wordle-keyboard aria-label="Clavier virtuel AZERTY">
<?php
$keyRows = [
    str_split('AZERTYUIOP'),
    str_split('QSDFGHJKLM'),
    array_merge(['ENTER'], str_split('WXCVBN'), ['BACK']),
];
foreach ($keyRows as $keyRow): ?>
            <div class="wordle__keys">
<?php foreach ($keyRow as $key): ?>
<?php if ($key === 'ENTER'): ?>
              <button class="wordle__key wordle__key--wide" type="button" data-key="ENTER">Entrer</button>
<?php elseif ($key === 'BACK'): ?>
              <button class="wordle__key wordle__key--wide" type="button" data-key="BACK" aria-label="Effacer la dernière lettre"><svg class="icon" aria-hidden="true"><use href="#i-delete"/></svg></button>
<?php else: ?>
              <button class="wordle__key" type="button" data-key="<?= $key ?>"><?= $key ?></button>
<?php endif; ?>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>
          </div>

          <div class="wordle__result" data-wordle-result hidden>
            <p class="wordle__result-title" data-result-title></p>
            <p class="wordle__result-label">Le mot mystère</p>
            <p class="wordle__result-word" data-result-word></p>
            <p class="wordle__result-def" data-result-def></p>

            <dl class="wordle__stats">
              <div><dt>Parties</dt><dd data-stat="played">0</dd></div>
              <div><dt>Victoires</dt><dd data-stat="winrate">0 %</dd></div>
              <div><dt>Série</dt><dd data-stat="streak">0</dd></div>
              <div><dt>Record</dt><dd data-stat="maxStreak">0</dd></div>
            </dl>

            <p class="wordle__countdown" data-countdown-wrap>Prochain mot du jour dans <span data-countdown>--:--:--</span></p>

            <div class="wordle__actions">
              <button class="btn btn--blood btn--sm" type="button" data-wordle-share>
                <svg class="icon" aria-hidden="true"><use href="#i-share-2"/></svg> Partager
              </button>
              <button class="btn btn--crimson btn--sm" type="button" data-wordle-practice>
                <svg class="icon" aria-hidden="true"><use href="#i-rotate-ccw"/></svg> Rejouer en partie libre
              </button>
            </div>
          </div>

          <noscript>
            <p class="wordle__message">Activez JavaScript pour jouer au Wordle RPG de Flexarion.</p>
          </noscript>
        </div>

        <article class="wordle-rules" aria-labelledby="wordle-rules-title">
          <h2 id="wordle-rules-title"><svg class="icon" aria-hidden="true"><use href="#i-book-open"/></svg> Comment jouer au Wordle RPG ?</h2>
          <ul>
            <li>Trouvez le <strong>mot mystère de 5 lettres</strong> en <strong>6 essais</strong> maximum.</li>
            <li>Tapez votre mot au clavier (ou avec le clavier virtuel), puis validez avec <strong>Entrer</strong>. Les accents sont ignorés.</li>
            <li>Après chaque essai, la couleur des cases vous guide vers la solution.</li>
          </ul>

          <div class="wordle-example" aria-hidden="true"><span class="wtile wtile--correct">L</span><span class="wtile is-filled">A</span><span class="wtile is-filled">N</span><span class="wtile is-filled">C</span><span class="wtile is-filled">E</span></div>
          <p><strong class="text-crimson">Rouge sang</strong> : le L est dans le mot et à la bonne place.</p>

          <div class="wordle-example" aria-hidden="true"><span class="wtile is-filled">R</span><span class="wtile is-filled">U</span><span class="wtile wtile--present">N</span><span class="wtile is-filled">E</span><span class="wtile is-filled">S</span></div>
          <p><strong class="wordle-gold">Or ancien</strong> : le N est dans le mot, mais à une autre place.</p>

          <div class="wordle-example" aria-hidden="true"><span class="wtile is-filled">G</span><span class="wtile wtile--absent">O</span><span class="wtile is-filled">U</span><span class="wtile is-filled">L</span><span class="wtile is-filled">E</span></div>
          <p><strong>Fer sombre</strong> : le O n'apparaît pas dans le mot.</p>

          <h3>Un Wordle français 100&nbsp;% RPG et magie</h3>
          <p>Le <strong>Wordle RPG</strong> de <strong>Flexarion</strong> revisite le célèbre jeu de mots avec un vocabulaire tiré des jeux de rôle : <strong>magie</strong>, sortilèges, créatures, armes et reliques de la dark fantasy. Mot du jour identique pour tous, parties libres illimitées, statistiques sauvegardées sur votre appareil et résultats à partager avec votre guilde.</p>
        </article>

        <aside class="cta-band reveal" aria-labelledby="wordle-cta-title">
          <div>
            <h2 id="wordle-cta-title">Envie d'une vraie aventure de magie ?</h2>
            <p>Plongez dans Mystical Knight, le RPG souls-like dark fantasy de Flexarion, jouable de 1 à 4 joueurs.</p>
          </div>
          <a class="btn btn--ghost" href="/jeu">
            Découvrir le jeu <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
          </a>
        </aside>
      </div>
    </section>
    <script src="/assets/js/wordle.js" defer></script>
