
# 🏥 Hospital Queue Management System (Gema Medical Center)

A responsive, full-stack web application designed to minimize hospital waiting room congestion and streamline patient-to-doctor workflows. The system replaces physical token handling with dynamic, real-time database-driven queue tracks.

## 🚀 Core Features

### 👥 Multi-Role User Authentication
* **Patients:** Secure registration and password-verified login to view live queue metrics.
* **Receptionists:** Dedicated desk panel to check in walk-in patients and assign them to specific clinical departments.
* **Doctors:** Clinical dashboard to track waiting queues, call the next patient forward, or mark currently treated patients as served.
* **Administrators:** Central command center providing high-level operational statistics and general tracking logs.

### 🎫 Smart Token Management
* Automated sequential generation of unique ticket numbers (e.g., `A001`, `A002`) tied securely to active browser sessions.
* Live estimation counters showing patients exactly how many people are waiting ahead of them and their approximate wait time.

---

## 🛠️ Tech Stack & Environment

* **Backend Coding:** PHP (Procedural with Session Management)
* **Database Management:** MySQL (Relational architecture utilizing foreign keys)
* **Frontend Design:** Semantic HTML5, FontAwesome Icons, and Custom CSS Utilities
* **Local Server Environment:** XAMPP (Apache web server hosting)

## 📁 Project Architecture
The system utilizes a lightweight, flat file directory framework optimized for rapid execution without overhead folder dependencies:
```text
  ├── database.php             # Core MySQL connection interface
  ├── index.php                # Public-facing system landing page
  ├── login.php / register.php # Cryptographic user entry system
  ├── patient_dashboard.php    # Live ticket status view for patients
  ├── queue_number.php         # Incremental token generation engine
  ├── queue_status.php         # Waiting list alignment metrics calculator
  ├── receptionist_dashboard.php# Walk-in check-in panel
  ├── doctor_dashboard.php     # Medical queue execution board
  ├── doctor_call_next.php     # Transaction process file to update status states
  └── style.css                # Central responsive layout master sheet
