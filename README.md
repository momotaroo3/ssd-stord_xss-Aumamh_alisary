# ssd-stord_xss-Aumamh_alisary
SecureBank Feedback Wall — Stored XSS (Cross-Site Scripting)
Course: CYSE303 – Secure Software Development
Student: AUMAMH ALISARY (ID: 2421304)
Topic: Stored Cross-Site Scripting (XSS)

Summary
This project demonstrates a Stored XSS vulnerability in a simple PHP + MySQL customer feedback wall ("SecureBank"), where user comments are stored in a database and displayed to every visitor without proper output encoding. A malicious comment containing a script payload gets permanently stored and executes in the browser of every user who views the feedback wall — unlike Reflected XSS, no link needs to be clicked, and the attack persists until the vulnerable code is fixed.

The fixed-code/ version patches the vulnerability by escaping all user-supplied output with PHP's htmlspecialchars(), and adding a Content-Security-Policy header as a defense-in-depth measure.

Tools & Technologies
PHP 8 (via XAMPP)
MySQL (via XAMPP / phpMyAdmin)
HTML5 / CSS3
Browser DevTools (Console / Network tab) for exploitation and verification
GitHub Desktop for version control
Project Structure
````
ssd-stored-xss/
├── README.md
├── slides/
│ └── presentation.pdf
├── vulnerable-code/
│ ├── db.php
│ ├── index.php
│ └── add_comment.php
├── fixed-code/
│ ├── db.php
│ ├── index.php
│ └── add_comment.php
├── demo-video/
│ ├── vulnerable-demo.mp4 (or link below if hosted externally)
│ └── fixed-demo.mp4 (or link below if hosted externally)
├── database.sql
└── references.md
````

How to Run Locally (macOS + XAMPP)
Install/open XAMPP and start Apache and MySQL from the XAMPP Control Panel.
Create a database named xss_lab via http://localhost/phpmyadmin, then run:
````sql
CREATE TABLE comments (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL,
comment TEXT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
````

Place this repository's folders inside /Applications/XAMPP/xamppfiles/htdocs/.
Open the vulnerable version: http://localhost/<folder-name>/vulnerable-code/
Open the fixed version: http://localhost/<folder-name>/fixed-code/
Demo Videos
Vulnerable site exploitation
Fixed site re-test
Vulnerability Reference
See references.md for the real-world CVE example (CVE-2024-23724, Ghost CMS) and additional sources.
