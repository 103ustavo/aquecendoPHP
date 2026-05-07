<div class="modal fade" tabindex="-1" style="display:none;" id="editTaskTitle">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Edit task title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Type your task name below</p>
                <span id="current_task_title" style="font-weight: 600;"></span>
                <div class="form-floating mt-3 needs-validation">
                    <input type="text" class="form-control" id="new_task_title" placeholder="Task name">
                    <label for="task-new_task_title">Task name</label>
                </div>
            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <div id="spinner-edit-task-title" class="spinner-border" role="status" style="display:none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span id="error_message_task_title"></span>
                </div>
                <form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" name="buttonEditTaskTitle" onclick="editTaskTitleEvent()">Change task title</button>
                </form>
            </div>
        </div>
    </div>
</div>