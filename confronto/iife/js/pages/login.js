// Le dipendenze arrivano come argomenti: App.http e App.notifications devono esistere GIÀ.
(function (http, notifiche) {
  var post = http.post;
  var form = document.querySelector("#form-login");

  form.addEventListener("submit", function (evento) {
    evento.preventDefault();
    post("/api/login", { email: form.email.value, password: form.password.value })
      .then(function (corpo) { location.assign(corpo.redirect); })
      .catch(function (e) { notifiche.errore(e.message); });
  });
})(App.http, App.notifications);
