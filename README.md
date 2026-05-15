# User Login & Registration System

### What is this project?
This is a simple website that lets people create an account and then log in to see a private "Dashboard" page. It's a basic version of the login screen you see on sites like Facebook or Gmail.

*   **What does it do?**
    It handles three main things:
    1.  **Sign Up:** Lets you type in your name, email, and a password to create a new account.
    2.  **Login:** Checks your email and password to make sure you are who you say you are.
    3.  **Dashboard:** A "members only" area that shows your name and when you joined the site.

*   **Where is it located?**
    Right now, it lives on a **local computer server** (using a tool called XAMPP). It's not out on the public internet yet, but it's ready to be used on your machine.

* 
    The goal was to create a **safe and organized way** to store user information and make sure only people with the right password can see the private dashboard.

*   **How it works?**
    *   **The Brains (PHP):** PHP is the language used to write the rules (like "if the password is wrong, show an error").
    *   **The Memory (MySQL Database):** This is where all the names and passwords are kept. We use a table called `app_users` to store everything.
    *   **The Looks (CSS):** We use a file called `styles.css` to make the pages look pretty with colors, buttons, and backgrounds.

### How to use it:
1.  Open the home page (`index.php`).
2.  Click **Sign Up** to create your account.
3.  Go to the **Login** page and enter your details.
4.  Once you're in, you'll see your **Dashboard**.
5.  Click **Log Out** when you're finished!
