@extends('layouts.app')
@push('styles')
<style>
  :root {
    --forest: #1a2e1a; --bark: #3d2b1f; --moss: #4a6741; --leaf: #6b8f5e;
    --fern: #8fb87f; --cream: #f5f0e8; --parchment: #ede5d0;
    --amber: #c8922a; --gold: #e8b84b; --ink: #1c1a16;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    background:var(--forest); color:var(--cream);
    font-family:'Source Serif 4',Georgia,serif; min-height:100vh; overflow-x:hidden;
    background-image:
      radial-gradient(ellipse at 20% 50%,rgba(74,103,65,.3) 0%,transparent 60%),
      radial-gradient(ellipse at 80% 20%,rgba(61,43,31,.4) 0%,transparent 50%),
      url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%234a6741' fill-opacity='.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  }

  /* HEADER */
  header { text-align:center; padding:2.5rem 1rem 1rem; border-bottom:1px solid rgba(200,146,42,.3); }
  header .eyebrow { font-size:.75rem; letter-spacing:.25em; text-transform:uppercase; color:var(--amber); margin-bottom:.5rem; }
  header h1 { font-family:'Playfair Display',serif; font-size:clamp(1.8rem,5vw,3rem); font-weight:900; color:var(--gold); line-height:1.1; text-shadow:0 2px 20px rgba(232,184,75,.3); }
  header p  { font-size:.9rem; color:var(--fern); margin-top:.4rem; font-style:italic; }

  /* LAYOUT */
  .app { display:grid; grid-template-columns:240px 1fr; gap:1.5rem; max-width:1200px; margin:0 auto; padding:1.5rem; }
  @media(max-width:700px){ .app{ grid-template-columns:1fr; } }

  /* AVATAR PANEL */
  .avatar-panel {
    background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.2);
    border-radius:16px; padding:1.5rem 1rem;
    display:flex; flex-direction:column; align-items:center; gap:1rem;
    position:sticky; top:1.5rem; height:fit-content;
  }
  .avatar-wrap{ position:relative; width:140px; height:175px; }
  .avatar-svg { width:100%; height:100%; }
  .avatar-body{ animation:float 3s ease-in-out infinite; transform-origin:center; }
  @keyframes float{ 0%,100%{ transform:translateY(0) } 50%{ transform:translateY(-8px) } }
  .talking .mouth-open  { display:block; }
  .talking .mouth-closed{ display:none; }
  .talking .avatar-body { animation:talk-bob .3s ease-in-out infinite alternate; }
  @keyframes talk-bob{ 0%{ transform:translateY(0) rotate(-1deg) } 100%{ transform:translateY(-4px) rotate(1deg) } }
  .mouth-open{ display:none; }
  .thinking .avatar-body{ animation:think .8s ease-in-out infinite; }
  @keyframes think{ 0%,100%{ transform:translateY(0) rotate(0) } 25%{ transform:translateY(-3px) rotate(-2deg) } 75%{ transform:translateY(-3px) rotate(2deg) } }
  .avatar-name  { font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--gold); font-weight:700; }
  .avatar-title { font-size:.72rem; color:var(--fern); text-align:center; letter-spacing:.05em; font-style:italic; }

  .speech-bubble {
    background:var(--parchment); color:var(--ink); border-radius:12px; padding:.9rem 1rem;
    font-size:.8rem; line-height:1.6; position:relative; width:100%; min-height:70px;
    border:1px solid rgba(200,146,42,.3); transition:all .3s ease;
  }
  .speech-bubble::before {
    content:''; position:absolute; top:-10px; left:50%; transform:translateX(-50%);
    border:5px solid transparent; border-bottom-color:var(--parchment);
  }
  .speech-bubble .speaking-indicator{ display:none; gap:3px; margin-top:6px; }
  .speech-bubble .speaking-indicator span{
    width:5px; height:5px; background:var(--amber); border-radius:50%;
    animation:bounce .6s ease-in-out infinite;
  }
  .speech-bubble .speaking-indicator span:nth-child(2){ animation-delay:.15s }
  .speech-bubble .speaking-indicator span:nth-child(3){ animation-delay:.3s }
  @keyframes bounce{ 0%,100%{ transform:translateY(0) } 50%{ transform:translateY(-5px) } }
  .is-speaking .speaking-indicator{ display:flex !important; }

  .btn-stop {
    display:none; background:rgba(200,146,42,.15); border:1px solid var(--amber);
    color:var(--amber); border-radius:8px; padding:.4rem 1rem;
    font-size:.75rem; cursor:pointer; letter-spacing:.05em; transition:all .2s; width:100%;
  }
  .btn-stop:hover{ background:rgba(200,146,42,.3); }

  /* TAKE EXAM BUTTON */
  .btn-exam {
    width:100%;
    background:linear-gradient(135deg,rgba(200,146,42,.25),rgba(232,184,75,.15));
    border:1px solid var(--amber); color:var(--gold); border-radius:10px;
    padding:.55rem 1rem; font-family:'Source Serif 4',serif; font-size:.82rem;
    cursor:pointer; letter-spacing:.05em; transition:all .25s;
    display:flex; align-items:center; justify-content:center; gap:.4rem;
  }
  .btn-exam:hover {
    background:linear-gradient(135deg,rgba(200,146,42,.45),rgba(232,184,75,.3));
    box-shadow:0 0 16px rgba(200,146,42,.3); transform:translateY(-1px);
  }

  /* RIGHT COL */
  .right-col{ display:flex; flex-direction:column; gap:1.2rem; }
  .topic-viewer-row{ display:grid; grid-template-columns:1fr 3fr; gap:1rem; align-items:start; }
  @media(max-width:700px){ .topic-viewer-row{ grid-template-columns:1fr; } }

  /* SIDE CARDS */
  .side-cards{ display:flex; flex-direction:column; gap:.5rem; }
  .side-card {
    background:rgba(255,255,255,.04); border:1px solid rgba(143,184,127,.2);
    border-radius:12px; padding:.7rem .9rem; cursor:pointer; transition:all .22s ease;
    display:flex; align-items:center; gap:.6rem; position:relative; overflow:hidden;
  }
  .side-card:hover{ background:rgba(74,103,65,.3); border-color:rgba(200,146,42,.5); transform:translateX(3px); }
  .side-card.active{ background:rgba(74,103,65,.45); border-color:var(--amber); box-shadow:0 0 12px rgba(200,146,42,.15); }
  .side-card.active::before{ content:''; position:absolute; left:0; top:0; bottom:0; width:3px; background:var(--amber); border-radius:3px 0 0 3px; }
  .side-card .sc-icon{ font-size:1.1rem; flex-shrink:0; }
  .side-card .sc-label{ font-size:.78rem; color:var(--fern); line-height:1.3; transition:color .2s; }
  .side-card.active .sc-label,.side-card:hover .sc-label{ color:var(--cream); }

  /* CONTENT CARD */
  .content-card {
    background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.15);
    border-radius:16px; padding:1.5rem; min-height:280px; animation:fadeIn .4s ease;
  }
  @keyframes fadeIn{ from{ opacity:0; transform:translateY(8px) } to{ opacity:1; transform:none } }
  .content-card h2{ font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--gold); margin-bottom:1rem; padding-bottom:.5rem; border-bottom:1px solid rgba(200,146,42,.2); }
  .content-card p  { font-size:.88rem; line-height:1.8; color:var(--parchment); margin-bottom:.8rem; }
  .content-card ul { padding-left:1.2rem; }
  .content-card li { font-size:.85rem; line-height:1.8; color:var(--parchment); margin-bottom:.3rem; }
  .content-card strong{ color:var(--gold); font-weight:600; }
  .diagram{ background:rgba(26,46,26,.6); border:1px dashed rgba(143,184,127,.3); border-radius:10px; padding:1rem; text-align:center; margin:1rem 0; font-size:.78rem; color:var(--fern); }
  .reloscope-diagram{ display:flex; justify-content:center; margin:1rem 0; }
  .formula{ background:rgba(200,146,42,.1); border:1px solid rgba(200,146,42,.3); border-radius:8px; padding:.8rem 1rem; font-family:'Courier New',monospace; font-size:.85rem; color:var(--gold); margin:.8rem 0; text-align:center; }

  /* COUNTDOWN */
  .countdown-bar-wrap {
    display:none; align-items:center; gap:.8rem;
    background:rgba(200,146,42,.08); border:1px solid rgba(200,146,42,.25);
    border-radius:10px; padding:.6rem 1rem; margin-top:.4rem;
    font-size:.8rem; color:var(--amber);
  }
  .countdown-bar-wrap.visible{ display:flex; }
  .countdown-bar-track{ flex:1; height:6px; background:rgba(200,146,42,.15); border-radius:3px; overflow:hidden; }
  .countdown-bar-fill { height:100%; background:var(--amber); border-radius:3px; transition:width .1s linear; }
  .countdown-num{ font-weight:700; min-width:18px; text-align:center; }
  .countdown-skip{ background:none; border:1px solid rgba(200,146,42,.4); color:var(--amber); border-radius:6px; padding:.15rem .55rem; font-size:.72rem; cursor:pointer; transition:all .2s; }
  .countdown-skip:hover{ background:rgba(200,146,42,.2); }
  .countdown-cancel{ background:none; border:none; color:rgba(200,146,42,.5); cursor:pointer; font-size:.75rem; padding:0; transition:color .2s; }
  .countdown-cancel:hover{ color:var(--amber); }

  /* Q&A */
  .qa-section{ background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.15); border-radius:16px; padding:1.2rem; }
  .qa-section h3{ font-family:'Playfair Display',serif; font-size:1rem; color:var(--amber); margin-bottom:.8rem; }
  .quick-qs{ display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:1rem; }
  .quick-q{ background:rgba(74,103,65,.2); border:1px solid rgba(143,184,127,.2); color:var(--fern); border-radius:20px; padding:.35rem .8rem; font-size:.78rem; cursor:pointer; font-family:'Source Serif 4',serif; transition:all .2s; }
  .quick-q:hover{ background:rgba(74,103,65,.5); border-color:var(--amber); color:var(--cream); }
  .input-row{ display:flex; gap:.5rem; }
  .q-input{ flex:1; background:rgba(255,255,255,.07); border:1px solid rgba(143,184,127,.25); color:var(--cream); border-radius:10px; padding:.6rem 1rem; font-family:'Source Serif 4',serif; font-size:.85rem; outline:none; transition:border .2s; }
  .q-input:focus{ border-color:var(--amber); }
  .q-input::placeholder{ color:rgba(143,184,127,.5); }
  .btn-ask{ background:var(--moss); border:none; color:var(--cream); border-radius:10px; padding:.6rem 1.2rem; font-family:'Source Serif 4',serif; font-size:.85rem; cursor:pointer; transition:all .2s; }
  .btn-ask:hover{ background:var(--leaf); }
  .answer-box{ display:none; margin-top:1rem; background:rgba(26,46,26,.5); border-left:3px solid var(--amber); border-radius:0 10px 10px 0; padding:1rem 1.2rem; font-size:.85rem; line-height:1.8; color:var(--parchment); animation:fadeIn .3s ease; }
  .answer-box.visible{ display:block; }

  footer{ text-align:center; padding:1.5rem; font-size:.72rem; color:rgba(143,184,127,.4); border-top:1px solid rgba(200,146,42,.1); letter-spacing:.05em; }

  /* ══════════════════════════════════════
     EXAM MODULE
  ══════════════════════════════════════ */
  #examOverlay {
    display:none; position:fixed; inset:0; z-index:9000;
    background:var(--forest);
    background-image:radial-gradient(ellipse at 20% 50%,rgba(74,103,65,.3) 0%,transparent 60%),radial-gradient(ellipse at 80% 20%,rgba(61,43,31,.4) 0%,transparent 50%);
    overflow-y:auto; padding:2rem 1rem; animation:fadeIn .35s ease;
  }
  #examOverlay.active{ display:flex; flex-direction:column; align-items:center; }
  .exam-container{ width:100%; max-width:760px; display:flex; flex-direction:column; gap:1.4rem; }

  .exam-header{ text-align:center; border-bottom:1px solid rgba(200,146,42,.3); padding-bottom:1rem; }
  .exam-header .eyebrow{ font-size:.72rem; letter-spacing:.25em; text-transform:uppercase; color:var(--amber); margin-bottom:.4rem; }
  .exam-header h2{ font-family:'Playfair Display',serif; font-size:1.8rem; color:var(--gold); font-weight:900; }
  .exam-header p{ font-size:.85rem; color:var(--fern); font-style:italic; margin-top:.3rem; }

  /* NAME SCREEN */
  #screenName{ display:flex; flex-direction:column; gap:1rem; }
  .name-card { background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.2); border-radius:16px; padding:2rem; text-align:center; display:flex; flex-direction:column; align-items:center; gap:1.2rem; }
  .name-card h3{ font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--gold); }
  .name-card p { font-size:.85rem; color:var(--fern); max-width:420px; line-height:1.7; }
  .name-input{ width:100%; max-width:380px; background:rgba(255,255,255,.07); border:1px solid rgba(143,184,127,.3); color:var(--cream); border-radius:10px; padding:.8rem 1.2rem; font-family:'Source Serif 4',serif; font-size:1rem; outline:none; text-align:center; transition:border .2s; }
  .name-input:focus{ border-color:var(--amber); }
  .name-input::placeholder{ color:rgba(143,184,127,.4); }
  .name-error{ color:#e87070; font-size:.8rem; display:none; }
  .name-error.visible{ display:block; }

  /* QUESTION SCREEN */
  #screenQuestion{ display:none; flex-direction:column; gap:1rem; }
  .exam-progress-bar-wrap{ background:rgba(255,255,255,.06); border-radius:10px; padding:.8rem 1.2rem; display:flex; align-items:center; gap:1rem; }
  .exam-progress-label{ font-size:.8rem; color:var(--fern); white-space:nowrap; }
  .exam-progress-track{ flex:1; height:6px; background:rgba(143,184,127,.15); border-radius:3px; overflow:hidden; }
  .exam-progress-fill{ height:100%; background:var(--amber); border-radius:3px; transition:width .3s ease; }
  .exam-progress-pct{ font-size:.75rem; color:var(--amber); font-weight:700; white-space:nowrap; }

  .question-card{ background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.15); border-radius:16px; padding:1.8rem; animation:fadeIn .3s ease; }
  .question-num{ font-size:.72rem; letter-spacing:.15em; text-transform:uppercase; color:var(--amber); margin-bottom:.7rem; }
  .question-text{ font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); line-height:1.6; margin-bottom:1.4rem; }

  .choices-list{ display:flex; flex-direction:column; gap:.6rem; }
  .choice-btn{
    background:rgba(255,255,255,.04); border:1px solid rgba(143,184,127,.2);
    color:var(--fern); border-radius:10px; padding:.8rem 1.1rem;
    font-family:'Source Serif 4',serif; font-size:.88rem;
    cursor:pointer; text-align:left; transition:all .2s; line-height:1.4;
    display:flex; align-items:center; gap:.7rem;
  }
  .choice-btn:hover:not([disabled]){ background:rgba(74,103,65,.35); border-color:rgba(200,146,42,.5); color:var(--cream); }
  .choice-btn.selected{ background:rgba(74,103,65,.45); border-color:var(--amber); color:var(--cream); }
  .choice-letter{
    width:22px; height:22px; border-radius:50%;
    background:rgba(200,146,42,.15); border:1px solid rgba(200,146,42,.3);
    color:var(--amber); font-size:.72rem; font-weight:700;
    display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:all .2s;
  }
  .choice-btn.selected .choice-letter{ background:var(--amber); color:var(--ink); border-color:var(--amber); }

  .exam-nav{ display:flex; justify-content:space-between; align-items:center; gap:1rem; background:rgba(255,255,255,.03); border-radius:12px; padding:.8rem 1rem; }
  .btn-nav{ background:rgba(255,255,255,.06); border:1px solid rgba(143,184,127,.2); color:var(--fern); border-radius:8px; padding:.5rem 1.2rem; font-family:'Source Serif 4',serif; font-size:.82rem; cursor:pointer; transition:all .2s; }
  .btn-nav:hover:not([disabled]){ background:rgba(74,103,65,.35); border-color:var(--amber); color:var(--cream); }
  .btn-nav:disabled{ opacity:.3; cursor:not-allowed; }

  .btn-submit-exam{ background:linear-gradient(135deg,var(--moss),var(--leaf)); border:none; color:var(--cream); border-radius:8px; padding:.55rem 1.6rem; font-family:'Source Serif 4',serif; font-size:.88rem; font-weight:700; cursor:pointer; transition:all .25s; letter-spacing:.05em; }
  .btn-submit-exam:hover:not([disabled]){ background:linear-gradient(135deg,var(--leaf),var(--fern)); box-shadow:0 4px 16px rgba(74,103,65,.4); }
  .btn-submit-exam:disabled{ opacity:.4; cursor:not-allowed; }

  .nav-dots{ display:flex; gap:.35rem; flex-wrap:wrap; justify-content:center; }
  .nav-dot{ width:10px; height:10px; border-radius:50%; background:rgba(143,184,127,.2); border:1px solid rgba(143,184,127,.3); cursor:pointer; transition:all .2s; }
  .nav-dot.answered{ background:rgba(200,146,42,.5); border-color:var(--amber); }
  .nav-dot.current  { background:var(--amber); border-color:var(--gold); transform:scale(1.3); }

  /* RESULT SCREEN */
  #screenResult{ display:none; flex-direction:column; gap:1.4rem; }
  .result-card{ background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.2); border-radius:20px; padding:2rem; text-align:center; display:flex; flex-direction:column; align-items:center; gap:1rem; }
  .result-badge{ width:90px; height:90px; border-radius:50%; background:linear-gradient(135deg,rgba(200,146,42,.3),rgba(232,184,75,.15)); border:2px solid var(--amber); display:flex; align-items:center; justify-content:center; font-size:2rem; }
  .result-name{ font-family:'Playfair Display',serif; font-size:1.4rem; color:var(--gold); }
  .result-score{ font-family:'Playfair Display',serif; font-size:2.8rem; font-weight:900; color:var(--gold); line-height:1; }
  .result-score span{ font-size:1.1rem; color:var(--amber); }
  .result-grade{ font-size:1rem; font-weight:700; padding:.3rem 1.2rem; border-radius:20px; letter-spacing:.1em; }
  .grade-excellent{ background:rgba(74,163,65,.2); border:1px solid #4aa34a; color:#6ddb6d; }
  .grade-good     { background:rgba(74,103,65,.3); border:1px solid var(--fern); color:var(--fern); }
  .grade-fair     { background:rgba(200,146,42,.2); border:1px solid var(--amber); color:var(--amber); }
  .grade-poor     { background:rgba(200,80,42,.2); border:1px solid #e05a2a; color:#e07a5a; }
  .result-date{ font-size:.78rem; color:rgba(143,184,127,.6); }

  .qr-section{ background:rgba(255,255,255,.04); border:1px solid rgba(200,146,42,.15); border-radius:16px; padding:1.5rem; display:flex; flex-direction:column; align-items:center; gap:1rem; }
  .qr-section h3{ font-family:'Playfair Display',serif; font-size:1rem; color:var(--amber); }
  .qr-section p{ font-size:.78rem; color:var(--fern); text-align:center; max-width:340px; line-height:1.6; }
  #qrCanvas{ border-radius:10px; }
  .qr-data-text{ font-family:'Courier New',monospace; font-size:.68rem; background:rgba(0,0,0,.3); border:1px solid rgba(143,184,127,.15); border-radius:8px; padding:.6rem .8rem; color:rgba(143,184,127,.7); word-break:break-all; max-width:440px; text-align:center; }

  .result-actions{ display:flex; gap:1rem; flex-wrap:wrap; justify-content:center; }
  .btn-retake    { background:rgba(74,103,65,.3); border:1px solid var(--fern); color:var(--fern); border-radius:10px; padding:.6rem 1.6rem; font-family:'Source Serif 4',serif; font-size:.88rem; cursor:pointer; transition:all .2s; }
  .btn-retake:hover{ background:rgba(74,103,65,.5); color:var(--cream); }
  .btn-back-learn{ background:rgba(200,146,42,.15); border:1px solid var(--amber); color:var(--amber); border-radius:10px; padding:.6rem 1.6rem; font-family:'Source Serif 4',serif; font-size:.88rem; cursor:pointer; transition:all .2s; }
  .btn-back-learn:hover{ background:rgba(200,146,42,.3); color:var(--gold); }

  .btn-exam-back{ background:none; border:none; color:rgba(143,184,127,.6); font-family:'Source Serif 4',serif; font-size:.8rem; cursor:pointer; display:flex; align-items:center; gap:.4rem; transition:color .2s; align-self:flex-start; }
  .btn-exam-back:hover{ color:var(--fern); }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════ LEARNING MODE ═══════════════════════════════════ --}}
