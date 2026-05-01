# 🚂 Railway Reservation System — DBMS Microproject

## FOLDER STRUCTURE
```
railway/
├── index.html              ← Main frontend (HTML + CSS + JS)
├── php/
│   ├── db_connect.php      ← MySQL connection config
│   ├── search_trains.php   ← Search trains by route
│   ├── book_ticket.php     ← Book a ticket (POST)
│   ├── check_pnr.php       ← Check PNR status
│   ├── cancel_ticket.php   ← Cancel a reservation
│   └── get_reservations.php← Admin: all bookings
└── sql/
    └── railway_db.sql      ← Database schema + sample data
```

---

## ⚙️ SETUP STEPS (XAMPP)

### STEP 1 — Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### STEP 2 — Copy Project Files
Copy the entire `railway/` folder to:
```
C:\xampp\htdocs\railway\
```

### STEP 3 — Create Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click **"New"** (left sidebar) to create a new database
3. Name it `railway_db` → click **Create**
4. Click on `railway_db` → go to **SQL** tab
5. Open `sql/railway_db.sql`, copy all content, paste it in the SQL box
6. Click **Go** — tables and sample data will be created ✅

### STEP 4 — Open the App
Go to: `http://localhost/railway/index.html`

---

## 🗄️ DATABASE TABLES

| Table          | Purpose                                      |
|----------------|----------------------------------------------|
| `trains`       | Train info (name, route, seats, fare)        |
| `passengers`   | Passenger details (name, age, contact)       |
| `reservations` | Booking records (PNR, seat, class, status)   |

**VIEW:** `reservation_details` — Joins all 3 tables for easy querying.

---

## ✨ FEATURES

- 🔍 **Search Trains** — by source & destination
- 🎫 **Book Ticket** — enter passenger details, choose class
- 📋 **PNR Status** — look up any booking by PNR
- ❌ **Cancel Ticket** — cancel and restore seat count
- 📊 **Admin Panel** — view all reservations

---

## 💡 SQL CONCEPTS USED (for viva)

- `CREATE TABLE` with PRIMARY KEY, FOREIGN KEY, AUTO_INCREMENT
- `INSERT INTO` with multiple rows
- `SELECT` with `WHERE`, `JOIN`, `ORDER BY`, `LIMIT`
- `UPDATE` (seat count management)
- `CREATE VIEW` (reservation_details view)
- `ENUM` data type
- `TIMESTAMP` for booking date
- Referential integrity via FOREIGN KEY constraints

---

## 🛠️ TECH STACK

| Layer    | Technology          |
|----------|---------------------|
| Frontend | HTML5, CSS3, JS (ES6+) |
| Backend  | PHP 8.x             |
| Database | MySQL (via XAMPP)   |
| Server   | Apache (XAMPP)      |
