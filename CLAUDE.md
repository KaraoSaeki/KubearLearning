# CLAUDE.md - KuberLearning Project

## Project Vision

KuberLearning is an advanced educational web platform designed to teach Docker and Kubernetes concepts through a **100% software-based simulation**. No real containers or clusters are ever executed - everything is simulated with realistic behavior, states, and outputs.

### Core Philosophy
- **Backend simulates a coherent virtual world** - Commands are interpreted, never executed
- **Database is the heart of the simulator** - All states are persisted and can be replayed
- **Users create logical architectures** - Not real infrastructure
- **Scalable and modular design** - Built for long-term evolution

---

## Technical Architecture

### Tech Stack

#### Backend
- **Framework**: Laravel 11.x (Latest)
- **Language**: PHP 8.3
- **Database**: MySQL 8.0 (via Docker)
- **ORM**: Eloquent
- **Authentication**: Laravel Sanctum (API tokens + SPA authentication)

#### Frontend
- **Framework**: Nuxt 3.x (Vue 3)
- **Styling**: Tailwind CSS 3.x
- **Terminal**: xterm.js
- **YAML Editor**: Monaco Editor
- **Visualization**: D3.js (future)

#### Infrastructure
- **Containerization**: Docker + docker-compose
- **Web Server**: Nginx (reverse proxy)
- **SSL**: Let's Encrypt (production)

---

## Architecture Rules

### Backend Structure
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Authentication controllers
│   │   │   ├── Api/            # API controllers
│   │   │   └── ...
│   │   ├── Middleware/
│   │   └── Requests/           # Form validation
│   ├── Models/                 # Eloquent models
│   ├── Services/               # Business logic
│   │   ├── Simulators/         # Docker & K8s simulators
│   │   └── ...
│   └── Enums/                  # Status enums
├── database/
│   ├── migrations/
│   └── seeders/
└── routes/
    └── api.php                 # API routes
