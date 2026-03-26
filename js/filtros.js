document.addEventListener("DOMContentLoaded", () => {

  const form = document.querySelector(".catalogo-filtros");
  const cards = document.querySelectorAll(".grid4 .card");
  const contador = document.getElementById("contador-resultados");

  if (!form || !cards.length) return;

  form.addEventListener("submit", e => {
    e.preventDefault();

    const destino = form.destino.value.toLowerCase().trim();
    const precioMax = parseFloat(form.precio_max.value) || Infinity;
    const tipo = form.tipo.value.toLowerCase();

    let visibles = 0;

    cards.forEach(card => {

      const cDestino = card.dataset.destino.toLowerCase();
      const cPrecio = parseFloat(card.dataset.precio);
      const cTipo = card.dataset.tipo.toLowerCase();

      let mostrar = true;

      if (destino && !cDestino.includes(destino)) {
        mostrar = false;
      }

      if (cPrecio > precioMax) {
        mostrar = false;
      }

      if (tipo !== "todos" && cTipo !== tipo) {
        mostrar = false;
      }

      card.style.display = mostrar ? "" : "none";

      if (mostrar) visibles++;
    });

    if (contador) {
      contador.textContent = visibles + " resultado(s) encontrados";
    }

  });

});