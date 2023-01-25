<?php

class EntriesHelper
{

    public function randomEntriesGenerator($entries)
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

        $compDetails = $this->createCompEntries($nameArray, $surnameArray, $numOfEntries);
        if (!empty($compDetails)) {
            foreach ($compDetails as $i => $compEntry) {
                $message[$i] = (new Entries())->insertToDB($compDetails[$i]);
            }
        }
        return $compDetails;
    }

    function syncEntries($entries)
    {
        $compDetails = $this->randomEntriesGenerator($entries);
        if (!empty($compDetails)) {
            $competitionDetails = (new AsyncEntries())->doAsync($compDetails);
            return $competitionDetails;
        }
    }

    function createCompEntries($nameArray, $surnameArray, $numOfEntries)
    {
        $compId = 2;
        $compDetails = [['competition_id' => 'competition_id', 'name' => 'name', 'mobile_number' => 'mobile_number', 'email' => 'email', 'id_number' => 'id_number', 'passport_number' => 'passport_number', 'province' => 'province', 'opt_in' => 'opt_in', 'bp_number' => 'bp_number']];

        for ($i = 0; $i < $numOfEntries; $i++) {
            // $compId++;
            $newName = $nameArray[rand(0, count($nameArray) - 1)];
            $newSurnameName = $surnameArray[rand(0, count($surnameArray) - 1)];
            $mobile_number = $this->getMobileNumber();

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
            $email = (new EntriesHelper())->getEmail($fullName);
            $idNumber = $this->getIdNumber();
            $passportNumber = $this->getPassportNumber();
            $province = $this->getProvince();
            $opt_in = $this->getOptIn();
            $bp_number = $this->getBpNumber();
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

    function getMobileNumber()
    {
        $numberPrefixes = ['068', '067', '071', '072', '073', '060', '061', '062', '063', '066'];
        for ($i = 0; $i < 1; ++$i) {
            $mobile_numberPrefix = $numberPrefixes[array_rand($numberPrefixes)];
            $mobile_numberSuffix =
                $this->randomNumberSequence(7, 9);
            $mobile_number = $mobile_numberPrefix . $mobile_numberSuffix;
        }
        return $mobile_number;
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

        $idNumberPrefix = $this->randomNumberSequence(10, 9);
        $idNumberSuffix =
            $idNumberSuffixes[array_rand($idNumberSuffixes)];
        $idNumber = $idNumberPrefix . $idNumberSuffix;
        return $idNumber;
    }

    function getPassportNumber($length = 1)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $passportNumberPrefix = '';
        $passportNumberSuffix = $this->randomNumberSequence(8, 9);
        for ($i = 0; $i < $length; $i++) {
            $passportNumberPrefix .= $characters[rand(0, $charactersLength - 1)];
        }
        $passportNumber = $passportNumberPrefix . $passportNumberSuffix;
        return $passportNumber;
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
        $opt_in = $this->randomNumberSequence(1, 1);
        // rand(0, 1);
        return $opt_in;
    }

    function getBpNumber()
    {
        $bp_number = $this->randomNumberSequence(4, 9);
        // rand(1000, 9999);
        return $bp_number;
    }

    function randomNumberSequence($requiredLength, $highestDigit)
    {
        $sequence = '';
        for ($i = 0; $i < $requiredLength; ++$i) {
            $sequence .= mt_rand(0, $highestDigit);
        }
        return $sequence;
    }
}
