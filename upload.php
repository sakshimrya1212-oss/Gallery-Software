<?php
include('scripts/settings.php');
validate();
page_struct();
 echo page_sidebar($links);
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<?php
$uploadDir = 'upload-images/';

// Create the directory if it does not exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (isset($_POST['submit'])) {
    $errors = [];
    $successCount = 0;
    $fileCount = isset($_FILES['images']['name']) ? count($_FILES['images']['name']) : 0;
    $allowedTypes = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/heic',
        'image/tif',
        'video/mp4',                    // MP4
        'video/x-ms-wmv',               // WMV
        'video/x-flv',                  // FLV
        'video/avi',                    // AVI
        'video/mpeg',                   // MPEG
        'video/ogg',                    // OGG
        'video/webm',
        'application/pdf',              // PDF
        'application/msword',           // DOC
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // DOCX
        'application/vnd.ms-excel',      // XLS
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',  // XLSX
        'application/vnd.ms-powerpoint', // PPT
        'application/vnd.openxmlformats-officedocument.presentationml.presentation', // PPTX
    ];

    // Proceed only if there are no validation errors
    if (empty($_POST['edit_sno'])) {
        // Insert new data
        $img_title = test_input($_POST['title']);
        $img_type = test_input($_POST['type']);
        $img_department = test_input($_POST['department']);
        $upload_date = test_input($_POST['upload_date']);

        $query = "INSERT INTO upload (img_title, img_type, img_department, upload_date, img_status, `timestamp`)
                  VALUES ('$img_title', '$img_type', '$img_department', '$upload_date', '0',NOW())";
        $result = mysqli_query($con, $query);

        if ($result) {
            $id = mysqli_insert_id($con);

            // Loop through and validate/upload the files
            for ($i = 0; $i < $fileCount; $i++) {
                $fileName = basename($_FILES['images']['name'][$i]);
                $fileTmpName = $_FILES['images']['tmp_name'][$i];
                $fileType = $_FILES['images']['type'][$i];
                $fileError = $_FILES['images']['error'][$i];

                // Validate file type
                if (!in_array($fileType, $allowedTypes)) {
                    $errors[] = "$fileName is not a valid image file.";
                    continue;  // Skip this file
                }

                // Check for upload errors
                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors[] = "Error uploading $fileName. Error code: $fileError.";
                    continue;  // Skip this file
                }

                // Proceed to upload the valid file
                $uploadFilePath = $uploadDir . $fileName;
                if (move_uploaded_file($fileTmpName, $uploadFilePath)) {
                    // Insert file information into the database
                    $sql = "INSERT INTO images (img_id, file_name, file_path, img_status)
                            VALUES ('$id', '$fileName', '$uploadFilePath', 0)";
                    if (!$con->query($sql)) {
                        $errors[] = "Error inserting file information for $fileName: " . $con->error;
                    } else {
                        $successCount++; // Track successful uploads
                    }
                } else {
                    $errors[] = "Failed to upload $fileName.";
                }
            }

            // Handle tags
            for ($i = 1; $i <= $_POST['add_rows_id1']; $i++) {
                // Check if tags are selected for this row
                if (isset($_POST['tag_' . $i]) && is_array($_POST['tag_' . $i])) {
                    // Loop through each selected tag
                    foreach ($_POST['tag_' . $i] as $tag) {
                        if (!empty($tag)) {
                            $tag_escaped = mysqli_real_escape_string($con, $tag);
                            $sql = 'INSERT INTO upload_trans (upload_id, tag) VALUES ("' . $id . '", "' . $tag_escaped . '")';
                            mysqli_query($con, $sql);

                            if (mysqli_error($con)) {
                                $errors[] = 'Error inserting tag: ' . mysqli_error($con);
                            }
                        }
                    }
                }
            }

            // Display success message if there are no errors
            if ($successCount > 0) {
                echo '<script>swal("Submitted!", "Data Submitted Successfully", "success");</script>';

                // Reset the form fields
                $_POST = array();
            } else {
                echo '<script>swal("Oops", "No files were successfully uploaded!", "error");</script>';
            }

            // Display errors, if any
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo '<h3 style="margin-left:100px; color:red; background-color:yellow;">' . $error . '</h3> <br>';
                }
            }
        }
    } else {
        // Edit existing data
        $sql = 'UPDATE upload SET
                img_title="' . $_POST['title'] . '",
                img_type ="' . $_POST['type'] . '",
                img_department="' . $_POST['department'] . '",
                upload_date="' . $_POST['upload_date'] . '"
                WHERE sno=' . $_POST['edit_sno'];
        mysqli_query($con, $sql);

        if (mysqli_error($con)) {
            $errors[] = '<h6 class="alert alert-danger">Error: ' . mysqli_error($con) . ' >> ' . $sql . '</h6>';
        } else {
            // Remove old images
            $sql = "DELETE FROM images WHERE img_id='" . $_POST['edit_sno'] . "'";
            mysqli_query($con, $sql);

            // Upload new files
            for ($i = 0; $i < $fileCount; $i++) {
                $fileName = basename($_FILES['images']['name'][$i]);
                $fileTmpName = $_FILES['images']['tmp_name'][$i];
                $fileType = $_FILES['images']['type'][$i];
                $fileError = $_FILES['images']['error'][$i];

                // Validate file type
                if (!in_array($fileType, $allowedTypes)) {
                    $errors[] = "$fileName is not a valid image file.";
                    continue;  // Skip this file
                }

                // Check for upload errors
                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors[] = "Error uploading $fileName. Error code: $fileError.";
                    continue;  // Skip this file
                }

                // Proceed to upload the valid file
                $uploadFilePath = $uploadDir . $fileName;
                if (move_uploaded_file($fileTmpName, $uploadFilePath)) {
                    // Insert file information into the database
                    $sql = "INSERT INTO images (img_id, file_name, file_path, img_status)
                            VALUES ('" . $_POST['edit_sno'] . "', '$fileName', '$uploadFilePath', 0)";
                    if (!$con->query($sql)) {
                        $errors[] = "Error inserting file information for $fileName: " . $con->error;
                    } else {
                        $successCount++; // Track successful uploads
                    }
                } else {
                    $errors[] = "Failed to upload $fileName.";
                }
            }

            // Update tags
            $sql = "DELETE FROM upload_trans WHERE upload_id='" . $_POST['edit_sno'] . "'";
            mysqli_query($con, $sql);

            for ($i = 1; $i <= $_POST['add_rows_id1']; $i++) {
                // Check if tags are selected for this row
                if (isset($_POST['tag_' . $i]) && is_array($_POST['tag_' . $i])) {
                    // Loop through each selected tag
                    foreach ($_POST['tag_' . $i] as $tag) {
                        if (!empty($tag)) {
                            $tag_escaped = mysqli_real_escape_string($con, $tag);
                            $sql = 'INSERT INTO upload_trans (upload_id, tag) VALUES
                                    ("' . $_POST['edit_sno'] . '", "' . $tag_escaped . '")';
                            mysqli_query($con, $sql);

                            if (mysqli_error($con)) {
                                $errors[] = 'Error: ' . mysqli_error($con) . ' >> ' . $sql;
                            }
                        }
                    }
                }
            }

            // Display success message if there are no errors
            if ($successCount > 0) {
                echo '<script>swal("Updated!", "Data Updated Successfully", "success");</script>';

                // Reset the form fields
                $_POST = array();
            } else {
                echo '<script>swal("Oops", "No files were successfully uploaded!", "error");</script>';
            }

            // Display errors, if any
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo '<h3 style="margin-left:100px; color:red; background-color:yellow;">' . $error . '</h3> <br>';
                }
            }
        }
    }
} else {
    // Reset form
    $_POST['add_rows_id1']=1;
    $_POST['title']="";
    $_POST['type']="";
    $_POST['department']="";
    $_POST['tag']="";
    $_POST['image']="";
    $_POST['upload_date']="";
    $_POST['edit_sno']="";
    $_POST['add_rows_id_exist']="";


}




