<style>
  #module-tut .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
  #module-tut .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
</style>

<section id="module-tut" class="tab-content hidden space-y-4 sm:space-y-6 w-full max-w-full min-w-0">
  <!-- Top Banner -->
  <div class="glass-card rounded-2xl p-3.5 sm:p-5 border border-gray-800 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 sm:gap-4 min-w-0">
    <div class="min-w-0">
      <h2 class="text-base sm:text-lg font-bold text-white flex flex-wrap items-center gap-2">
        <span class="flex items-center gap-2">
          <i class="fa-solid fa-dumbbell text-goldAccent"></i>
          <span data-i18n="tut.title">Time Under Tension (TUT) Tempo Controller</span>
        </span>
      </h2>
      <p id="tut-subtitle-desc" data-i18n="tut.subtitle" class="text-[11px] sm:text-xs text-gray-400 mt-1 leading-relaxed">
        Enforce controlled muscular mechanical tension per repetition (Eccentric → Pause → Concentric → Top Pause).
      </p>
    </div>

    <!-- Quick Tempo Presets -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 w-full lg:w-auto lg:overflow-visible min-w-0 touch-pan-x">
      <span data-i18n="tut.tempos_label" class="text-xs text-gray-400 font-medium whitespace-nowrap shrink-0">Tempos:</span>
      <button type="button" onclick="setTutTempo(4,1,1,0)" class="shrink-0 min-h-[38px] whitespace-nowrap px-2.5 py-1.5 rounded-lg text-xs font-bold bg-goldAccent/20 text-goldAccent border border-goldAccent/40 hover:bg-goldAccent hover:text-black transition">
        4-1-1-0 (<span data-i18n="tut.preset_hypertrophy">Hypertrophy</span>)
      </button>
      <button type="button" onclick="setTutTempo(3,0,1,0)" class="shrink-0 min-h-[38px] whitespace-nowrap px-2.5 py-1.5 rounded-lg text-xs font-bold bg-cardDark text-gray-300 border border-gray-700 hover:bg-gray-800 transition">
        3-0-1-0 (<span data-i18n="tut.preset_standard">Standard</span>)
      </button>
      <button type="button" onclick="setTutTempo(5,2,1,1)" class="shrink-0 min-h-[38px] whitespace-nowrap px-2.5 py-1.5 rounded-lg text-xs font-bold bg-cardDark text-gray-300 border border-gray-700 hover:bg-gray-800 transition">
        5-2-1-1 (<span data-i18n="tut.preset_eccentric">Eccentric Focus</span>)
      </button>
    </div>
  </div>

  <!-- Main Dashboard Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 min-w-0">

    <!-- Left Column: Custom Tempo Inputs & Rep Stats (4 cols on lg+) -->
    <div class="lg:col-span-4 glass-card rounded-2xl p-4 sm:p-6 border border-gray-800 space-y-4 sm:space-y-6 min-w-0">
      <h3 class="text-sm font-bold text-white flex items-center gap-2 border-b border-gray-800 pb-3">
        <i class="fa-solid fa-sliders text-goldAccent"></i>
        <span data-i18n="tut.configure_title">Configure Repetition Tempo</span>
      </h3>

      <!-- Interactive Tempo Digit Editors (2 cols on phone, 4 cols on sm+/iPad/desktop) -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
        <div class="p-2.5 rounded-xl bg-surfaceDark border border-gray-800 min-w-0">
          <label for="tut-input-e" data-i18n="tut.label_eccentric" class="block text-[10px] text-gray-400 font-bold uppercase truncate">Eccentric</label>
          <input id="tut-input-e" type="number" inputmode="numeric" min="1" max="10" value="4" onchange="updateTutFromInputs()" class="w-full min-h-[36px] text-center bg-transparent text-lg sm:text-xl font-bold font-mono text-goldAccent focus:outline-none">
          <span data-i18n="tut.sub_lowering" class="text-[9px] text-gray-500 block truncate">Lowering</span>
        </div>
        <div class="p-2.5 rounded-xl bg-surfaceDark border border-gray-800 min-w-0">
          <label for="tut-input-p1" data-i18n="tut.label_bottom" class="block text-[10px] text-gray-400 font-bold uppercase truncate">Bottom</label>
          <input id="tut-input-p1" type="number" inputmode="numeric" min="0" max="10" value="1" onchange="updateTutFromInputs()" class="w-full min-h-[36px] text-center bg-transparent text-lg sm:text-xl font-bold font-mono text-amber-400 focus:outline-none">
          <span data-i18n="tut.sub_pause" class="text-[9px] text-gray-500 block truncate">Pause</span>
        </div>
        <div class="p-2.5 rounded-xl bg-surfaceDark border border-gray-800 min-w-0">
          <label for="tut-input-c" data-i18n="tut.label_concentric" class="block text-[10px] text-gray-400 font-bold uppercase truncate">Concentric</label>
          <input id="tut-input-c" type="number" inputmode="numeric" min="1" max="10" value="1" onchange="updateTutFromInputs()" class="w-full min-h-[36px] text-center bg-transparent text-lg sm:text-xl font-bold font-mono text-emeraldSuccess focus:outline-none">
          <span data-i18n="tut.sub_lifting" class="text-[9px] text-gray-500 block truncate">Lifting</span>
        </div>
        <div class="p-2.5 rounded-xl bg-surfaceDark border border-gray-800 min-w-0">
          <label for="tut-input-p2" data-i18n="tut.label_top" class="block text-[10px] text-gray-400 font-bold uppercase truncate">Top</label>
          <input id="tut-input-p2" type="number" inputmode="numeric" min="0" max="10" value="0" onchange="updateTutFromInputs()" class="w-full min-h-[36px] text-center bg-transparent text-lg sm:text-xl font-bold font-mono text-cyanAccent focus:outline-none">
          <span data-i18n="tut.sub_hold" class="text-[9px] text-gray-500 block truncate">Hold</span>
        </div>
      </div>

      <!-- Total Rep Duration Summary -->
      <div class="p-3.5 sm:p-4 rounded-xl bg-surfaceDark border border-gray-800/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p data-i18n="tut.single_rep_duration" class="text-xs text-gray-400 font-medium">Single Rep Duration:</p>
          <p id="tut-rep-duration" class="text-lg sm:text-xl font-bold text-white font-mono">6.0 seconds</p>
        </div>
        <div class="text-right shrink-0">
          <label for="tut-target-reps" data-i18n="tut.target_reps" class="text-xs text-gray-400 font-medium block">Target Reps:</label>
          <input id="tut-target-reps" type="number" inputmode="numeric" value="10" min="1" max="30" class="mt-1 w-16 min-h-[36px] text-right bg-cardDark border border-gray-700 rounded p-1.5 text-sm font-bold font-mono text-goldAccent">
        </div>
      </div>

      <!-- Rep Counter Stats Box -->
      <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-br from-cardDark to-surfaceDark border border-goldAccent/20 flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p data-i18n="tut.reps_completed" class="text-xs text-gray-400 uppercase tracking-wider font-bold">Reps Completed</p>
          <p class="text-3xl sm:text-4xl font-extrabold text-white font-mono mt-1">
            <span id="tut-current-reps" class="text-goldAccent">0</span> / <span id="tut-total-target-reps">10</span>
          </p>
        </div>
        <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0 rounded-2xl bg-goldAccent/10 border border-goldAccent/30 flex items-center justify-center text-goldAccent text-xl sm:text-2xl font-bold">
          <i class="fa-solid fa-arrows-rotate"></i>
        </div>
      </div>
    </div>

    <!-- Right Column: Visual Rhythm Cadence Visualizer & Timer Controls (8 cols on lg+) -->
    <div class="lg:col-span-8 glass-card rounded-2xl p-4 sm:p-6 md:p-8 flex flex-col items-center justify-between relative overflow-hidden min-h-[360px] sm:min-h-[440px] min-w-0">

      <!-- Current Action Header -->
      <div class="w-full flex flex-wrap items-center justify-between gap-2 border-b border-gray-800 pb-3 sm:pb-4">
        <div class="flex items-center gap-2">
          <span id="tut-phase-badge" data-i18n="tut.ready_badge" class="px-2.5 sm:px-3 py-1 rounded-full text-[11px] sm:text-xs font-extrabold tracking-wider uppercase bg-goldAccent/20 text-goldAccent border border-goldAccent/30">
            READY TO START
          </span>
        </div>
        <span data-i18n="tut.metronome_sync" class="text-[11px] sm:text-xs text-gray-400 font-mono">TUT Metronome Sync</span>
      </div>

      <!-- Animated Rhythm Bar & Giant Seconds Display -->
      <div class="w-full my-5 sm:my-8 space-y-5 sm:space-y-6 flex flex-col items-center">
        <div class="text-center">
          <div id="tut-seconds-display" class="text-6xl sm:text-7xl lg:text-8xl font-extrabold tracking-tight font-mono text-white">
            0
          </div>
          <p id="tut-phase-instruction" data-i18n="tut.press_start" class="text-xs sm:text-sm font-semibold text-gray-400 mt-2 px-2">
            Press Start to begin repetition tempo guide
          </p>
        </div>

        <div class="w-full max-w-xl h-5 sm:h-6 bg-surfaceDark rounded-full p-1 border border-gray-800 relative overflow-hidden">
          <div id="tut-rhythm-bar" class="h-full bg-gradient-to-r from-goldAccent to-emeraldSuccess rounded-full w-0 transition-all duration-200"></div>
        </div>
      </div>

      <!-- Interactive Control Buttons -->
      <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-center gap-2 sm:gap-3 w-full max-w-md pt-4 border-t border-gray-800/80">
        <button id="tut-btn-start" type="button" onclick="startTutTimer()" class="col-span-2 sm:flex-1 min-h-[44px] py-3 px-4 rounded-xl font-bold text-xs sm:text-sm bg-gradient-to-r from-goldAccent to-goldHover text-black shadow-lg shadow-goldAccent/20 hover:scale-[1.02] active:scale-95 transition">
          <i class="fa-solid fa-play mr-1.5"></i> <span data-i18n="tut.start">Start Workout</span>
        </button>
        <button id="tut-btn-pause" type="button" onclick="pauseTutTimer()" disabled class="min-h-[42px] py-3 px-4 rounded-xl font-bold text-xs sm:text-sm bg-gray-800 text-gray-400 border border-gray-700 hover:bg-gray-700 disabled:opacity-40 disabled:pointer-events-none transition">
          <i class="fa-solid fa-pause mr-1"></i><span data-i18n="tut.pause">Pause</span>
        </button>
        <button type="button" onclick="resetTutTimer()" class="min-h-[42px] py-3 px-4 rounded-xl font-bold text-xs sm:text-sm bg-gray-800 text-gray-300 border border-gray-700 hover:bg-gray-700 transition">
          <i class="fa-solid fa-rotate-left mr-1"></i><span data-i18n="tut.reset">Reset</span>
        </button>
      </div>

    </div>

  </div>
