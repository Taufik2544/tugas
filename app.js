/**
 * Romantic Web Application Core JavaScript
 */

document.addEventListener("DOMContentLoaded", () => {
    // 1. Loading Screen Fade Out
    const loader = document.getElementById("loading-screen");
    if (loader) {
        window.addEventListener("load", () => {
            setTimeout(() => {
                loader.classList.add("fade-out");
            }, 800); // Allow loading animation to pulse a bit
        });
    }

    // 2. Falling Hearts Canvas Animation
    initHeartsRain();

    // 3. Audio & Reveal Page Logic
    const audio = document.getElementById("romantic-audio");
    const audioBtn = document.getElementById("audio-toggle");
    const openBtn = document.getElementById("open-btn");
    const contentSection = document.getElementById("content-section");
    const heroSection = document.querySelector(".hero-section");

    // Audio Play/Pause Button
    if (audioBtn && audio) {
        audioBtn.addEventListener("click", () => {
            if (audio.paused) {
                audio.play();
                audioBtn.innerHTML = '🔊';
                audioBtn.classList.remove("muted");
            } else {
                audio.pause();
                audioBtn.innerHTML = '🔇';
                audioBtn.classList.add("muted");
            }
        });
    }

    // Reveal Button ("Klik untuk Membuka Pesan")
    if (openBtn) {
        openBtn.addEventListener("click", () => {
            // Play audio (bypasses browser autoplay restrictions)
            if (audio) {
                audio.play().then(() => {
                    if (audioBtn) {
                        audioBtn.innerHTML = '🔊';
                        audioBtn.classList.remove("muted");
                    }
                }).catch(err => console.log("Audio play blocked: ", err));
            }

            // Scroll down to content
            contentSection.style.display = "block";
            setTimeout(() => {
                contentSection.style.opacity = "1";
                // Smooth scroll
                contentSection.scrollIntoView({ behavior: 'smooth' });
                // Initialize typing effect
                startTypingLetter();
            }, 100);

            // Hide the open button to clean UI
            openBtn.style.display = "none";
        });
    }

    // 4. Count-up Timer (Since relationship_start_date)
    initCountdownTimer();

    // 5. Playful "Kita Berteman Dulu 😊" Teleporting Button
    initTeleportingButton();

    // 6. "Aku Mau ❤️" Proposal Acceptance
    initProposalAcceptance();

    // 7. Guestbook Submission AJAX
    initGuestbookSubmission();
});

/**
 * 2. Hearts Rain Canvas
 */
function initHeartsRain() {
    const canvas = document.getElementById("hearts-canvas");
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    window.addEventListener("resize", () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    });

    const heartEmojis = ["❤️", "💖", "💝", "💕", "🌸", "✨", "💜", "💗"];
    const hearts = [];
    const maxHearts = 40;

    class Heart {
        constructor() {
            this.reset();
            this.y = Math.random() * height; // Start at random Y initially
        }

        reset() {
            this.x = Math.random() * width;
            this.y = -20;
            this.size = Math.random() * 15 + 12;
            this.speedY = Math.random() * 1.5 + 1;
            this.speedX = (Math.random() - 0.5) * 0.5;
            this.emoji = heartEmojis[Math.floor(Math.random() * heartEmojis.length)];
            this.opacity = Math.random() * 0.5 + 0.4;
            this.rotation = Math.random() * 360;
            this.rotationSpeed = (Math.random() - 0.5) * 1;
        }

        update() {
            this.y += this.speedY;
            this.x += this.speedX;
            this.rotation += this.rotationSpeed;

            // Reset when falling out of bounds
            if (this.y > height + 20 || this.x < -20 || this.x > width + 20) {
                this.reset();
            }
        }

        draw() {
            ctx.save();
            ctx.translate(this.x, this.y);
            ctx.rotate((this.rotation * Math.PI) / 180);
            ctx.globalAlpha = this.opacity;
            ctx.font = `${this.size}px serif`;
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText(this.emoji, 0, 0);
            ctx.restore();
        }
    }

    // Populate
    for (let i = 0; i < maxHearts; i++) {
        hearts.push(new Heart());
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);
        hearts.forEach(heart => {
            heart.update();
            heart.draw();
        });
        requestAnimationFrame(animate);
    }

    animate();
}