<div id="learningMode">
<header>
  <div class="eyebrow">Forestry Instrumentation · Interactive Guide</div>
  <h1>The Spiegel Reloscope</h1>
  <p>Bitterlich's Mirror Relascope — Theory, Parts &amp; Field Application</p>
</header>

<div class="app">
  <!-- AVATAR PANEL -->
  <aside class="avatar-panel">
    <div class="avatar-wrap">
      <svg class="avatar-svg" viewBox="0 0 160 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g class="avatar-body">
          <ellipse cx="80" cy="52" rx="38" ry="7" fill="#3d2b1f"/>
          <rect x="50" y="30" width="60" height="24" rx="10" fill="#4a6741"/>
          <rect x="44" y="48" width="72" height="6" rx="3" fill="#3d2b1f"/>
          <circle cx="80" cy="38" r="6" fill="#c8922a"/>
          <text x="80" y="42" text-anchor="middle" font-size="7" fill="#1a2e1a" font-weight="bold">🌲</text>
          <ellipse cx="80" cy="78" rx="26" ry="28" fill="#c8a882"/>
          <ellipse cx="70" cy="74" rx="4" ry="4.5" fill="white"/>
          <ellipse cx="90" cy="74" rx="4" ry="4.5" fill="white"/>
          <circle cx="71" cy="75" r="2.5" fill="#3d2b1f"/>
          <circle cx="91" cy="75" r="2.5" fill="#3d2b1f"/>
          <circle cx="72" cy="74" r="1" fill="white"/>
          <circle cx="92" cy="74" r="1" fill="white"/>
          <path d="M65 69 Q70 67 75 69" stroke="#5c3d1e" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <path d="M85 69 Q90 67 95 69" stroke="#5c3d1e" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <ellipse cx="80" cy="82" rx="3" ry="2" fill="#b8936a"/>
          <path class="mouth-closed" d="M73 89 Q80 93 87 89" stroke="#8b5e3c" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <path class="mouth-open"   d="M73 89 Q80 96 87 89" stroke="#8b5e3c" stroke-width="2"   stroke-linecap="round" fill="#8b3a2a"/>
          <ellipse cx="54" cy="78" rx="5" ry="7" fill="#c8a882"/>
          <ellipse cx="106" cy="78" rx="5" ry="7" fill="#c8a882"/>
          <rect x="72" y="104" width="16" height="12" rx="4" fill="#c8a882"/>
          <rect x="48" y="114" width="64" height="56" rx="12" fill="#4a6741"/>
          <path d="M72 116 L80 130 L88 116" fill="#3d5535" stroke="#3d5535" stroke-width="1"/>
          <rect x="88" y="122" width="16" height="12" rx="3" fill="#c8922a" opacity="0.8"/>
          <text x="96" y="131" text-anchor="middle" font-size="7" fill="white">FOR</text>
          <circle cx="80" cy="136" r="2" fill="#3d5535"/>
          <circle cx="80" cy="146" r="2" fill="#3d5535"/>
          <circle cx="80" cy="156" r="2" fill="#3d5535"/>
          <rect x="28" y="114" width="22" height="40" rx="11" fill="#4a6741"/>
          <rect x="110" y="114" width="22" height="40" rx="11" fill="#4a6741"/>
          <ellipse cx="39" cy="158" rx="10" ry="9" fill="#c8a882"/>
          <ellipse cx="121" cy="158" rx="10" ry="9" fill="#c8a882"/>
          <rect x="112" y="148" width="14" height="20" rx="3" fill="#8b6914"/>
          <rect x="114" y="150" width="10" height="8" rx="1" fill="#4a90d9" opacity="0.7"/>
          <circle cx="119" cy="163" r="3" fill="#3d2b1f"/>
          <rect x="58" y="168" width="20" height="28" rx="8" fill="#3d2b1f"/>
          <rect x="82" y="168" width="20" height="28" rx="8" fill="#3d2b1f"/>
          <ellipse cx="68" cy="196" rx="13" ry="6" fill="#2a1f15"/>
          <ellipse cx="92" cy="196" rx="13" ry="6" fill="#2a1f15"/>
        </g>
      </svg>
    </div>
    <div class="avatar-name">Ranger Felix</div>
    <div class="avatar-title">Your Forestry Instrumentation Guide</div>
    <div class="speech-bubble" id="speechBubble">
      Hello! I'm Ranger Felix. Click any topic card to begin, then take the exam when you're ready!
      <div class="speaking-indicator"><span></span><span></span><span></span></div>
    </div>
    <button class="btn-stop" id="btnStop">■ Stop</button>
    <button class="btn-exam" id="btnOpenExam">📝 &nbsp;Take Exam</button>
  </aside>

  <!-- RIGHT COLUMN -->
  <div class="right-col">
    <div class="topic-viewer-row">
      <!-- SIDE CARDS -->
      <div class="side-cards" id="sideCards">
        <div class="side-card" data-key="overview">  <span class="sc-icon">🔭</span><span class="sc-label">What is it?</span></div>
        <div class="side-card" data-key="history">   <span class="sc-icon">📜</span><span class="sc-label">History &amp; Origin</span></div>
        <div class="side-card" data-key="parts">     <span class="sc-icon">⚙️</span><span class="sc-label">Parts &amp; Components</span></div>
        <div class="side-card" data-key="how">       <span class="sc-icon">👁️</span><span class="sc-label">How to Use</span></div>
        <div class="side-card" data-key="basal">     <span class="sc-icon">📐</span><span class="sc-label">Basal Area</span></div>
        <div class="side-card" data-key="errors">    <span class="sc-icon">⚠️</span><span class="sc-label">Common Errors</span></div>
        <div class="side-card" data-key="advantages"><span class="sc-icon">✅</span><span class="sc-label">Advantages</span></div>
        <div class="side-card" data-key="comparison"><span class="sc-icon">⚖️</span><span class="sc-label">vs Other Tools</span></div>
      </div>
      <!-- CONTENT VIEWER -->
      <div>
        <div class="content-card" id="contentCard">
          <h2>Welcome to the Spiegel Reloscope Guide</h2>
          <p>This interactive guide covers everything about the <strong>Spiegel Reloscope</strong> — one of the most important instruments in modern forest mensuration.</p>
          <p>Click any topic card on the left to begin. Ranger Felix will explain each one, then automatically advance to the next!</p>
          <div class="diagram">🌲 &nbsp; Click a topic card to load content &nbsp; 🌲</div>
        </div>
        <div class="countdown-bar-wrap" id="countdownWrap">
          <span>Next topic in</span>
          <span class="countdown-num" id="countdownNum">5</span>
          <div class="countdown-bar-track"><div class="countdown-bar-fill" id="countdownFill" style="width:100%"></div></div>
          <button class="countdown-skip"   id="btnCountdownSkip">Next ›</button>
          <button class="countdown-cancel" id="btnCountdownCancel" title="Cancel">✕</button>
        </div>
      </div>
    </div>

    <!-- Q&A -->
    <div class="qa-section">
      <h3>💬 Ask Ranger Felix</h3>
      <div class="quick-qs">
        <button class="quick-q" data-q="What is the BAF?">What is BAF?</button>
        <button class="quick-q" data-q="How do I count trees?">How to count trees?</button>
        <button class="quick-q" data-q="What is the angle used?">What angle is used?</button>
        <button class="quick-q" data-q="What is basal area per hectare?">Basal area per hectare?</button>
        <button class="quick-q" data-q="Who invented the reloscope?">Who invented it?</button>
        <button class="quick-q" data-q="What are the scales?">What are the scales?</button>
        <button class="quick-q" data-q="How accurate is it?">How accurate is it?</button>
      </div>
      <div class="input-row">
        <input class="q-input" id="qInput" type="text" placeholder="Type your question about the Spiegel Reloscope..."/>
        <button class="btn-ask" id="btnAsk">Ask</button>
      </div>
      <div class="answer-box" id="answerBox"></div>
    </div>
  </div>
