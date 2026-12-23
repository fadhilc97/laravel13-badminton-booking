# Perancangan Database

Default: biarkan kolom id (auto increment) dan timestamps (created at dan updated at) dibuat secara default

- Tabel: bookings
    - responsible_name: string
    - responsible_contact: string
    - total_amount: unsigned int 
    - payment_status: unpaid/dp/paid, default: unpaid

- Tabel: booking_items
    - booking_id: FK to bookings
    - court_id: FK to courts
    - court_name: string
    - starts_at: datetime 
    - ends_at: datetime
    - price_per_hour: unsigned int 
    - price_id: FK to prices
    - subtotal: unsigned int

- Tabel: payments
    - booking_id: FK to bookings
    - paid_date: date
    - amount: unsigned int 
    - status: pending/done, default: pending

- Tabel: courts
    - name: string, unique
    - is_active: boolean, default: true

- Tabel: prices
    - name: string, unique
    - amount: unsigned int