/**
 * 4. Count-up Timer (Time passed since meeting date)
 */
function initCountdownTimer() {
    const timerContainer = document.getElementById("countdown-timer");
    if (!timerContainer) return;

    const startDateStr = timerContainer.getAttribute("data-start");
    const startDate = new Date(startDateStr);

    function updateTimer() {
        const now = new Date();
        const diffMs = now - startDate;

        if (diffMs < 0) {
            // Future date fallback (just show zeros)
            document.getElementById("years").innerText = "0";
            document.getElementById("days").innerText = "0";
            document.getElementById("hours").innerText = "0";
            document.getElementById("minutes").innerText = "0";
            document.getElementById("seconds").innerText = "0";
            return;
        }

        // Years calculation (rough estimation for visual pleasing)
        const msPerYear = 1000 * 60 * 60 * 24 * 365.25;
        const years = Math.floor(diffMs / msPerYear);
        const remainingMs = diffMs % msPerYear;

        const days = Math.floor(remainingMs / (1000 * 60 * 60 * 24));
        const hours = Math.floor((remainingMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((remainingMs % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((remainingMs % (1000 * 60)) / 1000);

        document.getElementById("years").innerText = years;
        document.getElementById("days").innerText = days;
        document.getElementById("hours").innerText = hours;
        document.getElementById("minutes").innerText = minutes;
        document.getElementById("seconds").innerText = seconds;
    }

    updateTimer();
    setInterval(updateTimer, 1000);
}

/**
 * 5. Digital Envelope & Typing Animation
 */
let typingStarted = false;
function startTypingLetter() {
    if (typingStarted) return;
    const letterEl = document.getElementById("letter-text");
    if (!letterEl) return;

    const fullText = letterEl.getAttribute("data-text");
    letterEl.innerHTML = '<span class="typing-cursor"></span>';
    typingStarted = true;

    let index = 0;
    const cursor = letterEl.querySelector(".typing-cursor");

    function type() {
        if (index < fullText.length) {
            // Insert character before the cursor
            cursor.insertAdjacentHTML("beforebegin", sanitizeChar(fullText.charAt(index)));
            index++;
            // Randomized speed for realistic typing feel (30ms to 70ms)
            setTimeout(type, Math.random() * 40 + 30);
        }
    }

    // Small helper to escape html chars safely during typing
    function sanitizeChar(char) {
        if (char === '<') return '&lt;';
        if (char === '>') return '&gt;';
        if (char === '&') return '&amp;';
        return char;
    }

    // Small delay before typing begins
    setTimeout(type, 500);
}

/**
 * 6. Playful Teleporting Rejection Button
 */
function initTeleportingButton() {
    const noBtn = document.getElementById("btn-no");
    const container = document.getElementById("proposal-card");

    if (!noBtn || !container) return;

    // Movement logic
    const teleport = (e) => {
        // Prevent click if we can teleport
        e.preventDefault();

        // Calculate maximum bounds relative to viewport
        const btnRect = noBtn.getBoundingClientRect();
        const containerRect = container.getBoundingClientRect();

        // Random X/Y inside or near the proposal card (ensuring it stays reachable but dodges cursor)
        const maxX = window.innerWidth - btnRect.width - 20;
        const maxY = window.innerHeight - btnRect.height - 20;

        // Teleport to absolute page coordinates
        let newX = Math.random() * (maxX - 20) + 10;
        let newY = Math.random() * (maxY - 20) + 10;

        // Ensure it doesn't teleport too far from where the user can see, but far enough from the cursor
        noBtn.style.position = "fixed";
        noBtn.style.left = `${newX}px`;
        noBtn.style.top = `${newY}px`;
    };

    // Teleport on hover (desktop) or touchstart (mobile)
    noBtn.addEventListener("mouseenter", teleport);
    noBtn.addEventListener("touchstart", teleport);

    // Fallback if they click/tap anyway
    noBtn.addEventListener("click", (e) => {
        e.preventDefault();
        alert("Eitss.. Gak bisa pilih ini! Coba pikir-pikir lagi deh 😜");
    });
}

/**
 * 7. Proposal Acceptance
 */
function initProposalAcceptance() {
    const yesBtn = document.getElementById("btn-yes");
    const proposalCard = document.getElementById("proposal-card");

    if (!yesBtn || !proposalCard) return;

    yesBtn.addEventListener("click", () => {
        // 1. Confetti Burst
        if (window.confetti) {
            // Multiple bursts
            window.confetti({ particleCount: 150 });
            setTimeout(() => window.confetti({ particleCount: 100 }), 300);
            setTimeout(() => window.confetti({ particleCount: 80 }), 600);
        }

        // 2. Update DB with AJAX
        fetch("submit_response.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "response=ACCEPTED"
        })
        .then(res => res.json())
        .then(data => {
            console.log("Response saved: ", data);
        })
        .catch(err => console.error("Error saving response: ", err));

        // 3. UI Transition
        proposalCard.style.transform = "scale(0.8)";
        proposalCard.style.opacity = "0";

        setTimeout(() => {
            proposalCard.innerHTML = `
                <div class="text-center py-4" data-aos="zoom-in">
                    <div style="font-size: 5rem; margin-bottom: 20px;">💖</div>
                    <h2 class="romantic-font text-pink mb-3" style="color: #e04d72; font-weight: 700;">
                        Terima kasih sudah menerima perasaanku ❤️
                    </h2>
                    <p class="lead" style="color: #7a54b3;">
                        Hari ini akan selalu menjadi hari yang paling indah dan bahagia untuk kita berdua.
                    </p>
                </div>
            `;
            proposalCard.style.transform = "scale(1)";
            proposalCard.style.opacity = "1";
        }, 400);
    });
}

/**
 * 8. Guestbook Submission AJAX
 */
function initGuestbookSubmission() {
    const form = document.getElementById("guestbook-form");
    const list = document.getElementById("guestbook-list");
    const emptyMsg = document.getElementById("guestbook-empty");

    if (!form || !list) return;

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const nameInput = document.getElementById("gb-name");
        const msgInput = document.getElementById("gb-message");

        const name = nameInput.value.trim();
        const message = msgInput.value.trim();

        if (name === "" || message === "") {
            alert("Nama dan pesan tidak boleh kosong ya! 🌸");
            return;
        }

        // Submit via AJAX
        fetch("submit_guestbook.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `name=${encodeURIComponent(name)}&message=${encodeURIComponent(message)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                // Clear inputs
                nameInput.value = "";
                msgInput.value = "";

                // Remove empty placeholder
                if (emptyMsg) emptyMsg.remove();

                // Create new bubble structure
                const newBubble = document.createElement("div");
                newBubble.className = "message-bubble";
                newBubble.style.opacity = "0";
                newBubble.style.transform = "translateY(20px)";
                newBubble.innerHTML = `
                    <div>
                        <span class="message-author">${escapeHTML(data.data.name)}</span>
                        <span class="message-time">${escapeHTML(data.data.created_at)}</span>
                    </div>
                    <div class="message-text">${escapeHTML(data.data.message)}</div>
                `;

                // Prepend to list
                list.insertBefore(newBubble, list.firstChild);

                // Trigger animation
                setTimeout(() => {
                    newBubble.style.transition = "all 0.5s ease";
                    newBubble.style.opacity = "1";
                    newBubble.style.transform = "translateY(0)";
                }, 50);

                // Show success confetti or simple cute alert
                if (window.confetti) {
                    window.confetti({ particleCount: 30, colors: ['#ff7597', '#fff'] });
                }
            } else {
                alert(data.message || "Gagal mengirim pesan. Silakan coba lagi.");
            }
        })
        .catch(err => {
            console.error("AJAX Error: ", err);
            alert("Terjadi kesalahan jaringan.");
        });
    });
}

/**
 * Escapes HTML characters for output in JavaScript.
 */
function escapeHTML(str) {
    return str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