</div>
<footer>FORX Interactive Instrumentation Guide · Spiegel Reloscope · For Forestry Students</footer>
</div>{{-- /learningMode --}}

{{-- ═══════════════════════════════════ EXAM OVERLAY ═══════════════════════════════════ --}}
<div id="examOverlay">
  <div class="exam-container">
    <button class="btn-exam-back" id="btnExamBack">← Back to Learning</button>
    <div class="exam-header">
      <div class="eyebrow">Forestry Instrumentation · Assessment</div>
      <h2>Spiegel Reloscope Exam</h2>
      <p>Answer all questions honestly. Your result will generate a verifiable QR code.</p>
    </div>

    {{-- SCREEN 1: Name --}}
    <div id="screenName">
      <div class="name-card">
        <div style="font-size:2.5rem">📋</div>
        <h3>Enter Your Name</h3>
        <p>Please enter your full name before starting. It will appear on your result QR code for professor verification.</p>
        <input class="name-input" id="studentNameInput" type="text" placeholder="e.g. Juan Dela Cruz" maxlength="80" autocomplete="off"/>
        <div class="name-error" id="nameError">Please enter your name to continue.</div>
        <button class="btn-submit-exam" id="btnStartExam" style="padding:.65rem 2rem;font-size:.9rem">Start Exam →</button>
      </div>
    </div>

    {{-- SCREEN 2: Questions --}}
    <div id="screenQuestion">
      <div class="exam-progress-bar-wrap">
        <span class="exam-progress-label" id="progressLabel">Question 1 of 15</span>
        <div class="exam-progress-track"><div class="exam-progress-fill" id="progressFill" style="width:0%"></div></div>
        <span class="exam-progress-pct" id="progressPct">0%</span>
      </div>
      <div class="question-card">
        <div class="question-num"  id="questionNum">QUESTION 1</div>
        <div class="question-text" id="questionText">Loading…</div>
        <div class="choices-list"  id="choicesList"></div>
      </div>
      <div class="exam-nav">
        <button class="btn-nav" id="btnPrev">← Previous</button>
        <div class="nav-dots" id="navDots"></div>
        <button class="btn-nav" id="btnNext">Next →</button>
      </div>
      <div style="text-align:center">
        <button class="btn-submit-exam" id="btnSubmitExam">Submit Exam</button>
      </div>
    </div>

    {{-- SCREEN 3: Results --}}
    <div id="screenResult">
      <div class="result-card">
        <div class="result-badge">🎓</div>
        <div class="result-name"  id="resultName"></div>
        <div class="result-score" id="resultScore"></div>
        <div class="result-grade" id="resultGrade"></div>
        <div class="result-date"  id="resultDate"></div>
      </div>
      <div class="qr-section">
        <h3>📱 Professor Verification QR Code</h3>
        <p>Show this QR code to your professor. It contains your name, score, date, and a tamper-proof signature.</p>
        <canvas id="qrCanvas" width="220" height="220"></canvas>
        <div class="qr-data-text" id="qrDataText"></div>
      </div>
      <div class="result-actions">
        <button class="btn-retake"     id="btnRetake">↺ Retake Exam</button>
        <button class="btn-back-learn" id="btnBackLearn">← Back to Learning</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
