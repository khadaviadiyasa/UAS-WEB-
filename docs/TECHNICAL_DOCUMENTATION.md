# CargoTrace — Technical Documentation

## 1. System Architecture Diagram

```text
[Browser / API Client]
        │
        ▼
[Routes & Middleware]        ──► Session Auth / Sanctum Bearer Token & RoleMiddleware (admin, operator, customer)
        │
        ▼
[Form Request Validation]    ──► StoreShipmentRequest, StoreTrackingEventRequest, StoreExceptionRequest, etc.
        │
        ▼
[Controllers]                ──► Web & API Controllers (HTTP handling only)
        │
        ▼
[Service Layer]              ──► ShipmentService, TrackingService, EtaService, ExceptionService, AuditLogService, NotificationService
        │                        (DB Transactions, State Machine, Configurable Thresholds, Audit Trail)
        ├──────────────────────► [ExternalApiService] (Open-Meteo Weather API & Nominatim Geocoding via Http::timeout()->retry())
        ▼
[Models / Eloquent ORM]      ──► Relationships, Casts, Mass-Assignment ($fillable), Policies
        │
        ▼
[MySQL 8+ / SQLite Database] ──► Persistent storage with Foreign Keys, Unique Constraints & Indexes
```

---

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "owns (customer_id)"
    USERS ||--o{ TRACKING_EVENTS : "creates (created_by)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports (reported_by)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "resolves (resolved_by)"
    USERS ||--o{ NOTIFICATIONS : "receives (user_id)"
    USERS ||--o{ AUDIT_LOGS : "performs (user_id)"

    CARRIERS ||--o{ SHIPMENTS : "transports (carrier_id)"
    LOCATIONS ||--o{ SHIPMENTS : "origin (origin_id)"
    LOCATIONS ||--o{ SHIPMENTS : "destination (destination_id)"
    LOCATIONS ||--o{ TRACKING_EVENTS : "at (location_id)"

    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains (shipment_id)"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "logs (shipment_id)"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "experiences (shipment_id)"
    SHIPMENTS ||--o{ NOTIFICATIONS : "triggers (shipment_id)"
```

---

## 3. Data Dictionary (9 Core Tables)

1. **`users`**: `id`, `name`, `email` (unique), `password` (hashed), `role` (`admin`, `operator`, `customer`, indexed), `phone`, `company_name`, `created_at`, `updated_at`.
2. **`carriers`**: `id`, `code` (unique), `name`, `contact_email`, `contact_phone`, `website`, `is_active`, `created_at`, `updated_at`.
3. **`locations`**: `id`, `code` (unique), `name`, `city`, `country`, `type` (`PORT`, `AIRPORT`, `WAREHOUSE`, `HUB`), `latitude` (`DECIMAL(10,7)`), `longitude` (`DECIMAL(10,7)`), `created_at`, `updated_at`.
4. **`shipments`**: `id`, `shipment_number` (unique, indexed), `customer_id` (FK → `users`), `carrier_id` (FK → `carriers`), `origin_id` (FK → `locations`), `destination_id` (FK → `locations`), `cargo_type`, `weight`, `volume`, `expected_departure`, `expected_arrival`, `estimated_arrival`, `actual_departure`, `actual_arrival`, `current_status` (indexed), `is_delayed` (indexed), `delay_hours`, `delay_severity`, `delay_reason`, `notes`, `created_at`, `updated_at`.
5. **`shipment_items`**: `id`, `shipment_id` (FK → `shipments` CASCADE), `item_name`, `quantity`, `weight_kg`, `volume_cbm`, `hs_code`, `description`, `created_at`, `updated_at`.
6. **`tracking_events`**: `id`, `shipment_id` (FK → `shipments` CASCADE), `event_type`, `status`, `location_id` (FK → `locations`), `location_name`, `latitude`, `longitude`, `description`, `occurred_at` (indexed), `created_by` (FK → `users`), `created_at`, `updated_at`.
7. **`shipment_exceptions`**: `id`, `shipment_id` (FK → `shipments` CASCADE), `exception_type`, `severity`, `status` (indexed), `description`, `resolution_notes`, `detected_at`, `resolved_at`, `reported_by` (FK → `users`), `resolved_by` (FK → `users`), `created_at`, `updated_at`.
8. **`notifications`**: `id`, `user_id` (FK → `users` CASCADE), `shipment_id` (FK → `shipments` CASCADE), `title`, `message`, `type`, `data` (JSON), `read_at`, `created_at`, `updated_at`.
9. **`audit_logs`**: `id`, `user_id` (FK → `users` SET NULL), `action`, `entity_type`, `entity_id`, `old_values` (JSON), `new_values` (JSON), `ip_address`, `user_agent`, `created_at`.

---

## 4. Known Limitations & Future Work

- **Known Limitations**:
  - Weather telemetry and Geocoding rely on public APIs (Open-Meteo and Nominatim OpenStreetMap); when offline or rate-limited, `ExternalApiService` falls back gracefully to cached maritime telemetry without crashing.
  - Real-time hardware GPS / AIS vessel transponders and live customs EDI feeds are out of scope for this academic release; tracking milestones are recorded by operators via web or REST API.
  - Notifications are delivered in-app (`notifications` table); email/SMS/webhook delivery is not enabled by default.
- **Future Work**:
  - Queue-backed email/webhook notifications for `DELAY_ALERT` and `EXCEPTION_LOGGED`.
  - Automated vessel AIS feed polling and multi-leg route optimization.
  - PDF Bill of Lading & manifest export.

---

## 5. Attribution

- **Framework**: Laravel 12, Laravel Sanctum
- **Styling & Icons**: Tailwind CSS, FontAwesome 6 Free
- **Maps & Geocoding**: Leaflet.js, OpenStreetMap (`© OpenStreetMap contributors`), Nominatim Geocoding API
- **Charts & Weather**: Chart.js, Open-Meteo Forecast API
