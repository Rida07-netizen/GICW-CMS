<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Record Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #333; }
        .form-container { max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 1.1em; }
        input[type="file"] { margin-top: 5px; }
        
        /* Styling the dropdown to match your image */
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #add8e6; /* Light blue border */
            border-radius: 5px;
            background-color: white;
            font-size: 16px;
            color: #555;
            outline: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .save-btn {
            background-color: #007bff;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .save-btn:hover { background-color: #0056b3; }
        hr { border: 0; border-top: 1px solid #eee; margin-bottom: 25px; }
    </style>
</head>
<body>

<div class="form-container">
    <hr>
    <p>Please fill this form and submit to add record to the database.</p>

    <form action="process.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Add Outline</label>
            <input type="file" name="outline_file">
        </div>

        <div class="form-group">
            <label>Add Roadmap</label>
            <input type="file" name="roadmap_file">
        </div>

        <div class="form-group">
            <label>Department:</label>
            <select name="department" required>
                <option value="" disabled selected>Select Department</option>
                <option value="cs">Computer Science</option>
                <option value="it">Information Technology</option>
                <option value="eng">Engineering</option>
                <option value="bus">Business</option>
            </select>
        </div>

        <button type="submit" name="submit" class="save-btn">Save Record</button>
    </form>
</div>

</body>
</html>