# Hotel / Property Management Project Tasks

## Project Goal

Build a hotel/property management dashboard using Laravel + Inertia + Vue + Tailwind.
The app should manage properties, rooms, bookings, guests, housekeeping, and revenue/occupancy analytics.

## THURSDAY: Laravel + Inertia Setup and Data Modeling

### 1. Create New Starter Project

- [✅] Run: `laravel new hotel-admin --stack=inertia --typescript`
- [✅] Navigate into project: `cd hotel-admin`
- [✅] Install dependencies and verify Tailwind/ Vue / Inertia setup
- [✅] Run `npm run dev` and `php artisan serve`
- [✅] Confirm initial page loads correctly

### 2. Database Setup

- [✅] Configure `.env` database credentials (SQLite configured)
- [✅] Create migration: properties table
- [✅] Create migration: rooms table
- [✅] Create migration: bookings table
- [✅] Create migration: guests table
- [✅] Create migration: housekeeping_tasks table
- [✅] Create migration: staff table
- [✅] Run `php artisan migrate`

### 3. Models & Relationships

- [✅] Create Property model
- [✅] Create Room model with `belongsTo(Property)`
- [✅] Create Booking model with `belongsTo(Room)` and `belongsTo(Guest)`
- [✅] Create Guest model with `hasMany(Booking)`
- [✅] Create HousekeepingTask model with `belongsTo(Room)` and `belongsTo(Staff)`
- [✅] Create Staff model
- [ ] Create Invoice/Payment model if using billing
- [✅] Add model scopes for room status, booking date filters, and occupancy

### 4. Seed Local Data

- [✅] Create seeders for properties, rooms, guests, bookings, staff, and housekeeping tasks
- [✅] Add sample occupancy and status data
- [✅] Run seeders: `php artisan db:seed`
- [✅] Verify records in the database

### 5. Authentication & Authorization

- [✅] Use Laravel Breeze or built-in auth for admin login (Fortify configured)
- [ ] Add role support for admin / front desk / housekeeping
- [ ] Create middleware for admin and staff access
- [ ] Add dedicated Users route for admin account management
- [ ] Add role/permission management and super admin settings
- [✅] Protect routes with authentication (basic auth middleware in place)

---

## FRIDAY: UI, Booking Flow, and Management Pages

### 1. Layout and Navigation

- [✅] Initial Dashboard.vue and Welcome.vue pages created
- [✅] Use starter kit's collapsible sidebar design (AppSidebar.vue with responsive collapse)
- [✅] Create main Layout.vue with sidebar and header (AppLayout.vue + AppHeader.vue)
- [✅] Create DashboardLayout.vue for admin pages (AppLayout.vue wraps content)
- [✅] Create components: NotificationBell, ThemeToggle (theme toggle implemented via useAppearance composable)
- [✅] Add responsive sidebar collapse behavior (implemented with useSidebar composable)

### 2. Dashboard Overview

- [✅] Dashboard/Index.vue exists (basic welcome page structure in place)
- [✅] Show occupancy rate, available rooms, and today's arrivals
- [✅] Add revenue summary widget
- [✅] Add room status summary (clean, occupied, vacant, maintenance)
- [✅] Add recent bookings/activity feed
- [✅] Theme-aware styling with light/dark mode support

### 3. Property Management

- [✅] Create Properties/Index.vue with table layout and filters
- [✅] Create Properties/Create.vue
- [✅] Create Properties/Edit.vue
- [✅] Create Properties/Show.vue
- [✅] Display property list with name, address, room count, and status
- [✅] Add filtering by property status or location
- [✅] Add pagination (10 items per page)
- [✅] Show property details page with room summary

### 4. Room Management

- [✅] Create Rooms/Index.vue with table layout and filters
- [✅] Create Rooms/Create.vue
- [✅] Create Rooms/Edit.vue
- [✅] Create Rooms/Show.vue
- [✅] Display room list with status, type, rate, and property
- [✅] Add filtering by status, property, and room type
- [✅] Add pagination (10 items per page)
- [✅] Add room status chart matching dashboard
- [✅] Add empty-state message after data load
- [✅] Theme-aware UI with Tailwind tokens

### 5. Booking Management

- [✅] Create Bookings/Index.vue with table layout, filters, and pagination
- [✅] Create Bookings/Create.vue
- [✅] Create Bookings/Edit.vue
- [✅] Create Bookings/Show.vue
- [✅] Add date-range search for bookings (check-in/out filters)
- [✅] Show active bookings, upcoming check-ins, and check-outs (summary widget)

### 6. Guest Management

- [✅] Create Guests/Index.vue
- [✅] Create Guests/Create.vue
- [✅] Create Guests/Edit.vue
- [✅] Create Guests/Show.vue
- [✅] Add guest stay history and booking details

