<div class="modal fade" tabindex="-1" style="display:none;" id="confirmChanges">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Confirm changes</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to confirm these changes?</p>
                <div class="form-floating" id="confirmChanges-modal-body">
                </div>
            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <div id="spinner-confirmChanges" class="spinner-border" role="status" style="display:none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span id="message"></span>
                </div>
                <form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-warning" name="buttonConfirmChanges" onclick="finishTasksEvent()">Confirm</button>
                </form>
            </div>
        </div>
    </div>
</div>