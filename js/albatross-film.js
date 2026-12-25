// The film at the top of /Albatross/. The page works without this script: the still of the bird is shown and all the
// text can be read. With it, the film plays slowed down behind the text, dips to dark where it starts over, pauses
// when it is scrolled out of view (so it costs nothing while the rest of the page is read), and each scene fades in as
// it comes into view. A visitor who has asked for less motion gets the still and no fades, and can start the film with
// the button.

(function () {
    var film = document.querySelector(".albatross-film");
    if (!film) {
        return;
    }
    var video = film.querySelector(".albatross-film-video");
    var toggle = film.querySelector(".albatross-film-toggle");
    var scenes = film.querySelectorAll(".albatross-scene");
    var lessMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var canObserve = "IntersectionObserver" in window;

    // The scenes fade in only where the script can also show them again.
    if (canObserve) {
        film.classList.add("albatross-film-ready");
        var sceneObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                entry.target.classList.toggle("is-visible", entry.isIntersecting);
            });
        }, { rootMargin: "-15% 0px -15% 0px" });
        scenes.forEach(function (scene) {
            sceneObserver.observe(scene);
        });
    }

    if (!video || !toggle) {
        return;
    }

    // Slower than at login, so the bird glides.
    video.defaultPlaybackRate = 0.8;
    video.playbackRate = 0.8;

    // Paused by the visitor: scrolling back to the film does not start it again.
    var pausedByVisitor = lessMotion;

    function showState() {
        var playing = !video.paused;
        toggle.querySelector("i").className = "zmdi " + (playing ? "zmdi-pause" : "zmdi-play");
        toggle.querySelector("span").textContent = playing ? "Pause film" : "Play film";
    }

    function play() {
        var started = video.play();
        if (started && started.catch) {
            // The browser may refuse to start a film by itself; the button then offers it.
            started.catch(showState);
        }
    }

    video.addEventListener("playing", function () {
        film.classList.add("is-playing");
        showState();
    });
    video.addEventListener("pause", showState);

    // The film ends with the bird and starts on the empty sea, so it goes dark for a moment where it starts over. Its
    // first two pictures are a white card with the old logo, so it starts over after them (as the #t=0.15 in the page
    // makes it start) instead of using loop.
    var start = 0.15;
    video.addEventListener("timeupdate", function () {
        var left = video.duration - video.currentTime;
        film.classList.toggle("is-dipping", left >= 0 && left < 0.7);
    });
    video.addEventListener("ended", function () {
        video.currentTime = start;
        play();
    });

    toggle.hidden = false;
    toggle.addEventListener("click", function () {
        if (video.paused) {
            pausedByVisitor = false;
            play();
        } else {
            pausedByVisitor = true;
            video.pause();
        }
    });

    if (canObserve) {
        new IntersectionObserver(function (entries) {
            if (!entries[0].isIntersecting) {
                video.pause();
            } else if (!pausedByVisitor) {
                play();
            }
        }).observe(film);
    } else if (!pausedByVisitor) {
        play();
    }

    showState();
})();