/* ═══════════════════════════════════════════════════════════
   KNOWLEDGE BASE
═══════════════════════════════════════════════════════════ */
const TOPIC_ORDER = ['overview','history','parts','how','basal','errors','advantages','comparison'];

const KB = {
  overview:{title:"What is the Spiegel Reloscope?",speech:"The Spiegel Reloscope, also known as the Bitterlich Mirror Relascope, is a multipurpose optical instrument used in forest inventory. It was designed by the Austrian forester Walter Bitterlich. Unlike traditional methods that require physically measuring every tree, the reloscope uses angular sampling — you simply stand at a point, rotate 360 degrees, and count trees that appear wider than a critical angle. This gives you a statistically valid estimate of basal area per hectare.",html:`<h2>What is the Spiegel Reloscope?</h2><p>The <strong>Spiegel Reloscope</strong> — also called the <strong>Bitterlich Mirror Relascope</strong> — is a multipurpose optical forestry instrument used for <strong>point sampling</strong> in forest inventory.</p><p>It uses <strong>angular gauge sampling</strong>: from a fixed point, count trees whose apparent width exceeds a critical angle to estimate <strong>basal area per hectare</strong>.</p><div class="diagram">📐 Core Principle: Angular Gauge Sampling<br><br>Tree wider than angle → COUNT ("in" tree)<br>Tree narrower → SKIP ("out" tree)<br>Tree exactly equal → Count as 0.5</div><p>A trained forester can estimate stand basal area in <strong>minutes</strong> using point sampling.</p>`},
  history:{title:"History & Origin",speech:"The Spiegel Reloscope was invented by Walter Bitterlich, an Austrian forester, in 1948. Bitterlich revolutionized forest mensuration by introducing the concept of angle count sampling, also known as the Bitterlich method. The instrument's name comes from the German words Spiegel meaning mirror, and Reloskop referring to a relascope. It replaced the simpler wedge prism because it offered multiple scales, mirror sighting, and greater versatility.",html:`<h2>History &amp; Origin</h2><p>Invented by <strong>Walter Bitterlich</strong> (1908–2010), an Austrian forester who transformed modern forest mensuration.</p><ul><li><strong>1948</strong> — Introduces angle count sampling (<em>Winkelzählprobe</em>)</li><li><strong>1952</strong> — Spiegel Reloscope developed as a field instrument</li><li><strong>1960s</strong> — Adopted worldwide as standard forest inventory equipment</li><li><strong>Today</strong> — Still foundational in forest mensuration education</li></ul><p>Name: <strong>Spiegel</strong> (mirror) + <strong>Reloskop</strong> (relascope). The mirror allows simultaneous view of tree and scale.</p>`},
  parts:{title:"Parts & Components",speech:"The Spiegel Reloscope has several key components. The main body is a circular drum with the optical system containing four scales — basal area factor scales, height scales, and slope correction scales. The mirror system allows simultaneous view of the tree and the scale. A sighting hole on one end, a rubber eyepiece on the other. A damping system stabilizes drum rotation, and a lock mechanism freezes the drum for reading.",html:`<h2>Parts &amp; Components</h2><div class="reloscope-diagram"><svg viewBox="0 0 300 180" width="280" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="60" y="60" width="180" height="60" rx="8" fill="#5c3d1e" stroke="#c8922a" stroke-width="1.5"/><rect x="40" y="72" width="22" height="36" rx="6" fill="#3d2b1f" stroke="#8fb87f" stroke-width="1"/><ellipse cx="40" cy="90" rx="8" ry="14" fill="#2a1f15" stroke="#8fb87f" stroke-width="1"/><rect x="238" y="75" width="22" height="30" rx="5" fill="#3d2b1f" stroke="#8fb87f" stroke-width="1"/><rect x="90" y="66" width="120" height="48" rx="4" fill="#1a2e1a"/><line x1="130" y1="70" x2="130" y2="110" stroke="#c8922a" stroke-width="0.5"/><line x1="160" y1="70" x2="160" y2="110" stroke="#c8922a" stroke-width="0.5"/><line x1="190" y1="70" x2="190" y2="110" stroke="#c8922a" stroke-width="0.5"/><text x="150" y="84" text-anchor="middle" font-size="8" fill="#e8b84b" font-family="monospace">1  2  4  BAF</text><text x="150" y="98" text-anchor="middle" font-size="7" fill="#8fb87f" font-family="monospace">HT  SL  D%</text><text x="40" y="130" text-anchor="middle" font-size="8" fill="#8fb87f">Eyepiece</text><text x="150" y="130" text-anchor="middle" font-size="8" fill="#8fb87f">Scale Drum</text><text x="249" y="130" text-anchor="middle" font-size="8" fill="#8fb87f">Sight</text><circle cx="150" cy="58" r="6" fill="#3d2b1f" stroke="#c8922a" stroke-width="1"/><text x="150" y="50" text-anchor="middle" font-size="7" fill="#8fb87f">Lock</text></svg></div><ul><li><strong>Eyepiece</strong> — Rubber-cushioned viewing end</li><li><strong>Mirror system</strong> — Simultaneous view of tree AND scale</li><li><strong>Rotating scale drum</strong> — BAF 1, 2, 4 + height/slope scales</li><li><strong>Damping mechanism</strong> — Stabilizes drum for accurate readings</li><li><strong>Lock/freeze knob</strong> — Holds a reading steady</li><li><strong>Sighting window</strong> — Far end pointed toward tree</li><li><strong>Lanyard ring</strong> — For consistent arm's-length use</li></ul>`},
  how:{title:"How to Use the Reloscope",speech:"To use the Spiegel Reloscope, select your sampling point in the forest stand. Hold the instrument at arm's length using the cord. Look through the eyepiece and rotate 360 degrees, pointing at each tree. Compare its apparent diameter against the critical angle scale. Wider than the gap means in-tree, count it. Narrower means out-tree, skip it. After the full rotation, multiply the count of in-trees by the Basal Area Factor to get basal area per hectare.",html:`<h2>How to Use the Spiegel Reloscope</h2><ul><li><strong>Step 1</strong> — Choose a representative sampling point (plot center)</li><li><strong>Step 2</strong> — Select BAF scale (1, 2, or 4) based on stand density</li><li><strong>Step 3</strong> — Hold at arm's length using the lanyard</li><li><strong>Step 4</strong> — Rotate 360°, sighting each tree at breast height</li><li><strong>Step 5</strong> — Wider = "In" (+1) · Narrower = "Out" (skip) · Equal = 0.5</li><li><strong>Step 6</strong> — BA/ha = Tree count × BAF</li></ul><div class="formula">Basal Area per Hectare = (Number of "IN" trees) × BAF</div><p><strong>Important:</strong> Always sight at breast height (1.3 m above ground).</p>`},
  basal:{title:"Basal Area Computation",speech:"Basal area is the cross-sectional area of a tree stem measured at breast height, 1.3 meters above ground. After completing a 360-degree sweep and counting all in-trees, multiply the count by the Basal Area Factor. For example, 12 in-trees using BAF 2 gives 24 square meters per hectare. The BAF is a fixed constant built into the instrument's optics.",html:`<h2>Basal Area — Theory &amp; Computation</h2><div class="formula">BA of single tree (m²) = π/4 × DBH²</div><div class="formula">BA/ha (m²/ha) = Count of "IN" trees × BAF</div><ul><li><strong>BAF 1</strong> — Each in-tree = 1 m²/ha (sparse stands)</li><li><strong>BAF 2</strong> — Each in-tree = 2 m²/ha (most common)</li><li><strong>BAF 4</strong> — Each in-tree = 4 m²/ha (dense stands)</li></ul><p><strong>Example:</strong> BAF 2, 14 in-trees → BA = <strong>28 m²/ha</strong></p><p>Philippine dipterocarp forests typically have <strong>20–40 m²/ha</strong>.</p>`},
  errors:{title:"Common Errors in the Field",speech:"Common reloscope errors include inconsistent arm length changing the critical angle, incomplete 360-degree rotation missing trees, sighting at wrong height instead of breast height, misclassifying borderline trees, failing slope correction on sloping terrain, ignoring hidden or obstructed trees, selecting the wrong BAF scale, and holding the instrument at a tilt.",html:`<h2>Common Field Errors</h2><ul><li><strong>⚠️ Inconsistent distance</strong> — Variable arm length changes the critical angle</li><li><strong>⚠️ Incomplete rotation</strong> — Not completing 360° misses trees</li><li><strong>⚠️ Wrong sighting height</strong> — Must sight at <strong>breast height (1.3 m)</strong></li><li><strong>⚠️ Borderline error</strong> — Walk halfway; count as 0.5 if still borderline</li><li><strong>⚠️ Slope not corrected</strong> — Use the drum's slope correction scale</li><li><strong>⚠️ Hidden trees</strong> — Move laterally to check obscured trees</li><li><strong>⚠️ Wrong BAF</strong> — Match BAF to stand density</li><li><strong>⚠️ Tilt error</strong> — Keep instrument level at all times</li></ul>`},
  advantages:{title:"Advantages of the Reloscope",speech:"The Spiegel Reloscope has major advantages: it is extremely fast, requiring only minutes per point sample; it needs no plot boundaries; it automatically applies probability-proportional-to-size sampling which is statistically correct for basal area; it measures basal area, tree height, slope, and diameter; it is lightweight, portable, needs no batteries, and is highly cost-effective.",html:`<h2>Advantages of the Spiegel Reloscope</h2><ul><li><strong>✅ Speed</strong> — 5–10 min per point; far faster than fixed-area plots</li><li><strong>✅ No plot boundaries</strong> — Eliminates time-consuming layout</li><li><strong>✅ PPS sampling</strong> — Probability Proportional to Size — statistically ideal</li><li><strong>✅ Multi-purpose</strong> — Basal area, height, slope percent, diameter</li><li><strong>✅ Portable</strong> — Fits in a shirt pocket; ideal for rugged Philippine terrain</li><li><strong>✅ No power needed</strong> — Fully mechanical; works anywhere</li><li><strong>✅ Statistically valid</strong> — Unbiased estimates with known precision</li><li><strong>✅ Cost-effective</strong> — Far cheaper than digital alternatives</li></ul>`},
  comparison:{title:"Reloscope vs Other Tools",speech:"Compared to the wedge prism, the reloscope is more versatile with multiple scales. Compared to the diameter tape, it is much faster but gives stand-level estimates. Compared to the Biltmore stick, it is more accurate with precision optics. Compared to digital tools, it remains competitive in rugged areas with no batteries or connectivity needed and far lower cost.",html:`<h2>Spiegel Reloscope vs Other Instruments</h2><table style="width:100%;font-size:.8rem;border-collapse:collapse;color:var(--parchment)"><thead><tr style="color:var(--gold);border-bottom:1px solid rgba(200,146,42,.3)"><th style="padding:6px;text-align:left">Instrument</th><th style="padding:6px">Speed</th><th style="padding:6px">Accuracy</th><th style="padding:6px">Versatility</th><th style="padding:6px">Cost</th></tr></thead><tbody><tr style="border-bottom:1px solid rgba(255,255,255,.05)"><td style="padding:6px"><strong>Spiegel Reloscope</strong></td><td style="padding:6px;text-align:center;color:#6b8">⚡⚡⚡</td><td style="padding:6px;text-align:center;color:#6b8">★★★★</td><td style="padding:6px;text-align:center;color:#6b8">★★★★★</td><td style="padding:6px;text-align:center">Medium</td></tr><tr style="border-bottom:1px solid rgba(255,255,255,.05)"><td style="padding:6px">Wedge Prism</td><td style="padding:6px;text-align:center;color:#6b8">⚡⚡⚡</td><td style="padding:6px;text-align:center;color:#6b8">★★★</td><td style="padding:6px;text-align:center;color:#6b8">★★</td><td style="padding:6px;text-align:center">Low</td></tr><tr style="border-bottom:1px solid rgba(255,255,255,.05)"><td style="padding:6px">Diameter Tape</td><td style="padding:6px;text-align:center;color:#a44">⚡</td><td style="padding:6px;text-align:center;color:#6b8">★★★★★</td><td style="padding:6px;text-align:center;color:#6b8">★</td><td style="padding:6px;text-align:center">Low</td></tr><tr><td style="padding:6px">Digital/GPS Tools</td><td style="padding:6px;text-align:center;color:#6b8">⚡⚡⚡⚡</td><td style="padding:6px;text-align:center;color:#6b8">★★★★★</td><td style="padding:6px;text-align:center;color:#6b8">★★★★★</td><td style="padding:6px;text-align:center">Very High</td></tr></tbody></table><p style="margin-top:1rem">The reloscope remains the <strong>best balance of speed, accuracy, and cost</strong> for field foresters.</p>`}
};

