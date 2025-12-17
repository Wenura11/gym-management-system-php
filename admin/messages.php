<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// mark as read logic
if (isset($_GET['mark_read'])) {
    $id = $_GET['mark_read'];
    $conn->query("UPDATE messages SET is_read=1 WHERE id=$id");
    header("Location: messages.php");
    exit();
}

// delte logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM messages WHERE id=$id");
    header("Location: messages.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 text-dark border-bottom pb-2">Inbox Messages</h2>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-envelope"></i> User Messages</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Status</th>
                                <th>Date</th>
                                <th>From</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // unread msg udtama display krnwa
                            $sql = "SELECT * FROM messages ORDER BY is_read ASC, sent_at DESC";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    
                                    // Unread Bold karal display krnwa
                                    $row_style = ($row['is_read'] == 0) ? "fw-bold bg-light" : "text-muted";
                                    
                                    // Status Badge 
                                    $status = ($row['is_read'] == 0) 
                                        ? "<span class='badge bg-danger'>New</span>" 
                                        : "<span class='badge bg-secondary'>Read</span>";

                                    echo "<tr class='$row_style'>
                                            <td>$status</td>
                                            <td style='width:120px; font-size:0.9rem;'>" . date('M d, Y', strtotime($row['sent_at'])) . "</td>
                                            <td>
                                                {$row['name']}<br>
                                                <small><a href='mailto:{$row['email']}' class='text-decoration-none'>{$row['email']}</a></small>
                                            </td>
                                            <td>{$row['message']}</td>
                                            <td style='width:100px;'>";
                                    
                                    // read karla nethnm withrk mark as btn ek display wenwa
                                    if ($row['is_read'] == 0) {
                                        echo "<a href='messages.php?mark_read={$row['id']}' 
                                               class='btn btn-success btn-sm mb-1 me-1' 
                                               title='Mark as Read'>
                                               <i class='fas fa-check'></i>
                                              </a>";
                                    }

                                    // Delete Button
                                    echo "<a href='messages.php?delete={$row['id']}' 
                                               class='btn btn-danger btn-sm mb-1' 
                                               onclick='return confirm(\"Delete this message?\")' 
                                               title='Delete'>
                                               <i class='fas fa-trash'></i>
                                          </a>
                                          </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>No messages received.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>