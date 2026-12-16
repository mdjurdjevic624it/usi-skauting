# Sistem za upravljanje skautingom fudbalskog kluba

Laravel aplikacija za klub FK Morava. Sportski direktor otvara naloge i donosi odluku. Terenski i video skaut predaju izveštaj. Referentni slučaj je predaja izveštaja.

Student: Mihailo Đurđević, IT 6/2024. Predmet: Uvod u softversko inženjerstvo, 2026/27.

## Šta je u repozitorijumu

- `aplikacija/` — Laravel kod, Blueprint (`draft.yaml`), testovi, migracije, seederi
- `dokumentacija/` — Word dokumentacija, dijagrami i snimci ekrana

## Potrebni alati

- PHP 8.3 ili noviji (testirano sa 8.4), sa ekstenzijama `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- Composer 2
- Node.js 20 ili noviji (za `npm run build`)
- Git

## Pokretanje lokalno

```bash
git clone https://github.com/mdjurdjevic624it/usi-skauting.git
cd USI-Projekat/aplikacija
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Aplikacija je na http://127.0.0.1:8000.

## Nalozi za prijavu

Lozinka za sve je `password`.

| Uloga | Email |
| --- | --- |
| Sportski direktor | aleksandar.markovic@fkmorava.rs |
| Terenski skaut | nikola.jankovic@fkmorava.rs |
| Terenski skaut | milan.petric@fkmorava.rs |
| Video skaut | jovana.ilic@fkmorava.rs |

## REST API

Kolekcija klubova, bez prijave:

```bash
curl http://127.0.0.1:8000/api/klubovi
```

CRUD je na `/api/klubovi` i `/api/klubovi/{id}`.

## Testovi

Iz foldera `aplikacija`:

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