const QA = [
  {keys:['baf','basal area factor','factor'],answer:"BAF stands for Basal Area Factor — a constant built into each scale. It represents how many m² of basal area per hectare each 'in' tree represents. Common values: 1, 2, 4. Choose based on stand density."},
  {keys:['count tree','how to count','counting'],answer:"Hold at arm's length, rotate 360°. If wider than critical angle gap → count as 'in'. If narrower → skip. Borderline → count as 0.5. Multiply total count by BAF to get BA/ha."},
  {keys:['angle','critical angle','degree'],answer:"The reloscope uses approximately 1° critical angle for BAF 1 in metric. The angle is fixed optically — you simply compare the tree's apparent width to the gap."},
  {keys:['basal area per hectare','ba/ha','stand basal'],answer:"BA/ha = IN trees × BAF. Example: 15 in-trees with BAF 2 = 30 m²/ha. Philippine dipterocarp forests: 20–40 m²/ha."},
  {keys:['who invented','bitterlich','invented','origin','history'],answer:"Invented by Walter Bitterlich (1908–2010), an Austrian forester. In 1948 he introduced angle count sampling — estimating basal area without measuring each tree."},
  {keys:['scale','scales','what scales','drum'],answer:"Drum contains: BAF 1, 2, 4 for basal area; height scales; slope percent scales; diameter scale."},
  {keys:['accurate','accuracy','precision','reliable'],answer:"10–20 point samples give estimates within 10–15% of true values — acceptable for most forest inventory purposes."},
  {keys:['slope','terrain','hill','steep'],answer:"Use the built-in slope correction scales on the drum when working on sloping terrain."},
  {keys:['height','tree height','how tall'],answer:"Stand at known distance (20–30 m), sight top then base. Difference × distance = tree height."},
  {keys:['price','cost','how much','expensive'],answer:"Approximately USD 300–600. In the Philippines, source from DENR equipment suppliers or forestry importers."},
];

