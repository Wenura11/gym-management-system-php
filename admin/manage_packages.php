<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$msg = "";

// add packagge
if (isset($_POST['add_package'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $features = $_POST['features'];

    if(!empty($name) && !empty($price)) {
        $sql = "INSERT INTO packages (package_name, price, duration, features) VALUES ('$name', '$price', '$duration', '$features')";
        if ($conn->query($sql) === TRUE) {
            $msg = "<div class='alert alert-success alert-dismissible fade show'>Package Added Successfully! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}

// update package
if (isset($_POST['update_package'])) {
    $id = $_POST['edit_id']; // hidden id gnnaw
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $features = $_POST['features'];

    $sql = "UPDATE packages SET package_name='$name', price='$price', duration='$duration', features='$features' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-warning alert-dismissible fade show'>Package Updated Successfully! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error Updating: " . $conn->error . "</div>";
    }
}

// delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM packages WHERE id=$id");
    header("Location: manage_packages.php");
    exit();
}
?>

<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        
        <h2 class="mb-4 text-dark border-bottom pb-2">Manage Membership Packages</h2>
        <?php echo $msg; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Package</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price (LKR)</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Duration</label>
                                <input type="text" name="duration" class="form-control" placeholder="Ex: 1 Month" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Features</label>
                                <textarea name="features" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" name="add_package" class="btn btn-primary w-100">Add Package</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Package List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Duration</th>
                                        <th>Features</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = $conn->query("SELECT * FROM packages ORDER BY id DESC");
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td><?php echo $row['package_name']; ?></td>
                                                <td>Rs. <?php echo $row['price']; ?></td>
                                                <td><span class="badge bg-info text-dark"><?php echo $row['duration']; ?></span></td>
                                                <td><?php echo $row['features']; ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-warning btn-sm editbtn" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo $row['package_name']; ?>"
                                                        data-price="<?php echo $row['price']; ?>"
                                                        data-duration="<?php echo $row['duration']; ?>"
                                                        data-features="<?php echo $row['features']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <a href="manage_packages.php?delete=<?php echo $row['id']; ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Are you sure?')">
                                                       <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center'>No Data Found</td></tr>";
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
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-dark"><i class="fas fa-edit"></i> Edit Package</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="">
          <div class="modal-body">
              <input type="hidden" name="edit_id" id="edit_id">

              <div class="mb-3">
                  <label>Package Name</label>
                  <input type="text" name="name" id="edit_name" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Price</label>
                  <input type="number" name="price" id="edit_price" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Duration</label>
                  <input type="text" name="duration" id="edit_duration" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Features</label>
                  <textarea name="features" id="edit_features" class="form-control" rows="3"></textarea>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="update_package" class="btn btn-primary">Save Changes</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    // Edit Button . modal ekata data denawa
    var editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        
        var button = event.relatedTarget;
        
        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');
        var price = button.getAttribute('data-price');
        var duration = button.getAttribute('data-duration');
        var features = button.getAttribute('data-features');
        
        // Update karnw
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_duration').value = duration;
        document.getElementById('edit_features').value = features;
    });
</script>

<?php require 'includes/footer.php'; ?>