/**
 * Interactive Love Games Hub + 4 Real Playable Mini-Games:
 * A. How Well Do You Know Me? (Quiz)
 * B. Memory Match (3D Card Flip)
 * C. Catch The Hearts (Canvas Arcade)
 * D. Our Love Puzzle (Photo Swap Puzzle)
 */

const BEST_KEYS = {
    quiz: 'anniversary_best_quiz',
    memory: 'anniversary_best_memory',
    catch: 'anniversary_best_catch',
    puzzle: 'anniversary_best_puzzle',
};

function updateHubBadges() {
    const setBadge = (key, text) => {
        const el = document.querySelector(`[data-game-best="${key}"]`);
        if (el && text) {
            el.textContent = text;
        }
    };

    const bestQuiz = localStorage.getItem(BEST_KEYS.quiz);
    if (bestQuiz) setBadge('best-quiz', `Best: ${bestQuiz}`);

    const bestMemory = localStorage.getItem(BEST_KEYS.memory);
    if (bestMemory) setBadge('best-memory', `Best: ${bestMemory} moves`);

    const bestCatch = localStorage.getItem(BEST_KEYS.catch);
    if (bestCatch) setBadge('best-catch', `Best: ${bestCatch} pts`);

    const bestPuzzle = localStorage.getItem(BEST_KEYS.puzzle);
    if (bestPuzzle) setBadge('best-puzzle', `Best: ${bestPuzzle} moves`);
}

/* --------------------------------------------------------------------------
   A. HOW WELL DO YOU KNOW ME? (Quiz)
   -------------------------------------------------------------------------- */
