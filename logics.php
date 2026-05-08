<?php

include 'dbconnection.php';


        $jsonData = file_get_contents('php://input');
        $taskInfo = json_decode($jsonData, true);

        if($taskInfo['action'] == 'checkStep'){
            $ids = $taskInfo['checkedIds'];
            
            foreach ($ids as $id) {
                $sql = "UPDATE steps SET state = 'checked' WHERE id = $id";
                mysqli_query($conn , $sql);
                
            };
            echo "Checking successfull";
            
            }

        if($taskInfo['action'] == 'uncheckStep'){

            $ids = $taskInfo['uncheckedIds'];

            foreach ($ids as $id) {
                $state_mem = mysqli_query($conn, "SELECT state FROM steps WHERE id = $id");
                $row_value = mysqli_fetch_assoc($state_mem);
                $state = $row_value['state'];
                if($state === 'checked'){
                    $sql = "UPDATE steps SET state = 'unchecked' WHERE id = $id";
                    mysqli_query($conn , $sql);
                }
                };
            echo "Unchecking successfull";
            }

            if ($taskInfo['action'] == 'getSteps'){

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
                            $sql_steps = "INSERT INTO steps(task_id, step) VALUES('$newId', '$step')";
                            mysqli_query($conn, $sql_steps);
                            }
                        }   
            }

        }

        if($taskInfo['action'] == 'delete'){
            $task_id = $taskInfo['id'];
            $sql =" DELETE FROM tasks WHERE id = $task_id";
            mysqli_query($conn, $sql);
            echo 'deleted'. $task_id. 'task';
        }
    
        
    if($taskInfo['action'] == 'retrieve'){
        $task_id = $taskInfo['id'];
        if($task_id){
            $sql = "SELECT title, description FROM tasks WHERE id = $task_id";
            $results = mysqli_query($conn, $sql);
            $array = $results->fetch_all(MYSQLI_ASSOC);
            echo json_encode($array);
        }
        
    }

    if($taskInfo['action'] == 'update'){
        $task_id = $taskInfo['id'];
        $newTitle = $taskInfo['newTitle'];
        $newDescription = $taskInfo['newDescription'];

        $sql = "UPDATE tasks SET title = '$newTitle', description = '$newDescription' WHERE id = $task_id";
        mysqli_query($conn, $sql);
        echo "done change";
    }

    if($taskInfo['action'] == 'finishDate'){
        $task_id = $taskInfo['id'];
        $finishingDate = $taskInfo['date'];
        $sql = "UPDATE tasks SET Completedat = '$finishingDate' WHERE id = $task_id";
        mysqli_query($conn, $sql);
        echo "The job is finished";
    }
        
?>