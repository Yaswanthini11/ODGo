<?php
session_start();
include "../config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$event_id = intval($_GET['event_id']);
$message = "";

// Check event
$event_result = $conn->query("SELECT title, event_date, organizer_id FROM events WHERE event_id=$event_id");

if($event_result->num_rows == 0){
    die("Event not found.");
}

$event = $event_result->fetch_assoc();
$event_title = $event['title'];
$event_date = $event['event_date'];
$organizer_id = $event['organizer_id'];

// Check if event finished
$today = date('Y-m-d');
$event_finished = ($today > $event_date);

// Check registration
$reg_check = $conn->query("SELECT * FROM registrations WHERE student_id=$user_id AND event_id=$event_id");

if($reg_check->num_rows == 0){
    die("You are not registered for this event.");
}

// Submit feedback
if($event_finished && isset($_POST['submit_feedback'])){

    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // ✅ FIXED: comments column
    $conn->query("INSERT INTO feedback (student_id,event_id,rating,comments) 
                  VALUES ($user_id,$event_id,$rating,'$comment')");

    // Notify organizer
    $notif = "New feedback received for your event '$event_title'";
    $notif = $conn->real_escape_string($notif);

    $conn->query("INSERT INTO notifications (user_id,message,type) 
                  VALUES ($organizer_id,'$notif','event_update')");

    $message = "Feedback submitted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Give Feedback</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#667eea,#764ba2);
}

.container{
    background:white;
    padding:40px;
    width:420px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

textarea{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:20px;
    border-radius:10px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.success{
    background:#e6fffa;
    padding:10px;
    margin-bottom:15px;
    text-align:center;
}

.info{
    background:#fff3cd;
    padding:10px;
    margin-bottom:15px;
    text-align:center;
}

.star-rating {
    direction: rtl;
    display: inline-flex;
    font-size: 30px;
}

.star-rating input { display:none; }

.star-rating label {
    color:#ccc;
    cursor:pointer;
}

.star-rating input:checked ~ label {
    color:gold;
}
</style>

</head>

<body>

<div class="container">

<h2>⭐ Feedback for "<?php echo $event_title; ?>"</h2>

<?php
if($message){
    echo "<div class='success'>$message</div>";
}
elseif(!$event_finished){
    echo "<div class='info'>Feedback allowed only after event ends ($event_date)</div>";
}
?>

<?php if($event_finished): ?>

<form method="POST">

<div class="star-rating">
    <input type="radio" name="rating" value="5" id="star5" required><label for="star5">★</label>
    <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
    <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
    <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
    <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
</div>

<textarea name="comment" rows="4" required></textarea>

<button type="submit" name="submit_feedback">Submit Feedback</button>

</form>

<?php endif; ?>

</div>

</body>
</html>