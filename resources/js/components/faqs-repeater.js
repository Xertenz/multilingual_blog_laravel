function escapeHtml(str) {
    return String(str ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

function parseJsonAttr(value, fallback) {
    if (!value) return fallback;
    try {
        return JSON.parse(value);
    } catch (err) {
        console.warn("FAQ repeater JSON parse error:", err, value);
        return fallback;
    }
}

function initFaqRepeater(box) {
    if (!box || box.dataset.faqInitialized === "1") return;
    box.dataset.faqInitialized = "1";

    const container = box.querySelector("[data-faq-items]");
    const addBtn = box.querySelector("[data-add-faq]");
    if (!container || !addBtn) return;

    const nameBase = box.dataset.nameBase || "faqs";
    const variant = box.dataset.variant || "input-field";
    const showMove = box.dataset.showMove === "1";

    const initialFaqs = parseJsonAttr(box.dataset.initialFaqs, []);
    const fieldErrors = parseJsonAttr(box.dataset.errors, {});
    const labels = {
        questionPlaceholder: "Question",
        answerPlaceholder: "Answer",
        remove: "Remove",
        ...parseJsonAttr(box.dataset.labels, {}),
    };

    let nextIndex = 0;

    function reindex() {
        const rows = container.querySelectorAll("[data-faq-row]");
        rows.forEach((row, i) => {
            const badge = row.querySelector("[data-faq-num]");
            if (badge) badge.textContent = `#${i + 1}`;
            const q = row.querySelector('input[name*="[question]"]');
            const a = row.querySelector('textarea[name*="[answer]"]');
            if (q) q.name = `${nameBase}[${i}][question]`;
            if (a) a.name = `${nameBase}[${i}][answer]`;
        });
        nextIndex = rows.length;
    }

    function addRow(faq = { question: "", answer: "" }) {
        const idx = nextIndex++;
        const qErr = (fieldErrors[`${idx}.question`] || [])[0] || "";
        const aErr = (fieldErrors[`${idx}.answer`] || [])[0] || "";

        const isUtility = variant === "utility";
        const qClass = isUtility
            ? `w-full rounded-lg border ${
                  qErr ? "border-red-500 bg-red-50/50" : "border-slate-300"
              } text-sm py-1.5 px-3 outline-none bg-white`
            : `input-field ${qErr ? "error" : ""}`;
        const aClass = isUtility
            ? `w-full rounded-lg border ${
                  aErr ? "border-red-500 bg-red-50/50" : "border-slate-300"
              } text-sm p-2.5 outline-none bg-white`
            : `input-field resize-y ${aErr ? "error" : ""}`;
        const errClass = isUtility
            ? "text-red-500 text-[11px]"
            : "error-message";

        const moveButtons = showMove
            ? `
                <button type="button" data-up class="text-xs text-slate-500 hover:text-slate-800 px-1">&uarr;</button>
                <button type="button" data-down class="text-xs text-slate-500 hover:text-slate-800 px-1">&darr;</button>
            `
            : "";

        const row = document.createElement("div");
        row.className =
            "p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-2";
        row.dataset.faqRow = "1";
        row.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500" data-faq-num>#${
                    idx + 1
                }</span>
                <div class="flex items-center gap-2">
                    ${moveButtons}
                    <button type="button" data-remove class="text-xs font-semibold text-red-600 hover:text-red-700">${escapeHtml(
                        labels.remove
                    )}</button>
                </div>
            </div>
            <input type="text" name="${nameBase}[${idx}][question]" value="${escapeHtml(
            faq.question
        )}"
                   placeholder="${escapeHtml(
                       labels.questionPlaceholder
                   )}" class="${qClass}">
            ${qErr ? `<div class="${errClass}">${escapeHtml(qErr)}</div>` : ""}
            <textarea name="${nameBase}[${idx}][answer]" rows="2"
                      placeholder="${escapeHtml(
                          labels.answerPlaceholder
                      )}" class="${aClass}">${escapeHtml(faq.answer)}</textarea>
            ${aErr ? `<div class="${errClass}">${escapeHtml(aErr)}</div>` : ""}
        `;

        row.querySelector("[data-remove]")?.addEventListener("click", () => {
            row.remove();
            reindex();
        });

        row.querySelector("[data-up]")?.addEventListener("click", () => {
            if (row.previousElementSibling) {
                container.insertBefore(row, row.previousElementSibling);
                reindex();
            }
        });

        row.querySelector("[data-down]")?.addEventListener("click", () => {
            if (row.nextElementSibling) {
                container.insertBefore(row.nextElementSibling, row);
                reindex();
            }
        });

        container.appendChild(row);
    }

    initialFaqs.forEach(addRow);
    addBtn.addEventListener("click", () => addRow());
}

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-faq-repeater]").forEach(initFaqRepeater);
});
