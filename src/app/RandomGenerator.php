<?php

class RandomGenerator
{
    function randomEntriesGenerator($entries, $compId)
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

        $compDetails = (new Entries())->createCompEntries($nameArray, $surnameArray, $numOfEntries, $compId);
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
                $this->randomNumberSequence(7, 9);
            $mobile_number = $mobile_numberPrefix . $mobile_numberSuffix;
        }
        return $mobile_number;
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

    function getProvince()
    {
        $provinces = ["Eastern Cape", "Free State", "Gauteng", "KwaZulu-Natal", "Limpopo", "Mpumalanga", "North West", "Northern Cape", "Western Cape"];
        $province =
            $provinces[array_rand($provinces)];
        return $province;
    }

    /**
     * Function to generate 80% of entries to opt into the ticker tape
     * @return int
     */
    function getOptIn()
    {
        $optInRandom = $this->randomNumberSequence(1, 4);
        $opt_in = 1;
        if ($optInRandom == 0)
        {
            $opt_in = 0;
        }
        return $opt_in;
    }

    function getBpNumber()
    {
        $bp_number = $this->randomNumberSequence(4, 9);
        return $bp_number;
    }
}