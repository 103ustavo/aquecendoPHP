<?php
$card = "<div class=\"card p-2\" id=\"card-task\">
            <div class=\"card-body\">
                <h4 class=\"card-title pe-4\">{$task["title"]}</h4>
            </div>
             <div class=\"card-text form-check\">
                <label class=\"form-check-label h5 m-0\" for=\"task{$task["id"]}\">{$task['done']}</label>
                {$input}
             </div>
             <button type=\"button\" class=\"btn-close position-absolute top-0 end-0 p-2 m-3 bg-secondary bg-opacity-10\" aria-label=\"Delete\" data-bs-toggle=\"modal\" data-bs-target=\"#deleteTask{$task['id']}\"></button>
        </div>";