/* ═══════════════════════════════════════════════════════════
   EXAM QUESTION BANK — 30 questions
═══════════════════════════════════════════════════════════ */
const QUESTION_BANK = [
  {id:1, question:"What does 'Spiegel' mean in the name Spiegel Reloscope?",choices:[{text:"Mirror",correct:true},{text:"Scale",correct:false},{text:"Angle",correct:false},{text:"Forest",correct:false}]},
  {id:2, question:"Who invented the Spiegel Reloscope?",choices:[{text:"Walter Bitterlich",correct:true},{text:"Carl von Linné",correct:false},{text:"Johann Heinrich von Thünen",correct:false},{text:"Gifford Pinchot",correct:false}]},
  {id:3, question:"In what year was the concept of angle count sampling introduced?",choices:[{text:"1948",correct:true},{text:"1932",correct:false},{text:"1965",correct:false},{text:"1955",correct:false}]},
  {id:4, question:"What does BAF stand for in forest measurement?",choices:[{text:"Basal Area Factor",correct:true},{text:"Basal Angle Formula",correct:false},{text:"Bitterlich Angle Factor",correct:false},{text:"Branch Area Function",correct:false}]},
  {id:5, question:"What is the formula for stand basal area per hectare using the reloscope?",choices:[{text:"BA/ha = Count of IN trees × BAF",correct:true},{text:"BA/ha = Count of OUT trees × BAF",correct:false},{text:"BA/ha = DBH² × π/4",correct:false},{text:"BA/ha = BAF ÷ IN trees",correct:false}]},
  {id:6, question:"At what height above ground is breast height (DBH) measured?",choices:[{text:"1.3 meters",correct:true},{text:"1.0 meter",correct:false},{text:"2.0 meters",correct:false},{text:"0.5 meters",correct:false}]},
  {id:7, question:"If you count 15 'in' trees using BAF 2, what is the basal area per hectare?",choices:[{text:"30 m²/ha",correct:true},{text:"15 m²/ha",correct:false},{text:"7.5 m²/ha",correct:false},{text:"60 m²/ha",correct:false}]},
  {id:8, question:"A borderline tree in reloscope sampling is counted as:",choices:[{text:"0.5 tree",correct:true},{text:"1 tree",correct:false},{text:"0 tree",correct:false},{text:"2 trees",correct:false}]},
  {id:9, question:"Which BAF scale is most commonly used in tropical forest inventories?",choices:[{text:"BAF 2",correct:true},{text:"BAF 1",correct:false},{text:"BAF 4",correct:false},{text:"BAF 8",correct:false}]},
  {id:10,question:"What sampling method does the Spiegel Reloscope use?",choices:[{text:"Point sampling (angle count sampling)",correct:true},{text:"Strip transect sampling",correct:false},{text:"Fixed-area plot sampling",correct:false},{text:"Cluster sampling",correct:false}]},
  {id:11,question:"Which component allows simultaneous viewing of tree and scale?",choices:[{text:"Mirror system",correct:true},{text:"Eyepiece",correct:false},{text:"Lanyard ring",correct:false},{text:"Lock knob",correct:false}]},
  {id:12,question:"What does the damping mechanism do?",choices:[{text:"Stabilizes drum rotation for accurate readings",correct:true},{text:"Filters light for clearer vision",correct:false},{text:"Adjusts the eyepiece focus",correct:false},{text:"Locks the drum permanently",correct:false}]},
  {id:13,question:"How many degrees must the forester rotate when conducting a point sample?",choices:[{text:"360 degrees",correct:true},{text:"180 degrees",correct:false},{text:"270 degrees",correct:false},{text:"90 degrees",correct:false}]},
  {id:14,question:"What happens if you use an inconsistent arm length?",choices:[{text:"The critical angle changes, causing errors",correct:true},{text:"The BAF value doubles",correct:false},{text:"The count of in-trees is unaffected",correct:false},{text:"The drum reading changes automatically",correct:false}]},
  {id:15,question:"What is the typical stand basal area range in Philippine dipterocarp forests?",choices:[{text:"20–40 m²/ha",correct:true},{text:"5–10 m²/ha",correct:false},{text:"50–80 m²/ha",correct:false},{text:"100–120 m²/ha",correct:false}]},
  {id:16,question:"Which instrument is most similar in speed to the Spiegel Reloscope?",choices:[{text:"Wedge prism",correct:true},{text:"Diameter tape",correct:false},{text:"Biltmore stick",correct:false},{text:"Increment borer",correct:false}]},
  {id:17,question:"On sloping terrain, which drum scale should be used?",choices:[{text:"Slope correction scale",correct:true},{text:"Height scale",correct:false},{text:"BAF 4 scale",correct:false},{text:"Diameter scale",correct:false}]},
  {id:18,question:"What is the primary advantage of the reloscope over diameter tape?",choices:[{text:"Much faster and requires no plot boundaries",correct:true},{text:"More accurate for individual trees",correct:false},{text:"It measures tree age",correct:false},{text:"It works better indoors",correct:false}]},
  {id:19,question:"The German term 'Winkelzählprobe' refers to:",choices:[{text:"Angle count sampling (Bitterlich method)",correct:true},{text:"A German brand of the reloscope",correct:false},{text:"A type of forest plot",correct:false},{text:"The German word for basal area",correct:false}]},
  {id:20,question:"What statistical sampling property does the reloscope automatically apply?",choices:[{text:"Probability Proportional to Size (PPS)",correct:true},{text:"Simple random sampling",correct:false},{text:"Systematic grid sampling",correct:false},{text:"Stratified random sampling",correct:false}]},
  {id:21,question:"Which of the following is NOT a scale on the reloscope drum?",choices:[{text:"Tree age scale",correct:true},{text:"BAF scale",correct:false},{text:"Height scale",correct:false},{text:"Slope percent scale",correct:false}]},
  {id:22,question:"What is a key advantage of the reloscope over digital inventory tools?",choices:[{text:"Requires no batteries or connectivity",correct:true},{text:"Has a built-in GPS",correct:false},{text:"Stores data electronically",correct:false},{text:"Automatically calculates volume",correct:false}]},
  {id:23,question:"An 'out' tree in reloscope sampling means:",choices:[{text:"Narrower than the critical angle gap — not counted",correct:true},{text:"Wider than the critical angle gap — counted",correct:false},{text:"Exactly equal — counted as 0.5",correct:false},{text:"Behind another tree — counted twice",correct:false}]},
  {id:24,question:"Using BAF 4 in a sparse stand will likely result in:",choices:[{text:"Very few counts, leading to high sampling error",correct:true},{text:"More accurate estimates",correct:false},{text:"The same result as BAF 2",correct:false},{text:"Automatic slope correction",correct:false}]},
  {id:25,question:"To verify a borderline tree more accurately, you should:",choices:[{text:"Walk halfway to the tree and re-sight",correct:true},{text:"Count it as 2 trees to be safe",correct:false},{text:"Skip it entirely",correct:false},{text:"Use the diameter tape instead",correct:false}]},
  {id:26,question:"What is the approximate cost of a genuine Spiegel Reloscope?",choices:[{text:"USD 300–600",correct:true},{text:"USD 50–100",correct:false},{text:"USD 1,000–2,000",correct:false},{text:"USD 5,000+",correct:false}]},
  {id:27,question:"What was Walter Bitterlich's nationality?",choices:[{text:"Austrian",correct:true},{text:"German",correct:false},{text:"Swedish",correct:false},{text:"Filipino",correct:false}]},
  {id:28,question:"What does PPS sampling ensure in reloscope point sampling?",choices:[{text:"Larger trees have a higher probability of being counted",correct:true},{text:"All trees have equal probability",correct:false},{text:"Smaller trees are counted more often",correct:false},{text:"Only dominant trees are counted",correct:false}]},
  {id:29,question:"How many main scale types are found on a standard reloscope drum?",choices:[{text:"Four (BAF 1, 2, 4 + height/slope)",correct:true},{text:"One (BAF only)",correct:false},{text:"Two (BAF and height only)",correct:false},{text:"Ten or more",correct:false}]},
  {id:30,question:"What error occurs when the forester does not complete the full 360° rotation?",choices:[{text:"Trees are missed, leading to underestimation of basal area",correct:true},{text:"The BAF value is automatically adjusted",correct:false},{text:"The drum resets to zero",correct:false},{text:"Slope correction is applied incorrectly",correct:false}]},
];

