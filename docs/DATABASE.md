# Database setup and security

The app reads DB_HOST, DB_USER, DB_PASSWORD and DB_NAME from server environment variables. Configure all four securely in the hosting environment before using the new connection file; .env.example documents the names but is not loaded automatically. Keep real values out of Git and do not use the previously exposed password. PHP requires the mysqli extension.

The previous database login was exposed publicly, including in Git history. Ask the database administrator to revoke or rotate it immediately, and configure a new least-privilege credential on the server. Updating this file does not invalidate the old credential or remove it from history. Coordinate the change with the database administrator so any live site is not unexpectedly interrupted. Review the repository history and GitHub guidance for removing sensitive data after rotation.
