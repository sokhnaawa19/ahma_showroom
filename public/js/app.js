/* ==========================================================================
   Ahma Showroom — script du site (aucune dépendance)
   - menu sur mobile
   - curseur « mon budget »
   - calcul en direct des façons d'acheter (fiche produit et commande)
   Le calcul reprend exactement celui de app/Support/Pricing.php ; le serveur
   recalcule toujours les montants au moment de la commande.
   ========================================================================== */
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  var fcfa = function (n) {
    return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' FCFA';
  };
  var arrondiSup = function (montant, pas) {
    return Math.ceil(Math.round(montant / pas * 1e6) / 1e6) * pas;
  };

  /* ---------- Menu mobile ---------- */
  var bouton = document.querySelector('[data-menu-bouton]');
  var menu = document.querySelector('[data-menu]');
  if (bouton && menu) {
    bouton.addEventListener('click', function () {
      var ouvert = menu.classList.toggle('ouvert');
      bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
  }

  /* ---------- Curseur de budget ---------- */
  document.querySelectorAll('[data-budget]').forEach(function (boite) {
    var curseur = boite.querySelector('input[type=range]');
    var sortie = boite.querySelector('[data-budget-valeur]');
    var rythme = boite.querySelector('[data-budget-rythme]');
    var mot = boite.querySelector('[data-budget-mot]');
    var bornes = boite.dataset.bornes ? JSON.parse(boite.dataset.bornes) : null;
    var mots = { jour: 'jour', semaine: 'semaine', mois: 'mois' };

    var afficher = function () {
      sortie.textContent = Math.round(curseur.value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    };
    curseur.addEventListener('input', afficher);

    if (rythme && bornes) {
      rythme.addEventListener('change', function () {
        var b = bornes[rythme.value];
        curseur.min = b.min; curseur.max = b.max; curseur.step = b.pas; curseur.value = b.defaut;
        if (mot) { mot.textContent = mots[rythme.value]; }
        afficher();
      });
    }
    afficher();
  });

  /* ---------- Façons d'acheter : calcul en direct ---------- */
  function plan(cfg, prix, apportPct, duree, rythme) {
    var r = cfg.rythmes[rythme];
    var total = arrondiSup(prix * (1 + (cfg.majorations[duree] || 0)), 500);
    var apport = Math.min(total, arrondiSup(total * apportPct / 100, 500));
    var reste = total - apport;
    var prevu = Math.max(1, Math.round(duree * r.par_mois));
    var echeance = reste > 0 ? arrondiSup(reste / prevu, r.arrondi) : 0;
    var nombre = reste > 0 ? Math.ceil(reste / echeance) : 0;
    return { total: total, frais: total - prix, apport: apport, reste: reste, echeance: echeance, nombre: nombre, mot: r.mot };
  }

  document.querySelectorAll('[data-achat]').forEach(function (racine) {
    var cfg = JSON.parse(racine.dataset.config);
    var prix = parseInt(racine.dataset.prix, 10);
    var seuilEpargne = parseFloat(racine.dataset.seuil);
    var premierVersement = parseInt(racine.dataset.premier, 10);

    var valeur = function (nom, defaut) {
      var el = racine.querySelector('[name="' + nom + '"]:checked') || racine.querySelector('select[name="' + nom + '"]');
      return el ? el.value : defaut;
    };
    var ecrire = function (cle, texte) {
      racine.querySelectorAll('[data-sortie="' + cle + '"]').forEach(function (el) { el.textContent = texte; });
    };

    var mettreAJour = function () {
      var mode = valeur('mode', 'comptant');
      var zone = racine.querySelector('select[name="zone"]');
      var livraison = zone ? parseInt(zone.selectedOptions[0].dataset.frais || '0', 10) : 0;
      var p = plan(cfg, prix, parseInt(valeur('deposit_pct', cfg.apports[0]), 10), parseInt(valeur('duration', 6), 10), valeur('rhythm', 'jour'));

      var seuil = Math.min(prix, arrondiSup(prix * seuilEpargne, 500));
      var premier = Math.min(prix, premierVersement);

      ecrire('credit-total', fcfa(p.total));
      ecrire('credit-frais', fcfa(p.frais));
      ecrire('credit-apport', fcfa(p.apport));
      ecrire('credit-echeance', fcfa(p.echeance));
      ecrire('credit-nombre', p.nombre + ' paiement' + (p.nombre > 1 ? 's' : ''));
      ecrire('credit-mot', p.mot);
      ecrire('epargne-seuil', fcfa(seuil));
      ecrire('epargne-solde', fcfa(prix - seuil));
      ecrire('livraison', livraison > 0 ? fcfa(livraison) : 'Gratuit');

      var total = prix + livraison, du = total;
      if (mode === 'credit') { total = p.total + livraison; du = p.apport + livraison; }
      if (mode === 'epargne') { du = premier; }
      ecrire('total', fcfa(total));
      ecrire('du', fcfa(du));

      racine.querySelectorAll('[data-panneau]').forEach(function (el) {
        el.hidden = el.dataset.panneau !== mode;
      });
      racine.querySelectorAll('[data-si-mode]').forEach(function (el) {
        el.hidden = el.dataset.siMode.split(' ').indexOf(mode) === -1;
      });

      /* Le paiement à la livraison n'existe que pour le comptant. */
      var aLaLivraison = racine.querySelector('input[name="payment_method"][value="livraison"]');
      if (aLaLivraison) {
        var bloque = mode !== 'comptant';
        aLaLivraison.disabled = bloque;
        aLaLivraison.closest('label').classList.toggle('indisponible', bloque);
        if (bloque && aLaLivraison.checked) {
          racine.querySelector('input[name="payment_method"]:not(:disabled)').checked = true;
        }
      }

    };

    racine.addEventListener('change', mettreAJour);
    mettreAJour();
  });

  /* ---------- Envoi automatique de petits formulaires (quantité, tri) ---------- */
  document.querySelectorAll('[data-envoi-auto]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

  /* ---------- Évite le double envoi d'une commande ---------- */
  document.querySelectorAll('form[data-une-fois]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var b = form.querySelector('button[type=submit]');
      if (b) { b.disabled = true; b.textContent = 'Envoi en cours…'; }
    });
  });
})();

