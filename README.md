# BFME Ladder User ID Extractor

Fetches the BFME Arena ladder (Patch 2.02), extracts usernames and user IDs, and lets you look up a user ID by username.

## Prerequisites

- [Docker](https://docs.docker.com/get-docker/) (and Docker Compose)

## Usage

### 1. Extract users from the ladder

Downloads the ladder page, parses it, and writes all users to `users.json`:

```bash
docker compose run --rm extract
```

Output: `users.json` in the project directory (one entry per user: `username`, `userId`).

### 2. Get user ID by username

Look up a user ID (case-insensitive):

```bash
docker compose run --rm get-user-id <username>
```

Example:

```bash
docker compose run --rm get-user-id Ahwehawe
# 579ebd94-9029-451c-9008-5b7fb1e9da47
```

Without arguments, the script prompts for a username:

```bash
docker compose run --rm get-user-id
# Username: Ahwehawe
```

## Output format

`users.json` is an array of objects:

```json
[
  { "username": "Ahwehawe", "userId": "579ebd94-9029-451c-9008-5b7fb1e9da47" },
  { "username": "Brav", "userId": "1a98ed00-7dd5-47dc-b574-eb4a9f3b866e" }
]
```

## Project structure

| File | Description |
|------|-------------|
| `extract-users.php` | Fetches the ladder URL and writes `users.json` |
| `get-user-id.php` | Looks up `userId` by `username` in `users.json` |
| `users.json` | Generated list of usernames and user IDs (gitignored) |
| `docker-compose.yml` | Services: `extract`, `get-user-id` |
| `Dockerfile` | PHP 8.2 CLI image |

## Running without Docker

With PHP 8.2 and the curl extension available locally:

```bash
php extract-users.php
php get-user-id.php <username>
```
