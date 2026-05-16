<?php
include '../config.php';
session_start();

/* Check if student logged in */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Mark all notifications as read */
$update_sql = "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id";
$conn->query($update_sql);

/* Fetch all notifications */
$sql = "SELECT * FROM notifications 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Notifications</title>
<style>
body { 
    font-family: Arial; 
    background:#f2f5f7; 
    margin:0;
}

.container {
    max-width:800px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2 {
    text-align:center;
    margin-bottom:20px;
}

.note {
    padding:15px;
    border-bottom:1px solid #ddd;
}

.note:hover { 
    background:#f5f5f5; 
}

.date { 
    font-size:12px; 
    color:gray; 
}

.type-registration { color: #1cc88a; font-weight:bold; }
.type-od_update { color: #ff9800; font-weight:bold; }
.type-event_update { color: #2196F3; font-weight:bold; }

.back {
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#2196F3;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.back:hover {
    background:#0b7dda;
}
</style>
</head>

<body>
<div class="container">
<h2>All Notifications</h2>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){

        $message = $row['message'];
        $type_class = '';

        // Add type-specific styling and prefix
        switch($row['type']){
            case 'registration':
                $type_class = 'type-registration';
                $message = "Registration Update: " . $message;
                break;
            case 'od_update':
                $type_class = 'type-od_update';
                $message = "OD Status Update: " . $message;
                break;
            case 'event_update':
                $type_class = 'type-event_update';
                $message = "Event Update: " . $message;
                break;
            default:
                $type_class = '';
        }

        echo "<div class='note $type_class'>
                $message<br>
                <span class='date'>" 
                . date('d-m-Y H:i', strtotime($row['created_at'])) . 
                "</span>
              </div>";
    }
} else {
    echo "<p style='text-align:center;'>No notifications available.</p>";
}
?>

<a href="dashboard.php" class="back">Back to Dashboard</a>
</div>
</body>
</html>