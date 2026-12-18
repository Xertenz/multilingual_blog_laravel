/*
(function () {
    function clampPercent(value) {
        const num = Number(value);
        if (Number.isNaN(num)) return 0;
        return Math.max(0, Math.min(100, Math.round(num)));
    }

    function computeViewportPercent() {
        const doc = document.documentElement;
        const scrollTop = window.scrollY || doc.scrollTop || 0;
        const scrollHeight = Math.max(
            doc.scrollHeight,
            document.body ? document.body.scrollHeight : 0
        );
        const clientHeight = window.innerHeight || doc.clientHeight || 0;
        const scrollable = scrollHeight - clientHeight;

        if (scrollable <= 0) return 100;
        return clampPercent((scrollTop / scrollable) * 100);
    }

    function computeArticlePercent(bodyId, timelineId) {
        const articleEl = document.getElementById(bodyId || "articleBody");
        if (!articleEl) return 0;

        const timelineEl = timelineId
            ? document.getElementById(timelineId)
            : null;
        const endElement =
            timelineEl && timelineEl.offsetHeight > 0 ? timelineEl : articleEl;

        const top = articleEl.getBoundingClientRect().top + window.scrollY;
        const bottom =
            endElement.getBoundingClientRect().bottom + window.scrollY;
        const totalHeight = bottom - top;

        if (totalHeight <= 0) return 0;

        const readerLine = window.scrollY + window.innerHeight * 0.8;
        if (readerLine <= top) return 0;

        if (window.scrollY < 50 && bottom > window.innerHeight + 100) {
            return 0;
        }

        return clampPercent(((readerLine - top) / totalHeight) * 100);
    }

    function initReadingTracker(config) {
        const type = config.type;
        const id = config.id;
        if (!type || !id) return;

        const mode = config.mode || "viewport";
        const isAuthenticated = Boolean(config.isAuthenticated);
        const endpointUrl = config.endpoint || "";
        const csrfToken =
            config.csrfToken ||
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") ||
            "";
        const storageKey = `reading_progress:${type}:${id}`;
        const progressBarEl = config.progressBarId
            ? document.getElementById(config.progressBarId)
            : null;

        let maxProgress = clampPercent(config.initialProgress || 0);
        let lastSentProgress = maxProgress;
        let userInteracted = false;
        let pageReadyForTracking = false;
        let saveTimer = null;

        if (!isAuthenticated) {
            try {
                const localSaved = Number(
                    localStorage.getItem(storageKey) || 0
                );
                if (!Number.isNaN(localSaved) && localSaved > maxProgress) {
                    maxProgress = clampPercent(localSaved);
                    lastSentProgress = maxProgress;
                }
            } catch (e) {}
        }

        setTimeout(function () {
            pageReadyForTracking = true;
        }, config.readyDelayMs ?? 800);

        const markInteracted = function () {
            userInteracted = true;
        };

        window.addEventListener("wheel", markInteracted, { passive: true });
        window.addEventListener("touchstart", markInteracted, {
            passive: true,
        });
        window.addEventListener("keydown", function (e) {
            if (
                [
                    "ArrowDown",
                    "ArrowUp",
                    "PageDown",
                    "PageUp",
                    "Space",
                    " ",
                ].includes(e.key)
            ) {
                userInteracted = true;
            }
        });

        function getCurrentPercent() {
            if (mode === "article") {
                return computeArticlePercent(config.bodyId, config.timelineId);
            }
            return computeViewportPercent();
        }

        function sendRequest(immediate) {
            if (!isAuthenticated || !endpointUrl || !csrfToken) return;
            if (maxProgress <= lastSentProgress && !immediate) return;

            const payloadProgress = maxProgress;

            fetch(endpointUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({
                    type: type,
                    readable_type: type,
                    id: id,
                    readable_id: id,
                    progress: payloadProgress,
                    percentage: payloadProgress,
                }),
                keepalive: true,
            })
                .then(function (res) {
                    return res.ok ? res.json() : null;
                })
                .then(function (data) {
                    if (data && typeof data.progress_percent === "number") {
                        maxProgress = Math.max(
                            maxProgress,
                            clampPercent(data.progress_percent)
                        );
                    }
                    lastSentProgress = Math.max(
                        lastSentProgress,
                        payloadProgress
                    );
                })
                .catch(function () {});
        }

        function persistProgress(percent, immediate) {
            const clamped = clampPercent(percent);
            if (clamped <= maxProgress && !immediate) return;

            maxProgress = Math.max(maxProgress, clamped);

            try {
                localStorage.setItem(storageKey, String(maxProgress));
            } catch (e) {}

            if (!isAuthenticated) return;

            clearTimeout(saveTimer);
            if (immediate) {
                sendRequest(true);
            } else {
                saveTimer = setTimeout(function () {
                    sendRequest(false);
                }, config.debounceMs ?? 400);
            }
        }

        function handleScroll() {
            const current = getCurrentPercent();

            if (progressBarEl) {
                progressBarEl.style.width = current + "%";
            }

            if (mode === "article" && window.scrollY < 50) {
                return;
            }

            if (!pageReadyForTracking || !userInteracted) {
                return;
            }

            if (current > maxProgress) {
                maxProgress = current;

                try {
                    localStorage.setItem(storageKey, String(maxProgress));
                } catch (e) {}

                const reachedStep =
                    current >= 100 ||
                    (maxProgress >= 5 && maxProgress - lastSentProgress >= 5);

                if (reachedStep) {
                    persistProgress(maxProgress, current >= 100);
                }
            }
        }

        window.addEventListener("scroll", handleScroll, { passive: true });

        function flushOnExit() {
            if (
                pageReadyForTracking &&
                userInteracted &&
                maxProgress > lastSentProgress
            ) {
                persistProgress(maxProgress, true);
            }
        }

        document.addEventListener("visibilitychange", function () {
            if (
                document.visibilityState === "hidden" &&
                pageReadyForTracking &&
                userInteracted &&
                maxProgress > lastSentProgress
            ) {
                persistProgress(maxProgress, true);
            }
        });

        window.addEventListener("pagehide", function () {
            if (
                pageReadyForTracking &&
                userInteracted &&
                maxProgress > lastSentProgress
            ) {
                persistProgress(maxProgress, true);
            }
        });
    }

    window.initReadingTracker = initReadingTracker;

    document.addEventListener("DOMContentLoaded", function () {
        document
            .querySelectorAll("[data-reading-tracker]")
            .forEach(function (el) {
                if (el.dataset.trackerInitialized === "1") return;
                el.dataset.trackerInitialized = "1";

                initReadingTracker({
                    type: el.dataset.type,
                    id: el.dataset.id ? Number(el.dataset.id) : null,
                    initialProgress: el.dataset.initialProgress
                        ? Number(el.dataset.initialProgress)
                        : 0,
                    isAuthenticated: el.dataset.authenticated === "1",
                    endpoint: el.dataset.endpoint || "",
                    mode: el.dataset.mode || "viewport",
                    progressBarId: el.dataset.progressBarId || null,
                    bodyId: el.dataset.bodyId || "articleBody",
                    timelineId: el.dataset.timelineId || "articleTimeline",
                });
            });
    });
})();
*/

