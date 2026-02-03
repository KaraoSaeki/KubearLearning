# Contributing to KuberLearning

Thank you for your interest in contributing to KuberLearning! This document provides guidelines for contributing.

## Code of Conduct

Please be respectful and constructive in all interactions. We aim to foster an inclusive and welcoming community.

## How to Contribute

### Reporting Bugs

1. Check if the issue already exists
2. Create a new issue using the bug report template
3. Provide as much detail as possible

### Suggesting Features

1. Check if the feature has already been suggested
2. Create a new issue using the feature request template
3. Explain the use case and benefits

### Pull Requests

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Run tests and linting
5. Commit with clear messages (`git commit -m 'Add amazing feature'`)
6. Push to your fork (`git push origin feature/amazing-feature`)
7. Open a Pull Request

## Development Setup

### Prerequisites

- Docker and Docker Compose
- PHP 8.3+ (for local development)
- Node.js 20+ (for local development)
- Composer

### Local Setup

```bash
# Clone the repository
git clone https://github.com/yourusername/kuberlearning.git
cd kuberlearning

# Copy environment files
cp .env.example .env
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env

# Start with Docker
docker-compose up --build

# Or run locally
cd backend && composer install && php artisan serve
cd frontend && npm install && npm run dev
```

## Coding Standards

### PHP (Backend)

- Follow PSR-12 coding standard
- Use type hints
- Write meaningful variable names
- Add PHPDoc comments for public methods

### TypeScript/Vue (Frontend)

- Use TypeScript for type safety
- Follow Vue 3 Composition API patterns
- Use Tailwind CSS for styling
- Keep components small and focused

## Security

⚠️ **Never commit secrets, API keys, or credentials**

- Use `.env` files for configuration
- Check `.gitignore` before committing
- Report security vulnerabilities privately (see SECURITY.md)

## Questions?

Feel free to open an issue for questions or discussions.