/* ---------- Galerie de photos d'un produit : vignettes et agrandissement ---------- */
(function () {
  'use strict';
  document.querySelectorAll('[data-galerie]').forEach(function (galerie) {
    var grande = galerie.querySelector('[data-galerie-image]');
    var zoom = galerie.querySelector('[data-galerie-zoom]');
    if (!grande) { return; }

    galerie.querySelectorAll('[data-galerie-vignette]').forEach(function (vignette) {
      vignette.addEventListener('click', function () {
        grande.src = vignette.dataset.galerieVignette;
        if (zoom) { zoom.querySelector('img').src = vignette.dataset.galerieVignette; }
        galerie.querySelectorAll('[data-galerie-vignette]').forEach(function (v) { v.removeAttribute('aria-current'); });
        vignette.setAttribute('aria-current', 'true');
      });
    });

    var ouvrir = galerie.querySelector('[data-galerie-ouvrir]');
    if (ouvrir && zoom && zoom.showModal) {
      ouvrir.addEventListener('click', function () { zoom.showModal(); });
      zoom.addEventListener('click', function (e) { if (e.target === zoom) { zoom.close(); } });
    }
  });
})();

/* ---------- Notes vocales : lecture, progression, choix de la langue ---------- */
(function () {
  'use strict';
  // Petits souvenirs dans le navigateur du visiteur (langue choisie, bulle déjà vue). Sans effet si le stockage est bloqué.
  var memoire = {
    lire: function (cle) { try { return window.localStorage.getItem(cle); } catch (e) { return null; } },
    ecrire: function (cle, valeur) { try { window.localStorage.setItem(cle, valeur); } catch (e) { /* rien */ } }
  };
  var duree = function (s) {
    if (!isFinite(s) || s <= 0) { return ''; }
    s = Math.round(s);
    return Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
  };

  var lecteurs = [];

  document.querySelectorAll('[data-voix]').forEach(function (bloc) {
    var audio = bloc.querySelector('[data-voix-audio]');
    var bouton = bloc.querySelector('[data-voix-bouton]');
    var temps = bloc.querySelector('[data-voix-temps]');
    var barres = bloc.querySelectorAll('[data-voix-onde] i');
    var choix = bloc.querySelectorAll('[data-voix-langue]');

    var afficher = function () {
      var t = audio.currentTime, d = audio.duration;
      if (bloc.classList.contains('voix-neuve')) {
        temps.textContent = 'Appuyez pour écouter' + (d ? ' · ' + duree(d) : '');
      } else {
        temps.textContent = t > 0 ? duree(t) + ' / ' + duree(d) : duree(d);
      }
      var lues = d ? Math.round(barres.length * t / d) : 0;
      barres.forEach(function (b, i) { b.classList.toggle('lu', i < lues); });
    };

    var choisirLangue = function (bouton, lancer) {
      audio.src = bouton.dataset.voixLangue;
      choix.forEach(function (c) { c.setAttribute('aria-pressed', c === bouton ? 'true' : 'false'); });
      bloc.querySelectorAll('[data-voix-transcription]').forEach(function (p) { p.hidden = p.dataset.voixTranscription !== bouton.dataset.voixLangue; });
      if (lancer) { audio.play(); }
    };

    var jouer = function () {
      document.querySelectorAll('[data-voix-audio]').forEach(function (a) { if (a !== audio) { a.pause(); } });
      audio.play();
    };

    bouton.addEventListener('click', function () { if (audio.paused) { jouer(); } else { audio.pause(); } });

    audio.addEventListener('play', function () {
      bloc.classList.add('joue');
      bloc.classList.remove('voix-neuve');
      bouton.setAttribute('aria-label', 'Mettre en pause');
      memoire.ecrire('ahma-bulle-vue', '1');
      var bulle = document.querySelector('[data-voix-bulle]');
      if (bulle) { bulle.hidden = true; }
    });
    audio.addEventListener('pause', function () { bloc.classList.remove('joue'); bouton.setAttribute('aria-label', 'Écouter la note vocale'); });
    audio.addEventListener('ended', function () { audio.currentTime = 0; afficher(); });
    audio.addEventListener('timeupdate', afficher);
    audio.addEventListener('loadedmetadata', afficher);

    choix.forEach(function (c) {
      c.addEventListener('click', function () {
        memoire.ecrire('ahma-langue', c.dataset.langue);   // retenue pour toutes les notes du site
        choisirLangue(c, !audio.paused);
      });
    });

    // Langue déjà choisie par ce visiteur sur une autre page.
    var langue = memoire.lire('ahma-langue');
    choix.forEach(function (c) { if (langue && c.dataset.langue === langue && c.getAttribute('aria-pressed') !== 'true') { choisirLangue(c, false); } });

    lecteurs.push({ cle: bloc.dataset.voixCle, bloc: bloc, jouer: jouer });
  });

  /* Bulle de bienvenue : première visite seulement, après un court instant. */
  var bulle = document.querySelector('[data-voix-bulle]');
  if (bulle && !memoire.lire('ahma-bulle-vue')) {
    var lecteur = lecteurs.filter(function (l) { return l.cle === bulle.dataset.voixBulle; })[0];
    if (lecteur) {
      window.setTimeout(function () { bulle.hidden = false; }, 2500);
      bulle.querySelector('[data-voix-bulle-jouer]').addEventListener('click', function () {
        bulle.hidden = true;
        lecteur.bloc.scrollIntoView({ behavior: 'smooth', block: 'center' });
        lecteur.jouer();
      });
      bulle.querySelector('[data-voix-bulle-fermer]').addEventListener('click', function () {
        bulle.hidden = true;
        memoire.ecrire('ahma-bulle-vue', '1');
      });
    }
  }
})();
