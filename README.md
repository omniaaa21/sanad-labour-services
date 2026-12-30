# SANAD LABOUR SERVICES

Flutter app + PHP web service + MySQL/MariaDB database.

```
Flutter app  -->  HTTP/JSON  -->  Apache + PHP (sanad_api)  -->  MySQL (sanad_labour_services)
```

| Folder / file | Purpose |
|---|---|
| `lib/main.dart` | The app screens |
| `lib/api_service.dart` | Calls the PHP web service |
| `backend/sanad_api/` | PHP endpoints |
| `database/sanad_labour_services.sql` | Creates the database and table |
| `docker-compose.yml`, `backend/Dockerfile` | Optional replacement for XAMPP |
| `screenshots/` | Evidence, grouped by type (see `screenshots/README.md`) |
| `GIT_SETUP.md` | How to push to GitHub safely |

## Option A - XAMPP

1. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. Open http://localhost/phpmyadmin, choose **Import**, select
   `database/sanad_labour_services.sql`, then click **Import** (or **Go**).
3. Copy the folder `backend/sanad_api` into `C:\xampp\htdocs\`, so that
   `C:\xampp\htdocs\sanad_api\health.php` exists.
4. Open http://localhost/sanad_api/health.php. It should say
   `API and database are connected.`

`config.php` uses XAMPP's default login: user `root`, empty password. Edit it if
yours is different.

## Option B - Docker (instead of XAMPP)

```
docker compose up --build
```

- API check: http://localhost:8080/sanad_api/health.php
- phpMyAdmin: http://localhost:8081 (user `sanad_user`, password `sanad_pass`)
- Stop: `docker compose down`. Stop and erase the data: `docker compose down -v`

Docker runs only the API and the database. The Flutter app and the Android
emulator run on your computer, not in Docker.

## Run the app

Do this once, in the folder that contains `pubspec.yaml`:

```
flutter create --platforms=android,web --project-name sanad_labour_services .
flutter pub get
```

`flutter create` adds the missing `android/` and `web/` folders and keeps the
existing `lib/main.dart`. Delete `test/widget_test.dart` if it is created; it is
a sample for a different app.

| Where the app runs | With XAMPP | With Docker |
|---|---|---|
| Chrome | `flutter run -d chrome` | `flutter run -d chrome --dart-define=API_BASE_URL=http://localhost:8080/sanad_api` |
| Android emulator | `flutter run` | `flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8080/sanad_api` |
| Real phone, same Wi-Fi | `flutter run --dart-define=API_BASE_URL=http://YOUR-PC-IP/sanad_api` | add `:8080` after the IP |

`10.0.2.2` is the Android emulator's name for your computer.

## Endpoints

| Endpoint | Method | JSON body | SQL |
|---|---|---|---|
| `health.php` | GET | - | connection check |
| `get_transactions.php` | GET | - | SELECT |
| `create_transaction.php` | POST | number, service, employee, civilId, crNumber | INSERT |
| `update_status.php` | POST | number, status | UPDATE status |
| `update_transaction.php` | POST | number, service, employee, civilId, crNumber | UPDATE details (no app screen uses it yet) |
| `delete_transaction.php` | POST | number | DELETE |

## Known limits

- Login and Register are still demonstration screens; no accounts are stored.
- The API has no login, so use it on your own computer only.

## Troubleshooting

- **"Could not connect to the server."** Open `health.php` in a browser first. If
  that works, check that the app uses the right address from the table above.
- **"Database error..."** Start MySQL and import the SQL file.
- **Apache will not start** - another program is using port 80.
- **Android release build only:** add
  `<uses-permission android:name="android.permission.INTERNET"/>` to
  `android/app/src/main/AndroidManifest.xml`.
