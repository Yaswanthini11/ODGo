<?php
session_start();
include "../config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$organizer_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['create'])){

    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $category = $conn->real_escape_string($_POST['category']);
    $event_date = $_POST['event_date'];
    $venue = $conn->real_escape_string($_POST['venue']);
    $department = $conn->real_escape_string($_POST['department']);
    $max_seats = intval($_POST['max_seats']);

    $insert = $conn->query("INSERT INTO events 
    (title, description, category, department, venue, event_date, max_seats, available_seats, organizer_id, status)
    VALUES 
    ('$title','$description','$category','$department','$venue','$event_date','$max_seats','$max_seats','$organizer_id','active')");

    if($insert){
        $message = "Event Created Successfully!";
        echo "<script>
                setTimeout(function(){
                    window.location.href='dashboard.php';
                },1500);
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Event</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right,#43cea2,#185a9d);
    padding:40px;
}
.container{
    max-width:500px;
    margin:auto;
}
.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
.alert{
    background:#d4edda;
    color:#155724;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
}
button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    background:green;
    color:white;
}
input, textarea, select{
    width:100%;
    padding:8px;
}
</style>
</head>

<body>

<div class="container">

<?php if($message){ ?>
<div class="alert"><?php echo $message; ?></div>
<?php } ?>

<div class="card">

<h2>Create Event</h2>

<form method="POST">

<label>Title</label>
<input type="text" name="title" required><br><br>

<label>Description</label>
<textarea name="description"></textarea><br><br>

<label>Category</label>
<select name="category" required>
<option value="Technical">Technical</option>
<option value="Workshop">Workshop</option>
<option value="Seminar">Seminar</option>
<option value="Cultural">Cultural</option>
</select><br><br>

<label>Department</label>
<input type="text" name="department" required><br><br>

<label>Venue</label>
<input type="text" name="venue" required><br><br>

<label>Date</label>
<input type="date" name="event_date" min="<?php echo date('Y-m-d'); ?>" required><br><br>

<label>Max Seats</label>
<input type="number" name="max_seats" min="1" required><br><br>

<button type="submit" name="create">Create Event</button>

</form>

</div>

<br>

<a href="dashboard.php">
<button>Back to Dashboard</button>
</a>

</div>

</body>
</html>