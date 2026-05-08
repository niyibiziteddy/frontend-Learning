<?php

 include 'dbconnection.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <style>
        *{
    margin: 0px;
    padding: 0px;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
}


.allEvents{
    width: 70%;
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-inline: auto;
    padding: 10px;
}

.app-container{
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background-color: rgb(255, 235, 235);
    width: 80%;
    align-items: center;
    margin-inline: auto;

}


.entry-fields{
    display: flex;
    flex-direction: column;
    background-color: rgb(102, 102, 219);
    width: 100%;
    padding: 30px;
    gap: 15px;
}

/* label{
    display: flex;
    justify-items: flex-start;
    color: rgb(16, 16, 139);
    align-items: flex-start;
} */
.heading{
    display: flex;
    gap: 20px;
    background-color: rgb(46, 183, 201);
    width: 100%;
    justify-content: center;
    padding: 20px;

}
input{
    width: 50%;
    height: 20px;
    padding: 10px;

}
input.check_step{
    width: 20px;
    height:20px;
}
.each_step{
    display: flex;

    gap: 30px;
}

textarea{
    width: 30%;
    height: 40px;
    border-radius: 5px;
    padding: 20px;

}
button{
    margin-top: 10px;
    padding: 10px;
    border-radius: 5px;
}
.toogle{
    display: flex;
    justify-content:center;
    gap: 30px;
    margin-top: 20px;

}
button.stepadd{
    width: 100px;
}
.events{
    display: flex;
    flex-direction: column;
    gap : 0px;
    padding: 15px;
}
.steps{
    background-color: violet;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.desc_info{
    background-color: gray;
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.desc_info, .steps{
    padding: 15px;
}
label, input[type="checkbox"] {
  display: inline-block;
  vertical-align: middle; /* Keeps them aligned centered */
}
.events.finish{
    text-decoration: line-through;
}
.hidden{
    display: none;
}
.update-inputs{
    display: flex;
    flex-direction: column;
}
.update-tasks{
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    width: 50%;
    height: 200px;
    background-color: blue;
    transform: translate(-50%, -50%);
    padding: 20px;
    z-index: 10;
    
}
.update-buttons{
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
/* #update-container{
    display: none;
    position: relative;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
} */
    </style>
</head>
<body>
    <div class="app-container">
       <div class="heading">
        <h1>Todo List App</h1>
        </div>

            <div class="entry-fields">
                <label for="new-task">New Task</label>
                <input id="new-task" type="text" name="new_task" placeholder="Enter the new task"  required>
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Enter the description" required></textarea>
                <label for="steps">Steps</label>
                <input type="text" id="steps" name="steps" placeholder="Enter the steps">
                <button type="button" id="stepadd" name="add_step">Add step</button>
            </div>
                <button type="submit" id="addTaskId" class="button" name="add_task">Add Task </button>

    </div>

        
    <div class="toogle">
        <button id="all">All</button>
        <button id="active">Active</button>
        <button id="completed">Completed</button>
    </div>
    <div class="allEvents">
        <?php $sql_get_all_tasks = $conn->query('SELECT * FROM tasks');?>
            <?php while($results = $sql_get_all_tasks->fetch_assoc()): ?>
            <?php
                $task_name = $results['title'];
                $description = $results['description'];
                $task_id = $results['id'];
                // The function of returning the state
                // function dbStateReturn($id){
                
                // };

                ?>
            <div id="<?= $task_id?>" class="events active">
                    <div class="desc_info">
                        <h2><?= htmlspecialchars($task_name); ?></h2>
                        <p><?= htmlspecialchars($description); ?></p>
                    </div>
                    <div class="steps" id="steps_div">
                        <?php $sql_get_all_steps =$conn->query('SELECT * FROM steps');?>
                        <?php while($step_result = $sql_get_all_steps->fetch_assoc()): ?>
                            <?php $step_id = $step_result['task_id'];
                            $step_specific_id = $step_result['id'];
                            $step_state = $step_result['state'];
                            $step = $step_result['step'];?>
                            <?php if($task_id == $step_id):?>
                                <div class="each_step">

                                    <label for="<?= $step_specific_id?>"><?= htmlspecialchars($step); ?></label>
                                    <input id="<?= $step_specific_id ?>" type="checkbox"  class="check_step" 
                                    value="<?= htmlspecialchars(json_encode(['taskId' => $task_id, 'specificId' => $step_specific_id]));?>" <?= $step_state ?>>
                                
                                </div>
                                
                            
                            <?php endif?>
                        <?php endwhile?>
                    </div>    
                    <div>
                    <button class="edit" id="<?= $task_id?>">Edit</button>
                    <button class="delete" id="<?= $task_id?>">Delete</button>
                    </div>
            </div>
            <?php endwhile?>
    </div>
    <div id="update-container">
        <div id="update-div" class="update-tasks">
            <div class="update-inputs">
                <label for="update-title">Title</label>
                <input type="text" id="update-title" style="height: 30px;">
                <label for="update-description">Description</label>
                <textarea id="update-description" style="height: 80px;"></textarea>
            </div>
            <div class="update-buttons">
                <button id="cancel-updates">Cancel</button>
                <button id="save-updates">Save</button>
            </div>
        </div>
    </div>
    
       
</body>

<!-- jS code is running below -->

  <script>
    const addStepBtn = document.getElementById('stepadd');
    const stepsInput = document.getElementById('steps');
    const addTask = document.getElementById('addTaskId');
    const checkBox = document. querySelectorAll('.check_step');
    const stepsDiv = document. querySelectorAll('.allEvents');
    const allBtn = document.getElementById('all')
    const activeBtn = document.getElementById('active')
    const completedBtn  = document.getElementById('completed')
    const eventsDiv = document.querySelectorAll('.events')
    const cancelUpdates = document.getElementById('cancel-updates')
    const saveUpdates = document.getElementById('save-updates')
    const updateDiv = document.getElementById('update-div');
    const updateTitle = document.getElementById('update-title');
    const updateDescription = document.getElementById('update-description');
    const now = new Date();

    finishingDate = (now.toISOString());
    
    let step= []

    function getTasks(){
        if ( stepsInput.value !== '' ){
            step.push (stepsInput.value);
            stepsInput.value = "";
            console.log(step);
        }
        
        return step;
    }

    async function saveTasks() {

        const title = document.getElementById('new-task').value;
        const description = document.getElementById('description').value;
        taskInfo = {
            'action': 'getSteps',
            'title':title,
            'description': description,
            'userSteps': getTasks()
        }

        const dataToSend = {
            method: 'post',
            headers: { 
                'content-type': 'application/json'
            },

            body: JSON.stringify(taskInfo)
        };

        const response =await fetch('logics.php', dataToSend);
        const result = await response.text();
        console.log(result);
         
    }
    
    async function  checkingBox(data){
              
        const data_to_send = { 
                    'method': 'post',
                    'headers':{'content-type' : 'application/json'},
                    'body' : JSON.stringify({'action': 'checkStep', 'checkedIds': data, 'state': 'checked'})
                }


        const response =await fetch('logics.php' , data_to_send);
        const result =await response.text();
        console.log(result);
            

    }

    async function  uncheckingBox(data) {
        const data_to_send = { 'method': 'post',
                    'headers':{'content-type' : 'application/json'},
                    'body' : JSON.stringify({'action': 'uncheckStep', 'uncheckedIds': data, 'state': 'checked'})
                }

            const response =await fetch('logics.php' , data_to_send);
            const result =await response.text();
            console.log(result)
    }

    stepsDiv[0].addEventListener('click', (event) => {
        if(event.target.classList.contains('check_step')){
            let allArray = Array.from(checkBox)
            let allArray_checked = allArray.filter(el => el.checked)
            let allArray_unchecked = allArray.filter(el => !(el.checked))
            let checkedValues = allArray_checked.map(el => el.value);
            let uncheckedValues = allArray_unchecked.map(el => el.value);



            let checkedIds = checkedValues.map(el => JSON.parse(el).specificId);
            let uncheckedIds = uncheckedValues.map(el => JSON.parse(el).specificId);
            // funtions of writing in the databse checked and unchecked
            checkingBox(checkedIds);
            uncheckingBox(uncheckedIds);

            let checkedTaskIds = checkedValues.map(el => JSON.parse(el).taskId)
            let uncheckedTaskIds = uncheckedValues.map(el => JSON.parse(el).taskId)
            
            // function of putting on classes of finish and active
            checkIfChecked(checkedTaskIds, uncheckedTaskIds)

            // console.log(checkedValues);
            // console.log(uncheckedValues);
        }
        if(event.target.classList.contains('delete')){
            let deleteId = event.target.id;
            deletion(deleteId);
        }
        if(event.target.classList.contains('edit')){
            let editId = event.target.id;
            edition(editId);
        }
    })
    async function edition(id) {
        console.log(id)
        bodyToSend = {'action' : 'retrieve', 'id': id }

        let sentData = {
            'method' : 'POST',
            'headers' : {'content-type' : 'application/json'},
            'body' : JSON.stringify(bodyToSend)

        }
        
        const response = await fetch('logics.php', sentData)
        let result = await response.json();
        let title = result[0].title;
        let description = result[0].description;

        console.log(title);
        updateTitle.value = title;
        updateDescription.value = description;                   
        updateDiv.style.display = 'block';

    async   function saveUpdatesFunc(){
                let newTitle = updateTitle.value;
                let newDescription = updateDescription.value;

                bodyToSend = {'action' : 'update', 
                                'id': id,
                                'newTitle' : newTitle,
                                'newDescription' : newDescription
                            }

                let sentData = {
                    'method' : 'POST',
                    'headers' : {'content-type' : 'application/json'},
                    'body' : JSON.stringify(bodyToSend)

                }
                
                const response = await fetch('logics.php', sentData)
                let result = await response.text();
                updateDiv.style.display = 'none';

            }

        saveUpdates.addEventListener('click', saveUpdatesFunc);

    }


    async function deletion(id){
                console.log(id)
                const data_to_send = { 'method': 'post',
                    'headers':{'content-Type' : 'application/json'},
                    'body' : JSON.stringify({'action': 'delete', 'id': id})
                }

                    const response =await fetch('logics.php' , data_to_send);
                    const result =await response.text();
                    console.log(result)
            }

    function checkIfChecked(checked, unchecked){
        // In the array of the checked task_ids
            checked.forEach(el => {
                if ( !(unchecked.includes(el)) ){
                    finish(el)
                }
                else{
                    unfinish(el)
                }
            });
            // console.log(checked);
            // console.log(unchecked);
    }

   async function finish(arr){
        let divId = document.getElementById(arr);
        divId.classList.add('finish')
        divId.classList.remove('active')
        console.log(arr);

        const data_to_send = { 'method': 'post',
                    'headers':{'content-Type' : 'application/json'},
                    'body' : JSON.stringify({'action': 'finishDate', 'id': arr, 'date' : finishingDate})
                }

                    const response =await fetch('logics.php' , data_to_send);
                    const result =await response.text();
                    console.log(result)
    }

    function unfinish(arr){
        let divId = document.getElementById(arr);
        if(divId.classList.contains('finish')){
            divId.classList.remove('finish');
            divId.classList.add('active');
            console.log('unfinished');
            console.log(divId.classList)
        }
    }
    allBtn.addEventListener('click', () => {
            eventsDiv.forEach(element => {
                element.classList.remove('hidden');
            });
            console.log(eventsDiv)
    })
    
    activeBtn.addEventListener('click', () => {
        eventsDiv.forEach(element => {
            if(element.classList.contains('finish')){
                element.classList.add('hidden');
            }
            else{
                element.classList.remove('hidden');
            }
        })
    })

    completedBtn.addEventListener('click', () => {
        eventsDiv.forEach(element => {
            if(element.classList.contains('active')){
                element.classList.add('hidden');
            }
            if(element.classList.contains('finish')){
                element.classList.remove('hidden')
            }
        })
    })
    
    cancelUpdates.addEventListener('click', () => {
        updateDiv.style.display = 'none';
    })

    addTask.addEventListener('click', saveTasks);

    addStepBtn.addEventListener('click', getTasks);

</script>
</html>

