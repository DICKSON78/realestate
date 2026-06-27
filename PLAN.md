# REMS — Roadmap to the Greatest Real Estate System in Africa

## Guiding Principles
- **East Africa first** (Tanzania, Kenya, Uganda) — mobile money, Swahili, offline-capable
- **Sales pipeline is the heart** — Quotation → Reservation → Contract must be seamless
- **Mobile money is not optional** — M-Pesa is the payment infrastructure of Africa
- **Dead code is technical debt** — clean before you build

---

## Phase 1: Core Sales Pipeline (Weeks 1–2)

### 1.1 Quotation Workflow (3 days)
**Why**: Quotation model exists with *zero UI*. Sales can't happen without it.
- **Model**: Already exists (`quotations` table, `Quotation` model) — add `scopePending()`, `scopeExpired()`
- **Controller**: Create `QuotationController` (Inertia) with `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`, `send`
- **Vue Pages**:
  - `Index.vue` — card-style list with status badges (draft→sent→accepted→rejected→expired), total amounts, client name, valid-until date
  - `Show.vue` — maroon banner with quotation number + status, below: items table (description, qty, unit price, total), discount, tax, grand total, client info, action buttons (Send, Accept, Reject, Download PDF)
  - `Create.vue` / `Edit.vue` — form: select lead OR client, property selector, dynamic line items (add/remove rows), discount %, tax %, valid-until date picker
- **PDF generation**: DomPDF template for quotation (company letterhead, line items, terms)
- **Route**: `/quotations`, `/quotations/create`, `/quotations/{id}`, `/quotations/{id}/edit`
- **Sidebar**: Add "Quotations" link under CRM section

### 1.2 Reservation Web UI (2 days)
**Why**: API only — no browser interface. Critical gap.
- **Controller**: Create `ReservationController` (Inertia) with `index`, `create`, `store`, `show`, `confirm`, `cancel`
- **Vue Pages**:
  - `Index.vue` — card list with reservation number, property, client, fee amount, status, expiry countdown
  - `Show.vue` — banner with reservation details, below: property info, client info, fee payment status, certificate upload, Confirm/Cancel buttons
  - `Create.vue` — select property (only available/for-reservation), select client, enter reservation fee, auto-generate number
- **Route**: `/reservations`, `/reservations/create`, `/reservations/{id}`
- **Integration**: After reservation confirmed → auto-create contract with pre-filled data

### 1.3 Pipeline Linking (2 days)
**Why**: Lead → Quotation → Reservation → Contract should be one flow
- Add "Create Quotation" button on Lead Show page
- Add "Create Reservation" button on Quotation Show page (when accepted)
- Add "Create Contract" button on Reservation Show page (when confirmed)
- Pre-populate each step from the previous one
- Activity logging at each transition

---

## Phase 2: Communication & Payments (Weeks 3–4)

### 2.1 Mobile Money Integration (5 days)
**Why**: The single most important feature for Africa. Without it, the system is incomplete.
- **Service**: Create `MobileMoneyService` with provider abstraction
- **Provider 1**: M-Pesa Tanzania (Vodacom) Open API
- **Provider 2**: Tigo Pesa / Airtel Money as fallback
- **Endpoints**: `POST /api/payments/mobile/initiate`, `POST /api/payments/mobile/callback`
- **Web UI**: "Pay via M-Pesa" button on:
  - Reservation fee
  - Contract deposit
  - Installment payment
  - Invoice payment
- **Callback handler**: Update payment status, mark installment/reservation as paid
- **Dashboard**: Payment status indicator with transaction reference
- **Testing**: Sandbox credentials from providers

### 2.2 SMS / Email Notifications (3 days)
**Why**: Stubs only. Real transactional communication is essential.
- **SMS Provider**: Africa's Talking API (best coverage across Africa)
- **Events to notify**:
  - Quotation sent → SMS to client with link
  - Reservation confirmed → SMS with property details + next steps
  - Payment received → SMS receipt with transaction ref
  - Payment overdue → reminder SMS
  - Site visit scheduled → SMS with date/time/property address
  - Contract signed → SMS confirmation
- **Email**: Laravel Mail with Mailgun/SMTP for richer communication (PDF receipts, contracts)
- **Template system**: Editable notification templates (stored in DB or Markdown files)
- **Queue**: All notifications dispatched via queue (Horizon) — never block the request

### 2.3 Notification Preference UI (1 day)
- Per-user/client toggle: SMS on/off, Email on/off, WhatsApp on/off
- Per-event-type settings

---

## Phase 3: Public Face & Access (Weeks 5–6)

### 3.1 Public Property Listings (4 days)
**Why**: Zero public property search. A real estate system must let people browse properties.
- **Page**: `Public/Properties.vue` — grid of property cards with:
  - Image gallery (first 3 images)
  - Price, location, bedrooms, size
  - Status badge (Available, Sold, Reserved)
  - "Inquire" button → leads to contact form
- **Search/Filter**:
  - Region / District dropdowns
  - Property type (land, house, commercial, apartment)
  - Price range slider
  - Bedroom count
  - Status filter
- **Detail page**: `Public/PropertyShow.vue` — full gallery, description, features, location map, contact agent form, similar properties
- **SEO**: Meta tags, Open Graph, sitemap generation
- **Lead capture**: Inquiry form auto-creates a Lead with source="website"

### 3.2 Swahili + English Localization (3 days)
**Why**: Bilingual = instant adoption across Tanzania, Kenya, Uganda.
- **Library**: Laravel localization (`resources/lang/` or JSON translation files)
- **Scope**: All UI labels, form fields, statuses, error messages, notifications
- **Switcher**: Language toggle in header (flag icon or dropdown)
- **Vue integration**: Wrap all static text in `{{ $t('key') }}` or use `__()` helper
- **Translations**: Start with ~200 essential strings (nav, buttons, statuses, date formats)
- **Number format**: Swahili locale uses `.` for thousands, `,` for decimals

