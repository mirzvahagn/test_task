# Task Management API - Technical Test

Full-stack application for managing tasks with Symfony 8 backend and Angular 20 frontend.

## How to Run

### Using Docker (recommended)

The easiest way to get started:

```bash
docker-compose up -d
```

That's it! The app will be available at:
- Frontend: http://localhost:4300
- API: http://localhost:8080/api/tasks

To stop everything:
```bash
docker-compose down
```

### Without Docker

**Backend:**
```bash
cd backend
composer install
php bin/console doctrine:migrations:migrate --no-interaction
symfony server:start --port=8080
# or just: php -S localhost:8080 -t public
```

**Frontend:**
```bash
cd frontend
npm install
npm start
```

The frontend expects the API at `http://localhost:8080/api/tasks` by default.

## Testing

Backend has functional tests covering all API endpoints:
```bash
cd backend
php bin/phpunit
```

Frontend tests can be run with:
```bash
cd frontend
npm test
```

## Technical Decisions

### Backend

I went with **Symfony 8** (latest LTS) running on PHP 8.4. Here's what I did differently:

- Used **UUID v7** for IDs instead of auto-increment integers - better for distributed systems and gives you time-based ordering for free
- Implemented proper **service layer** separating business logic from controllers
- Created **DTO classes** for request validation instead of validating entities directly
- Used native PHP 8 **enums** for status field instead of strings
- Made custom **WorkItem** entity instead of generic "Task" naming
- Added **EventListener** for global exception handling
- Implemented **pagination** with configurable page size (default 10, max 100)
- Added **search functionality** with LIKE queries on task titles

Database is MySQL 8.0 running in Docker. For local development without Docker you can easily switch to SQLite.

The API returns data wrapped in `{data: {...}, meta: {...}}` format for paginated endpoints and errors in `{error: {status_code: X, message: "..."}}` structure for consistency.

### Frontend

Built with **Angular 20** using the new standalone components approach (no NgModules).

Key choices:
- **Signals API** for reactive state management instead of RxJS BehaviorSubjects
- Standalone components throughout
- Reactive forms with proper validation
- Simple but functional UI (no fancy CSS frameworks, just SCSS)
- **Pagination** with Previous/Next controls and page metadata display
- **Search with debounce** (500ms delay) using RxJS operators
- **switchMap** to cancel previous search requests

I used the newer Angular Router and HttpClient APIs. The app has three routes: list, create, and edit.

### Infrastructure

Docker setup uses:
- Multi-stage build for the frontend (build with Node, serve with Nginx)
- PHP CLI image with built-in server for backend (simpler than FPM+Nginx)
- MySQL 8.0 container with health checks
- Named volumes for cache/logs and database persistence
- Automatic database migrations on backend startup

I used different ports (4300, 8080) to avoid conflicts with other services that might be running.

## What I'd Improve With More Time

1. **Authentication** - JWT tokens or session-based auth. Right now anyone can access everything.

2. **Advanced filtering** - Add filters by status `?status=pending` or date ranges.

3. **Sorting** - Allow sorting by different fields (title, date, status).

4. **Better error messages** - Current validation errors are basic. Could be more user-friendly.

5. **Loading states** - Add skeleton loaders instead of just a spinner.

6. **Optimistic updates** - Update UI immediately, rollback if API fails.

7. **Task description field** - Right now it's just title and status. Real tasks need descriptions.

8. **Due dates** - Would add a `dueDate` field and sort by it.

9. **More tests** - Current coverage is basic. Would add edge cases and integration tests.

10. **CI/CD pipeline** - GitHub Actions to run tests and build Docker images automatically.

11. **Production config** - Separate dev/prod docker-compose files, proper secret management.

12. **API documentation** - Swagger/OpenAPI spec would be nice to have.

13. **Task categories/tags** - Group tasks by projects or tags for better organization.

14. **Export functionality** - Export tasks to CSV or JSON.

15. **Bulk hours** total:
- Backend setup and entity design: ~1h
- API implementation with pagination and search: ~1h  
- Frontend components with pagination and search: ~1h
- Docker setup: ~45min
- Testing: ~1h
- Documentation: ~30min

Most time went into implementing the search with proper debounce and making sure pagination works correctly with search filters
- Testing: ~1h
- Documentation: ~30min

Most time went into making sure the Angular 20 stuff worked correctly since some syntax changed from v17.

## Tech Stack Summary

**Backend:**
- PHP 8.4, Symfony 8.0
- Doctrine ORM, MySQL 8.0
- PHPUnit for testing

**Frontend:**  
- Angular 20.1, TypeScript 5.8
- Standalone components, Signals
- SCSS for styling

**DevOps:**
- Docker & Docker Compose
- Multi-stage builds
- Nginx for serving frontend
