<?php
// processNames.php

// This function is called from index.php
function addClearNames() {

    // 1. Get whatever is currently in the textarea
    //    (the list of already-added names).
    //    If nothing is posted yet, use an empty string.
    $currentList = isset($_POST['namelist']) ? trim($_POST['namelist']) : "";

    // 2. If the Clear button was clicked, just wipe everything.
    if (isset($_POST['clear'])) {
        // Return an empty string; index.php will echo this into the textarea.
        return "";
    }

    // 3. If we are here, the Add button must have been clicked.
    //    Get the new name from the single-line text input.
    $fullName = trim($_POST['fullname']);    // e.g. "zeb zebra"

    // 4. Split the full name into first and last using explode.
    //    limit=2 means only split into 2 parts at the first space.
    $parts = explode(" ", $fullName, 2);
    $first = $parts[0];          // "zeb"
    $last  = $parts[1];          // "zebra"

    // 5. Fix the capitalization:
    //    - lowercase everything
    //    - then uppercase the first character
    $first = ucfirst(strtolower($first));    // "Zeb"
    $last  = ucfirst(strtolower($last));     // "Zebra"

    // 6. Build "Last, First"
    $formatted = $last . ", " . $first;      // "Zebra, Zeb"

    // 7. Turn the current textarea string into an array of names
    //    so we can add to it and sort it.
    $namesArray = [];
    if ($currentList !== "") {
        // The textarea is one big string with \n between names
        // explode turns it into an array: ["Adams, Amy", "Zebra, Zeb"]
        $namesArray = explode("\n", $currentList);
    }

    // 8. Add the new formatted name to the array
    $namesArray[] = $formatted;

    // 9. Sort the array alphabetically
    sort($namesArray);

    // 10. Turn the array back into a single string,
    //     with \n between each name so each one is on its own line
    $result = implode("\n", $namesArray);

    // 11. Return the final string to index.php
    return $result;
}
