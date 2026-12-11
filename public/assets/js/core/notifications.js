// Le notifiche a comparsa. Il contenitore si crea alla prima notifica ed è uno solo per tutta la pagina,
// anche se questo modulo è importato dal layout e dalla pagina.
let contenitore = null;

function zona() {
  if (contenitore === null) {
    contenitore = document.createElement("div");
    contenitore.className = "notifiche";
    contenitore.setAttribute("aria-live", "polite");
    document.body.append(contenitore);
  }
  return contenitore;
}

export function notifica(testo, tipo = "info", durata = 4000) {
  const elemento = document.createElement("div");
  elemento.className = `notifica notifica--${tipo}`;
  elemento.textContent = testo;
  zona().append(elemento);
  setTimeout(() => elemento.remove(), durata);
  return elemento;
}

export const successo = (testo) => notifica(testo, "successo");
export const errore = (testo) => notifica(testo, "errore");

// Il messaggio "flash" che PHP ha messo in <body data-flash="...">
export function mostraFlash() {
  const testo = document.body.dataset.flash;
  if (testo) successo(testo);
}
