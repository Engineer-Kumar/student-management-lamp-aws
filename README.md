
This architecture separates the **web layer** and **database layer**, improving **security, scalability, and maintainability**.

---

## 2️⃣ EC2 Instance Details

- **Instance Name:** EC2-app  
- **Instance Type:** t3.micro  
- **Operating System:** Amazon Linux 2023  
- **Installed Services:** Apache (httpd), PHP  
- **Access:** Public IP for application access  

📸 EC2 Instance  
![EC2](screenshots/EC2.png)

---

## 3️⃣ RDS Database Details

- **DB Identifier:** database-1  
- **Engine:** MySQL Community Edition  
- **Instance Class:** db.t4g.micro  
- **Port:** 3306  
- **Public Access:** No  
- **Database Name:** student_db  

📸 RDS Database  
![RDS](screenshots/Database.png)

---

## 4️⃣ Security Group Configuration

### EC2 Security Group
- SSH (22)
- HTTP (80)

### RDS Security Group
- MySQL/Aurora (3306)  
- Allowed **only from EC2 Security Group**

📸 Security Group Rules  
![Security Group](screenshots/Securitygroup.png)

This ensures the database is **not publicly exposed**.

---

## 5️⃣ Application Output – CRUD Operations

The application allows users to:

- ➕ Add student records  
- 📄 View student records  
- ✏️ Update student details  
- ❌ Delete records with confirmation  

📸 Dashboard  
![Dashboard](screenshots/dashboard.png)

📸 Insert Operation  
![Insert](screenshots/Insertion.png)

📸 Record Added  
![Record Add](screenshots/RecordAdd.png)

📸 Delete Operation  
![Delete](screenshots/Delete.png)

All changes are reflected **in real time** in Amazon RDS.

---

## 6️⃣ Database Schema

**Database:** `student_db`  
**Table:** `students`

| Column Name | Type |
|-----------|------|
| id | INT (Primary Key, Auto Increment) |
| name | VARCHAR |
| email | VARCHAR (Unique) |
| course | VARCHAR |
| marks | INT |
| created_at | TIMESTAMP |

---

## 7️⃣ Outcome & Learning

- Hands-on experience with **AWS EC2 & Amazon RDS**
- Secure networking using **Security Groups**
- Deployment of a **full-stack LAMP application**
- Real-world **CRUD implementation**

---

## 8️⃣ Interview Summary

> I deployed a Student Management System using the LAMP stack on AWS.  
> The application runs on EC2 with Apache and PHP and securely connects to a private RDS MySQL database.  
> The project supports full CRUD operations and follows AWS security best practices.
