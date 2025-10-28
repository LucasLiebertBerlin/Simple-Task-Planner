# Task Planner - Fullstack Application

Eine moderne Fullstack-Anwendung zur Verwaltung von Aufgaben (ToDos), entwickelt mit Symfony (Backend), Vue.js 3 (Frontend) und Docker.

## 🚀 Features

### Backend (Symfony)
- ✅ REST-API mit vollständigem CRUD für Aufgaben
- ✅ PHP 8.2 mit Symfony 6.3
- ✅ PostgreSQL Datenbankanbindung via Doctrine ORM
- ✅ API-Dokumentation mit Swagger (NelmioApiDocBundle)
- ✅ CORS-Konfiguration für Frontend-Kommunikation
- ✅ Validierung der API-Daten
- ✅ Umfassendes Error Handling mit HTTP-Statuscodes
- ✅ PHPUnit Tests für API-Endpoints

### Frontend (Vue.js)
- ✅ Vue.js 3 mit Composition API
- ✅ Mobile-First responsive Design
- ✅ Pinia für State Management
- ✅ Vue Router für Navigation
- ✅ Aufgaben hinzufügen, bearbeiten, löschen und als erledigt markieren
- ✅ Statistik-Dashboard (Total, Pending, Completed, Overdue)
- ✅ Überfällige Aufgaben werden hervorgehoben
- ✅ Saubere Komponenten-Architektur

### Docker
- ✅ Vollständiges Docker-Setup mit docker-compose
- ✅ Separate Container für Backend, Frontend und Datenbank
- ✅ Automatische Datenbank-Migration beim Start

## 📋 Technische Details

### Task-Eigenschaften
Jede Aufgabe verfügt über folgende Eigenschaften:
- `id`: integer (automatisch generiert)
- `title`: string (Pflichtfeld, max. 255 Zeichen)
- `description`: string (optional)
- `dueDate`: datetime (optional, ISO 8601 Format)
- `isDone`: boolean (Default: false)

### API-Endpoints

| Method | Endpoint | Beschreibung |
|--------|----------|--------------|
| GET | `/tasks` | Alle Aufgaben abrufen |
| POST | `/tasks` | Neue Aufgabe erstellen |
| PUT | `/tasks/{id}` | Aufgabe aktualisieren |
| DELETE | `/tasks/{id}` | Aufgabe löschen |

## 🛠️ Installation & Setup

### Voraussetzungen
- Docker Desktop (Windows/Mac) oder Docker Engine + Docker Compose (Linux)
- Git

### Schritt 1: Repository klonen
```bash
git clone <repository-url>
cd coding-challenge-horstmann
```

### Schritt 2: Docker Container starten
```bash
docker-compose up -d
```

Dieser Befehl:
1. Baut alle Docker Images
2. Startet PostgreSQL Datenbank
3. Installiert Symfony Dependencies
4. Führt Datenbank-Migrationen aus
5. Startet Symfony Backend auf Port 8000
6. Installiert Node.js Dependencies
7. Startet Vue.js Frontend auf Port 5173

### Schritt 3: Anwendung öffnen

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/tasks
- **API-Dokumentation (Swagger)**: http://localhost:8000/api-docs

## 📦 Projektstruktur

```
coding-challenge-horstmann/
├── backend/                    # Symfony Backend
│   ├── bin/                   # Console-Befehle
│   ├── config/                # Konfigurationsdateien
│   │   ├── packages/         # Bundle-Konfigurationen
│   │   ├── bundles.php       # Registrierte Bundles
│   │   ├── routes.yaml       # Routing-Konfiguration
│   │   └── services.yaml     # Service-Container
│   ├── migrations/            # Datenbank-Migrationen
│   ├── public/                # Öffentliches Verzeichnis
│   │   └── index.php         # Entry Point
│   ├── src/
│   │   ├── Controller/       # API Controller
│   │   │   └── TaskController.php
│   │   ├── Entity/           # Doctrine Entities
│   │   │   └── Task.php
│   │   └── Kernel.php        # Symfony Kernel
│   ├── tests/                 # PHPUnit Tests
│   │   └── Controller/
│   │       └── TaskControllerTest.php
│   ├── .env                   # Umgebungsvariablen
│   ├── composer.json          # PHP Dependencies
│   ├── Dockerfile            # Backend Docker Image
│   └── phpunit.xml.dist      # PHPUnit Konfiguration
│
├── frontend/                  # Vue.js Frontend
│   ├── src/
│   │   ├── components/       # Vue Komponenten
│   │   │   ├── TaskForm.vue  # Formular für neue Aufgaben
│   │   │   └── TaskItem.vue  # Einzelne Aufgabe
│   │   ├── router/           # Vue Router
│   │   │   └── index.js
│   │   ├── services/         # API Services
│   │   │   └── api.js
│   │   ├── stores/           # Pinia Stores
│   │   │   └── taskStore.js
│   │   ├── views/            # View Komponenten
│   │   │   └── TaskList.vue
│   │   ├── App.vue           # Root Komponente
│   │   ├── main.js           # Entry Point
│   │   └── style.css         # Globale Styles
│   ├── index.html            # HTML Template
│   ├── package.json          # Node Dependencies
│   ├── vite.config.js        # Vite Konfiguration
│   └── Dockerfile            # Frontend Docker Image
│
└── docker-compose.yml        # Docker Compose Konfiguration
```

