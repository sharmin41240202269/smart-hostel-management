# Smart Hostel Management System (CSE 2291)

A web-based database management system designed to automate hostel room allocation, rent collection, student complaints, notices, and room applications with Role-Based Access Control (Admin & Student).

## Technology Stack
* **Frontend:** HTML5, CSS3
* **Backend:** PHP (Procedural & Prepared Statements)
* **Database:** MySQL (`smart_hostel_db`)

---

## Entity-Relationship (ER) Diagram

```text
+------------------+       1:N       +------------------+

|     hostels      |---------------->|      rooms       |
+------------------+                 +------------------+

| PK hostel_id     |                 | PK room_id       |
|    hostel_name   |                 | FK hostel_id     |
|    type          |                 |    room_number   |
+------------------+                 |    room_type     |

                                     |    capacity      |
                                     |    price_per_mo  |
                                     +------------------+
                                              | 1
                                              |
                                              | N
+------------------+       1:N       +------------------+

|      users       |---------------->|   allocations    |
+------------------+                 +------------------+

| PK user_id       |                 | PK allocation_id |
|    email (UQ)    |                 | FK room_id       |
|    password_hash |                 | FK user_id       |
|    role          |                 |    status        |
|    status        |                 +------------------+
+------------------+

   | 1      | 1      | 1
   |        |        +----------------------------------+
   | N      | N                                         | N
+------------------+   +------------------+   +-------------------+

|     payments     |   |    complaints    |   | room_applications |
+------------------+   +------------------+   +-------------------+

| PK payment_id    |   | PK complaint_id  |   | PK application_id |
| FK user_id       |   | FK user_id       |   | FK user_id        |
|    amount        |   |    title         |   | FK hostel_id      |
|    payment_date  |   |    description   |   |    room_type      |
|    status        |   |    status        |   |    status         |
+------------------+   +------------------+   +-------------------+

+------------------+

|     notices      | (Standalone Admin Announcements)
+------------------+

| PK notice_id     |
|    title         |
|    content       |
|    created_at    |
+------------------+
```

---

## Database Schema & Normalization (3NF)
1. **users (`user_id`, `email`, `password_hash`, `role`, `status`, `created_at`)**: Stores credentials for `Admin` and `Customer` (Student).
2. **hostels (`hostel_id`, `hostel_name`, `type`)**: Categorizes hostel buildings (`Boys`, `Girls`, `Co-Ed`).
3. **rooms (`room_id`, `hostel_id`, `room_number`, `room_type`, `capacity`, `price_per_month`, `status`)**: Normalized to 3NF by separating hostel details into the `hostels` table.
4. **allocations (`allocation_id`, `room_id`, `user_id`, `status`)**: Junction table resolving the Many-to-Many relationship between students and rooms over time.
5. **payments (`payment_id`, `user_id`, `amount`, `payment_date`, `status`)**: Tracks `Paid` and `Pending` rent records.
6. **complaints (`complaint_id`, `user_id`, `title`, `description`, `status`, `created_at`)**: Tracks student issues and admin resolution status.
7. **notices (`notice_id`, `title`, `content`, `created_at`)**: Stores hostel-wide notices published by the admin.
8. **room_applications (`application_id`, `user_id`, `hostel_id`, `room_type`, `status`, `applied_at`)**: Manages new room and room-change requests.

## Core Features
* **User Registration & Login:** Student self-registration (`register.php`) and role-based login (`login.php`).
* **CRUD Operations:** Full Create, Read, Update, Delete across Students, Hostels, Rooms, Payments, Complaints, and Notices.
* **Search, Filtering & Sorting:** Live email search (`LIKE`), status filtering (`Paid`/`Pending`), and room rent sorting (`ASC`/`DESC`).
* **Advanced SQL:** Multi-table `INNER`/`LEFT JOIN`, `GROUP BY` & `HAVING` analytics, `NOT IN` subqueries, Stored Procedures, and Auto-Update Triggers.
