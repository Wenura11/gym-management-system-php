<?php
session_start();
require '../includes/db_connect.php';

// Login Check
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}


// 1. Total Members
$sql = "SELECT COUNT(*) FROM members";
$total_members = $conn->query($sql)->fetch_row()[0];

// 2. Pending Approvals
$sql = "SELECT COUNT(*) FROM members WHERE status='pending'";
$pending_members = $conn->query($sql)->fetch_row()[0];

// 3. Total Trainers
$sql = "SELECT COUNT(*) FROM trainers";
$total_trainers = $conn->query($sql)->fetch_row()[0];

// 4. Total Income (Approved Members * Package Price) - Optional Calculation
$sql = "SELECT SUM(p.price) FROM members m 
        JOIN packages p ON m.package_id = p.id 
        WHERE m.status='approved'";
$result = $conn->query($sql);
$total_income = $result->fetch_row()[0] ?? 0; // null nam 0 ganna

?>

<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<style>
    .stat-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 3rem;
        opacity: 0.2;
    }
    .card-label {
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .card-value {
        font-size: 2.5rem;
        font-weight: bold;
    }
    
    /* Table Styling */
    .recent-table {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table-head-custom {
        background-color: #212529;
        color: white;
    }
</style>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Dashboard</h2>
                <p class="text-muted">Welcome back, Admin!</p>
            </div>
            <a href="index.php" target="_blank" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
        </div>

        <div class="row g-4 mb-5">
            
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="card-label">Total Members</div>
                        <div class="card-value"><?php echo $total_members; ?></div>
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card bg-danger text-white h-100"> <div class="card-body">
                        <div class="card-label">Pending Requests</div>
                        <div class="card-value"><?php echo $pending_members; ?></div>
                        <i class="fas fa-user-clock stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card bg-dark text-white h-100">
                    <div class="card-body">
                        <div class="card-label">Trainers</div>
                        <div class="card-value"><?php echo $total_trainers; ?></div>
                        <i class="fas fa-dumbbell stat-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card bg-success text-white h-100">
                    <div class="card-body">
                        <div class="card-label">Total Earnings</div>
                        <div class="card-value" style="font-size: 1.8rem;">Rs. <?php echo number_format($total_income); ?></div>
                        <i class="fas fa-wallet stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="recent-table p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold"><i class="fas fa-history text-danger"></i> Recent Registrations</h5>
                        <a href="manage_members.php" class="btn btn-sm btn-outline-danger">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-head-custom">
                                <tr>
                                    <th>Name</th>
                                    <th>Package</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // last 5 display karanna
                                $sql = "SELECT m.*, p.package_name 
                                        FROM members m 
                                        LEFT JOIN packages p ON m.package_id = p.id 
                                        ORDER BY m.id DESC LIMIT 5";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        // Status Badge Colors
                                        $badge = "";
                                        if($row['status']=='pending') $badge="<span class='badge bg-warning text-dark'>Pending</span>";
                                        elseif($row['status']=='approved') $badge="<span class='badge bg-success'>Active</span>";
                                        else $badge="<span class='badge bg-danger'>Rejected</span>";

                                        echo "<tr>
                                                <td class='fw-bold'>{$row['fullname']}</td>
                                                <td>{$row['package_name']}</td>
                                                <td>".date('M d, Y', strtotime($row['reg_date']))."</td>
                                                <td>$badge</td>
                                                <td>
                                                    <a href='manage_members.php' class='btn btn-light btn-sm text-primary'><i class='fas fa-eye'></i></a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No recent members.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php require 'includes/footer.php'; ?>