## 🧪 Tests ausführen

### Backend Tests (PHPUnit)
```bash
docker-compose exec backend php vendor/bin/phpunit
```

## 🔧 Entwicklung

### Backend-Befehle

Symfony Console:
```bash
docker-compose exec backend php bin/console
```

Neue Migration erstellen:
```bash
docker-compose exec backend php bin/console make:migration
```

Migration ausführen:
```bash
docker-compose exec backend php bin/console doctrine:migrations:migrate
```

### Frontend-Befehle

NPM-Befehle im Container ausführen:
```bash
docker-compose exec frontend npm run <command>
```

## 🌐 API-Beispiele

### Aufgabe erstellen
```bash
curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Einkaufen gehen",
    "description": "Milch, Brot und Eier kaufen",
    "dueDate": "2024-10-30T18:00:00Z",
    "isDone": false
  }'
```

### Alle Aufgaben abrufen
```bash
curl http://localhost:8000/tasks
```

### Aufgabe aktualisieren
```bash
curl -X PUT http://localhost:8000/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Einkaufen erledigt",
    "isDone": true
  }'
```

### Aufgabe löschen
```bash
curl -X DELETE http://localhost:8000/tasks/1
```

## 🎨 Frontend-Features

### Mobile-First Design
- Responsive Layout für alle Bildschirmgrößen
- Touch-optimierte Bedienelemente
- Optimierte Navigation für mobile Geräte

### State Management mit Pinia
- Zentralisierter State für alle Aufgaben
- Computed Properties für gefilterte Listen (pending, completed, overdue)
- Automatische Reaktivität bei Änderungen

### Benutzerfreundlichkeit
- Inline-Bearbeitung von Aufgaben
- Bestätigungsdialog beim Löschen
- Visuelle Hervorhebung überfälliger Aufgaben
- Statistik-Dashboard mit Übersicht
- Erfolgs- und Fehlermeldungen

## 🔒 Sicherheit & Best Practices

### Backend
- Input-Validierung mit Symfony Validator
- Prepared Statements via Doctrine (SQL-Injection-Schutz)
- CORS richtig konfiguriert
- Error Handling mit aussagekräftigen HTTP-Statuscodes
- Typsichere PHP 8.2 Features

### Frontend
- XSS-Schutz durch Vue.js Template-System
- Axios für sichere HTTP-Requests
- Environment Variables für API-URL
- Validierung vor dem Absenden

## 📝 Bekannte Einschränkungen & Annahmen

1. **Authentifizierung**: Keine Benutzer-Authentifizierung implementiert (nicht Teil der Anforderungen)
2. **Pagination**: Keine Pagination bei vielen Aufgaben (für Produktionsumgebung empfohlen)
3. **Datenbankpersistenz**: Daten bleiben in Docker Volume erhalten, werden aber bei `docker-compose down -v` gelöscht
4. **Produktionssetup**: Für Produktion sollten zusätzliche Sicherheitsmaßnahmen getroffen werden (HTTPS, Secrets Management, etc.)

## 🛑 Troubleshooting

### Port bereits belegt
Falls Ports bereits belegt sind, können Sie diese in `docker-compose.yml` ändern:
- Backend: Port 8000
- Frontend: Port 5173
- Datenbank: Port 5432

### Container neu bauen
```bash
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### Logs anzeigen
```bash
# Alle Logs
docker-compose logs -f

# Nur Backend
docker-compose logs -f backend

# Nur Frontend
docker-compose logs -f frontend
```

### Datenbank zurücksetzen
```bash
docker-compose down -v
docker-compose up -d
```

## 👨‍💻 Entwickler

Lucas - Coding Challenge für Julian Horstmann

## 📄 Lizenz

MIT License


<img width="1885" height="935" alt="image" src="https://github.com/user-attachments/assets/bfaecd6e-d737-497e-8d9b-84c0c1792064" />

