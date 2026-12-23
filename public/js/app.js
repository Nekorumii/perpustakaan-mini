document.addEventListener("DOMContentLoaded", () => {
    // 1. Toggle mode Grid / Tabel (tersimpan di localStorage)
    const gridView = document.getElementById("booksGridView");
    const tableView = document.getElementById("booksTableView");
    const viewButtons = document.querySelectorAll(".js-view-btn");

    const applyView = (mode) => {
        if (!gridView || !tableView) return;
        const isTable = mode === "table";
        gridView.classList.toggle("is-hidden", isTable);
        tableView.classList.toggle("is-hidden", !isTable);
        viewButtons.forEach((btn) => {
            btn.classList.toggle("active", btn.dataset.view === mode);
        });
    };

    if (viewButtons.length > 0) {
        const savedView = localStorage.getItem("library_view_mode") || "grid";
        applyView(savedView);

        viewButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const mode = btn.dataset.view;
                localStorage.setItem("library_view_mode", mode);
                applyView(mode);
            });
        });
    }

    // 2. Modal Konfirmasi Hapus
    const deleteModal = document.getElementById("deleteModal");
    const deleteForm = document.getElementById("deleteForm");
    const deleteBookTitle = document.getElementById("deleteBookTitle");

    const closeModal = () => {
        if (!deleteModal) return;
        deleteModal.classList.add("is-hidden");
        deleteModal.setAttribute("aria-hidden", "true");
    };

    document.querySelectorAll(".js-open-delete").forEach((btn) => {
        btn.addEventListener("click", () => {
            deleteForm.action = btn.dataset.action;
            deleteBookTitle.textContent = btn.dataset.title;
            deleteModal.classList.remove("is-hidden");
            deleteModal.setAttribute("aria-hidden", "false");
        });
    });

    document.querySelectorAll(".js-close-modal").forEach((btn) => {
        btn.addEventListener("click", closeModal);
    });

    if (deleteModal) {
        deleteModal.addEventListener("click", (e) => {
            if (e.target === deleteModal) closeModal();
        });
    }

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeModal();
    });

    // 3. Live Preview Upload Cover
    const coverInput = document.getElementById("coverInput");
    const coverPreview = document.getElementById("coverPreview");

    if (coverInput && coverPreview) {
        coverInput.addEventListener("change", (e) => {
            const file = e.target.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                coverPreview.innerHTML = "";
                const img = document.createElement("img");
                img.src = ev.target.result;
                img.alt = "Preview cover";
                coverPreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }

    // 4. Tutup alert otomatis setelah 4,5 detik
    document.querySelectorAll(".js-alert").forEach((alertEl) => {
        const closeBtn = alertEl.querySelector(".js-close-alert");
        const removeAlert = () => alertEl.remove();

        if (closeBtn) closeBtn.addEventListener("click", removeAlert);
        setTimeout(removeAlert, 4500);
    });
});
