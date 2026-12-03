# CargoTrace — Global Shipment Visibility & Tracking Platform
> **Web Programming 2 • Final Project (UAS)**  
> Built with Laravel 12, MySQL / SQLite, Eloquent ORM, REST API (Sanctum), Tailwind CSS, Leaflet.js, and Chart.js.

---

## 📌 Executive Summary & Problem Domain

In global freight forwarding, cargo information is fragmented across disparate carrier portals, logistics operators, and port authorities. Customers often lack real-time visibility into their shipments, while operators struggle with decentralized delay tracking and exception management.

**CargoTrace** is a production-grade software engineering portfolio project designed to solve these challenges:
- **Centralized Shipment Visibility**: Track multi-modal ocean and air freight across international ports and transit corridors.
- **Strict Lifecycle State Machine**: Enforces deterministic status progression (`CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`) with immutable terminal states.
- **Historical Tracking Timeline**: Append-only event history preventing tampering or overwriting of prior milestone logs.
- **Deterministic ETA & Delay Engine**: Real-time evaluation comparing Estimated Arrival against contractual SLAs, categorizing delay severities (`LOW`, `MEDIUM`, `HIGH`).
- **Disruption & Exception Desk**: Dedicated workflow for handling `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, and `DOCUMENTATION_ISSUE`.
- **Interactive OpenStreetMap + Weather Integration**: Dynamic Leaflet.js polyline mapping coupled with live external meteorological queries via Open-Meteo API.
- **Secure REST API**: Token-authenticated JSON endpoints powered by Laravel Sanctum with strict role-based access control (RBAC).

---

## 🏛 System Architecture

CargoTrace adheres strictly to the **Clean Architectural Separation** required by the project brief:

```
┌─────────────────────────────────────────────────────────────┐
│                       Client Layer                          │
│     Blade Templates + Tailwind CSS + Leaflet.js + Chart.js  │
└──────────────────────────────┬──────────────────────────────┘
                               │ HTTP / JSON
┌──────────────────────────────▼──────────────────────────────┐
│                    Routing & Middleware                     │
│         auth, role:admin, role:operator, auth:sanctum       │
└──────────────────────────────┬──────────────────────────────┘
                               │ Request Handling
┌──────────────────────────────▼──────────────────────────────┐
│                      Controllers Layer                      │
│     Web Controllers & Api Controllers (Decoupled Handlers)  │
└──────────────────────────────┬──────────────────────────────┘
                               │ Business Operations
┌──────────────────────────────▼──────────────────────────────┐
│                        Service Layer                        │
│   ├── ShipmentService      ├── TrackingService              │
│   ├── EtaService           ├── ExceptionService             │
│   ├── ExternalApiService   ├── AuditLogService              │
│   └── NotificationService                                   │
└──────────────────────────────┬──────────────────────────────┘
                               │ Data Persistence & External I/O