if (isset($_GET['id'])) {
    // Fetch the main upload data
    $sql = 'SELECT * FROM upload WHERE sno=' . $_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($con, $sql));
    $_POST['title'] = $data['img_title'];
    $_POST['type'] = $data['img_type'];
    $_POST['department'] = $data['img_department'];
    $_POST['upload_date'] = $data['upload_date'];
    $_POST['edit_sno'] = $data['sno'];

    // Fetch the related upload_trans data
    $sql = 'SELECT * FROM upload_trans WHERE upload_id=' . $_GET['id'];
    $res = mysqli_query($con, $sql);

    // Collect all tags in an array for the first row
    $tags_array = [];
    while ($dat_trans = mysqli_fetch_assoc($res)) {
        $tags_array[] = $dat_trans['tag'];
    }
    
    // Set the number of rows to 1 (since we're using multi-select)
    $_POST['add_rows_id1'] = 1;
    $_POST['add_rows_id_exist'] = 1;
    
    // Store all tags in the first row
    $_POST['tag_1'] = $tags_array;
}


if(isset($_GET['del'])){
  $sql = "UPDATE upload set img_status='1' where upload.sno =".$_GET['del'];
  $data = mysqli_query($con,$sql);
  $sql = "UPDATE images set img_status='1' where img_id =".$_GET['del'];
  $data = mysqli_query($con,$sql);

  $msg.= '<script>swal("Deleted!", "Image Has been Deleted!", "error")</script>';
}
?>
<div style="background-color: #ccc;">
	<?php page_header(); ?>
	<div class="formdiv">
		<div class="card-header">
			<?php echo $msg; ?>
		</div>
		<form class="" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" enctype="multipart/form-data">
			<div class="row">
				<div class="col-md-3" style="margin-bottom: 50px;">
					<label for="title" class="form-label">Image Title</label>
					<input type="text" class="form-control form-select-sm" name="title" id="title"
						value="<?php echo $_POST['title']; ?>" required>
				</div>
				<div class="col-md-3">
					<label for="department" class="form-label">Album</label>
                    <select name="department" class="js-example-tags form-control">
                    <?php 
                       $query = "SELECT img_department FROM upload group by img_department";
                       $result=mysqli_query($con,$query);
                       while($row=mysqli_fetch_assoc($result)){
                        echo '<option value="'.$row['img_department'].'">'.$row['img_department'].'</option>';
                       }
                    ?>              
                </select>
					
				</div>
				<div class="col-md-3">
    <label for="type" class="form-label">File Type</label>
    <div class="custom-dropdown" id="fileType">
        <div class="custom-select" id="selected-option">
            <span style="font-size:14px;">Select File Type</span>
            <i class="arrow"></i>
        </div>
        <div class="dropdown-options" id="dropdown-options">
            <div class="dropdown-item" data-value="image">
                <img src="images/photo.png" alt="image-icon" class="icon">
                <span>image</span>
            </div>
            <div class="dropdown-item" data-value="video">
                <img src="images/video.png" alt="image-icon" class="icon">
                <span>video</span>
            </div>
            <div class="dropdown-item" data-value="pdf">
                <img src="images/pdf.png" alt="pdf-icon" class="icon">
                <span>pdf</span>
            </div>
            <div class="dropdown-item" data-value="doc">
                <img src="images/doc.png" alt="doc-icon" class="icon">
                <span>doc</span>
            </div>
            <div class="dropdown-item" data-value="ppt">
                <img src="images/ppt.png" alt="ppt-icon" class="icon">
                <span>ppt</span>
            </div>
            <div class="dropdown-item" data-value="excel">
                <img src="images/xls.png" alt="excel-icon" class="icon">
                <span>excel</span>
            </div>
        </div>
        <input type="hidden" name="type" id="file_type"  required>
    </div>
