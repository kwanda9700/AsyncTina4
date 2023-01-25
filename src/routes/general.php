<?php

Tina4\Get::add("/", function () {
    echo "I am home";
});

// Tina4\Get::add("greeting", function (Tina4\Response $response, Tina4\Request $request) {
//     // echo "<pre>";
//     // print_r($request);
//     $result = "Welcome " . $request->params['name'];

//     return $response($result, HTTP_OK, TEXT_HTML);
// });

/**
 * Route to greet a user
 */
Tina4\Get::add("/user/{name}", function ($name, Tina4\Response $response, Tina4\Request $request) {
    $result = "Welcome " . $name;
    // Build your business logic

    // Send to model

    // Do other funky stuff

    // Prepare your data

    // Send it off to a template

    return $response($result, HTTP_OK, TEXT_HTML);
});
