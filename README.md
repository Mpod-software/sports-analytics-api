# Sports Analytics API

A minimalist, high-performance RESTful API built from scratch to track, store, and manage sports match statistics. Designed with clean architecture, strict data validation, and secure database interactions using prepared statements.

## Features

* **RESTful Architecture:** Native handling of `GET` and `POST` HTTP request methods.
* **Lightweight Storage:** Powered by SQLite, requiring no complex server setup.
* **Secure Database Access:** Uses PDO prepared statements to mitigate SQL injection risks.
* **Strict Validation:** Validates required fields and rejects malformed requests.
* **Standardized Responses:** Returns structured JSON responses with accurate HTTP status codes such as `200 OK`, `201 Created`, `400 Bad Request`, and `405 Method Not Allowed`.

## Tech Stack

* **Backend:** PHP 8.4+ (PHP)
* **Database:** SQLite 3 (SQLite)
* **Data Format:** JSON

## Installation

Clone the repository:

```bash
git clone https://github.com/yourusername/sports-analytics-api.git
cd sports-analytics-api
```

Make sure PHP 8.4+ is installed and available in your system PATH.

Enable SQLite extensions in `php.ini`:

```ini
extension=pdo_sqlite
extension=sqlite3
```

Start the local development server:

```bash
php -S localhost:8000
```

The API will be available at:

```text
http://localhost:8000/api.php
```

## API Endpoints

### Get All Matches

```http
GET /api.php
```

Example response:

```json
{
  "status": "success",
  "count": 2,
  "data": [
    {
      "id": 1,
      "team_home": "Barcelona",
      "team_away": "Real Madrid",
      "score_home": 3,
      "score_away": 2,
      "match_date": "2026-07-01"
    }
  ]
}
```

### Create a Match

```http
POST /api.php
Content-Type: application/json
```

Request body:

```json
{
  "team_home": "Barcelona",
  "team_away": "Real Madrid",
  "score_home": 3,
  "score_away": 2,
  "match_date": "2026-07-01"
}
```

Example response:

```json
{
  "status": "success",
  "id": 3
}
```

## Error Handling

The API returns meaningful HTTP status codes and JSON error messages.

Example:

```json
{
  "status": "error",
  "message": "Missing required field: team_home"
}
```

Common status codes:

* `200 OK` — Request successful
* `201 Created` — Resource created successfully
* `400 Bad Request` — Invalid or incomplete input
* `405 Method Not Allowed` — Unsupported HTTP method

## Project Goals

This project demonstrates practical backend development concepts including:

* REST API design
* JSON request/response handling
* Database CRUD operations
* Input validation
* Secure SQL execution
* Error handling and API reliability
