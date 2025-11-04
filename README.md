# TODO Monorepo Application

A full-stack TODO application with a Symfony JSON API backend and SvelteKit frontend with server-side rendering.

## Project Structure

```
├── backend/            # Symfony PHP API backend
├── frontend/           # SvelteKit frontend application
├── docker/             # Docker configuration files
└── docker-compose.yml  # Database services configuration
```

## Architecture Overview

### Backend (Sirvoy)
- **Framework**: Symfony
- **API Type**: JSON-only API (no templating)
- **Database**: MySQL with Doctrine ORM
- **Authentication**: Uses `author_id` GUID for user identification
- **Run Command**: `symfony server:start`

### Frontend (SvelteKit)
- **Framework**: SvelteKit with SSR (Server-Side Rendering)
- **Authentication Flow**:
  1. Checks for `author_id` in cookies on initial request
  2. If missing, requests new `author_id` from backend and sets cookie
  3. Fetches TODO items for the authorized user
- **Client-Side**: Optimistic updates with direct API communication
- **Run Command**: `npm run dev`

### Database Services
- **MySQL**: Primary database
- **phpMyAdmin**: Database management interface
- **Run Command**: `docker-compose up -d`

## Prerequisites

- Docker and Docker Compose
- PHP with Composer
- Node.js (developed with v20)
- Symfony CLI (optional, but recommended)

## Local Development Setup

### 1. Start Database Services

```bash
docker-compose up -d
```

This starts:
- MySQL database on `localhost:3306`
- phpMyAdmin on `http://localhost:8080`

### 2. Backend Setup

```bash
cd backend

# Install PHP dependencies
composer install

# Run database migrations
php bin/console doctrine:migrations:migrate

# Start Symfony development server
symfony server:start
```

Backend will be available at: `http://localhost:8000`

### 3. Frontend Setup

```bash
cd frontend

# Install Node.js dependencies (if not already done)
npm install

# Start SvelteKit development server
npm run dev
```

Frontend will be available at: `http://localhost:5173` (or similar port)

## API Flow

1. **Initial Request**: User visits the application
2. **Authorization Check**: SvelteKit checks for `author_id` cookie
3. **New User**: If no `author_id`, backend generates new GUID and sets cookie
4. **Data Fetching**: SvelteKit fetches TODOs for the authorized user
5. **SSR**: Server renders page with user's TODO data
6. **Client Hydration**: Browser takes over and enables optimistic UI updates
7. **Direct API Communication**: Client talks directly to backend with `X-Author-Id` header

## Security Notes

⚠️ **Current Limitations**:
- `author_id` is just a GUID without validation
- No user authentication/authorization system
- GUIDs can be spoofed via `X-Author-Id` header
- Backend only prevents modifying other users' TODOs at the data layer

## Known Issues & Future Improvements

1. **Security**: 
   - Store GUIDs in a separate table with validation
   - Implement proper user authentication

2. **JavaScript Dependency**:
   - Forms don't work without JavaScript
   - Should implement Remix-like progressive enhancement

3. **Deployment**:
   - Dockerize backend and frontend for consistent environments
   - Currently only database is containerized

## Development Notes

- Backend runs on Symfony development server (not containerized)
- Frontend runs on SvelteKit development server (not containerized)  
- Database changes may require running migrations on fresh setup
- The application uses optimistic updates for better perceived performance

## Troubleshooting

**Database Connection Issues**:
- Ensure Docker containers are running: `docker-compose ps`
- Check MySQL is accessible on port 3306

**Migration Issues**:
- If starting fresh, you may need to create the database schema
- Run: `cd backend && php bin/console doctrine:schema:update --force`

**Port Conflicts**:
- Backend: Change port with `symfony server:start --port=8001`
- Frontend: SvelteKit will automatically find an available port