    <section class="section" aria-labelledby="devlogs-title">
      <div class="container container--sm">
        <header class="page-intro">
          <h1 id="devlogs-title" class="page-title glow-red">
            <svg class="icon" aria-hidden="true"><use href="#i-terminal"/></svg> Journal de Développement
          </h1>
          <p class="lead">Dans les entrailles de notre studio indépendant : suivez la création de Mystical Knight, notre jeu RPG dark fantasy.</p>
        </header>

<?php
$today = (new DateTimeImmutable('now', new DateTimeZone('Europe/Paris')))->format('Y-m-d');
?>
        <div class="devlog-list">
<?php if ($today >= '2026-12-28'): ?>
          <article class="devlog box-glow-red" aria-labelledby="devlog-10">
            <div class="devlog__media">
              <picture>
                <source srcset="/assets/img/devlog-aethelgard.webp" type="image/webp">
                <img src="/assets/img/devlog-aethelgard.jpg" alt="Forteresse d'Aethelgard dans la brume, préparée pour la démonstration publique de Mystical Knight" width="800" height="447" fetchpriority="high" decoding="async">
              </picture>
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-blood"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-28">28 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Production &amp; Salon</span>
              </div>
              <h2 id="devlog-10" class="devlog__title">DEVLOG #10 : Préparer la démo jouable pour la Paris Games Week</h2>
              <p class="devlog__excerpt">
                À l'approche des conventions et de la Paris Games Week, nous bouclons le vertical slice jouable de Mystical Knight : stabilité à 60 images par seconde, prise en main immédiate à la manette et sessions coopératives à 4 joueurs sur stand.
              </p>
              <details>
                <summary class="btn btn--crimson btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 28 décembre 2026</em></p>
                  <p>Faire découvrir <strong>Mystical Knight</strong> sur un salon grand public impose une contrainte simple : chaque session doit marquer les esprits dès les trente premières secondes, sans sacrifier l'exigence d'un véritable souls-like.</p>
                  <h4>1. Une boucle de démo calibrée pour 15 minutes</h4>
                  <p>Nous avons conçu un parcours condensé menant d'un avant-poste envahi par la brume jusqu'à un affrontement de boss en coopération. Les joueurs peuvent choisir leur archétype de chevalier et tester immédiatement la parade, l'esquive et la magie ancienne.</p>
                  <h4>2. Robustesse matérielle et télémétrie locale</h4>
                  <p>Sur un stand, le jeu tourne en continu pendant des heures. Nous avons ajouté un redémarrage rapide de session entre deux groupes et un profil graphique verrouillé pour garantir une fluidité constante.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-24'): ?>
          <article class="devlog devlog--blood box-glow-dark-red reveal" aria-labelledby="devlog-9">
            <div class="devlog__media">
              <img src="/assets/img/devlog-environment.svg" alt="Illustration stylisée d'un environnement dark fantasy ouvert aux extensions et créations communautaires" width="600" height="400" loading="lazy" decoding="async">
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-crimson"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-24">24 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Communauté &amp; Modding</span>
              </div>
              <h2 id="devlog-9" class="devlog__title">DEVLOG #09 : Architecture des mods communautaires et extensions</h2>
              <p class="devlog__excerpt">
                Mystical Knight est gratuit et pensé pour durer grâce à sa communauté. Voici comment nous structurons l'intégration des mods joueurs et des extensions cosmétiques (skins, animations, emotes et lore) sans briser l'équilibrage.
              </p>
              <details>
                <summary class="btn btn--blood btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 24 décembre 2026</em></p>
                  <p>Dès la genèse du projet, nous voulions éviter tout modèle pay-to-win. Le cœur du jeu et l'ensemble de la progression restent accessibles gratuitement à tous les joueurs.</p>
                  <h4>1. Des données modulaires et sécurisées</h4>
                  <p>Les paquets de mods utilisent des descripteurs isolés pour les armures, les effets visuels ou les cartes personnalisées, avec vérification d'intégrité au lancement des parties multijoueurs.</p>
                  <h4>2. Financer le prochain contenu</h4>
                  <p>Les extensions optionnelles (skins d'armures runiques, animations d'attaque alternatives, emotes et chapitres de lore) financent directement le développement des futures zones et créatures.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-21'): ?>
          <article class="devlog box-glow-red reveal" aria-labelledby="devlog-8">
            <div class="devlog__media">
              <img src="/assets/img/trailer-cover.svg" alt="Visuel cinématique sombre de Mystical Knight illustrant l'ambiance sonore et musicale" width="1280" height="720" loading="lazy" decoding="async">
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-blood"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-21">21 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Audio &amp; Immersion</span>
              </div>
              <h2 id="devlog-8" class="devlog__title">DEVLOG #08 : Sound design et bande-son — Forger l'acier et l'abîme</h2>
              <p class="devlog__excerpt">
                Dans la brume épaisse, le son est souvent le premier avertissement avant le coup fatal. Plongée dans notre mixage dynamique : entre impacts métalliques lourds, nappes synthétiques sci-fi et chœurs funèbres.
              </p>
              <details>
                <summary class="btn btn--crimson btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 21 décembre 2026</em></p>
                  <p>L'identité hybride de <strong>Mystical Knight</strong> repose autant sur ce que l'on entend que sur ce que l'on voit. Nous associons des enregistrements bruts d'acier frotté à des textures électroniques graves.</p>
                  <h4>1. Lisibilité sonore en combat</h4>
                  <p>Chaque attaque ennemie majeure possède une signature acoustique distincte dans les médiums afin que les joueurs puissent déclencher une parade au bon timing même lorsque la caméra est bousculée.</p>
                  <h4>2. Musique adaptative par phase</h4>
                  <p>Les thèmes musicaux évoluent en temps réel selon la santé du boss, le nombre de chevaliers encore debout et la proximité de l'abîme numérique.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-17'): ?>
          <article class="devlog devlog--blood box-glow-dark-red reveal" aria-labelledby="devlog-7">
            <div class="devlog__media">
              <img src="/assets/img/devlog-combat.svg" alt="Illustration d'un affrontement souls-like contre un monstre massif dans l'obscurité" width="600" height="400" loading="lazy" decoding="async">
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-crimson"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-17">17 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Bestiaire &amp; IA</span>
              </div>
              <h2 id="devlog-7" class="devlog__title">DEVLOG #07 : Anatomie d'un boss — Affronter l'indicible à 4 chevaliers</h2>
              <p class="devlog__excerpt">
                Comment équilibrer un boss souls-like pour qu'il reste redoutable aussi bien en solo qu'en escouade de 4 joueurs ? Retour sur notre système d'aggro dynamique, d'attaques balayantes et de phases d'enragement.
              </p>
              <details>
                <summary class="btn btn--blood btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 17 décembre 2026</em></p>
                  <p>Le piège classique du multijoueur dans un souls-like est de transformer un boss en sac à PV encerclé par quatre joueurs. Notre IA réévalue constamment le positionnement de tout le groupe.</p>
                  <h4>1. Lecture des menaces et ripostes</h4>
                  <p>Lorsqu'un chevalier attaque dans le dos d'une créature, celle-ci peut enchaîner un revers rapide ou une onde de choc runique pour forcer l'escouade à se disperser et communiquer.</p>
                  <h4>2. Phases de rupture</h4>
                  <p>Briser la posture d'un boss ouvre une fenêtre critique partagée : un joueur peut déclencher une exécution tandis que ses alliés préparent un sort de soutien.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-14'): ?>
          <article class="devlog box-glow-red reveal" aria-labelledby="devlog-6">
            <div class="devlog__media">
              <img src="/assets/img/devlog-environment.svg" alt="Paysage brumeux éclairé par des lueurs pourpres et des ruines anciennes" width="600" height="400" loading="lazy" decoding="async">
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-blood"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-14">14 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Rendu &amp; Atmosphère</span>
              </div>
              <h2 id="devlog-6" class="devlog__title">DEVLOG #06 : La brume dynamique et l'éclairage volumétrique</h2>
              <p class="devlog__excerpt">
                La brume n'est pas qu'un décor dans Mystical Knight : elle dissimule les embuscades, réagit aux sortilèges et guide le regard vers les brasiers et reliques anciennes.
              </p>
              <details>
                <summary class="btn btn--crimson btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 14 décembre 2026</em></p>
                  <p>Nous avons développé un pipeline de brouillard volumétrique par tranches afin de conserver une atmosphère oppressante sans pénaliser les configurations modestes.</p>
                  <h4>1. Interaction avec la magie et les lames</h4>
                  <p>Un coup d'épée enflammée ou une décharge arcanique fend littéralement la brume pendant quelques fractions de seconde, révélant les silhouettes cachées alentour.</p>
                  <h4>2. Repères visuels dans l'obscurité</h4>
                  <p>Les points d'intérêt — sanctuaires, forges de campagne et portails — percent la grisaille par des contrastes francs de rouge sang et d'acier froid.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-10'): ?>
          <article class="devlog devlog--blood box-glow-dark-red reveal" aria-labelledby="devlog-5">
            <div class="devlog__media">
              <picture>
                <source srcset="/assets/img/devlog-marais.webp" type="image/webp">
                <img src="/assets/img/devlog-marais.jpg" alt="Marais runique illuminé par des feux follets et des artefacts technologiques anciens" width="800" height="447" loading="lazy" decoding="async">
              </picture>
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-crimson"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-10">10 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Magie &amp; Game Design</span>
              </div>
              <h2 id="devlog-5" class="devlog__title">DEVLOG #05 : Magie ancienne et reliques technologiques</h2>
              <p class="devlog__excerpt">
                À la croisée de la dark fantasy et de la science-fiction, notre système de sortilèges combine incantations runiques et noyaux d'énergie oubliés pour créer des builds hybrides uniques.
              </p>
              <details>
                <summary class="btn btn--blood btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 10 décembre 2026</em></p>
                  <p>Dans l'univers de <strong>Mystical Knight</strong>, la frontière entre sorcellerie ancestrale et technologie perdue s'est effondrée. Chaque chevalier peut équiper des catalyseurs runiques ou des relais d'abîme.</p>
                  <h4>1. Des sorts à risque et récompense</h4>
                  <p>Canaliser un sort puissant consomme de la ferveur mais laisse aussi le lanceur vulnérable : le placement et la protection des alliés deviennent essentiels.</p>
                  <h4>2. Synergies élémentaires</h4>
                  <p>Combiner une lame imprégnée de sang avec une marque gravifique d'un coéquipier déclenche des réactions dévastatrices contre les armures lourdes.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-07'): ?>
          <article class="devlog box-glow-red reveal" aria-labelledby="devlog-4">
            <div class="devlog__media">
              <picture>
                <source srcset="/assets/img/devlog-aethelgard.webp" type="image/webp">
                <img src="/assets/img/devlog-aethelgard.jpg" alt="Bastion d'Aethelgard conçu pour l'exploration et les combats coopératifs à quatre joueurs" width="800" height="447" loading="lazy" decoding="async">
              </picture>
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-blood"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-07">7 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Multijoueur &amp; Réseau</span>
              </div>
              <h2 id="devlog-4" class="devlog__title">DEVLOG #04 : Coopération de 1 à 4 joueurs — Architecture réseau</h2>
              <p class="devlog__excerpt">
                Un souls-like exige une précision millimétrée. Comment garantir des parades justes et des animations fluides lorsque quatre chevaliers combattent ensemble en ligne ?
              </p>
              <details>
                <summary class="btn btn--crimson btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 7 décembre 2026</em></p>
                  <p>Le multijoueur coopératif est au cœur de <strong>Mystical Knight</strong>. Nous avons conçu notre couche réseau pour que l'expérience reste fluide même avec une latence variable.</p>
                  <h4>1. Prédiction locale des esquives et parades</h4>
                  <p>Les actions défensives du joueur sont validées immédiatement côté client tout en restant arbitrées proprement pour éviter les désynchronisations lors des coups critiques.</p>
                  <h4>2. Entraide sur le champ de bataille</h4>
                  <p>Un chevalier tombé au combat peut être relevé par un allié au prix d'un court temps d'exposition, créant des moments de tension mémorables.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

