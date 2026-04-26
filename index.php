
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

 form{
    width: 100%;
    display: block;
} 

.entry-fields{
    display: flex;
    flex-direction: column;
    background-color: rgb(102, 102, 219);
    width: 100%;
    padding: 30px;
    gap: 15px;
}

label{
    display: flex;
    justify-items: flex-start;
    color: rgb(16, 16, 139);
    align-items: flex-start;
}
.heading{
    display: flex;
    gap: 20px;
    background-color: rgb(168, 57, 57);
    width: 100%;
    justify-content: center;
    padding: 20px;

}
input{
    width: 50%;
    height: 20px;
    padding: 10px;

}
textarea{
    width: 30%;
    height: 70px;
    border-radius: 5px;

}
button{
    margin-top: 10px;
    padding: 10px;
    border-radius: 5px;
}
#toogle{
    display: flex;
    justify-content:center;
    gap: 30px;
    margin-top: 20px;

}
button.stepadd{
    width: 100px;
}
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

        
    <div id="toogle">
        <button class="all">All</button>
        <button class="active">Active</button>
        <button class="completed">Completed</button>
    </div>
    <div class="events">
        
    </div>
</body>

<!-- jS code is running below -->

  <script>
    const addStepBtn = document.getElementById('stepadd');
    const stepsInput = document.getElementById('steps');
    const addTask = document.getElementById('addTaskId');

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
        console.log(response);
        const result = await response.text();
        console.log(result);
         
    }


    addTask.addEventListener('click', saveTasks);

    addStepBtn.addEventListener('click', getTasks);

</script>
</html>

