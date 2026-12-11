import { mostraFlash } from "../core/notifications.js";

mostraFlash();

// il link della pagina corrente, in grassetto
for (const link of document.querySelectorAll(".nav a")) {
  if (link.pathname === location.pathname) link.setAttribute("aria-current", "page");
}
