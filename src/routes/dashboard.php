<?php
// include("EntriesHelper.php");


Tina4\Get::add("/dashboard/{entries}", function ($entries, \Tina4\Response $response, \Tina4\Request $request, $db_entries = []) {
    $entriesErr = "Entries is required";

    if (empty($entries)) {
        $entries = 0;
        return $response($entriesErr, HTTP_OK, TEXT_PLAIN);
    }

    if ($entries > 0) {

        $compDetails = (new EntriesHelper())->syncEntries($entries);
        // $message = (new Entries())->insertToDB($compDetails);
    }

    $k = 0;
    for (
        $i = 1;
        $i <= $entries;
        $i++
    ) {

        $k++;
        // insert to DB
        // $message[$i] = (new Entries())->insertToDB($compDetails[$i]);
    }

    $db_entries = (new Entries())->select("*")->where("sent = 0")->asArray();
    foreach ($db_entries as $i => $db_entry) {
        $db_entries[$i] = array_splice($db_entry, 0, 11);
    }

    // return $response(Tina4\renderTemplate("dashboard.twig", ["compDetails" => $compDetails, "entries" => $k, "message" => $message]), HTTP_OK, TEXT_HTML);
    return $response(Tina4\renderTemplate("dashboard.twig", ["compDetails" => $compDetails, "entries" => $k]), HTTP_OK, TEXT_HTML);
});
