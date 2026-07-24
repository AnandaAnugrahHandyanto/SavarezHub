
## 7. Communication
- **REST API**: For configuration, management, and resource CRUD.
- **WebSocket**: Full-duplex for Terminal, Real-time Metrics, and Live Logs.
- **Protocol**: Standard HTTP/2 + TLS 1.3.

## 8. Authentication
- **User**: Stateful Session (Laravel Sanctum/Fortify).
- **Agent**: mTLS (mutual TLS) for secure, machine-to-machine authentication.
- **Future**: Integration with OIDC/OAuth2 for centralized corporate identity.

## 9. Deployment
- **Container**: Docker + Docker Compose.
- **Reverse Proxy**: Nginx.
- **Service Manager**: Systemd (on target servers).
- **Environment**: Linux (Standard distro-agnostic environment).

## 10. CI/CD
- **Git Strategy**: Gitflow.
- **Build**: GitHub Actions (Docker image building).
- **Testing**: PHPUnit (Backend), Vitest (Frontend), Testcontainers (E2E).

## 11. Monitoring Stack
- **Logging**: ELK Stack or Graylog.
- **Metrics**: Prometheus + Grafana (for internal system health).
- **Tracing**: OpenTelemetry.

## 12. Development Tools
- **Formatter**: Prettier (Frontend), Pint (PHP).
- **Linter**: ESLint (Frontend), Larastan/PHPStan (Backend).
- **Testing**: Pest (PHP), Vitest.
- **Documentation**: Markdown + Swagger (OpenAPI).

## 13. Rejected Technologies
- **Python (Agent)**: Rejected due to significant runtime memory footprint compared to Go.
- **MongoDB**: Rejected because relational data structure (Servers/Commands) is critical.
- **React**: Rejected for UI, favoring Vue 3's simplicity in integrating with Laravel's ecosystem via Inertia.js.

## 14. Future Technology Roadmap
- **Wasm**: Running lightweight data-transformation modules inside agents.
- **gRPC**: If inter-service communication between Hub instances becomes necessary.
- **eBPF**: Advanced system monitoring within the Go agent.
