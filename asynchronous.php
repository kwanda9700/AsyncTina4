<!DOCTYPE HTML>
<html>

<head>
    <style>
        .error {
            color: black;
        }
    </style>
</head>
<?php
$entries = "";
$entriesErr = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["entries"])) {
        $entries = 0;
        $entriesErr = "Entries is required";
    } else {
        $entries = (int)$_POST["entries"];
    }
}
?>

<body>
    <h2>PHP Load Testing</h2>
    <p><span class="error">* required field</span></p>
    <form method="post" action="">
        Entries: <input type="number" name="entries">
        <span class="error">* <?php echo $entriesErr; ?></span>
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    function randomEntriesGenerator($entries)
    {
        $numOfEntries = $entries;

        $nameArray = array(
            "Jesse", "Campbell",
            "Ernest", "Rogers",
            "Theresa", "Patterson",
            "Henry", "Simmons",
            "Michelle", "Perry",
            "Bruce", "Cook",
            "Frank", "Butler",
            "Shirley", "Carolyn",
            "Albert", "Walker",
            "Randy", "Reed"
        );

        $surnameArray = array(
            "Ralph", "Clark",
            "Jean", "Alexander",
            "Ruth", "Jackson",
            "Debra", "Allen",
            "Gerald", "Harris",
            "Stephen", "Roberts",
            "Eric", "Long",
            "Amanda", "Scott",
            "Teresa", "Diaz",
            "Wanda", "Thomas"
        );

        $compDetails = createCompEntries($nameArray, $surnameArray, $numOfEntries);
        return $compDetails;
    }

    function randomNumberSequence($requiredLength, $highestDigit)
    {
        $sequence = '';
        for ($i = 0; $i < $requiredLength; ++$i) {
            $sequence .= mt_rand(0, $highestDigit);
        }
        return $sequence;
    }

    function getMobileNumber()
    {
        $numberPrefixes = ['068', '067', '071', '072', '073', '060', '061', '062', '063', '066'];
        for ($i = 0; $i < 1; ++$i) {
            $mobile_numberPrefix = $numberPrefixes[array_rand($numberPrefixes)];
            $mobile_numberSuffix =
                randomNumberSequence(7, 9);
            $mobile_number = $mobile_numberPrefix . $mobile_numberSuffix;
        }
        return $mobile_number;
    }

    function getPassportNumber($length = 1)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $passportNumberPrefix = '';
        $passportNumberSuffix = randomNumberSequence(8, 9);
        for ($i = 0; $i < $length; $i++) {
            $passportNumberPrefix .= $characters[rand(0, $charactersLength - 1)];
        }
        $passportNumber = $passportNumberPrefix . $passportNumberSuffix;
        return $passportNumber;
    }

    function getEmail($fullName)
    {
        $emailSuffixes = ["@gmail.com", "@yahoo.com", "@hotmail.com", "@outlook.com"];
        $emailPrefix = str_replace(' ', '', $fullName);
        $emailSuffix =
            $emailSuffixes[array_rand($emailSuffixes)];
        $email = strtolower($emailPrefix . $emailSuffix);
        return $email;
    }

    function getIdNumber()
    {
        // $idNumber = rand(1000000000000, 9999999999999);
        $idNumberSuffixes = [
            '080', '081', '082', '083', '084', '085', '086', '087', '088', '089'
        ];

        $idNumberPrefix = randomNumberSequence(10, 9);
        $idNumberSuffix =
            $idNumberSuffixes[array_rand($idNumberSuffixes)];
        $idNumber = $idNumberPrefix . $idNumberSuffix;
        return $idNumber;
    }

    function getProvince()
    {
        $provinces = ["Eastern Cape", "Free State", "Gauteng", "KwaZulu-Natal", "Limpopo", "Mpumalanga", "North West", "Northern Cape", "Western Cape"];
        $province =
            $provinces[array_rand($provinces)];
        return $province;
    }

    function getOptIn()
    {
        $opt_in = randomNumberSequence(1, 1);
        // rand(0, 1);
        return $opt_in;
    }

    function getBpNumber()
    {
        $bp_number = randomNumberSequence(4, 9);
        // rand(1000, 9999);
        return $bp_number;
    }

    function createCompEntries($nameArray, $surnameArray, $numOfEntries)
    {
        $compId = 0;
        $compDetails = [['competition_id' => 'competition_id', 'name' => 'name', 'mobile_number' => 'mobile_number', 'email' => 'email', 'id_number' => 'id_number', 'passport_number' => 'passport_number', 'province' => 'province', 'opt_in' => 'opt_in', 'bp_number' => 'bp_number']];

        for ($i = 0; $i < $numOfEntries; $i++) {
            $compId++;
            $newName = $nameArray[rand(0, count($nameArray) - 1)];
            $newSurnameName = $surnameArray[rand(0, count($surnameArray) - 1)];
            $mobile_number = getMobileNumber();

            // To validate duplicates
            // $name = $compId . "," . $newName . "," . $newSurnameName . "," . $initial . "," . $age . "," . $birth_date;
            // if (!in_array($name, $compDetails)) {
            //     $compDetails[] = [
            //         'name' => $newName,
            //         'surname' => $newSurnameName,
            //         'initial' => $initial,
            //         'age' => $age,
            //         'date_of_birth' => $birth_date,
            //         'created_at' => $currentTime,
            //         'updated_at' => $currentTime
            //     ];
            // } else {
            //     $compId--;
            // }
            $fullName = $newName . " " . $newSurnameName;
            $email = getEmail($fullName);
            $idNumber = getIdNumber();
            $passportNumber = getPassportNumber();
            $province = getProvince();
            $opt_in = getOptIn();
            $bp_number = getBpNumber();
            $compDetails[] = [
                'competition_id' => $compId,
                'name' => $fullName,
                'mobile_number' => $mobile_number,
                'email' => $email,
                'id_number' => $idNumber,
                'passport_number' => $passportNumber,
                'province' => $province,
                'opt_in' => $opt_in,
                'bp_number' => $bp_number
            ];
        }
        unset($compDetails[0]);
        return $compDetails;
    }

    if ($entries) {
        $compDetails = randomEntriesGenerator($entries);
    }

    if (!empty($compDetails)) {
        // array of curl handles
        $multiCurl = array();

        // data to be returned
        $result = array();

        // multi handle
        $mh = curl_multi_init();

        $url = 'https://princeton.codeinfinity.co.za/rest/V1/competition/test';
        $tokenKey = "{{competitionToken}}";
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

    if (!empty($result)) {
        $entriesCount = count($result);
    }

    echo "<h2>Your Input:</h2>";
    echo $entries . " entries <br>";
    echo "__________________________________________________________________ <br>";
    if (!empty($result)) {
        for ($i = 1; $i <= $entriesCount; $i++) {
            echo "Entry #" . $i . "<br>";
            echo "Timestamp " . $date[$i] . "<br>";
            echo "response : <br>";
            echo $result[$i] . "<br>";
            echo "__________________________________________________________________ <br>";
        }
    } else {
        echo "No input entries";
    }

    ?>

</body>

</html>