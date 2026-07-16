# Community Service Activity Management System

A dynamic web application developed using **Core PHP** and **MySQL** to efficiently manage community service activities, volunteers, and participation records. The system provides an easy-to-use interface for organizing activities, registering volunteers, and tracking participation.

---

## 📌 Project Objective

The objective of this project is to simplify the management of community service activities by providing a centralized platform to:

- Register and manage volunteers
- Create and organize community service activities
- Assign volunteers to activities
- Track participation records
- Provide a simple dashboard with activity statistics

---

## 🚀 Technologies Used

- PHP (Core PHP)
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache & MySQL)

---

## 📂 Project Structure

```
CommunityServiceManagement/
│
├── activities/
├── config/
│   └── database.php
├── css/
│   └── style.css
├── dashboard/
│   └── index.php
├── database/
│   └── community_service_db.sql
├── includes/
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── js/
│   └── validation.js
├── participation/
├── volunteers/
├── index.php
└── README.md
```

---

## ✨ Features

### Dashboard

- Displays total volunteers
- Displays total activities
- Displays participation records
- Quick access to all modules
- Motivational quote section

### Volunteer Module

- Add Volunteer
- View Volunteers
- Edit Volunteer
- Delete Volunteer
- Search Volunteers

### Activity Module

- Add Activity
- View Activities
- Edit Activity
- Delete Activity
- Search Activities

### Participation Module

- Assign Volunteers to Activities
- View Participation Records
- Update Participation Status
- Delete Participation Record
- SQL JOIN for displaying records

---

## ✅ Input Validation

### Volunteer

- Name is required
- Valid email address
- Unique email
- Phone must contain exactly 10 digits
- Department is required
- Year is required

### Activity

- Activity name is required
- Description is required
- Date is required
- Location is required

---

## 🗄️ Database

Database Name:

```
community_service_db
```

Tables:

- volunteers
- activities
- participation

---

## ⚙️ Installation Steps

### 1. Clone the Repository

```bash
git clone <repository-url>
```

or download the ZIP file.

### 2. Move Project

Copy the project folder into:

```
xampp/htdocs/
```

### 3. Start XAMPP

Start:

- Apache
- MySQL

### 4. Import Database

- Open phpMyAdmin
- Create a database named:

```
community_service_db
```

- Import:

```
database/community_service_db.sql
```

### 5. Configure Database

Open:

```
config/database.php
```

Update the credentials if necessary.

### 6. Run the Project

Open your browser and visit:

```
http://localhost/CommunityServiceManagement/
```

---

## 📊 Modules

- Dashboard
- Volunteer Management
- Activity Management
- Participation Management

---

## 🎯 Future Enhancements

- User Authentication
- Admin Login
- Email Notifications
- Certificate Generation
- Attendance Reports
- PDF Report Export
- Dashboard Charts
- Search Filters
- Responsive Mobile Design

