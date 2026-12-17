<?php
include "php/db.php";

$message = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $issue = $_POST['issue'];
    $description = $_POST['description'];

    $ticket_no = "JAMAL" . rand(1000,9999);

    $sql = "INSERT INTO helpdesk_tickets 
            (ticket_no, name, email, issue_type, description) 
            VALUES 
            ('$ticket_no', '$name', '$email', '$issue', '$description')";

    if(mysqli_query($conn, $sql)){
        $message = "Ticket Submitted Successfully! Ticket No: $ticket_no";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Help Desk</title>
  
</head>
<body>

<div class="container">
    <h2>JAMAL Help Desk</h2>

    <?php if($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Your Name" required>

        <input type="email" name="email" placeholder="Your Email" required>

        <select name="issue" required>
            <option value="">Select Issue</option>
            <option>Login Problem</option>
            <option>Registration Issue</option>
            <option>Password Reset</option>
            <option>Report Item Issue</option>
            <option>Other</option>
        </select>

        <textarea name="description" placeholder="Describe your issue" required></textarea>
        <br>
        <button type="submit" name="submit">Submit Ticket</button><br>
        <br>
        <h3><center><a href="index.html"><- Back To Home </a></center></h3>

    </form>
</div>


<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    background: white;
    padding: 30px;
    width: 400px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2a5298;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

textarea {
    height: 100px;
}

button {
    width: 100%;
    padding: 10px;
    background: #2a5298;
    color: white;
    border: none;
    border-radius: 20px;
    cursor: pointer;
}

button:hover {
    background: #1e3c72;
}

.success {
    color: green;
    text-align: center;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background: #2a5298;
    color: white;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ===== BODY ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* ===== MAIN CONTAINER ===== */
.main-container {
    text-align: center;
    color: white;
}

/* ===== TITLE ===== */
.main-container h1 {
    font-size: 34px;
    margin-bottom: 8px;
    letter-spacing: 1px;
}

.subtitle {
    font-size: 16px;
    margin-bottom: 30px;
    color: #e0e0e0;
}

/* ===== HELP CARD ===== */
.help-card {
    background: white;
    padding: 35px;
    width: 420px;
    border-radius: 18px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    margin: auto;
}

/* ===== FORM INPUTS ===== */
.help-card input,
.help-card select,
.help-card textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;
    transition: 0.3s;
}

/* Focus effect */
.help-card input:focus,
.help-card select:focus,
.help-card textarea:focus {
    border-color: #2a5298;
    box-shadow: 0 0 6px rgba(42, 82, 152, 0.4);
    outline: none;
}

/* Textarea */
.help-card textarea {
    resize: none;
    height: 90px;
}

/* ===== BUTTON ===== */
.btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #2a5298;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #1e3c72;
    transform: translateY(-2px);
}

/* ===== HOME LINK ===== */
.home-link {
    display: block;
    margin-top: 20px;
    text-decoration: none;
    color: #2a5298;
    font-weight: 500;
    transition: 0.3s;
}

.home-link:hover {
    color: #1e3c72;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 500px) {
    .help-card {
        width: 90%;
        padding: 25px;
    }

    .main-container h1 {
        font-size: 26px;
    }
}


</style>

</body>
</html>
