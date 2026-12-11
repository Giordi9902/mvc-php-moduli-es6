import { post, HttpError } from "../core/http.js";
import { errore } from "../core/notifications.js";

const form = document.querySelector("#form-login");
const pulsante = form.querySelector('button[type="submit"]');

form.addEventListener("submit", async (evento) => {
  evento.preventDefault();
  pulsante.disabled = true;
  try {
    const { redirect } = await post("/api/login", Object.fromEntries(new FormData(form)));
    location.assign(redirect);
  } catch (e) {
    if (!(e instanceof HttpError)) throw e;
    errore(e.message);
    pulsante.disabled = false;
  }
});