```

### Frontend Structure
```
frontend/
├── components/
│   ├── terminal/               # xterm.js components
│   ├── editor/                 # Monaco editor components
│   ├── dashboard/              # Dashboard components
│   └── ui/                     # Reusable UI components
├── composables/                # Vue composables
├── layouts/                    # Page layouts
├── pages/                      # Route pages
├── stores/                     # Pinia stores
└── assets/                     # CSS, images
```

---

## Database Design

### Core Entities

1. **Users** - Authentication and ownership
2. **Simulations** - Container for Docker or K8s simulation sessions
3. **DockerContainers** - Simulated Docker containers
4. **KubernetesClusters** - Simulated K8s clusters
5. **KubernetesPods** - Simulated pods
6. **KubernetesDeployments** - Simulated deployments
7. **CommandHistory** - All commands executed by user
8. **SavedArchitectures** - Snapshots for reload/duplicate

### Entity Relationships
```
User (1) ──────< (N) Simulation
Simulation (1) ──────< (N) DockerContainer
Simulation (1) ──────< (1) KubernetesCluster
KubernetesCluster (1) ──────< (N) KubernetesDeployment
KubernetesDeployment (1) ──────< (N) KubernetesPod
Simulation (1) ──────< (N) CommandHistory
User (1) ──────< (N) SavedArchitecture
```

### Status Enums

#### Docker Container Status
- `created`, `running`, `paused`, `stopped`, `exited`, `dead`

#### Kubernetes Pod Status
- `Pending`, `Running`, `Succeeded`, `Failed`, `CrashLoopBackOff`, `ImagePullBackOff`, `Unknown`

#### Kubernetes Deployment Status
- `Available`, `Progressing`, `ReplicaFailure`

---

## Conventions

### Code Style
- **PHP**: PSR-12
- **JavaScript/Vue**: ESLint + Prettier
- **Database**: snake_case for columns, plural table names
- **API**: RESTful, JSON responses, proper HTTP status codes

### Naming Conventions
- Controllers: `{Resource}Controller`
- Services: `{Domain}Service` or `{Domain}Simulator`
- Models: Singular PascalCase
- Migrations: Laravel default timestamps
- API Routes: `/api/v1/{resource}`

### Git Conventions
- Feature branches: `feature/{description}`
- Bugfix branches: `fix/{description}`
- Commits: Conventional commits format

---

## Security Rules

1. **Never commit secrets** - Use .env files
2. **Validate all inputs** - Form Requests in Laravel
3. **Sanitize outputs** - Prevent XSS
4. **Use CSRF protection** - Laravel default
5. **Rate limiting** - On authentication endpoints
6. **Authorization** - Users can only access their own simulations

---

## API Design

### Authentication Endpoints
- `POST /api/v1/auth/register` - User registration
- `POST /api/v1/auth/login` - User login
- `POST /api/v1/auth/logout` - User logout
- `GET /api/v1/auth/user` - Get current user

### Simulation Endpoints
- `GET /api/v1/simulations` - List user simulations
- `POST /api/v1/simulations` - Create simulation
- `GET /api/v1/simulations/{id}` - Get simulation
- `DELETE /api/v1/simulations/{id}` - Delete simulation

### Docker Simulation Endpoints
- `POST /api/v1/simulations/{id}/docker/execute` - Execute docker command
- `GET /api/v1/simulations/{id}/docker/containers` - List containers

### Kubernetes Simulation Endpoints
- `POST /api/v1/simulations/{id}/kubernetes/execute` - Execute kubectl command
- `GET /api/v1/simulations/{id}/kubernetes/pods` - List pods
- `GET /api/v1/simulations/{id}/kubernetes/deployments` - List deployments

### Architecture Endpoints
- `POST /api/v1/architectures` - Save architecture
- `GET /api/v1/architectures` - List saved architectures
- `POST /api/v1/architectures/{id}/restore` - Restore architecture

---

## Simulator Design

### DockerSimulator
Handles interpretation of Docker commands:
- `docker run [options] image` - Creates simulated container
- `docker ps` - Lists running containers
- `docker logs [id]` - Shows simulated logs
- `docker stop [id]` - Changes container status
- `docker rm [id]` - Removes container from simulation

### KubernetesSimulator
Handles interpretation of kubectl commands:
- `kubectl get pods` - Lists pods in cluster
- `kubectl create deployment` - Creates deployment + pods
- `kubectl describe pod` - Shows pod details
- `kubectl scale deployment` - Adjusts replica count
- `kubectl apply -f` - Parses YAML and creates resources

### Realistic Behavior
- Containers have startup delays
- Pods can enter CrashLoopBackOff randomly or based on scenarios
- Events are generated for state changes
- Logs are generated based on container type

---

## Future Extensions (Post-MVP)

### Phase 2
- [ ] Services (ClusterIP, NodePort, LoadBalancer)
- [ ] ConfigMaps and Secrets
- [ ] Namespaces
- [ ] Docker volumes
- [ ] Docker networks

### Phase 3
- [ ] Ingress resources
- [ ] Horizontal Pod Autoscaler
- [ ] Resource limits (CPU, Memory)
- [ ] Node simulation

### Phase 4
- [ ] Guided scenarios with validation
- [ ] Progress tracking
- [ ] Achievements/badges
- [ ] Scenario marketplace

### Phase 5
- [ ] D3.js cluster visualization
- [ ] Real-time updates (WebSockets)
- [ ] Collaborative simulations

---

## TODO - Current Sprint

- [x] Project initialization
- [x] CLAUDE.md creation
- [ ] Database migrations
- [ ] Eloquent models
- [ ] Authentication system
- [ ] DockerSimulator service
- [ ] KubernetesSimulator service
- [ ] API endpoints
- [ ] Frontend setup
- [ ] Terminal component
- [ ] YAML editor component
- [ ] Dashboard pages
- [ ] Docker compose configuration
- [ ] README.md

---

## Known Constraints

1. **No real execution** - All Docker/K8s behavior is simulated
2. **Database-centric** - State must survive server restarts
3. **Multi-tenant** - Strict user isolation
4. **Scalability** - Design for thousands of concurrent simulations
5. **Educational focus** - Realistic outputs are critical for learning

---

## Development Commands

```bash
# Start development environment
docker-compose up -d

# Backend artisan commands
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed

# Frontend development
cd frontend && npm run dev

# Run tests
docker-compose exec backend php artisan test
```

---

*Last updated: Project initialization*
