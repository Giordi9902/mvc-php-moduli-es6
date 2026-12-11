import { get } from "../core/http.js";
import { errore } from "../core/notifications.js";

const data = new Intl.DateTimeFormat("it-IT", { day: "numeric", month: "long" });

try {
  const riepilogo = await get("/api/stats");
  for (const campo of document.querySelectorAll("[data-stat]")) {
    campo.textContent = riepilogo[campo.dataset.stat];
  }
  document.querySelector("#prossimi").replaceChildren(...riepilogo.prossimi.map((c) => {
    const voce = document.createElement("li");
    voce.textContent = `${c.titolo} (${c.materia}), entro il ${data.format(new Date(c.scadenza))}`;
    return voce;
  }));
} catch (e) {
  errore(e.message);
}
