document.addEventListener("DOMContentLoaded", () => {
  const filtros = [
    { input: "filter-tatuaje", card: ".tatuaje-card" },
    { input: "filter-estilo", card: ".estilo-card" },
    { input: "filter-tatuador", card: ".tatuador-card" },
    { input: "filter-cliente", card: ".cliente-card" },
    { input: "filter-cita", card: ".cita-card" },
    { input: "filter-usuario", card: ".usuario-card" }
  ];

  filtros.forEach((filtro) => {
    const input = document.getElementById(filtro.input);
    const cards = document.querySelectorAll(filtro.card);

    if (input) {
      input.addEventListener("input", (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();

        cards.forEach((card) => {
          const nombre = (card.getAttribute("data-nombre") || "").toLowerCase();
          card.style.display = nombre.includes(searchTerm) ? "block" : "none";
        });
      });
    }
  });

  const botonesInfo = document.querySelectorAll(".btn-info-card");

  botonesInfo.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const info = e.target.getAttribute("data-info") || "Elemento seleccionado";
      alert(info);
    });
  });

  document.querySelectorAll(".form-eliminar").forEach((form) => {
    form.addEventListener("submit", (e) => {
      if (!confirm("¿Seguro que deseas eliminar este registro?")) {
        e.preventDefault();
      }
    });
  });

  const ruta = window.location.pathname.replace(/\/$/, "");
  document.querySelectorAll("#navbarMain .nav-link").forEach((link) => {
    const destino = link.getAttribute("href") || "";
    if (destino.includes("#")) return;
    if (destino.replace(/\/$/, "") === ruta) {
      link.classList.add("active");
    }
  });
});
