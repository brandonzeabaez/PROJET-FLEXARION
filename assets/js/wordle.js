/* =========================================================
   FLEXARION — Wordle RPG (mot du jour + partie libre)
   Vanilla JS, aucune dépendance, compatible CSP (fichier externe).
   ========================================================= */
(function () {
  "use strict";

  var root = document.querySelector("[data-wordle]");
  if (!root) return;

  /* ---------- Dictionnaire RPG (5 lettres, sans accents) ---------- */
  var WORDS = [
    ["MAGIE", "Art de manipuler les forces mystiques et les sortilèges."],
    ["ORQUE", "Guerrier brutal à la peau verdâtre, ennemi classique des RPG."],
    ["HACHE", "Arme tranchante favorite des barbares et des nains."],
    ["LANCE", "Arme d'hast qui tient l'ennemi à distance."],
    ["QUETE", "Quête : mission confiée au héros, source d'expérience et de butin."],
    ["RUNES", "Symboles anciens gravés, porteurs d'un pouvoir magique."],
    ["SABRE", "Lame courbe et tranchante des duellistes."],
    ["GEMME", "Pierre précieuse sertie pour enchanter une arme."],
    ["FORGE", "Atelier où l'on façonne et améliore son équipement."],
    ["BRUME", "Voile mystérieux qui dissimule monstres et secrets."],
    ["TROLL", "Créature massive capable de régénérer ses blessures."],
    ["GOULE", "Mort-vivant affamé hantant cimetières et cryptes."],
    ["LICHE", "Sorcier mort-vivant ayant lié son âme à un phylactère."],
    ["DEMON", "Démon : entité infernale invoquée depuis les abysses."],
    ["NAINS", "Peuple robuste de mineurs et de forgerons légendaires."],
    ["ELFES", "Peuple ancien et gracieux, maître de l'arc et de la magie."],
    ["MAGES", "Lanceurs de sorts qui puisent dans le mana."],
    ["DAGUE", "Lame courte, arme de prédilection des voleurs."],
    ["FLEAU", "Fléau : arme à chaîne terminée par une boule hérissée."],
    ["GRAAL", "Relique sacrée, objet de la quête ultime."],
    ["AUTEL", "Pierre sacrée où s'accomplissent prières et rituels."],
    ["TOMBE", "Sépulture souvent piégée et gardée par des spectres."],
    ["OMBRE", "Ténèbres où se cachent assassins et créatures."],
    ["SORTS", "Formules magiques lancées par les mages."],
    ["TOTEM", "Objet sacré conférant la protection des esprits."],
    ["BATON", "Bâton : catalyseur des mages pour canaliser la magie."],
    ["ARENE", "Arène : lieu de combats où s'affrontent les champions."],
    ["CLERC", "Prêtre guerrier capable de soigner ses alliés."],
    ["BARDE", "Musicien aventurier dont les chants inspirent le groupe."],
    ["MOINE", "Combattant à mains nues maîtrisant son énergie intérieure."],
    ["BUTIN", "Trésor récupéré sur les monstres vaincus."],
    ["SCEAU", "Marque magique qui scelle une porte ou un pouvoir."],
    ["ARMES", "Équipement offensif indispensable à tout aventurier."],
    ["GARDE", "Posture défensive pour parer les attaques."],
    ["HYDRE", "Monstre dont les têtes repoussent quand on les tranche."],
    ["GOLEM", "Colosse de pierre animé par la magie."],
    ["OGRES", "Géants voraces et brutaux des contrées sauvages."],
    ["CRANE", "Crâne : relique osseuse ornant les autels des nécromanciens."],
    ["TRONE", "Trône : siège du roi, enjeu des guerres de royaumes."],
    ["FIOLE", "Petit flacon contenant potions et élixirs."],
    ["EPEES", "Épées : lames emblématiques des chevaliers."],
    ["PIEGE", "Piège : mécanisme caché qui guette l'aventurier imprudent."]
  ];

  var ROWS = 6;
  var COLS = 5;
  var EPOCH = Date.UTC(2026, 11, 1); // Mot du jour n°1 : 1er décembre 2026
  var STORE_KEY = "flexarion-wordle-v1";
  var STATS_KEY = "flexarion-wordle-stats-v1";
  var WIN_MESSAGES = [
    "Coup critique ! Légendaire !",
    "Magistral, archimage !",
    "Splendide, paladin !",
    "Bien joué, aventurier !",
    "Victoire arrachée de haute lutte !",
    "Ouf ! Sauvé in extremis !"
  ];

  var reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var canAnimate = !reducedMotion && typeof Element.prototype.animate === "function";

  /* ---------- Éléments ---------- */
  var rows = root.querySelectorAll(".wordle__row");
  var keyboard = root.querySelector("[data-wordle-keyboard]");
  var messageEl = root.querySelector("[data-wordle-message]");
  var modeEl = root.querySelector("[data-wordle-mode]");
  var result = root.querySelector("[data-wordle-result]");
  var resultTitle = root.querySelector("[data-result-title]");
  var resultWord = root.querySelector("[data-result-word]");
  var resultDef = root.querySelector("[data-result-def]");
  var countdownEl = root.querySelector("[data-countdown]");
  var countdownWrap = root.querySelector("[data-countdown-wrap]");
  var shareBtn = root.querySelector("[data-wordle-share]");
  var dailyBtns = root.querySelectorAll("[data-wordle-daily]");
  var practiceBtns = root.querySelectorAll("[data-wordle-practice]");

  /* ---------- Utilitaires ---------- */
  function gcd(a, b) { while (b) { var t = b; b = a % b; a = t; } return a; }
  var STEP = 11;
  while (gcd(STEP, WORDS.length) !== 1) STEP++;

  function dayNumber() {
    var now = new Date();
    return Math.floor((Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()) - EPOCH) / 86400000);
  }
  function dailyIndex(day) {
    var n = WORDS.length;
    return (((day * STEP + 5) % n) + n) % n;
  }
  function readJSON(key, fallback) {
    try { var v = JSON.parse(window.localStorage.getItem(key)); return v || fallback; } catch (e) { return fallback; }
  }
  function writeJSON(key, value) {
    try { window.localStorage.setItem(key, JSON.stringify(value)); } catch (e) { /* stockage indisponible */ }
  }
  function setMessage(text) { messageEl.textContent = text; }

  function evaluate(guess, answer) {
    var marks = [];
    var counts = {};
    var i;
    for (i = 0; i < COLS; i++) {
      if (guess[i] === answer[i]) {
        marks[i] = "correct";
      } else {
        marks[i] = "absent";
        counts[answer[i]] = (counts[answer[i]] || 0) + 1;
      }
    }
    for (i = 0; i < COLS; i++) {
      if (marks[i] !== "correct" && counts[guess[i]] > 0) {
        marks[i] = "present";
        counts[guess[i]]--;
      }
    }
    return marks;
  }

  /* ---------- État ---------- */
  var state = null;
  var busy = false;

  function answerWord() { return WORDS[state.answer][0]; }

  function setTile(tile, letter, mark) {
    tile.textContent = letter;
    tile.className = "wtile wordle__tile" + (letter ? " is-filled" : "") + (mark ? " wtile--" + mark : "");
  }

  function paintKeys() {
    var rank = { absent: 1, present: 2, correct: 3 };
    var best = {};
    var answer = answerWord();
    state.guesses.forEach(function (guess) {
      evaluate(guess, answer).forEach(function (mark, i) {
        var l = guess[i];
        if (!best[l] || rank[mark] > rank[best[l]]) best[l] = mark;
      });
    });
    keyboard.querySelectorAll("[data-key]").forEach(function (key) {
      var k = key.getAttribute("data-key");
      key.classList.remove("is-correct", "is-present", "is-absent");
      if (best[k]) key.classList.add("is-" + best[k]);
    });
  }

  function render() {
    var answer = answerWord();
    for (var r = 0; r < ROWS; r++) {
      var tiles = rows[r].children;
      var guess = state.guesses[r];
      var marks = guess ? evaluate(guess, answer) : null;
      for (var c = 0; c < COLS; c++) {
        var letter = guess ? guess[c] : (r === state.guesses.length ? (state.current[c] || "") : "");
        setTile(tiles[c], letter, marks ? marks[c] : null);
      }
    }
    paintKeys();
  }

  function setModeUI() {
    var daily = state.mode === "daily";
    modeEl.textContent = daily ? "Mot du jour n°" + (state.day + 1) : "Partie libre";
    dailyBtns.forEach(function (b) { b.hidden = daily; });
    countdownWrap.hidden = !daily;
  }

  function loadDaily() {
    var day = dayNumber();
    var saved = readJSON(STORE_KEY, null);
    var guesses = (saved && saved.day === day && Array.isArray(saved.guesses)) ? saved.guesses.slice(0, ROWS) : [];
    state = {
      mode: "daily",
      day: day,
      answer: dailyIndex(day),
      guesses: guesses,
      current: "",
      status: (saved && saved.day === day && saved.status) ? saved.status : "playing"
    };
    busy = false;
    render();
    setModeUI();
    if (state.status === "playing") {
      result.hidden = true;
      setMessage(guesses.length ? "Reprenez votre quête là où vous l'aviez laissée." : "Tapez votre premier mot de 5 lettres.");
    } else {
      showResult(false);
      setMessage("Vous avez déjà relevé le défi du jour. Revenez demain !");
    }
  }

  function startPractice() {
    var today = dailyIndex(dayNumber());
    var idx;
    do { idx = Math.floor(Math.random() * WORDS.length); } while (WORDS.length > 1 && idx === today);
    state = { mode: "practice", day: null, answer: idx, guesses: [], current: "", status: "playing" };
    busy = false;
    result.hidden = true;
    render();
    setModeUI();
    setMessage("Partie libre : un mot RPG tiré au hasard, sans limite !");
  }

  function saveDaily() {
    if (state.mode !== "daily") return;
    writeJSON(STORE_KEY, { day: state.day, guesses: state.guesses, status: state.status });
  }

  function recordStats() {
    var s = readJSON(STATS_KEY, null) || {};
    s.played = s.played || 0;
    s.wins = s.wins || 0;
    s.streak = s.streak || 0;
    s.maxStreak = s.maxStreak || 0;
    if (s.lastDay === state.day) return;
    s.played++;
    if (state.status === "won") {
      s.wins++;
      s.streak = (s.lastWinDay === state.day - 1) ? s.streak + 1 : 1;
      s.lastWinDay = state.day;
      s.maxStreak = Math.max(s.maxStreak, s.streak);
    } else {
      s.streak = 0;
    }
    s.lastDay = state.day;
    writeJSON(STATS_KEY, s);
  }

  function renderStats() {
    var s = readJSON(STATS_KEY, null) || {};
    var played = s.played || 0;
    var values = {
      played: played,
      winrate: played ? Math.round(((s.wins || 0) / played) * 100) + " %" : "0 %",
      streak: s.streak || 0,
      maxStreak: s.maxStreak || 0
    };
    root.querySelectorAll("[data-stat]").forEach(function (el) {
      el.textContent = values[el.getAttribute("data-stat")];
    });
  }

  function showResult(animate) {
    var won = state.status === "won";
    var entry = WORDS[state.answer];
    resultTitle.textContent = won
      ? "Victoire en " + state.guesses.length + "/" + ROWS + " !"
      : "Le sortilège a échoué…";
    resultWord.textContent = entry[0];
    resultDef.textContent = entry[1];
    renderStats();
    result.hidden = false;
    if (animate && canAnimate) {
      result.animate(
        [{ opacity: 0, transform: "translateY(12px)" }, { opacity: 1, transform: "translateY(0)" }],
        { duration: 450, easing: "cubic-bezier(0.22, 1, 0.36, 1)" }
      );
    }
  }

  /* ---------- Animations ---------- */
  function pop(tile) {
    if (!canAnimate) return;
    tile.animate([{ transform: "scale(1)" }, { transform: "scale(1.12)" }, { transform: "scale(1)" }], { duration: 140 });
  }
  function shake(row) {
    if (!canAnimate) return;
    row.animate(
      [
        { transform: "translateX(0)" }, { transform: "translateX(-8px)" }, { transform: "translateX(8px)" },
        { transform: "translateX(-6px)" }, { transform: "translateX(6px)" }, { transform: "translateX(0)" }
      ],
      { duration: 380 }
    );
  }
  function celebrate(row) {
    if (!canAnimate) return;
    Array.prototype.forEach.call(row.children, function (tile, i) {
      tile.animate(
        [{ transform: "translateY(0)" }, { transform: "translateY(-18px)" }, { transform: "translateY(0)" }],
        { duration: 420, delay: i * 90, easing: "ease-out" }
      );
    });
  }
  function revealRow(rowIndex, guess, marks, done) {
    var tiles = rows[rowIndex].children;
    if (!canAnimate) {
      for (var i = 0; i < COLS; i++) setTile(tiles[i], guess[i], marks[i]);
      done();
      return;
    }
    Array.prototype.forEach.call(tiles, function (tile, i) {
      var first = tile.animate(
        [{ transform: "rotateX(0deg)" }, { transform: "rotateX(90deg)" }],
        { duration: 220, delay: i * 260, easing: "ease-in", fill: "forwards" }
      );
      first.onfinish = function () {
        setTile(tile, guess[i], marks[i]);
        var second = tile.animate(
          [{ transform: "rotateX(90deg)" }, { transform: "rotateX(0deg)" }],
          { duration: 220, easing: "ease-out", fill: "forwards" }
        );
        second.onfinish = function () {
          first.cancel();
          second.cancel();
          if (i === COLS - 1) done();
        };
      };
    });
  }

  /* ---------- Saisie ---------- */
  function addLetter(letter) {
    if (busy || state.status !== "playing" || state.current.length >= COLS) return;
    state.current += letter;
    var tile = rows[state.guesses.length].children[state.current.length - 1];
    setTile(tile, letter, null);
    pop(tile);
  }

  function removeLetter() {
    if (busy || state.status !== "playing" || !state.current.length) return;
    var tile = rows[state.guesses.length].children[state.current.length - 1];
    state.current = state.current.slice(0, -1);
    setTile(tile, "", null);
  }

  function submit() {
    if (busy || state.status !== "playing") return;
    var rowIndex = state.guesses.length;
    if (state.current.length < COLS) {
      setMessage("Il faut 5 lettres pour lancer le sort !");
      shake(rows[rowIndex]);
      return;
    }
    var guess = state.current;
    var answer = answerWord();
    var marks = evaluate(guess, answer);

    state.guesses.push(guess);
    state.current = "";
    if (guess === answer) state.status = "won";
    else if (state.guesses.length >= ROWS) state.status = "lost";

    if (state.mode === "daily") {
      saveDaily();
      if (state.status !== "playing") recordStats();
    }

    busy = true;
    revealRow(rowIndex, guess, marks, function () {
      busy = false;
      paintKeys();
      if (state.status === "won") {
        setMessage(WIN_MESSAGES[rowIndex]);
        celebrate(rows[rowIndex]);
        window.setTimeout(function () { showResult(true); }, canAnimate ? 650 : 0);
      } else if (state.status === "lost") {
        setMessage("Le mot mystère était « " + answer + " ».");
        shake(rows[rowIndex]);
        showResult(true);
      } else {
        var good = marks.filter(function (m) { return m === "correct"; }).length;
        var near = marks.filter(function (m) { return m === "present"; }).length;
        setMessage(
          "Essai " + (rowIndex + 1) + "/" + ROWS + " : " +
          good + " lettre" + (good > 1 ? "s" : "") + " bien placée" + (good > 1 ? "s" : "") + ", " +
          near + " mal placée" + (near > 1 ? "s" : "") + "."
        );
      }
    });
  }

  keyboard.addEventListener("click", function (e) {
    var key = e.target.closest("[data-key]");
    if (!key) return;
    var k = key.getAttribute("data-key");
    if (k === "ENTER") submit();
    else if (k === "BACK") removeLetter();
    else addLetter(k);
  });

  document.addEventListener("keydown", function (e) {
    if (e.ctrlKey || e.metaKey || e.altKey) return;
    var target = e.target;
    if (target && /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName)) return;

    if (e.key === "Enter") {
      var onKey = target && target.closest && target.closest(".wordle__key");
      var onControl = target && target.closest && target.closest("a, button, summary");
      if (onControl && !onKey) return;
      e.preventDefault();
      submit();
      return;
    }
    if (e.key === "Backspace") {
      e.preventDefault();
      removeLetter();
      return;
    }
    var k = e.key.length === 1 && e.key.normalize ? e.key.normalize("NFD").replace(/[\u0300-\u036f]/g, "") : e.key;
    if (/^[a-zA-Z]$/.test(k)) addLetter(k.toUpperCase());
  });

  /* ---------- Partage ---------- */
  function shareText() {
    var answer = answerWord();
    var score = state.status === "won" ? state.guesses.length : "X";
    var head = state.mode === "daily"
      ? "Wordle RPG Flexarion n°" + (state.day + 1)
      : "Wordle RPG Flexarion (partie libre)";
    var lines = state.guesses.map(function (g) {
      return evaluate(g, answer).map(function (m) {
        return m === "correct" ? "🟥" : (m === "present" ? "🟨" : "⬛");
      }).join("");
    });
    return head + " " + score + "/" + ROWS + "\n\n" + lines.join("\n") + "\n\n" + window.location.origin + "/wordle";
  }

  if (shareBtn) {
    shareBtn.addEventListener("click", function () {
      var text = shareText();
      var coarse = window.matchMedia("(pointer: coarse)").matches;
      if (coarse && navigator.share) {
        navigator.share({ text: text }).catch(function () {});
        return;
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(
          function () { setMessage("Résultat copié ! Partagez-le avec votre guilde."); },
          function () { setMessage("Copie impossible : sélectionnez et copiez votre résultat manuellement."); }
        );
      } else {
        setMessage("Copie impossible sur ce navigateur.");
      }
    });
  }

  dailyBtns.forEach(function (b) { b.addEventListener("click", loadDaily); });
  practiceBtns.forEach(function (b) { b.addEventListener("click", startPractice); });

  /* ---------- Compte à rebours jusqu'au prochain mot ---------- */
  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function tick() {
    var now = new Date();
    var next = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1);
    var diff = Math.max(0, Math.floor((next - now) / 1000));
    countdownEl.textContent = pad(Math.floor(diff / 3600)) + ":" + pad(Math.floor((diff % 3600) / 60)) + ":" + pad(diff % 60);
    if (state && state.mode === "daily" && state.day !== dayNumber() && !busy) loadDaily();
  }

  root.classList.add("is-ready");
  loadDaily();
  tick();
  window.setInterval(tick, 1000);
})();
