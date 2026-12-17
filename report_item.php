<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Lost/Found Item</title>
</head>
<body>

<div class="report-container">
    <div class="report-card">
        <h2>Add Lost / Found Item</h2>
        <p class="subtitle">Provide details about the item to help in its recovery.</p>

        <form action="php/add_item.php" method="post" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label>Item Name</label>
                    <input type="text" name="title" placeholder="e.g. Blue Backpack" required>
                </div>

                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" placeholder="Include colors, brand, contents, or unique marks..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" placeholder="e.g. Electronics, Wallet" required>
                </div>

                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile_number" placeholder="Your contact number" required>
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" placeholder="Where was it seen?" required>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="lost">Lost</option>
                        <option value="found">Found</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Item Image</label>
                    <input type="file" name="item_image" id="item_image" accept="image/*">
                </div>
            </div>

            <button type="submit">Submit Report</button>
        </form>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</div>

<style>
/* ===== RESET & BASE ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #1d2b64, #f8cdda);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* ===== CONTAINER ===== */
.report-container {
    width: 100%;
    max-width: 700px;
    animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== CARD ===== */
.report-card {
    background: #ffffff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    text-align: center;
}

.report-card h2 {
    margin-bottom: 8px;
    font-size: 28px;
    color: #1a2a6c;
    font-weight: 700;
}

.subtitle {
    color: #666;
    font-size: 15px;
    margin-bottom: 30px;
}

/* ===== FORM LAYOUT ===== */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    text-align: left;
    margin-bottom: 30px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: span 2;
}

.form-group label {
    font-size: 14px;
    font-weight: 600;
    color: #444;
    margin-bottom: 8px;
    margin-left: 4px;
}

/* ===== INPUTS ===== */
.report-card input,
.report-card textarea,
.report-card select {
    width: 100%;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    font-size: 15px;
    background-color: #f9f9f9;
    transition: all 0.3s ease;
}

.report-card textarea {
    resize: none;
    height: 100px;
}

/* Focus effect */
.report-card input:focus,
.report-card textarea:focus,
.report-card select:focus {
    border-color: #1d2b64;
    outline: none;
    background-color: #fff;
    box-shadow: 0 0 0 4px rgba(29, 43, 100, 0.1);
}

/* ===== BUTTON ===== */
.report-card button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(to right, #1d2b64, #2a5298);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(29, 43, 100, 0.3);
}

.report-card button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(29, 43, 100, 0.4);
    filter: brightness(1.1);
}

.report-card button:active {
    transform: translateY(0);
}

/* ===== BACK LINK ===== */
.back-link {
    display: inline-block;
    margin-top: 25px;
    text-decoration: none;
    font-size: 14px;
    color: #2a5298;
    font-weight: 600;
    transition: color 0.3s;
}

.back-link:hover {
    color: #1d2b64;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .form-group.full-width {
        grid-column: span 1;
    }
    
    .report-card {
        padding: 25px;
    }
}
</style>


</body>
</html>
