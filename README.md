# Laravel Projekt Setup

### 1. Abhängigkeiten installieren

Installiere die PHP-Abhängigkeiten mit Composer:

```bash
$ composer install
```

Installiere die Node.js-Abhängigkeiten:

```bash
$ npm install
```

### 2. .env-Datei konfigurieren

Erstelle die `.env`-Datei, falls sie noch nicht existiert:

```bash
$ cp .env.example .env
```

Bearbeite die `.env`-Datei und passe die folgenden Konfigurationen an:

- Bearbeite die DB Connection
- Setze den ```REACT_APPLICATION_PORT``` (wegen CORS)

### 3. Anwendungsschlüssel generieren

Laravel benötigt einen Anwendungsschlüssel. Generiere diesen mit dem folgenden Befehl:

```bash
$ php artisan key:generate
```

### 4. Datenbank migrieren

Führe die Migrationen aus, um die Datenbank zu erstellen:

```bash
$ php artisan migrate
```

Falls Seed-Daten bereitgestellt werden sollen:

```bash
$ php artisan db:seed
```

### 5. Storage linken

```bash
$ php artisan storage:link
```

### 6. Optimizen

```bash
$ php artisan optimize
```


### 7. Server starten

Starte den lokalen Entwicklungsserver von Laravel:

```bash
$ php artisan serve
```

