# Multi-Branch Supermarket Management System (Distributed DBMS)

A distributed database management system project demonstrating multi-site architecture across **Head Office**, **Lahore Branch**, and **Faisalabad Branch** using **PHP**, **MySQL (XAMPP)**, and **HTML/CSS**.

## Group Members
| Name | Roll No. |
| :--- | :--- |
| **Farwa Hameed** | 242031 |
| **Irsa Manan** | 242057 |
| **Khaula Bint-e-Asghar** | 242013 |
| **Abdul Rehman** | 242019 |

## Key Features
- **Database Architecture:** Three separate databases (`head_office_db`, `lahore_branch_db`, `faisalabad_branch_db`).
- **Auto-Sync Replication (Triggers):** Updating a product's price at Head Office automatically synchronizes the price across Lahore and Faisalabad branches.
- **Distributed Transactions:** Atomic stock transfers between Lahore and Faisalabad branches using `COMMIT` and `ROLLBACK`.
- **Distributed Queries:**
  - **Global Sales Report:** Combines branch sales using `UNION ALL`.
  - **Employee Records:** Vertical fragmentation join combining public info and confidential salary data.

## Files Included
- `db.php` — Database connection script.
- `index.php` — Interactive frontend dashboard.
- `Farwa_Hameed_242031_SQL_Scripts.zip` — Complete SQL backend scripts (databases, tables, triggers, sample data).
- `Farwa_Hameed_242031_Distributed_DBMS_Report-v4.docx` — Project report and documentation.

## How to Run Locally
1. Install and start **Apache** and **MySQL** in **XAMPP Control Panel**.
2. Extract `Farwa_Hameed_242031_SQL_Scripts.zip` and import the SQL scripts into **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Copy `db.php` and `index.php` into a folder named `supermarket` inside `C:\xampp\htdocs\`.
4. Open your browser and visit: `http://localhost/supermarket`