</section>
<script>
window.addEventListener("load", function () {
  const tutRoot = document.getElementById("module-tut");
  if (!tutRoot) return;

  const TUT_I18N = {
    zh: {
      "tut.title": "最大張力時間（TUT）節奏控制器",
      "tut.subtitle": "掌控每次動作的肌肉機械張力節奏（離心下放 → 底部停頓 → 向心發力 → 頂端停留）。",
      "tut.tempos_label": "節奏預設：",
      "tut.preset_hypertrophy": "肌肥大",
      "tut.preset_standard": "標準",
      "tut.preset_eccentric": "離心強化",
      "tut.configure_title": "設定單次動作節奏",
      "tut.label_eccentric": "離心階段",
      "tut.sub_lowering": "下放",
      "tut.label_bottom": "底部停頓",
      "tut.sub_pause": "停頓",
      "tut.label_concentric": "向心階段",
      "tut.sub_lifting": "發力",
      "tut.label_top": "頂端停留",
      "tut.sub_hold": "維持",
      "tut.single_rep_duration": "單次動作時長：",
      "tut.target_reps": "目標次數：",
      "tut.reps_completed": "已完成次數",
      "tut.ready_badge": "準備開始",
      "tut.metronome_sync": "TUT 節拍同步",
      "tut.press_start": "按下「開始訓練」啟動動作節奏引導",
      "tut.start": "開始訓練",
      "tut.pause": "暫停",
      "tut.reset": "重設"
    },
    en: {
      "tut.title": "Time Under Tension (TUT) Tempo Controller",
      "tut.subtitle": "Enforce controlled muscular mechanical tension per repetition (Eccentric → Pause → Concentric → Top Pause).",
      "tut.tempos_label": "Tempos:",
      "tut.preset_hypertrophy": "Hypertrophy",
      "tut.preset_standard": "Standard",
      "tut.preset_eccentric": "Eccentric Focus",
      "tut.configure_title": "Configure Repetition Tempo",
      "tut.label_eccentric": "Eccentric",
      "tut.sub_lowering": "Lowering",
      "tut.label_bottom": "Bottom",
      "tut.sub_pause": "Pause",
      "tut.label_concentric": "Concentric",
      "tut.sub_lifting": "Lifting",
      "tut.label_top": "Top",
      "tut.sub_hold": "Hold",
      "tut.single_rep_duration": "Single Rep Duration:",
      "tut.target_reps": "Target Reps:",
      "tut.reps_completed": "Reps Completed",
      "tut.ready_badge": "READY TO START",
      "tut.metronome_sync": "TUT Metronome Sync",
      "tut.press_start": "Press Start to begin repetition tempo guide",
      "tut.start": "Start Workout",
      "tut.pause": "Pause",
      "tut.reset": "Reset"
    }
  };

  const PHASE_INFO = {
    eccentric: {
      zh: "離心下放", en: "ECCENTRIC",
      zhTip: "控制速度緩慢下放，維持肌肉張力", enTip: "Lower slowly under control",
      bar: "from-goldAccent to-amber-400"
    },
    bottom: {
      zh: "底部停頓", en: "BOTTOM PAUSE",
      zhTip: "底部停頓穩定，不借力反彈", enTip: "Pause at bottom without bouncing",
      bar: "from-amber-400 to-orange-400"
    },
    concentric: {
      zh: "向心發力", en: "CONCENTRIC",
      zhTip: "順暢發力推起／拉起", enTip: "Drive smoothly through concentric phase",
      bar: "from-emeraldSuccess to-teal-400"
    },
    top: {
      zh: "頂端停留", en: "TOP HOLD",
      zhTip: "頂端收縮停留，感受目標肌群", enTip: "Hold peak contraction at top",
      bar: "from-cyanAccent to-sky-400"
    }
  };

  let state = {
    e: 4, p1: 1, c: 1, p2: 0,
    targetReps: 10,
    repsDone: 0,
    running: false,
    phases: [],
    phaseIndex: 0,
    elapsed: 0,
    lastTime: 0,
    timerId: null
  };

  function isEn() {
    const lang = window.currentLang || document.documentElement.lang || localStorage.getItem("lang") || localStorage.getItem("locale") || "zh";
    return String(lang).toLowerCase().startsWith("en");
  }

  function speakTutCue(text) {
    try {
      if (!("speechSynthesis" in window)) return;
      const audioBtn = document.querySelector("#audio-toggle, [data-audio-toggle]");
      if (audioBtn && audioBtn.dataset.muted === "1") return;
      window.speechSynthesis.cancel();
      const u = new SpeechSynthesisUtterance(text);
      u.lang = isEn() ? "en-US" : "zh-HK";
      window.speechSynthesis.speak(u);
    } catch (_) {}
  }

  function readTempoInputs() {
    const getNum = (id, fallback) => {
      const el = document.getElementById(id);
      const n = parseInt(el && el.value, 10);
      return Number.isNaN(n) ? fallback : Math.max(0, Math.min(30, n));
    };
    state.e = getNum("tut-input-e", 4);
    state.p1 = getNum("tut-input-p1", 1);
    state.c = getNum("tut-input-c", 1);
    state.p2 = getNum("tut-input-p2", 0);
    state.targetReps = Math.max(1, getNum("tut-target-reps", 10));

    const total = (state.e + state.p1 + state.c + state.p2).toFixed(1);
    const durEl = document.getElementById("tut-rep-duration");
    if (durEl) durEl.textContent = isEn() ? `${total} seconds` : `${total} 秒`;

    const targetEl = document.getElementById("tut-total-target-reps");
    if (targetEl) targetEl.textContent = String(state.targetReps);
  }

  function buildPhases() {
    const arr = [];
    if (state.e > 0) arr.push({ key: "eccentric", sec: state.e });
    if (state.p1 > 0) arr.push({ key: "bottom", sec: state.p1 });
    if (state.c > 0) arr.push({ key: "concentric", sec: state.c });
    if (state.p2 > 0) arr.push({ key: "top", sec: state.p2 });
    return arr.length ? arr : [{ key: "eccentric", sec: 1 }];
  }

  function updateButtons() {
    const startBtn = document.getElementById("tut-btn-start");
    const pauseBtn = document.getElementById("tut-btn-pause");
    if (startBtn) startBtn.disabled = state.running;
    if (pauseBtn) pauseBtn.disabled = !state.running;
  }

  function renderUI() {
    const en = isEn();
    const secEl = document.getElementById("tut-seconds-display");
    const badgeEl = document.getElementById("tut-phase-badge");
    const instEl = document.getElementById("tut-phase-instruction");
    const barEl = document.getElementById("tut-rhythm-bar");
    const curRepsEl = document.getElementById("tut-current-reps");

    if (curRepsEl) curRepsEl.textContent = String(state.repsDone);

    if (!state.running && state.elapsed === 0 && state.repsDone === 0) {
      if (secEl) secEl.textContent = String(state.e);
      if (badgeEl) badgeEl.textContent = en ? "READY TO START" : "準備開始";
      if (instEl) instEl.textContent = en ? "Press Start to begin repetition tempo guide" : "按下「開始訓練」啟動動作節奏引導";
      if (barEl) barEl.style.width = "0%";
      return;
    }

    if (state.repsDone >= state.targetReps) {
      if (secEl) secEl.textContent = "0";
      if (badgeEl) badgeEl.textContent = en ? "COMPLETED" : "已完成";
      if (instEl) instEl.textContent = en ? "Target repetitions completed!" : "已完成目標次數！";
      if (barEl) barEl.style.width = "100%";
      return;
    }

    const p = state.phases[state.phaseIndex] || state.phases[0];
    const info = PHASE_INFO[p.key] || PHASE_INFO.eccentric;
    const leftSec = Math.max(0, Math.ceil(p.sec - state.elapsed));
    const pct = Math.min(100, Math.max(0, (state.elapsed / p.sec) * 100));

    if (secEl) secEl.textContent = String(leftSec);
    if (badgeEl) badgeEl.textContent = en ? info.en : info.zh;
    if (instEl) instEl.textContent = en ? info.enTip : info.zhTip;
    if (barEl) {
      barEl.className = `h-full bg-gradient-to-r ${info.bar} rounded-full transition-all duration-150`;
      barEl.style.width = `${pct}%`;
    }
  }

  function tick() {
    if (!state.running) return;
    const now = Date.now();
    const dt = Math.min(0.5, (now - state.lastTime) / 1000);
    state.lastTime = now;
    state.elapsed += dt;

    while (state.running && state.phases.length) {
      const cur = state.phases[state.phaseIndex];
      if (state.elapsed < cur.sec) break;
      state.elapsed -= cur.sec;
      state.phaseIndex += 1;

      if (state.phaseIndex >= state.phases.length) {
        state.phaseIndex = 0;
        state.repsDone += 1;

        const statTut = document.getElementById("stat-tut-reps");
        if (statTut) {
          statTut.textContent = String((parseInt(statTut.textContent, 10) || 0) + 1);
        }

        if (state.repsDone >= state.targetReps) {
          state.running = false;
          clearInterval(state.timerId);
          state.timerId = null;
          speakTutCue(isEn() ? "Set complete" : "訓練完成");
          updateButtons();
          renderUI();
          return;
        }
      }

      const nextPhase = state.phases[state.phaseIndex];
      const nextInfo = PHASE_INFO[nextPhase.key];
      if (nextInfo) speakTutCue(isEn() ? nextInfo.en : nextInfo.zh);
    }
    renderUI();
  }

  function startTut() {
    readTempoInputs();
    if (!state.phases.length || state.repsDone >= state.targetReps) {
      state.phases = buildPhases();
      state.phaseIndex = 0;
      state.elapsed = 0;
      state.repsDone = 0;
    }
    state.running = true;
    state.lastTime = Date.now();
    clearInterval(state.timerId);
    state.timerId = setInterval(tick, 100);
    const firstInfo = PHASE_INFO[state.phases[state.phaseIndex].key];
    if (firstInfo) speakTutCue(isEn() ? firstInfo.en : firstInfo.zh);
    updateButtons();
    renderUI();
  }

  function pauseTut() {
    state.running = false;
    clearInterval(state.timerId);
    state.timerId = null;
    updateButtons();
    renderUI();
  }

  function resetTut() {
    state.running = false;
    clearInterval(state.timerId);
    state.timerId = null;
    readTempoInputs();
    state.phases = buildPhases();
    state.phaseIndex = 0;
    state.elapsed = 0;
    state.repsDone = 0;
    updateButtons();
    renderUI();
    applyLang();
  }

  function setTempoPreset(e, p1, c, p2) {
    const map = { "tut-input-e": e, "tut-input-p1": p1, "tut-input-c": c, "tut-input-p2": p2 };
    Object.entries(map).forEach(([id, val]) => {
      const el = document.getElementById(id);
      if (el) el.value = val;
    });
    readTempoInputs();
    state.phases = buildPhases();
    if (!state.running) {
      state.phaseIndex = 0;
      state.elapsed = 0;
    }
    renderUI();
    applyLang();
  }

  function applyLang() {
    const dict = TUT_I18N[isEn() ? "en" : "zh"];
    tutRoot.querySelectorAll("[data-i18n]").forEach((el) => {
      const key = el.getAttribute("data-i18n");
      if (dict[key]) el.textContent = dict[key];
    });
    readTempoInputs();
    renderUI();
  }

  // Override globals AFTER all scripts on the page have finished loading
  window.startTutTimer = startTut;
  window.pauseTutTimer = pauseTut;
  window.resetTutTimer = resetTut;
  window.setTutTempo = setTempoPreset;
  window.updateTutFromInputs = () => {
    readTempoInputs();
    state.phases = buildPhases();
    if (!state.running) {
      state.phaseIndex = 0;
      state.elapsed = 0;
    }
    renderUI();
    applyLang();
  };

  // Clone & replace buttons to strip any stale event listeners from outer scripts
  ["tut-btn-start", "tut-btn-pause"].forEach((id) => {
    const oldBtn = document.getElementById(id);
    if (!oldBtn) return;
    const freshBtn = oldBtn.cloneNode(true);
    freshBtn.removeAttribute("onclick");
    oldBtn.parentNode.replaceChild(freshBtn, oldBtn);
  });

  const resetBtn = tutRoot.querySelector('button[onclick*="resetTutTimer"]');
  if (resetBtn) {
    const freshReset = resetBtn.cloneNode(true);
    freshReset.removeAttribute("onclick");
    resetBtn.parentNode.replaceChild(freshReset, resetBtn);
    freshReset.addEventListener("click", (e) => { e.preventDefault(); resetTut(); });
  }

  const startBtn = document.getElementById("tut-btn-start");
  const pauseBtn = document.getElementById("tut-btn-pause");
  if (startBtn) startBtn.addEventListener("click", (e) => { e.preventDefault(); startTut(); });
  if (pauseBtn) pauseBtn.addEventListener("click", (e) => { e.preventDefault(); pauseTut(); });

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("button, a, [data-lang], #lang-toggle, .lang-toggle");
    if (!btn) return;
    const t = (btn.textContent || "").trim().toUpperCase();
    if (t.includes("EN") || t.includes("中文") || btn.hasAttribute("data-lang")) {
      setTimeout(applyLang, 30);
    }
  });

  readTempoInputs();
  state.phases = buildPhases();
  updateButtons();
  applyLang();
});
</script>