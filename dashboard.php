<?php
session_start();
include '../config.php';

/* ===========================
   CHECK TEACHER LOGIN
=========================== */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher'){
    header("Location: ../login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$message = "";

/* ===========================
   APPROVE / REJECT OD (FIXED)
=========================== */
if(isset($_GET['action']) && isset($_GET['reg_id'])){

    $reg_id = intval($_GET['reg_id']);
    $action = $_GET['action'];

    // Get student + event
    $stmt = $conn->prepare("
        SELECT r.student_id, e.title 
        FROM registrations r
        JOIN events e ON r.event_id = e.event_id
        WHERE r.registration_id = ?
    ");
    $stmt->bind_param("i", $reg_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $data = $result->fetch_assoc();
        $student_id = $data['student_id'];
        $event_title = $data['title'];

        if($action == 'approve' || $action == 'reject'){

            $status = ($action == 'approve') ? "approved" : "rejected";

            // Update OD
            $update = $conn->prepare("
                UPDATE registrations 
                SET od_status=? 
                WHERE registration_id=?
            ");
            $update->bind_param("si", $status, $reg_id);
            $update->execute();

            if($update->affected_rows > 0){
                $message = "OD request updated successfully!";
            } else {
                $message = "Update failed!";
            }

            $update->close();

            // Notification to student
            $notif_message = "Your OD request for event '$event_title' has been $status.";

            $notif_stmt = $conn->prepare("
                INSERT INTO notifications (user_id, message, is_read)
                VALUES (?, ?, 0)
            ");
            $notif_stmt->bind_param("is", $student_id, $notif_message);
            $notif_stmt->execute();
            $notif_stmt->close();
        }
    }

    $stmt->close();
}

/* ===========================
   PENDING OD REQUESTS
=========================== */
$pending = $conn->query("
    SELECT r.registration_id,
           u.name AS student_name,
           u.email,
           e.title,
           e.event_date,
           e.venue
    FROM registrations r
    JOIN users u ON r.student_id = u.user_id
    JOIN events e ON r.event_id = e.event_id
    WHERE r.od_status='pending'
    ORDER BY r.registration_id DESC
");

/* ===========================
   HISTORY (WITH ATTENDANCE)
=========================== */
$history = $conn->query("
    SELECT u.name AS student_name,
           u.email,
           e.title,
           e.event_date,
           r.od_status,
           r.attendance_status
    FROM registrations r
    JOIN users u ON r.student_id = u.user_id
    JOIN events e ON r.event_id = e.event_id
    WHERE r.od_status IN ('approved','rejected')
    ORDER BY r.registration_id DESC
");

/* ===========================
   ALL EVENTS
=========================== */
$events = $conn->query("
    SELECT * FROM events
    ORDER BY event_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>

<style>
body { font-family: Arial; background:#f2f5f7; margin:0; }

header {
    background:#4CAF50;
    color:white;
    padding:15px 30px;
    font-size:20px;
}

.container { max-width:1100px; margin:30px auto; }

h2 { margin-top:40px; }

table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:30px;
    background:white;
}

table, th, td { border:1px solid #ccc; }

th { background:#4CAF50; color:white; }

th, td {
    padding:10px;
    text-align:center;
}

button {
    padding:6px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:white;
}

.approve { background:#2196F3; }
.reject { background:#f44336; }
.logout { background:#333; }

.present { color:green; font-weight:bold; }
.absent { color:red; font-weight:bold; }
.pending { color:orange; }

.alert {
    padding:10px;
    margin-bottom:20px;
    background:#d4edda;
    color:#155724;
    border-radius:5px;
}
</style>
</head>

<body>

<header>
Welcome <?php echo $name; ?> (Teacher)
</header>

<div class="container">

<?php if($message){ ?>
<div class="alert"><?php echo $message; ?></div>
<?php } ?>

<!-- ===========================
     PENDING OD
=========================== -->
<h2>Pending OD Requests</h2>

<table>
<tr>
<th>Student</th>
<th>Email</th>
<th>Event</th>
<th>Date</th>
<th>Venue</th>
<th>Action</th>
</tr>

<?php
if($pending->num_rows > 0){
while($row = $pending->fetch_assoc()){
?>

<tr>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['venue']; ?></td>

<td>
<a href="dashboard.php?reg_id=<?php echo $row['registration_id']; ?>&action=approve">
<button class="approve">Approve</button>
</a>

<a href="dashboard.php?reg_id=<?php echo $row['registration_id']; ?>&action=reject">
<button class="reject">Reject</button>
</a>
</td>

</tr>

<?php }} else {
echo "<tr><td colspan='6'>No pending requests</td></tr>";
} ?>
</table>

<!-- ===========================
     HISTORY + ATTENDANCE
=========================== -->
<h2>OD History & Attendance</h2>

<table>
<tr>
<th>Student</th>
<th>Email</th>
<th>Event</th>
<th>Date</th>
<th>OD Status</th>
<th>Attendance</th>
</tr>

<?php
if($history->num_rows > 0){
while($row = $history->fetch_assoc()){
?>

<tr>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>

<td><?php echo ucfirst($row['od_status']); ?></td>

<td>
<?php
if($row['attendance_status'] == 'present'){
    echo "<span class='present'>Present</span>";
}elseif($row['attendance_status'] == 'absent'){
    echo "<span class='absent'>Absent</span>";
}else{
    echo "<span class='pending'>Not Marked</span>";
}
?>
</td>

</tr>

<?php }} else {
echo "<tr><td colspan='6'>No records</td></tr>";
} ?>
</table>

<!-- ===========================
     ALL EVENTS
=========================== -->
<h2>All Events</h2>

<table>
<tr>
<th>Title</th>
<th>Date</th>
<th>Venue</th>
<th>Status</th>
</tr>

<?php
while($row = $events->fetch_assoc()){

$status = $row['status'];

// auto-finish logic
if($row['event_date'] < date('Y-m-d')){
    $status = "finished";
}
?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['venue']; ?></td>
<td><?php echo ucfirst($status); ?></td>
</tr>

<?php } ?>
</table>

<br>

<a href="../logout.php">
<button class="logout">Logout</button>
</a>

</div>

</body>
</html>