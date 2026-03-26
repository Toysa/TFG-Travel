document.addEventListener("DOMContentLoaded", () => {
  const tabs = document.querySelectorAll(".tab");
  if (!tabs.length) return;

  tabs.forEach(t => t.addEventListener("click", () => {
    tabs.forEach(x => {
      x.classList.remove("on");
      x.setAttribute("aria-selected", "false");
    });
    t.classList.add("on");
    t.setAttribute("aria-selected", "true");
  }));
});