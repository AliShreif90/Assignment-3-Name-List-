<?php
// processNames.php

// Calling the function from index.php
function addClearNames() {

    // Checking if a POST variable named namelist exists (the <textarea> value). If it exists, trims whitespace and stores it in $currentList. 
    // If it doesn't exist, sets $currentList to an empty string.
    $currentList = isset($_POST['namelist']) ? trim($_POST['namelist']) : "";

    // 2. If the Clear button was clicked, just wipe everything.
    if (isset($_POST['clear'])) {
        // Returning an empty string; index.php will echo this into the textarea.
        return "";
    }

    // 3. If we are here, the Add button must have been clicked.
    //    Get the new name from the single-line text input.
    // Taking the typed full name from the POST request and then removing leading or tralining whitespace. 
    $fullName = trim($_POST['fullname']);    // e.g. "zeb zebra"

    // 4. Splitting the full name into first and last using explode.
    //    limit=2 means only splitting into 2 parts at the first space.
    $parts = explode(" ", $fullName, 2);   
    $first = $parts[0];          // "zeb"
    $last  = $parts[1];          // "zebra"

    // 5. Fix the capitalization:
    //    - lowercase everything
    //    - then uppercase the first character
    $first = ucfirst(strtolower($first));    // "Zeb"
    $last  = ucfirst(strtolower($last));     // "Zebra"

    // 6. Building "Last, First" as required
    $formatted = $last . ", " . $first;      // "Zebra, Zeb"

    // 7. Turning the current textarea string into an array of names so I can add to it and sort it.
    $namesArray = [];
    if ($currentList !== "") {
        // The textarea is one big string with \n between names
        // turning it into an array: ["Adams, Amy", "Zebra, Zeb"] using explode
        $namesArray = explode("\n", $currentList);
    }

    // 8. Adding the new formatted name to the array
    $namesArray[] = $formatted;

    // 9. Sorting the array alphabetically
    sort($namesArray);

    // 10. Turning the array back into a single string with \n between each name so each one is on its own line
    $result = implode("\n", $namesArray);

    // 11. Returning the final string to index.php
    return $result;
}

