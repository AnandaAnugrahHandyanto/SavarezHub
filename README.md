# Savarez Hub

<p align="center">
  <img src="https://via.placeholder.com/800x200?text=Savarez+Hub+Banner" alt="Savarez Hub Banner">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Build-Pending-yellow" alt="Build Status">
  <img src="https://img.shields.io/badge/License-MIT-blue" alt="License">
  <img src="https://img.shields.io/badge/Version-0.1.0--alpha-green" alt="Version">
  <img src="https://img.shields.io/badge/Docs-Available-brightgreen" alt="Documentation">
</p>

## Project Description
Savarez Hub is a centralized command and control platform designed to manage and monitor distributed server infrastructure through the **Savarez Agent**. It provides a high-performance interface for system administration, real-time monitoring, and automated orchestration.

## Features (Planned)
- [ ] **Remote Terminal**: Full interactive SSH-like terminal in the browser.
- [ ] **Real-time Monitoring**: Live CPU, RAM, Disk, and Network metrics.
- [ ] **Command Orchestration**: Execute commands across multiple servers asynchronously.
- [ ] **File Management**: Remote file browsing, upload, and download.
- [ ] **Service & Package Management**: Remote management of system services and packages.
- [ ] **Plugin System**: Extend agent capabilities via modular plugins.

## Architecture Overview
Savarez Hub follows a **Clean Architecture** pattern, separating the core business logic from external frameworks.
- **Hub**: Laravel-based central orchestration server.
- **Agent**: Go-based lightweight binary deployed on target servers.
- **Protocol**: Secure communication via REST and WebSockets (mTLS).

## Technology Stack
- **Backend**: Laravel 13.x (PHP 8.5)
- **Frontend**: Vue 3 + Inertia.js + Tailwind CSS
- **Agent**: Go (Golang)
- **Database**: PostgreSQL + Redis
- **Infrastructure**: Docker + Nginx

## Development Status
Current Stage: **Stage 2 (Backend Core)** - *Foundation is Complete.*

## Project Structure
```text
SavarezHub/
├── agent/            # Go-based Agent
├── backend/          # Laravel Orchestrator
├── frontend/         # Vue 3 UI
├── shared/           # Common contracts & schemas
├── docs/             # Technical Documentation
└── deployment/       # Docker & Setup configs
```

## Documentation Index
Detailed technical documents are available in the [`/docs`](./docs) folder:
- [API Specification](./docs/API_SPECIFICATION.md)
- [Database Design](./docs/DATABASE_DESIGN.md)
- [Architecture Plan](./docs/ARCHITECTURE.md)
- [Master Development Plan](./docs/MASTER_DEVELOPMENT_PLAN.md)

## Getting Started
*Installation instructions will be provided in Stage 19 (Release Candidate).*

## Roadmap
See the full [ROADMAP.md](./docs/ROADMAP.md) for detailed phase planning.

## Contributing
Please read [CONTRIBUTING.md](./CONTRIBUTING.md) for details on our code of conduct and the process for submitting pull requests.

## License
This project is licensed under the MIT License - see the [LICENSE](./LICENSE) file for details.
