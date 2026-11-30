// IT-säkerhetspodden prototype. Three small things, none of which the page needs to be readable:
//   1. the arrows and dots of the carousel of the latest episodes,
//   2. the year buttons, which show the episodes of one year at a time,
//   3. the audio player, shared by every play button on the page.
// The carousel also scrolls on its own (it is a row of snapping slides), and without this script every episode is listed.

(function () {
    "use strict";

    // ---------------------------------------------------------------- carousel
    var track = document.querySelector(".carousel-track");
    var slides = track ? Array.prototype.slice.call(track.querySelectorAll(".slide")) : [];
    var dots = Array.prototype.slice.call(document.querySelectorAll(".dot"));
    var prev = document.querySelector('[data-carousel="prev"]');
    var next = document.querySelector('[data-carousel="next"]');

    function currentSlide() {
        if (!track || !track.clientWidth) {
            return 0;
        }
        return Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / track.clientWidth)));
    }

    function updateCarousel() {
        var index = currentSlide();
        dots.forEach(function (dot, i) {
            dot.classList.toggle("is-active", i === index);
        });
        if (prev) {
            prev.disabled = index === 0;
        }
        if (next) {
            next.disabled = index === slides.length - 1;
        }
    }

    function goTo(index) {
        if (!track) {
            return;
        }
        index = Math.max(0, Math.min(slides.length - 1, index));
        track.scrollTo({ left: index * track.clientWidth });
    }

    if (track && slides.length > 0) {
        track.addEventListener("scroll", updateCarousel, { passive: true });
        window.addEventListener("resize", updateCarousel);
        if (prev) {
            prev.addEventListener("click", function () { goTo(currentSlide() - 1); });
        }
        if (next) {
            next.addEventListener("click", function () { goTo(currentSlide() + 1); });
        }
        // The arrow keys move the carousel when it has focus.
        track.addEventListener("keydown", function (event) {
            if (event.key === "ArrowLeft") {
                event.preventDefault();
                goTo(currentSlide() - 1);
            } else if (event.key === "ArrowRight") {
                event.preventDefault();
                goTo(currentSlide() + 1);
            }
        });
        updateCarousel();
    }

    // ------------------------------------------------------------------- years
    var yearButtons = Array.prototype.slice.call(document.querySelectorAll(".year"));
    var episodes = Array.prototype.slice.call(document.querySelectorAll(".ep"));
    var countLine = document.getElementById("year-count");

    function showYear(year, remember) {
        var shown = 0;
        episodes.forEach(function (episode) {
            var on = episode.getAttribute("data-year") === year;
            episode.classList.toggle("on", on);
            if (on) {
                shown++;
            }
        });
        yearButtons.forEach(function (button) {
            var current = button.getAttribute("data-year") === year;
            button.classList.toggle("is-current", current);
            button.setAttribute("aria-pressed", current ? "true" : "false");
        });
        if (countLine) {
            // "avsnitt" is the same word in the singular and the plural.
            countLine.textContent = shown + " avsnitt " + year;
        }
        if (remember && window.history && history.replaceState) {
            history.replaceState(null, "", "#" + year);
        }
    }

    if (yearButtons.length > 0) {
        yearButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                showYear(button.getAttribute("data-year"), true);
            });
        });
        // #2023 in the address opens that year.
        var wanted = (window.location.hash || "").replace("#", "");
        var start = yearButtons.filter(function (b) { return b.getAttribute("data-year") === wanted; })[0] || document.querySelector(".year.is-current") || yearButtons[0];
        showYear(start.getAttribute("data-year"), false);
    }

    // ------------------------------------------------------------------ player
    var audio = document.getElementById("audio");
    var player = document.getElementById("player");
    if (!audio || !player) {
        return;
    }
    var playButtons = Array.prototype.slice.call(document.querySelectorAll("[data-play]"));
    var toggle = document.getElementById("player-toggle");
    var seek = document.getElementById("player-seek");
    var currentLabel = document.getElementById("player-current");
    var totalLabel = document.getElementById("player-total");
    var titleLabel = document.getElementById("player-title");
    var cover = document.getElementById("player-cover");
    var back = document.getElementById("player-back");
    var forward = document.getElementById("player-forward");
    var currentId = "";
    var seeking = false;

    function format(seconds) {
        if (!isFinite(seconds) || seconds < 0) {
            return "0:00";
        }
        var s = Math.floor(seconds);
        var h = Math.floor(s / 3600);
        var m = Math.floor((s % 3600) / 60);
        var sec = s % 60;
        var two = function (n) { return (n < 10 ? "0" : "") + n; };
        return h > 0 ? h + ":" + two(m) + ":" + two(sec) : m + ":" + two(sec);
    }

    // Marks every button of the playing episode (the carousel, the list and the player have one each).
    function renderState() {
        var playing = !audio.paused && !audio.ended;
        playButtons.forEach(function (button) {
            var mine = button.getAttribute("data-id") === currentId;
            button.classList.toggle("is-playing", mine && playing);
            button.setAttribute("aria-label", (mine && playing ? "Pausa: " : "Spela: ") + button.getAttribute("data-title"));
        });
        toggle.classList.toggle("is-playing", playing);
        episodes.forEach(function (episode) {
            var button = episode.querySelector("[data-play]");
            episode.classList.toggle("is-current", !!button && button.getAttribute("data-id") === currentId);
        });
    }

    function load(button) {
        currentId = button.getAttribute("data-id");
        audio.src = button.getAttribute("data-src");
        titleLabel.textContent = button.getAttribute("data-title");
        var image = button.getAttribute("data-image");
        if (image) {
            cover.src = image;
            cover.style.display = "";
        } else {
            cover.removeAttribute("src");
            cover.style.display = "none";
        }
        player.hidden = false;
        seek.value = 0;
        currentLabel.textContent = "0:00";
        totalLabel.textContent = "0:00";
        if ("mediaSession" in navigator && window.MediaMetadata) {
            navigator.mediaSession.metadata = new MediaMetadata({
                title: button.getAttribute("data-title"),
                artist: "IT-säkerhetspodden",
                artwork: image ? [{ src: image }] : []
            });
        }
    }

    function play() {
        var promise = audio.play();
        if (promise && promise.catch) {
            promise.catch(function () { renderState(); });
        }
    }

    playButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            if (button.getAttribute("data-id") === currentId && audio.src) {
                if (audio.paused) { play(); } else { audio.pause(); }
            } else {
                load(button);
                play();
            }
        });
    });

    toggle.addEventListener("click", function () {
        if (!audio.src) {
            return;
        }
        if (audio.paused) { play(); } else { audio.pause(); }
    });
    back.addEventListener("click", function () { audio.currentTime = Math.max(0, audio.currentTime - 15); });
    forward.addEventListener("click", function () { audio.currentTime = Math.min(audio.duration || Infinity, audio.currentTime + 15); });

    seek.addEventListener("input", function () {
        seeking = true;
        currentLabel.textContent = format((seek.value / 1000) * (audio.duration || 0));
    });
    seek.addEventListener("change", function () {
        if (audio.duration) {
            audio.currentTime = (seek.value / 1000) * audio.duration;
        }
        seeking = false;
    });

    audio.addEventListener("loadedmetadata", function () {
        seek.max = 1000;
        totalLabel.textContent = format(audio.duration);
    });
    audio.addEventListener("timeupdate", function () {
        if (seeking || !audio.duration) {
            return;
        }
        seek.value = Math.round((audio.currentTime / audio.duration) * 1000);
        currentLabel.textContent = format(audio.currentTime);
    });
    ["play", "pause", "ended", "emptied"].forEach(function (name) {
        audio.addEventListener(name, renderState);
    });

    // The keyboard's media keys and a phone's lock screen.
    if ("mediaSession" in navigator) {
        navigator.mediaSession.setActionHandler("play", play);
        navigator.mediaSession.setActionHandler("pause", function () { audio.pause(); });
        navigator.mediaSession.setActionHandler("seekbackward", function () { audio.currentTime = Math.max(0, audio.currentTime - 15); });
        navigator.mediaSession.setActionHandler("seekforward", function () { audio.currentTime = Math.min(audio.duration || Infinity, audio.currentTime + 15); });
    }

    // The times in a transcript: start the episode of the page (if it is not the one playing) and jump to the time.
    Array.prototype.forEach.call(document.querySelectorAll("[data-seek]"), function (stamp) {
        stamp.addEventListener("click", function () {
            var main = document.querySelector(".play-pill[data-play]") || document.querySelector("[data-play]");
            var time = parseFloat(stamp.getAttribute("data-seek")) || 0;
            if (!main) {
                return;
            }
            if (main.getAttribute("data-id") !== currentId || !audio.src) {
                load(main);
                // The time can only be set once the file's length is known.
                audio.addEventListener("loadedmetadata", function () { audio.currentTime = time; }, { once: true });
            } else {
                audio.currentTime = time;
            }
            play();
        });
    });

    renderState();
})();
