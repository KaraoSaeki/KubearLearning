# KuberLearning

An advanced educational web platform to learn Docker and Kubernetes through 100% software-based simulation. No real containers or clusters are ever executed - everything is simulated with realistic behavior.

![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Kubernetes](https://img.shields.io/badge/Kubernetes-326CE5?style=for-the-badge&logo=kubernetes&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)

## 🎯 Project Goals

- **Learn by Doing**: Practice Docker and Kubernetes commands in a safe, simulated environment
- **No Installation Required**: Everything runs in your browser - no need to install Docker or Kubernetes locally
- **Realistic Experience**: Commands produce realistic outputs that mirror actual behavior
- **Save Your Work**: Save architectures, reload previous states, and experiment freely

## ✨ Features

### Docker Simulation
- `docker run` - Create and run containers
- `docker ps` - List running containers
- `docker logs` - View container logs
- `docker stop` - Stop containers
- `docker rm` - Remove containers
- `docker images` - List available images

### Kubernetes Simulation
- `kubectl get pods/deployments` - List resources
- `kubectl create deployment` - Create deployments
- `kubectl describe` - View resource details
- `kubectl scale` - Scale deployments
- `kubectl apply -f` - Apply YAML manifests
- `kubectl delete` - Remove resources

### Platform Features
- 🔐 User authentication (register, login, logout)
- 📊 Personal dashboard with simulation management
- 💾 Save and restore architectures
- 🌓 Light/Dark mode
- 📝 Monaco-based YAML editor for Kubernetes manifests
- 🖥️ Interactive terminal with xterm.js

## 🛠️ Tech Stack

### Backend
- **Laravel 11** - PHP framework
- **MySQL 8** - Database
- **Laravel Sanctum** - API authentication
- **symfony/yaml** - YAML parsing

### Frontend
- **Nuxt 3** - Vue.js framework
- **Tailwind CSS** - Styling
- **xterm.js** - Terminal emulation
- **Monaco Editor** - YAML editing
- **Pinia** - State management

### Infrastructure
- **Docker & Docker Compose** - Containerization
- **Nginx** - Reverse proxy

## 🚀 Quick Start

### Prerequisites
- Docker and Docker Compose installed
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/kuberlearning.git
   cd kuberlearning
   ```

2. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

3. **Start the application**
   ```bash
   docker-compose up --build
   ```

4. **Run database migrations** (in a new terminal)
   ```bash
   docker-compose exec backend php artisan migrate --seed
   ```

5. **Generate application key**
   ```bash
   docker-compose exec backend php artisan key:generate
   ```

6. **Access the application**
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000

### Demo Account
After running migrations with seed:
- Email: `demo@kuberlearning.com`
- Password: `password`

## 📁 Project Structure

```
kuberlearning/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Enums/          # Status enums
│   │   ├── Http/           # Controllers, Requests
│   │   ├── Models/         # Eloquent models
│   │   └── Services/       # Simulators
│   ├── database/
│   │   └── migrations/     # Database schema
│   └── routes/
│       └── api.php         # API routes
├── frontend/                # Nuxt.js SPA
│   ├── components/         # Vue components
│   ├── pages/              # Route pages
│   ├── stores/             # Pinia stores
│   └── layouts/            # Page layouts
├── docker/
│   └── nginx/              # Nginx configuration
├── docker-compose.yml      # Docker orchestration
├── CLAUDE.md               # Development documentation
└── README.md               # This file
```

## 🔧 Development

### Backend Commands
```bash
# Run migrations
docker-compose exec backend php artisan migrate

# Fresh migration with seed
docker-compose exec backend php artisan migrate:fresh --seed

# Clear cache
docker-compose exec backend php artisan cache:clear
```

### Frontend Commands
```bash
# Install dependencies (if running locally)
cd frontend && npm install

# Run development server
npm run dev

# Build for production
npm run build
```

## 📖 API Endpoints

### Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/v1/auth/register` | User registration |
| POST | `/api/v1/auth/login` | User login |
| POST | `/api/v1/auth/logout` | User logout |
| GET | `/api/v1/auth/user` | Get current user |

### Simulations
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/simulations` | List simulations |
| POST | `/api/v1/simulations` | Create simulation |
| GET | `/api/v1/simulations/{id}` | Get simulation |
| DELETE | `/api/v1/simulations/{id}` | Delete simulation |

### Docker Simulation
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/v1/simulations/{id}/docker/execute` | Execute docker command |
| GET | `/api/v1/simulations/{id}/docker/containers` | List containers |

### Kubernetes Simulation
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/v1/simulations/{id}/kubernetes/execute` | Execute kubectl command |
| GET | `/api/v1/simulations/{id}/kubernetes/pods` | List pods |
| GET | `/api/v1/simulations/{id}/kubernetes/deployments` | List deployments |

## 🗺️ Roadmap

### Phase 1 (MVP) ✅
- [x] User authentication
- [x] Docker command simulation
- [x] Kubernetes command simulation
- [x] Interactive terminal
- [x] YAML editor
- [x] Save/restore architectures

### Phase 2
- [ ] Docker networks and volumes
- [ ] Kubernetes Services
- [ ] ConfigMaps and Secrets
- [ ] Namespaces

### Phase 3
- [ ] Ingress resources
- [ ] Horizontal Pod Autoscaler
- [ ] Resource limits
- [ ] Node simulation

### Phase 4
- [ ] Guided learning scenarios
- [ ] Progress tracking
- [ ] Achievements system

### Phase 5
- [ ] D3.js cluster visualization
- [ ] Real-time updates (WebSockets)
- [ ] Collaborative simulations

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-source and available under the MIT License.

## ⚠️ Disclaimer

This is an educational simulation platform. Docker® is a registered trademark of Docker, Inc. Kubernetes® is a registered trademark of The Linux Foundation. This project is not affiliated with, endorsed by, or sponsored by Docker, Inc. or The Linux Foundation.