### 3.3 Offline-Capable PWA (3 days)
**Why**: Internet is unreliable in many African markets. An offline-first approach is a differentiator.
- **Service Worker**: Cache app shell + API responses
- **IndexedDB**: Store recent properties, clients, leads locally
- **Sync queue**: Queue mutations (create lead, mark visit) when offline, sync when online
- **Install prompt**: "Add to Home Screen" for mobile users
- **Lighthouse**: Target PWA score > 80

---

## Phase 4: Financial & Operations (Weeks 7–8)

### 4.1 Commission Engine (3 days)
**Why**: Agency revenue model. Track who earns what per deal.
- **Model**: `Commission` — agent_id, deal_type (quotation/reservation/contract), deal_id, commission_rate, commission_amount, status, paid_at
- **Configuration**: Per-agent rate, per-property-type rate, flat vs percentage
- **UI**: 
  - Commission list with status (pending → approved → paid)
  - Agent dashboard: "My Commissions" view
  - Auto-calculation when contract is signed
- **Payout**: Bulk pay via mobile money integration

### 4.2 Expense Tracking (3 days)
**Why**: No operational finance. Agencies need to track spend per branch.
- **Model**: `Expense` — branch_id, category (marketing, utilities, transport, office, salaries), amount, description, receipt_path, approved_by, incurred_date
- **UI**: 
  - Create expense with receipt upload
  - List with filters (branch, category, date range)
  - Monthly expense report per branch
- **Integration**: Link expenses to branch-level P&L reports

### 4.3 Role-Based Permissions (4 days)
**Why**: Two roles (admin/client) is not enough. Need granular access control.
- **Library**: Spatie/laravel-permission
- **Roles**: Super Admin, Director, Branch Manager, Agent, Accountant, Receptionist
- **Permissions**: ~40 granular permissions (e.g., `create-property`, `delete-contract`, `approve-leave`, `view-reports`)
- **Migration**: Convert existing `role` column to Spatie roles
- **UI**: Role management page, per-user role/permission assignment
- **Middleware**: Replace simple `CheckRole` with `permission:create-property` middleware

### 4.4 Installment Plan Visualizer (2 days)
**Why**: Clients need to see their payment schedule. Currently auto-generated but invisible.
- **Vue Page**: `/contracts/{id}/installments` — timeline view with:
  - Down payment (paid/not)
  - Each installment with due date, amount, status
  - "Pay Now" button (opens mobile money flow)
  - Overdue highlighting
- **Client Portal**: Show the same to the client
- **Reminders**: Auto-send SMS 3 days before installment due date

---

## Phase 5: Scale & Differentiate (Weeks 9–10)

### 5.1 Kanban Lead Pipeline (2 days)
- Drag-and-drop columns (New → Contacted → Qualified → Negotiation → Won/Lost)
- VueDraggable library
- Inline edit lead values, quick-add note

### 5.2 Interactive Map View (2 days)
- Leaflet.js with OpenStreetMap (free, no API key needed)
- Plot all properties as pins with status colors
- Click pin → popup with image, price, link to detail
- Show property boundaries (stored in `property_boundaries`)
- Filter by region, type, price

### 5.3 WhatsApp Integration (2 days)
- WhatsApp Cloud API (Meta) or Twilio WhatsApp
- Send property listings, payment receipts, appointment reminders
- Incoming WhatsApp → auto-create lead or ticket
- Chat history visible in client timeline

### 5.4 Advanced Reports (3 days)
- **Branch P&L**: revenue (commissions + fees) vs expenses per month
- **Agent Performance**: deals closed, revenue generated, conversion rate
- **Sales Forecast**: pipeline value by stage, expected close dates
- **Property Analytics**: time-on-market, price trends, popular types
- **Export**: PDF + Excel download for all reports

### 5.5 Client Portal Enhancement (3 days)
- Property browsing (from Phase 3)
- Self-service site visit booking (calendar picker → auto-create visit)
- Document download (signed contracts, receipts, title deeds)
- Online payment (mobile money)
- Communication history with agent

---

## Technical Cleanup (Ongoing)

| Task | When | Effort |
|------|------|--------|
| Delete legacy Blade controllers (6 files) | Phase 1 | 0.5 day |
| Remove `bodaboda_digital/` from repo | Phase 1 | 0.5 day |
| Delete unused Blade views (4 files) | Phase 1 | 0.5 day |
| Write tests for Phase 1 features | Per phase | 20% of dev time |
| Set up Queue + Horizon for notifications | Phase 2 | 1 day |
| Event-driven architecture for Activity log | Phase 2 | 1 day |
| API documentation (Scribe/Swagger) | Phase 5 | 2 days |

---

## Summary

| Phase | Theme | Days | Key Outcome |
|-------|-------|------|-------------|
| 1 | Core Sales Pipeline | 7 | Lead → Quotation → Reservation → Contract end-to-end |
| 2 | Communication & Payments | 9 | M-Pesa payments + real SMS/email notifications |
| 3 | Public Face & Access | 10 | Public listings, bilingual, offline-capable PWA |
| 4 | Financial & Operations | 12 | Commissions, expenses, permissions, installment UI |
| 5 | Scale & Differentiate | 12 | Kanban, maps, WhatsApp, reports, client portal |
| **Total** | | **50 days** | |

**Fastest path to "greatest"**: Phase 1 + 2 = 16 days. With M-Pesa payments, a working quotation→reservation pipeline, and real SMS notifications, you already have something no other real estate system in East Africa offers.
