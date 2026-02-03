# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | :white_check_mark: |

## Reporting a Vulnerability

We take security seriously. If you discover a security vulnerability within KuberLearning, please follow these steps:

### Do NOT

- **Do not** open a public GitHub issue for security vulnerabilities
- **Do not** disclose the vulnerability publicly before it has been addressed

### Do

1. **Email us privately** at: [security@yourdomain.com] (replace with your actual security contact)
2. **Include** the following information:
   - Description of the vulnerability
   - Steps to reproduce
   - Potential impact
   - Any suggested fixes (optional)

### What to Expect

- **Acknowledgment**: We will acknowledge receipt within 48 hours
- **Assessment**: We will assess the vulnerability and determine its severity
- **Resolution**: We aim to resolve critical issues within 7 days
- **Credit**: We will credit you in our release notes (if desired)

## Security Best Practices for Contributors

### Environment Variables

- **Never** commit `.env` files or any file containing secrets
- Always use `.env.example` with placeholder values
- Use strong, unique passwords for all services

### Code Security

- Validate and sanitize all user inputs
- Use parameterized queries (Eloquent ORM handles this)
- Implement proper authentication and authorization
- Keep dependencies updated

### API Security

- All API endpoints require authentication (except public routes)
- Rate limiting is implemented on sensitive endpoints
- CORS is configured to allow only trusted origins

## Security Features

### Authentication

- Laravel Sanctum for API token authentication
- Password hashing with bcrypt
- CSRF protection enabled

### Data Protection

- All sensitive data is stored encrypted
- SQL injection prevention via Eloquent ORM
- XSS protection in Vue.js templates

## Disclosure Policy

When a security issue is reported and confirmed:

1. We will work on a fix privately
2. We will release the fix
3. We will publicly disclose the issue after the fix is available
4. We will credit the reporter (if desired)

## Contact

For security-related inquiries, please contact: [security@yourdomain.com]