</div>


				<div class="col-md-3">
    			<label for="upload_date" class="form-label">Event Date</label>
    			<input type="date" class="form-control form-select-sm" name="upload_date" id="upload_date"
    			    value="<?php echo date('Y-m-d'); ?>"
    			    max="<?php echo date('Y-m-d'); ?>" required>
    			</div>
                </div>
                <?php
    for($i=1;$i<=$_POST['add_rows_id1'];$i++){
?>
<div class="row" id="row_<?php echo $i;?>" style="margin:-45px 0px !important;">
    <!-- Tag Section -->
    <div class="col-md-4" style="margin-top:20px;">
    <div class="form-group">
        <?php echo $i;?>.<label for="tag" class="form-label">Tag</label>
        <select class="js-example-tags form-control form-select-sm" name="tag_<?php echo $i;?>[]" id="tag_<?php echo $i;?>" multiple="multiple" required>
            <?php
                // Fetch options from the tags table
                $query = "SELECT * FROM tags ORDER BY Tags ASC";
                $result = mysqli_query($con, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Check if this tag is in the selected tags array
                        $selected = '';
                        if (isset($_POST['tag_'.$i]) && is_array($_POST['tag_'.$i]) && in_array($row['Tags'], $_POST['tag_'.$i])) {
                            $selected = 'selected';
                        }
                        echo "<option value='" . htmlspecialchars($row['Tags']) . "' $selected>" . htmlspecialchars($row['Tags']) . "</option>";
                    }
                }
            ?>

        </select>

        <!-- Hidden input field for manual entry -->
        <input type="text" class="form-control form-select-sm" name="other_tag_<?php echo $i;?>" id="other_tag_<?php echo $i;?>" style="display:none; margin-top:10px;" placeholder="Enter your own tag" onblur="addNewOption(this, <?php echo $i;?>)">
    </div>
