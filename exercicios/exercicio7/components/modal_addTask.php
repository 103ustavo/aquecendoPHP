<div class="modal fade" tabindex="-1" style="display:none;" id="addTask">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Add task</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Type your task name below</p>
                <div class="form-floating">
                    <input type="text" class="form-control" id="task_name" placeholder="Task name">
                    <label for="task_name">Task name</label>
                </div>
            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <div id="spinner-modal" class="spinner-border" role="status" style="display:none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" name="addTask" onclick="addTaskEvent()">Add task</button>
                    <!-- falta adicionar o que esse botao vai fazer, de resto o modal está funcionando :) -->
                </form>
            </div>
        </div>
    </div>
</div>