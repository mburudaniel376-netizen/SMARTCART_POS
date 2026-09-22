# SMARTCART POS & Retail Automation Project 🛒📊

SMARTCART POS is a practical full-stack desktop application designed to automate sales management and inventory control in retail environments. This system aims to eliminate manual bookkeeping errors, reduce data entry latency, and introduce real-time stock-tracking mechanics.

---

## 🚀 Key Practical Engineering Highlights

*   **Relational Database Engine:** Built utilizing **MySQL via XAMPP Control Panel** to orchestrate real-time inventory updates and persist transaction logs securely.
*   **Virtual Barcode Input Simulation:** Integrated a custom simulation wrapper that mimics immediate physical hardware inputs. It instantly captures product codes, mapping them against pricing structures without mechanical hardware constraints.
*   **Structured Logic Flow:** Engineered precise control loops and conditional matrices to handle subtotal adjustments, process variable discount rules, and log dynamic stock deductions concurrently.
*   **Source Management:** Maintained under structured **Git** version management to separate functional updates, optimize component modules, and track staging updates transparently.

---

## 🛠️ Built Architecture

*   **Programming Logic:** Java / C#
*   **Back-End Management:** MySQL Server managed via XAMPP Tool
*   **Markup & Layouts:** Styled interface matrices
*   **Version Distribution:** Git / GitHub Desktop

---

## 📂 System Mechanics & Repository Blueprint

Below is an architectural breakdown of how files are grouped inside the platform engine:

```text
├── config/              # Database connection scripts & XAMPP port initializations
├── database/            # Structured SQL schemas (.sql files) and initial item catalogs
├── src/
│   ├── controller/      # Action controllers handling button behaviors and interface triggers
│   ├── models/          # Core OOP classes (Product, Sale, Stock Transactions)
│   ├── scanner/         # Virtual barcode hardware simulation script matrix
│   └── views/           # UI window assemblies and checkout panel layers
└── README.md            # Project technical blueprints
```

---

## 💻 Setup & Installation Guide

To review and initialize the system locally, ensure you have **XAMPP Control Panel** installed:

1.  **Clone the Architecture:**
    ```bash
    git clone https://github.com
    cd SMARTCART_POS
    ```
2.  **Initialize Database Services:**
    *   Open your XAMPP Control Panel.
    *   Start the **Apache** web server and **MySQL** database server.
    *   Navigate to your local browser directory at `http://localhost/phpmyadmin`.
    *   Create a new database named `smartcart_db` and import the structured schema from the `/database/` directory.
3.  **Compile & Run Build Drivers:**
    *   Open the source project file directory in your preferred text editor environment (such as VS Code).
    *   Compile the main application execution class (`Main.java` or equivalent app loader file).

---

## ✉️ Engineering Inquiries

Developed independently by **Daniel Mburu** as a practical application of full-stack data modeling workflows.

*   **Primary Email:** mburudaniel376@gmail.com
*   **GitHub Repository Hub:** [mburudaniel376-netizen](https://github.com)
