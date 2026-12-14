BLOOD BANK MANAGEMENT SYSTEM
Frontend: HTML/CSS (rendered using PHP)
Backend: PHP with PDO prepared statements
Database: MySQL - BloodBankDB1

REQUIREMENTS
1. Install XAMPP (Apache + MySQL + PHP).
2. Your MySQL database must be named BloodBankDB1.
3. Run your supplied SQL script in MySQL Workbench or phpMyAdmin before opening this project.
   The script should create and populate the tables used by the application.

INSTALLATION
1. Extract the BloodBankManagementSystem folder.
2. Copy the folder into: C:\xampp\htdocs\
   The final path should be C:\xampp\htdocs\BloodBankManagementSystem
3. Open XAMPP Control Panel and start Apache and MySQL.
4. Open config.php and check:
      $host = "localhost";
      $dbname = "BloodBankDB1";
      $username = "root";
      $password = "";
   Change username/password if your MySQL account uses different credentials.
5. Open this address in your browser:
      http://localhost/BloodBankManagementSystem/

MODULES
- Dashboard: counts and recent requests.
- Donors: add, list, search and delete donor records.
- Donations: record a donation and automatically create a blood bag.
- Blood Stock: view bags and filter by blood group.
- Hospitals: add and view hospitals.
- Blood Requests: create requests and update their status.
- Blood Issues: issue an available bag to a matching blood-group request.
- Blood Bank Directory: search the BLOOD_BANK_DIRECTORY table.

IMPORTANT DATABASE NOTES
- This project uses your existing table and column names.
- The BLOOD_BANK_DIRECTORY page will be empty if that table has no imported rows.
- The SQL file you supplied has sample requests and issues. Some sample records may not reflect the current date.
- The project does not include login/authentication. Add authentication before using it with real personal data.
- This is an academic demonstration. Blood compatibility, donor eligibility, screening, cross-matching and clinical release must be verified by qualified blood-bank personnel. The application does not make medical decisions.

TROUBLESHOOTING
- "Database connection failed": check that MySQL is running and config.php credentials are correct.
- "Unknown database": import/run your SQL script and confirm the database name is BloodBankDB1.
- "Table doesn't exist": run the complete database creation script before opening the website.
- If PHP errors are hidden, check C:\xampp\php\logs\php_error_log or enable error display temporarily in your local development environment.
