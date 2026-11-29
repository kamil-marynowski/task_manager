# Laravel w Dockerze — środowisko lokalne

Potrzebujesz Docker Desktop uruchomionego w trybie kontenerów Linux.
PHP, Composer, Node i npm działają w jednym kontenerze `laravel`, więc nie musisz instalować ich w Windows.

## Jak to działa

- `nginx` odbiera żądania na http://localhost i przekazuje wykonanie PHP do `laravel:9000`.
- `laravel` zawiera PHP 8.4 FPM, Composer, Node 24, npm i rozszerzenia PHP.
- PHP-FPM jest głównym procesem kontenera `laravel`. Vite uruchamiasz w tym samym kontenerze przez `docker compose exec`.
- `src` zawiera aplikację i jest współdzielony przez kontenery.
- Pakiety Node są przechowywane w `src/node_modules`.

Dockerfile używa etapu `FROM node:24-bookworm-slim AS node`, aby skopiować Node i npm
do obrazu PHP. Etap budowania nie tworzy osobnej usługi ani osobnego działającego kontenera.
Oba obrazy bazują na Debianie Bookworm. Composer jest kopiowany z oficjalnego obrazu `composer:2`.

Port 9000 działa wewnątrz sieci Compose. `localhost` wewnątrz kontenera oznacza ten sam kontener.
Ścieżki `COPY` w Dockerfile są liczone względem `build.context` w Compose.

## Pierwsze uruchomienie

W PowerShell, w katalogu z `compose.yml`, wykonaj kolejno:

```powershell
docker compose build
docker compose run --rm --no-deps laravel composer create-project laravel/laravel . "^13.0"
docker compose run --rm --no-deps laravel npm install
```

Polecenie `create-project` wymaga pustego katalogu `src`. Uruchom je tylko raz.
Instalator Laravela tworzy `.env`, klucz aplikacji i bazę SQLite oraz uruchamia migracje.
Na początek korzystamy z SQLite — osobny kontener bazy nie jest potrzebny.

W utworzonym pliku `src/vite.config.js` dodaj `server` wewnątrz `defineConfig({ ... })`,
obok istniejącej tablicy `plugins` (zachowaj pozostałe ustawienia):

```javascript
server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    hmr: { host: 'localhost' },
    watch: { usePolling: true },
},
```

`host` pozwala połączyć się z Vite spoza kontenera, a `hmr.host` ustawia adres
używany przez przeglądarkę. Polling pomaga wykrywać zmiany plików montowanych z Windows.

Następnie uruchom usługi:

```powershell
docker compose up -d
docker compose exec laravel npm run dev
```

Ostatnie polecenie pozostaw uruchomione w terminalu. `Ctrl+C` zatrzymuje Vite,
ale PHP-FPM nadal działa w tle. Pozostałe polecenia wykonuj w drugim terminalu.
Vite nie uruchamia się automatycznie po `docker compose up -d`.

Otwórz http://localhost. Port 5173 służy Vite do obsługi CSS i JavaScript;
stronę aplikacji otwieraj na porcie 80.

## Codzienna praca

```powershell
docker compose up -d
docker compose exec laravel php artisan migrate
docker compose exec laravel composer install
docker compose exec laravel npm install
docker compose exec laravel npm run build
docker compose logs -f
docker compose down
```

To przykłady niezależnych poleceń: uruchamiaj potrzebne, a nie całą listę naraz.
Jeśli korzystasz z `npm run build` zamiast serwera Vite, zatrzymaj Vite przez `Ctrl+C`.
Ta konfiguracja służy do pracy lokalnej. Node buduje frontend i obsługuje Vite;
żądania aplikacji Laravel wykonuje PHP.

Aby wejść do kontenera i korzystać ze wszystkich narzędzi w jednej powłoce:

```powershell
docker compose exec laravel bash
```

W tej powłoce dostępne są `php`, `composer`, `node`, `npm` i `npx`.

## Dokumentacja

- Laravel i Vite: https://laravel.com/framework/docs/13.x/vite
- Wymagania PHP i konfiguracja Nginx: https://laravel.com/framework/docs/13.x/deployment
