# API Specification: Project Phoenix

This document outlines the API endpoints for the user management module.

## Endpoints

| Method | URI                     | Action                  |
|--------|-------------------------|-------------------------|
| `GET`  | `/api/users`            | `index` - List all users|
| `GET`  | `/api/users/{user}`     | `show` - Get one user   |
| `POST` | `/api/users`            | `store` - Create a user |
| `PUT`  | `/api/users/{user}`     | `update` - Update a user|

### Example `store` Request

Here is an example of the JSON payload for creating a new user.

```json
{
  "name": "Alice",
  "email": "alice@example.com",
  "password": "supersecretpassword"
}
```