/**
 * Live search for every downloads list on the page.
 *
 * Uses event delegation, so it works for any number of lists.
 */
document.addEventListener("input", (event) => {
  const input = event.target;
  if (!(input instanceof HTMLInputElement) || !input.matches(".neofix_sdl_search")) {
    return;
  }

  const filter = input.value.toUpperCase();
  const list = input.closest(".neofix_sdl");
  if (!list) {
    return;
  }

  list.querySelectorAll(".neofix_sdl_table tbody tr").forEach((row) => {
    // Search in name and description only
    const matches = Array.from(row.cells)
      .slice(0, 2)
      .some((cell) => cell.textContent.toUpperCase().includes(filter));

    row.style.display = matches ? "" : "none";
  });
});
