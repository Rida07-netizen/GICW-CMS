<?php include 'processForm.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!---Bootstrap Link---->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link rel="stylesheet" href="style.css">
    <title>Gallery</title>
</head>
<body>
    <div class="container">
		<div class="row">
			<div class="col-4 offset-md-4 form-div">
				
			<h3 class="text-center">Upload picture for Gallery</h3>
			<h5 class="text-center">Admin use only</h5>
				<form action="uplode_gallery.php" method="post" enctype="multipart/form-data">
						
					<?php if(!empty($msg)): ?>
						<div class="alert <?php echo $css_class; ?>">
							<?php echo $msg; ?>
						</div>
					<?php endif; ?>
					
					<div class="form-group text-center">
						<div>
						<img src="gallery_images/placeholder-image-300x207.png" onClick="triggerClick()" id="profileDisplay"/>
							<label for="profileImage">Select Image</label>
							<input type="file" name="profileImage" onchange="displayImage(this)" id="profileImage" style="display: none;">
						</div>
						<div class="form-group text-center">
							<label for="bio">Detail</label>
							<textarea name="bio" id="bio" class="foem-control"></textarea>
						</div>
						<div class="form-group">
							<button type="submit" name="save-user" class="btn btn-primary btn-block">Upload & Save</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script src="scripts.js"></script>
    
</body>
</html>