<?php if ($today >= '2026-12-03'): ?>
          <article class="devlog devlog--blood box-glow-dark-red reveal" aria-labelledby="devlog-3">
            <div class="devlog__media">
              <img src="/assets/img/devlog-combat.svg" alt="Schéma stylisé d'un chevalier parant une attaque ennemie dans l'arène" width="600" height="400" loading="lazy" decoding="async">
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-crimson"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-12-03">3 décembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Combat &amp; Gameplay</span>
              </div>
              <h2 id="devlog-3" class="devlog__title">DEVLOG #03 : Système de combat souls-like — Parade, esquive et endurance</h2>
              <p class="devlog__excerpt">
                Chaque coup compte et chaque erreur se paie. Décryptage de notre boucle de combat : fenêtres de parade, gestion stricte de l'endurance et poids de l'acier dans les affrontements.
              </p>
              <details>
                <summary class="btn btn--blood btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 3 décembre 2026</em></p>
                  <p>Dans un souls-like, le ressenti manette en main fait toute la différence. Nous avons itéré longuement sur les courbes d'animation pour donner un vrai poids à chaque arme.</p>
                  <h4>1. Fenêtres d'engagement et d'annulation</h4>
                  <p>Une attaque lourde vous engage pleinement, mais une roulade ou une parade déclenchée dans les premières frames permet de récompenser la lecture rapide de l'adversaire.</p>
                  <h4>2. L'endurance comme ressource vitale</h4>
                  <p>Attaquer, bloquer et sprinter puisent dans la même jauge : gérer son souffle entre deux assauts est la clé de la survie dans la brume.</p>
                </div>
              </details>
            </div>
          </article>
