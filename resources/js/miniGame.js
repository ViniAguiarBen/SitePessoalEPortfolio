// Mini game: nave esquiva partículas. Setas ou WASD movem, clique/touch gera boost.

export function initMiniGame(canvasId = 'mini-game') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    // Resize to element size
    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = Math.max(200, Math.floor(rect.width));
        canvas.height = Math.max(160, Math.floor(rect.height));
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    const state = {
        player: { x: 60, y: 60, r: 10, vx: 0, vy: 0 },
        keys: new Set(),
        particles: [],
        lastSpawn: 0,
        gameOver: false,
        t: 0
    };

    function spawnParticle() {
        const speed = 1.2 + Math.random() * 1.5;
        const side = Math.floor(Math.random() * 4);
        let x, y, vx, vy;
        const margin = 10;
        switch (side) {
            case 0: // left
                x = -margin; y = Math.random() * canvas.height; vx = speed; vy = (Math.random() - 0.5) * speed;
                break;
            case 1: // right
                x = canvas.width + margin; y = Math.random() * canvas.height; vx = -speed; vy = (Math.random() - 0.5) * speed;
                break;
            case 2: // top
                x = Math.random() * canvas.width; y = -margin; vx = (Math.random() - 0.5) * speed; vy = speed;
                break;
            default: // bottom
                x = Math.random() * canvas.width; y = canvas.height + margin; vx = (Math.random() - 0.5) * speed; vy = -speed;
        }
        state.particles.push({ x, y, vx, vy, r: 4 + Math.random() * 3 });
    }

    function handleInput() {
        const acc = 0.2;
        if (state.keys.has('ArrowLeft') || state.keys.has('a')) state.player.vx -= acc;
        if (state.keys.has('ArrowRight') || state.keys.has('d')) state.player.vx += acc;
        if (state.keys.has('ArrowUp') || state.keys.has('w')) state.player.vy -= acc;
        if (state.keys.has('ArrowDown') || state.keys.has('s')) state.player.vy += acc;

        // friction
        state.player.vx *= 0.95;
        state.player.vy *= 0.95;
    }

    function update(dt) {
        state.t += dt;
        handleInput();

        // spawn rate increases slightly over time
        if (state.t - state.lastSpawn > Math.max(220 - state.t * 0.02, 60)) {
            spawnParticle();
            state.lastSpawn = state.t;
        }

        // move player
        state.player.x += state.player.vx;
        state.player.y += state.player.vy;
        // clamp to bounds
        state.player.x = Math.max(state.player.r, Math.min(canvas.width - state.player.r, state.player.x));
        state.player.y = Math.max(state.player.r, Math.min(canvas.height - state.player.r, state.player.y));

        // move particles
        for (const p of state.particles) {
            p.x += p.vx;
            p.y += p.vy;
        }
        // remove offscreen
        state.particles = state.particles.filter(p => p.x >= -20 && p.x <= canvas.width + 20 && p.y >= -20 && p.y <= canvas.height + 20);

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

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        // grid background for tech feel
        ctx.save();
        ctx.globalAlpha = 0.15;
        const step = 16;
        for (let x = 0; x < canvas.width; x += step) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, canvas.height); ctx.strokeStyle = getColor(); ctx.stroke();
        }
        for (let y = 0; y < canvas.height; y += step) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(canvas.width, y); ctx.strokeStyle = getColor(); ctx.stroke();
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
        ctx.fillStyle = getAccent();
        ctx.fill();

        if (state.gameOver) {
            ctx.fillStyle = getAccent();
            ctx.globalAlpha = 0.9;
            ctx.font = 'bold 16px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('Game Over — clique para reiniciar', canvas.width / 2, canvas.height / 2);
            ctx.globalAlpha = 1;
        }
    }

    function loop(timestamp) {
        if (!loop.last) loop.last = timestamp;
        const dt = timestamp - loop.last;
        loop.last = timestamp;

        if (!state.gameOver) update(dt);
        draw();

        req = requestAnimationFrame(loop);
    }

    function getColor() {
        return document.documentElement.classList.contains('dark') ? '#ffffff' : '#000000';
    }
    function getAccent() {
        return document.documentElement.classList.contains('dark') ? '#a3e635' : '#111827';
    }

    // input
    const down = (e) => state.keys.add((e.key || '').toLowerCase());
    const up = (e) => state.keys.delete((e.key || '').toLowerCase());
    window.addEventListener('keydown', down);
    window.addEventListener('keyup', up);
    canvas.addEventListener('mousedown', boost);
    canvas.addEventListener('touchstart', boost, { passive: true });

    function boost() {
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

    function restart() {
        state.particles = [];
        state.player.x = canvas.width / 2;
        state.player.y = canvas.height / 2;
        state.player.vx = 0; state.player.vy = 0;
        state.t = 0; state.lastSpawn = 0; state.gameOver = false;
    }
    canvas.addEventListener('click', () => { if (state.gameOver) restart(); });

    let req = requestAnimationFrame(loop);

    // return destroy function
    return () => {
        cancelAnimationFrame(req);
        window.removeEventListener('resize', resizeCanvas);
        window.removeEventListener('keydown', down);
        window.removeEventListener('keyup', up);
        canvas.removeEventListener('mousedown', boost);
        canvas.removeEventListener('touchstart', boost);
    };
}


