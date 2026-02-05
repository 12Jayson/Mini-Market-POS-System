# Mini-Market POS System 🛒

A professional PHP/MySQL Point of Sale system with Role-Based Access Control (RBAC).

- **Admins:** Full access to inventory, user management, and sales reports.
- **Users (Cashiers):** Restricted to Order Dashboard, Place Order, and Sales History.

Built with a modular architecture and secure Bcrypt authentication.

---

## 🛠️ Tech Stack
* **Backend:** PHP & MySQL
* **Frontend:** HTML, CSS, JavaScript
* **Database Management:** TablePlus

## 📁 Key Folders
* `/admin`: Administrative tools.
* `/api`: Backend logic and data processing.
* `/includes`: Database connection and role-based sidebar.
* `/assets`: Styles and scripts.

## 🚀 Setup
1. Import `minimarket_db` to your MySQL server.
2. Update `includes/db.php` with your credentials.
3. Run on a local server like XAMPP or Laragon.