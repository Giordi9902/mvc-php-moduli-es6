import { post } from "../core/http.js";
import { errore, mostraFlash } from "../core/notifications.js";

mostraFlash();

for (const link of document.querySelectorAll(".laterale a")) {
  if (link.pathname === location.pathname) link.setAttribute("aria-current", "page");
}

// "Esci" c'è in tutte le pagine dell'area riservata: lo gestisce il layout, non le pagine
document.querySelector('[data-azione="logout"]').addEventListener("click", async () => {
  try {
    const { redirect } = await post("/api/logout");
    location.assign(redirect);
  } catch (e) {
    errore(e.message);
  }
});