┌──────────────────────────────▼──────────────────────────────┐
│                     Models & External API                   │
│   ├── Eloquent Models (Shipment, TrackingEvent, etc.)       │
│   ├── Database (MySQL 8+ / SQLite)                          │
│   └── External HTTP Clients (Open-Meteo, Nominatim OSM)     │
└─────────────────────────────────────────────────────────────┘
```

---

## 🗄 Entity Relationship Diagram (ERD) & Schema

```mermaid
erDiagram
    users ||--o{ shipments : "consignee / customer"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "actor"
    users ||--o{ tracking_events : "logged_by"
    carriers ||--o{ shipments : "transports"
    locations ||--o{ shipments : "origin / destination"
    locations ||--o{ tracking_events : "checkpoint_location"
    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "historical_timeline"
    shipments ||--o{ shipment_exceptions : "disruptions"
    shipments ||--o{ notifications : "alerts"
```

### Data Dictionary

1. **`users`**: System credentials, identity, contact, and role authorization (`admin`, `operator`, `customer`).
2. **`carriers`**: Maritime shipping lines and logistics operators (code, name, contact, phone, website).
3. **`locations`**: International ports, container terminals, and air hubs with precise geographical coordinates (`latitude`, `longitude`).
4. **`shipments`**: Central shipment entity storing consignment numbers, consignee, carrier, route, weight/volume, expected/estimated schedules, status, and computed delay metrics.
5. **`shipment_items`**: Individual cargo lines, item quantities, gross weights, volumes, and Harmonized System (HS) codes.
6. **`tracking_events`**: Append-only milestone logs storing chronological event types, timestamps, coordinates, and actor IDs.
7. **`shipment_exceptions`**: Operational issues (`CUSTOMS_HOLD`, `WEATHER_DELAY`, etc.), severity levels (`LOW`, `MEDIUM`, `HIGH`, `CRITICAL`), workflow status (`OPEN`, `INVESTIGATING`, `RESOLVED`), and resolution notes.
8. **`notifications`**: In-app alerts informing customers and operators of status changes, delay warnings, and exception resolutions.
9. **`audit_logs`**: System audit trail capturing actor identity, action type, affected entity, JSON before/after state diffs, and IP addresses.

---

## ⚙ Business Rules & Engineering Implementations

### 1. Shipment Status Lifecycle State Machine (Slide 06)
- **Forward Progression**: `CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`.
- **Cancellation**: Shipments can only be `CANCELLED` prior to `DELIVERED`.
- **Terminal State Lock**: Once marked `DELIVERED`, status cannot be reverted back to prior transit states. Backend validation will throw a validation exception if attempted.

### 2. Deterministic ETA & Delay Evaluation (Slide 08)
- Computed deterministically whenever Estimated Arrival (`estimated_arrival`) is set or recalculated against contractual Expected Arrival (`expected_arrival`):
  - $\text{Delay Hours} = \text{round}((\text{Estimated} - \text{Expected}) / 3600)$
  - If $\text{Estimated} > \text{Expected}$:
    - $0 < \text{Delay} \le 6\text{ hours}$: Severity **`LOW`**
    - $6 < \text{Delay} \le 24\text{ hours}$: Severity **`MEDIUM`**
    - $\text{Delay} > 24\text{ hours}$: Severity **`HIGH`**
  - If $\text{Estimated} \le \text{Expected}$:
    - $\text{is\_delayed} = \text{false}$, Delay Severity = **`NONE`**

### 3. Chronological Tracking Timeline (Slide 07)
- Historical events are strictly append-only.
- Timestamps cannot be logged retroactively prior to existing latest events or in the future beyond clock drift tolerance.

### 4. External Services & Error Fault Tolerance (Slide 09)
- **Weather Integration**: Open-Meteo REST API queries real-time conditions (temperature, humidity, wind velocity, weather code) at port coordinates.
- **Fault Tolerance**: Requests timeout after 4 seconds and automatically fall back to cached data without crashing the host application.

---

## 👥 Role-Based Access Control (RBAC) Matrix (Slide 05)

| Capability / Resource | Administrator | Logistics Operator | Customer | Public Guest |
| :--- | :---: | :---: | :---: | :---: |
| Public Tracker Search (`/track`) | ✓ | ✓ | ✓ | ✓ |
| Operational Visibility Dashboard | ✓ (All) | ✓ (Operational) | ✓ (Own only) | ✗ |
| Create Shipments | ✓ | ✓ | ✗ | ✗ |
| Update Status & Log Events | ✓ | ✓ | ✗ | ✗ |
| Log & Resolve Exceptions | ✓ | ✓ | ✗ | ✗ |
| Manage Carriers & Locations | ✓ | ✗ | ✗ | ✗ |
| View System Audit Logs | ✓ | ✗ | ✗ | ✗ |
| Delete Shipments | ✓ | ✗ | ✗ | ✗ |

---

## 📡 REST API Specification (Sanctum Auth)

All endpoints return standardized JSON structures:
```json
{
    "success": true,
    "message": "Operation successful.",
    "data": { ... }
}
```

### Endpoints Table (Slide 12 & 13)

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Obtain Sanctum Bearer Token | Public |
| `POST` | `/api/register` | Register new Customer account | Public |
| `POST` | `/api/logout` | Revoke active API token | `auth:sanctum` |
| `GET` | `/api/user` | Get profile of authenticated user | `auth:sanctum` |
| `GET` | `/api/shipments` | List shipments (`search`, `status`, `carrier_id`, `origin_id`, `destination_id`, `date_from`, `date_to`, `delay_status`/`is_delayed`, `sort`, `direction`, `per_page`) | `auth:sanctum` |
| `POST` | `/api/shipments` | Create new shipment with items | `auth:sanctum` (Operator/Admin) |
| `GET` | `/api/shipments/{id}` | Retrieve single shipment detail | `auth:sanctum` (Ownership check) |
| `PATCH`| `/api/shipments/{id}` | Update shipment status, ETA, notes | `auth:sanctum` (Operator/Admin) |
| `DELETE`| `/api/shipments/{id}` | Delete shipment (audit logged) | `auth:sanctum` (Admin only) |
| `GET` | `/api/shipments/{id}/tracking` | List chronological tracking events | `auth:sanctum` |
| `POST` | `/api/shipments/{id}/tracking` | Append tracking event / advance status | `auth:sanctum` (Operator/Admin) |
| `GET` | `/api/shipments/{id}/exceptions`| List shipment disruptions | `auth:sanctum` |
| `POST` | `/api/shipments/{id}/exceptions`| Log operational exception | `auth:sanctum` (Operator/Admin) |
| `PATCH`| `/api/exceptions/{id}` | Resolve or advance exception status | `auth:sanctum` (Operator/Admin) |
| `GET` | `/api/carriers` | List active logistics carriers | Public |
| `POST` | `/api/carriers` | Register carrier | `auth:sanctum` (Admin only) |
| `GET` | `/api/locations` | List global ports and terminals | Public |
| `POST` | `/api/locations` | Register port location | `auth:sanctum` (Admin only) |
| `GET` | `/api/geocode` | Lookup port coordinates via Nominatim | `auth:sanctum` |
| `GET` | `/api/lacak/{resi}` | Public real-time shipment + maritime weather feed | Public |
| `GET` | `/api/live-map` | Live global map coordinates feed | Public |

> 💡 **Postman Collection**: Import `CargoTrace.postman_collection.json` located at the root of the repository to test all endpoints with pre-configured requests and token capture scripts.

---

## 🔑 Pre-Seeded Demo Accounts (Slide 19)

All demo accounts share the password: **`password`**

| Role | Email Address | Access Scope |
| :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.com` | Full master privileges, user management, audit logs, carriers/locations management. |
| **Logistics Operator** | `operator@cargotrace.com` | Shipment creation, tracking events recording, exception logging & resolution. |
| **Customer #1** | `customer@globaltrade.com` | Consignee of seeded shipments (`CT-202611-001`, `CT-202611-002`, `CT-202611-005`, etc.). |
| **Customer #2** | `customer2@pacificlogistics.com` | Consignee of seeded shipments (`CT-202611-003`, `CT-202611-004`, `CT-202611-006`, etc.; 10 shipments total `001`–`010`). |

---

## 🚀 Installation & Local Setup

### Prerequisites
- PHP 8.2 or 8.3+ with PDO, SQLite / MySQL, cURL, OpenSSL extensions enabled.
- Composer 2+.
- MySQL 8+ or SQLite 3.

### Quick Setup Steps

1. **Clone repository & navigate to project root**:
   ```bash
   git clone <your-repository-url>
   cd UAS-WEB--main
   ```

2. **Install dependencies**:
   ```bash
   composer install
   ```

3. **Configure environment variables**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   - **SQLite (quick local setup, default in `.env.example`)**: create an empty `database/database.sqlite` file.
   - **MySQL 8+ (recommended for XAMPP / production)**: set `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=dbdavi`, `DB_USERNAME=root`, `DB_PASSWORD=` in `.env` (or import `database/Databasemysql.sql`).

4. **Execute Database Migrations and Seeders** (seeds demo accounts, 10 shipments `CT-202611-001`..`010`, carriers, and international ports via `GlobalPortsSeeder`):
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Start Application Server**:
   ```bash
   php artisan serve
   ```
   *(On Windows, if `php artisan serve` fails to bind ports with `PHP_CLI_SERVER_WORKERS` enabled in `.env`, run `php artisan serve --no-reload` or `php -S 127.0.0.1:8000 -t public`.)*
   Open browser at: [http://localhost:8000](http://localhost:8000)

---

## 🧪 Automated Testing Suite (Slide 16)

The project includes unit and feature tests covering authentication, status transitions, ETA delay calculations, authorization, external API handling, and API contracts.

To execute the test suite:
```bash
php artisan test
```
*(Or directly via PHPUnit: `php vendor/phpunit/phpunit/phpunit`)*

### Test Coverage Summary:
- **`EtaDelayRuleTest`**: Validates On-time, LOW (0–6h), MEDIUM (6–24h), and HIGH (>24h) threshold calculation.
- **`StatusTransitionTest`**: Verifies forward transitions, prevents backwards jumps, and confirms `DELIVERED` terminal status immutability.
- **`AuthenticationTest`**: Verifies valid login, invalid login rejections, unauthenticated redirection, and customer self-registration.
- **`ShipmentManagementTest`**: Tests operator CRUD, customer access restrictions, and cross-customer isolation (403 checks).
- **`ApiEndpointsTest`**: Tests token generation, authenticated payload structures, event logging, and `/api/lacak/{resi}`.
- **`BlueprintComplianceTest`**: Verifies admin terminal status override + audit logs, RBAC master CRUD protection, Open-Meteo & Nominatim HTTP fault tolerance, configurable `cargotrace.php` thresholds, search/date-range/sorting filters, and delete audit logging.

---

## 🌐 Production Deployment Checklist (Slide 18, 22, 24)

Before submitting or deploying to a public server:
- Set `APP_ENV=production` and `APP_DEBUG=false` in the server `.env` so error responses never expose stack traces.
- Configure production MySQL credentials (`DB_CONNECTION=mysql`) and run `php artisan migrate --seed --force`.
- Run `php artisan config:cache` and `php artisan route:cache`.
- Ensure `.env` and local database dumps (`*.sqlite`, `dbdavi`) remain untracked in GitHub (`.gitignore`).

---

## 📜 Code Ownership & Attribution (Slide 20)

- **Student Name**: KHADAVI ADIYAKSA
- **Course**: Web Programming 2 • UAS Final Project
- **Framework**: Laravel 12 (PHP 8.2+)
- **Third-Party Libraries & Assets**:
  - CSS Styling: [Tailwind CSS](https://tailwindcss.com/)
  - Mapping: [Leaflet.js](https://leafletjs.com/) with map data by [OpenStreetMap contributors](https://www.openstreetmap.org/copyright)
  - Data Visualizations: [Chart.js](https://www.chartjs.org/)
  - Weather API: [Open-Meteo Free Weather API](https://open-meteo.com/)
  - Icons: [FontAwesome 6 Free](https://fontawesome.com/)
