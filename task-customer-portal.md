# Customer Portal / Guest Booking Tasks

## Purpose
Provide a hotel guest-facing booking flow without requiring a full user account. This portal is for guests to search availability, make reservations, and manage bookings using either a reservation code or email.

## Task Checklist

### Landing Page
- [ ] Create landing page with hotel overview and property information
- [ ] Add property images and amenities
- [ ] Include call-to-action button for booking
- [ ] Add contact information and location
- [ ] Ensure responsive design and SEO optimization

### Booking flow
- [ ] Add guest booking page with property and room type selection
- [ ] Add date picker for check-in / check-out
- [ ] Add guest contact form fields:
  - [ ] name
  - [ ] phone number
  - [ ] email address
  - [ ] optional special requests
- [ ] Display availability and rate summary before confirmation
- [ ] Add booking confirmation step
- [ ] Generate reservation code and show confirmation
- [ ] Send confirmation email with reservation reference

### Reservation lookup / manage booking
- [ ] Add lookup page with either reservation code or email input
- [ ] Implement lookup by reservation code
- [ ] Implement lookup by email
- [ ] Decide fallback if both code and email are provided
- [ ] Display booking details after successful lookup
- [ ] Allow guests to request booking changes or cancellation

### Booking details page
- [ ] Show reservation summary
- [ ] Show guest information
- [ ] Show hotel address and support contact info
- [ ] Display cancellation/change policy
- [ ] Display payment status and invoice link

### Guest storage / profile
- [ ] Save guest contact data on booking record
- [ ] Avoid requiring account signup for guests
- [ ] Keep guest profile fields minimal and optional

### Backend implementation
- [ ] Create `GuestBookingController` or `ReservationController`
- [ ] Add `RoomAvailabilityService` or availability query scope
- [ ] Add authorization for guest booking access (`BookingPolicy`)
- [ ] Validate booking inputs:
  - [ ] date overlap
  - [ ] required contact info
  - [ ] room availability
- [ ] Add email confirmation logic
- [ ] Add optional payment/deposit handling

### Routes
- [ ] `/` — hotel landing page
- [ ] `/guest/book` — guest booking form
- [ ] `/guest/lookup` — booking lookup by email or reservation code
- [ ] `/guest/reservations/{code}` — booking details page
- [ ] `/guest/confirmation` — booking confirmation page

### Frontend pages
- [ ] `Landing.vue`
- [ ] `Guest/Book.vue`
- [ ] `Guest/Lookup.vue`
- [ ] `Guest/Reservations/Show.vue`
- [ ] `Guest/Confirmation.vue`

## Recommended data flow
- [ ] Guest enters dates and preferences
- [ ] System checks room availability
- [ ] Guest submits reservation details
- [ ] Save reservation with status `pending` or `confirmed`
- [ ] Show confirmation with reservation code and email summary
- [ ] Allow later lookup by code or email

## Notes
- Guests usually don’t need a full account
- Keep the flow lightweight to reduce abandonment
- Reservation code or email lookup is hotel-friendly and easy to use
- Keep admin booking management separate from guest portal

## Optional future upgrade
- [ ] Add repeat guest accounts later
- [ ] Add loyalty / membership features
- [ ] Save payment methods securely for repeat stays
