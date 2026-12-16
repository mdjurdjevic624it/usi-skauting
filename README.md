# Sistem za upravljanje skautingom fudbalskog kluba

Laravel aplikacija za klub FK Morava. Sportski direktor otvara naloge i donosi odluku. Terenski i video skaut predaju izveštaj. Referentni slučaj je predaja izveštaja.

Student: Mihailo Đurđević, IT 6/2024. Predmet: Uvod u softversko inženjerstvo, 2026/27.

Licenca: [MIT](LICENSE).

## Šta je u repozitorijumu

- `aplikacija/` — Laravel kod, Blueprint (`draft.yaml`), testovi, migracije, seederi, Laravel Sail (`compose.yaml`)
- `dokumentacija/` — Word dokumentacija, dijagrami i snimci ekrana

## Potrebni alati

### Opcija A — Laravel Sail (preporučeno za specifikaciju)

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (na Windows-u: **WSL2** — `wsl --install`, restart; Docker Desktop Settings → Resources → WSL Integration → uključi **Ubuntu**, da `vendor\bin\sail` radi iz bash-a)
- Git
- Composer i Node.js na hostu su korisni za prvo `composer install` i `npm run build` pre podizanja kontejnera (može i iz Sail shell-a)

### Opcija B — lokalno bez Docker-a

- PHP 8.3 ili noviji (testirano sa 8.4), sa ekstenzijama `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- Composer 2
- Node.js 20 ili noviji (za `npm run build`)
- Git

## Pokretanje sa Sail-om

Kloniranje i priprema:

```bash
git clone https://github.com/mdjurdjevic624it/usi-skauting.git
cd usi-skauting/aplikacija
composer install
copy .env.example .env
php artisan key:generate
npm ci
npm run build
```

Podizanje kontejnera (iz foldera `aplikacija`, Docker Desktop mora da radi):

```bash
vendor\bin\sail up -d
vendor\bin\sail artisan migrate:fresh --seed
```

Na Windows-u, ako `sail` javi da Docker nije pokrenut u WSL-u, a `docker` u PowerShell-u radi, koristi isti `compose.yaml` direktno:

```powershell
$env:WWWUSER=1000; $env:WWWGROUP=1000
docker compose up -d
docker compose exec laravel.test php artisan migrate:fresh --seed
```

Aplikacija: **http://localhost** (podrazumevani `APP_PORT=80` iz `.env.example`).

Zaustavljanje:

```bash
vendor\bin\sail down
# ili: docker compose down
```

Testovi u kontejneru:

```bash
vendor\bin\sail artisan test
# ili: docker compose exec laravel.test php artisan test
```

Mailpit (hvatanje mejla u razvoju): http://localhost:8025.

Konfiguracija kontejnera: `aplikacija/compose.yaml`. Varijable okruženja za Sail: `aplikacija/.env` (kopija iz `.env.example` — MySQL host `mysql`, korisnik `sail`, lozinka `password`).

## Pokretanje lokalno (bez Sail-a)

Za SQLite umesto MySQL-a u `.env` postavi `DB_CONNECTION=sqlite` i ostavi prazne `DB_HOST` / kredencijale (ili ukloni MySQL linije), pa pokreni:

```bash
git clone https://github.com/mdjurdjevic624it/usi-skauting.git
cd usi-skauting/aplikacija
composer install
copy .env.example .env
php artisan key:generate
# prilagodi .env za sqlite ako koristiš primer za Sail
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Aplikacija je na http://127.0.0.1:8000 (`APP_URL=http://localhost:8000`).

## Nalozi za prijavu

Lozinka za sve je `password`.

| Uloga | Email |
| --- | --- |
| Sportski direktor | aleksandar.markovic@fkmorava.rs |
| Terenski skaut | nikola.jankovic@fkmorava.rs |
| Terenski skaut | milan.petric@fkmorava.rs |
| Video skaut | jovana.ilic@fkmorava.rs |

## REST API

Kolekcija klubova, bez prijave (zameni URL ako koristiš Sail na portu 80):

```bash
curl http://localhost/api/klubovi
```

CRUD je na `/api/klubovi` i `/api/klubovi/{id}`.

## Testovi

Iz foldera `aplikacija` (host PHP, SQLite u memoriji preko `phpunit.xml`):

```bash
php artisan test
php artisan test tests/Unit/IgracPrelaziTest.php
php artisan test --filter=test_skaut_predaje_izvestaj_i_status_igraca_ostaje
```

Stil koda:

```bash
vendor/bin/pint --test
```

## Grane

- `main` — glavna grana
- `ci` — grana za CI i sitne izmene oko provere
- `sail` — kontejnerizacija (Sail), ako je aktivna u trenutku čitanja