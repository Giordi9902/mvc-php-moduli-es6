// Prima dei moduli: una IIFE che appende il suo pezzo all'oggetto globale App.
window.App = window.App || {};

App.notifications = (function () {
  var contenitore = null; // privata: la vede solo la funzione

  function zona() {
    if (contenitore === null) {
      contenitore = document.createElement("div");
      contenitore.className = "notifiche";
      document.body.append(contenitore);
    }
    return contenitore;
  }

  function notifica(testo, tipo) {
    var elemento = document.createElement("div");
    elemento.className = "notifica notifica--" + tipo;
    elemento.textContent = testo;
    zona().append(elemento);
    setTimeout(function () { elemento.remove(); }, 4000);
  }

  return {
    successo: function (testo) { notifica(testo, "successo"); },
    errore: function (testo) { notifica(testo, "errore"); },
  };
})();