### 7. Housekeeping Workflow

- [✅] Create Housekeeping/Index.vue
- [✅] Add task list for room cleaning and inspection
- [ ] Set room status updates (needs cleaning, clean, maintenance)
- [✅] Assign tasks to staff members
- [✅] Show task status and priority

### 8. Staff Management

- [✅] Create Staff/Index.vue
- [✅] Create Staff/Create.vue
- [✅] Create Staff/Edit.vue
- [✅] Create Staff/Show.vue
- [✅] Assign roles and schedules (database + UI for weekly schedules)
- [✅] Display staff activity and assignments (housekeeping tasks + work schedules)

### 9. Reporting & Analytics

- [ ] Create Reports/Occupancy.vue
- [ ] Create Reports/Revenue.vue
- [ ] Add date-range filters for reports
- [ ] Add charts for occupancy and revenue trends
- [ ] Add import/export summary section

### 10. Routes & Controllers

- [✅] Create PropertyController and routes
- [✅] Create RoomController and routes (with pagination, filters, status summary)
- [✅] Create BookingController and routes
- [✅] Create GuestController and routes
- [✅] Create HousekeepingController and routes
- [✅] Create StaffController and routes
- [ ] Create UserController and routes for admin account management
- [✅] Create DashboardController for the overview page (with metrics and summaries)
- [✅] Basic auth routes configured (Fortify)
- [✅] Use Inertia render in `routes/web.php`

### 11. Validation & Error Handling

- [ ] Add form validation in controllers
- [ ] Display validation errors in Vue pages
- [ ] Create global toast notifications
- [ ] Handle auth and permission errors gracefully
- [ ] Test validation and error flows

---

## Optional Enhancements

- [ ] Add booking calendar view
- [ ] Add invoice/billing generation
- [ ] Add multi-property support
- [ ] Add housekeeping room map/status board
- [ ] Add SMS/email reservation notifications
- [ ] Add property manager user role
- [ ] Add booking confirmation and cancellation flow
- [ ] Add customer portal for guests to view bookings
- [ ] Add role/permission settings UI for super admin to manage lower roles

---

## Notes

- Focus on strong data relationships first, then UI polish.
- Keep the sidebar and layout consistent across pages.
- Use Laravel policies or gates for access control.
- Keep Tailwind styling clean and responsive.
- Build the booking flow incrementally with room and guest CRUD.
- **Current State (April 27, 2026):** Room management is fully implemented with filtering, pagination, and theme-aware UI. Dashboard has core metrics and charts. Authentication via Fortify is set up. Next priorities: Booking and Guest management pages.

### Recommended order from Step 2 to Step 4
1.  Finalize database setup

    a. Confirm .env is correct (DB_CONNECTION=sqlite or MySQL config)
    b. Make sure migrations exist and run cleanly
    c. Run:
    -php artisan migrate
    -or php artisan migrate:fresh if you want a reset

2.  Create models and relationships

    a. Create the domain models:
        - Property
        - Room
        - Guest
        - Booking
        - Staff
        - HousekeepingTask

    b. Add relationship methods:
        - Room → belongsTo(Property)
        - Booking → belongsTo(Room) and belongsTo(Guest)
        - Guest → hasMany(Booking)
        - HousekeepingTask → belongsTo(Room) and belongsTo(Staff)
        - Property → hasMany(Room) and hasMany(Staff)
        - Staff → hasMany(HousekeepingTask)
    Add useful scopes for filtering.
    
3. Create factories

    a. Add one factory per model:
        - PropertyFactory
        - RoomFactory
        - GuestFactory
        - BookingFactory
        - StaffFactory
        - HousekeepingTaskFactory

    b. Use factories to generate realistic sample data.

4. Create seeders

    a. Add a seeder for each model or logical group:
        - PropertySeeder
        - RoomSeeder
        - GuestSeeder
        - StaffSeeder
        - BookingSeeder
        - HousekeepingTaskSeeder
    b. Seed in the correct order:
        1. Properties
        2. Rooms
        3. Guests
        4. Staff
        5. Bookings
        6. Housekeeping tasks

5. Wire seeders into DatabaseSeeder

    - Call the seeders in order inside DatabaseSeeder::run()
    - Optionally keep User::factory()->create(...) for admin/test user

6. Run seeding

    - php artisan db:seed
    - Or for a fresh start:
      php artisan migrate:fresh --seed

7. Verify seeded data

    a. Use php artisan tinker or query the models:
        - App\Models\Room::count()
        - App\Models\Booking::count()
        - App\Models\HousekeepingTask::where('status','pending')->count()
