<?php
// index.php

// 1. Starting with an empty string to show in the textarea, creating a variable $output and setting it to an empty string. 
$output = "";

// 2. Checking if the form was submitted using a POST request.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Loading the code that handles adding / clearing names using require_once
    require_once 'processNames.php';

    // 4. Running the function in processNames.php. It returns the string that should go into the textarea
    $output = addClearNames();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Names</title>

    <!-- Optional: just to make it look like the screenshot -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h1>Add Names</h1>

    <!-- 5. The form that sends data back to THIS page -->
    <form method="post" action="index.php">

        <!-- 6. Text box where the user types First Last -->
        <div class="mb-3">
            <label for="fullname" class="form-label">Enter Name</label>
            <input type="text" id="fullname" name="fullname"
                   class="form-control" placeholder="First Last">
        </div>

        <!-- 7. The two submit buttons -->
        <button type="submit" name="add"   class="btn btn-primary me-2">Add Name</button>
        <button type="submit" name="clear" class="btn btn-primary">Clear Names</button>

        <!-- 8. Textarea that shows the list of names -->
        <div class="mt-3">
            <label for="namelist" class="form-label">List of Names</label>

            <!-- This is EXACTLY what the assignment mentions -->
            <textarea style="height: 500px;"
                      class="form-control"
                      id="namelist"
                      name="namelist"><?php echo $output; ?></textarea>
        </div>
    </form>
</body>
</html>

