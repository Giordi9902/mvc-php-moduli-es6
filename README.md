# MVC in PHP con moduli JavaScript ES6

Un'agenda dei compiti con login e dashboard, scritta in PHP 8 senza framework: un MVC con le viste divise in
**layout**, **pagine** e **parziali**, e un JavaScript organizzato in **moduli ES6** che ricalca le stesse cartelle.
È il progetto d'esempio dell'articolo
[MVC in PHP con moduli JavaScript ES6: la struttura di un progetto](https://giorgiodifusco.it/blog/mvc-in-php-con-moduli-javascript-es6).

Nessuna dipendenza: servono solo PHP 8.1 o successivo e un browser.

## Avvio

```bash
php -S localhost:8000 -t public public/index.php
```

Apri <http://localhost:8000> e accedi con `anna@example.com` / `compiti2026`. Gli utenti e i compiti stanno in due
array nei modelli, così il progetto parte senza database.

## Struttura

```
.
├── app/                         # codice PHP: il browser non lo raggiunge
│   ├── Router.php
│   ├── Controllers/             # Controller (base), Home, Auth, Dashboard
│   ├── Models/                  # User, Compito
│   └── Views/
│       ├── layouts/             # main.php, admin.php, auth.php
│       ├── pages/               # home.php, login.php, dashboard.php
│       └── partials/            # head.php, nav.php, scripts.php
├── public/                      # l'unica cartella pubblicata dal web server
│   ├── index.php                # front controller
│   └── assets/
│       ├── css/app.css
│       └── js/
│           ├── core/            # http.js, notifications.js: servono a tutti
│           ├── layouts/         # main.js, admin.js, auth.js
│           └── pages/           # login.js, dashboard.js
└── confronto/iife/              # la pagina di login scritta con le IIFE
```

## Le regole

- Ogni **layout** PHP ha il suo modulo in `js/layouts/`, con il comportamento comune a tutte le sue pagine (per
  esempio il pulsante «Esci» dell'area riservata).
- Ogni **pagina** che ha bisogno di JavaScript ha il modulo con lo stesso nome in `js/pages/`: `render()` lo aggiunge
  da solo se il file esiste, senza elenchi di script da aggiornare.
- `js/core/` non conosce nessuna pagina. Gli import vanno solo in una direzione: **pagina → layout → core**.
- Le chiamate al server passano tutte da `core/http.js`, che aggiunge il token CSRF letto da
  `<meta name="csrf-token">`.

## Rotte

| Metodo | Percorso | Risposta |
|---|---|---|
| GET | `/` | home (layout `main`) |
| GET | `/login` | modulo di accesso (layout `auth`) |
| POST | `/api/login` | JSON: `{ "redirect": "/dashboard" }` oppure `401` |
| POST | `/api/logout` | JSON: `{ "redirect": "/login" }` |
| GET | `/dashboard` | dashboard (layout `admin`); senza accesso, `302` verso `/login` |
| GET | `/api/stats` | JSON con il riepilogo dei compiti; senza accesso, `401` |

## Il confronto con le IIFE

`confronto/iife/` contiene la stessa pagina di login organizzata come prima dei moduli: ogni file è una IIFE che
aggiunge il suo pezzo all'oggetto globale `window.App`. Apri `login.html` e `ordine-sbagliato.html` con gli strumenti
per sviluppatori aperti: nel secondo `login.js` viene caricato prima di `http.js` e la console mostra

```
Uncaught TypeError: Cannot read properties of undefined (reading 'post')
```

Con i moduli ES6 lo stesso errore non si può fare: le dipendenze sono scritte negli `import` e l'ordine dei tag
`<script>` non conta.

## Licenza

[MIT](LICENSE)
