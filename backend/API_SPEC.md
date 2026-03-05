# KSK API v1

Base URL: `/api`

All responses use JSON envelope:

```json
{
  "success": true,
  "data": {},
  "error": null,
  "meta": {
    "timestamp": "2026-03-05T09:00:00+00:00",
    "api_version": "v1"
  }
}
```

Error envelope:

```json
{
  "success": false,
  "data": null,
  "error": {
    "code": "validation_failed",
    "message": "Validation error."
  },
  "meta": {
    "timestamp": "2026-03-05T09:00:00+00:00",
    "api_version": "v1"
  }
}
```

Auth:
- Header: `Authorization: Bearer <jwt>`
- Language: `Accept-Language: ru|kz|en`

Endpoints:
- `GET /api/health`
- `POST /api/auth/login`
- `GET /api/user/profile`
- `GET /api/feed`
- `GET /api/services`
- `GET /api/services/{id}`
- `POST /api/services` (admin)
- `PUT /api/services/{id}` (admin)
- `DELETE /api/services/{id}` (admin)
- `GET /api/requests`
- `GET /api/requests/{id}`
- `POST /api/requests`
- `PUT /api/requests/{id}`
- `DELETE /api/requests/{id}`
- `GET /api/admin/users?search=...` (admin)
- `POST /api/admin/announcements` (admin, multilingual payload)

Multilingual announcement payload:

```json
{
  "type": "news",
  "title_ru": "Заголовок",
  "title_kz": "Тақырып",
  "title_en": "Title",
  "content_ru": "Текст",
  "content_kz": "Мәтін",
  "content_en": "Content"
}
```
