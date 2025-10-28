# 🚀 Task Planner - Schnelle Einrichtung

## Voraussetzungen (einmalig pro PC)

### 1. Docker Desktop installieren
- Download: https://www.docker.com/products/docker-desktop/
- Installieren und Windows neu starten
- Docker Desktop öffnen und warten bis "Docker Desktop is running" angezeigt wird

### 2. WSL2 aktualisieren (falls nötig)
Falls Docker Desktop einen WSL-Fehler zeigt:
```powershell
# PowerShell als Administrator öffnen
wsl --update
wsl --shutdown
# Windows neu starten
```

## ⚡ Projekt starten (1 Befehl)

```powershell
# Im Projektordner
.\start.bat
```

Das war's! Das Skript:
- ✅ Prüft Docker Installation
- ✅ Erstellt fehlende Dependencies automatisch  
- ✅ Startet alle Container
- ✅ Wartet bis alles bereit ist
- ✅ Öffnet automatisch den Browser

## 🛑 Projekt stoppen

```powershell
.\stop.bat
```
oder
```powershell
docker compose down
```

## 🔧 Troubleshooting

### "docker: command not found"
- Docker Desktop installieren und starten
- Neues PowerShell-Fenster öffnen

### "Docker daemon is not running"
- Docker Desktop starten
- Warten bis grüner Status

### Container starten nicht
```powershell
# Logs ansehen
docker compose logs

# Alles neu bauen
docker compose down
docker compose up -d --build
```

### Ports bereits belegt
```powershell
# Andere Container stoppen
docker stop $(docker ps -q)

# Oder Ports in docker-compose.yml ändern:
# "8001:8000" statt "8000:8000"
```

## 📱 URLs nach dem Start

- **Frontend:** http://localhost:5173
- **Backend API:** http://localhost:8000/tasks  
- **API Docs:** http://localhost:8000/api-docs

## 🎯 Für andere PCs

1. Repository klonen
2. `.\start.bat` ausführen
3. Fertig!

Das neue Skript löst automatisch alle Probleme die wir hatten.
