## Dokumentacja API

W celu ułatwienia testowania i eksploracji backendu, projekt został wyposażony w dokumentację API Swagger (OpenAPI). Po uruchomieniu projektu:

`http://localhost:8080/api/documentation`
## nwidart
Aplikacja została napisana modułowo przy wykorzystaniu nwidart, nie jest on jednak skonfigurowany do końca, nie było to celem zadania, aplikacja działa
## front
front działa z vue i bootstrap
## Uruchomienie Środowiska Lokalnego

Poniższe kroki opisują, jak uruchomić kompletne środowisko deweloperskie na lokalnej maszynie.

### Wymagania
-   Docker i Docker Compose
-   Composer
-   Node.js i NPM

### Kroki Instalacyjne

1.  **Klonowanie Repozytorium**
    ```bash
    git clone [ADRES REPO]
    cd [NAZWA REPO]
    ```

2.  **Konfiguracja Pliku Środowiskowego**
    Skopiuj przykładowy plik `.env`, który jest używany przez Laravel i Docker Compose.
    ```bash
    cp .env.example .env
    ```
    Otwórz plik `.env` i upewnij się, że zmienna `APP_PORT` jest ustawiona na port, który nie jest zajęty na Twoim komputerze (domyślnie `8080`).

3.  **Instalacja Zależności PHP**
    Użyj Composera do zainstalowania wszystkich pakietów backendowych.
    ```bash
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v "$(pwd):/var/www/html" \
        -w /var/www/html \
        laravelsail/php83-composer:latest \
        composer install
    ```

4.  **Uruchomienie Kontenerów Docker**
    Użyj skryptu `sail` do zbudowania i uruchomienia kontenerów aplikacji w tle.
    ```bash
    ./vendor/bin/sail up -d
    ```

5.  **Generowanie Klucza Aplikacji**
    Wygeneruj unikalny klucz wymagany przez Laravela.
    ```bash
    ./vendor/bin/sail artisan key:generate
    ```

6.  **Uruchomienie Migracji Bazy Danych**
    Stwórz strukturę bazy danych, uruchamiając migracje dla głównego modułu.
    ```bash
    ./vendor/bin/sail artisan module:migrate Patient
    ```

7.  **Import Danych Początkowych**
    Wypełnij bazę danych przykładowymi danymi pacjentów z pliku (dodaj plik do folderu pivate w storage) `results.csv`.
    ```bash
    ./vendor/bin/sail artisan import:results
    ```

8.  **Instalacja Zależności i Uruchomienie Frontendu**
    Zainstaluj pakiety NPM i uruchom serwer deweloperski Vite w trybie `watch`.
    ```bash
    ./vendor/bin/sail npm install
    ./vendor/bin/sail npm run dev
    ```
    *Serwer Vite musi działać w osobnym oknie terminala przez cały czas pracy nad frontendem.*

9.  **Gotowe!**
    -   Aplikacja frontendowa jest dostępna pod adresem: `http://localhost:8080`
    -   Dokumentacja API (Swagger) jest dostępna pod adresem: `http://localhost:8080/api/documentation`

10.  **Uwagi!**
    - Jeśli sail zgłosi uwagi odnośnie braków w .env uzupełnij je
11. **Opcjonalnie**
    Możesz uruchomić osobno testy, lecz gitlabowe CI/CD również je uruchamia
12. *CI/CD*
    Pipeline uruchamia się przy każdym pushu na gitlab
