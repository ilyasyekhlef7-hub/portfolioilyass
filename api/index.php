<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ilyas Yekhlef Ã¢â‚¬â€ Digital Development Student &amp; Aspiring Full-Stack Web Developer</title>
<meta name="description" content="Portfolio of Ilyas Yekhlef, a Digital Development student and aspiring full-stack web developer based in Tangier, Morocco Ã¢â‚¬â€ web development, databases, cybersecurity and practical projects.">
<meta name="keywords" content="Ilyas Yekhlef, web developer Morocco, Tangier developer, digital development student, junior web developer, full-stack developer portfolio">
<meta name="author" content="Ilyas Yekhlef">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#000000">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="Ilyas Yekhlef Ã¢â‚¬â€ Digital Development Student &amp; Aspiring Full-Stack Web Developer">
<meta property="og:description" content="Portfolio of Ilyas Yekhlef, a Digital Development student and aspiring full-stack web developer based in Tangier, Morocco.">
<meta property="og:site_name" content="Ilyas Yekhlef Ã¢â‚¬â€ Portfolio">
<meta property="og:locale" content="en_US">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Ilyas Yekhlef Ã¢â‚¬â€ Digital Development Student &amp; Aspiring Full-Stack Web Developer">
<meta name="twitter:description" content="Portfolio of Ilyas Yekhlef, a Digital Development student and aspiring full-stack web developer based in Tangier, Morocco.">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23000'/%3E%3Ctext x='32' y='42' font-family='monospace' font-size='26' font-weight='700' fill='white' text-anchor='middle'%3EIY%3C/text%3E%3C/svg%3E">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Ilyas Yekhlef",
  "jobTitle": "Digital Development Student & Aspiring Full-Stack Web Developer",
  "description": "Digital Development student and aspiring full-stack web developer based in Tangier, Morocco.",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Tangier",
    "addressCountry": "MA"
  },
  "email": "mailto:ilyasyekhlef7@gmail.com",
  "sameAs": [
    "https://github.com/ilyasyekhlef",
    "https://linkedin.com/in/ilyasyekhlef"
  ],
  "knowsAbout": ["Web Development", "JavaScript", "PHP", "Python", "SQL", "Databases", "Cybersecurity"]
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  /* ============ RESET ============ */
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  img,svg{display:block;max-width:100%}
  button{font:inherit;cursor:pointer;background:none;border:none;color:inherit}
  a{color:inherit;text-decoration:none}
  ul{list-style:none}
  input,textarea{font:inherit;color:inherit}

  /* ============ TOKENS ============ */
  :root{
    --bg:#000000;
    --bg-alt:#0a0a0a;
    --surface:rgba(255,255,255,0.05);
    --surface-strong:rgba(255,255,255,0.08);
    --border:rgba(255,255,255,0.12);
    --border-strong:rgba(255,255,255,0.22);
    --text:#f5f5f5;
    --text-muted:#a1a1a1;
    --text-faint:#6b6b6b;
    --blue:#ffffff;
    --blue-bright:#ffffff;
    --blue-glow:rgba(255,255,255,0.28);
    --violet:#b8b8b8;
    --violet-glow:rgba(255,255,255,0.18);
    --gold:#d6d6d6;
    --success:#ffffff;
    --danger:#ffffff;
    --on-accent:#000000;
    --orb:rgba(255,255,255,0.10);
    --font-display:'Space Grotesk',sans-serif;
    --font-body:'Inter',sans-serif;
    --font-mono:'JetBrains Mono',monospace;
    --radius-s:10px;
    --radius-m:16px;
    --radius-l:24px;
    --maxw:1180px;
    --nav-h:76px;
    --ease:cubic-bezier(.19,1,.22,1);
  }
  html[data-theme="light"]{
    --bg:#ffffff;
    --bg-alt:#f3f3f3;
    --surface:rgba(0,0,0,0.04);
    --surface-strong:rgba(0,0,0,0.07);
    --border:rgba(0,0,0,0.12);
    --border-strong:rgba(0,0,0,0.22);
    --text:#0a0a0a;
    --text-muted:#525252;
    --text-faint:#8a8a8a;
    --blue:#000000;
    --blue-bright:#000000;
    --blue-glow:rgba(0,0,0,0.22);
    --violet:#3d3d3d;
    --violet-glow:rgba(0,0,0,0.14);
    --gold:#666666;
    --success:#000000;
    --danger:#000000;
    --on-accent:#ffffff;
    --orb:rgba(0,0,0,0.07);
  }

  body{
    background:var(--bg);
    color:var(--text);
    font-family:var(--font-body);
    line-height:1.65;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
    transition:background .4s var(--ease),color .4s var(--ease);
  }

  h1,h2,h3,h4{font-family:var(--font-display);line-height:1.15;letter-spacing:-0.01em;font-weight:600}
  h1{font-size:clamp(2.4rem,5.2vw,4.2rem);font-weight:700;letter-spacing:-0.02em}
  h2{font-size:clamp(1.9rem,3.4vw,2.6rem)}
  h3{font-size:1.3rem}
  p{color:var(--text-muted)}
  .mono{font-family:var(--font-mono)}

  .container{max-width:var(--maxw);margin:0 auto;padding:0 1.5rem}
  section{padding:7rem 0}
  @media(max-width:700px){section{padding:4.5rem 0}}

  .section-head{margin-bottom:3.2rem;max-width:640px}
  .section-tag{
    font-family:var(--font-mono);font-size:.8rem;color:var(--blue-bright);
    display:flex;align-items:center;gap:.6rem;margin-bottom:.9rem;
  }
  .section-tag::before{content:"";width:18px;height:1px;background:var(--blue-bright)}
  .section-head p{margin-top:.9rem;font-size:1.05rem}

  ::selection{background:var(--blue-glow);color:var(--text)}

  /* focus visibility */
  a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible{
    outline:2px solid var(--blue-bright);outline-offset:3px;border-radius:4px;
  }

  @media (prefers-reduced-motion: reduce){
    *{animation-duration:0.001ms !important;animation-iteration-count:1 !important;transition-duration:0.001ms !important;scroll-behavior:auto !important}
  }

  /* ============ BUTTONS ============ */
  .btn{
    display:inline-flex;align-items:center;gap:.55rem;
    padding:.85rem 1.5rem;border-radius:999px;font-weight:600;font-size:.92rem;
    transition:transform .25s var(--ease), box-shadow .25s var(--ease), background .25s var(--ease), border-color .25s var(--ease), color .3s var(--ease);
    white-space:nowrap;
  }
  .btn-primary{
    background:linear-gradient(120deg,var(--blue) 0%,var(--violet) 45%,var(--blue) 100%);
    background-size:220% 100%;background-position:0% 0%;
    color:var(--on-accent);box-shadow:0 8px 30px -8px var(--blue-glow);
  }
  .btn-primary:hover{
    transform:translateY(-3px) scale(1.03);
    box-shadow:0 0 0 1px color-mix(in srgb,var(--text) 35%,transparent), 0 18px 44px -10px var(--blue-glow), 0 0 28px -4px var(--blue-glow);
  }
  .btn-primary:active{transform:translateY(0) scale(.98)}
  .btn-ghost{
    border:1px solid var(--border-strong);color:var(--text);background:var(--surface);
  }
  .btn-ghost:hover{border-color:var(--blue-bright);transform:translateY(-3px);box-shadow:0 10px 26px -12px var(--blue-glow)}
  .btn-ghost:active{transform:translateY(0)}
  .btn-sm{padding:.6rem 1.1rem;font-size:.85rem}

  /* ============ NAVBAR ============ */
  .navbar{
    position:fixed;top:0;left:0;right:0;z-index:100;
    height:var(--nav-h);display:flex;align-items:center;
    transition:background .35s var(--ease), border-color .35s var(--ease), backdrop-filter .35s var(--ease);
    border-bottom:1px solid transparent;
  }
  .navbar.scrolled{
    background:color-mix(in srgb, var(--bg) 78%, transparent);
    backdrop-filter:blur(14px) saturate(140%);
    border-bottom:1px solid var(--border);
  }
  .nav-inner{width:100%;display:flex;align-items:center;justify-content:space-between;gap:1rem}
  .brand{display:flex;align-items:center;gap:.7rem;font-weight:600}
  .brand-mark{
    width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,var(--blue),var(--violet));
    font-family:var(--font-mono);font-size:.78rem;font-weight:600;color:var(--on-accent);flex-shrink:0;
  }
  .brand-text{font-family:var(--font-display);font-size:1.02rem}
  .brand-text span{color:var(--text-muted);font-weight:500}

  .nav-links{display:flex;align-items:center;gap:1.25rem}
  @media(min-width:1300px){.nav-links{gap:1.8rem}}
  .nav-links a{
    position:relative;font-size:.92rem;color:var(--text-muted);font-weight:500;
    padding:.3rem 0;transition:color .25s;
  }
  .nav-links a::after{
    content:"";position:absolute;left:0;bottom:-4px;width:0;height:2px;
    background:linear-gradient(90deg,var(--blue),var(--violet));
    transition:width .3s var(--ease);
  }
  .nav-links a:hover{color:var(--text)}
  .nav-links a.active{color:var(--text)}
  .nav-links a.active::after{width:100%}

  .nav-right{display:flex;align-items:center;gap:.9rem}
  .theme-toggle{
    width:38px;height:38px;border-radius:50%;border:1px solid var(--border-strong);
    display:flex;align-items:center;justify-content:center;background:var(--surface);
    transition:border-color .25s, transform .25s;
  }
  .theme-toggle:hover{border-color:var(--blue-bright);transform:rotate(20deg)}
  .theme-toggle svg{width:17px;height:17px}
  .icon-sun{display:none}
  html[data-theme="light"] .icon-moon{display:none}
  html[data-theme="light"] .icon-sun{display:block}

  .nav-toggle{display:none;width:38px;height:38px;position:relative}
  .nav-toggle span{
    position:absolute;left:9px;right:9px;height:2px;background:var(--text);
    transition:transform .3s var(--ease), opacity .3s var(--ease), top .3s var(--ease);
  }
  .nav-toggle span:nth-child(1){top:13px}
  .nav-toggle span:nth-child(2){top:19px}
  .nav-toggle span:nth-child(3){top:25px}
  .nav-toggle.open span:nth-child(1){top:19px;transform:rotate(45deg)}
  .nav-toggle.open span:nth-child(2){opacity:0}
  .nav-toggle.open span:nth-child(3){top:19px;transform:rotate(-45deg)}

  @media(max-width:1180px){
    .nav-links{
      position:fixed;top:var(--nav-h);left:0;right:0;flex-direction:column;align-items:flex-start;
      gap:0;background:var(--bg-alt);border-bottom:1px solid var(--border);
      padding:.5rem 1.5rem 1.2rem;transform:translateY(-8px);opacity:0;pointer-events:none;
      transition:opacity .3s var(--ease), transform .3s var(--ease);
    }
    .nav-links.open{opacity:1;pointer-events:auto;transform:translateY(0)}
    .nav-links a{width:100%;padding:.85rem 0;border-bottom:1px solid var(--border)}
    .nav-links a:last-child{border-bottom:none}
    .nav-links a::after{display:none}
    .nav-cta{display:none !important}
    .nav-toggle{display:block}
  }

  /* ============ HERO ============ */
  .hero{
    min-height:100vh;display:flex;align-items:center;padding-top:calc(var(--nav-h) + 2rem);
    position:relative;overflow:hidden;
  }
  .hero::before,.hero::after{
    content:"";position:absolute;border-radius:50%;filter:blur(90px);opacity:.35;z-index:0;
  }
  .hero::before{
    width:480px;height:480px;background:var(--orb);opacity:1;top:-140px;right:-100px;
    animation:drift1 16s ease-in-out infinite;
  }
  .hero::after{
    width:380px;height:380px;background:var(--orb);opacity:1;bottom:-120px;left:-80px;
    animation:drift2 20s ease-in-out infinite;
  }
  @keyframes drift1{
    0%,100%{transform:translate(0,0) scale(1)}
    50%{transform:translate(-60px,50px) scale(1.15)}
  }
  @keyframes drift2{
    0%,100%{transform:translate(0,0) scale(1)}
    50%{transform:translate(50px,-40px) scale(1.1)}
  }
  @media(prefers-reduced-motion: reduce){.hero::before,.hero::after{animation:none}}
  .hero-grid{
    position:relative;z-index:1;display:grid;grid-template-columns:1.05fr .95fr;gap:3.5rem;align-items:center;
  }
  @media(max-width:960px){.hero-grid{grid-template-columns:1fr;gap:3rem}}

  .badge{
    display:inline-flex;align-items:center;gap:.55rem;padding:.5rem 1rem;border-radius:999px;
    background:var(--surface);border:1px solid var(--border);font-family:var(--font-mono);
    font-size:.78rem;color:var(--text-muted);margin-bottom:1.6rem;
  }
  .badge .dot{width:7px;height:7px;border-radius:50%;background:var(--text);box-shadow:0 0 0 3px color-mix(in srgb,var(--text) 20%,transparent);animation:pulse 2.4s infinite}
  @keyframes pulse{0%,100%{box-shadow:0 0 0 3px color-mix(in srgb,var(--text) 20%,transparent)}50%{box-shadow:0 0 0 6px color-mix(in srgb,var(--text) 6%,transparent)}}

  .hero-eyebrow{font-family:var(--font-mono);color:var(--blue-bright);font-size:.95rem;margin-bottom:1rem}
  .hero h1{margin-bottom:1.1rem}
  .hero h1 .highlight{
    background:linear-gradient(120deg,var(--blue-bright),var(--violet));
    -webkit-background-clip:text;background-clip:text;color:transparent;
  }
  .hero-sub{font-size:1.15rem;color:var(--text);font-weight:500;margin-bottom:1rem;font-family:var(--font-display)}

  /* ---- identity block (name / location / rotating role) ---- */
  .identity-row{display:flex;align-items:center;gap:.9rem;flex-wrap:wrap;margin-bottom:1.5rem}
  .location-tag{
    display:inline-flex;align-items:center;gap:.45rem;padding:.4rem .85rem .4rem .6rem;
    border-radius:999px;background:var(--surface);border:1px solid var(--border);
    font-family:var(--font-mono);font-size:.78rem;color:var(--text-muted);
  }
  .location-tag svg{width:13px;height:13px;color:var(--gold);flex-shrink:0}
  .identity-row .divider-dot{width:4px;height:4px;border-radius:50%;background:var(--text-faint)}

  .name-stack{margin-bottom:.7rem}
  .name-stack .line1{
    display:block;font-family:var(--font-display);font-weight:500;
    font-size:clamp(1.3rem,2.4vw,1.6rem);color:var(--text-muted);letter-spacing:0;
  }
  .name-stack .line2{
    display:block;font-family:var(--font-display);font-weight:700;
    font-size:clamp(2.8rem,6.2vw,4.6rem);letter-spacing:-0.02em;line-height:1;
    background:linear-gradient(120deg,var(--text) 40%,var(--blue-bright) 75%,var(--violet));
    -webkit-background-clip:text;background-clip:text;color:transparent;
  }

  .role-line{
    display:flex;align-items:center;gap:.7rem;margin-bottom:1.4rem;
    font-family:var(--font-mono);font-size:1.02rem;color:var(--text);
  }
  .role-line .bracket{color:var(--blue-bright)}
  .role-word{
    display:inline-block;color:var(--violet);font-weight:500;
    transition:opacity .35s var(--ease), transform .35s var(--ease);
  }
  .role-word.swap{opacity:0;transform:translateY(6px)}
  .hero-desc{max-width:520px;margin-bottom:2.2rem;font-size:1.02rem}
  .hero-actions{display:flex;flex-wrap:wrap;gap:.9rem}
  .social-btn-row{display:flex;gap:.8rem;margin-top:1.1rem}
  .icon-btn{
    display:inline-flex;align-items:center;gap:.5rem;padding:.55rem 1rem;border-radius:999px;
    border:1px solid var(--border);background:var(--surface);color:var(--text-muted);
    font-size:.85rem;font-weight:500;transition:border-color .25s, color .25s, transform .25s;
  }
  .icon-btn svg{width:16px;height:16px}
  .icon-btn:hover{border-color:var(--blue-bright);color:var(--text);transform:translateY(-2px);box-shadow:0 10px 22px -14px var(--blue-glow)}

  /* terminal visual */
  .terminal{
    background:var(--bg-alt);border:1px solid var(--border-strong);border-radius:var(--radius-m);
    overflow:hidden;box-shadow:0 30px 70px -30px rgba(0,0,0,.6);
    position:relative;
  }
  .terminal-bar{
    display:flex;align-items:center;gap:.4rem;padding:.85rem 1rem;border-bottom:1px solid var(--border);
    background:var(--surface);
  }
  .terminal-bar span{width:11px;height:11px;border-radius:50%}
  .terminal-bar span:nth-child(1){background:var(--text)}
  .terminal-bar span:nth-child(2){background:var(--text-muted)}
  .terminal-bar span:nth-child(3){background:var(--text-faint)}
  .terminal-title{margin-left:auto;font-family:var(--font-mono);font-size:.72rem;color:var(--text-faint)}
  .terminal-body{padding:1.4rem 1.3rem 1.6rem;font-family:var(--font-mono);font-size:.86rem;min-height:290px}
  .terminal-line{margin-bottom:.75rem;color:var(--text-muted);white-space:pre-wrap}
  .terminal-line .prompt{color:var(--success)}
  .terminal-line .path{color:var(--blue-bright)}
  .terminal-line .out{color:var(--text)}
  .terminal-line .ok{color:var(--success)}
  .cursor{display:inline-block;width:7px;height:15px;background:var(--blue-bright);vertical-align:middle;animation:blink 1s step-end infinite}
  @keyframes blink{50%{opacity:0}}
  .float-icons{position:absolute;inset:0;pointer-events:none}
  .float-icons span{
    position:absolute;font-family:var(--font-mono);font-size:.72rem;font-weight:600;
    padding:.3rem .55rem;border-radius:8px;border:1px solid var(--border-strong);
    background:var(--surface);color:var(--text-muted);opacity:.9;
    animation:float 6s ease-in-out infinite;
  }
  .float-icons span:nth-child(1){top:-14px;left:-14px;animation-delay:0s}
  .float-icons span:nth-child(2){top:20%;right:-22px;animation-delay:1.2s}
  .float-icons span:nth-child(3){bottom:18%;left:-26px;animation-delay:2.4s}
  .float-icons span:nth-child(4){bottom:-16px;right:10%;animation-delay:.6s}
  @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  @media(max-width:960px){.float-icons{display:none}}

  /* ---- photo hero visual ---- */
  .photo-stage{position:relative;width:100%;max-width:420px;margin:0 auto}
  .photo-glow{
    position:absolute;inset:-30px;background:conic-gradient(from 180deg,var(--blue),var(--violet),var(--gold),var(--blue));
    filter:blur(46px);opacity:.35;border-radius:50%;z-index:0;
  }
  .photo-ring{
    position:relative;z-index:1;padding:5px;
    border-radius:44% 56% 58% 42% / 46% 40% 60% 54%;
    background:conic-gradient(from 0deg,var(--blue),var(--violet),var(--gold),var(--blue));
  }
  .photo-frame{
    position:relative;z-index:1;border-radius:42% 54% 56% 40% / 44% 38% 58% 52%;
    overflow:hidden;border:1px solid var(--border-strong);
    box-shadow:0 30px 70px -25px rgba(0,0,0,.65);
    background:var(--bg-alt);
    aspect-ratio:1/1;
    transition:box-shadow .35s var(--ease);
  }
  html[data-theme="light"] .photo-glow{opacity:.16}
  .photo-frame:hover{box-shadow:0 34px 80px -22px var(--blue-glow)}
  .photo-frame img{width:100%;height:100%;object-fit:cover;display:block}
  .photo-frame > .image-open-link{display:block;width:100%;height:100%;cursor:zoom-in}
  .project-image > .image-open-link{display:block;width:100%;height:100%;cursor:zoom-in}
  .mini-image .image-open-link{cursor:zoom-in}
  .photo-download{position:relative;z-index:3;display:table;margin:1rem auto 0}
  .mini-terminal{
    position:absolute;left:-8%;bottom:-9%;z-index:2;width:64%;min-width:210px;
    background:var(--bg-alt);border:1px solid var(--border-strong);border-radius:var(--radius-m);
    box-shadow:0 20px 44px -18px rgba(0,0,0,.6);overflow:hidden;
  }
  .mini-terminal .terminal-bar{padding:.55rem .75rem}
  .mini-terminal .terminal-bar span{width:8px;height:8px}
  .mini-terminal-body{padding:.9rem 1rem 1.05rem;font-family:var(--font-mono);font-size:.72rem;color:var(--text-muted)}
  .mini-terminal-body .prompt{color:var(--success)}
  .mini-terminal-body .out{color:var(--text);display:block;margin-top:.25rem}
  .mini-terminal-body .ok{color:var(--success);display:block;margin-top:.5rem}
  .avail-chip{
    position:absolute;top:6%;right:-6%;z-index:2;display:flex;align-items:center;gap:.4rem;
    padding:.5rem .85rem;border-radius:999px;background:var(--bg-alt);
    border:1px solid var(--border-strong);box-shadow:0 14px 30px -14px rgba(0,0,0,.55);
    font-family:var(--font-mono);font-size:.7rem;color:var(--text-muted);
  }
  .avail-chip .dot{width:6px;height:6px;border-radius:50%;background:var(--success)}
  @media(max-width:960px){
    .photo-stage{max-width:300px}
    .mini-terminal{width:70%;min-width:170px;left:-4%;bottom:-7%}
    .mini-terminal-body{font-size:.66rem;padding:.7rem .8rem .85rem}
    .avail-chip{right:0}
  }
  @media(max-width:420px){
    .mini-terminal{position:static;width:100%;margin-top:1.2rem}
    .avail-chip{top:-10px;right:0}
  }

  /* ============ REVEAL ============ */
  .reveal{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease), transform .7s var(--ease)}
  .reveal.in-view{opacity:1;transform:translateY(0)}
  .reveal-stagger.in-view > *{opacity:1;transform:translateY(0)}
  .reveal-stagger > *{opacity:0;transform:translateY(18px);transition:opacity .6s var(--ease), transform .6s var(--ease)}
  .reveal-stagger.in-view > *:nth-child(1){transition-delay:.05s}
  .reveal-stagger.in-view > *:nth-child(2){transition-delay:.12s}
  .reveal-stagger.in-view > *:nth-child(3){transition-delay:.19s}
  .reveal-stagger.in-view > *:nth-child(4){transition-delay:.26s}
  .reveal-stagger.in-view > *:nth-child(5){transition-delay:.33s}
  .reveal-stagger.in-view > *:nth-child(6){transition-delay:.4s}
  .reveal-stagger.in-view > *:nth-child(7){transition-delay:.47s}

  /* ============ ABOUT ============ */
  .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:3.5rem;align-items:start}
  @media(max-width:900px){.about-grid{grid-template-columns:1fr;gap:2.5rem}}
  .about-text p{margin-bottom:1.1rem;font-size:1.02rem}
  .about-side .terminal .terminal-body{min-height:190px}
  .stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
  .stat-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-m);
    padding:1.5rem;transition:border-color .3s, transform .3s;
  }
  .stat-card:hover{border-color:var(--blue-bright);transform:translateY(-3px);box-shadow:0 14px 30px -16px var(--blue-glow)}
  .stat-num{font-family:var(--font-display);font-size:1.9rem;font-weight:700;
    background:linear-gradient(120deg,var(--blue-bright),var(--violet));
    -webkit-background-clip:text;background-clip:text;color:transparent;}
  .stat-label{font-size:.85rem;color:var(--text-muted);margin-top:.3rem}

  /* ============ SKILLS ============ */
  .tabs{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:2.2rem;border-bottom:1px solid var(--border);padding-bottom:1.1rem}
  .tab-btn{
    padding:.55rem 1.1rem;border-radius:999px;font-size:.88rem;font-weight:500;color:var(--text-muted);
    border:1px solid transparent;transition:all .25s var(--ease);
  }
  .tab-btn:hover{color:var(--text)}
  .tab-btn.active{background:var(--surface-strong);border-color:var(--border-strong);color:var(--text)}
  .skills-panel{display:none;grid-template-columns:repeat(2,1fr);gap:1rem}
  .skills-panel.active{display:grid}
  @media(max-width:700px){.skills-panel{grid-template-columns:1fr}}
  .skill-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-m);
    padding:1.25rem 1.4rem;transition:border-color .3s, transform .3s;
  }
  .skill-card:hover{border-color:var(--blue-bright);transform:translateY(-2px);box-shadow:0 14px 30px -16px var(--blue-glow)}
  .skill-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem}
  .skill-name{font-weight:600;font-size:.98rem}
  .skill-level{font-family:var(--font-mono);font-size:.75rem;color:var(--text-faint)}
  .skill-desc{font-size:.85rem;margin-bottom:.75rem}
  .bar-track{height:5px;border-radius:999px;background:var(--border);overflow:hidden}
  .bar-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,var(--blue),var(--violet));width:0;transition:width 1.1s var(--ease)}

  .interest-chips{display:flex;flex-wrap:wrap;gap:.7rem;margin-top:.5rem}
  .chip{
    padding:.55rem 1.05rem;border-radius:999px;background:var(--surface);border:1px solid var(--border);
    font-size:.85rem;color:var(--text-muted);transition:border-color .25s,color .25s;
  }
  .chip:hover{border-color:var(--blue-bright);color:var(--text);transform:translateY(-2px);box-shadow:0 8px 18px -12px var(--blue-glow)}

  /* ============ PROJECTS ============ */
  .project-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.6rem}
  @media(max-width:900px){.project-grid{grid-template-columns:1fr}}
  .project-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-l);
    padding:2rem;position:relative;overflow:hidden;transition:border-color .35s, transform .35s;
  }
  .project-card:hover{border-color:var(--border-strong);transform:translateY(-4px)}
  .project-card::before{
    content:"";position:absolute;top:0;left:0;right:0;height:2px;
    background:linear-gradient(90deg,var(--blue),var(--violet));opacity:0;transition:opacity .35s;
  }
  .project-card:hover::before{opacity:1}
  .project-image{
    margin:-2rem -2rem 1.4rem;height:200px;overflow:hidden;position:relative;
    border-bottom:1px solid var(--border);
  }
  .project-image img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s var(--ease)}
  .project-card:hover .project-image img{transform:scale(1.04)}
  .project-icon{
    width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,var(--blue-glow),var(--violet-glow));border:1px solid var(--border-strong);
    margin-bottom:1.3rem;
  }
  .project-image + .project-icon{margin-top:0}
  .project-icon svg{width:24px;height:24px;stroke:var(--blue-bright)}
  .project-cat{font-family:var(--font-mono);font-size:.72rem;color:var(--blue-bright);margin-bottom:.5rem}
  .project-card h3{margin-bottom:.7rem}
  .project-card p{font-size:.94rem;margin-bottom:1.1rem}
  .tag-row{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1rem}
  .tag{font-size:.75rem;padding:.32rem .7rem;border-radius:7px;background:var(--surface-strong);border:1px solid var(--border);color:var(--text-muted)}
  .feature-list{display:grid;grid-template-columns:1fr 1fr;gap:.4rem .8rem;margin-top:.6rem}
  .feature-list li{font-size:.83rem;color:var(--text-muted);display:flex;gap:.5rem;align-items:flex-start}
  .feature-list li::before{content:"Ã¢â‚¬â€";color:var(--text-faint);flex-shrink:0}

  /* ============ MINI PROJECTS ============ */
  .mini-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
  @media(max-width:900px){.mini-grid{grid-template-columns:1fr 1fr}}
  @media(max-width:560px){.mini-grid{grid-template-columns:1fr}}
  .mini-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-m);
    padding:1.4rem;transition:border-color .3s, transform .3s;overflow:hidden;
  }
  .mini-image{margin:-1.4rem -1.4rem 1rem;height:170px;overflow:hidden;border-bottom:1px solid var(--border)}
  .mini-image img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s var(--ease)}
  .mini-card:hover .mini-image img{transform:scale(1.05)}
  .mini-image a{display:block;height:100%;overflow:hidden}
  .mini-image.tall{height:250px}
  .mini-image.tall img{object-position:top}
  .mini-image.duo{display:grid;grid-template-columns:1fr 1fr;gap:2px}
  .ex-panel{display:none}
  .ex-panel.active{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
  @media(max-width:900px){.ex-panel.active{grid-template-columns:1fr 1fr}}
  @media(max-width:560px){.ex-panel.active{grid-template-columns:1fr}}
  .module-panel{display:none}
  .module-panel.active{display:block}
  .module-tabs{gap:.7rem}
  .module-tabs .tab-btn{display:flex;flex-direction:column;align-items:flex-start;gap:.15rem;padding:.7rem 1.3rem;border-radius:var(--radius-m);border-color:var(--border)}
  .tab-code{font-family:var(--font-mono);font-weight:600;font-size:.95rem}
  .tab-sub{font-size:.72rem;color:var(--text-faint);font-weight:400}
  .module-tabs .tab-btn.active .tab-sub{color:var(--text-muted)}
  .sub-tabs{border-bottom:none;padding-bottom:0;margin-bottom:1.5rem;gap:.4rem}
  .sub-tabs .tab-btn{font-size:.82rem;padding:.42rem .95rem;font-family:var(--font-mono)}
  .m204-panel{display:none}
  .m204-panel.active{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1.1rem}
  @media(max-width:900px){.m204-panel.active{grid-template-columns:1fr 1fr}}
  @media(max-width:560px){.m204-panel.active{grid-template-columns:1fr}}
  .mini-actions{display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.9rem}
  .project-actions{display:flex;gap:.7rem;flex-wrap:wrap;margin-top:1.4rem}
  .mini-card:hover{border-color:var(--blue-bright);transform:translateY(-3px);box-shadow:0 16px 34px -16px var(--blue-glow)}
  .mini-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:.7rem}
  .mini-icon{
    width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;
    background:var(--surface-strong);border:1px solid var(--border-strong);flex-shrink:0;
  }
  .mini-icon svg{width:16px;height:16px;stroke:var(--blue-bright)}
  .mini-tag{font-family:var(--font-mono);font-size:.68rem;color:var(--text-faint)}
  .mini-card h4{font-family:var(--font-display);font-size:1rem;font-weight:600;margin-bottom:.4rem}
  .mini-card p{font-size:.85rem}

  /* ============ EDUCATION ============ */
  .edu-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-l);
    padding:2.2rem;margin-bottom:1.4rem;
  }
  .edu-head{display:flex;justify-content:space-between;flex-wrap:wrap;gap:.6rem;margin-bottom:1rem}
  .edu-school{font-size:.85rem;color:var(--blue-bright);font-family:var(--font-mono)}
  .topic-grid{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:1.1rem}
  .pie-list{display:grid;grid-template-columns:1fr 1fr;gap:.5rem 1.2rem;margin-top:1rem}
  .pie-list li{font-size:.88rem;color:var(--text-muted);display:flex;gap:.55rem;align-items:flex-start}
  .pie-list li::before{content:"";width:5px;height:5px;border-radius:50%;background:var(--gold);margin-top:.55rem;flex-shrink:0}
  @media(max-width:640px){.pie-list{grid-template-columns:1fr}}

  /* ============ CURRENT WORK ============ */
  .work-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
  @media(max-width:900px){.work-grid{grid-template-columns:1fr 1fr}}
  @media(max-width:560px){.work-grid{grid-template-columns:1fr}}
  .work-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-m);
    padding:1.4rem;font-size:.92rem;font-weight:500;display:flex;gap:.8rem;align-items:flex-start;
    transition:border-color .3s, transform .3s;
  }
  .work-card:hover{border-color:var(--blue-bright);transform:translateY(-3px);box-shadow:0 14px 30px -16px var(--blue-glow)}
  .work-card .num{font-family:var(--font-mono);font-size:.78rem;color:var(--text-faint);flex-shrink:0}
  .work-tagline{margin-top:2.2rem;font-family:var(--font-mono);color:var(--blue-bright);font-size:.95rem;text-align:center}

  /* ============ JOURNEY TIMELINE ============ */
  .timeline{position:relative;padding-left:2.4rem}
  .timeline::before{content:"";position:absolute;left:9px;top:6px;bottom:6px;width:1px;background:var(--border-strong)}
  .tl-item{position:relative;padding-bottom:2.6rem}
  .tl-item:last-child{padding-bottom:0}
  .tl-item::before{
    content:"";position:absolute;left:-2.4rem;top:2px;width:19px;height:19px;border-radius:50%;
    background:var(--bg);border:2px solid var(--blue-bright);
  }
  .tl-item.future::before{border-color:var(--violet)}
  .tl-num{font-family:var(--font-mono);font-size:.78rem;color:var(--blue-bright);margin-bottom:.3rem}
  .tl-item h3{margin-bottom:.35rem}
  .tl-item p{font-size:.94rem}

  /* ============ SOFT SKILLS ============ */
  .soft-grid{display:flex;flex-wrap:wrap;gap:.8rem}
  .soft-chip{
    display:flex;align-items:center;gap:.6rem;padding:.8rem 1.3rem;border-radius:var(--radius-m);
    background:var(--surface);border:1px solid var(--border);font-size:.92rem;font-weight:500;
    transition:border-color .3s, transform .3s;
  }
  .soft-chip:hover{border-color:var(--blue-bright);transform:translateY(-2px);box-shadow:0 10px 22px -14px var(--blue-glow)}
  .soft-chip .dotgold{width:6px;height:6px;border-radius:50%;background:var(--gold);flex-shrink:0}

  /* ============ GOAL ============ */
  .goal-card{
    position:relative;border-radius:var(--radius-l);padding:3.5rem;text-align:center;
    background:linear-gradient(160deg,var(--surface),transparent);border:1px solid var(--border);
    overflow:hidden;
  }
  .goal-card::before{
    content:"";position:absolute;width:340px;height:340px;background:var(--blue);opacity:.16;
    filter:blur(90px);border-radius:50%;top:-120px;left:50%;
    animation:goalDrift 12s ease-in-out infinite;
  }
  @keyframes goalDrift{
    0%,100%{transform:translateX(-50%) translateY(0) scale(1)}
    50%{transform:translateX(-50%) translateY(30px) scale(1.2)}
  }
  @media(prefers-reduced-motion: reduce){.goal-card::before{animation:none}}
  .goal-card h2{max-width:760px;margin:0 auto 1.2rem;position:relative}
  .goal-card p{max-width:640px;margin:0 auto;position:relative;font-size:1.03rem}

  /* ============ CONTACT ============ */
  .contact-grid{display:grid;grid-template-columns:1fr 1.15fr;gap:3rem}
  @media(max-width:900px){.contact-grid{grid-template-columns:1fr}}
  .contact-info p{margin-bottom:1.8rem;font-size:1.02rem;max-width:400px}
  .social-list{display:flex;flex-direction:column;gap:.8rem}
  .social-item{
    display:flex;align-items:center;gap:.85rem;padding:.9rem 1.1rem;border-radius:var(--radius-m);
    background:var(--surface);border:1px solid var(--border);font-size:.92rem;
    transition:border-color .3s, transform .3s;
  }
  .social-item:hover{border-color:var(--blue-bright);transform:translateX(4px);box-shadow:0 10px 22px -14px var(--blue-glow)}
  .social-item svg{width:19px;height:19px;flex-shrink:0;color:var(--blue-bright)}
  .social-meta{display:flex;flex-direction:column}
  .social-meta strong{font-size:.88rem}
  .social-meta span{font-size:.78rem;color:var(--text-faint)}

  .form-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-l);padding:2.2rem}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:0}
  @media(max-width:520px){.form-row{grid-template-columns:1fr}}

  /* floating code-style labels */
  .field{position:relative;margin-bottom:1.3rem}
  .field label{
    position:absolute;left:.95rem;top:1.05rem;font-size:.92rem;color:var(--text-faint);font-weight:500;
    pointer-events:none;transform-origin:left top;padding:0 .3rem;margin-left:-.3rem;
    transition:transform .22s var(--ease), color .22s var(--ease), font-family 0s;
  }
  .field input,.field textarea{
    width:100%;background:var(--bg-alt);border:1px solid var(--border);border-radius:var(--radius-s);
    padding:1.05rem 1rem .5rem;color:var(--text);transition:border-color .25s, box-shadow .25s;
  }
  .field textarea{min-height:120px;resize:vertical;padding-top:1.3rem}
  .field input:focus,.field textarea:focus{
    border-color:var(--blue-bright);box-shadow:0 0 0 3px var(--blue-glow);
  }
  .field input:focus + label,
  .field input:not(:placeholder-shown) + label,
  .field textarea:focus + label,
  .field textarea:not(:placeholder-shown) + label{
    transform:translateY(-1.7rem) scale(.8);color:var(--blue-bright);font-family:var(--font-mono);
  }

  .form-msg{margin-top:1rem;font-size:.88rem;display:none;font-family:var(--font-mono)}
  .form-msg.show{display:block}
  .form-msg.ok{color:var(--success)}
  .form-msg.err{color:var(--danger)}

  /* ---- button animation: rotating brilliant edge + shine sweep ---- */
  @property --angle{syntax:'<angle>';inherits:false;initial-value:0deg}
  .btn{position:relative;isolation:isolate;overflow:hidden}
  .btn::before{
    content:"";position:absolute;inset:0;border-radius:inherit;padding:1.5px;z-index:1;pointer-events:none;
    background:conic-gradient(from var(--angle),transparent 0%,transparent 62%,var(--text) 84%,transparent 100%);
    -webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);
    -webkit-mask-composite:xor;mask-composite:exclude;
    opacity:.55;animation:spinEdge 3.2s linear infinite;
    transition:opacity .35s var(--ease);
  }
  .btn:hover::before{opacity:1;animation-duration:1.6s}
  .btn::after{
    content:"";position:absolute;top:-20%;bottom:-20%;left:0;width:34%;z-index:0;pointer-events:none;
    background:linear-gradient(100deg,transparent,color-mix(in srgb,var(--text) 38%,transparent),transparent);
    transform:translateX(-160%) skewX(-22deg);opacity:0;
  }
  .btn-primary::after{background:linear-gradient(100deg,transparent,color-mix(in srgb,var(--on-accent) 32%,transparent),transparent)}
  .btn:hover::after{opacity:1;animation:shine .85s var(--ease) 1}
  @keyframes spinEdge{to{--angle:360deg}}
  @keyframes shine{from{transform:translateX(-160%) skewX(-22deg)}to{transform:translateX(420%) skewX(-22deg)}}
  @media(prefers-reduced-motion: reduce){.btn::before{animation:none}.btn:hover::after{animation:none;opacity:0}}

  /* ---- theme switch: circular reveal (View Transitions) ---- */
  ::view-transition-old(root),::view-transition-new(root){animation:none;mix-blend-mode:normal}
  ::view-transition-old(root){z-index:1}
  ::view-transition-new(root){z-index:2}

  .ripple-layer{position:absolute;inset:0;overflow:hidden;border-radius:inherit;pointer-events:none}
  .btn-ripple{
    position:absolute;border-radius:50%;background:color-mix(in srgb,var(--on-accent) 40%,transparent);
    width:12px;height:12px;margin-left:-6px;margin-top:-6px;
    pointer-events:none;transform:scale(0);animation:ripple .6s var(--ease) forwards;
  }
  @keyframes ripple{to{transform:scale(16);opacity:0}}

  /* ============ FOOTER ============ */
  footer{border-top:1px solid var(--border);padding:2.6rem 0}
  .footer-inner{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem}
  .footer-brand{font-family:var(--font-display);font-weight:600}
  .footer-role{font-size:.85rem;color:var(--text-muted);margin-top:.2rem}
  .footer-copy{font-size:.82rem;color:var(--text-faint);font-family:var(--font-mono)}

  /* ============ SCROLL TOP ============ */
  .scroll-top{
    position:fixed;bottom:1.8rem;right:1.8rem;width:46px;height:46px;border-radius:50%;
    background:linear-gradient(135deg,var(--blue),var(--violet));display:flex;align-items:center;justify-content:center;
    box-shadow:0 10px 30px -8px var(--blue-glow);opacity:0;pointer-events:none;transform:translateY(12px);
    transition:opacity .3s var(--ease), transform .3s var(--ease), box-shadow .3s var(--ease);z-index:90;
  }
  .scroll-top.show{opacity:1;pointer-events:auto;transform:translateY(0)}
  .scroll-top:hover{transform:translateY(-3px) rotate(-8deg) scale(1.06);box-shadow:0 14px 34px -8px var(--blue-glow)}
  .scroll-top svg{width:18px;height:18px;color:var(--on-accent);transition:transform .3s var(--ease)}
  .scroll-top:hover svg{transform:translateY(-2px)}

  /* ============ PARTICLE NETWORK BACKGROUND ============ */
  #bgCanvas{position:fixed;inset:0;width:100%;height:100%;z-index:-1;pointer-events:none}
  @media(prefers-reduced-motion: reduce){#bgCanvas{display:none}}

  /* ============ SCROLL PROGRESS ============ */
  .scroll-progress{
    position:fixed;top:0;left:0;height:3px;width:0%;z-index:110;
    background:linear-gradient(90deg,var(--blue),var(--violet),var(--gold));
    box-shadow:0 0 10px var(--blue-glow);
    transition:width .1s linear;
  }
</style>
</head>
<body>
<div class="scroll-progress" id="scrollProgress"></div>
<canvas id="bgCanvas" aria-hidden="true"></canvas>

<nav class="navbar" id="navbar">
  <div class="container nav-inner">
    <a href="#home" class="brand">
      <span class="brand-mark">IY</span>
      <span class="brand-text">Ilyas Yekhlef</span>
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="#home" class="active" data-nav>Home</a></li>
      <li><a href="#about" data-nav>About</a></li>
      <li><a href="#services" data-nav>Services</a></li>
      <li><a href="#skills" data-nav>Skills</a></li>
      <li><a href="#projects" data-nav>Projects</a></li>
      <li><a href="#mini-projects" data-nav>Exercises</a></li>
      <li><a href="#education" data-nav>Education</a></li>
      <li><a href="#journey" data-nav>Journey</a></li>
      <li><a href="#contact" data-nav>Contact</a></li>
    </ul>

    <div class="nav-right">
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle light and dark theme">
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
      </button>
      <a href="#contact" class="btn btn-primary btn-sm nav-cta">Let's Talk</a>
      <button class="nav-toggle" id="navToggle" aria-label="Open menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</nav>

<!-- ===================== HERO ===================== -->
<header class="hero" id="home">
  <div class="container hero-grid">
    <div>
      <div class="badge"><span class="dot"></span> Open to internships, freelance projects and junior opportunities</div>

      <div class="identity-row">
        <span class="location-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Tangier, Morocco
        </span>
      </div>

      <div class="name-stack">
        <span class="line1">Hi, I'm</span>
        <span class="line2">Ilyas Yekhlef</span>
      </div>

      <div class="role-line">
        <span class="bracket">&lt;</span><span class="role-word" id="roleWord">Aspiring Web Developer</span><span class="bracket">/&gt;</span>
      </div>

      <p class="hero-desc">I'm a passionate Digital Development student from Morocco, interested in creating modern, responsive and useful digital experiences. I enjoy learning new technologies, developing web applications, working with databases, and exploring cybersecurity.</p>
      <div class="hero-actions">
        <a href="#projects" class="btn btn-primary">View My Projects</a>
        <a href="assets/Ilyas_Yekhlef_CV.pdf" class="btn btn-ghost" download="Ilyas_Yekhlef_CV.pdf">Download CV</a>
        <a href="#contact" class="btn btn-ghost">Contact Me</a>
      </div>
      <div class="social-btn-row">
        <a href="https://github.com/ilyasyekhlef" target="_blank" rel="noopener" class="icon-btn" aria-label="GitHub profile">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.65.5.5 5.66.5 12.03c0 5.1 3.29 9.42 7.86 10.95.57.1.78-.25.78-.55v-2.15c-3.2.7-3.87-1.36-3.87-1.36-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.2 1.77 1.2 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.23-1.28-5.23-5.7 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.47.11-3.06 0 0 .97-.31 3.18 1.18a11 11 0 0 1 5.8 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.77.11 3.06.74.81 1.18 1.83 1.18 3.09 0 4.43-2.68 5.4-5.24 5.69.41.36.78 1.08.78 2.17v3.22c0 .3.2.66.79.55A10.53 10.53 0 0 0 23.5 12c0-6.37-5.15-11.5-11.5-11.5z"/></svg>
          <span>GitHub</span>
        </a>
        <a href="https://linkedin.com/in/ilyasyekhlef" target="_blank" rel="noopener" class="icon-btn" aria-label="LinkedIn profile">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 5a2 2 0 1 1-4-.02 2 2 0 0 1 4 .02zM7 8.48H3V21h4V8.48zm6.32 0H9.35V21h3.94v-6.57c0-3.66 4.77-3.96 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.68-2.91V8.48z"/></svg>
          <span>LinkedIn</span>
        </a>
      </div>
    </div>

    <div style="position:relative">
      <div class="float-icons">
        <span>&lt;html&gt;</span>
        <span>JS</span>
        <span>{ }</span>
        <span>PHP</span>
      </div>

      <div class="photo-stage">
        <div class="photo-glow"></div>
        <div class="photo-ring">
          <div class="photo-frame">
            <img src="assets/profile.jpeg" alt="Portrait of Ilyas Yekhlef">
          </div>
        </div>

        <a class="btn btn-ghost btn-sm photo-download" href="assets/profile.jpeg" download="profile.jpeg">Download portrait</a>
        <div class="avail-chip"><span class="dot"></span> Open to internships</div>

        <div class="mini-terminal">
          <div class="terminal-bar">
            <span></span><span></span><span></span>
          </div>
          <div class="mini-terminal-body">
            <span class="prompt">$</span> whoami
            <span class="out">ilyas_yekhlef</span>
            <span class="ok">&#10003; Open to internships &amp; junior roles</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- ===================== ABOUT ===================== -->
<section id="about">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">About</div>
      <h2>Building my way into web development, one project at a time</h2>
    </div>

    <div class="about-grid">
      <div class="about-text reveal">
        <p><strong>Digital Development Student &amp; Aspiring Full-Stack Web Developer.</strong> My name is Ilyas Yekhlef, and I am a Digital Development student based in Tangier, Morocco. I am passionate about web development and technology, and I continuously work on improving my programming and problem-solving skills.</p>
        <p>My studies have allowed me to develop practical knowledge in front-end and back-end development, databases, programming and software development. I enjoy transforming ideas into functional digital solutions and working on projects that allow me to learn through practice.</p>
        <p>I am currently focused on becoming a stronger full-stack developer while continuing to explore cybersecurity and modern technologies.</p>
      </div>

      <div class="about-side">
        <div class="stat-grid reveal-stagger reveal">
          <div class="stat-card"><div class="stat-num">18+</div><div class="stat-label">Age</div></div>
          <div class="stat-card"><div class="stat-num">Digital Dev</div><div class="stat-label">Specialization</div></div>
          <div class="stat-card"><div class="stat-num">Multiple</div><div class="stat-label">Projects</div></div>
          <div class="stat-card"><div class="stat-num">Always</div><div class="stat-label">Learning</div></div>
        </div>

        <div class="terminal reveal" style="margin-top:1.3rem">
          <div class="terminal-bar">
            <span></span><span></span><span></span>
            <span class="terminal-title">ilyas@dev Ã¢â‚¬â€ zsh</span>
          </div>
          <div class="terminal-body" id="terminalBody"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SERVICES ===================== -->
<section id="services">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Services</div>
      <h2>What I can help with</h2>
      <p>As a student building real projects, here's where I can already contribute Ã¢â‚¬â€ and what I'm actively growing into.</p>
    </div>

    <div class="mini-grid reveal-stagger reveal">
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></div>
        </div>
        <h4>Responsive Web Development</h4>
        <p>Building sites and interfaces that work cleanly across desktop, tablet and mobile.</p>
      </div>
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
        </div>
        <h4>Front-End Development</h4>
        <p>HTML, CSS and JavaScript interfaces Ã¢â‚¬â€ from static pages to interactive components.</p>
      </div>
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M4 9h16M9 4v16"/></svg></div>
        </div>
        <h4>Back-End Development</h4>
        <p>Server-side logic with PHP, form handling and basic API/data flows.</p>
      </div>
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5M3 12a9 3 0 0 0 18 0"/></svg></div>
        </div>
        <h4>Database Management</h4>
        <p>Designing relational schemas in MySQL and writing CRUD and JOIN queries.</p>
      </div>
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div>
        </div>
        <h4>UI/UX Integration</h4>
        <p>Turning designs into working layouts with attention to spacing, hierarchy and flow.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SKILLS ===================== -->
<section id="skills">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Skills</div>
      <h2>What I work with</h2>
      <p>I'm presenting my current level honestly Ã¢â‚¬â€ I'm a student continuously improving, not claiming expert status.</p>
    </div>

    <div class="tabs reveal" data-panels=".skills-panel">
      <button class="tab-btn active" data-tab="frontend">Frontend</button>
      <button class="tab-btn" data-tab="backend">Backend</button>
      <button class="tab-btn" data-tab="programming">Programming</button>
      <button class="tab-btn" data-tab="tools">Tools</button>
      <button class="tab-btn" data-tab="interests">Interests</button>
    </div>

    <div class="skills-panel active" data-panel="frontend">
      <div class="skill-card"><div class="skill-top"><span class="skill-name">HTML5</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Semantic structure and accessible markup.</p><div class="bar-track"><div class="bar-fill" data-level="82"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">CSS3</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Layouts, responsive design, animations.</p><div class="bar-track"><div class="bar-fill" data-level="78"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">JavaScript</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">DOM manipulation, events, interactivity.</p><div class="bar-track"><div class="bar-fill" data-level="62"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Bootstrap</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Rapid, responsive UI building.</p><div class="bar-track"><div class="bar-fill" data-level="70"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Responsive Design</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Mobile-first layouts across devices.</p><div class="bar-track"><div class="bar-fill" data-level="75"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">AJAX &amp; JSON</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Async data exchange fundamentals.</p><div class="bar-track"><div class="bar-fill" data-level="55"></div></div></div>
    </div>

    <div class="skills-panel" data-panel="backend">
      <div class="skill-card"><div class="skill-top"><span class="skill-name">PHP</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Server-side logic and form processing.</p><div class="bar-track"><div class="bar-fill" data-level="60"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">MySQL</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Relational schemas and queries.</p><div class="bar-track"><div class="bar-fill" data-level="62"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">CRUD Operations</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Create, read, update, delete flows.</p><div class="bar-track"><div class="bar-fill" data-level="68"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">OOP</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Object-oriented structuring of code.</p><div class="bar-track"><div class="bar-fill" data-level="58"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Database Integration</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Connecting apps to relational data.</p><div class="bar-track"><div class="bar-fill" data-level="60"></div></div></div>
    </div>

    <div class="skills-panel" data-panel="programming">
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Python</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Scripting, OOP, GUI applications.</p><div class="bar-track"><div class="bar-fill" data-level="63"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">JavaScript</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Core logic and browser scripting.</p><div class="bar-track"><div class="bar-fill" data-level="60"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">PHP</span><span class="skill-level mono">Learning</span></div><p class="skill-desc">Procedural and basic OOP scripts.</p><div class="bar-track"><div class="bar-fill" data-level="58"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">SQL</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Queries, joins, relational thinking.</p><div class="bar-track"><div class="bar-fill" data-level="66"></div></div></div>
    </div>

    <div class="skills-panel" data-panel="tools">
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Git</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Version control fundamentals.</p><div class="bar-track"><div class="bar-fill" data-level="70"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">GitHub</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Repositories, commits, collaboration.</p><div class="bar-track"><div class="bar-fill" data-level="70"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">Visual Studio Code</span><span class="skill-level mono">Daily use</span></div><p class="skill-desc">Main editor for web projects.</p><div class="bar-track"><div class="bar-fill" data-level="85"></div></div></div>
      <div class="skill-card"><div class="skill-top"><span class="skill-name">PyCharm</span><span class="skill-level mono">Comfortable</span></div><p class="skill-desc">Python development and debugging.</p><div class="bar-track"><div class="bar-fill" data-level="65"></div></div></div>
    </div>

    <div class="skills-panel" data-panel="interests">
      <div class="interest-chips" style="grid-column:1 / -1">
        <span class="chip">Cybersecurity</span>
        <span class="chip">Databases</span>
        <span class="chip">UI / UX</span>
        <span class="chip">Entrepreneurship</span>
        <span class="chip">Artificial Intelligence</span>
      </div>
    </div>
  </div>
</section>

<!-- ===================== PROJECTS ===================== -->
<section id="projects">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Projects</div>
      <h2>Things I've built and prototyped</h2>
      <p>A mix of concept products, front-end practice, database work and programming exercises.</p>
    </div>

    <div class="project-grid">

      <article class="project-card reveal">
        <div class="project-image">
          <img src="assets/kagitech.jpg" alt="KagiTech smart Bluetooth key tracker product photo">
        </div>
        <div class="project-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M12 2l5 5-5 5M8 12l-4 4 4 4M17 12l-2-2"/></svg>
        </div>
        <div class="project-cat mono">IoT Ã‚Â· Mobile Technology Ã‚Â· Entrepreneurship</div>
        <h3>KagiTech / Key Tracker</h3>
        <p>A smart Bluetooth key-tracking concept designed to help users quickly locate lost keys and everyday objects, combining a small Bluetooth tracker with a smartphone application.</p>
        <div class="tag-row">
          <span class="tag">Bluetooth</span><span class="tag">Mobile App Concept</span><span class="tag">Product Design</span>
        </div>
        <ul class="feature-list">
          <li>Bluetooth tracking</li>
          <li>Find My Keys function</li>
          <li>Portable keychain</li>
          <li>Lightweight design</li>
        </ul>
              <div class="project-actions">
          <a class="btn btn-primary btn-sm" href="https://abdellahzammrane.github.io/PIE-Project-the-final-version/" target="_blank" rel="noopener">Live Demo <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
          <a class="btn btn-ghost btn-sm" href="assets/kagitech.jpg" download="kagitech.jpg">Download image</a>
        </div>
      </article>

      <article class="project-card reveal">
        <div class="project-image">
          <img src="assets/facilo.png" alt="Facilo classifieds platform preview" loading="lazy">
        </div>
        <div class="project-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 2-1.61l1.5-8.39H5.12"/></svg>
        </div>
        <div class="project-cat mono">Web Development &middot; Classified Ads</div>
        <h3>Facilo</h3>
        <p>Facilo is a web classifieds platform that lets users publish and browse offers in real estate and mobile products, with a simple and intuitive interface.</p>
        <div class="tag-row">
          <span class="tag">Web Platform</span><span class="tag">Classified Ads</span><span class="tag">Real Estate</span><span class="tag">Mobile Products</span>
        </div>
        <ul class="feature-list">
          <li>Publish offers</li>
          <li>Browse listings</li>
          <li>Real estate &amp; mobile categories</li>
          <li>Simple, intuitive interface</li>
        </ul>
        <div class="project-actions">
          <a class="btn btn-primary btn-sm" href="https://facilo-project-team-aim.vercel.app/" target="_blank" rel="noopener">Live Demo <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
          <a class="btn btn-ghost btn-sm" href="assets/facilo.png" download="facilo.png">Download image</a>
        </div>
      </article>

      <article class="project-card reveal">
        <div class="project-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5M3 12a9 3 0 0 0 18 0"/></svg>
        </div>
        <div class="project-cat mono">Database Ã‚Â· PHP Ã‚Â· SQL</div>
        <h3>Car Management / Parc Auto</h3>
        <p>A database management project designed to manage vehicles, drivers, accidents, technical inspections and fuel consumption.</p>
        <div class="tag-row">
          <span class="tag">PHP</span><span class="tag">MySQL</span><span class="tag">CRUD</span><span class="tag">SQL JOIN</span>
        </div>
        <ul class="feature-list">
          <li>Conducteur, Vehicule entities</li>
          <li>Accident &amp; VisiteTech tracking</li>
          <li>Relational database design</li>
          <li>Add, update, delete, search</li>
        </ul>
      </article>

      <article class="project-card reveal">
        <div class="project-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 3 7l9 5 9-5-9-5Z"/><path d="m3 12 9 5 9-5M3 17l9 5 9-5"/></svg>
        </div>
        <div class="project-cat mono">M204 · React.js</div>
        <h3>Atelier 3 — React</h3>
        <p>A React workshop project built as part of the M204 module.</p>
        <div class="tag-row">
          <span class="tag">React</span><span class="tag">JavaScript</span><span class="tag">M204</span>
        </div>
        <a class="btn btn-ghost btn-sm" href="https://atelier3react-d7d88b.gitlab.io" target="_blank" rel="noopener noreferrer" aria-label="Open Atelier 3 React live demo">View Live Demo <span aria-hidden="true">↗</span></a>
      </article>

      <article class="project-card reveal">
        <div class="project-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
        </div>
        <div class="project-cat mono">Programming</div>
        <h3>Python Applications</h3>
        <p>Several practical Python exercises and applications created to strengthen programming fundamentals, object-oriented programming, exception handling and GUI development.</p>
        <div class="tag-row">
          <span class="tag">Python</span><span class="tag">OOP</span><span class="tag">Tkinter</span><span class="tag">ttk</span>
        </div>
        <ul class="feature-list">
          <li>Classes and objects</li>
          <li>Custom exceptions</li>
          <li>GUI applications</li>
          <li>Form validation</li>
        </ul>
      </article>

    </div>
  </div>
</section>

<!-- ===================== MINI PROJECTS ===================== -->
<section id="mini-projects">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Practice</div>
      <h2>Mini Projects &amp; Exercises</h2>
      <p>Workshops and exercises from my coursework, organised by module &mdash; separate from the larger projects above.</p>
    </div>

    <div class="tabs module-tabs reveal" data-panels=".module-panel" aria-label="Modules">
      <button class="tab-btn active" data-tab="m201"><span class="tab-code">M201</span><span class="tab-sub">UML &amp; Figma</span></button>
      <button class="tab-btn" data-tab="m202"><span class="tab-code">M202</span><span class="tab-sub">Gantt/PERT, Git &amp; Agile</span></button>
      <button class="tab-btn" data-tab="m203"><span class="tab-code">M203</span><span class="tab-sub">SQL, MySQL &amp; NoSQL</span></button>
      <button class="tab-btn" data-tab="m204"><span class="tab-code">M204</span><span class="tab-sub">JavaScript</span></button>
    </div>

    <div class="module-panel active" data-panel="m201">
      <div class="tabs sub-tabs" data-panels=".ex-panel" aria-label="M201 topics">
        <button class="tab-btn active" data-tab="uml">UML</button>
        <button class="tab-btn" data-tab="figma">Figma</button>
      </div>
      <div class="ex-panel active" data-panel="uml">


      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="6" rx="1"/><rect x="13" y="3" width="8" height="6" rx="1"/><rect x="8" y="15" width="8" height="6" rx="1"/><path d="M7 9v3a2 2 0 0 0 2 2h1M17 9v3a2 2 0 0 0-2 2h-1"/></svg></div>
          <span class="mini-tag mono">UML &middot; Class Diagram</span>
        </div>
        <h4>School Management &mdash; Class Diagram</h4>
        <p>Models a school's structure: Ãƒâ€°cole, DÃƒÂ©partement, Enseignant, Ãƒâ€°tudiant, MatiÃƒÂ¨re, Note and Salle, with operations like calculerMoyenneGenerale to compute student averages.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramdeclassecole.mdj" download="diagramdeclassecole.mdj">Download .mdj</a>
      </div>

      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="6" rx="1"/><rect x="13" y="3" width="8" height="6" rx="1"/><rect x="8" y="15" width="8" height="6" rx="1"/><path d="M7 9v3a2 2 0 0 0 2 2h1M17 9v3a2 2 0 0 0-2 2h-1"/></svg></div>
          <span class="mini-tag mono">UML &middot; Class Diagram</span>
        </div>
        <h4>Project &amp; Task Manager &mdash; Class Diagram</h4>
        <p>Models a small dev-tools platform: DÃƒÂ©veloppeur, Projet, TÃƒÂ¢che, an IDE and a participation relationship, with operations for creating, assigning and updating tasks.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramdeclasswebsite.mdj" download="diagramdeclasswebsite.mdj">Download .mdj</a>
      </div>

      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="6" r="3"/><ellipse cx="12" cy="16" rx="7" ry="4"/></svg></div>
          <span class="mini-tag mono">UML &middot; Use Case Diagram</span>
        </div>
        <h4>Point of Sale System &mdash; Functional Diagram</h4>
        <p>Maps the actors (cashier, client, store manager, bank) and use cases of a checkout system: registering items, applying discount coupons and paying by card, cheque or cash.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/caisierdigramfocntionalite.mdj" download="caisierdigramfocntionalite.mdj">Download .mdj</a>
      </div>

      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="3" x2="5" y2="21"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="19" y1="3" x2="19" y2="21"/><path d="M5 8h7M12 12h7M5 16h7"/></svg></div>
          <span class="mini-tag mono">UML &middot; Sequence Diagram</span>
        </div>
        <h4>Checkout Payment &mdash; Sequence Diagram</h4>
        <p>Traces the interaction flow between the cashier, the client and the client's bank during a card payment at checkout.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/caisierdiagramsequence.mdj" download="caisierdiagramsequence.mdj">Download .mdj</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/diagramme_d_activite.jpg" alt="Diagramme d'Activit&eacute;" loading="lazy">
        </div>
        <span class="mini-tag mono">UML &middot; Activity Diagram</span>
        <h4>Diagramme d'Activit&eacute;</h4>
        <p>Models the cancellation (d&eacute;sistement) workflow of a property sale across the buyer, sales director and lawyer, from request to refund of the deposit.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramme_d_activite.jpg" download="diagramme_d_activite.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/diagramme_de_cas_d_utilisation.jpg" alt="Diagramme de Cas d'Utilisation" loading="lazy">
        </div>
        <span class="mini-tag mono">UML &middot; Use Case Diagram</span>
        <h4>Diagramme de Cas d'Utilisation</h4>
        <p>Maps the actors and use cases of a full apartment sale process &mdash; browsing offers, visits, reservations, purchase, payment and cancellation handling.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramme_de_cas_d_utilisation.jpg" download="diagramme_de_cas_d_utilisation.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/diagramme_de_classe.jpg" alt="Diagramme de Classe" loading="lazy">
        </div>
        <span class="mini-tag mono">UML &middot; Class Diagram</span>
        <h4>Diagramme de Classe</h4>
        <p>Full domain model for an apartment sale system &mdash; properties, reservations, sales, cancellations, and the client, lawyer and sales-director roles.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramme_de_classe.jpg" download="diagramme_de_classe.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/diagramme_de_sequence.jpg" alt="Diagramme de S&eacute;quence" loading="lazy">
        </div>
        <span class="mini-tag mono">UML &middot; Sequence Diagram</span>
        <h4>Diagramme de S&eacute;quence</h4>
        <p>Traces the interaction flow of reserving and visiting an apartment through to payment and the signed sale contract.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramme_de_sequence.jpg" download="diagramme_de_sequence.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/diagramme_d_etats_transition.jpg" alt="Diagramme d'&Eacute;tats-Transitions" loading="lazy">
        </div>
        <span class="mini-tag mono">UML &middot; State Diagram</span>
        <h4>Diagramme d'&Eacute;tats-Transitions</h4>
        <p>State diagram for a property listing &mdash; from awaiting sale through reserved, purchased and delivered, including the cancellation path.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/diagramme_d_etats_transition.jpg" download="diagramme_d_etats_transition.jpg">Download image</a>
      </div>
      <p style="grid-column:1/-1;font-size:.82rem;color:var(--text-faint);margin-top:.4rem;font-family:var(--font-mono)">.mdj files open in <a href="https://staruml.io" target="_blank" rel="noopener" style="color:var(--blue-bright)">StarUML</a></p>
      </div>
      <div class="ex-panel" data-panel="figma">
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/figma_exercise1_partie1.jpg" alt="Shape Composition" loading="lazy">
        </div>
        <span class="mini-tag mono">Figma &middot; Exercise 1 (Part 1)</span>
        <h4>Shape Composition</h4>
        <p>Recreating a multi-shape logo mark using overlapping pills and circles &mdash; practicing boolean operations and precise alignment.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/figma_exercise1_partie1.jpg" download="figma_exercise1_partie1.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/figma_exercise1_partie2.jpg" alt="Donut Chart" loading="lazy">
        </div>
        <span class="mini-tag mono">Figma &middot; Exercise 1 (Part 2)</span>
        <h4>Donut Chart</h4>
        <p>A donut chart component built from layered rings and arcs, practicing proportion, spacing and color.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/figma_exercise1_partie2.jpg" download="figma_exercise1_partie2.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/figma_exercise1_partie3.jpg" alt="Dark Mode Card" loading="lazy">
        </div>
        <span class="mini-tag mono">Figma &middot; Exercise 1 (Part 3)</span>
        <h4>Dark Mode Card</h4>
        <p>A dark-mode UI card with icon and label, practicing spacing, contrast and minimal composition.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/figma_exercise1_partie3.jpg" download="figma_exercise1_partie3.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/figma_exercise1_partie4.jpg" alt="Credit Card UI" loading="lazy">
        </div>
        <span class="mini-tag mono">Figma &middot; Exercise 1 (Part 4)</span>
        <h4>Credit Card UI</h4>
        <p>A credit card UI component &mdash; testing gradients, rounded corners and a realistic card layout.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/figma_exercise1_partie4.jpg" download="figma_exercise1_partie4.jpg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image">
          <img src="assets/M201/figma_exercise2.jpg" alt="Social Post Card" loading="lazy">
        </div>
        <span class="mini-tag mono">Figma &middot; Exercise 2</span>
        <h4>Social Post Card</h4>
        <p>A social-media post card clone &mdash; avatar, image, like/comment/share icons and an engagement count.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M201/figma_exercise2.jpg" download="figma_exercise2.jpg">Download image</a>
      </div>
      </div>
    </div>

    <div class="module-panel" data-panel="m202">
      <div class="tabs sub-tabs" data-panels=".ex-panel" aria-label="M202 topics">
        <button class="tab-btn active" data-tab="gantt">Gantt / PERT</button>
        <button class="tab-btn" data-tab="git">Git</button>
        <button class="tab-btn" data-tab="agile">Agile</button>
      </div>
      <div class="ex-panel active" data-panel="gantt">
      <div class="mini-card">
        <div class="mini-image tall duo">
          <a href="assets/M202/atelier1_photo1.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 1 photo 1 full size"><img src="assets/M202/atelier1_photo1.jpg" alt="Atelier 1 &mdash; Gantt chart and critical path, photo 1" loading="lazy"></a>
          <a href="assets/M202/atelier1_photo2.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 1 photo 2 full size"><img src="assets/M202/atelier1_photo2.jpg" alt="Atelier 1 &mdash; Gantt chart and critical path, photo 2" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">Gantt / PERT &middot; Project Management</span>
        <h4>Atelier 1</h4>
        <p>Project planning exercise: a Gantt chart for tasks A&ndash;H (October 2026) with their dependencies, plus the critical-path network. Critical path: A(5) &rarr; B(2) &rarr; F(5) &rarr; G(1) &rarr; H(2).</p>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.9rem">
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier1_photo1.jpg" download="atelier1_photo1.jpg">Download photo 1</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier1_photo2.jpg" download="atelier1_photo2.jpg">Download photo 2</a>
        </div>
      </div>
      </div>
      <div class="mini-card">
        <div class="mini-image tall duo">
          <a href="assets/M202/atelier3_git_page1.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 3 photo 1 full size"><img src="assets/M202/atelier3_git_page1.jpg" alt="Atelier 3 â€” Git basics, page 1" loading="lazy"></a>
          <a href="assets/M202/atelier3_git_page2.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 3 photo 2 full size"><img src="assets/M202/atelier3_git_page2.jpg" alt="Atelier 3 â€” Git basics, page 2" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">Git &middot; M202</span>
        <h4>Atelier 3 &mdash; Git Basics</h4>
        <p>Handwritten notes on initializing a repository, configuring Git identity, the working directory and staging area, commits, status, diffs, and tracked versus untracked files.</p>
        <div class="mini-actions">
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier3_git_page1.jpg" target="_blank" rel="noopener">Open photo 1</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier3_git_page1.jpg" download="atelier3_git_page1.jpg">Download photo 1</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier3_git_page2.jpg" target="_blank" rel="noopener">Open photo 2</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier3_git_page2.jpg" download="atelier3_git_page2.jpg">Download photo 2</a>
        </div>
      </div>
      <div class="mini-card">
        <div class="mini-image tall duo">
          <a href="assets/M202/atelier4_git_github_page1.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 4 photo 1 full size"><img src="assets/M202/atelier4_git_github_page1.jpg" alt="Atelier 4 â€” collaborative GitHub report, page 1" loading="lazy"></a>
          <a href="assets/M202/atelier4_git_github_page2.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 4 photo 2 full size"><img src="assets/M202/atelier4_git_github_page2.jpg" alt="Atelier 4 â€” collaborative GitHub report, page 2" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">Git &middot; GitHub &middot; M202</span>
        <h4>Atelier 4 &mdash; GitHub Collaboration</h4>
        <p>Collaborative Git workflow with feature branches, pull requests, code review, merging and synchronizing the local repository.</p>
        <div class="mini-actions">
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier4_git_github_page1.jpg" target="_blank" rel="noopener">Open photo 1</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier4_git_github_page1.jpg" download="atelier4_git_github_page1.jpg">Download photo 1</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier4_git_github_page2.jpg" target="_blank" rel="noopener">Open photo 2</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier4_git_github_page2.jpg" download="atelier4_git_github_page2.jpg">Download photo 2</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/Rapport_Atelier_Git_GitHub.pdf" target="_blank" rel="noopener">Open report (PDF)</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/Rapport_Atelier_Git_GitHub.pdf" download="Rapport_Atelier_Git_GitHub.pdf">Download report</a>
        </div>
      </div>
      <div class="ex-panel" data-panel="git">
      <div class="mini-card">
        <div class="mini-image tall">
          <a href="assets/M202/atelier5_efmregional.jpeg" target="_blank" rel="noopener" aria-label="Open Atelier 5 photo full size"><img src="assets/M202/atelier5_efmregional.jpeg" alt="Atelier 5 &mdash; handwritten Git commands from the regional exam" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">Git &middot; Regional Exam M202</span>
        <h4>Atelier 5 &mdash; Regional Exam (M202)</h4>
        <p>Handwritten Git workflow from the regional exam: viewing history with git log, creating and merging branches, restoring files, then initializing a repository, linking a remote with git remote add origin and pushing with git push origin.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M202/atelier5_efmregional.jpeg" download="atelier5_efmregional.jpeg">Download image</a>
      </div>
      <div class="mini-card">
        <div class="mini-image tall">
          <a href="assets/M202/atelier6-stagiaire.png" target="_blank" rel="noopener" aria-label="Open Atelier 6 screenshot full size"><img src="assets/M202/atelier6-stagiaire.png" alt="Atelier 6 &mdash; trainee registration form" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">PHP &middot; MySQL &middot; Cloudinary &middot; Vercel</span>
        <h4>Atelier 6 &mdash; Trainee Management</h4>
        <p>Prerequisite for the Quick Annonces Sprint 3: a registration form (name, first name, city, photo) sent to a PHP backend that uploads the photo to Cloudinary and saves the trainee in MySQL on Aiven, plus a list page &mdash; deployed on Vercel from GitHub.</p>
        <div class="mini-actions">
          <a class="btn btn-primary btn-sm" href="https://atelierz6satagiaires-nc12mz3do-ilyasyk.vercel.app/" target="_blank" rel="noopener">Live Demo <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/At6_github.pdf" download="At6_github.pdf">Report (PDF)</a>
          <a class="btn btn-ghost btn-sm" href="assets/M202/atelier6-stagiaire.png" download="atelier6-stagiaire.png">Download image</a>
        </div>
      </div>
      </div>
      <div class="ex-panel" data-panel="agile">
      <div class="mini-card">
        <div class="mini-image tall">
          <a href="assets/M202/atelier2_agile_scrum.jpg" target="_blank" rel="noopener" aria-label="Open Atelier 2 photo full size"><img src="assets/M202/atelier2_agile_scrum.jpg" alt="Atelier 2 &mdash; handwritten Agile and Scrum summary" loading="lazy"></a>
        </div>
        <span class="mini-tag mono">Agile &middot; Scrum</span>
        <h4>Atelier 2</h4>
        <p>Handwritten Agile &amp; Scrum summary: the Agile approach and values, traditional vs. Agile, Scrum vs. Kanban, roles (Product Owner, Scrum Master, Developers), backlogs, story points, sprints and ceremonies.</p>
        <a class="btn btn-ghost btn-sm" style="margin-top:.9rem" href="assets/M202/atelier2_agile_scrum.jpg" download="atelier2_agile_scrum.jpg">Download photo</a>
      </div>
      </div>
    </div>

    <div class="module-panel" data-panel="m203">
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 1 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/Atelier%201%20NoSQL%20%E2%80%93%20Report.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/Atelier%201%20NoSQL%20%E2%80%93%20Report.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 2 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/Atelier%202%20NoSQL%20%E2%80%93%20Compte%20rendu.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/Atelier%202%20NoSQL%20%E2%80%93%20Compte%20rendu.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 3 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier3_NoSQL%20%282%29.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier3_NoSQL%20%282%29.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 4 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier4_NoSQL.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier4_NoSQL.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 5 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier5_NoSQL.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier5_NoSQL.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 6 &mdash; NoSQL</h4><p>NoSQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier6_NoSQL.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier6_NoSQL.pdf" download>Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></div><span class="mini-tag mono">NoSQL</span></div>
        <h4>Atelier 7 &mdash; NoSQL</h4><p>NoSQL workshop pages.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier7-NOSQL/atelier1.jpeg" target="_blank" rel="noopener">Open page 1</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier7-NOSQL/atelier1.jpeg" download="Atelier7_NoSQL_page1.jpeg">Download page 1</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier7-NOSQL/atelier2.jpeg" download="Atelier7_NoSQL_page2.jpeg">Download page 2</a></div>
      </div>
      <div class="ex-panel active">
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
          <span class="mini-tag mono">SQL &middot; MySQL &middot; Aiven</span>
        </div>
        <h4>Atelier 1 &mdash; SQL Complet</h4>
        <p>SQL workshop report covering database and table creation, data insertion, joins, aggregations, functions and subqueries.</p>
        <div class="mini-actions">
          <a class="btn btn-primary btn-sm" href="assets/M203/atelier1-SQL%20%20COMPLET.pdf" target="_blank" rel="noopener">Open PDF</a>
          <a class="btn btn-ghost btn-sm" href="assets/M203/atelier1-SQL%20%20COMPLET.pdf" download="Atelier_1_SQL_Complet.pdf">Download PDF</a>
        </div>
      </div>
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
          <span class="mini-tag mono">SQL &middot; MySQL &middot; Aiven</span>
        </div>
        <h4>Atelier 2 &mdash; SQL Execution Report</h4>
        <p>Execution report documenting the SQL workshop, including database setup, queries, joins, aggregations and indexes.</p>
        <div class="mini-actions">
          <a class="btn btn-primary btn-sm" href="assets/M203/atelier2%20-%20Rapport%20d%27Ex%C3%A9cution%20SQL.pdf" target="_blank" rel="noopener">Open PDF</a>
          <a class="btn btn-ghost btn-sm" href="assets/M203/atelier2%20-%20Rapport%20d%27Ex%C3%A9cution%20SQL.pdf" download="Atelier_2_Rapport_Execution_SQL.pdf">Download PDF</a>
        </div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">SQL &middot; MySQL</span></div>
        <h4>Atelier 3 &mdash; Centre de Formation</h4>
        <p>Database workshop for managing a training centre.</p>
        <div class="mini-actions">
          <a class="btn btn-primary btn-sm" href="assets/M203/Atelier3%20-%20Gestion%20d%27un%20Centre%20de%20Formation%20%28MySQL%29.pdf" target="_blank" rel="noopener">Open PDF</a>
          <a class="btn btn-ghost btn-sm" href="assets/M203/Atelier3%20-%20Gestion%20d%27un%20Centre%20de%20Formation%20%28MySQL%29.pdf" download="Atelier_3_Centre_de_Formation.pdf">Download PDF</a>
        </div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">SQL &middot; MySQL</span></div>
        <h4>Atelier 4 &mdash; SQL</h4><p>SQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier4.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier4.pdf" download="Atelier_4.pdf">Download PDF</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">SQL &middot; MySQL</span></div>
        <h4>Atelier 5 &mdash; SQL</h4><p>SQL workshop document.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/Atelier5.docx" target="_blank" rel="noopener">Open document</a><a class="btn btn-ghost btn-sm" href="assets/M203/Atelier5.docx" download="Atelier5.docx">Download DOCX</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">SQL &middot; MySQL</span></div>
        <h4>Atelier 6 &mdash; SQL</h4><p>SQL workshop document.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/Atelier6.docx" target="_blank" rel="noopener">Open document</a><a class="btn btn-ghost btn-sm" href="assets/M203/Atelier6.docx" download="Atelier6.docx">Download DOCX</a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">SQL &middot; MySQL</span></div>
        <h4>Atelier 7 &mdash; SQL</h4><p>SQL workshop report.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M203/atelier7.pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M203/atelier7.pdf" download="Atelier_7.pdf">Download PDF</a></div>
      </div>
      </div>
    </div>

    <div class="module-panel" data-panel="m204">
      <div class="tabs sub-tabs" data-panels=".m204-panel" aria-label="M204 topics">
        <button class="tab-btn active" data-tab="javascript">React JS</button>
        <button class="tab-btn" data-tab="react">React</button>
      </div>

      <div class="m204-panel active" data-panel="javascript">
      <div class="mini-card">
        <div class="mini-top">
          <div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
          <span class="mini-tag mono">JavaScript &middot; M204</span>
        </div>
        <h4>Atelier 1 &mdash; JavaScript</h4>
        <p>JavaScript workshop report.</p>
        <div class="mini-actions">
          <a class="btn btn-primary btn-sm" href="assets/M204/reactjs/Rapport%20Atelier%201%20JavaScript.pdf" target="_blank" rel="noopener">Open PDF</a>
          <a class="btn btn-ghost btn-sm" href="assets/M204/reactjs/Rapport%20Atelier%201%20JavaScript.pdf" download="Rapport_Atelier_1_JavaScript.pdf">Download PDF</a>
        </div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">JavaScript &middot; M204</span></div>
        <h4>Atelier 2 &mdash; JavaScript</h4>
        <p>JavaScript workshop project.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://atelier2jsreact.vercel.app/" target="_blank" rel="noopener">Live Demo <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1-2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a></div>
      </div>
      <div class="mini-card">
        <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">JavaScript &middot; M204</span></div>
        <h4>Atelier 3 &mdash; JavaScript</h4>
        <p>JavaScript workshop project.</p>
        <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://quran-inky-gamma.vercel.app/" target="_blank" rel="noopener">Live Demo <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a></div>
      </div>
      </div>

      <div class="m204-panel" data-panel="react">
        <div class="mini-card">
          <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">React &middot; M204</span></div>
          <h4>Atelier 1 &mdash; FruityApp</h4>
          <p>React workshop report for the FruityApp project.</p>
          <div class="mini-actions"><a class="btn btn-primary btn-sm" href="assets/M204/REACT/Atelier%201%20%E2%80%94%20FruityApp%20(React).pdf" target="_blank" rel="noopener">Open PDF</a><a class="btn btn-ghost btn-sm" href="assets/M204/REACT/Atelier%201%20%E2%80%94%20FruityApp%20(React).pdf" download="Atelier_1_FruityApp_React.pdf">Download PDF</a></div>
        </div>
        <div class="mini-card">
          <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">React &middot; M204</span></div>
          <h4>Atelier 2 &mdash; React</h4>
          <p>React workshop project. Open the deployed version below.</p>
          <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://atelier2react-11b5f5.gitlab.io/" target="_blank" rel="noopener">Live Demo</a></div>
        </div>
        <div class="mini-card">
          <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">React &middot; M204</span></div>
          <h4>Atelier 3 &mdash; React</h4>
          <p>React workshop project. Open the deployed version below.</p>
          <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://atelier3react-d7d88b.gitlab.io" target="_blank" rel="noopener noreferrer" aria-label="Open Atelier 3 React live demo">Live Demo</a></div>
        </div>
        <div class="mini-card">
          <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">React &middot; M204</span></div>
          <h4>Atelier 4 &mdash; React</h4>
          <p>React workshop project. Open the deployed version below.</p>
          <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://atelier4react-df7360.gitlab.io" target="_blank" rel="noopener noreferrer" aria-label="Open Atelier 4 React live demo">Live Demo</a></div>
        </div>
        <div class="mini-card">
          <div class="mini-top"><div class="mini-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><span class="mini-tag mono">React &middot; M204</span></div>
          <h4>Atelier 5 &mdash; React</h4>
          <p>React workshop project. Open the deployed version below.</p>
          <div class="mini-actions"><a class="btn btn-primary btn-sm" href="https://atelier5react.vercel.app" target="_blank" rel="noopener noreferrer" aria-label="Open Atelier 5 React live demo">Live Demo <span aria-hidden="true">↗</span></a></div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ===================== EDUCATION ===================== -->
<section id="education">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Education</div>
      <h2>Where I'm learning it all</h2>
    </div>

    <div class="edu-card reveal">
      <div class="edu-head">
        <div>
          <div class="edu-school mono">OFPPT / ISTA NTIC</div>
          <h3>Digital Development</h3>
        </div>
      </div>
      <p>Digital Development student with practical training in web development, programming, databases and software development.</p>
      <div class="topic-grid">
        <span class="chip">HTML / CSS</span><span class="chip">JavaScript</span><span class="chip">PHP</span>
        <span class="chip">Python</span><span class="chip">SQL</span><span class="chip">MySQL</span>
        <span class="chip">Git / GitHub</span><span class="chip">Responsive Design</span>
        <span class="chip">Object-Oriented Programming</span><span class="chip">Database Management</span>
      </div>
    </div>

    <div class="edu-card reveal">
      <div class="edu-head">
        <div>
          <div class="edu-school mono">PIE</div>
          <h3>Programme d'Innovation Entrepreneuriale</h3>
        </div>
      </div>
      <p>A program focused on building an entrepreneurial mindset alongside technical training.</p>
      <ul class="pie-list">
        <li>Entrepreneurial mindset</li>
        <li>Identifying real problems</li>
        <li>Finding practical solutions</li>
        <li>Understanding customer needs</li>
        <li>Developing business ideas</li>
        <li>Business Model Canvas</li>
        <li>Starting small</li>
        <li>Overcoming obstacles</li>
      </ul>
    </div>
  </div>
</section>

<!-- ===================== CURRENT WORK ===================== -->
<section id="current-work">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Currently</div>
      <h2>What I'm Working On</h2>
    </div>

    <div class="work-grid reveal-stagger reveal">
      <div class="work-card"><span class="num mono">01</span> Improving my web development skills</div>
      <div class="work-card"><span class="num mono">02</span> Developing web applications</div>
      <div class="work-card"><span class="num mono">03</span> Learning cybersecurity</div>
      <div class="work-card"><span class="num mono">04</span> Improving backend development</div>
      <div class="work-card"><span class="num mono">05</span> Working with databases</div>
      <div class="work-card"><span class="num mono">06</span> Building entrepreneurial projects</div>
      <div class="work-card"><span class="num mono">07</span> Learning modern technologies</div>
    </div>
    <p class="work-tagline">Learning by building.</p>
  </div>
</section>

<!-- ===================== JOURNEY ===================== -->
<section id="journey">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Journey</div>
      <h2>My development journey</h2>
    </div>

    <div class="timeline reveal">
      <div class="tl-item">
        <div class="tl-num">01 Ã¢â‚¬â€ Discover</div>
        <h3>Started learning digital development</h3>
        <p>My first steps into the world of programming and web development.</p>
      </div>
      <div class="tl-item">
        <div class="tl-num">02 Ã¢â‚¬â€ Build</div>
        <h3>Created practical projects</h3>
        <p>Built projects using HTML, CSS, JavaScript, PHP, Python and SQL.</p>
      </div>
      <div class="tl-item">
        <div class="tl-num">03 Ã¢â‚¬â€ Explore</div>
        <h3>Broadened my focus</h3>
        <p>Started exploring databases, cybersecurity and entrepreneurship.</p>
      </div>
      <div class="tl-item">
        <div class="tl-num">04 Ã¢â‚¬â€ Improve</div>
        <h3>Sharpening the fundamentals</h3>
        <p>Continuously improving my programming and problem-solving skills.</p>
      </div>
      <div class="tl-item future">
        <div class="tl-num">05 Ã¢â‚¬â€ Future</div>
        <h3>Become a professional developer</h3>
        <p>Become a full-stack/web developer and build useful digital products.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SOFT SKILLS ===================== -->
<section id="soft-skills">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Soft Skills</div>
      <h2>How I work</h2>
      <p>I enjoy working in teams and collaborative environments as much as I enjoy solving technical problems.</p>
    </div>
    <div class="soft-grid reveal-stagger reveal">
      <div class="soft-chip"><span class="dotgold"></span>Teamwork</div>
      <div class="soft-chip"><span class="dotgold"></span>Communication</div>
      <div class="soft-chip"><span class="dotgold"></span>Problem solving</div>
      <div class="soft-chip"><span class="dotgold"></span>Adaptability</div>
      <div class="soft-chip"><span class="dotgold"></span>Creativity</div>
      <div class="soft-chip"><span class="dotgold"></span>Motivation</div>
      <div class="soft-chip"><span class="dotgold"></span>Continuous learning</div>
      <div class="soft-chip"><span class="dotgold"></span>Responsibility</div>
    </div>
  </div>
</section>

<!-- ===================== GOAL ===================== -->
<section id="goal">
  <div class="container">
    <div class="goal-card reveal">
      <div class="section-tag" style="justify-content:center">My Goal</div>
      <h2>Become a skilled full-stack developer who builds things that matter</h2>
      <p>My goal is to become a skilled professional web/full-stack developer capable of designing, developing and maintaining modern digital applications. I want to continue improving my technical skills, gain professional experience, work on real-world projects and eventually create digital products that solve real problems.</p>
    </div>
  </div>
</section>

<!-- ===================== CONTACT ===================== -->
<section id="contact">
  <div class="container">
    <div class="section-head reveal">
      <div class="section-tag">Contact</div>
      <h2>Let's Build Something Together</h2>
      <p>Have a project, opportunity or idea? Feel free to get in touch.</p>
    </div>

    <div class="contact-grid">
      <div class="contact-info reveal">
        <p>I'm always open to discussing new opportunities, internships, collaborations or just talking about web development and technology.</p>
        <div class="social-list">
          <a href="https://github.com/ilyasyekhlef" target="_blank" rel="noopener" class="social-item">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.65.5.5 5.66.5 12.03c0 5.1 3.29 9.42 7.86 10.95.57.1.78-.25.78-.55v-2.15c-3.2.7-3.87-1.36-3.87-1.36-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.2 1.77 1.2 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.23-1.28-5.23-5.7 0-1.26.45-2.28 1.19-3.09-.12-.29-.52-1.47.11-3.06 0 0 .97-.31 3.18 1.18a11 11 0 0 1 5.8 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.77.11 3.06.74.81 1.18 1.83 1.18 3.09 0 4.43-2.68 5.4-5.24 5.69.41.36.78 1.08.78 2.17v3.22c0 .3.2.66.79.55A10.53 10.53 0 0 0 23.5 12c0-6.37-5.15-11.5-11.5-11.5z"/></svg>
            <div class="social-meta"><strong>GitHub</strong><span>github.com/ilyasyekhlef</span></div>
          </a>
          <a href="https://linkedin.com/in/ilyasyekhlef" target="_blank" rel="noopener" class="social-item">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 5a2 2 0 1 1-4-.02 2 2 0 0 1 4 .02zM7 8.48H3V21h4V8.48zm6.32 0H9.35V21h3.94v-6.57c0-3.66 4.77-3.96 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.68-2.91V8.48z"/></svg>
            <div class="social-meta"><strong>LinkedIn</strong><span>linkedin.com/in/ilyasyekhlef</span></div>
          </a>
          <a href="mailto:ilyasyekhlef7@gmail.com" class="social-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="m22 6-10 7L2 6"/></svg>
            <div class="social-meta"><strong>Email</strong><span>ilyasyekhlef7@gmail.com</span></div>
          </a>
        </div>
      </div>

      <form class="form-card reveal" id="contactForm" novalidate>
        <div class="form-row">
          <div class="field">
            <input type="text" id="name" name="name" placeholder=" " required aria-required="true">
            <label for="name">Name</label>
          </div>
          <div class="field">
            <input type="email" id="email" name="email" placeholder=" " required aria-required="true">
            <label for="email">Email</label>
          </div>
        </div>
        <div class="field">
          <input type="text" id="subject" name="subject" placeholder=" " required aria-required="true">
          <label for="subject">Subject</label>
        </div>
        <div class="field">
          <textarea id="message" name="message" placeholder=" " required aria-required="true"></textarea>
          <label for="message">Message</label>
        </div>
        <button type="submit" class="btn btn-primary" id="submitBtn" style="width:100%;justify-content:center">
          <span id="submitLabel">Send Message</span>
        </button>
        <p class="form-msg" id="formMsg" role="status" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>

<footer>
  <div class="container footer-inner">
    <div>
      <div class="footer-brand">Ilyas Yekhlef</div>
      <div class="footer-role">Digital Development Student | Aspiring Web Developer</div>
    </div>
    <div class="footer-copy">Ã‚Â© 2026 Ilyas Yekhlef. All rights reserved.</div>
  </div>
</footer>

<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>

<script>
(function(){
  "use strict";

  /* ---------- THEME TOGGLE (in-memory, no storage APIs) ---------- */
  var root = document.documentElement;
  function applyTheme(){
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
  }

  /* ---------- CIRCULAR REVEAL BETWEEN THEMES ----------
     The new theme expands as a circle from the toggle button.
     Falls back to an instant switch where View Transitions are unsupported. */
  var themeBusy = false;
  function switchTheme(e){
    if(themeBusy) return;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if(!document.startViewTransition || reduce){ applyTheme(); return; }
    themeBusy = true;
    var r = e.currentTarget.getBoundingClientRect();
    var x = r.left + r.width / 2, y = r.top + r.height / 2;
    var end = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
    var vt = document.startViewTransition(applyTheme);
    vt.ready.then(function(){
      root.animate(
        { clipPath: ['circle(0px at ' + x + 'px ' + y + 'px)', 'circle(' + end + 'px at ' + x + 'px ' + y + 'px)'] },
        { duration: 750, easing: 'cubic-bezier(.19,1,.22,1)', pseudoElement: '::view-transition-new(root)' }
      );
    }).catch(function(){});
    vt.finished.then(function(){ themeBusy = false; }, function(){ themeBusy = false; });
  }
  document.getElementById('themeToggle').addEventListener('click', switchTheme);

  /* ---------- MOBILE NAV ---------- */
  var navToggle = document.getElementById('navToggle');
  var navLinks = document.getElementById('navLinks');
  navToggle.addEventListener('click', function(){
    navToggle.classList.toggle('open');
    navLinks.classList.toggle('open');
  });
  navLinks.querySelectorAll('a').forEach(function(a){
    a.addEventListener('click', function(){
      navToggle.classList.remove('open');
      navLinks.classList.remove('open');
    });
  });

  /* ---------- STICKY NAVBAR + SCROLL TOP BUTTON + PROGRESS ---------- */
  var navbar = document.getElementById('navbar');
  var scrollTopBtn = document.getElementById('scrollTop');
  var scrollProgress = document.getElementById('scrollProgress');
  window.addEventListener('scroll', function(){
    var y = window.scrollY;
    navbar.classList.toggle('scrolled', y > 30);
    scrollTopBtn.classList.toggle('show', y > 500);
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var pct = docHeight > 0 ? (y / docHeight) * 100 : 0;
    scrollProgress.style.width = pct + '%';
  }, { passive: true });
  scrollTopBtn.addEventListener('click', function(){
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ---------- BUTTON CLICK RIPPLE ---------- */
  if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    document.querySelectorAll('.btn').forEach(function(btn){
      var layer = document.createElement('span');
      layer.className = 'ripple-layer';
      btn.insertBefore(layer, btn.firstChild);
      btn.addEventListener('click', function(e){
        var rect = btn.getBoundingClientRect();
        var ripple = document.createElement('span');
        ripple.className = 'btn-ripple';
        ripple.style.left = (e.clientX - rect.left) + 'px';
        ripple.style.top = (e.clientY - rect.top) + 'px';
        layer.appendChild(ripple);
        ripple.addEventListener('animationend', function(){ ripple.remove(); });
      });
    });
  }

  /* ---------- PARTICLE NETWORK BACKGROUND (dark and light) ---------- */
  (function(){
    var canvas = document.getElementById('bgCanvas');
    if(!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var ctx = canvas.getContext('2d');
    var W = 0, H = 0, dots = [], running = true;
    var mouse = { x: -9999, y: -9999 };
    var LINK = 140, MOUSE_LINK = 180;

    function resize(){
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      W = window.innerWidth; H = window.innerHeight;
      canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var count = Math.min(90, Math.round(W * H / 17000));
      dots = [];
      for(var i = 0; i < count; i++){
        dots.push({
          x: Math.random() * W, y: Math.random() * H,
          vx: (Math.random() - 0.5) * 0.35, vy: (Math.random() - 0.5) * 0.35,
          r: 1 + Math.random() * 1.4
        });
      }
    }
    function frame(){
      if(!running) return;
      var dark = document.documentElement.getAttribute('data-theme') !== 'light';
      var c = dark ? '255,255,255' : '0,0,0';
      ctx.clearRect(0, 0, W, H);
      for(var i = 0; i < dots.length; i++){
        var a = dots[i];
        a.x += a.vx; a.y += a.vy;
        if(a.x < 0 || a.x > W) a.vx *= -1;
        if(a.y < 0 || a.y > H) a.vy *= -1;
        ctx.fillStyle = 'rgba(' + c + ',.55)';
        ctx.beginPath(); ctx.arc(a.x, a.y, a.r, 0, 6.2832); ctx.fill();
        for(var j = i + 1; j < dots.length; j++){
          var b = dots[j], dx = a.x - b.x, dy = a.y - b.y, d = Math.sqrt(dx * dx + dy * dy);
          if(d < LINK){
            ctx.strokeStyle = 'rgba(' + c + ',' + (0.2 * (1 - d / LINK)).toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
          }
        }
        var mx = a.x - mouse.x, my = a.y - mouse.y, md = Math.sqrt(mx * mx + my * my);
        if(md < MOUSE_LINK){
          ctx.strokeStyle = 'rgba(' + c + ',' + (0.38 * (1 - md / MOUSE_LINK)).toFixed(3) + ')';
          ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke();
        }
      }
      requestAnimationFrame(frame);
    }
    window.addEventListener('mousemove', function(e){ mouse.x = e.clientX; mouse.y = e.clientY; }, { passive: true });
    window.addEventListener('mouseout', function(){ mouse.x = mouse.y = -9999; });
    var rt; window.addEventListener('resize', function(){ clearTimeout(rt); rt = setTimeout(resize, 150); });
    document.addEventListener('visibilitychange', function(){
      running = !document.hidden;
      if(running) requestAnimationFrame(frame);
    });
    resize();
    requestAnimationFrame(frame);
  })();

  /* ---------- ACTIVE NAV LINK (scroll spy) ---------- */
  var sections = Array.from(document.querySelectorAll('section, header.hero'));
  var navItems = document.querySelectorAll('[data-nav]');
  var spy = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        var id = entry.target.getAttribute('id');
        navItems.forEach(function(link){
          link.classList.toggle('active', link.getAttribute('href') === '#' + id);
        });
      }
    });
  }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
  sections.forEach(function(s){ spy.observe(s); });

  /* ---------- REVEAL ON SCROLL ---------- */
  var revealEls = document.querySelectorAll('.reveal');
  var revealObserver = new IntersectionObserver(function(entries, obs){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revealEls.forEach(function(el){ revealObserver.observe(el); });

  /* ---------- SKILL BAR FILL (animate once visible) ---------- */
  var barObserver = new IntersectionObserver(function(entries, obs){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        var fill = entry.target;
        fill.style.width = fill.getAttribute('data-level') + '%';
        obs.unobserve(fill);
      }
    });
  }, { threshold: 0.4 });
  document.querySelectorAll('.bar-fill').forEach(function(el){ barObserver.observe(el); });

  /* ---------- TABS (skills, modules, sub-topics) ---------- */
  function initTabGroup(tabsEl){
    var scope = tabsEl.parentElement;
    var sel = tabsEl.getAttribute('data-panels');
    var btns = tabsEl.querySelectorAll('.tab-btn');
    var panels = Array.prototype.filter.call(scope.children, function(el){ return el.matches(sel); });
    btns.forEach(function(btn){
      btn.addEventListener('click', function(){
        btns.forEach(function(b){ b.classList.remove('active'); });
        panels.forEach(function(p){ p.classList.remove('active'); });
        btn.classList.add('active');
        var target = panels.filter(function(p){ return p.getAttribute('data-panel') === btn.getAttribute('data-tab'); })[0];
        if(target){
          target.classList.add('active');
          target.querySelectorAll('.bar-fill').forEach(function(fill){
            fill.style.width = fill.getAttribute('data-level') + '%';
          });
        }
      });
    });
  }
  document.querySelectorAll('.tabs[data-panels]').forEach(initTabGroup);

  /* ---------- ROTATING ROLE LINE ---------- */
  var roles = ['Aspiring Full-Stack Web Developer', 'Digital Development Student', 'Front-End & Back-End Learner'];
  var roleEl = document.getElementById('roleWord');
  var roleIndex = 0;
  setInterval(function(){
    roleEl.classList.add('swap');
    setTimeout(function(){
      roleIndex = (roleIndex + 1) % roles.length;
      roleEl.textContent = roles[roleIndex];
      roleEl.classList.remove('swap');
    }, 350);
  }, 2800);

  /* ---------- TERMINAL TYPEWRITER ---------- */
  var terminalLines = [
    { html: '<span class="prompt">$</span> whoami' },
    { html: '<span class="out">ilyas_yekhlef</span>', pause: true },
    { html: '<span class="prompt">$</span> cat status.txt' },
    { html: '<span class="out">Digital Development Student</span>' },
    { html: '<span class="out">Aspiring Full-Stack Web Developer</span>' },
    { html: '<span class="out">Location: Tangier, Morocco</span>', pause: true },
    { html: '<span class="prompt">$</span> ./availability --check' },
    { html: '<span class="ok">&#10003; Open to internships &amp; junior roles</span>' }
  ];
  var terminalBody = document.getElementById('terminalBody');

  function typeLine(text, el, speed, cb){
    var i = 0;
    (function tick(){
      el.innerHTML = text.slice(0, i);
      i++;
      if(i <= text.length){
        setTimeout(tick, speed);
      } else if(cb){ cb(); }
    })();
  }

  function runTerminal(index){
    if(index >= terminalLines.length){
      var cursor = document.createElement('span');
      cursor.className = 'cursor';
      terminalBody.appendChild(cursor);
      return;
    }
    var line = terminalLines[index];
    var div = document.createElement('div');
    div.className = 'terminal-line';
    terminalBody.appendChild(div);
    typeLine(line.html, div, 18, function(){
      setTimeout(function(){ runTerminal(index + 1); }, line.pause ? 420 : 160);
    });
  }

  var terminalStarted = false;
  var terminalObserver = new IntersectionObserver(function(entries, obs){
    entries.forEach(function(entry){
      if(entry.isIntersecting && !terminalStarted){
        terminalStarted = true;
        runTerminal(0);
        obs.disconnect();
      }
    });
  }, { threshold: 0.3 });
  terminalObserver.observe(document.querySelector('.terminal'));

  /* ---------- CONTACT FORM (front-end only) ---------- */
  var form = document.getElementById('contactForm');
  var formMsg = document.getElementById('formMsg');
  var submitBtn = document.getElementById('submitBtn');
  var submitLabel = document.getElementById('submitLabel');

  form.addEventListener('submit', function(e){
    e.preventDefault();
    submitBtn.disabled = true;
    var dots = 0;
    submitLabel.textContent = 'sending';
    var typing = setInterval(function(){
      dots = (dots + 1) % 4;
      submitLabel.textContent = 'sending' + '.'.repeat(dots);
    }, 260);

    setTimeout(function(){
      clearInterval(typing);
      submitLabel.textContent = 'Send Message';
      submitBtn.disabled = false;
      formMsg.textContent = "Thanks for reaching out Ã¢â‚¬â€ I'll get back to you soon. (Connect this form to an email service or backend to receive real messages.)";
      formMsg.className = 'form-msg show ok';
      form.reset();
    }, 1100);
  });

})();
</script>
<script>
  document.querySelectorAll('img').forEach(function (img) {
    var source = img.getAttribute('src');
    if (!source) return;

    var imageUrl;
    try {
      imageUrl = new URL(source, document.baseURI).href;
    } catch (_) {
      return;
    }

    var existingLink = img.closest('a');
    if (existingLink) {
      existingLink.href = imageUrl;
      existingLink.target = '_blank';
      existingLink.rel = 'noopener';
      if (!existingLink.hasAttribute('aria-label')) {
        existingLink.setAttribute('aria-label', 'Open ' + (img.alt || 'image') + ' full size');
      }
      return;
    }

    var openLink = document.createElement('a');
    openLink.className = 'image-open-link';
    openLink.href = imageUrl;
    openLink.target = '_blank';
    openLink.rel = 'noopener';
    openLink.setAttribute('aria-label', 'Open ' + (img.alt || 'image') + ' full size');
    img.parentNode.insertBefore(openLink, img);
    openLink.appendChild(img);
  });
</script>
</body>
</html>


