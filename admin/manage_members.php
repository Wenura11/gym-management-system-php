<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// status update 
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    // Status change
    if ($action == 'approve') {
        $sql = "UPDATE members SET status='approved' WHERE id=$id";
    } elseif ($action == 'reject') {
        $sql = "UPDATE members SET status='rejected' WHERE id=$id";
    }
    
    if (isset($sql)) {
        $conn->query($sql);
        header("Location: manage_members.php"); // Refresh
        exit();
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM members WHERE id=$id");
    header("Location: manage_members.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        
        <h2 class="mb-4 text-dark border-bottom pb-2">Manage Members</h2>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-users"></i> Member Registrations</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Contact Info</th>
                                <th>Package</th>
                                <th>Joined Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Members , Packages table JOIN karala data gnnwa
                            // package id wenuwat package name display karanwa
                            $sql = "SELECT m.*, p.package_name, p.price 
                                    FROM members m 
                                    LEFT JOIN packages p ON m.package_id = p.id 
                                    ORDER BY m.id DESC";
                            
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    
                                    // Status eka anuw color change
                                    $status_badge = "";
                                    if ($row['status'] == 'pending') {
                                        $status_badge = "<span class='badge bg-warning text-dark'>Pending</span>";
                                    } elseif ($row['status'] == 'approved') {
                                        $status_badge = "<span class='badge bg-success'>Active</span>";
                                    } else {
                                        $status_badge = "<span class='badge bg-danger'>Rejected</span>";
                                    }

                                    echo "<tr>
                                            <td class='fw-bold'>{$row['fullname']}</td>
                                            <td>
                                                <i class='fas fa-envelope text-muted'></i> {$row['email']}<br>
                                                <i class='fas fa-phone text-muted'></i> {$row['phone']}
                                            </td>
                                            <td>
                                                {$row['package_name']}<br>
                                                <small class='text-muted'>Rs. {$row['price']}</small>
                                            </td>
                                            <td>" . date('Y-M-d', strtotime($row['reg_date'])) . "</td>
                                            <td>$status_badge</td>
                                            <td>";
                                    
                                    // Pending nm withrak Approve/Reject button display wenwa
                                    if($row['status'] == 'pending') {
                                        echo "<a href='manage_members.php?action=approve&id={$row['id']}' class='btn btn-success btn-sm mb-1' title='Approve'>
                                                <i class='fas fa-check'></i>
                                              </a> 
                                              <a href='manage_members.php?action=reject&id={$row['id']}' class='btn btn-secondary btn-sm mb-1' title='Reject'>
                                                <i class='fas fa-times'></i>
                                              </a> ";
                                    }

                                    // Delete Btn
                                    echo "<a href='manage_members.php?delete={$row['id']}' 
                                               class='btn btn-danger btn-sm mb-1' 
                                               onclick='return confirm(\"Are you sure?\")' title='Delete'>
                                               <i class='fas fa-trash'></i>
                                          </a>
                                          </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>No members found.</td></tr>";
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