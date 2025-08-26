# Event Management Database

This project is a **SQL Database system** developed as part of a university coursework on relational databases.  
It models an **event management system**, including customers, employees, event orders, and staffing placements.  
The implementation includes **ERD diagrams, schema creation scripts, queries, functions, procedures, and sample data**.

---

## 📂 Project Structure

```
├── config.php                   # Database connection configuration
├── db.php                       # PHP database helper functions
├── index.php                    # Main web interface (frontend)
├── index2.php                   # Secondary interface
├── style.css                    # Styling for the web pages
├── documents/
│   ├── ERD_Assumptions.pdf
│   ├── DB_Creation_Code.pdf
│   ├── Queries_Functions_Procedures.pdf
│   ├── Data_Snapshot.pdf
│   ├── ERD_Tabular_Diagram.pdf
│   └── ERD_Schematic_Diagram.pdf
```

---

## 📊 Database Design

### Entity–Relationship Model
The database was designed around an event hall scenario:
- **Customers** place orders for events.  
- **Employees** (chefs, waiters, etc.) are assigned to events.  
- **Orders** store details such as event date, number of guests, and total cost.  
- **Placement** resolves many-to-many relationships between employees and orders.  
- **Supporting tables**: `Role`, `Type` (event types), and `Address`.  

Design assumptions are documented in:  
📄 [ERD Assumptions](./documents/ERD_Assumptions.pdf)

---

## 🗄️ Database Schema

The database creation code includes all necessary tables with primary keys and relationships, for example:

```sql
CREATE TABLE `team35_order` (
  `order_id` INT NOT NULL AUTO_INCREMENT,
  `customer_id` INT NOT NULL,
  `salesman_id` INT NOT NULL,
  `type_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `total_price` INT NOT NULL,
  `num_of_guests` INT NOT NULL,
  `num_of_waitress` INT NOT NULL,
  `num_of_cooks` INT NOT NULL,
  PRIMARY KEY (`order_id`)
);
```

Full schema is documented in:  
📄 [DB Creation Code](./documents/DB_Creation_Code.pdf)

---

## 🔍 Queries, Functions & Procedures

The project also includes:
- **Sample queries** for retrieving employees, events, and customer data.  
- **Stored procedures** for inserting and managing orders.  
- **User-defined functions** for calculations (e.g., event costs).  

Detailed examples are in:  
📄 [Queries, Functions & Procedures](./documents/Queries_Functions_Procedures.pdf)

---

## 📑 Data Example

A snapshot of the populated tables is provided to illustrate how the database looks with actual records.  

📄 [Data Snapshot](./documents/Data_Snapshot.pdf)

---

## 🖼️ ERD Diagrams

Two ERD views were created:
- **Tabular ERD** – table-oriented representation  
- **Schematic ERD** – graphical representation of entities and relationships  

📄 [ERD Tabular Diagram](./documents/ERD_Tabular_Diagram.pdf)  
📄 [ERD Schematic Diagram](./documents/ERD_Schematic_Diagram.pdf)

---

## ⚙️ Requirements

- **MySQL / MariaDB** (tested on MySQL 8.x)  
- **PHP 7+** with a local server (XAMPP, WAMP, or LAMP)  
- Browser to access the web interface  

---

## 🚀 Setup & Run

1. Clone the project into your server’s root directory:

   ```bash
   git clone https://github.com/eliyasamary/Event-Management-DB-System-
   ```

2. Create the database in MySQL:

   ```sql
   CREATE DATABASE team35_db;
   ```

3. Run the provided schema SQL commands (see [DB Creation Code](./documents/DB_Creation_Code.pdf)).

4. Update `config.php` with your local database credentials.

5. Open in the browser:

   ```
   http://localhost/event-management-db/index.php
   ```

---

## 📌 Disclaimer

This project was developed for **academic purposes** as part of a database course.  
It demonstrates **database modeling, SQL queries, and web integration with PHP**, and is not intended for production use.
