<?php

include 'dbconnection.php';

$taskInfo = '';
$combinedSteps = '';
    $jsonData = file_get_contents('php://input');
    $taskInfo = json_decode($jsonData, true);

    // if(isset($taskInfo['action'])){
    //     if($taskInfo['action'] == 'getSteps'){
    //         $combinedSteps = join(", " , $taskInfo['userSteps']);
    //     }
    //}

        $new_task = $taskInfo['title'];
        $description = $taskInfo['description'];
        $steps = $taskInfo['userSteps'];

        if(!empty($new_task) && !empty($description)){

            $sql = $conn->prepare("INSERT INTO tasks(title, description) VALUES(?,?)"); 
                        
            $sql->bind_param('ss',$new_task, $description);
            $sql -> execute();

            $newId = $conn->insert_id;

            if(!empty($steps)){
                foreach ($steps as $step) {
                    $sql_steps = "INSERT INTO steps(task_id, steps) VALUES('$newId', '$step')";
                    mysqli_query($conn, $sql_steps);
                }
                    
            }   
        }
        
?>