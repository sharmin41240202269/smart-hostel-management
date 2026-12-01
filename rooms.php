<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Admin") {
    header("Location: login.php?role=Admin");
    exit();
}

$message = "";

// নতুন রুম যোগ করা
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_room'])) {
    $hostel_id = intval($_POST["hostel_id"]);
    $room_number = trim($_POST["room_number"]);
    $room_type = trim($_POST["room_type"]);
    $capacity = intval($_POST["capacity"]);
    $price = floatval($_POST["price_per_month"]);

    $stmt = mysqli_prepare($conn, "INSERT INTO rooms (hostel_id, room_number, room_type, capacity, price_per_month) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issid", $hostel_id, $room_number, $room_type, $capacity, $price);
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='success-message'>✅ Room added successfully!</div>";
    } else {
        $message = "<div class='error-message'>❌ Error adding room (Duplicate room number in same hostel).</div>";
    }
    mysqli_stmt_close($stmt);
}

// রুম ডিলিট করা
if (isset($_GET['delete_id'])) {
    $rid = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM rooms WHERE room_id = $rid");
    header("Location: rooms.php?msg=deleted");
    exit();
}

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $message = "<div class='success-message'>🗑️ Room deleted successfully!</div>";
}

// ফিল্টার এবং সর্টিং (Sorting) লজিক
$filter_hostel = isset($_GET['hostel_filter']) ? intval($_GET['hostel_filter']) : 0;
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'default';

$order_clause = "ORDER BY r.room_id DESC";
if ($sort_by == 'rent_asc') {
    $order_clause = "ORDER BY r.price_per_month ASC";
} elseif ($sort_by == 'rent_desc') {
    $order_clause = "ORDER BY r.price_per_month DESC";
} elseif ($sort_by == 'cap_desc') {
    $order_clause = "ORDER BY r.capacity DESC";
}

$where_clause = ($filter_hostel > 0) ? "WHERE r.hostel_id = $filter_hostel" : "";

$query = "SELECT r.*, h.hostel_name, h.type AS hostel_type,
          (SELECT COUNT(*) FROM allocations a WHERE a.room_id = r.room_id AND a.status = 'Active') as occupied
          FROM rooms r 
          LEFT JOIN hostels h ON r.hostel_id = h.hostel_id 
          $where_clause 
          $order_clause";
$rooms = mysqli_query($conn, $query);

$hostels = mysqli_query($conn, "SELECT * FROM hostels ORDER BY hostel_name ASC");
$hostel_opts = "";
while ($h = mysqli_fetch_assoc($hostels)) {
    $sel = ($filter_hostel == $h['hostel_id']) ? "selected" : "";
    $hostel_opts .= "<option value='".$h['hostel_id']."' $sel>".htmlspecialchars($h['hostel_name'])." (".$h['type'].")</option>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rooms - Hostel Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top-navbar">
        <h2>Hostel Management System</h2>
        <div class="nav-right">
            <span>Welcome, Administrator</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="main-container">
        <div class="sidebar">
            <h3>Hostel Management</h3>
            <ul>
                <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
                <li><a href="students.php">👥 Students</a></li>
                <li><a href="hostels.php">🏨 Hostels</a></li>
                <li><a href="rooms.php" class="active">🛏️ Rooms</a></li>
                <li><a href="room_allocation.php">🔄 Room Allocation</a></li>
                <li><a href="payments.php">💰 Payments</a></li>
                <li><a href="complaints.php">📢 Complaints</a></li>
                <li><a href="notices.php">📢 Notices</a></li>
                <li><a href="room_applications.php">📄 Room Applications</a></li>
                <li><a href="reports.php">📋 Reports</a></li>
            </ul>
        </div>

        <div class="content">
            <h1>Room Management</h1>
            <?php echo $message; ?>

            <div class="table-section" style="padding: 20px; margin-bottom: 25px;">
                <div style="font-weight: bold; margin-bottom: 15px;">Add New Room</div>
                <form method="POST" action="rooms.php" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; align-items: end;">
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Select Hostel</label>
                        <select name="hostel_id" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                            <option value="">-- Choose Hostel --</option>
                            <?php echo $hostel_opts; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Room Number</label>
                        <input type="text" name="room_number" placeholder="e.g. 105" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Room Type</label>
                        <select name="room_type" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                            <option value="Single AC">Single AC</option>
                            <option value="Double Non-AC">Double Non-AC</option>
                            <option value="4-Bed Share">4-Bed Share</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Capacity (Seats)</label>
                        <input type="number" name="capacity" min="1" max="10" value="2" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    </div>
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Monthly Rent (৳)</label>
                        <input type="number" step="0.01" name="price_per_month" placeholder="4500" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    </div>
                    <button type="submit" name="add_room" style="background:#0d6efd; color:white; border:none; padding:9px 15px; border-radius:4px; cursor:pointer; font-weight:bold;">+ Add Room</button>
                </form>
            </div>

            <!-- ফিল্টার এবং সর্টিং বার -->
            <div style="margin-bottom: 15px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <form method="GET" action="rooms.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <select name="hostel_filter" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="0">All Hostels</option>
                        <?php echo $hostel_opts; ?>
                    </select>
                    
                    <select name="sort" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="default" <?php echo ($sort_by == 'default') ? 'selected' : ''; ?>>Sort By: Latest Added</option>
                        <option value="rent_asc" <?php echo ($sort_by == 'rent_asc') ? 'selected' : ''; ?>>Rent: Low to High (ASC)</option>
                        <option value="rent_desc" <?php echo ($sort_by == 'rent_desc') ? 'selected' : ''; ?>>Rent: High to Low (DESC)</option>
                        <option value="cap_desc" <?php echo ($sort_by == 'cap_desc') ? 'selected' : ''; ?>>Capacity: Largest First</option>
                    </select>

                    <button type="submit" style="background: #212529; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold;">Apply Filter & Sort</button>
                    <a href="rooms.php" style="background: #6c757d; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 14px;">Reset</a>
                </form>
            </div>

            <div class="table-section">
                <div class="table-header">All Hostel Rooms</div>
                <table>
                    <thead>
                        <tr>
                            <th>Room No</th>
                            <th>Hostel Block</th>
                            <th>Type</th>
                            <th>Seats (Occupied/Total)</th>
                            <th>Monthly Rent</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($rooms && mysqli_num_rows($rooms) > 0) {
                            while ($r = mysqli_fetch_assoc($rooms)) {
                                $occ = $r['occupied'];
                                $cap = $r['capacity'];
                                $st_badge = ($occ >= $cap) ? "<span class='bg-red' style='padding:3px 8px; border-radius:4px; color:white; font-size:12px;'>Full</span>" : "<span class='status-active'>Available</span>";
                                echo "<tr>";
                                echo "<td><b>Room " . htmlspecialchars($r['room_number']) . "</b></td>";
                                echo "<td>" . htmlspecialchars($r['hostel_name']) . " (" . $r['hostel_type'] . ")</td>";
                                echo "<td>" . htmlspecialchars($r['room_type']) . "</td>";
                                echo "<td>$occ / $cap</td>";
                                echo "<td><b>৳" . number_format($r['price_per_month'], 2) . "</b></td>";
                                echo "<td>$st_badge</td>";
                                echo "<td><a href='rooms.php?delete_id=" . $r['room_id'] . "' onclick='return confirm(\"Delete room?\");' style='background:#dc3545; color:white; padding:4px 8px; text-decoration:none; border-radius:4px; font-size:12px;'>Delete</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>No rooms found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
