<?php
include '../config.php';
session_start();

// Ensure student is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// Show selected event
if(isset($_GET['event_id'])){
    $event_id = intval($_GET['event_id']);
    $events_result = $conn->query("SELECT * FROM events 
                                   WHERE event_id=$event_id AND status='active'");
} else {
    header("Location: dashboard.php");
    exit;
}

// Fetch teachers
$teacher_result = $conn->query("SELECT user_id, name FROM users WHERE role='teacher'");

// Handle registration
if(isset($_POST['register'])){
    $event_id = intval($_POST['event_id']);
    $professor_id = intval($_POST['professor_id']);

    // Check seats
    $seat_check = $conn->query("SELECT available_seats, title 
                                FROM events WHERE event_id=$event_id")->fetch_assoc();

    if($seat_check['available_seats'] > 0){

        // Check if already registered
        $check = $conn->query("SELECT * FROM registrations 
                               WHERE student_id='$user_id' 
                               AND event_id='$event_id'");

        if($check->num_rows > 0){
            $message = "You already registered for this event.";
        } else {

            // Insert registration
            $conn->query("INSERT INTO registrations 
            (student_id, event_id, professor_id, registration_status, od_status) 
            VALUES 
            ('$user_id', '$event_id', '$professor_id', 'registered', 'pending')");

            // Reduce seats
            $conn->query("UPDATE events 
                          SET available_seats = available_seats - 1 
                          WHERE event_id=$event_id");

            $message = "Registration successful! Waiting for OD approval.";

            // Refresh event
            $events_result = $conn->query("SELECT * FROM events 
                                           WHERE event_id=$event_id AND status='active'");
        }

    } else {
        $message = "No seats available.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register Event</title>

<style>
body{
    background:#f4f6fb;
    font-family:Arial;
}

header{
    background:#4e73df;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
}

.container{
    max-width:900px;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

button{
    padding:10px 20px;
    border:none;
    background:#1cc88a;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#17a673;
}

.alert{
    background:#e7f3fe;
    padding:10px;
    margin-bottom:15px;
    border-left:5px solid #2196F3;
}

select{
    width:100%;
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
}
</style>
</head>

<body>

<header>
Register for Event
</header>

<div class="container">

<?php if($message){ echo "<div class='alert'>$message</div>"; } ?>

<?php if($events_result->num_rows > 0): ?>
<?php while($event = $events_result->fetch_assoc()): ?>

<div class="card">

<h2><?php echo $event['title']; ?></h2>

<p><b>Description:</b> <?php echo $event['description']; ?></p>

<p><b>Date:</b> <?php echo $event['event_date']; ?></p>
<p><b>Venue:</b> <?php echo $event['venue']; ?></p>
<p><b>Department:</b> <?php echo $event['department']; ?></p>
<p><b>Available Seats:</b> <?php echo $event['available_seats']; ?></p>

<?php if($event['available_seats'] > 0): ?>

<form method="POST">

<input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">

<label>Select Professor</label><br><br>

<select name="professor_id" required>
<option value="">-- Select Teacher --</option>

<?php 
$teacher_result->data_seek(0);
while($teacher = $teacher_result->fetch_assoc()){
?>
<option value="<?php echo $teacher['user_id']; ?>">
<?php echo $teacher['name']; ?>
</option>
<?php } ?>

</select>

<br><br>

<button type="submit" name="register">Register</button>

</form>

<?php else: ?>
<p style="color:red;">No seats available</p>
<?php endif; ?>

</div>

<?php endwhile; ?>
<?php else: ?>
<p>Event not found.</p>
<?php endif; ?>

<br>
<a href="dashboard.php"><button>Back to Dashboard</button></a>

</div>
</body>
</html>