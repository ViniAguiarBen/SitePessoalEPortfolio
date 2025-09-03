// Mini game: nave esquiva partículas. Setas movem, clique inicia/boost.

export function initMiniGame(canvasId = 'mini-game') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    const CONFIG = {
        spawnBaseMs: 500,
        spawnMinMs: 260,
        maxParticles: 24,
        speedMin: 0.9,
        speedMax: 1.6,
        accel: 0.2,
        friction: 0.93
    };

    // device pixel ratio para nitidez
    let dpr = Math.max(1, Math.floor(window.devicePixelRatio || 1));

    // estado do jogo (declarado antes de resizeCanvas para evitar referência antes de inicialização)
    const state = {
        player: { x: 60, y: 60, r: 10, vx: 0, vy: 0 },
        keys: new Set(),
        particles: [],
        lastSpawn: 0,
        gameOver: false,
        running: false,
        t: 0,
        themeFadeEndAt: 0
    };

    // Resize to element size (CSS px), ajustando resolução física por dpr
    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        dpr = Math.max(1, Math.floor(window.devicePixelRatio || 1));
        // CSS size
        canvas.style.width = `${Math.floor(rect.width)}px`;
        canvas.style.height = `${Math.floor(rect.height)}px`;
        // Physical pixels
        canvas.width = Math.max(1, Math.floor(rect.width * dpr));
        canvas.height = Math.max(140 * dpr, Math.floor(rect.height * dpr));
        // Normalize coordinate system to CSS pixels
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        // reposiciona o player ao centro quando o jogo ainda não começou
        if (!state.running && !state.gameOver) {
            state.player.x = getW() / 2;
            state.player.y = getH() / 2;
        }
    }
    resizeCanvas();
    window.addEventListener('resize', () => {
        resizeCanvas();
        if (!state.running && !state.gameOver) drawIntro();
    });

    // Redesenhar em trocas de tema sem recarregar
    window.addEventListener('themechange', () => {
        const DURATION_MS = 800;
        if (!state.running && !state.gameOver) {
            // animar a intro por 300ms
            const start = performance.now();
            function step(ts) {
                const p = Math.min(1, (ts - start) / DURATION_MS);
                drawIntro(p);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        } else {
            // jogo rodando: fade-in dentro do loop
            state.themeFadeEndAt = performance.now() + DURATION_MS;
        }
    });



    function spawnParticle() {
        if (state.particles.length >= CONFIG.maxParticles) return;
        const speed = CONFIG.speedMin + Math.random() * (CONFIG.speedMax - CONFIG.speedMin);
        const side = Math.floor(Math.random() * 4);
        let x, y, vx, vy;
        const margin = 10;
        switch (side) {
            case 0: // left
                x = -margin; y = Math.random() * getH(); vx = speed; vy = (Math.random() - 0.5) * speed;
                break;
            case 1: // right
                x = getW() + margin; y = Math.random() * getH(); vx = -speed; vy = (Math.random() - 0.5) * speed;
                break;
            case 2: // top
                x = Math.random() * getW(); y = -margin; vx = (Math.random() - 0.5) * speed; vy = speed;
                break;
            default: // bottom
                x = Math.random() * getW(); y = getH() + margin; vx = (Math.random() - 0.5) * speed; vy = -speed;
        }
        state.particles.push({ x, y, vx, vy, r: 4 + Math.random() * 2 });
    }

    function handleInput() {
        const acc = CONFIG.accel;
        if (state.keys.has('arrowleft')) state.player.vx -= acc;
        if (state.keys.has('arrowright')) state.player.vx += acc;
        if (state.keys.has('arrowup')) state.player.vy -= acc;
        if (state.keys.has('arrowdown')) state.player.vy += acc;

        // friction
        state.player.vx *= CONFIG.friction;
        state.player.vy *= CONFIG.friction;
    }

    function update(dt) {
        state.t += dt;
        handleInput();

        // spawn rate (reduzido) aumenta suavemente ao longo do tempo
        if (state.t - state.lastSpawn > Math.max(CONFIG.spawnMinMs, CONFIG.spawnBaseMs - state.t * 0.015)) {
            spawnParticle();
            state.lastSpawn = state.t;
        }

        // move player
        state.player.x += state.player.vx;
        state.player.y += state.player.vy;
        // clamp to bounds
        state.player.x = Math.max(state.player.r, Math.min(getW() - state.player.r, state.player.x));
        state.player.y = Math.max(state.player.r, Math.min(getH() - state.player.r, state.player.y));

        // move particles
        for (const p of state.particles) {
            p.x += p.vx;
            p.y += p.vy;
        }
        // remove offscreen
        state.particles = state.particles.filter(p => p.x >= -20 && p.x <= getW() + 20 && p.y >= -20 && p.y <= getH() + 20);

        // collisions
        for (const p of state.particles) {
            const dx = p.x - state.player.x;
            const dy = p.y - state.player.y;
            const rr = p.r + state.player.r;
            if (dx * dx + dy * dy < rr * rr) {
                state.gameOver = true;
                break;
            }
        }
    }

    // I18N text store
    const i18n = {
        introTitle: 'Clique para Jogar',
        introSub: 'Use as setas do teclado',
        overTitle: 'Game Over',
        overSub: 'Clique para reiniciar',
    };
    // expose i18n setter for languageToggle
    window.MINIGAME_I18N = {
        setTexts: (texts) => {
            Object.assign(i18n, texts);
            if (!state.running && !state.gameOver) drawIntro();
        }
    };

    function draw() {
        const W = canvas.width / dpr, H = canvas.height / dpr;
        ctx.clearRect(0, 0, W, H);
        // tema: aplicar fade quando necessário
        let baseAlpha = 1;
        if (state.themeFadeEndAt) {
            const remaining = state.themeFadeEndAt - performance.now();
            if (remaining > 0) {
                baseAlpha = 1 - Math.max(0, remaining) / 300;
            } else {
                state.themeFadeEndAt = 0;
            }
        }
        ctx.save();
        ctx.globalAlpha = baseAlpha;
        // grid background for tech feel
        ctx.save();
        ctx.globalAlpha = 0.15;
        const step = 16;
        for (let x = 0; x < W; x += step) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.strokeStyle = getColor(); ctx.stroke();
        }
        for (let y = 0; y < H; y += step) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.strokeStyle = getColor(); ctx.stroke();
        }
        ctx.restore();

        // particles
        ctx.fillStyle = getColor();
        for (const p of state.particles) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fill();
        }

        // player
        ctx.beginPath();
        ctx.arc(state.player.x, state.player.y, state.player.r, 0, Math.PI * 2);
        ctx.fillStyle = getPlayerColor();
        ctx.fill();
        ctx.lineWidth = 2;
        ctx.strokeStyle = getAccent();
        ctx.stroke();

        if (state.gameOver) {
            ctx.fillStyle = getAccent();
            ctx.globalAlpha = 1;
            const padding = 12;
            const maxWidth = Math.max(60, (W) - padding * 2);
            // Título
            let titleSize = Math.max(12, Math.floor(H * 0.18));
            titleSize = fitFontSize(i18n.overTitle, titleSize, maxWidth, 12, '700');
            // Subtítulo
            let subSize = Math.max(10, Math.floor(H * 0.12));
            subSize = fitFontSize(i18n.overSub, subSize, maxWidth, 10, '600');
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            const centerY = H / 2;
            ctx.font = `700 ${titleSize}px Inter, sans-serif`;
            ctx.fillText(i18n.overTitle, W / 2, centerY - titleSize * 0.6);
            ctx.font = `600 ${subSize}px Inter, sans-serif`;
            ctx.fillText(i18n.overSub, W / 2, centerY + subSize * 0.2);
        }
        ctx.restore();
    }

    function loop(timestamp) {
        if (!loop.last) loop.last = timestamp;
        const dt = timestamp - loop.last;
        loop.last = timestamp;

        if (!state.gameOver) update(dt);
        draw();

        if (!state.gameOver) {
            req = requestAnimationFrame(loop);
        }
    }

    function getColor() {
        return document.documentElement.classList.contains('dark') ? '#ffffff' : '#000000';
    }
    function getAccent() {
        return document.documentElement.classList.contains('dark') ? '#a3e635' : '#111827';
    }
    function getPlayerColor() {
        // cor distinta para o personagem
        return document.documentElement.classList.contains('dark') ? '#22d3ee' : '#0ea5e9';
    }
    function getW() { return canvas.width / dpr; }
    function getH() { return canvas.height / dpr; }

    // input
    const down = (e) => { if (!state.running) return; state.keys.add((e.key || '').toLowerCase()); };
    const up = (e) => { if (!state.running) return; state.keys.delete((e.key || '').toLowerCase()); };
    window.addEventListener('keydown', down);
    window.addEventListener('keyup', up);
    canvas.addEventListener('mousedown', onPointer);
    canvas.addEventListener('touchstart', onPointer, { passive: true });

    function boost() {
        if (!state.running || state.gameOver) return;
        state.player.vx *= 0.5; state.player.vy *= 0.5;
        // radial push to particles
        for (const p of state.particles) {
            const dx = p.x - state.player.x;
            const dy = p.y - state.player.y;
            const len = Math.hypot(dx, dy) || 1;
            p.vx += (dx / len) * 0.6;
            p.vy += (dy / len) * 0.6;
        }
    }

    function onPointer() {
        if (!state.running && !state.gameOver) {
            startGame();
            return;
        }
        if (state.gameOver) {
            restart();
            return;
        }
        boost();
    }

    function restart() {
        state.particles = [];
        state.player.x = getW() / 2;
        state.player.y = getH() / 2;
        state.player.vx = 0; state.player.vy = 0;
        state.t = 0; state.lastSpawn = 0; state.gameOver = false; state.running = true;
        req = requestAnimationFrame(loop);
    }
    function startGame() {
        state.running = true;
        restart();
    }

    // Intro screen
    function drawIntro(alpha = 1) {
        const W = canvas.width / dpr, H = canvas.height / dpr;
        ctx.clearRect(0, 0, W, H);
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.save();
        ctx.globalAlpha = 0.15;
        const step = 16;
        for (let x = 0; x < W; x += step) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.strokeStyle = getColor(); ctx.stroke();
        }
        for (let y = 0; y < H; y += step) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.strokeStyle = getColor(); ctx.stroke();
        }
        ctx.restore();

        const padding = 16;
        const maxWidth = Math.max(80, W - padding * 2);
        // Duas linhas: título + instrução
        let titleSize = Math.max(12, Math.floor(H * 0.18));
        titleSize = fitFontSize(i18n.introTitle, titleSize, maxWidth, 12, '700');
        let subSize = Math.max(10, Math.floor(H * 0.12));
        subSize = fitFontSize(i18n.introSub, subSize, maxWidth, 10, '600');
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillStyle = getAccent();
        const centerY = H / 2;
        ctx.font = `700 ${titleSize}px Inter, sans-serif`;
        ctx.fillText(i18n.introTitle, W / 2, centerY - titleSize * 0.6);
        ctx.font = `600 ${subSize}px Inter, sans-serif`;
        ctx.fillText(i18n.introSub, W / 2, centerY + subSize * 0.2);
        ctx.restore();
    }

    drawIntro();

    let req = null;

    // return destroy function
    return () => {
        cancelAnimationFrame(req);
        window.removeEventListener('resize', resizeCanvas);
        window.removeEventListener('keydown', down);
        window.removeEventListener('keyup', up);
        canvas.removeEventListener('mousedown', onPointer);
        canvas.removeEventListener('touchstart', onPointer);
    };
}

// ajusta tipografia para caber em maxWidth mantendo mínimo
function fitFontSize(text, targetSize, maxWidth, minSize, weight) {
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    let size = Math.max(minSize, targetSize);
    ctx.font = `${weight} ${size}px Inter, sans-serif`;
    let width = ctx.measureText(text).width;
    if (width > maxWidth) {
        size = Math.max(minSize, Math.floor(size * (maxWidth / width)));
    }
    return size;
}


