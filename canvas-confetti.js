/**
 * Custom Lightweight Canvas Confetti Generator
 * Fully offline-capable, highly performant
 */
window.confetti = function(options = {}) {
    const canvas = document.createElement('canvas');
    canvas.style.position = 'fixed';
    canvas.style.top = '0';
    canvas.style.left = '0';
    canvas.style.width = '100vw';
    canvas.style.height = '100vh';
    canvas.style.pointerEvents = 'none';
    canvas.style.zIndex = '99999';
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });

    const colors = options.colors || ['#ff7597', '#ffd3e0', '#ff4081', '#e2d4f7', '#7a54b3', '#fff'];
    const particleCount = options.particleCount || 150;
    const particles = [];

    // Initialize particles
    for (let i = 0; i < particleCount; i++) {
        particles.push({
            x: width / 2 + (Math.random() - 0.5) * 50,
            y: height / 2 + 50,
            vx: (Math.random() - 0.5) * 15,
            vy: -Math.random() * 20 - 5,
            gravity: 0.4,
            drag: 0.97,
            rotation: Math.random() * 360,
            rotationSpeed: (Math.random() - 0.5) * 10,
            color: colors[Math.floor(Math.random() * colors.length)],
            width: Math.random() * 8 + 6,
            height: Math.random() * 12 + 8,
            opacity: 1
        });
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);
        let active = false;

        particles.forEach(p => {
            if (p.opacity <= 0) return;
            active = true;

            p.vx *= p.drag;
            p.vy *= p.drag;
            p.vy += p.gravity;
            p.x += p.vx;
            p.y += p.vy;
            p.rotation += p.rotationSpeed;
            p.opacity -= 0.008;

            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate((p.rotation * Math.PI) / 180);
            ctx.globalAlpha = Math.max(0, p.opacity);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.width / 2, -p.height / 2, p.width, p.height);
            ctx.restore();
        });

        if (active) {
            requestAnimationFrame(animate);
        } else {
            canvas.remove();
        }
    }

    animate();
};
