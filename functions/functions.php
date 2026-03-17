<?php 

    function dbLink() {
        $host = 'localhost:';
        $port = 27075;
        $connectionString = 'mongodb://'.$host.$port;
        try {
            $db = new MongoDB\Driver\Manager("$connectionString");
        } catch (exception $e) {
            echo 'Error with connection: <br>'.$e;
        }
        return $db;
    }

     function navigation($page) {
        if ($page == 'index') {
                echo '<h1>PHP-MongoDB API Configuration</h1>

            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="pages/addsinglename.php">Add Name</a></li>
                    <li><a href="pages/addcomplexusers.php">Add Complex User</a></li>
                    <li><a href="pages/phpinfo.php">PHP Info</a></li>
                </ul>
            </nav>';
        } elseif ($page == 'content') {
            echo '<h1>PHP-MongoDB API Configuration</h1>

            <nav>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="addsinglename.php">Add Name</a></li>
                    <li><a href="addcomplexusers.php">Add Complex User</a></li>
                    <li><a href="phpinfo.php">PHP Info</a></li>
                </ul>
            </nav>';
        }
    }

    function insertName($dbConnect, $field, $dbCollection) {
        $bulkWrite = new MongoDB\Driver\BulkWrite;
        $doc = ['name' => $field];
        $bulkWrite-> insert($doc);
        $result = $dbConnect->executeBulkWrite($dbCollection,$bulkWrite);
        return $result;
    }

    function insertComplexName($dbConnect, $name, $universe, $appearance, $dbCollection) {
        $bulkWrite = new MongoDB\Driver\BulkWrite(['ordered' => true]);
        $bulkWrite-> insert(['name' => $name, 'universe' => $universe, 'firstappearance' => $appearance]);
        $result = $dbConnect->executeBulkWrite($dbCollection,$bulkWrite);
        return $result;
    }

    function displayList($dbConnect, $dbCollection) {
        $query = new MongoDB\Driver\Query([]);
        $cursor = $dbConnect->executeQuery($dbCollection,$query);
        $cursor -> setTypeMap(['root' => 'array']);
        foreach($cursor as $document) {
            echo '<li>'.$document['name'].'</li>';
        }
    }

    function displaySpellTable($dbConnect,$dbCollection) {
        $query = new MongoDB\Driver\Query([]);
        $cursor = $dbConnect->executeQuery($dbCollection,$query);
        $cursor -> setTypeMap(['root' => 'array']);
        foreach($cursor as $document) {
            echo '<tr>
                    <td>'.$document['name'].'</td>
                    <td><a href="viewdetailedrecord.php?id='.$document['_id'].'">View Details</a></td>
                    
                </tr>';
        }
    }

    function displayDetailedInformation($dbConnect,$dbCollection,$filter) {
        $query = new MongoDB\Driver\Query($filter);
        $cursor = $dbConnect->executeQuery($dbCollection,$query);
        $cursor -> setTypeMap(['root' => 'array']);
        foreach($cursor as $document) {
            echo '<tr>
                    <td>'.$document['name'].'</td>
                    <td>'.$document['description'].'</td>
                    <td>'.$document['level'].'</td>
                    <td>'.$document['school'].'</td>
                </tr>';
        }
    }

    function displaySortedSpellTable($dbConnect,$dbCollection) {
    $query = new MongoDB\Driver\Query([], ['sort' => ['name' => 1, 'level' => 1]]);
    $cursor = $dbConnect->executeQuery($dbCollection,$query);
    $cursor -> setTypeMap(['root' => 'array']);
    foreach($cursor as $document) {
        echo '<tr>
                <td>'.$document['name'].'</td>
                <td>'.$document['level'].'</td>
                <td><a href="viewdetailedrecord.php?id='.$document['_id'].'">View Details</a></td>
                
            </tr>';
        }
    }

    function createSelectOptions($dbConnect, $dbName, $collection, $field) {
        $command = new MongoDB\Driver\Command(['distinct' => $collection, 'key' => $field]);
        $cursor = $dbConnect->executeCommand($dbName, $command);
        $result = current($cursor->toArray());
        $values = $result->values;
        sort($values);

        foreach ($values as $value) {
            echo '<option value="'.$value.'">'.$value.'</option>';
        }
    }

    function search($dbConnect,$dbCollection,$searchparams) {

        if(!empty($searchparams)) {
            $count = 0;

            $query = new MongoDB\Driver\Query($searchparams, ['sort' => ['name' => 1, 'level' => 1]]);
            $cursor = $dbConnect->executeQuery($dbCollection,$query);
            $cursor -> setTypeMap(['root' => 'array']);

            foreach($cursor as $document) {
                $count++;
            }

            if($count == 0) {
                echo '<div class="title">
                    <h2>There are no results for the search</h2>
                    <a href="searchform.php">Go back</a>
                </div>';
            } else {

                $cursor = $dbConnect->executeQuery($dbCollection,$query);
                $cursor -> setTypeMap(['root' => 'array']);

                echo '<div class="title">
                        <h2>Results for your search: '.$count.' </h2>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <td>Spell Name</td>
                                <td>Description</td>
                                <td>Level</td>
                                <td>School</td>
                            </tr>
                        </thead>
                        <tbody>';

                foreach($cursor as $document) {
                echo '<tr>
                                <td>'.$document['name'].'</td>
                                <td>'.$document['description'].'</td>
                                <td>'.$document['level'].'</td>
                                <td>'.$document['school'].'</td>
                            </tr>';
                }

                echo '</tbody>
                    </table>';

            }
        } else {
            echo '<div class="title">
                <h2>There are no results for the search</h2>
                <a href="searchform.php">Go back</a>
            </div>';
        }
        
    }

    function generateUserList($dbConnect, $dbCollection) {
        $query = new MongoDB\Driver\Query([]);
        $cursor = $dbConnect->executeQuery($dbCollection,$query);
        $cursor -> setTypeMap(['root' => 'array']);
        foreach($cursor as $document) {
            echo ' <tr>
                    <td>'.$document['name'].'</td>
                    <td><a href="updateform.php?id='.$document['_id'].'&name='.$document['name'].'">Update</a> | <a href="delete.php?id='.$document['_id'].'&name='.$document['name'].'">Delete</a></td>
                </tr>';
        }
    }

    function deleteRecord($dbConnect, $id, $name, $dbCollection) {
        $bulkWrite = new MongoDB\Driver\BulkWrite;
        $id_filter = ['_id' => $id];
        $filter = ['name' => $name];
        $options = ['limit' => 1];
        if ($id_filter['_id'] == $id) {
            $bulkWrite->delete($filter,$options);
            $result = $dbConnect->executeBulkWrite($dbCollection,$bulkWrite);
            return $result;
        }
    }

    function updateRecord($dbConnect, $id, $name, $updatedName, $dbCollection) {
        $bulkWrite = new MongoDB\Driver\BulkWrite(['ordered' => true]);
        $id_filter = ['_id' => $id];
        $filter = ['name' => $name];
        $options = ['limit' => 1];
        if($id_filter['_id'] == $id) {
            $bulkWrite->update(
                ['name'=>$name],
                ['$set'=>['name' =>$updatedName]],
                ['multi'=>false, 'upsert'=>false]
            );
            $result = $dbConnect->executeBulkWrite($dbCollection,$bulkWrite);
            return $result;
        }
    }