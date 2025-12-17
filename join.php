<?php 
include 'includes/db_connect.php'; 

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $package_id = $_POST['package_id'];

    if (!empty($fullname) && !empty($phone) && !empty($package_id)) {
        
        $sql = "INSERT INTO members (fullname, email, phone, package_id, status) VALUES ('$fullname', '$email', '$phone', '$package_id', 'pending')";

        if ($conn->query($sql) === TRUE) {
            
            header("Location: join.php?status=success");
            exit();
        } else {
            $msg_error = "Error: " . $conn->error;
        }
    } else {
        $msg_error = "Please fill all required fields!";
    }
}
?>

<?php require 'includes/header.php'; ?>

<style>
    body {
        background-color: #0a0a0a;
    }
    .join-card {
        background: #151515;
        border: 1px solid #333;
        box-shadow: 0 0 20px rgba(229, 9, 20, 0.1); 
    }
    .form-control, .form-select {
        background-color: #000 !important;
        border: 1px solid #333 !important;
        color: #fff !important;
        border-radius: 0;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color) !important; 
        box-shadow: none;
    }
    .form-label {
        color: #bbb;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }
    .card-header-custom {
        border-bottom: 1px solid #333;
        padding-bottom: 20px;
    }
</style>

<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card join-card mt-4 mb-5">
                <div class="card-body p-5">
                    
                    <div class="text-center card-header-custom mb-4">
                        <h2 class="mb-1 text-danger fw-bold" style="font-family: 'Oswald', sans-serif;">JOIN POWERFIT GYM</h2>
                        <p class="text-secondary small text-uppercase">Start your transformation today</p>
                    </div>

                    <?php 
                    if(isset($_GET['status']) && $_GET['status'] == 'success') {
                        echo "<div class='alert alert-success border-0 bg-success text-white text-center'>
                                <h4><i class='fas fa-check-circle'></i> Registration Successful!</h4>
                                <p class='mb-0'>Thank you for joining. Your membership is pending approval.</p>
                              </div>";
                    }
                    if(isset($msg_error)) {
                        echo "<div class='alert alert-danger border-0 bg-danger text-white'>$msg_error</div>";
                    }
                    ?>

                    <form method="POST" action="">
                        
                        <div class="mb-4">
                            <label class="form-label text-uppercase">Full Name</label>
                            <input type="text" name="fullname" class="form-control form-control-lg" placeholder="Enter your full name" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-uppercase">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="name@example.com" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-uppercase">Phone Number</label>
                                <input type="text" name="phone" class="form-control form-control-lg" placeholder="07XXXXXXXX" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-uppercase">Select Membership Package</label>
                            <select name="package_id" class="form-select form-select-lg" required>
                                <option value="" class="text-muted">-- Choose a Plan --</option>
                                <?php
                                $package_id_from_url = isset($_GET['package']) ? $_GET['package'] : '';
                                
                                $sql = "SELECT * FROM packages";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        $selected = ($row['id'] == $package_id_from_url) ? 'selected' : '';
                                        echo "<option value='{$row['id']}' $selected>
                                                {$row['package_name']} - Rs. " . number_format($row['price']) . "
                                              </option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" name="register" class="btn btn-primary-custom btn-lg">SUBMIT REGISTRATION</button>
                        </div>

                    </form>

                </div>
                <div class="card-footer text-center py-3" style="border-top: 1px solid #333; background: #111;">
                    <small class="text-muted">By clicking submit, you agree to our Terms & Conditions.</small>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href.split("?")[0]);
    }
</script>

<?php require 'includes/footer.php'; ?>