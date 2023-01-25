<?php
try {
    $db_name     = 'competition_entries_db';
    $db_user     = 'kwanda';
    $db_password = 'root';
    $db_host     = 'localhost';

    $pdo = new PDO('mysql:host=' . $db_host . '; dbname=' . $db_name, $db_user, $db_password);
    // catch any PDO errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // to let the native MySQL database engine handle emulation
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // current time + seconds
    // 100 entires 02:21 until 09:37 = 07:16
    // id 72 to id 86 a minute = 14 entries per minute
    // 840 per hour

    // 721 entries from 08:23:51 until 09:23:52 == 3600 seconds for 721 entries which is 5 seconds per entry
    $loop_expiry_time = time() + 60;

    // a loop that runs until the current time (time()) matches the variable $loop_expiry_time:
    while (time() < $loop_expiry_time) {
        // retrieves unsent jobs from the entries table:
        $data = [];
        $sql  = "select 
                 id
                 from entries
                 where sent = :sent
                 ";

        $data['sent'] = 0;

        //  Execute the SQL command and fetch all rows from the entries table that have the column sent set to 0;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        // loop through the retrieved rows 
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // updates the sent and completed_at columns for each entry processed. 
            $data_update   = [];
            $sql_update    = "update entries set 
                              sent  = :sent,
                              completed_at  = :completed_at
                              where id = :id                                 
                              ";

            $data_update   = [
                'sent' => 1,
                'completed_at' => date("Y-m-d H:i:s"),
                'id'      => $row['id']
            ];
            $stmt = $pdo->prepare($sql_update);
            $stmt->execute($data_update);
        }
        // pause the jobs execution for 5 seconds and free up your server resources (in seconds)
        // For instance, if you would like the tasks to be processed 3 times in a minute, set this value to 20 seconds.
        sleep(2);
    }
} catch (PDOException $ex) {
    echo $ex->getMessage();
}