function initQuizGame(quizConfig) {
    const root = document.getElementById('game-quiz-root');
    if (!root || !quizConfig?.questions?.length) {
        return () => {};
    }

    const questions = quizConfig.questions;
    const scoreBadge = document.getElementById('quiz-score-badge');
    const progressBar = document.getElementById('quiz-progress-bar');
    const stageEl = document.getElementById('quiz-stage');
    const counterEl = document.getElementById('quiz-counter');
    const questionEl = document.getElementById('quiz-question-text');
    const optionsEl = document.getElementById('quiz-options-list');
    const feedbackBox = document.getElementById('quiz-feedback-box');
    const feedbackTitle = document.getElementById('quiz-feedback-title');
    const feedbackNote = document.getElementById('quiz-feedback-note');
    const nextBtn = document.getElementById('quiz-next-btn');

    const resultScreen = document.getElementById('quiz-result-screen');
    const resultHeadline = document.getElementById('quiz-result-headline');
    const resultScoreText = document.getElementById('quiz-result-score-text');
    const resultMsg = document.getElementById('quiz-result-message');
    const restartBtn = document.getElementById('quiz-restart-btn');

    let index = 0;
    let score = 0;
    let answered = false;

    const renderQuestion = () => {
        answered = false;
        const q = questions[index];
        counterEl.textContent = `Question ${index + 1} of ${questions.length}`;
        questionEl.textContent = q.question;
        scoreBadge.textContent = `${score} / ${questions.length}`;
        progressBar.style.width = `${((index / questions.length) * 100).toFixed(0)}%`;
        feedbackBox.classList.add('hidden');
        nextBtn.textContent = index === questions.length - 1 ? 'See Our Score ♥' : 'Next Question →';

        optionsEl.innerHTML = '';
        q.options.forEach((optText, optIdx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left px-5 py-3.5 rounded-2xl bg-white/85 hover:bg-rose-50 border border-rose-200/80 text-sm sm:text-base font-medium text-[#472341] transition-all shadow-xs hover:shadow-sm active:scale-[0.99]';
            btn.textContent = optText;
            btn.addEventListener('click', () => handleAnswer(optIdx, btn));
            optionsEl.appendChild(btn);
        });
    };

    const handleAnswer = (selectedIdx, clickedBtn) => {
        if (answered) {
            return;
        }
        answered = true;
        const q = questions[index];
        const isCorrect = selectedIdx === q.correct_index;

        if (isCorrect) {
            score += 1;
        }
        scoreBadge.textContent = `${score} / ${questions.length}`;

        const allBtns = optionsEl.querySelectorAll('button');
        allBtns.forEach((b, idx) => {
            b.disabled = true;
            if (idx === q.correct_index) {
                b.classList.remove('bg-white/85', 'border-rose-200/80');
                b.classList.add('bg-emerald-50', 'border-emerald-400', 'text-emerald-800');
            } else if (b === clickedBtn && !isCorrect) {
                b.classList.remove('bg-white/85', 'border-rose-200/80');
                b.classList.add('bg-rose-100', 'border-rose-400', 'text-rose-800');
            }
        });

        feedbackTitle.textContent = isCorrect ? 'Spot on! You know my heart ♥' : 'Close enough—and still adorable!';
        feedbackNote.textContent = q.reaction || '';
        feedbackBox.classList.remove('hidden');
    };

    const showResults = () => {
        progressBar.style.width = '100%';
        stageEl.classList.add('hidden');
        resultScreen.classList.remove('hidden');

        const pct = Math.round((score / questions.length) * 100);
        resultScoreText.textContent = `You scored ${score} out of ${questions.length} (${pct}%)`;

        if (pct === 100) {
            resultHeadline.textContent = 'Soulmate Level Unlocked!';
            resultMsg.textContent = 'You remembered every single detail—proof of how deeply you pay attention to all the little things that make us, us.';
        } else if (pct >= 60) {
            resultHeadline.textContent = 'You Know Me So Well!';
            resultMsg.textContent = 'Every conversation and shared smile shows right here. Let us keep discovering even more favorite things together.';
        } else {
            resultHeadline.textContent = 'More Dates Needed!';
            resultMsg.textContent = 'That just gives us the sweetest excuse to spend even more late nights talking, laughing, and learning everything about each other.';
        }

        const prevBest = parseInt(localStorage.getItem(BEST_KEYS.quiz)?.split('/')[0] || '0', 10);
        if (score >= prevBest) {
            localStorage.setItem(BEST_KEYS.quiz, `${score}/${questions.length}`);
            updateHubBadges();
        }
    };

    const onNext = () => {
        if (index < questions.length - 1) {
            index += 1;
            renderQuestion();
        } else {
            showResults();
        }
    };

    const onRestart = () => {
        index = 0;
        score = 0;
        stageEl.classList.remove('hidden');
        resultScreen.classList.add('hidden');
        renderQuestion();
    };

    nextBtn?.addEventListener('click', onNext);
    restartBtn?.addEventListener('click', onRestart);
    renderQuestion();

    return () => {
        nextBtn?.removeEventListener('click', onNext);
        restartBtn?.removeEventListener('click', onRestart);
    };
}

/* --------------------------------------------------------------------------
   B. MEMORY MATCH (3D Card Flip)
   -------------------------------------------------------------------------- */
function initMemoryGame(memoryConfig) {
    const root = document.getElementById('game-memory-root');
    const board = document.getElementById('memory-board');
    if (!root || !board || !memoryConfig?.cards?.length) {
        return () => {};
    }

    const movesEl = document.getElementById('memory-moves');
    const timerEl = document.getElementById('memory-timer');
    const pairsEl = document.getElementById('memory-pairs');
    const winBanner = document.getElementById('memory-win-banner');
    const winSummary = document.getElementById('memory-win-summary');
    const restartBtn = document.getElementById('memory-restart-btn');
    const playAgainBtn = document.getElementById('memory-play-again-btn');
    const sizeBtns = root.querySelectorAll('[data-memory-size]');

    let pairCount = 8;
    let flipped = [];
    let matchedCount = 0;
    let moves = 0;
    let locked = false;
    let secondsElapsed = 0;
    let intervalId = null;
    let timerStarted = false;

    const formatTime = (s) => {
        const m = String(Math.floor(s / 60)).padStart(2, '0');
        const sec = String(s % 60).padStart(2, '0');
        return `${m}:${sec}`;
    };

    const stopTimer = () => {
        if (intervalId) {
            window.clearInterval(intervalId);
            intervalId = null;
        }
    };

    const startTimer = () => {
        if (timerStarted) {
            return;
        }
        timerStarted = true;
        intervalId = window.setInterval(() => {
            secondsElapsed += 1;
            timerEl.textContent = formatTime(secondsElapsed);
        }, 1000);
    };

    const setupBoard = () => {
        stopTimer();
        flipped = [];
        matchedCount = 0;
        moves = 0;
        locked = false;
        secondsElapsed = 0;
        timerStarted = false;

        movesEl.textContent = '0';
        timerEl.textContent = '00:00';
        pairsEl.textContent = `0 / ${pairCount}`;
        winBanner.classList.add('hidden');

        const selected = memoryConfig.cards.slice(0, pairCount);
        const deck = [...selected, ...selected];
        for (let i = deck.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [deck[i], deck[j]] = [deck[j], deck[i]];
        }

        board.innerHTML = '';
        deck.forEach((cardData) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'memory-card-btn aspect-square w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400 rounded-2xl';
            btn.dataset.cardId = cardData.id;
            btn.setAttribute('aria-label', `Memory card ${cardData.label}`);

            btn.innerHTML = `
                <div class="memory-card-inner rounded-2xl">
                    <div class="memory-card-face rounded-2xl bg-gradient-to-br from-rose-400 via-pink-400 to-purple-400 text-white shadow-md flex flex-col items-center justify-center border-2 border-white/80">
                        <span class="text-2xl sm:text-3xl drop-shadow">♥</span>
                        <span class="mt-1 text-[10px] uppercase tracking-widest opacity-85">Memory</span>
                    </div>
                    <div class="memory-card-face memory-card-front rounded-2xl bg-white p-2 shadow-lg border border-rose-200 flex flex-col items-center justify-between overflow-hidden">
                        <img src="${cardData.image}" alt="${cardData.label}" class="w-full h-3/4 object-cover rounded-xl">
                        <span class="text-[10px] sm:text-xs font-serif font-semibold text-[#4b2342] truncate w-full text-center pt-1">${cardData.label}</span>
                    </div>
                </div>
            `;

            btn.addEventListener('click', () => handleFlip(btn));
            board.appendChild(btn);
        });
    };

    const handleFlip = (btn) => {
        if (locked || btn.classList.contains('is-flipped') || btn.classList.contains('is-matched')) {
            return;
        }
        startTimer();
        btn.classList.add('is-flipped');
        flipped.push(btn);

        if (flipped.length < 2) {
            return;
        }

        moves += 1;
        movesEl.textContent = String(moves);

        const [first, second] = flipped;
        if (first.dataset.cardId === second.dataset.cardId) {
            first.classList.add('is-matched');
            second.classList.add('is-matched');
            flipped = [];
            matchedCount += 1;
            pairsEl.textContent = `${matchedCount} / ${pairCount}`;

            if (matchedCount === pairCount) {
                stopTimer();
                winSummary.textContent = `Completed ${pairCount} pairs in ${moves} moves and ${formatTime(secondsElapsed)}!`;
                winBanner.classList.remove('hidden');

                const prevBest = parseInt(localStorage.getItem(BEST_KEYS.memory) || '9999', 10);
                if (moves < prevBest) {
                    localStorage.setItem(BEST_KEYS.memory, String(moves));
                    updateHubBadges();
                }
            }
        } else {
            locked = true;
            window.setTimeout(() => {
                first.classList.remove('is-flipped');
                second.classList.remove('is-flipped');
                flipped = [];
                locked = false;
            }, 720);
        }
    };

    const onSizeClick = (e) => {
        const btn = e.currentTarget;
        pairCount = parseInt(btn.dataset.memorySize || '8', 10);
        sizeBtns.forEach((b) => {
            const active = b === btn;
            b.className = active
                ? 'memory-size-btn px-3.5 py-1.5 rounded-full text-xs font-medium bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-sm transition'
                : 'memory-size-btn px-3.5 py-1.5 rounded-full text-xs font-medium text-[#6e4666] transition';
        });
        setupBoard();
    };

    sizeBtns.forEach((b) => b.addEventListener('click', onSizeClick));
    restartBtn?.addEventListener('click', setupBoard);
    playAgainBtn?.addEventListener('click', setupBoard);

    setupBoard();

    return () => {
        stopTimer();
        sizeBtns.forEach((b) => b.removeEventListener('click', onSizeClick));
        restartBtn?.removeEventListener('click', setupBoard);
        playAgainBtn?.removeEventListener('click', setupBoard);
    };
}

