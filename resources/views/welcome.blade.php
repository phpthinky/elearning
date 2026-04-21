<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Spiegel Reloscope — Interactive Forestry Guide</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --forest: #1a2e1a;
    --bark: #3d2b1f;
    --moss: #4a6741;
    --leaf: #6b8f5e;
    --fern: #8fb87f;
    --cream: #f5f0e8;
    --parchment: #ede5d0;
    --amber: #c8922a;
    --gold: #e8b84b;
    --ink: #1c1a16;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    background: var(--forest);
    color: var(--cream);
    font-family: 'Source Serif 4', Georgia, serif;
    min-height: 100vh;
    overflow-x: hidden;
    background-image:
      radial-gradient(ellipse at 20% 50%, rgba(74,103,65,0.3) 0%, transparent 60%),
      radial-gradient(ellipse at 80% 20%, rgba(61,43,31,0.4) 0%, transparent 50%),
      url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%234a6741' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  }

  /* ── HEADER ── */
  header {
    text-align: center;
    padding: 2.5rem 1rem 1rem;
    border-bottom: 1px solid rgba(200,146,42,0.3);
  }
  header .eyebrow {
    font-size: 0.75rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--amber);
    margin-bottom: 0.5rem;
  }
  header h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(1.8rem, 5vw, 3rem);
    font-weight: 900;
    color: var(--gold);
    line-height: 1.1;
    text-shadow: 0 2px 20px rgba(232,184,75,0.3);
  }
  header p {
    font-size: 0.9rem;
    color: var(--fern);
    margin-top: 0.4rem;
    font-style: italic;
  }

  /* ── LAYOUT ── */
  .app {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 0;
    max-width: 1100px;
    margin: 0 auto;
    padding: 1.5rem;
    gap: 1.5rem;
  }

  @media (max-width: 700px) {
    .app { grid-template-columns: 1fr; }
  }

  /* ── AVATAR PANEL ── */
  .avatar-panel {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(200,146,42,0.2);
    border-radius: 16px;
    padding: 1.5rem 1rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    position: sticky;
    top: 1.5rem;
    height: fit-content;
  }

  /* Avatar SVG character */
  .avatar-wrap {
    position: relative;
    width: 160px;
    height: 200px;
  }

  .avatar-svg {
    width: 100%;
    height: 100%;
  }

  /* Idle floating animation */
  .avatar-body {
    animation: float 3s ease-in-out infinite;
    transform-origin: center;
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
  }

  /* Talking animation */
  .talking .mouth-open { display: block; }
  .talking .mouth-closed { display: none; }
  .talking .avatar-body { animation: talk-bob 0.3s ease-in-out infinite alternate; }

  @keyframes talk-bob {
    0% { transform: translateY(0px) rotate(-1deg); }
    100% { transform: translateY(-4px) rotate(1deg); }
  }

  .mouth-open { display: none; }

  /* Thinking animation */
  .thinking .avatar-body { animation: think 0.8s ease-in-out infinite; }
  @keyframes think {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-3px) rotate(-2deg); }
    75% { transform: translateY(-3px) rotate(2deg); }
  }

  .avatar-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--gold);
    font-weight: 700;
  }
  .avatar-title {
    font-size: 0.72rem;
    color: var(--fern);
    text-align: center;
    letter-spacing: 0.05em;
    font-style: italic;
  }

  /* Speech bubble */
  .speech-bubble {
    background: var(--parchment);
    color: var(--ink);
    border-radius: 12px;
    padding: 0.9rem 1rem;
    font-size: 0.82rem;
    line-height: 1.6;
    position: relative;
    width: 100%;
    min-height: 80px;
    border: 1px solid rgba(200,146,42,0.3);
    transition: all 0.3s ease;
  }
  .speech-bubble::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-bottom-color: var(--parchment);
  }

  .speech-bubble .speaking-indicator {
    display: none;
    gap: 3px;
    margin-top: 6px;
  }
  .speech-bubble .speaking-indicator span {
    width: 5px; height: 5px;
    background: var(--amber);
    border-radius: 50%;
    animation: bounce 0.6s ease-in-out infinite;
  }
  .speech-bubble .speaking-indicator span:nth-child(2) { animation-delay: 0.15s; }
  .speech-bubble .speaking-indicator span:nth-child(3) { animation-delay: 0.3s; }
  @keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
  }
  .is-speaking .speaking-indicator { display: flex; }

  /* Stop button */
  .btn-stop {
    display: none;
    background: rgba(200,146,42,0.15);
    border: 1px solid var(--amber);
    color: var(--amber);
    border-radius: 8px;
    padding: 0.4rem 1rem;
    font-size: 0.75rem;
    cursor: pointer;
    letter-spacing: 0.05em;
    transition: all 0.2s;
  }
  .btn-stop:hover { background: rgba(200,146,42,0.3); }
  .is-speaking .btn-stop { display: block; }

  /* ── MAIN CONTENT ── */
  .main-content { display: flex; flex-direction: column; gap: 1.2rem; }

  /* Topic buttons */
  .topics {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 0.6rem;
  }
  .topic-btn {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(143,184,127,0.25);
    color: var(--fern);
    border-radius: 10px;
    padding: 0.7rem 0.8rem;
    font-family: 'Source Serif 4', serif;
    font-size: 0.8rem;
    cursor: pointer;
    text-align: left;
    transition: all 0.25s;
    line-height: 1.3;
  }
  .topic-btn:hover, .topic-btn.active {
    background: rgba(74,103,65,0.4);
    border-color: var(--amber);
    color: var(--cream);
  }
  .topic-btn .icon { font-size: 1.1rem; display: block; margin-bottom: 4px; }

  /* Content display */
  .content-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(200,146,42,0.15);
    border-radius: 16px;
    padding: 1.5rem;
    min-height: 200px;
    animation: fadeIn 0.4s ease;
  }
  @keyframes fadeIn { from { opacity:0; transform: translateY(8px); } to { opacity:1; transform:none; } }

  .content-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--gold);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid rgba(200,146,42,0.2);
  }
  .content-card p { font-size: 0.88rem; line-height: 1.8; color: var(--parchment); margin-bottom: 0.8rem; }
  .content-card ul { padding-left: 1.2rem; }
  .content-card li { font-size: 0.85rem; line-height: 1.8; color: var(--parchment); margin-bottom: 0.3rem; }
  .content-card strong { color: var(--gold); font-weight: 600; }

  /* Parts diagram placeholder */
  .diagram {
    background: rgba(26,46,26,0.6);
    border: 1px dashed rgba(143,184,127,0.3);
    border-radius: 10px;
    padding: 1rem;
    text-align: center;
    margin: 1rem 0;
    font-size: 0.78rem;
    color: var(--fern);
  }

  /* Reloscope SVG diagram */
  .reloscope-diagram {
    display: flex;
    justify-content: center;
    margin: 1rem 0;
  }

  /* Q&A section */
  .qa-section {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(200,146,42,0.15);
    border-radius: 16px;
    padding: 1.2rem;
  }
  .qa-section h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: var(--amber);
    margin-bottom: 0.8rem;
  }

  .quick-qs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
  }
  .quick-q {
    background: rgba(74,103,65,0.2);
    border: 1px solid rgba(143,184,127,0.2);
    color: var(--fern);
    border-radius: 20px;
    padding: 0.35rem 0.8rem;
    font-size: 0.78rem;
    cursor: pointer;
    font-family: 'Source Serif 4', serif;
    transition: all 0.2s;
  }
  .quick-q:hover {
    background: rgba(74,103,65,0.5);
    border-color: var(--amber);
    color: var(--cream);
  }

  .input-row {
    display: flex;
    gap: 0.5rem;
  }
  .q-input {
    flex: 1;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(143,184,127,0.25);
    color: var(--cream);
    border-radius: 10px;
    padding: 0.6rem 1rem;
    font-family: 'Source Serif 4', serif;
    font-size: 0.85rem;
    outline: none;
    transition: border 0.2s;
  }
  .q-input:focus { border-color: var(--amber); }
  .q-input::placeholder { color: rgba(143,184,127,0.5); }

  .btn-ask {
    background: var(--moss);
    border: none;
    color: var(--cream);
    border-radius: 10px;
    padding: 0.6rem 1.2rem;
    font-family: 'Source Serif 4', serif;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-ask:hover { background: var(--leaf); }

  /* Answer box */
  .answer-box {
    display: none;
    margin-top: 1rem;
    background: rgba(26,46,26,0.5);
    border-left: 3px solid var(--amber);
    border-radius: 0 10px 10px 0;
    padding: 1rem 1.2rem;
    font-size: 0.85rem;
    line-height: 1.8;
    color: var(--parchment);
    animation: fadeIn 0.3s ease;
  }
  .answer-box.visible { display: block; }

  /* Formula box */
  .formula {
    background: rgba(200,146,42,0.1);
    border: 1px solid rgba(200,146,42,0.3);
    border-radius: 8px;
    padding: 0.8rem 1rem;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
    color: var(--gold);
    margin: 0.8rem 0;
    text-align: center;
  }

  footer {
    text-align: center;
    padding: 1.5rem;
    font-size: 0.72rem;
    color: rgba(143,184,127,0.4);
    border-top: 1px solid rgba(200,146,42,0.1);
    letter-spacing: 0.05em;
  }
</style>
</head>
<body>

<header>
  <div class="eyebrow">Forestry Instrumentation · Interactive Guide</div>
  <h1>The Spiegel Reloscope</h1>
  <p>Bitterlich's Mirror Relascope — Theory, Parts & Field Application</p>
</header>

<div class="app">

  <!-- AVATAR PANEL -->
  <aside class="avatar-panel">
    <div class="avatar-wrap">
      <svg class="avatar-svg" viewBox="0 0 160 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g class="avatar-body">
          <!-- Forest ranger hat -->
          <ellipse cx="80" cy="52" rx="38" ry="7" fill="#3d2b1f"/>
          <rect x="50" y="30" width="60" height="24" rx="10" fill="#4a6741"/>
          <rect x="44" y="48" width="72" height="6" rx="3" fill="#3d2b1f"/>
          <!-- Hat badge -->
          <circle cx="80" cy="38" r="6" fill="#c8922a"/>
          <text x="80" y="42" text-anchor="middle" font-size="7" fill="#1a2e1a" font-weight="bold">🌲</text>

          <!-- Head -->
          <ellipse cx="80" cy="78" rx="26" ry="28" fill="#c8a882"/>
          <!-- Eyes -->
          <ellipse cx="70" cy="74" rx="4" ry="4.5" fill="white"/>
          <ellipse cx="90" cy="74" rx="4" ry="4.5" fill="white"/>
          <circle cx="71" cy="75" r="2.5" fill="#3d2b1f"/>
          <circle cx="91" cy="75" r="2.5" fill="#3d2b1f"/>
          <circle cx="72" cy="74" r="1" fill="white"/>
          <circle cx="92" cy="74" r="1" fill="white"/>
          <!-- Eyebrows -->
          <path d="M65 69 Q70 67 75 69" stroke="#5c3d1e" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <path d="M85 69 Q90 67 95 69" stroke="#5c3d1e" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <!-- Nose -->
          <ellipse cx="80" cy="82" rx="3" ry="2" fill="#b8936a"/>
          <!-- Mouth closed -->
          <path class="mouth-closed" d="M73 89 Q80 93 87 89" stroke="#8b5e3c" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          <!-- Mouth open (talking) -->
          <path class="mouth-open" d="M73 89 Q80 96 87 89" stroke="#8b5e3c" stroke-width="2" stroke-linecap="round" fill="#8b3a2a"/>
          <!-- Ears -->
          <ellipse cx="54" cy="78" rx="5" ry="7" fill="#c8a882"/>
          <ellipse cx="106" cy="78" rx="5" ry="7" fill="#c8a882"/>

          <!-- Neck -->
          <rect x="72" y="104" width="16" height="12" rx="4" fill="#c8a882"/>

          <!-- Body / uniform -->
          <rect x="48" y="114" width="64" height="56" rx="12" fill="#4a6741"/>
          <!-- Collar -->
          <path d="M72 116 L80 130 L88 116" fill="#3d5535" stroke="#3d5535" stroke-width="1"/>
          <!-- Badge -->
          <rect x="88" y="122" width="16" height="12" rx="3" fill="#c8922a" opacity="0.8"/>
          <text x="96" y="131" text-anchor="middle" font-size="7" fill="white">FOR</text>
          <!-- Buttons -->
          <circle cx="80" cy="136" r="2" fill="#3d5535"/>
          <circle cx="80" cy="146" r="2" fill="#3d5535"/>
          <circle cx="80" cy="156" r="2" fill="#3d5535"/>

          <!-- Arms -->
          <rect x="28" y="114" width="22" height="40" rx="11" fill="#4a6741"/>
          <rect x="110" y="114" width="22" height="40" rx="11" fill="#4a6741"/>
          <!-- Hands -->
          <ellipse cx="39" cy="158" rx="10" ry="9" fill="#c8a882"/>
          <ellipse cx="121" cy="158" rx="10" ry="9" fill="#c8a882"/>

          <!-- Reloscope in hand -->
          <rect x="112" y="148" width="14" height="20" rx="3" fill="#8b6914"/>
          <rect x="114" y="150" width="10" height="8" rx="1" fill="#4a90d9" opacity="0.7"/>
          <circle cx="119" cy="163" r="3" fill="#3d2b1f"/>

          <!-- Legs -->
          <rect x="58" y="168" width="20" height="28" rx="8" fill="#3d2b1f"/>
          <rect x="82" y="168" width="20" height="28" rx="8" fill="#3d2b1f"/>
          <!-- Boots -->
          <ellipse cx="68" cy="196" rx="13" ry="6" fill="#2a1f15"/>
          <ellipse cx="92" cy="196" rx="13" ry="6" fill="#2a1f15"/>
        </g>
      </svg>
    </div>

    <div class="avatar-name">Ranger Felix</div>
    <div class="avatar-title">Your Forestry Instrumentation Guide</div>

    <div class="speech-bubble" id="speechBubble">
      Hello! I'm Ranger Felix. Select a topic or ask me anything about the Spiegel Reloscope!
      <div class="speaking-indicator">
        <span></span><span></span><span></span>
      </div>
    </div>
    <button class="btn-stop" id="btnStop" onclick="stopSpeaking()">■ Stop</button>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <!-- Topic buttons -->
    <div class="topics">
      <button class="topic-btn" onclick="loadTopic('overview')">
        <span class="icon">🔭</span>What is it?
      </button>
      <button class="topic-btn" onclick="loadTopic('history')">
        <span class="icon">📜</span>History & Origin
      </button>
      <button class="topic-btn" onclick="loadTopic('parts')">
        <span class="icon">⚙️</span>Parts & Components
      </button>
      <button class="topic-btn" onclick="loadTopic('how')">
        <span class="icon">👁️</span>How to Use
      </button>
      <button class="topic-btn" onclick="loadTopic('basal')">
        <span class="icon">📐</span>Basal Area
      </button>
      <button class="topic-btn" onclick="loadTopic('errors')">
        <span class="icon">⚠️</span>Common Errors
      </button>
      <button class="topic-btn" onclick="loadTopic('advantages')">
        <span class="icon">✅</span>Advantages
      </button>
      <button class="topic-btn" onclick="loadTopic('comparison')">
        <span class="icon">⚖️</span>vs Other Tools
      </button>
    </div>

    <!-- Content display -->
    <div class="content-card" id="contentCard">
      <h2>Welcome to the Spiegel Reloscope Guide</h2>
      <p>This interactive guide covers everything you need to know about the <strong>Spiegel Reloscope</strong> (also called the Bitterlich Mirror Relascope) — one of the most important instruments in modern forest mensuration.</p>
      <p>Select a topic above to begin learning, or ask Ranger Felix a question below. You can also click any topic and Felix will explain it to you!</p>
      <div class="diagram">
        🌲 &nbsp; Tap a topic to load content &nbsp; 🌲
      </div>
    </div>

    <!-- Q&A section -->
    <div class="qa-section">
      <h3>💬 Ask Ranger Felix</h3>
      <div class="quick-qs">
        <button class="quick-q" onclick="askQuestion('What is the BAF?')">What is BAF?</button>
        <button class="quick-q" onclick="askQuestion('How do I count trees?')">How to count trees?</button>
        <button class="quick-q" onclick="askQuestion('What is the angle used?')">What angle is used?</button>
        <button class="quick-q" onclick="askQuestion('What is basal area per hectare?')">Basal area per hectare?</button>
        <button class="quick-q" onclick="askQuestion('Who invented the reloscope?')">Who invented it?</button>
        <button class="quick-q" onclick="askQuestion('What are the scales?')">What are the scales?</button>
        <button class="quick-q" onclick="askQuestion('How accurate is it?')">How accurate is it?</button>
      </div>
      <div class="input-row">
        <input class="q-input" id="qInput" type="text" placeholder="Type your question about the Spiegel Reloscope..." onkeydown="if(event.key==='Enter') askQuestion()"/>
        <button class="btn-ask" onclick="askQuestion()">Ask</button>
      </div>
      <div class="answer-box" id="answerBox"></div>
    </div>

  </main>
</div>

<footer>
  FORX Interactive Instrumentation Guide · Spiegel Reloscope · For Forestry Students
</footer>

<script>
// ── KNOWLEDGE BASE ──
const KB = {
  overview: {
    title: "What is the Spiegel Reloscope?",
    speech: "The Spiegel Reloscope, also known as the Bitterlich Mirror Relascope, is a multipurpose optical instrument used in forest inventory. It was designed by the Austrian forester Walter Bitterlich. Unlike traditional methods that require physically measuring every tree, the reloscope uses angular sampling — you simply stand at a point, rotate 360 degrees, and count trees that appear wider than a critical angle. This gives you a statistically valid estimate of basal area per hectare without measuring each tree individually.",
    html: `
      <h2>What is the Spiegel Reloscope?</h2>
      <p>The <strong>Spiegel Reloscope</strong> — also called the <strong>Bitterlich Mirror Relascope</strong> — is a multipurpose optical forestry instrument used primarily for <strong>point sampling</strong> in forest inventory.</p>
      <p>It operates on the principle of <strong>angular gauge sampling</strong>: from a fixed point, a tree is counted if its apparent width (as seen through the instrument) exceeds a critical angle. This allows estimation of <strong>basal area per hectare</strong> without measuring every individual tree.</p>
      <div class="diagram">
        📐 Core Principle: Angular Gauge Sampling (Bitterlich Method)
        <br><br>
        If the tree appears <strong>wider</strong> than the angle → COUNT it ("in" tree)<br>
        If the tree appears <strong>narrower</strong> → DO NOT count it ("out" tree)<br>
        If it appears <strong>exactly equal</strong> → Count as 0.5 tree
      </div>
      <p>It is one of the most <strong>efficient tools</strong> in modern forest mensuration — a trained forester can estimate stand basal area in minutes using point sampling with the reloscope.</p>
    `
  },
  history: {
    title: "History & Origin",
    speech: "The Spiegel Reloscope was invented by Walter Bitterlich, an Austrian forester, in 1948. Bitterlich revolutionized forest mensuration by introducing the concept of angle count sampling, also known as the Bitterlich method. The instrument's name comes from the German words 'Spiegel' meaning mirror, and 'Reloskop' referring to a relascope or angle gauge. It replaced the simpler wedge prism and angle gauge tools because it offered multiple scales, mirror sighting, and greater versatility for field measurements.",
    html: `
      <h2>History & Origin</h2>
      <p>The Spiegel Reloscope was invented by <strong>Walter Bitterlich</strong> (1908–2010), an Austrian forester and mathematician who transformed modern forest mensuration.</p>
      <ul>
        <li><strong>1948</strong> — Bitterlich introduces the concept of <em>Winkelzählprobe</em> (angle count sampling)</li>
        <li><strong>1952</strong> — The Spiegel Reloscope is developed as a practical field instrument</li>
        <li><strong>1960s</strong> — Adopted worldwide as standard equipment for forest inventory</li>
        <li><strong>Today</strong> — Still widely used; considered a foundational instrument in forest mensuration education</li>
      </ul>
      <p>The name derives from German: <strong>Spiegel</strong> (mirror) + <strong>Reloskop</strong> (relascope). The mirror system allows the forester to sight the tree and read the scale simultaneously — a major improvement over earlier angle gauges.</p>
      <p>Bitterlich's method proved that <strong>statistical sampling using angles</strong> could replace time-consuming individual tree measurements, making large-scale forest inventory practical.</p>
    `
  },
  parts: {
    title: "Parts & Components",
    speech: "The Spiegel Reloscope has several key components. The main body is a circular drum containing the optical system. Inside, you'll find four scales on a rotating drum — the basal area factor scales, height scales, and slope correction scales. The mirror system allows you to see both the tree and the scale at the same time. There is a sighting hole on one end and a rubber eyepiece on the other. A damping system slows the drum rotation so readings are stable in the field. The instrument also has a locking mechanism to freeze the drum for reading.",
    html: `
      <h2>Parts & Components</h2>
      <div class="reloscope-diagram">
        <svg viewBox="0 0 300 180" width="280" fill="none" xmlns="http://www.w3.org/2000/svg">
          <!-- Body -->
          <rect x="60" y="60" width="180" height="60" rx="8" fill="#5c3d1e" stroke="#c8922a" stroke-width="1.5"/>
          <!-- Eyepiece -->
          <rect x="40" y="72" width="22" height="36" rx="6" fill="#3d2b1f" stroke="#8fb87f" stroke-width="1"/>
          <ellipse cx="40" cy="90" rx="8" ry="14" fill="#2a1f15" stroke="#8fb87f" stroke-width="1"/>
          <!-- Sighting hole -->
          <rect x="238" y="75" width="22" height="30" rx="5" fill="#3d2b1f" stroke="#8fb87f" stroke-width="1"/>
          <!-- Scale drum (visible window) -->
          <rect x="90" y="66" width="120" height="48" rx="4" fill="#1a2e1a"/>
          <!-- Scale lines -->
          <line x1="100" y1="70" x2="100" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="115" y1="70" x2="115" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="130" y1="70" x2="130" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="145" y1="70" x2="145" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="160" y1="70" x2="160" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="175" y1="70" x2="175" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <line x1="190" y1="70" x2="190" y2="110" stroke="#c8922a" stroke-width="0.5"/>
          <text x="150" y="84" text-anchor="middle" font-size="8" fill="#e8b84b" font-family="monospace">1  2  4  BAF</text>
          <text x="150" y="98" text-anchor="middle" font-size="7" fill="#8fb87f" font-family="monospace">HT  SL  D%</text>
          <!-- Labels -->
          <text x="40" y="130" text-anchor="middle" font-size="8" fill="#fern" fill="#8fb87f">Eyepiece</text>
          <text x="150" y="130" text-anchor="middle" font-size="8" fill="#8fb87f">Scale Drum</text>
          <text x="249" y="130" text-anchor="middle" font-size="8" fill="#8fb87f">Sight</text>
          <!-- Damper knob -->
          <circle cx="150" cy="58" r="6" fill="#3d2b1f" stroke="#c8922a" stroke-width="1"/>
          <text x="150" y="50" text-anchor="middle" font-size="7" fill="#8fb87f">Lock</text>
        </svg>
      </div>
      <ul>
        <li><strong>Eyepiece</strong> — Rubber-cushioned viewing end; the forester looks through here</li>
        <li><strong>Mirror system</strong> — Allows simultaneous view of the tree AND the scale</li>
        <li><strong>Rotating scale drum</strong> — Contains 4 scales: BAF 1, BAF 2, BAF 4, height/slope scales</li>
        <li><strong>Damping mechanism</strong> — Stabilizes drum rotation for accurate field readings</li>
        <li><strong>Lock/freeze knob</strong> — Freezes drum to hold a reading</li>
        <li><strong>Sighting window</strong> — The far end pointed toward the tree</li>
        <li><strong>Lanyard ring</strong> — Attaches to cord for hand-held use at arm's length</li>
      </ul>
    `
  },
  how: {
    title: "How to Use the Reloscope",
    speech: "To use the Spiegel Reloscope, first select your sampling point in the forest stand. Hold the instrument at arm's length using the cord, or hold it firmly in your hand. Look through the eyepiece and rotate 360 degrees, pointing at each tree in the stand. For each tree, compare its apparent diameter as seen through the instrument against the critical angle scale. If the tree appears wider than the gap in the scale, it is an 'in' tree — count it. If it appears narrower, it is an 'out' tree. After completing the full rotation, multiply the count of 'in' trees by the Basal Area Factor to get the basal area per hectare.",
    html: `
      <h2>How to Use the Spiegel Reloscope</h2>
      <p><strong>Step-by-step field procedure:</strong></p>
      <ul>
        <li><strong>Step 1 — Choose sampling point:</strong> Stand at a representative point in the forest stand. This becomes your plot center.</li>
        <li><strong>Step 2 — Select BAF scale:</strong> Choose the appropriate Basal Area Factor (BAF 1, 2, or 4) based on stand density. Denser stands use higher BAF.</li>
        <li><strong>Step 3 — Hold instrument:</strong> Hold at arm's length using the lanyard, OR hold firmly with consistent distance. Eye must be at eyepiece.</li>
        <li><strong>Step 4 — Rotate 360°:</strong> Slowly rotate your body in a full circle, sighting each tree in the stand.</li>
        <li><strong>Step 5 — Classify each tree:</strong>
          <ul>
            <li>Tree wider than gap = <strong>"In" tree</strong> → Count it (tally +1)</li>
            <li>Tree narrower than gap = <strong>"Out" tree</strong> → Skip</li>
            <li>Tree exactly equal = <strong>"Borderline"</strong> → Count as 0.5</li>
          </ul>
        </li>
        <li><strong>Step 6 — Calculate basal area:</strong> BA/ha = Tree count × BAF</li>
      </ul>
      <div class="formula">
        Basal Area per Hectare = (Number of "IN" trees) × BAF
      </div>
      <p><strong>Important:</strong> Always sight the tree at breast height (1.3 m or 4.5 ft) for consistency.</p>
    `
  },
  basal: {
    title: "Basal Area Computation",
    speech: "Basal area is the cross-sectional area of a tree stem measured at breast height, which is 1.3 meters above ground. The Spiegel Reloscope makes estimating stand basal area extremely efficient. After completing a 360-degree sweep and counting all 'in' trees, you simply multiply that count by the Basal Area Factor of the scale you used. For example, if you counted 12 in-trees using BAF 2, the basal area per hectare is 24 square meters per hectare. The BAF is a fixed constant built into the instrument's optics — it represents the basal area in square meters per hectare that each counted tree represents.",
    html: `
      <h2>Basal Area — Theory & Computation</h2>
      <p><strong>Basal Area (BA)</strong> is the cross-sectional area of a tree trunk at <strong>breast height (DBH)</strong> — measured 1.3 m above ground level.</p>
      <div class="formula">
        BA of single tree (m²) = π/4 × DBH²
      </div>
      <p><strong>Stand Basal Area per Hectare</strong> is estimated using the reloscope:</p>
      <div class="formula">
        BA/ha (m²/ha) = Count of "IN" trees × BAF
      </div>
      <p><strong>Basal Area Factor (BAF)</strong> is the key constant. Each scale on the reloscope drum has a fixed BAF:</p>
      <ul>
        <li><strong>BAF 1</strong> — Each in-tree = 1 m²/ha (use in sparse stands)</li>
        <li><strong>BAF 2</strong> — Each in-tree = 2 m²/ha (most common for tropical forests)</li>
        <li><strong>BAF 4</strong> — Each in-tree = 4 m²/ha (use in dense stands)</li>
      </ul>
      <p><strong>Example calculation:</strong><br>
      Stand: Dipterocarp forest, using BAF 2<br>
      In-trees counted: 14<br>
      Basal area = 14 × 2 = <strong>28 m²/ha</strong></p>
      <p>Philippine dipterocarp forests typically have stand basal areas of <strong>20–40 m²/ha</strong>.</p>
    `
  },
  errors: {
    title: "Common Errors in the Field",
    speech: "Several common errors can affect the accuracy of reloscope readings. First, inconsistent arm length when using the lanyard will change the critical angle and introduce error — always use a fixed cord length. Second, not rotating a full 360 degrees means you miss trees behind you. Third, failing to sight at breast height — always sight the tree at 1.3 meters above ground. Fourth, borderline trees are often misclassified — when in doubt, check by walking halfway to the tree. Fifth, leaning terrain introduces slope error — the reloscope has slope correction scales to compensate for this. Finally, ignoring hidden trees behind other trees is called obstruction error, and you must physically move to check obscured trees.",
    html: `
      <h2>Common Field Errors</h2>
      <ul>
        <li><strong>⚠️ Inconsistent instrument distance</strong> — Using variable arm length changes the critical angle. Always use a fixed lanyard length.</li>
        <li><strong>⚠️ Incomplete rotation</strong> — Not completing a full 360° sweep. Always end where you started; use a marker stick if needed.</li>
        <li><strong>⚠️ Wrong sighting height</strong> — Must sight at <strong>breast height (1.3 m)</strong>. Sighting too high or low distorts the diameter comparison.</li>
        <li><strong>⚠️ Borderline tree error</strong> — Misclassifying borderline trees. Rule: walk halfway to the tree; if it still appears borderline, count as 0.5.</li>
        <li><strong>⚠️ Slope not corrected</strong> — On sloping terrain, apparent tree distances are foreshortened. Use the slope correction scale on the drum.</li>
        <li><strong>⚠️ Hidden/obstructed trees</strong> — Trees partially hidden behind others. Move laterally to check; never skip obscured trees.</li>
        <li><strong>⚠️ Wrong BAF scale selected</strong> — Using BAF 4 in a sparse stand gives very few counts and high error. Match BAF to stand density.</li>
        <li><strong>⚠️ Tilt error</strong> — Holding the instrument tilted changes the effective angle. Keep it level at all times.</li>
      </ul>
    `
  },
  advantages: {
    title: "Advantages of the Reloscope",
    speech: "The Spiegel Reloscope has several major advantages over traditional forest inventory methods. First, it is extremely fast — a single experienced forester can complete a point sample in just a few minutes. Second, it requires no plot boundaries or fixed plot areas, saving time on layout. Third, it automatically gives you a probability-proportional-to-size sample — larger trees have a higher chance of being counted, which is mathematically desirable for basal area estimation. Fourth, it is a multi-purpose instrument — the same tool measures slope, heights, and diameters. Fifth, it is lightweight and portable for field work.",
    html: `
      <h2>Advantages of the Spiegel Reloscope</h2>
      <ul>
        <li><strong>✅ Speed</strong> — A single point sample takes 5–10 minutes; far faster than fixed-area plots</li>
        <li><strong>✅ No plot boundaries needed</strong> — Eliminates time-consuming plot layout and boundary marking</li>
        <li><strong>✅ PPS sampling</strong> — Automatically applies Probability Proportional to Size — larger trees counted more often, which is statistically correct for basal area</li>
        <li><strong>✅ Multi-purpose</strong> — Same instrument measures: basal area, tree height, slope percent, diameter at distance</li>
        <li><strong>✅ Portable & lightweight</strong> — Fits in a shirt pocket; ideal for rugged Philippine terrain</li>
        <li><strong>✅ No power needed</strong> — Fully mechanical and optical; works in any condition</li>
        <li><strong>✅ Statistically valid</strong> — Multiple points across a stand give unbiased estimates with known precision</li>
        <li><strong>✅ Cost-effective</strong> — Reduces labor cost significantly vs. 100% tree enumeration</li>
      </ul>
    `
  },
  comparison: {
    title: "Reloscope vs Other Tools",
    speech: "Let's compare the Spiegel Reloscope to other common forest measurement tools. Compared to the wedge prism, the reloscope is more versatile because it has multiple scales and can measure heights and slopes. Compared to the diameter tape, the reloscope is much faster but gives stand-level estimates rather than individual tree data. Compared to the Biltmore stick, the reloscope is more accurate because it uses precise optics rather than the forester's eye distance estimate. And compared to modern digital forest inventory tools, the reloscope remains competitive in rugged areas because it requires no batteries, no connectivity, and is far cheaper.",
    html: `
      <h2>Spiegel Reloscope vs Other Instruments</h2>
      <table style="width:100%; font-size:0.8rem; border-collapse:collapse; color:var(--parchment);">
        <thead>
          <tr style="color:var(--gold); border-bottom:1px solid rgba(200,146,42,0.3)">
            <th style="padding:6px; text-align:left">Instrument</th>
            <th style="padding:6px">Speed</th>
            <th style="padding:6px">Accuracy</th>
            <th style="padding:6px">Versatility</th>
            <th style="padding:6px">Cost</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
            <td style="padding:6px"><strong>Spiegel Reloscope</strong></td>
            <td style="padding:6px; text-align:center; color:#6b8">⚡⚡⚡</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★★</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★★★</td>
            <td style="padding:6px; text-align:center">Medium</td>
          </tr>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
            <td style="padding:6px">Wedge Prism</td>
            <td style="padding:6px; text-align:center; color:#6b8">⚡⚡⚡</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★</td>
            <td style="padding:6px; text-align:center">Low</td>
          </tr>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
            <td style="padding:6px">Diameter Tape</td>
            <td style="padding:6px; text-align:center; color:#a44">⚡</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★★★</td>
            <td style="padding:6px; text-align:center; color:#6b8">★</td>
            <td style="padding:6px; text-align:center">Low</td>
          </tr>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.05)">
            <td style="padding:6px">Biltmore Stick</td>
            <td style="padding:6px; text-align:center; color:#6b8">⚡⚡</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★</td>
            <td style="padding:6px; text-align:center">Very Low</td>
          </tr>
          <tr>
            <td style="padding:6px">Digital/GPS Tools</td>
            <td style="padding:6px; text-align:center; color:#6b8">⚡⚡⚡⚡</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★★★</td>
            <td style="padding:6px; text-align:center; color:#6b8">★★★★★</td>
            <td style="padding:6px; text-align:center">Very High</td>
          </tr>
        </tbody>
      </table>
      <p style="margin-top:1rem">The reloscope remains the <strong>best balance of speed, accuracy, and cost</strong> for field foresters — especially in areas without reliable power or connectivity like many Philippine forest sites.</p>
    `
  }
};

// ── Q&A KNOWLEDGE BASE ──
const QA = [
  { keys: ['baf','basal area factor','factor'], answer: "BAF stands for Basal Area Factor — a constant built into each scale of the reloscope. It represents how many square meters of basal area per hectare each 'in' tree represents. Common BAF values are 1, 2, and 4. You choose the BAF based on stand density — denser forests use higher BAF values." },
  { keys: ['count tree','how to count','counting'], answer: "To count trees: hold the reloscope at arm's length, rotate 360° from your sampling point, and for each tree — if it appears WIDER than the critical angle gap, count it as an 'in' tree. If narrower, skip it. Borderline trees count as 0.5. After the full sweep, multiply your count by the BAF to get basal area per hectare." },
  { keys: ['angle','critical angle','degree'], answer: "The Spiegel Reloscope uses a very small critical angle — approximately 1° (one degree) for BAF 1 in metric. The angle is fixed optically inside the instrument. You don't measure the angle directly — you simply compare the tree's apparent width to the gap visible through the eyepiece. Different scales (BAF 1, 2, 4) correspond to different critical angles." },
  { keys: ['basal area per hectare','ba/ha','stand basal'], answer: "Basal area per hectare (BA/ha) is calculated as: BA/ha = Number of 'in' trees × BAF. For example, if you count 15 in-trees using BAF 2, your stand's basal area is 30 m²/ha. Philippine dipterocarp forests typically have 20–40 m²/ha." },
  { keys: ['who invented','bitterlich','invented','origin','history'], answer: "The Spiegel Reloscope was invented by Walter Bitterlich (1908–2010), an Austrian forester and mathematician. In 1948, he introduced the concept of angle count sampling — using angular gauges instead of fixed plots to estimate forest basal area. His method revolutionized forest inventory worldwide and is still the foundation of modern point sampling." },
  { keys: ['scale','scales','what scales','drum'], answer: "The reloscope drum contains multiple scales: BAF 1, BAF 2, and BAF 4 for basal area sampling; height scales for tree height measurement; slope percent scales for terrain correction; and a diameter scale for estimating tree diameter at known distance. You rotate the drum to select the appropriate scale for your measurement." },
  { keys: ['accurate','accuracy','precision','reliable'], answer: "The Spiegel Reloscope is highly accurate when used correctly. Studies show that 10–20 point samples distributed across a stand give basal area estimates within 10–15% of true values — acceptable for most forest inventory purposes. Accuracy improves with more sampling points. Individual readings are very precise because the critical angle is fixed optically, not estimated by eye." },
  { keys: ['slope','terrain','hill','steep'], answer: "On sloping terrain, the horizontal distance to a tree is less than the actual ground distance, which can cause errors. The reloscope has built-in slope correction scales (expressed as percent slope). When sighting uphill or downhill, use the slope scale to apply the correction factor, or sight along the actual slope while applying the cosine correction mathematically." },
  { keys: ['height','tree height','how tall'], answer: "The reloscope can measure tree height using its height scales. Stand at a known distance from the tree (typically 20 or 30 meters), sight the top of the tree and read the height scale, then sight the base and read again. The difference, multiplied by your distance, gives tree height. This makes the reloscope a true multi-purpose forestry instrument." },
  { keys: ['price','cost','how much','expensive'], answer: "A genuine Spiegel Reloscope (manufactured by Forestry Suppliers or similar) typically costs between USD 300–600 depending on the supplier and configuration. This is considerably cheaper than digital inventory tools, and since it requires no batteries or software, lifetime cost is very low. In the Philippines, they can be sourced through DENR equipment suppliers or forestry equipment importers." },
];

// ── TTS & AVATAR CONTROL ──
let synth = window.speechSynthesis;
let currentUtterance = null;
const avatarWrap = document.querySelector('.avatar-wrap');
const bubble = document.getElementById('speechBubble');
const btnStop = document.getElementById('btnStop');

function speak(text) {
  if (synth.speaking) synth.cancel();
  currentUtterance = new SpeechSynthesisUtterance(text);
  currentUtterance.rate = 0.92;
  currentUtterance.pitch = 1.05;

  currentUtterance.onstart = () => {
    avatarWrap.classList.remove('thinking');
    avatarWrap.classList.add('talking');
    bubble.classList.add('is-speaking');
    bubble.querySelector('.speaking-indicator').style.display = 'flex';
    btnStop.style.display = 'block';
  };
  currentUtterance.onend = currentUtterance.onerror = () => {
    avatarWrap.classList.remove('talking', 'thinking');
    bubble.classList.remove('is-speaking');
    bubble.querySelector('.speaking-indicator').style.display = 'none';
    btnStop.style.display = 'none';
  };
  synth.speak(currentUtterance);
}

function stopSpeaking() {
  synth.cancel();
  avatarWrap.classList.remove('talking', 'thinking');
  bubble.classList.remove('is-speaking');
  bubble.querySelector('.speaking-indicator').style.display = 'none';
  btnStop.style.display = 'none';
}

function setBubble(text) {
  const indicator = bubble.querySelector('.speaking-indicator');
  const isVisible = bubble.classList.contains('is-speaking');
  bubble.innerHTML = text;
  if (isVisible) {
    bubble.classList.add('is-speaking');
    bubble.appendChild(Object.assign(document.createElement('div'), {className:'speaking-indicator', innerHTML:'<span></span><span></span><span></span>'}));
    bubble.querySelector('.speaking-indicator').style.display = 'flex';
  } else {
    const div = document.createElement('div');
    div.className = 'speaking-indicator';
    div.innerHTML = '<span></span><span></span><span></span>';
    bubble.appendChild(div);
  }
}

// ── TOPIC LOADING ──
function loadTopic(key) {
  const topic = KB[key];
  if (!topic) return;

  // Update active button
  document.querySelectorAll('.topic-btn').forEach(b => b.classList.remove('active'));
  event.target.closest('.topic-btn').classList.add('active');

  // Update content
  document.getElementById('contentCard').innerHTML = topic.html;
  document.getElementById('contentCard').style.animation = 'none';
  requestAnimationFrame(() => { document.getElementById('contentCard').style.animation = ''; });

  // Avatar thinks then speaks
  setBubble('Let me explain that...');
  avatarWrap.classList.add('thinking');
  setTimeout(() => {
    setBubble(topic.speech.substring(0, 120) + '...');
    speak(topic.speech);
  }, 600);
}

// ── Q&A ──
function askQuestion(q) {
  const input = document.getElementById('qInput');
  const query = (q || input.value).toLowerCase().trim();
  if (!query) return;
  input.value = '';

  const answerBox = document.getElementById('answerBox');

  // Search knowledge base
  let found = null;
  for (const item of QA) {
    if (item.keys.some(k => query.includes(k))) { found = item; break; }
  }

  // Fallback: check topic keys
  if (!found) {
    for (const [key, topic] of Object.entries(KB)) {
      if (query.includes(key) || query.includes(topic.title.toLowerCase().split(' ')[0])) {
        found = { answer: topic.speech };
        break;
      }
    }
  }

  const answer = found
    ? found.answer
    : "That's a great question! I recommend checking your forestry mensuration textbook for that specific detail, or ask your professor. I can best answer questions about the reloscope's parts, how to use it, basal area calculation, BAF scales, and common errors.";

  answerBox.textContent = answer;
  answerBox.classList.add('visible');

  setBubble(answer.substring(0, 100) + '...');
  speak(answer);
}
</script>
</body>
</html>