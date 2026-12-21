<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion – SCOLA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,800&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#0d3b4c;
    --ink-2:#14566b;
    --paper:#fbf6ea;
    --line:#e0d6bf;
    --pen:#e0452f;
    --ok:#1d8a5a;
    --muted:#5b6b73;
    --sun:#f2a93b;
    --font:'Bricolage Grotesque','Segoe UI',system-ui,sans-serif;
  }
  *{box-sizing:border-box;margin:0}
  html,body{min-height:100%}
  body{font-family:var(--font);color:var(--ink);background:var(--paper);display:grid;grid-template-columns:1.05fr 1fr;min-height:100vh}

  /* ---------- Gauche : relevé animé ---------- */
  .stage{background:radial-gradient(900px 520px at 15% 0%,#1d7388 0%,transparent 60%),linear-gradient(165deg,#10505f,#082a37);display:grid;place-items:center;padding:48px;position:relative;overflow:hidden}
  .stage::before{
    content:"";position:absolute;inset:0;
    background:repeating-linear-gradient(to bottom,transparent 0 39px,rgba(255,255,255,.05) 39px 40px);
  }
  .sun{position:absolute;right:-90px;top:-90px;width:320px;height:320px;border-radius:50%;background:radial-gradient(circle,rgba(242,169,59,.55) 0%,rgba(242,169,59,.12) 55%,transparent 70%)}
  .waves{position:absolute;left:0;right:0;bottom:0;width:100%;height:150px}
  .sheet{position:relative;z-index:1;width:min(420px,100%);background:var(--paper);color:var(--ink);padding:24px 28px 40px;border-top:6px solid var(--sun);border-radius:4px;box-shadow:0 30px 60px rgba(0,0,0,.35);transform:rotate(-1.5deg)}
  .sheet h2{font-size:15px;font-weight:600;color:var(--muted);margin-bottom:2px}
  .sheet .who{font-size:22px;font-weight:800;letter-spacing:-.01em;margin-bottom:18px}
  .head{display:grid;grid-template-columns:1fr 44px 56px;gap:8px;font-size:12px;color:var(--muted);padding-bottom:6px;border-bottom:2px solid var(--ink)}
  .head span:not(:first-child){text-align:right}

  /* état initial = caché ; la classe .play déclenche la séquence */
  .row,.avg,.rank,.stamp{opacity:0;transition:opacity .45s ease,transform .45s ease}
  .row{display:grid;grid-template-columns:1fr 44px 56px;gap:8px;padding:10px 0;border-bottom:1px solid var(--line);font-size:15px;transform:translateY(8px)}
  .row .c{color:var(--muted);text-align:right}
  .row .n{font-weight:800;text-align:right;font-variant-numeric:tabular-nums}
  .avg{display:flex;justify-content:space-between;align-items:center;padding-top:18px;position:relative;transform:translateY(8px)}
  .avg b{font-size:15px}
  .avg .val{font-size:40px;font-weight:800;letter-spacing:-.03em;position:relative;padding:0 10px;font-variant-numeric:tabular-nums}
  .avg svg{position:absolute;left:-8px;top:-8px;width:calc(100% + 16px);height:calc(100% + 16px);overflow:visible}
  .avg ellipse{fill:none;stroke:var(--pen);stroke-width:3;stroke-linecap:round;stroke-dasharray:260;stroke-dashoffset:260;transition:stroke-dashoffset .9s ease}
  .rank{margin-top:10px;font-size:14px;color:var(--muted);transform:translateY(6px)}
  .rank b{color:var(--ink)}
  .stamp{position:absolute;right:18px;bottom:-16px;border:3px solid var(--ok);color:var(--ok);background:var(--paper);font-weight:800;font-size:20px;padding:2px 12px;border-radius:4px;transform:rotate(-8deg) scale(1.8);transition:opacity .2s ease,transform .3s cubic-bezier(.2,1.4,.4,1)}
  .tag{position:absolute;left:48px;bottom:40px;color:rgba(255,255,255,.85);font-size:14px;z-index:1;max-width:300px;line-height:1.4}

  .sheet.play .row{opacity:1;transform:none;transition-delay:var(--d)}
  .sheet.play .avg{opacity:1;transform:none;transition-delay:3.4s}
  .sheet.play .avg ellipse{stroke-dashoffset:0;transition-delay:4.3s}
  .sheet.play .rank{opacity:1;transform:none;transition-delay:5.0s}
  .sheet.play .stamp{opacity:1;transform:rotate(-8deg) scale(1);transition-delay:5.6s}
  /* sortie rapide : pas de délai sur le retour à l'état caché */
  .sheet:not(.play) .avg ellipse{transition-duration:.3s}

  /* ---------- Droite : formulaire ---------- */
  .panel{display:grid;place-items:center;padding:40px 24px}
  form{width:min(380px,100%)}
  .brand{font-size:34px;font-weight:800;letter-spacing:-.03em}
  .brand::after{content:"";display:block;width:38px;height:4px;border-radius:2px;background:var(--sun);margin-top:8px}
  .sub{color:var(--muted);margin:14px 0 30px}
  label{display:block;font-size:14px;font-weight:600;margin-bottom:6px}
  .field{margin-bottom:18px;position:relative}
  input{width:100%;font:inherit;font-size:16px;padding:12px 14px;border:1.5px solid var(--line);border-radius:6px;background:#fff;color:var(--ink);transition:border-color .15s, box-shadow .15s}
  input:focus{outline:none;border-color:var(--ink);box-shadow:0 0 0 3px rgba(20,86,107,.22)}
  input.invalid{border-color:var(--pen)}
  #password{padding-right:84px}
  .toggle{position:absolute;right:8px;top:33px;background:none;border:0;font:inherit;font-size:13px;color:var(--muted);cursor:pointer;padding:6px 8px}
  .toggle:hover{color:var(--ink)}
  .toggle:focus-visible{outline:2px solid var(--ink);border-radius:4px}
  .caps{font-size:13px;color:#8a5a00;margin-top:6px}
  button.go{width:100%;font:inherit;font-weight:600;font-size:16px;padding:13px;border:0;border-radius:6px;background:var(--ink);color:#fff;cursor:pointer;transition:background .15s, transform .1s, opacity .15s}
  button.go:hover{background:var(--ink-2)}
  button.go:active{transform:scale(.99)}
  button.go:disabled{opacity:.7;cursor:progress}
  button.go:focus-visible{outline:3px solid var(--sun);outline-offset:2px}
  .error{background:#fdebe7;color:#8f2413;border-left:4px solid var(--pen);padding:10px 12px;border-radius:4px;font-size:14px;margin-bottom:18px;animation:shake .35s}
  .ok{background:#e8f4ee;color:#14573f;border-left:4px solid var(--ok);padding:10px 12px;border-radius:4px;font-size:14px;margin-bottom:18px}
  .forgot{display:block;text-align:center;margin-top:18px;font-size:14px;color:var(--ink);text-underline-offset:3px}
  @keyframes shake{20%{transform:translateX(-6px)}40%{transform:translateX(5px)}60%{transform:translateX(-3px)}80%{transform:translateX(2px)}}

  /* ---------- Mobile : relevé compact au-dessus du formulaire ---------- */
  @media (max-width:820px){
    body{grid-template-columns:1fr;grid-template-rows:auto 1fr}
    .stage{padding:22px 18px 30px}
    .tag{display:none}
    .sheet{width:min(340px,100%);padding:18px 18px 30px}
    .sheet .who{font-size:18px;margin-bottom:10px}
    .row{padding:7px 0;font-size:14px}
    .avg .val{font-size:30px}
    .panel{padding:28px 20px 40px;align-items:start}
  }

  @media (prefers-reduced-motion:reduce){
    .row,.avg,.rank,.stamp{transition:none!important;opacity:1;transform:none}
    .stamp{transform:rotate(-8deg)}
    .avg ellipse{transition:none!important;stroke-dashoffset:0}
    .error{animation:none}
  }
</style>
</head>
<body>

<section class="stage" aria-hidden="true">
  <div class="sun"></div>
  <svg class="waves" viewBox="0 0 1200 150" preserveAspectRatio="none">
    <path d="M0 70 C150 30 300 110 450 70 S750 30 900 70 S1100 100 1200 60 V150 H0Z" fill="rgba(255,255,255,.05)"/>
    <path d="M0 105 C160 70 320 140 480 105 S780 70 940 105 S1120 130 1200 100 V150 H0Z" fill="rgba(255,255,255,.07)"/>
  </svg>
  <div class="sheet" id="sheet">
    <h2>Relevé de notes</h2>
    <div class="who">Semestre 1</div>
    <div class="head"><span>Module</span><span>Coef.</span><span>Note</span></div>
    <div class="row" style="--d:.5s"><span>Programmation</span><span class="c">3</span><span class="n">15,50</span></div>
    <div class="row" style="--d:1.2s"><span>Base de données</span><span class="c">3</span><span class="n">14,00</span></div>
    <div class="row" style="--d:1.9s"><span>Réseaux</span><span class="c">2</span><span class="n">13,50</span></div>
    <div class="row" style="--d:2.6s"><span>Anglais</span><span class="c">1</span><span class="n">16,00</span></div>
    <div class="avg">
      <b>Moyenne générale</b>
      <span class="val"><span id="avgNum">14,61</span>
        <svg viewBox="0 0 100 50" preserveAspectRatio="none"><ellipse cx="50" cy="25" rx="48" ry="22"/></svg>
      </span>
    </div>
    <div class="rank">Rang : <b>3</b> sur 28</div>
    <div class="stamp">ADMIS</div>
  </div>
  <p class="tag">Vos notes, vos moyennes et votre rang, au même endroit.</p>
</section>

<main class="panel">
  <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
    @csrf
    <div class="brand">SCOLA</div>
    <p class="sub">Connectez-vous avec votre nom d'utilisateur.</p>

    @if (session('status'))
      <div class="ok" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
      <div class="error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="field">
      <label for="username">Nom d'utilisateur</label>
      <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" autocapitalize="none" spellcheck="false" autofocus required>
    </div>

    <div class="field">
      <label for="password">Mot de passe</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      <button type="button" class="toggle" id="toggle" aria-controls="password">Afficher</button>
      <div class="caps" id="caps" hidden>Verr. Maj. est activé.</div>
    </div>

    <button type="submit" class="go" id="go">Se connecter</button>

    @if (Route::has('password.request'))
      <a class="forgot" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
    @endif
  </form>
</main>

<script>
  /* Afficher / masquer le mot de passe */
  const pwd = document.getElementById('password');
  const toggle = document.getElementById('toggle');
  toggle.addEventListener('click', () => {
    const show = pwd.type === 'password';
    pwd.type = show ? 'text' : 'password';
    toggle.textContent = show ? 'Masquer' : 'Afficher';
  });

  /* Alerte Verr. Maj. */
  const caps = document.getElementById('caps');
  const checkCaps = e => { caps.hidden = !(e.getModifierState && e.getModifierState('CapsLock')); };
  pwd.addEventListener('keydown', checkCaps);
  pwd.addEventListener('keyup', checkCaps);
  pwd.addEventListener('blur', () => { caps.hidden = true; });

  /* Envoi : champs vides + bouton "Connexion…" */
  const form = document.getElementById('loginForm');
  const user = document.getElementById('username');
  const go = document.getElementById('go');
  form.addEventListener('submit', e => {
    const empty = [user, pwd].filter(i => !i.value.trim());
    [user, pwd].forEach(i => i.classList.toggle('invalid', empty.includes(i)));
    if (empty.length) { e.preventDefault(); empty[0].focus(); return; }
    go.disabled = true;
    go.textContent = 'Connexion…';
  });
  window.addEventListener('pageshow', () => { go.disabled = false; go.textContent = 'Se connecter'; });

  /* Animation du relevé (boucle de ~10 s) */
  const sheet = document.getElementById('sheet');
  const num = document.getElementById('avgNum');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = n => n.toFixed(2).replace('.', ',');

  function countUp() {
    const start = performance.now(), dur = 1100, target = 14.61;
    (function step(t) {
      const p = Math.min((t - start) / dur, 1);
      num.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    })(start);
  }
  function play() {
    num.textContent = '0,00';
    sheet.classList.add('play');
    setTimeout(countUp, 3600);
    setTimeout(() => sheet.classList.remove('play'), 9300);
  }
  if (!reduce) { play(); setInterval(play, 10500); }
</script>
</body>
</html>