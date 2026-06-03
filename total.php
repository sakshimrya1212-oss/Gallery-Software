<?php
include('scripts/settings.php');
validate();
page_struct();
echo page_sidebar($links);
if(isset($_GET['id'])){
    if($_GET['id']=='Images'){
    $sql="select * from upload join images on upload.sno=images.img_id join upload_trans on upload.sno=upload_trans.upload_id where upload.img_type='image' and images.img_status=0;";
    $result=mysqli_query($con, $sql);
    }
    elseif($_GET['id']=='PDF'){
        $sql="select * from upload join images on upload.sno=images.img_id join upload_trans on upload.sno=upload_trans.upload_id where upload.img_type='pdf' and images.img_status=0;";
        $result=mysqli_query($con, $sql);
    }
    elseif($_GET['id']=='Excel'){
        $sql="select * from upload join images on upload.sno=images.img_id join upload_trans on upload.sno=upload_trans.upload_id where upload.img_type='excel' and images.img_status=0;";
        $result=mysqli_query($con, $sql);
    }
    elseif($_GET['id']=='PPT'){
        $sql="select * from upload join images on upload.sno=images.img_id join upload_trans on upload.sno=upload_trans.upload_id where upload.img_type='ppt' and images.img_status=0;";
        $result=mysqli_query($con, $sql);
    }
    elseif($_GET['id']=='DOC'){
        $sql="select * from upload join images on upload.sno=images.img_id join upload_trans on upload.sno=upload_trans.upload_id where upload.img_type='doc' and images.img_status=0;";
        $result=mysqli_query($con, $sql);
    }
}
?>

<div style="background-color: #ccc;">
    <?php page_header(); ?>
    <div class="output" style="max-width: 100%; padding: 20px 80px 50px 80px;">
    <h4 class="center-btn" style="margin-bottom: 30px;">Total <?php echo $_GET['id']; ?></h4>
    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-between; margin-top: 50px;">
    <?php 
    $counter = 0;
    while($row=mysqli_fetch_array($result)){
        $image = $row['file_name'];
        
        // Fixed container width to match image width
        echo "<div style='width: 210px; margin-bottom: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1), 0 6px 20px rgba(0, 0, 0, 0.1); border-radius: 20px; padding: 10px; background: white;'>";

        $file_extension = pathinfo($image, PATHINFO_EXTENSION); // Get file extension

        if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic', 'tiff', 'jfif'])) {
            // Show image
            echo "<div class='image-container'>
                    <img style='width: 170px; height: 120px; object-fit: cover; border: 2px solid rgb(9, 9, 103); border-radius: 5px;' src='upload-images/$image' class='clickable-image'>
                  </div>";
        } else if (in_array($file_extension, ['pdf'])) {
            // Show 'View' link for document files
            echo "<div class='doc-container text-center'>
                    <a href='upload-images/$image' target='_blank' style='text-decoration:none;'>
                        <img src='images/pdf.png' width='170px' height='120px'>
                    </a>
                  </div>";
        } else if (in_array($file_extension, ['doc', 'docs', 'docx'])) {
            // Show 'View' link for document files
            echo "<div class='doc-container text-center'>
                    <a href='upload-images/$image' target='_blank' style='text-decoration:none;'>
                        <img src='images/doc.png' width='170px' height='120px'>
                    </a>
                  </div>";
        } else if (in_array($file_extension, ['xls', 'xlsx'])) {
            // Show 'View' link for document files
            echo "<div class='doc-container text-center'>
                    <a href='upload-images/$image' target='_blank' style='text-decoration:none;'>
                        <img src='images/xls.png' width='170px' height='120px'>
                    </a>
                  </div>";
        } else if (in_array($file_extension, ['ppt', 'pptx'])) {
            // Show 'View' link for document files
            echo "<div class='doc-container text-center'>
                    <a href='upload-images/$image' target='_blank' style='text-decoration:none;'>
                        <img src='images/ppt.png' width='170px' height='120px'>
                    </a>
                  </div>";
        }

        echo "<div class='text-center' style='font-size:14px;'>";
        echo "<b>Title:</b> " . $row['img_title'] . "<br>";
        echo "<b>Album:</b> " . $row['img_department'] . "<br>";
        echo "<b>Tags:</b> " . $row['tag'] . "<br>";

        // Include the sno in the heart and download link section
        echo "<a href='upload-images/$image' download='$image' style='text-decoration:none;'>
                <i style='font-size:20px;margin-top:5px;color:blue;cursor:pointer' class='fa fa-download' aria-hidden='true'></i>
              </a><span style='margin-left:20px;margin-top:5px;'></span>";
        
        echo "</div>"; // End of text-center
        echo "</div>"; // End of image/doc div

        $counter++;
    }
    ?>
</div>

</div>


    <!-- Popup Modal Structure -->
    <div id="image-popup" class="popup" style="display: none;">
        <span class="close" onclick="closePopup()">&times;</span>
        <img class="popup-content" id="popup-image">
    </div>

    <?php page_footer(); ?>
</div>


