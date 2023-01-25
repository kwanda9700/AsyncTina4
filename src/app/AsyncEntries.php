<?php

class AsyncEntries
{
    function doAsync($compDetails)
    {
        // array of curl handles
        $multiCurl = array();

        // data to be returned
        $result = array();

        // multi handle
        $mh = curl_multi_init();

        $url = 'https://harvard.codeinfinity.co.za/rest/V1/competition/test';
        $tokenKey = "z6yv2c6ttgpkn6rl23lyz919v82bc9vq";
        $header = array(
            'Authorization: Bearer ' . $tokenKey,
        );

        foreach ($compDetails as $i => $data_array) {
            $multiCurl[$i] = curl_init();
            curl_setopt($multiCurl[$i], CURLOPT_URL, $url);
            curl_setopt($multiCurl[$i], CURLOPT_HTTPHEADER, $header);
            curl_setopt($multiCurl[$i], CURLOPT_RETURNTRANSFER, true);
            curl_setopt($multiCurl[$i], CURLOPT_ENCODING, '',);
            curl_setopt($multiCurl[$i], CURLOPT_MAXREDIRS, 10);
            curl_setopt($multiCurl[$i], CURLOPT_TIMEOUT, 0);
            curl_setopt($multiCurl[$i], CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($multiCurl[$i], CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($multiCurl[$i], CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($multiCurl[$i], CURLOPT_POSTFIELDS, $data_array);

            curl_multi_add_handle($mh, $multiCurl[$i]);
        }

        do {
            curl_multi_exec($mh, $active);
        } while ($active > 0);

        // get content and remove handles
        foreach ($multiCurl as $k => $ch) {
            $result[$k] = curl_multi_getcontent($ch);
            curl_multi_remove_handle($mh, $ch);
        }

        // close
        curl_multi_close($mh);

        return $result;
    }
}
