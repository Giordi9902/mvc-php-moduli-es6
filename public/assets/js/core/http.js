// Le richieste al backend passano tutte da qui: intestazioni, token CSRF ed errori in un posto solo.
const token = document.querySelector('meta[name="csrf-token"]')?.content ?? "";

export class HttpError extends Error {
  constructor(stato, messaggio) {
    super(messaggio);
    this.name = "HttpError";
    this.stato = stato;
  }
}

async function richiesta(metodo, url, dati) {
  const intestazioni = { Accept: "application/json", "X-CSRF-Token": token };
  if (dati !== undefined) intestazioni["Content-Type"] = "application/json";

  const risposta = await fetch(url, {
    method: metodo,
    headers: intestazioni,
    body: dati === undefined ? undefined : JSON.stringify(dati),
  });
  const corpo = await risposta.json().catch(() => null);
  if (!risposta.ok) {
    throw new HttpError(risposta.status, corpo?.errore ?? `Errore ${risposta.status}`);
  }
  return corpo;
}

export const get = (url) => richiesta("GET", url);
export const post = (url, dati = {}) => richiesta("POST", url, dati);