(function () {
    function clampPercent(value) {
        const num = Number(value);
        if (Number.isNaN(num)) return 0;
        return Math.max(0, Math.min(100, Math.round(num)));
    }

    function computeViewportPercent() {
        const doc = document.documentElement;
        const scrollTop = window.scrollY || doc.scrollTop || 0;
        const scrollHeight = Math.max(
            doc.scrollHeight,
            document.body ? document.body.scrollHeight : 0
        );
        const clientHeight = window.innerHeight || doc.clientHeight || 0;
        const scrollable = scrollHeight - clientHeight;

        if (scrollable <= 0) return 100;
        return clampPercent((scrollTop / scrollable) * 100);
    }

    function computeArticlePercent(bodyId, timelineId) {
        const articleEl = document.getElementById(bodyId || "articleBody");
        if (!articleEl) return 0;

        const timelineEl = timelineId
            ? document.getElementById(timelineId)
            : null;
        const endElement =
            timelineEl && timelineEl.offsetHeight > 0 ? timelineEl : articleEl;

        const top = articleEl.getBoundingClientRect().top + window.scrollY;
        const bottom =
            endElement.getBoundingClientRect().bottom + window.scrollY;
        const totalHeight = bottom - top;

        if (totalHeight <= 0) return 0;

        const readerLine = window.scrollY + window.innerHeight * 0.8;
        if (readerLine <= top) return 0;

        if (window.scrollY < 50 && bottom > window.innerHeight + 100) {
            return 0;
        }

        return clampPercent(((readerLine - top) / totalHeight) * 100);
    }

    function initReadingTracker(config) {
        const type = config.type;
        const id = config.id;
        if (!type || !id) return;

        const mode = config.mode || "viewport";
        const isAuthenticated = Boolean(config.isAuthenticated);
        const endpointUrl = config.endpoint || "";
        const csrfToken =
            config.csrfToken ||
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") ||
            "";
        const storageKey = `reading_progress:${type}:${id}`;
        const progressBarEl = config.progressBarId
            ? document.getElementById(config.progressBarId)
            : null;

        let maxProgress = clampPercent(config.initialProgress || 0);
        let lastSentProgress = maxProgress;
        let userInteracted = false;
        let pageReadyForTracking = false;
        let saveTimer = null;

        if (!isAuthenticated) {
            try {
                const localSaved = Number(
                    localStorage.getItem(storageKey) || 0
                );
                if (!Number.isNaN(localSaved) && localSaved > maxProgress) {
                    maxProgress = clampPercent(localSaved);
                    lastSentProgress = maxProgress;
                }
            } catch (e) {}
        }

        setTimeout(function () {
            pageReadyForTracking = true;
        }, config.readyDelayMs ?? 800);

        const markInteracted = function () {
            userInteracted = true;
        };

        window.addEventListener("wheel", markInteracted, { passive: true });
        window.addEventListener("touchstart", markInteracted, {
            passive: true,
        });
        window.addEventListener("keydown", function (e) {
            if (
                [
                    "ArrowDown",
                    "ArrowUp",
                    "PageDown",
                    "PageUp",
                    "Space",
                    " ",
                ].includes(e.key)
            ) {
                userInteracted = true;
            }
        });

        function getCurrentPercent() {
            if (mode === "article") {
                return computeArticlePercent(config.bodyId, config.timelineId);
            }
            return computeViewportPercent();
        }

        function saveLocalProgress(value) {
            try {
                localStorage.setItem(storageKey, String(value));
            } catch (e) {}
        }

        function sendRequest(immediate) {
            if (!isAuthenticated || !endpointUrl || !csrfToken) return;
            if (maxProgress <= lastSentProgress && !immediate) return;

            const payloadProgress = maxProgress;

            fetch(endpointUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({
                    type: type,
                    readable_type: type,
                    id: id,
                    readable_id: id,
                    progress: payloadProgress,
                    percentage: payloadProgress,
                }),
                keepalive: true,
            })
                .then(function (res) {
                    return res.ok ? res.json() : null;
                })
                .then(function (data) {
                    if (data && typeof data.progress_percent === "number") {
                        maxProgress = Math.max(
                            maxProgress,
                            clampPercent(data.progress_percent)
                        );
                        saveLocalProgress(maxProgress);
                    }
                    lastSentProgress = Math.max(
                        lastSentProgress,
                        payloadProgress
                    );
                })
                .catch(function () {});
        }

        function persistProgress(percent, immediate) {
            const clamped = clampPercent(percent);
            if (clamped <= maxProgress && !immediate) return;

            maxProgress = Math.max(maxProgress, clamped);
            saveLocalProgress(maxProgress);

            if (!isAuthenticated) return;

            clearTimeout(saveTimer);
            if (immediate) {
                sendRequest(true);
            } else {
                saveTimer = setTimeout(function () {
                    sendRequest(false);
                }, config.debounceMs ?? 400);
            }
        }

        function handleScroll() {
            const current = getCurrentPercent();

            if (progressBarEl) {
                progressBarEl.style.width = current + "%";
            }

            if (mode === "article" && window.scrollY < 50) {
                return;
            }

            if (!pageReadyForTracking || !userInteracted) {
                return;
            }

            if (current > maxProgress) {
                const reachedStep =
                    current >= 100 ||
                    (current >= 5 && current - lastSentProgress >= 5);

                if (reachedStep) {
                    persistProgress(current, current >= 100);
                } else {
                    maxProgress = current;
                    saveLocalProgress(maxProgress);
                }
            }
        }

        window.addEventListener("scroll", handleScroll, { passive: true });

        function flushOnExit() {
            if (
                pageReadyForTracking &&
                userInteracted &&
                maxProgress > lastSentProgress
            ) {
                persistProgress(maxProgress, true);
            }
        }

        document.addEventListener("visibilitychange", function () {
            if (document.visibilityState === "hidden") {
                flushOnExit();
            }
        });

        window.addEventListener("pagehide", flushOnExit);
    }

    window.initReadingTracker = initReadingTracker;

    document.addEventListener("DOMContentLoaded", function () {
        document
            .querySelectorAll("[data-reading-tracker]")
            .forEach(function (el) {
                if (el.dataset.trackerInitialized === "1") return;
                el.dataset.trackerInitialized = "1";

                initReadingTracker({
                    type: el.dataset.type,
                    id: el.dataset.id ? Number(el.dataset.id) : null,
                    initialProgress: el.dataset.initialProgress
                        ? Number(el.dataset.initialProgress)
                        : 0,
                    isAuthenticated: el.dataset.authenticated === "1",
                    endpoint: el.dataset.endpoint || "",
                    mode: el.dataset.mode || "viewport",
                    progressBarId: el.dataset.progressBarId || null,
                    bodyId: el.dataset.bodyId || "articleBody",
                    timelineId: el.dataset.timelineId || "articleTimeline",
                });
            });
    });
})();
