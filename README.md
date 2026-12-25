# AI Automation Engineering Academy

An open, project-based learning program planned for aspiring AI automation engineers: 90 study sessions, 16 modules, ten required projects, and five optional projects across n8n, Make, and Zapier. The target is portfolio-ready junior competency, without a guarantee of employment or expert mastery.

**Current state:** Phase 2 (Laravel foundation) is accepted and Phase 3 (the learning loop) has started, with the [M01 lesson files](content/m01/) and the [P01 brief](content/pilot/P01.md). The app runs locally: a learner can register, choose study days, read a Module 1 lesson, and complete it. Module 1 opens once you import and publish it (see [Run it locally](#run-it-locally)); the full course is not written. See [project status](docs/STATUS.md) for verified progress and the next task.

## Project documents

All project plans and progress live in `docs/`:

| Need | Document |
| --- | --- |
| Current progress and next task | [Status](docs/STATUS.md) |
| Product scope, UX, phases, tasks | [Plan](docs/PLAN.md) |
| Screens, flows, responsive states (first slice) | [UX](docs/UX.md) |
| Server actions and permissions (first slice) | [Backend](docs/BACKEND.md) |
| Database and content files (first slice) | [Data model](docs/DATA-MODEL.md) |
| Modules, projects, assessment contract | [Curriculum](docs/CURRICULUM.md) |
| Stack, boundaries, data model | [Architecture](docs/ARCHITECTURE.md) |
| Engineering rules and test gates | [Quality](docs/QUALITY.md) |
| Learning sources, free routes, attribution | [Resources](docs/RESOURCES.md) |
| Accepted choices, open questions, risks | [Decisions](docs/DECISIONS.md) |

AI agents and developers should also read [AGENTS.md](AGENTS.md).

## Open in VS Code

```bash
git clone https://github.com/Manuel00216/ai-automation-engineering-academy.git
code ai-automation-engineering-academy
```

## Run it locally

The app needs PHP 8.4 or newer, Composer, MySQL 8.4, and Node 22.12 or newer. These steps are for Ubuntu 26.04. On Windows, use Ubuntu through WSL 2 (ADR-031): run this once in PowerShell, and restart if asked.

```powershell
wsl --install -d Ubuntu-26.04
```

Inside Ubuntu, install the tools:

```bash
sudo apt update
sudo apt install -y php8.5-cli php8.5-mbstring php8.5-xml php8.5-curl php8.5-mysql php8.5-zip php8.5-intl php8.5-bcmath composer mysql-server nodejs npm unzip git
```

Open MySQL with `sudo mysql`, then create the two databases with a password of your own:

```sql
CREATE DATABASE academy CHARACTER SET utf8mb4;
CREATE DATABASE academy_testing CHARACTER SET utf8mb4;
CREATE USER 'academy'@'localhost' IDENTIFIED BY 'your-local-password';
CREATE USER 'academy'@'127.0.0.1' IDENTIFIED BY 'your-local-password';
GRANT ALL PRIVILEGES ON academy.* TO 'academy'@'localhost', 'academy'@'127.0.0.1';
GRANT ALL PRIVILEGES ON academy_testing.* TO 'academy'@'localhost', 'academy'@'127.0.0.1';
EXIT;
```

Then, in the project folder:

```bash
cp .env.example .env
nano .env              # put your password after DB_PASSWORD=
composer run setup     # packages, app key, tables, styles
php artisan serve
```

Open <http://localhost:8000> and register an account. To load the Module 1 lessons, run the two commands below; publishing asks first, because a published version cannot change.

```bash
php artisan content:import content/m01
php artisan content:publish 1.0
```

- `php artisan test` runs the tests. They empty the `academy_testing` database each time.
- `php artisan user:make-admin you@example.test` makes an account an administrator.
- `php artisan user:reset-password you@example.test` sets a new password; the local app sends no email.
- `php artisan user:delete you@example.test` deletes an account and everything under it, after a confirmation.
- `php artisan db:seed --class=SampleCurriculumSeeder` adds a small made-up curriculum for trying things out. It is not the course.

The Node version here only builds the app's styles. The n8n lessons need Node 24 or newer ([Architecture](docs/ARCHITECTURE.md)).

## Public repository boundaries

Use synthetic or authorized sandbox data. Do not commit credentials, private learner/customer records, unsanitized workflow exports, or copied third-party courses. Original code is under [MIT](LICENSE); original curriculum content is under [CC BY 4.0](CONTENT_LICENSE.md). See [resource attribution](docs/RESOURCES.md), [contribution guide](CONTRIBUTING.md), and [security policy](SECURITY.md).
