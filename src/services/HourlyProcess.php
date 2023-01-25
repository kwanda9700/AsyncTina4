 <?php


    class HourlyProcess extends \Tina4\Process implements \Tina4\ProcessInterface
    {
        // public string $name = "My Hourly";

        public function __construct(string $name = "My Hourly")
        {
            if (!empty($name)) {
                $this->name = "My Hourly";
            }
        }

        function run()
        {
            global $DBA;
            echo "Sending Entries";

            // load unsent entries ith 0
            // if (($entries = (new Entries())->load("sent = 0 "))) {
            //     echo $entries;
            // }
            $db_entries = (new Entries())->select("*")->where("sent = 0")->asArray();

            foreach ($db_entries as $i => $db_entry) {
                $db_entries[$i] = array_splice($db_entry, 0, 11);
                $DBA->exec("update entries set sent = ?", 1);
                $DBA->commit();
            }
        }

        function canRun(): bool
        {
            $haveEntries = (new Entries())->load("sent = 0 ");


            if ($haveEntries) {
                //We have entries queued, let the task run
                return true;
            } else {
                //We have no entries queued
                return false;
            }
        }
    }

    $service = new \Tina4\Service();
    $service->addProcess(new HourlyProcess("My Hourly"));