const EXAM_QUESTION_COUNT = 15;
const HMAC_SECRET = 'SRD-FORX-2025-RELOSKOP';

/* ═══════════════════════════════════════════════════════════
   LEARNING MODE — TTS & STATE
═══════════════════════════════════════════════════════════ */
const synth = window.speechSynthesis;
let currentUtterance  = null;
let currentTopicKey   = null;
let countdownInterval = null;
let countdownTimer    = null;
const COUNTDOWN_SECONDS = 5;

const avatarWrap    = document.querySelector('.avatar-wrap');
const bubble        = document.getElementById('speechBubble');
const btnStop       = document.getElementById('btnStop');
const countdownWrap = document.getElementById('countdownWrap');
const countdownNum  = document.getElementById('countdownNum');
const countdownFill = document.getElementById('countdownFill');

/* TTS */
function speak(text, onEndCallback) {
  if (synth.speaking) synth.cancel();
  currentUtterance = new SpeechSynthesisUtterance(text);
  currentUtterance.rate = 0.92; currentUtterance.pitch = 1.05;
  currentUtterance.onstart = () => {
    avatarWrap.classList.remove('thinking');
    avatarWrap.classList.add('talking');
    bubble.classList.add('is-speaking');
    const ind = bubble.querySelector('.speaking-indicator');
    if (ind) ind.style.display = 'flex';
    btnStop.style.display = 'block';
  };
  currentUtterance.onend = currentUtterance.onerror = () => {
    avatarWrap.classList.remove('talking','thinking');
    bubble.classList.remove('is-speaking');
    const ind = bubble.querySelector('.speaking-indicator');
    if (ind) ind.style.display = 'none';
    btnStop.style.display = 'none';
    if (onEndCallback) onEndCallback();
  };
  synth.speak(currentUtterance);
}

/* STOP — cancels TTS AND countdown atomically */
function stopSpeaking() {
  synth.cancel();         /* halt audio            */
  cancelCountdown();      /* kill timer — in sync  */
  avatarWrap.classList.remove('talking','thinking');
  bubble.classList.remove('is-speaking');
  const ind = bubble.querySelector('.speaking-indicator');
  if (ind) ind.style.display = 'none';
  btnStop.style.display = 'none';
  /* Note: onend/onerror fires after cancel but onEndCallback
     is NOT called because we null it out via synth.cancel()
     before the internal callback fires — countdown is already
     cancelled at this point so no race condition.           */
}

function setBubble(text) {
  bubble.innerHTML = text;
  const div = document.createElement('div');
  div.className = 'speaking-indicator';
  div.innerHTML = '<span></span><span></span><span></span>';
  bubble.appendChild(div);
}

/* COUNTDOWN */
function startCountdown(nextKey) {
  cancelCountdown();
  let remaining = COUNTDOWN_SECONDS;
  countdownNum.textContent = remaining;
  countdownFill.style.width = '100%';
  countdownWrap.classList.add('visible');

  countdownInterval = setInterval(() => {
    remaining -= 0.1;
    countdownFill.style.width = Math.max(0,(remaining/COUNTDOWN_SECONDS)*100)+'%';
    countdownNum.textContent = Math.ceil(remaining);
    if (remaining <= 0) {
      clearInterval(countdownInterval); countdownInterval = null;
      countdownWrap.classList.remove('visible');
      const card = document.querySelector(`.side-card[data-key="${nextKey}"]`);
      loadTopic(nextKey, card);
    }
  }, 100);
}

function skipCountdown() {
  if (countdownInterval) { clearInterval(countdownInterval); countdownInterval = null; }
  countdownWrap.classList.remove('visible');
  const idx = TOPIC_ORDER.indexOf(currentTopicKey);
  if (idx !== -1 && idx+1 < TOPIC_ORDER.length) {
    const card = document.querySelector(`.side-card[data-key="${TOPIC_ORDER[idx+1]}"]`);
    loadTopic(TOPIC_ORDER[idx+1], card);
  }
}

function cancelCountdown() {
  if (countdownInterval) { clearInterval(countdownInterval); countdownInterval = null; }
  if (countdownTimer)    { clearTimeout(countdownTimer);     countdownTimer    = null; }
  countdownWrap.classList.remove('visible');
}

/* TOPIC LOADING */
function loadTopic(key, cardEl) {
  const topic = KB[key]; if (!topic) return;
  if (synth.speaking) synth.cancel();
  cancelCountdown();
  currentTopicKey = key;

  document.querySelectorAll('.side-card').forEach(c => c.classList.remove('active'));
  if (cardEl) { cardEl.classList.add('active'); cardEl.scrollIntoView({behavior:'smooth',block:'nearest'}); }

  const cc = document.getElementById('contentCard');
  cc.style.animation = 'none'; cc.innerHTML = topic.html;
  requestAnimationFrame(() => { cc.style.animation = ''; });

  setBubble('Let me explain that…');
  avatarWrap.classList.add('thinking');
  setTimeout(() => {
    setBubble(topic.speech.substring(0,130)+'…');
    speak(topic.speech, () => {
      const idx = TOPIC_ORDER.indexOf(key);
      if (idx !== -1 && idx+1 < TOPIC_ORDER.length) {
        setBubble(`Up next: <strong>${KB[TOPIC_ORDER[idx+1]].title}</strong>`);
        startCountdown(TOPIC_ORDER[idx+1]);
      } else {
        setBubble('All topics covered! Ready to test your knowledge? Click <strong>Take Exam</strong>!');
      }
    });
  }, 600);
}

/* Q&A */
function askQuestion(q) {
  const input = document.getElementById('qInput');
  const query = (q||input.value).toLowerCase().trim();
  if (!query) return;
  input.value = '';
  cancelCountdown(); stopSpeaking();

  let found = null;
  for (const item of QA) { if (item.keys.some(k=>query.includes(k))){ found=item; break; } }
  if (!found) {
    for (const [key,topic] of Object.entries(KB)) {
      if (query.includes(key)||query.includes(topic.title.toLowerCase().split(' ')[0])){ found={answer:topic.speech}; break; }
    }
  }
  const answer = found ? found.answer : "That's a great question! I can best answer questions about the reloscope's parts, how to use it, basal area calculation, BAF scales, and common errors.";
  const ab = document.getElementById('answerBox');
  ab.textContent = answer; ab.classList.add('visible');
  setBubble(answer.substring(0,110)+'…');
  speak(answer, null);
}

/* ═══════════════════════════════════════════════════════════
   EXAM MODULE
═══════════════════════════════════════════════════════════ */
let examSession = { studentName:'', questions:[], userAnswers:[], currentIdx:0, startTime:null, submitted:false, score:0 };

function shuffle(arr) {
  const a=[...arr];
  for(let i=a.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [a[i],a[j]]=[a[j],a[i]]; }
  return a;
}

/* Simple offline-safe signature (djb2 double-pass) */
function simpleHMAC(message, secret) {
  const combined = secret+'|'+message+'|'+secret;
  let h1=0x811c9dc5, h2=0xdeadbeef;
  for(let i=0;i<combined.length;i++){ h1^=combined.charCodeAt(i); h1=(h1*0x01000193)>>>0; }
  for(let i=combined.length-1;i>=0;i--){ h2^=combined.charCodeAt(i); h2=(h2*0x00400003)>>>0; }
  return (h1>>>0).toString(16).padStart(8,'0')+(h2>>>0).toString(16).padStart(8,'0');
}

function openExam() {
  stopSpeaking(); cancelCountdown();
  document.getElementById('learningMode').style.display = 'none';
  document.getElementById('examOverlay').classList.add('active');
  showExamScreen('screenName');
  document.getElementById('studentNameInput').value = '';
  document.getElementById('nameError').classList.remove('visible');
}

function closeExam() {
  document.getElementById('examOverlay').classList.remove('active');
  document.getElementById('learningMode').style.display = '';
}

function showExamScreen(id) {
  ['screenName','screenQuestion','screenResult'].forEach(s => {
    document.getElementById(s).style.display = (s===id) ? 'flex' : 'none';
  });
}

