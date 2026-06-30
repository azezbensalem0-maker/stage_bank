# 🏦 STAGE8BAK — Banking Web Application

A full-stack banking web application built with **PHP, MySQL, and JavaScript**, developed during my internship at a bank to better understand how core banking systems work under the hood — account management, transactions, and money transfers.

This project was my first step into full-stack development and database-backed applications, combining what I'm studying at **ISIMM** with practical exposure to banking workflows during my internship.

## ✨ Features

- 🔐 Secure registration and login (hashed passwords, session-based authentication)
- 💰 Multi-account dashboard with real-time balances
- 💳 Deposits and withdrawals
- ↗️ Account-to-account transfers (virement) using account numbers
- 🧮 Personal expense tracker (**Masrouf**) with running totals — add or remove expenses, separate from the real balance
- 🎨 Responsive, custom-designed UI with a navy & gold banking theme

## 🛠️ Tech Stack

- **Backend:** PHP (PDO for secure, prepared SQL statements)
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript (vanilla)
- **Environment:** XAMPP (Apache + MySQL)

## 📂 Project Structure
stb_bank_php/
├── api/                 # PHP backend endpoints
│   ├── db.php           # Database connection
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── get_comptes.php
│   ├── transaction.php  # Deposits / withdrawals
│   ├── virement.php     # Transfers
│   ├── get_masrouf.php  # Expense tracker (fetch)
│   └── masrouf.php      # Expense tracker (add/delete)
├── pages/               # Frontend pages
│   ├── login.html
│   ├── register.html
│   ├── dashboard.html
│   ├── transaction.html
│   └── virement.html
└── assets/               # Static assets
├── style.css
└── transiction.js
## 🗄️ Database Schema

**clients** — `id, nom, prenom, email, password, date_creation`

**comptes** — `id, client_id, solde, numero_compte, type_compte, date_ouverture, statut`

**transactions** — `id, compte_source, compte_destination, montant, date_transaction, type_transaction, description`

**masrouf** — `id, compte_id, montant, type_op, description, date_ajout`

## ⚙️ Setup (XAMPP)

1. Clone this repository into your `htdocs` folder:
```bash
   git clone https://github.com/azezbensalem0-maker/stage_bank.git
```
2. Start **Apache** and **MySQL** in XAMPP.
3. Open **phpMyAdmin**, create a database named `stb_bank`, and import the schema (tables: `clients`, `comptes`, `transactions`, `masrouf`).
4. Navigate to `http://localhost/stage_bank/stb_bank_php/pages/register.html` to create an account and start using the app.

## 📌 Notes

This project is a learning/portfolio project built to deepen my understanding of banking systems, secure authentication, and full-stack web development. It is not production software and should not be used to handle real financial data.

## 📄 License

This project is licensed under the MIT License.
