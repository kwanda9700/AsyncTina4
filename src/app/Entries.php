<?php

class Entries
{
    function createCompEntries($nameArray, $surnameArray, $numOfEntries, $compId)
    {
        $compDetails = [['competition_id' => 'competition_id', 'name' => 'name', 'mobile_number' => 'mobile_number', 'email' => 'email', 'id_number' => 'id_number', 'passport_number' => 'passport_number', 'province' => 'province', 'opt_in' => 'opt_in', 'bp_number' => 'bp_number']];

        for ($i = 0; $i < $numOfEntries; $i++) {
            $randomGen = (new RandomGenerator());
            $newName = $nameArray[rand(0, count($nameArray) - 1)];
            $newSurnameName = $surnameArray[rand(0, count($surnameArray) - 1)];
            $mobile_number = $randomGen->getMobileNumber();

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
            $email = $randomGen->getEmail($fullName);
            $idNumber = $randomGen->getIdNumber();
            $passportNumber = $randomGen->getPassportNumber();
            $province = $randomGen->getProvince();
            $opt_in = $randomGen->getOptIn();
            $bp_number = $randomGen->getBpNumber();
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
}