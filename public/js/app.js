(function () {
    "use strict";

    document.addEventListener("submit", function (e) {
        var form = e.target;
        if (form instanceof HTMLFormElement && form.hasAttribute("data-confirm")) {
            var message = form.getAttribute("data-confirm") || "Yakin ingin melanjutkan?";
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        }
    });

    function openModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }

    document.addEventListener("click", function (e) {
        var opener = e.target.closest("[data-modal-open]");
        if (opener) {
            openModal(opener.getAttribute("data-modal-open"));
            return;
        }

        var closer = e.target.closest("[data-modal-close]");
        if (closer) {
            closeModal(closer.closest(".fixed.inset-0") || closer.parentElement);
            return;
        }

        var copyBtn = e.target.closest("[data-copy]");
        if (copyBtn) {
            var value = copyBtn.getAttribute("data-copy") || "";
            var label = copyBtn.querySelector("[data-copy-label]");
            var done = function () {
                if (!label) return;
                var original = label.textContent;
                label.textContent = "Tersalin";
                setTimeout(function () {
                    label.textContent = original;
                }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(done).catch(done);
            } else {
                var ta = document.createElement("textarea");
                ta.value = value;
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand("copy"); } catch (err) {}
                document.body.removeChild(ta);
                done();
            }
            return;
        }

        var fillBtn = e.target.closest("[data-period-fill]");
        if (fillBtn) {
            var parts = (fillBtn.getAttribute("data-period-fill") || "").split(",");
            if (parts.length === 3) {
                var y = document.getElementById("period-year");
                var m = document.getElementById("period-month");
                var a = document.getElementById("period-amount");
                if (y) y.value = parts[0];
                if (m) m.value = parts[1];
                if (a) {
                    a.value = parts[2];
                    a.scrollIntoView({ behavior: "smooth", block: "center" });
                    a.focus();
                }
            }
            return;
        }

        var toggleBtn = e.target.closest("[data-toggle]");
        if (toggleBtn) {
            var target = document.getElementById(toggleBtn.getAttribute("data-toggle"));
            if (target) target.classList.toggle("hidden");
            return;
        }

        var pwBtn = e.target.closest("[data-toggle-password]");
        if (pwBtn) {
            var input = document.getElementById(pwBtn.getAttribute("data-toggle-password"));
            if (input) input.type = input.type === "password" ? "text" : "password";
        }
    });

    document.addEventListener("change", function (e) {
        var input = e.target;
        if (input.matches("[data-file-input]")) {
            var label = input.closest("label");
            var text = label ? label.querySelector("[data-file-label]") : null;
            if (text) {
                text.textContent = input.files && input.files[0] ? input.files[0].name : "Pilih file bukti";
            }
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            document.querySelectorAll(".fixed.inset-0.flex").forEach(function (modal) {
                closeModal(modal);
            });
        }
    });
})();
