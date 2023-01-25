<?php

//we need a class extending the ORM
class Entries extends \Tina4\ORM
{
    public $tableName = "entries";
    public $primaryKey = "id";

    public $id; //primary key because it is first
    //some additional data
    public $competition_id;
    public $name;
    public $mobile_number;
    public $email;
    public $id_number;
    public $passport_number;
    public $province;
    public $opt_in;
    public $bp_number;
    public $sent;

    public function insertToDB($data)
    {
        // insert to DB
        $entry = (new Entries());
        $entry->competition_id = $data['competition_id'];
        $entry->name = $data['name'];
        $entry->mobile_number = $data['mobile_number'];
        $entry->email = $data['email'];
        $entry->id_number = $data['id_number'];
        $entry->passport_number = $data['passport_number'];
        $entry->province = $data['province'];
        $entry->opt_in = $data['opt_in'];
        $entry->bp_number = $data['bp_number'];
        $entry->sent = 0;
        $entry->save();

        return $entry;
    }
}
