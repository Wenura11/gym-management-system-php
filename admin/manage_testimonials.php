<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$target_dir = "../uploads/testimonials/";

// Folder eka nethnm hdnwa (upload/testimonials)
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// add review
if (isset($_POST['add_review'])) {
    $name = $_POST['name'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];
    
    // Image Upload (Optional)
    $image_name = "default.png"; // Default image
    if (!empty($_FILES["image"]["name"])) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name);
    }

    $sql = "INSERT INTO testimonials (name, review, rating, image) VALUES ('$name', '$review', '$rating', '$image_name')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-success'>Review Added!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

// delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id=$id");
    header("Location: manage_testimonials.php");
    exit();
}
?>

<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 text-dark border-bottom pb-2">Manage Testimonials</h2>
        <?php echo $msg; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">Add Review</div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Member Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Review / Feedback</label>
                                <textarea name="review" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Rating (1-5)</label>
                                <select name="rating" class="form-select">
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Member Photo (Optional)</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <button type="submit" name="add_review" class="btn btn-primary w-100">Add Review</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Existing Reviews</div>
                    <div class="card-body">
                        <?php
                        $result = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<div class='border-bottom pb-2 mb-2 d-flex justify-content-between align-items-center'>
                                        <div class='d-flex align-items-center'>
                                            <img src='../uploads/testimonials/{$row['image']}' width='50' height='50' class='rounded-circle me-3 border'>
                                            <div>
                                                <strong>{$row['name']}</strong> <span class='text-warning small'>(".str_repeat('★', $row['rating']).")</span>
                                                <p class='small text-muted mb-0'>{$row['review']}</p>
                                            </div>
                                        </div>
                                        <a href='manage_testimonials.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete?\")'>x</a>
                                      </div>";
                            }
                        } else {
                            echo "No reviews yet.";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>