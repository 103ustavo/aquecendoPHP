<?php
$modal = "<div class=\"modal fade\" tabindex=\"-1\" style=\"display:none;\" id=\"deleteTask{$task['id']}\">
            <div class=\"modal-dialog\">
                <div class=\"modal-content\">
                    <div class=\"modal-header\">
                        <h1 class=\"modal-title fs-5\">Delete task</h1>
                        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                    </div>
                    <div class=\"modal-body\">
                        <p>Are you sure, you want to delete <strong>{$task['title']}</strong>?</p>
                    </div>
                    <div class=\"modal-footer\">
                        <div class=\"me-auto\">
                            <div id=\"spinner-modal{$task['id']}\" class=\"spinner-border\" role=\"status\" style=\"display:none;\">
                                <span class=\"visually-hidden\">Loading...</span>
                            </div>
                        </div>
                        <form>
                            <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                            <button type=\"button\" class=\"btn btn-danger\" name=\"deleteTask\" onclick=\"deleteTaskEvent({$task['id']})\">Delete now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>";
