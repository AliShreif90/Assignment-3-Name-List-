<?php

function addClearNames()
{
    // If the Clear button was clicked, just return an empty string
    if (isset($_POST['clear'])) {
        return "";
    }

    // Get existing list from textarea
    $currentList = isset($_POST['namelist']) ? trim($_POST['namelist']) : "";

    // Turn the current list into an array (one element per line)
    $namesArray = [];
    if ($currentList !== "") {
        $namesArray = explode("\n", $currentList);
    }

    // If the Add button was clicked, process the new name
    if (isset($_POST['add'])) {
        $fullName = trim($_POST['fullname']);         // e.g. "Zeb Zebra"
        // Split on space: first name and last name
        $parts = explode(" ", $fullName);

        // We are assuming exactly two parts as per the assignment
        $first = $parts[0];
        $last  = $parts[1];

        // Capitalize first letter of each, rest lowercase
        $first = ucfirst(strtolower($first));
        $last  = ucfirst(strtolower($last));

        // Convert to "Last, First"
        $formatted = $last . ", " . $first;

        // Add to array and sort
        $namesArray[] = $formatted;
        sort($namesArray);
    }

    // Turn array back into a single string with \n between names
    $output = implode("\n", $namesArray);

    return $output;
}