<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$target_dir = "../uploads/gallery/";

// Gallery eka hadann (uploads/gallery)
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

if (isset($_POST['upload_image'])) {
    $category = $_POST['category'];
    $image_name = time() . "_" . basename($_FILES["image"]["name"]); 
    $target_file = $target_dir . $image_name;
    
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO gallery (image, category) VALUES ('$image_name', '$category')";
            if ($conn->query($sql) === TRUE) {
                $msg = "<div class='alert alert-success'>Image Uploaded Successfully!</div>";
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

// delete img
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "SELECT image FROM gallery WHERE id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    if ($row) {
        $image_path = "../uploads/gallery/" . $row['image'];
        if (file_exists($image_path)) unlink($image_path);
        
        $conn->query("DELETE FROM gallery WHERE id=$id");
        header("Location: manage_gallery.php");
        exit();
    }
}
?>

<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 text-dark border-bottom pb-2">Manage Gallery</h2>
        <?php echo $msg; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">Upload Image</div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label>Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="Interior">Gym Interior</option>
                                    <option value="Equipment">Equipment</option>
                                    <option value="Training">Training Sessions</option>
                                    <option value="Events">Events</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Select Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <button type="submit" name="upload_image" class="btn btn-primary w-100">Upload</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Gallery Images</div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            $result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<div class='col-md-3 mb-3 text-center'>
                                            <div class='border p-2 rounded'>
                                                <img src='../uploads/gallery/{$row['image']}' class='img-fluid rounded mb-2' style='height:100px; object-fit:cover;'>
                                                <p class='small fw-bold mb-1'>{$row['category']}</p>
                                                <a href='manage_gallery.php?delete={$row['id']}' class='btn btn-danger btn-sm py-0' onclick='return confirm(\"Delete?\")'>x</a>
                                            </div>
                                          </div>";
                                }
                            } else {
                                echo "<p class='text-center'>No images uploaded.</p>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>