</div>



    <!-- Upload Image Section -->
    <div class="col-md-6" style="margin-top: 20px;">
        <label for="file" class="form-label">Upload Images</label>
        <input type="file" class="form-control form-select-sm" name="images[]" id="input_file" multiple required>
        <a href="#" style="zindex: 999px;" id="viewImageLink" class="btn btn-link mt-2">Image Preview</a>
        <div id="imagePreview" class="mt-3"></div>
    </div>
</div>
<?php } ?>
<input type="hidden" name="add_rows_id1" id="add_rows_id1" value="<?php echo $_POST['add_rows_id1']; ?>">
<input type="hidden" name="add_rows_id_exist" id="add_rows_id_exist" value="<?php echo $_POST['add_rows_id_exist']; ?>">
<div class="row" id="test1"></div>


			<div class="col-12">
			<button style="background: #FF0080;color:white;margin-top:27px" class="btn btn-primary" type="submit" name="submit" >Submit</button>
				<input type="hidden" name="edit_sno" id="edit_sno" value="<?php echo $_POST['edit_sno']; ?>">
			</div>

		</form>
	</div>

	<div class="output">
    <h4 class="center-btn">Gallery</h4>
    <div class="container_display">
        <?php
        // Pagination logic
        $limit = 10; // Number of entries to show per page
        if (isset($_GET["page"])) {
            $page = $_GET["page"];
        } else {
            $page = 1;
        }
        $start_from = ($page - 1) * $limit;

        // Get the total number of records for pagination
        $sql_count = "SELECT COUNT(DISTINCT upload.sno) as total FROM upload
                      LEFT JOIN upload_trans ON upload.sno = upload_trans.upload_id
                      WHERE upload.img_status = 0";
        $result_count = mysqli_query($con, $sql_count);
        $row_count = mysqli_fetch_assoc($result_count);
        $total_records = $row_count['total'];

        // Calculate total pages
        $total_pages = ceil($total_records / $limit);

        // SQL query to fetch data for the current page
        $sql = "SELECT upload.*,
        GROUP_CONCAT(DISTINCT upload_trans.tag SEPARATOR ', ') AS tags
 FROM upload
 LEFT JOIN upload_trans ON upload.sno = upload_trans.upload_id
 WHERE upload.img_status = 0
 GROUP BY upload.sno
 ORDER BY upload.timestamp DESC
 LIMIT $start_from, $limit";

        $result = mysqli_query($con, $sql);
        $i = $start_from + 1; // Adjust serial number to reflect the current page
        ?>

   <table>
            <tr class="text-center" style="background-color: #7928CA;color:white;">
                <th>Sr.No</th>
                <th>Image Title</th>
                <th>Image Tag</th>
                <th>Photo Type</th>
                <th>Albums</th>
                <th>Images</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

            <?php
            while ($row = mysqli_fetch_array($result)) {

            ?>

            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['img_title']; ?></td>
                <td><?php echo $row['tags']; ?></td>
                <td><?php echo $row['img_type']; ?></td>
                <td><?php echo $row['img_department']; ?></td>
                <?php 
                $query="SELECT COUNT(*) AS total_count FROM images where img_id='".$row['sno']."' and img_status=0";
                //echo $query;
                $result_count = mysqli_query($con,$query);
                $count_row=mysqli_fetch_assoc($result_count);
                 ?>  
                <td><?php echo '<a href="view_files.php?view=' . $row['sno']. '" class="btn btn-link">View File&nbsp; ('.$count_row['total_count'].')</a>';?></td>
                <td class="text-center"><a href="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $row['sno']; ?>" alt="Edit"
                        data-toggle="tooltip" title="Edit"><span class="far fa-edit" aria-hidden="true"></span></a></td>
                <td class="text-center"><a href="<?php echo $_SERVER['PHP_SELF'] . '?del=' . $row['sno']; ?>"
                        onclick="return confirm('Are you sure?');" style="color:#f00" alt="Delete"><span
                            class="far fa-trash-alt" aria-hidden="true" data-toggle="tooltip"
                            title="Delete"></span></a></td>
            </tr>

            <?php } ?>
        </table>

        <!-- Pagination Links -->
        <div class="pagination">
        <p style="margin:10px 50px;">Total Records: <?php echo $total_records; ?> | Current Page: <?php echo $page; ?> of <?php echo $total_pages; ?></p>
            <!-- Previous Button -->
            <?php if ($page > 1) { ?>
                <a href="?page=<?php echo ($page - 1); ?>" class="btn btn-link">Previous</a>
            <?php } else { ?>
                <span class="btn btn-link disabled">Previous</span>
            <?php } ?>

            <!-- Page Numbers -->
            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == $page) {
                    echo "<span class='btn btn-link active'>$i</span> "; // Highlight current page
                } else {
                    echo "<a href='?page=$i' class='btn btn-link'>$i</a> ";
                }
            }
            ?>

            <!-- Next Button -->
            <?php if ($page < $total_pages) { ?>
                <a href="?page=<?php echo ($page + 1); ?>" class="btn btn-link">Next</a>
            <?php } else { ?>
                <span class="btn btn-link disabled">Next</span>
            <?php } ?>
        </div>
    </div>
