# How the Project Works (Technical Guide)

This project is a complete User Portal. It uses **PHP** for logic and **MySQL** for storage. Here is the "journey" of a user and the code that makes it happen.

---

### 1. The Foundation: Database Connection
Before anything can happen, the website needs to "plug in" to the database. We do this in 'config/database.php'.

**The Code:**
[See config/database.php]
```php
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, null, DB_SOCKET);
```

 This is the keys to the filing cabinet. If this part fails, the whole site stops working.

---

### 2. Signing Up: Creating your "ID Card"
When you fill out the Sign Up form, 'signUp.php' does two very important things: **Hashing** (for safety) and **Inserting** (saving).

**The Code (Hashing):**
```php
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
```

**The Code (Saving):**
```php
$insert_stmt = $conn->prepare("INSERT INTO app_users (name, email, password) VALUES (?, ?, ?)");
```

 We take your password, run it through a "shredder" so it looks like gibberish, and then write your name and that gibberish into our digital notebook.

---

### 3. Logging In: The Security Gate
In 'login.php', we check if you are who you say you are. We don't check your password directly; we check if your password matches the "gibberish" we saved earlier.

**The Code (Checking):**
```php
if (password_verify($password, $hashed_password)) {
    $_SESSION['user_id'] = $id; // We "remember" you! 
```

 If the "shredder" produces the same result as before, we open the gate and give you a digital "VIP Pass" (a Session) so you don't have to log in on every single page.

---

### 4. The Dashboard: Protecting the VIP Area
The Dashboard ('dashboard.php') is a private page. It checks if you have your "VIP Pass" before showing you any data.

**The Code (The Guard):**
```php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
```

 There is a guard at the door. If you don't show your "VIP Pass" (the Session ID), he kicks you back to the login screen.

---

### 5. Logging Out: Shredding the Pass
When you click "Log Out", 'logout.php' simply throws your digital pass in the trash.

**The Code:**
```php
session_destroy(); // Throw away the pass
header("Location: login.php"); // Send back to start
```

 We delete the "memory" of you being logged in, so if you try to go back to the Dashboard, the guard will stop you again.
