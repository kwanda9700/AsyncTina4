<?php

Tina4\Get::add("/settings", function(\Tina4\Response $response){
    return $response(Tina4\renderTemplate("settings.twig"));
});

Tina4\Post::add("/settings", function(\Tina4\Response $response, \Tina4\Request $request){

    $entries = $request->params["entries"];
    $compId = $request->params["compId"];
    $randomGen = (new RandomGenerator());
    if ($entries) {
        $compDetails = $randomGen->randomEntriesGenerator($entries, $compId);
    }
    echo "<pre>";
    print_r($compDetails);


    if (!empty($compDetails)) {
        // array of curl handles
        $multiCurl = array();

        // data to be returned
        $result = array();

        // multi handle
        $mh = curl_multi_init();

        $url = TEST_BASE_URL . 'competition/test';
        $header = array(
            'Authorization: Bearer ' . TEST_TOKEN,
        );

        foreach ($compDetails as $i => $data_array) {
            $multiCurl[$i] = curl_init();
            curl_setopt($multiCurl[$i], CURLOPT_URL, $url);
            curl_setopt($multiCurl[$i], CURLOPT_HTTPHEADER, $header);
            curl_setopt($multiCurl[$i], CURLOPT_RETURNTRANSFER, true);
            curl_setopt($multiCurl[$i], CURLOPT_ENCODING, '');
            curl_setopt($multiCurl[$i], CURLOPT_MAXREDIRS, 10);
            curl_setopt($multiCurl[$i], CURLOPT_TIMEOUT, 0);
            curl_setopt($multiCurl[$i], CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($multiCurl[$i], CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($multiCurl[$i], CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($multiCurl[$i], CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($multiCurl[$i], CURLOPT_POSTFIELDS, $data_array);

            curl_multi_add_handle($mh, $multiCurl[$i]);
        }

        $date = array();

        do {
            curl_multi_exec($mh, $active);
        } while ($active > 0);

        // get content and remove handles
        foreach ($multiCurl as $k => $ch) {
            $result[$k] = curl_multi_getcontent($ch);
            $date[$k] = date('d-m-y h:i:s');
            curl_multi_remove_handle($mh, $ch);
        }

        // close
        curl_multi_close($mh);
    }

    return $response(Tina4\renderTemplate("dashboard.twig"), HTTP_OK, TEXT_HTML);
});