</div>


	<?php
page_footer();
?>


<script>
document.getElementById('viewImageLink').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent the link from navigating away

    const fileInput = document.getElementById('input_file');
    const imagePreview = document.getElementById('imagePreview');

    // Toggle the visibility of the image preview
    if (imagePreview.style.display === 'none' || imagePreview.style.display === '') {
        // Show the preview
        imagePreview.style.display = 'block';
        imagePreview.innerHTML = ''; // Clear previous content if any

        // Check if any files are selected
        if (fileInput.files.length > 0) {
            // Loop through each selected file
            for (let i = 0; i < fileInput.files.length; i++) {
                const file = fileInput.files[i];

                // Ensure that it's an image file
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();

                    // Once the file is read, display it
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.maxWidth = '100px';  // Set a fixed width for the preview
                        img.style.marginRight = '10px'; // Add some spacing between images
                        img.classList.add('img-thumbnail'); // Optional: Bootstrap's thumbnail class for better styling

                        // Append the image to the preview container
                        imagePreview.appendChild(img);
                    }

                    // Read the image file as a data URL
                    reader.readAsDataURL(file);
                }
            }
        } else {
            alert('Please select images to preview.');
        }

        // Change the link text to "Close Image"
        this.textContent = 'Close Image';
    } else {
        // Hide the preview
        imagePreview.style.display = 'none';
        imagePreview.innerHTML = ''; // Clear the content

        // Change the link text back to "View Image"
        this.textContent = 'View Image';
    }
});
</script>

<script>
document.getElementById('selected-option').addEventListener('click', function() {
    const dropdown = document.getElementById('dropdown-options');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', function() {
        const value_dropdown = this.getAttribute('data-value');
        const text = this.querySelector('span').innerText;
        document.getElementById('selected-option').querySelector('span').innerText = text;
        document.getElementById('file_type').value = value_dropdown;
        document.getElementById('dropdown-options').style.display = 'none';
    });
});
</script>