/* --------------------------------------------------------------------------
   C. CATCH THE HEARTS (Canvas Arcade)
   -------------------------------------------------------------------------- */
function initCatchGame(catchConfig) {
    const root = document.getElementById('game-catch-root');
    const canvas = document.getElementById('catch-canvas');
    if (!root || !canvas) {
        return () => {};
    }

    const ctx = canvas.getContext('2d');
    const scoreEl = document.getElementById('catch-score');
    const timerEl = document.getElementById('catch-timer');
    const overlay = document.getElementById('catch-overlay');
    const overlayTitle = document.getElementById('catch-overlay-title');
    const overlayDesc = document.getElementById('catch-overlay-desc');
    const startBtn = document.getElementById('catch-start-btn');
    const leftBtn = document.getElementById('catch-left-btn');
    const rightBtn = document.getElementById('catch-right-btn');

    const roundSeconds = Number(catchConfig?.duration_seconds || 30);
    const W = canvas.width;
    const H = canvas.height;

    let running = false;
    let rafId = null;
    let countdownId = null;
    let spawnTimer = 0;
    let lastTs = 0;
    let timeLeft = roundSeconds;
    let score = 0;

    const player = { x: W / 2, y: H - 46, width: 92, height: 34, speed: 470 };
    const keys = { left: false, right: false };
    let items = [];
    let popups = [];

    const drawHeart = (x, y, size, color) => {
        ctx.save();
        ctx.translate(x, y);
        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.moveTo(0, size * 0.35);
        ctx.bezierCurveTo(-size * 0.5, -size * 0.35, -size, size * 0.15, 0, size);
        ctx.bezierCurveTo(size, size * 0.15, size * 0.5, -size * 0.35, 0, size * 0.35);
        ctx.fill();
        ctx.restore();
    };

    const drawStar = (x, y, r, color) => {
        ctx.save();
        ctx.translate(x, y);
        ctx.fillStyle = color;
        ctx.beginPath();
        for (let i = 0; i < 5; i++) {
            const angle = (i * 4 * Math.PI) / 5 - Math.PI / 2;
            const px = Math.cos(angle) * r;
            const py = Math.sin(angle) * r;
            if (i === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
        ctx.fill();
        ctx.restore();
    };

    const drawScene = () => {
        ctx.clearRect(0, 0, W, H);

        // Soft twinkling sky dots
        ctx.fillStyle = 'rgba(255, 240, 248, 0.35)';
        for (let i = 0; i < 16; i++) {
            const sx = ((i * 113) % (W - 40)) + 20;
            const sy = ((i * 67) % (H - 120)) + 20;
            ctx.beginPath();
            ctx.arc(sx, sy, (i % 3) + 1, 0, Math.PI * 2);
            ctx.fill();
        }

        // Falling hearts / stars
        items.forEach((it) => {
            if (it.kind === 'star') {
                drawStar(it.x, it.y, it.size, '#fde68a');
            } else {
                drawHeart(it.x, it.y - it.size * 0.4, it.size, it.kind === 'bonus' ? '#f43f5e' : '#f9a8d4');
            }
        });

        // Catcher romantic basket / couple emblem
        const px = player.x;
        const py = player.y;
        ctx.save();
        ctx.fillStyle = 'rgba(255, 245, 250, 0.94)';
        ctx.shadowColor = 'rgba(244, 114, 182, 0.55)';
        ctx.shadowBlur = 14;
        ctx.beginPath();
        ctx.roundRect(px - player.width / 2, py, player.width, player.height, 17);
        ctx.fill();
        ctx.restore();

        drawHeart(px, py + 7, 15, '#e11d48');

        // Score popups
        popups.forEach((p) => {
            ctx.save();
            ctx.globalAlpha = Math.max(0, p.alpha);
            ctx.fillStyle = p.color;
            ctx.font = 'bold 18px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(p.text, p.x, p.y);
            ctx.restore();
        });
    };

    const spawnItem = () => {
        const roll = Math.random();
        const kind = roll > 0.85 ? 'star' : roll > 0.65 ? 'bonus' : 'heart';
        items.push({
            x: 34 + Math.random() * (W - 68),
            y: -20,
            vy: 155 + Math.random() * 125,
            sway: (Math.random() - 0.5) * 35,
            size: kind === 'star' ? 16 : 18,
            points: kind === 'star' ? 3 : kind === 'bonus' ? 2 : 1,
            kind,
        });
    };

    const endGame = () => {
        running = false;
        if (rafId) cancelAnimationFrame(rafId);
        if (countdownId) clearInterval(countdownId);

        const prevBest = parseInt(localStorage.getItem(BEST_KEYS.catch) || '0', 10);
        if (score > prevBest) {
            localStorage.setItem(BEST_KEYS.catch, String(score));
            updateHubBadges();
        }

        overlayTitle.textContent = `You Caught ${score} Hearts! ♥`;
        overlayDesc.textContent = score >= 25
            ? 'Your reflexes are amazing—and my heart is completely yours!'
            : 'Every single heart caught is another sweet memory added to our collection.';
        startBtn.textContent = 'Play Again';
        overlay.classList.remove('hidden');
    };

    const loop = (ts) => {
        if (!running) {
            return;
        }
        const dt = Math.min(0.05, (ts - lastTs) / 1000 || 0.016);
        lastTs = ts;

        if (keys.left) player.x -= player.speed * dt;
        if (keys.right) player.x += player.speed * dt;
        player.x = Math.max(player.width / 2 + 10, Math.min(W - player.width / 2 - 10, player.x));

        spawnTimer += dt;
        if (spawnTimer >= 0.45) {
            spawnTimer = 0;
            spawnItem();
        }

        const remaining = [];
        items.forEach((it) => {
            it.y += it.vy * dt;
            it.x += it.sway * dt;

            const caughtX = Math.abs(it.x - player.x) <= player.width * 0.56;
            const caughtY = it.y >= player.y - 8 && it.y <= player.y + player.height + 10;

            if (caughtX && caughtY) {
                score += it.points;
                scoreEl.textContent = String(score);
                popups.push({
                    x: it.x,
                    y: player.y - 10,
                    text: `+${it.points}`,
                    color: it.kind === 'star' ? '#fde68a' : '#ffd1e4',
                    alpha: 1,
                });
            } else if (it.y < H + 30) {
                remaining.push(it);
            }
        });
        items = remaining;

        popups = popups
            .map((p) => ({ ...p, y: p.y - 45 * dt, alpha: p.alpha - 1.5 * dt }))
            .filter((p) => p.alpha > 0);

        drawScene();
        rafId = requestAnimationFrame(loop);
    };

    const startGame = () => {
        score = 0;
        timeLeft = roundSeconds;
        items = [];
        popups = [];
        player.x = W / 2;
        scoreEl.textContent = '0';
        timerEl.textContent = `${timeLeft}s`;
        overlay.classList.add('hidden');

        running = true;
        lastTs = performance.now();
        if (countdownId) clearInterval(countdownId);
        countdownId = window.setInterval(() => {
            timeLeft -= 1;
            timerEl.textContent = `${Math.max(0, timeLeft)}s`;
            if (timeLeft <= 0) {
                endGame();
            }
        }, 1000);

        rafId = requestAnimationFrame(loop);
    };

    const onKeyDown = (e) => {
        if (e.key === 'ArrowLeft' || e.key === 'a' || e.key === 'A') keys.left = true;
        if (e.key === 'ArrowRight' || e.key === 'd' || e.key === 'D') keys.right = true;
    };
    const onKeyUp = (e) => {
        if (e.key === 'ArrowLeft' || e.key === 'a' || e.key === 'A') keys.left = false;
        if (e.key === 'ArrowRight' || e.key === 'd' || e.key === 'D') keys.right = false;
    };

    const onPointerMove = (e) => {
        if (!running) return;
        const rect = canvas.getBoundingClientRect();
        const scaleX = W / rect.width;
        const x = (e.clientX - rect.left) * scaleX;
        player.x = Math.max(player.width / 2 + 10, Math.min(W - player.width / 2 - 10, x));
    };

    const bindHold = (btn, dir) => {
        if (!btn) return () => {};
        const down = (e) => { e.preventDefault(); keys[dir] = true; };
        const up = () => { keys[dir] = false; };
        btn.addEventListener('pointerdown', down);
        btn.addEventListener('pointerup', up);
        btn.addEventListener('pointerleave', up);
        btn.addEventListener('pointercancel', up);
        return () => {
            btn.removeEventListener('pointerdown', down);
            btn.removeEventListener('pointerup', up);
            btn.removeEventListener('pointerleave', up);
            btn.removeEventListener('pointercancel', up);
        };
    };

    const unbindLeft = bindHold(leftBtn, 'left');
    const unbindRight = bindHold(rightBtn, 'right');

    startBtn?.addEventListener('click', startGame);
    window.addEventListener('keydown', onKeyDown);
    window.addEventListener('keyup', onKeyUp);
    canvas.addEventListener('pointermove', onPointerMove);

    drawScene();

    return () => {
        running = false;
        if (rafId) cancelAnimationFrame(rafId);
        if (countdownId) clearInterval(countdownId);
        startBtn?.removeEventListener('click', startGame);
        window.removeEventListener('keydown', onKeyDown);
        window.removeEventListener('keyup', onKeyUp);
        canvas.removeEventListener('pointermove', onPointerMove);
        unbindLeft();
        unbindRight();
    };
}

/* --------------------------------------------------------------------------
   D. OUR LOVE PUZZLE (Photo Swap Puzzle)
   -------------------------------------------------------------------------- */
function initPuzzleGame(puzzleConfig) {
    const root = document.getElementById('game-puzzle-root');
    const board = document.getElementById('puzzle-board');
    if (!root || !board || !puzzleConfig?.images?.length) {
        return () => {};
    }

    const movesEl = document.getElementById('puzzle-moves');
    const progressEl = document.getElementById('puzzle-progress');
    const photoBtns = root.querySelectorAll('[data-puzzle-image]');
    const sizeBtns = root.querySelectorAll('[data-puzzle-size]');
    const peekBtn = document.getElementById('puzzle-peek-btn');
    const peekOverlay = document.getElementById('puzzle-peek-overlay');
    const peekImg = document.getElementById('puzzle-peek-img');
    const shuffleBtn = document.getElementById('puzzle-shuffle-btn');
    const winBanner = document.getElementById('puzzle-win-banner');
    const winSummary = document.getElementById('puzzle-win-summary');
    const playAgainBtn = document.getElementById('puzzle-play-again-btn');

    let gridSize = 3;
    let activeImage = puzzleConfig.images[0].src;
    let tiles = [];
    let selectedSlot = null;
    let moves = 0;
    let solved = false;

    const shuffleTiles = () => {
        const total = gridSize * gridSize;
        tiles = Array.from({ length: total }, (_, i) => i);
        do {
            for (let i = tiles.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [tiles[i], tiles[j]] = [tiles[j], tiles[i]];
            }
        } while (tiles.every((val, idx) => val === idx));

        selectedSlot = null;
        moves = 0;
        solved = false;
        winBanner.classList.add('hidden');
        renderBoard();
    };

    const renderBoard = () => {
        const total = gridSize * gridSize;
        board.style.gridTemplateColumns = `repeat(${gridSize}, minmax(0, 1fr))`;
        board.classList.toggle('gap-0', solved);
        board.classList.toggle('gap-1', !solved);
        board.innerHTML = '';

        let correctCount = 0;
        tiles.forEach((pieceIndex, slotIndex) => {
            if (pieceIndex === slotIndex) {
                correctCount += 1;
            }

            const row = Math.floor(pieceIndex / gridSize);
            const col = pieceIndex % gridSize;
            const posX = gridSize > 1 ? (col / (gridSize - 1)) * 100 : 0;
            const posY = gridSize > 1 ? (row / (gridSize - 1)) * 100 : 0;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `puzzle-tile relative w-full h-full ${solved ? 'rounded-none' : 'rounded-lg'} overflow-hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400`;
            if (selectedSlot === slotIndex) {
                btn.classList.add('is-selected');
            }

            btn.style.backgroundImage = `url("${activeImage}")`;
            btn.style.backgroundSize = `${gridSize * 100}% ${gridSize * 100}%`;
            btn.style.backgroundPosition = `${posX}% ${posY}%`;
            btn.setAttribute('aria-label', `Puzzle piece ${slotIndex + 1}`);

            btn.addEventListener('click', () => handleTileClick(slotIndex));
            board.appendChild(btn);
        });

        movesEl.textContent = String(moves);
        progressEl.textContent = `${correctCount} / ${total}`;
    };

    const handleTileClick = (slotIndex) => {
        if (solved) {
            return;
        }
        if (selectedSlot === null) {
            selectedSlot = slotIndex;
            renderBoard();
            return;
        }
        if (selectedSlot === slotIndex) {
            selectedSlot = null;
            renderBoard();
            return;
        }

        [tiles[selectedSlot], tiles[slotIndex]] = [tiles[slotIndex], tiles[selectedSlot]];
        selectedSlot = null;
        moves += 1;

        if (tiles.every((val, idx) => val === idx)) {
            solved = true;
            winSummary.textContent = `Solved the ${gridSize}×${gridSize} photo puzzle in ${moves} moves!`;
            winBanner.classList.remove('hidden');

            const prevBest = parseInt(localStorage.getItem(BEST_KEYS.puzzle) || '9999', 10);
            if (moves < prevBest) {
                localStorage.setItem(BEST_KEYS.puzzle, String(moves));
                updateHubBadges();
            }
        }

        renderBoard();
    };

    const onPhotoClick = (e) => {
        const btn = e.currentTarget;
        activeImage = btn.dataset.puzzleImage || activeImage;
        if (peekImg) peekImg.src = activeImage;
        photoBtns.forEach((b) => {
            const active = b === btn;
            b.className = active
                ? 'puzzle-photo-btn px-3.5 py-1.5 rounded-full text-xs font-medium transition bg-gradient-to-r from-rose-500 to-purple-500 text-white shadow-sm'
                : 'puzzle-photo-btn px-3.5 py-1.5 rounded-full text-xs font-medium transition bg-white/80 text-[#663e5e] border border-rose-200 hover:bg-white';
        });
        shuffleTiles();
    };

    const onSizeClick = (e) => {
        const btn = e.currentTarget;
        gridSize = parseInt(btn.dataset.puzzleSize || '3', 10);
        sizeBtns.forEach((b) => {
            const active = b === btn;
            b.className = active
                ? 'puzzle-size-btn px-3 py-1.5 rounded-full text-xs font-medium bg-rose-500 text-white shadow-sm'
                : 'puzzle-size-btn px-3 py-1.5 rounded-full text-xs font-medium bg-white/80 text-[#663e5e] border border-rose-200';
        });
        shuffleTiles();
    };

    const togglePeek = () => {
        peekOverlay?.classList.toggle('hidden');
    };

    const onPlayAnother = () => {
        const imgs = puzzleConfig.images;
        const currIdx = imgs.findIndex((i) => i.src === activeImage);
        const nextIdx = (currIdx + 1) % imgs.length;
        photoBtns[nextIdx]?.click();
    };

    photoBtns.forEach((b) => b.addEventListener('click', onPhotoClick));
    sizeBtns.forEach((b) => b.addEventListener('click', onSizeClick));
    peekBtn?.addEventListener('click', togglePeek);
    shuffleBtn?.addEventListener('click', shuffleTiles);
    playAgainBtn?.addEventListener('click', onPlayAnother);

    shuffleTiles();

    return () => {
        photoBtns.forEach((b) => b.removeEventListener('click', onPhotoClick));
        sizeBtns.forEach((b) => b.removeEventListener('click', onSizeClick));
        peekBtn?.removeEventListener('click', togglePeek);
        shuffleBtn?.removeEventListener('click', shuffleTiles);
        playAgainBtn?.removeEventListener('click', onPlayAnother);
    };
}

export function initGamesPage(config) {
    updateHubBadges();

    const arena = document.getElementById('game-arena-wrapper');
    const activeGame = arena?.dataset.activeGame || '';
    const gamesConfig = config?.games || {};

    if (activeGame === 'quiz') return initQuizGame(gamesConfig.quiz);
    if (activeGame === 'memory') return initMemoryGame(gamesConfig.memory);
    if (activeGame === 'catch') return initCatchGame(gamesConfig.catch);
    if (activeGame === 'puzzle') return initPuzzleGame(gamesConfig.puzzle);

    return () => {};
}
