# MedCare — Hospital Web Application

MedCare is an undergraduate web development team project exploring a hospital information portal with patient-facing healthcare pages and database-backed administrative functionality. The application combines responsive web interfaces with PHP and a relational MySQL/MariaDB database.

**Technologies:** HTML, CSS, JavaScript, Bootstrap 5.2.2, jQuery, AJAX, PHP, MySQL/MariaDB.

## Key features

- Hospital homepage with database-driven doctor and patient counts.
- Doctor directory, departments, services and location pages.
- Patient and manager sign-in interfaces using PHP sessions.
- Doctor and nurse registration forms with database insertion logic.
- Appointment form with dynamically filtered doctor choices.
- Get Care Now, virtual visit and donation interfaces.
- Patient sign-up and contact form prototypes.

## Dynamic appointment selection

The appointment page loads medical specialties from the doctor table. When a specialty is selected, jQuery sends an AJAX request to `getDoctors.php`, which queries the database and returns HTML options for the doctor dropdown. This allows the selection to update without a full page reload.

```mermaid
flowchart TD
    A[Select medical specialty] --> B[jQuery AJAX request]
    B --> C[getDoctors.php]
    C --> D[(MySQL doctor table)]
    D --> C
    C --> E[Update doctor dropdown]
```

## Database design

The six-table schema includes `doctor`, `nurse`, `patient`, `manager`, `appointments` and `contact`. The appointment table references the doctor table through a foreign key. The sample SQL includes fictional doctor and user records for local demonstrations.

## Repository structure

```text
web/                 HTML, PHP, CSS, JavaScript and demonstration graphics
database/schema.sql   Table definitions and constraints
database/sample-data.sql  Fictional demonstration records
README.md
```

## Local setup

1. Install PHP with the mysqli extension and a local MySQL or MariaDB server (e.g. XAMPP).
2. Import `database/schema.sql` and then `database/sample-data.sql` into a new local database.
3. Configure `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` in the PHP process environment if needed. Defaults are `127.0.0.1`, `root`, an empty password and `hospital`, respectively, for local development.
4. From the repository root, run `php -S 127.0.0.1:8000 -t web`.
5. Visit `http://127.0.0.1:8000/HospitalHomePage.php` or `appointment.php` to explore the appointment interface. Internet access is needed for external frontend libraries.

The sample accounts are `demo_patient` and `demo_manager` with the fictional password `local-demo-only`.

## Project scope

This is an educational prototype for local demonstration, not a production healthcare service. Appointment and contact submission persistence is not implemented, and the sign-up field mapping needs further development. Authentication uses plaintext credentials and several SQL queries require parameterization; authorization and validation also need further work before any deployment. Payment, phone and virtual-visit actions are inactive demonstration controls. Do not enter real patient information.

## Team and contributions

| Team member | Contribution |
| --- | --- |
| Ahmed Khairi Ahmed | Homepage, Doctors, About Us |
| **Zyad Shrin Allam** | **Get Care, Donations, Appointment** |
| Sherif Khaled Wagih | Departments, Sign Up, Locations |
| Loay Mohamed Gaber | Services, Sign In, Contact Us |