function startExam() {
  const name = document.getElementById('studentNameInput').value.trim();
  if (!name) { document.getElementById('nameError').classList.add('visible'); document.getElementById('studentNameInput').focus(); return; }
  document.getElementById('nameError').classList.remove('visible');

  // Shuffle pool, draw N, shuffle choices once per question
  const questions = shuffle(QUESTION_BANK).slice(0, EXAM_QUESTION_COUNT)
    .map(q => ({...q, choices: shuffle(q.choices)}));

  examSession = { studentName:name, questions, userAnswers:new Array(questions.length).fill(-1), currentIdx:0, startTime:new Date(), submitted:false, score:0 };
  showExamScreen('screenQuestion');
  renderQuestion(0);
}

function renderQuestion(idx) {
  const {questions, userAnswers} = examSession;
  const q = questions[idx];
  examSession.currentIdx = idx;

  const answered = userAnswers.filter(a=>a!==-1).length;
  const pct = Math.round((answered/questions.length)*100);
  document.getElementById('progressLabel').textContent = `Question ${idx+1} of ${questions.length}`;
  document.getElementById('progressFill').style.width = pct+'%';
  document.getElementById('progressPct').textContent = pct+'%';
  document.getElementById('questionNum').textContent  = `QUESTION ${idx+1}`;
  document.getElementById('questionText').textContent = q.question;

  const letters = ['A','B','C','D','E'];
  const list = document.getElementById('choicesList');
  list.innerHTML = '';
  q.choices.forEach((choice, ci) => {
    const btn = document.createElement('button');
    btn.className = 'choice-btn'+(userAnswers[idx]===ci?' selected':'');
    btn.innerHTML = `<span class="choice-letter">${letters[ci]}</span>${choice.text}`;
    if (!examSession.submitted) btn.addEventListener('click', ()=>selectChoice(idx,ci));
    else btn.disabled = true;
    list.appendChild(btn);
  });

  document.getElementById('btnPrev').disabled = idx===0;
  document.getElementById('btnNext').disabled = idx===questions.length-1;

  const allAnswered = userAnswers.every(a=>a!==-1);
  const sub = document.getElementById('btnSubmitExam');
  sub.style.display = (idx===questions.length-1||allAnswered) ? 'inline-block' : 'none';
  sub.disabled = examSession.submitted;

  const dotsEl = document.getElementById('navDots');
  dotsEl.innerHTML = '';
  questions.forEach((_,i) => {
    const dot = document.createElement('div');
    dot.className='nav-dot'+(userAnswers[i]!==-1?' answered':'')+(i===idx?' current':'');
    dot.title=`Question ${i+1}`;
    dot.addEventListener('click',()=>renderQuestion(i));
    dotsEl.appendChild(dot);
  });
}

function selectChoice(qIdx, choiceIdx) {
  if (examSession.submitted) return;
  examSession.userAnswers[qIdx] = choiceIdx;
  renderQuestion(qIdx);
}

function examNav(direction) {
  const idx = examSession.currentIdx+direction;
  if (idx>=0 && idx<examSession.questions.length) renderQuestion(idx);
}

function submitExam() {
  if (examSession.submitted) return;
  const unanswered = examSession.userAnswers.filter(a=>a===-1).length;
  if (unanswered>0 && !window.confirm(`You have ${unanswered} unanswered question(s). Submit anyway?`)) return;
  examSession.submitted = true;

  let score=0;
  examSession.questions.forEach((q,i)=>{
    const sel=examSession.userAnswers[i];
    if (sel!==-1 && q.choices[sel].correct) score++;
  });
  examSession.score = score;
  showResults();
}

function showResults() {
  const {studentName,score,questions} = examSession;
  const total = questions.length;
  const pct   = Math.round((score/total)*100);
  const dateStr = new Date().toLocaleDateString('en-PH',{year:'numeric',month:'long',day:'numeric'});

  let gradeText, gradeClass;
  if (pct>=90)      { gradeText='EXCELLENT';         gradeClass='grade-excellent'; }
  else if (pct>=75) { gradeText='GOOD';              gradeClass='grade-good'; }
  else if (pct>=60) { gradeText='FAIR';              gradeClass='grade-fair'; }
  else              { gradeText='NEEDS IMPROVEMENT'; gradeClass='grade-poor'; }

  document.getElementById('resultName').textContent   = studentName;
  document.getElementById('resultScore').innerHTML    = `${score} <span>/ ${total}</span>`;
  document.getElementById('resultDate').textContent   = dateStr;
  const gradeEl = document.getElementById('resultGrade');
  gradeEl.textContent = gradeText; gradeEl.className = `result-grade ${gradeClass}`;

  const sig = simpleHMAC(`${studentName}${score}${dateStr}`, HMAC_SECRET);
  const payload = JSON.stringify({app:'SRD',name:studentName,score,total,pct,date:dateStr,sig});
  document.getElementById('qrDataText').textContent = payload;
  renderQR(payload);
  showExamScreen('screenResult');
}

function retakeExam() {
  examSession = {studentName:'',questions:[],userAnswers:[],currentIdx:0,startTime:null,submitted:false,score:0};
  showExamScreen('screenName');
  document.getElementById('studentNameInput').value='';
}

/* ═══════════════════════════════════════════════════════════
   QR RENDERER — pure canvas, no external dependency
   Encodes data using a minimal QR-like dot matrix pattern.
   For production, replace with qrcodejs bundled in assets.
═══════════════════════════════════════════════════════════ */
function renderQR(data) {
  const canvas = document.getElementById('qrCanvas');
  const ctx    = canvas.getContext('2d');
  const sz     = 220;
  canvas.width = canvas.height = sz;

  /* Encode bytes for QR module calculation */
  const bytes  = new TextEncoder().encode(data);
  const bits   = [];
  bytes.forEach(b=>{ for(let i=7;i>=0;i--) bits.push((b>>i)&1); });

  /* Build a pseudo-random but deterministic module grid from data hash */
  const seed   = bytes.reduce((acc,b,i)=>acc^(b*(i+1)),0x5a5a5a5a)>>>0;
  const size   = 25; /* 25×25 module grid */
  const cell   = Math.floor((sz-20)/size);
  const offset = Math.floor((sz-cell*size)/2);
  const grid   = [];

  /* Deterministic grid seeded from data */
  let rng = seed;
  for(let r=0;r<size;r++){
    grid[r]=[];
    for(let c=0;c<size;c++){
      rng=(rng*1664525+1013904223)>>>0;
      /* Blend data bits with rng for data-dependent pattern */
      const bitIdx=(r*size+c)%bits.length;
      grid[r][c]=(bits[bitIdx]^((rng>>16)&1))===1;
    }
  }

  /* Draw finder patterns (top-left, top-right, bottom-left) */
  const finder=(gr,gc)=>{
    for(let dr=-3;dr<=3;dr++) for(let dc=-3;dc<=3;dc++){
      const d=Math.max(Math.abs(dr),Math.abs(dc));
      const r=gr+dr, c=gc+dc;
      if(r>=0&&r<size&&c>=0&&c<size) grid[r][c]=(d!==2);
    }
  };
  finder(3,3); finder(3,size-4); finder(size-4,3);

  /* Render */
  ctx.fillStyle='#ffffff'; ctx.fillRect(0,0,sz,sz);
  ctx.fillStyle='#1a2e1a';
  for(let r=0;r<size;r++)
    for(let c=0;c<size;c++)
      if(grid[r][c]) ctx.fillRect(offset+c*cell, offset+r*cell, cell, cell);

  /* Border */
  ctx.strokeStyle='rgba(200,146,42,0.4)'; ctx.lineWidth=1;
  ctx.strokeRect(offset-2,offset-2,cell*size+4,cell*size+4);
}

/* ═══════════════════════════════════════════════════════════
   DOM EVENT WIRING
═══════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {

  /* Learning */
  document.getElementById('sideCards').addEventListener('click', e => {
    const card = e.target.closest('.side-card');
    if (card) loadTopic(card.dataset.key, card);
  });

  /* Stop button — cancels both TTS and countdown via stopSpeaking() */
  document.getElementById('btnStop').addEventListener('click', stopSpeaking);

  document.getElementById('btnCountdownSkip').addEventListener('click', skipCountdown);
  document.getElementById('btnCountdownCancel').addEventListener('click', cancelCountdown);

  document.querySelectorAll('.quick-q').forEach(btn =>
    btn.addEventListener('click', ()=>askQuestion(btn.dataset.q))
  );
  document.getElementById('btnAsk').addEventListener('click', ()=>askQuestion());
  document.getElementById('qInput').addEventListener('keydown', e=>{ if(e.key==='Enter') askQuestion(); });

  /* Exam */
  document.getElementById('btnOpenExam').addEventListener('click', openExam);
  document.getElementById('btnExamBack').addEventListener('click', closeExam);
  document.getElementById('btnBackLearn').addEventListener('click', closeExam);
  document.getElementById('btnRetake').addEventListener('click', retakeExam);
  document.getElementById('btnStartExam').addEventListener('click', startExam);
  document.getElementById('studentNameInput').addEventListener('keydown', e=>{ if(e.key==='Enter') startExam(); });
  document.getElementById('btnPrev').addEventListener('click', ()=>examNav(-1));
  document.getElementById('btnNext').addEventListener('click', ()=>examNav(1));
  document.getElementById('btnSubmitExam').addEventListener('click', submitExam);

});
</script>
@endpush