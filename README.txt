Name: Constanza Hopkins
MUID#: 903031121
CIT-332 Software Engineering

Credentials
User-name: Constanza Hopkins
Password: Marsh03221

Instructions

1. Make sure Apache and MySQL in the XAMPP Control Panel are on.
2. Copy the project folder
3. Open http://localhost/phpmyadmin, go to the SQL tab, paste the code snippet below and press Go.
INSERT INTO `users` (`username`, `password_hash`) VALUES ('Constanza Hopkins',
'Marsh03221');
4. Visit http://localhost/login_project/hash.php once. Delete hash.php file immediately after.
5. Open http://localhost/login_project/login.php and log in with the credential listed from the start.

Files in the project
login.php       login form, authentication with password_verify(), session start
dashboard.php   protected page; shows logout link
logout.php      destroys the session and redirects to login.php
db.php          MySQLi connection
hash.php        one-time use to create the test user
style.css       styling

Passwords are stored only as a password_hash() hashes and checked with password_verify(). Prepared statements are used for all queries. Output is escaped with htmlspecialchars(). Finally, session_regenerate_id() is called after login.

I’m very familiar with CSS, HTML, and MySQL; however, using PHP has been a great learning experience, and I've come to understand why hashing is so important. In my previous experiments creating login pages, I hadn’t used PHP before, so it was really interesting to see how phpMyAdmin worked. I also thought I was very proficient with file and folder organization, but embarrassingly enough I made a typo in my dashboard.php file, so I thought my code was messed up for the longest time when my login page didn’t redirect to my dashboard page (I named it dashborad.php, not dashboard.php). This was a great exercise, and it was challenging to learn a new system while combining it with systems I am already familiar with.

Link to video showcase
https://youtu.be/xBndC-xCErQ
