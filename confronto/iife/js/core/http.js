window.App = window.App || {};

App.http = (function () {
  var token = document.querySelector('meta[name="csrf-token"]').content;

  function post(url, dati) {
    return fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json", "X-CSRF-Token": token },
      body: JSON.stringify(dati),
    }).then(function (risposta) {
      return risposta.json().then(function (corpo) {
        if (!risposta.ok) throw new Error(corpo.errore);
        return corpo;
      });
    });
  }

  return { post: post };
})();
