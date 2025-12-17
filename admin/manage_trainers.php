<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$target_dir = "../uploads/";

// --- 1. ADD TRAINER LOGIC ---
if (isset($_POST['add_trainer'])) {
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    
    // Image Upload
    $image_name = time() . "_" . basename($_FILES["image"]["name"]); 
    $target_file = $target_dir . $image_name;
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO trainers (name, specialty, image) VALUES ('$name', '$specialty', '$image_name')";
            if ($conn->query($sql) === TRUE) {
                $msg = "<div class='alert alert-success alert-dismissible fade show'>Trainer Added! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
            } else {
                $msg = "<div class='alert alert-danger'>DB Error: " . $conn->error . "</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger'>Error uploading file.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>File is not an image.</div>";
    }
}

// --- 2. UPDATE TRAINER LOGIC (NEW) ---
if (isset($_POST['update_trainer'])) {
    $id = $_POST['edit_id'];
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $old_image = $_POST['old_image']; // පරණ ෆොටෝ එකේ නම

    // අලුත් ෆොටෝ එකක් තෝරලා තියෙනවද බලනවා
    if (!empty($_FILES['image']['name'])) {
        // ඔව්, අලුත් එකක් තියෙනවා
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // 1. පරණ ෆොටෝ එක මකනවා (Server එකෙන්)
            if (file_exists($target_dir . $old_image)) {
                unlink($target_dir . $old_image);
            }

            // 2. අලුත් ෆොටෝ එකත් එක්ක Update කරනවා
            $sql = "UPDATE trainers SET name='$name', specialty='$specialty', image='$image_name' WHERE id=$id";
        } else {
            $msg = "<div class='alert alert-danger'>Error uploading new image.</div>";
        }
    } else {
        // නෑ, පින්තූරේ මාරු කරන්න ඕනේ නෑ. නමයි විස්තරෙයි විතරයි.
        $sql = "UPDATE trainers SET name='$name', specialty='$specialty' WHERE id=$id";
    }

    if (isset($sql) && $conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-warning alert-dismissible fade show'>Trainer Updated! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error Updating: " . $conn->error . "</div>";
    }
}

// --- 3. DELETE TRAINER LOGIC ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "SELECT image FROM trainers WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    if ($row) {
        $image_path = "../uploads/" . $row['image'];
        if (file_exists($image_path)) {
            unlink($image_path); 
        }
        $conn->query("DELETE FROM trainers WHERE id=$id");
        header("Location: manage_trainers.php");
        exit();
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 text-dark border-bottom pb-2">Manage Trainers</h2>
        <?php echo $msg; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add Trainer</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Specialty</label>
                                <input type="text" name="specialty" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <button type="submit" name="add_trainer" class="btn btn-primary w-100">Add Trainer</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Trainer List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Details</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = $conn->query("SELECT * FROM trainers ORDER BY id DESC");
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td>
                                                    <img src="../uploads/<?php echo $row['image']; ?>" width="60" height="60" class="rounded-circle border">
                                                </td>
                                                <td><?php echo $row['name']; ?></td>
                                                <td>
                                                <?php echo $row['specialty']; ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-warning btn-sm editbtn"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editTrainerModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo $row['name']; ?>"
                                                        data-specialty="<?php echo $row['specialty']; ?>"
                                                        data-image="<?php echo $row['image']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <a href="manage_trainers.php?delete=<?php echo $row['id']; ?>" 
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Are you sure?')">
                                                       <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>No trainers found.</td></tr>";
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

<div class="modal fade" id="editTrainerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-dark">Edit Trainer Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="" enctype="multipart/form-data">
          <div class="modal-body">
              <input type="hidden" name="edit_id" id="edit_id">
              <input type="hidden" name="old_image" id="old_image">

              <div class="text-center mb-3">
                  <label class="d-block mb-1">Current Image</label>
                  <img src="" id="preview_image" width="100" height="100" class="rounded-circle border">
              </div>

              <div class="mb-3">
                  <label>Name</label>
                  <input type="text" name="name" id="edit_name" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Specialty</label>
                  <input type="text" name="specialty" id="edit_specialty" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Change Image (Optional)</label>
                  <input type="file" name="image" class="form-control">
                  <small class="text-muted">Leave empty to keep current image.</small>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" name="update_trainer" class="btn btn-primary">Save Changes</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    var editModal = document.getElementById('editTrainerModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');
        var specialty = button.getAttribute('data-specialty');
        var image = button.getAttribute('data-image');
        
        // Form ekt data danwa
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_specialty').value = specialty;
        document.getElementById('old_image').value = image;
        
        // old pic eka display
        document.getElementById('preview_image').src = "../uploads/" + image;
    });
</script>

<?php require 'includes/footer.php'; ?>