<script>
// Show the input field when 'Other' is selected
function toggleOtherTagInput(selectElement, index) {
    var otherInput = document.getElementById('other_tag_' + index);

    if (selectElement.value === 'other') {
        otherInput.style.display = 'block';
        otherInput.focus(); // Focus on input when visible
    } else {
        otherInput.style.display = 'none';
    }
}

// Add the input value as a new option in the select dropdown
function addNewOption(inputElement, index) {
    var inputValue = inputElement.value.trim();
    var selectElement = document.getElementById('tag_' + index);

    if (inputValue !== "") {
        // Create a new option
        var newOption = document.createElement("option");
        newOption.value = inputValue; // Set the input value as the option's value
        newOption.text = inputValue;  // Set the input value as the option's display text
        newOption.selected = true;    // Mark it as selected

        // Insert the new option before the "Other" option
        var otherOption = selectElement.querySelector("option[value='other']");
        selectElement.insertBefore(newOption, otherOption);

        // Reset and hide the input field
        inputElement.value = '';
        inputElement.style.display = 'none';
    }
}
</script>
<script>
    const allowedExtensions = {
        'image': ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'webp', 'svg', 'ico', 'heic'],
        'pdf': ['pdf'],
        'doc': ['doc', 'docx'],
        'xlsx': ['xls', 'xlsx']
    };

    // Get references to form elements
    const fileInput = document.getElementById('input_file');
    const fileTypeSelect = document.getElementById('file_type');
    const errorMessage = document.getElementById('errorMessage');
    // console.log('fileTypeSelect)';
    // Listen for changes in the file type dropdown
    fileTypeSelect.addEventListener('change', function() {
        const fileType = fileTypeSelect.value;

        // Set the accept attribute based on the selected file type
        if (fileType === 'image') {
            fileInput.setAttribute('accept', 'image/*'); // Accept all image types
        } else if (fileType === 'pdf') {
            fileInput.setAttribute('accept', 'application/pdf');
        } else if (fileType === 'doc') {
            fileInput.setAttribute('accept', '.doc, .docx');
        } else if (fileType === 'excel') {
            fileInput.setAttribute('accept', '.xls, .xlsx');
        } else {
            fileInput.removeAttribute('accept'); // Remove accept attribute if no valid type is selected
        }

        // Reset file input when file type changes
        fileInput.value = ''; // Clear the file input to prevent invalid file selections
        errorMessage.textContent = ''; // Clear any previous error message
    });

    // Listen for changes in the file input field
    fileInput.addEventListener('change', function() {
        const fileType = fileTypeSelect.value; // Get selected file type from dropdown
        const file = fileInput.files[0]; // Get the selected file

        errorMessage.textContent = ''; // Clear any previous error message

        if (!file) {
            errorMessage.textContent = 'Please choose a file.';
            return;
        }

        // Get the file extension
        const fileName = file.name;
        const fileExtension = fileName.split('.').pop().toLowerCase();

        // Check if the file extension matches the selected file type
        if (allowedExtensions[fileType] && allowedExtensions[fileType].includes(fileExtension)) {
            errorMessage.textContent = 'File is valid!';
        } else {
            errorMessage.textContent = 'Invalid file type. Please select the correct file based on your selection.';
            fileInput.value = ''; // Reset the file input to force the user to select a valid file
        }
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    console.log("Initializing Select2 for tags...");
    console.log("jQuery loaded:", typeof jQuery !== 'undefined');
    console.log("Select2 loaded:", typeof $.fn.select2 !== 'undefined');
    console.log("Tags elements found:", $(".js-example-tags").length);
    
    // Destroy any existing Select2 instances first
    if ($(".js-example-tags").hasClass("select2-hidden-accessible")) {
        console.log("Destroying existing Select2 instance...");
        $(".js-example-tags").select2('destroy');
    }
    
    // Initialize Select2 with multi-select configuration
    $(".js-example-tags").select2({
        tags: true,
        placeholder: "Select Tags",
        allowClear: true,
        closeOnSelect: false,
        width: '100%',
        multiple: true
    });
    
    console.log("Select2 initialized successfully!");
});
</script>