<?php endif; ?>

          <article class="devlog box-glow-red reveal" aria-labelledby="devlog-2">
            <div class="devlog__media">
              <picture>
                <source srcset="/assets/img/devlog-aethelgard.webp" type="image/webp">
                <img src="/assets/img/devlog-aethelgard.jpg" alt="Concept art de la forteresse d'Aethelgard dans la brume, avec grues de levage, échafaudages et forges de campagne" width="800" height="447" loading="lazy" decoding="async">
              </picture>
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-blood"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-11-24">24 novembre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Architecture &amp; Worldbuilding</span>
              </div>
              <h2 id="devlog-2" class="devlog__title">DEVLOG #02 : Bâtir l'impossible - De la première esquisse à l'acier de nos forteresses</h2>
              <p class="devlog__excerpt">
                Voyageurs et alliés, l'hiver approche et à la forge, le rythme s'accélère. Aujourd'hui, nous vous ouvrons les portes du chantier le plus colossal de notre cycle de développement actuel : la conception technique et artistique de la forteresse d'Aethelgard.
              </p>
              <details>
                <summary class="btn btn--crimson btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <p><em>Publié par l'équipe de FLEXARION le 24 novembre 2026</em></p>
                  <p>Voyageurs et alliés, l’hiver approche et à la forge, le rythme s’accélère. Aujourd'hui, nous souhaitions vous ouvrir les portes du chantier le plus colossal de notre cycle de développement actuel : la conception technique et artistique de nos citadelles et forteresses de l’ombre.</p>
                  <p>Dans l'image conceptuelle ci-dessus, vous pouvez observer les travaux de la forteresse d'Aethelgard, l'un des hubs majeurs que vous explorerez (et défendrez) dans le jeu. Ce visuel traduit exactement la dualité que nous cherchons à insuffler à notre univers : la rencontre brutale entre la maçonnerie médiévale et l'ingénierie lourde, presque industrielle.</p>

                  <h4>1. Le défi de l’échelle et de l’ambiance</h4>
                  <p>L'un de nos principaux défis a été de rendre ces bastions « vivants » et fonctionnels, même au stade de leur construction ou de leur ruine. Pour cela, nos artistes et level designers ont travaillé main dans la main afin d’intégrer des échafaudages complexes, des grues de levage massives mues par d'énormes engrenages de fer et des forges de campagne actives en plein air. Chaque étincelle que vous voyez jaillir au premier plan, chaque cordage et chaque palan doit raconter l’effort désespéré d’un peuple qui tente de fortifier ses frontières contre l’indicible.</p>
                  <p>Dans le jeu final, vous pourrez interagir avec ces éléments : escalader des structures en chantier, utiliser des grues pour déplacer des charges ou des projectiles, et raviver des forges pour améliorer votre équipement en pleine campagne.</p>

                  <h4>2. Matériaux et éclairage : L'art du « Dark »</h4>
                  <p>Vous l'avez sans doute remarqué, nous avons banni toute lueur chaleureuse ou rassurante de ces décors. La lumière naturelle y est blafarde, presque étouffée par une brume forestière permanente et les fumées épaisses des chantiers.</p>
                  <ul>
                    <li><strong>Le contraste des forces :</strong> L’obscurité de l'acier et de la pierre humide est uniquement brisée par l’éclat éphémère des braseros, des torches et des scories incandescentes. C'est ce contraste qui donne au jeu sa signature visuelle et qui, nous l'espérons, vous procurera ce sentiment de solitude et de détermination à chaque fois que vous franchirez les portes d'un tel bastion.</li>
                    <li><strong>Technique :</strong> Nous avons développé un shader spécifique pour le rendu de la pierre et du métal mouillés, permettant d'accentuer l'aspect glacial de la pluie et de la brume sur les surfaces. Les reflets de la lumière sur les armures et les outils de nos bâtisseurs n'ont jamais été aussi réalistes.</li>
                  </ul>

                  <h4>3. Prochaines étapes : Donnez votre avis !</h4>
                  <p>Nos concepteurs de gameplay travaillent actuellement sur la physique des engins de siège et l’accessibilité des zones verticales (comme ces immenses échafaudages). Nous voulons que chaque recoin de ces forteresses puisse être exploité lors des combats.</p>
                  <p>Qu'en pensez-vous ? Préférez-vous aborder ces bastions par la force brute, au milieu des ouvriers et des soldats, ou en escaladant discrètement les structures temporaires à la faveur de la brume ?</p>
                  <p>Dites-le nous via la <a class="mail-link" href="/contact">page Contact</a> !</p>
                  <p><strong>L’équipe de FLEXARION</strong></p>
                </div>
              </details>
            </div>
          </article>

          <article class="devlog devlog--blood box-glow-dark-red reveal" aria-labelledby="devlog-1">
            <div class="devlog__media">
              <picture>
                <source srcset="/assets/img/devlog-marais.webp" type="image/webp">
                <img src="/assets/img/devlog-marais.jpg" alt="Concept art d'un marais brumeux avec un ponton de bois, des pierres runiques et des feux follets magiques" width="800" height="447" loading="lazy" decoding="async">
              </picture>
            </div>
            <div class="devlog__body">
              <div class="devlog__meta">
                <span class="text-crimson"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><time datetime="2026-10-28">28 octobre 2026</time></span>
                <span class="sep" aria-hidden="true">|</span>
                <span class="tag"><svg class="icon" aria-hidden="true"><use href="#i-tag"/></svg>Art &amp; Worldbuilding</span>
              </div>
              <h2 id="devlog-1" class="devlog__title">Devlog #01 : Genèse de Mystical Knight</h2>
              <p class="devlog__excerpt">
                De la première esquisse sur papier à l'intégration dans le moteur de jeu : plongée dans les choix artistiques qui définissent notre jeu RPG dark fantasy, entre chevalier, magie ancienne, monstres et brume étrange.
              </p>
              <details>
                <summary class="btn btn--blood btn--sm">
                  <span class="more">Lire l'article</span><span class="less">Réduire l'article</span>
                  <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
                </summary>
                <div class="devlog__full">
                  <h3 class="sr-only">Suite de l'article</h3>
                  <h4>Des croquis aux blocs 3D</h4>
                  <p>Dans notre studio indépendant, Mystical Knight est né d'une question simple : à quoi ressemblerait un RPG dark fantasy où un chevalier affronte des monstres au cœur d'une brume étrange, sur les ruines d'un monde ancien et technologique ? Les premiers croquis mélangeaient arcs-boutants, magie oubliée et reliques sci-fi.</p>
                  <h4>Une palette de sang, de brume et de magie</h4>
                  <p>Nous avons limité la palette à des noirs profonds et des rouges saturés. Les seules lueurs proviennent d'un halo magique ancien, des câbles et des vitraux, ce qui guide naturellement le joueur face aux dangers qui rôdent.</p>
                </div>
              </details>
            </div>
          </article>
        </div>
      </div>
    </section>
