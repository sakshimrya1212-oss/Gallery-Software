<?php
include('scripts/settings.php');
validate();
page_struct();
echo page_sidebar($links);

if (isset($_POST['add_tag'])) {
    $newTagName = mysqli_real_escape_string($con, $_POST['new_tag_name']);
    if (!empty($newTagName)) {
        // Check if exists
        $check = mysqli_query($con, "SELECT sno FROM tags WHERE Tags = '$newTagName'");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($con, "INSERT INTO tags (Tags) VALUES ('$newTagName')");
            echo '<script>
            if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );
            }
            swal("Added!", "New Tag Added Successfully", "success");</script>';
        } else {
            echo '<script>swal("Error!", "Tag Already Exists", "error");</script>';
        }
    }
}

if (isset($_POST['update_tag'])) {
    $id = $_POST['edit_id'];
    $name = mysqli_real_escape_string($con, $_POST['edit_name']);
    mysqli_query($con, "UPDATE tags SET Tags='$name' WHERE sno='$id'");
    echo '<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
    swal("Updated!", "Tag Name Updated", "success");</script>';
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    // Optional: Check if used? For now, simple delete.
    mysqli_query($con, "DELETE FROM tags WHERE sno='$id'");
    echo '<script>
    window.location.href = "edit_tag.php?deletion=success";
    </script>';
}
if (isset($_GET['deletion'])) {
    echo '<script>swal("Deleted!", "Tag Deleted Successfully", "success");</script>';
}
?>

<div style="background-color: #ccc; min-height: 100vh;">
    <?php page_header(); ?>
    <div class="formdiv">
        <h3 class="text-center mb-4">Manage Tags</h3>
        
        <!-- Add Tag Section -->
        <div class="card p-3 mb-4">
            <h5>Add New Tag</h5>
            <form method="POST" class="d-flex gap-2">
                <input type="text" name="new_tag_name" class="form-control" placeholder="Enter new tag name" required>
                <button type="submit" name="add_tag" class="btn btn-primary" style="background-color: #FF0080; border:none;">Add Tag</button>
            </form>
        </div>

        <!-- Tag List -->
        <div class="card p-3">
            <h5>Existing Tags</h5>
            <table class="table table-bordered table-striped">
                <thead style="background-color: #7928CA; color: white;">
                    <tr>
                        <th>ID</th>
                        <th>Tag Name</th>
                        <th class="text-center">Start Edit</th>
                        <th class="text-center">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($con, "SELECT * FROM tags ORDER BY Tags ASC");
                    while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr>
                        <form method="POST">
                            <td><?php echo $row['sno']; ?>
                                <input type="hidden" name="edit_id" value="<?php echo $row['sno']; ?>">
                            </td>
                            <td>
                                <input type="text" name="edit_name" class="form-control" value="<?php echo $row['Tags']; ?>" required>
                            </td>
                            <td class="text-center">
                                <button type="submit" name="update_tag" class="btn btn-warning btn-sm">Update</button>
                            </td>
                            <td class="text-center">
                                <a href="edit_tag.php?del=<?php echo $row['sno']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this tag?');">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php page_footer(); ?>
</div>
