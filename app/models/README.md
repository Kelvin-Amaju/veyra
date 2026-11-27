# Models

Database-backed models:

- `App\Core\Database` — shared PDO MySQL connection.
- `App\Models\User` — create, find, and validate users.
- `App\Models\Session` — create and revoke database sessions.

The app connects to MySQL using environment variables or the Laragon defaults in `app/config.php`.
