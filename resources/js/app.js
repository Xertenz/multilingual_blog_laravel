import "./bootstrap";
/*
import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();
*/

import "./components/sweetalert";

window.toggleReaction = async function (type, reaction, id, url) {
    const likeBtn = document.getElementById(`${type}-like-${id}`);
    const dislikeBtn = document.getElementById(`${type}-dislike-${id}`);
    if (!likeBtn || !dislikeBtn) return;

    const likeOutline = document.getElementById(
        `${type}-like-icon-outline-${id}`
    );
    const likeSolid = document.getElementById(`${type}-like-icon-solid-${id}`);
    const dislikeOutline = document.getElementById(
        `${type}-dislike-icon-outline-${id}`
    );
    const dislikeSolid = document.getElementById(
        `${type}-dislike-icon-solid-${id}`
    );

    const getBtnClass = (btnType, isActive) => {
        if (!isActive) {
            return (
                "flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-300 hover:text-" +
                (btnType === "like" ? "emerald-400" : "rose-400") +
                " hover:bg-slate-700/60 rounded-lg border border-transparent transition duration-200 cursor-pointer"
            );
        }
        return btnType === "like"
            ? "flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border bg-emerald-950/80 text-emerald-400 border-emerald-800/60 cursor-pointer"
            : "flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg transition duration-200 border bg-rose-950/80 text-rose-400 border-rose-800/60 cursor-pointer";
    };

    try {
        const csrfToken =
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") || "";
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ model_type: type, id, type: reaction }),
        });

        if (response.status === 401) {
            window.location.href = document.body.dataset.loginUrl || "/login";
            return;
        }

        const data = await response.json();
        if (!response.ok) {
            if (typeof window.showToast === "function" && data.error) {
                window.showToast({
                    icon: "warning",
                    title: "Notice",
                    text: data.error,
                });
            }
            return;
        }

        const likeCountEl = document.getElementById(`${type}-like-count-${id}`);
        const dislikeCountEl = document.getElementById(
            `${type}-dislike-count-${id}`
        );
        if (likeCountEl) likeCountEl.textContent = `(${data.likes})`;
        if (dislikeCountEl) dislikeCountEl.textContent = `(${data.dislikes})`;

        const isLike = reaction === "like";
        const targetBtn = isLike ? likeBtn : dislikeBtn;
        const otherBtn = isLike ? dislikeBtn : likeBtn;
        const targetOutline = isLike ? likeOutline : dislikeOutline;
        const targetSolid = isLike ? likeSolid : dislikeSolid;
        const otherOutline = isLike ? dislikeOutline : likeOutline;
        const otherSolid = isLike ? dislikeSolid : likeSolid;

        const currentlyActive =
            targetBtn.getAttribute("data-active") === "true";

        if (currentlyActive) {
            targetBtn.setAttribute("data-active", "false");
            targetBtn.className = getBtnClass(reaction, false);
            targetOutline?.classList.remove("hidden");
            targetSolid?.classList.add("hidden");
        } else {
            targetBtn.setAttribute("data-active", "true");
            targetBtn.className = getBtnClass(reaction, true);
            targetOutline?.classList.add("hidden");
            targetSolid?.classList.remove("hidden");

            const otherType = isLike ? "dislike" : "like";
            otherBtn.setAttribute("data-active", "false");
            otherBtn.className = getBtnClass(otherType, false);
            otherOutline?.classList.remove("hidden");
            otherSolid?.classList.add("hidden");
        }
    } catch (err) {
        console.error("Error toggling reaction:", err);
    }
};
