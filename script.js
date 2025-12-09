document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".menu-btn");

    buttons.forEach(btn => {
        btn.addEventListener("click", e => {
            e.stopPropagation();

            const menu = btn.closest(".menu");
            const content = menu.querySelector(".menu-content");

            // Cerrar todos los demás
            document.querySelectorAll(".menu-content").forEach(m => {
                if (m !== content) m.classList.remove("show");
            });

            // Abrir/cerrar solo el seleccionado
            content.classList.toggle("show");
        });
    });

    // Cerrar todos al hacer clic fuera
    document.addEventListener("click", () => {
        document.querySelectorAll(".menu-content").forEach(m => {
            m.classList.remove("show");
        });
    });
});