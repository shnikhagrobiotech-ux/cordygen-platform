# Application boundaries
```mermaid
flowchart LR
  SF[apps/storefront] --> API[Laravel API /api/v1]
  CU[apps/customer] --> API
  API --> MOD[Modular monolith: admin crm commerce cms ai integrations]
  MOD --> PG[(PostgreSQL 18)]
  MOD --> RD[(Redis queue/cache)]
  MOD --> S3[(Object storage: MinIO local)]
  MOD --> MOCK[Mock Razorpay/Delhivery/WhatsApp - local only]
```
Customer tokens must never reach admin/CRM routes (enforced from M1.3).
