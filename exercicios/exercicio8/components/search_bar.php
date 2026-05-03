<div class="search-bar-div ms-auto d-flex">
    <form class="d-flex needs-validation" role="search" id="search_bar" onsubmit="searchBarEvent()">
        <?php require "filter.php" ?>
        <div class="invalid-feedback">
            Please type an valid title.
        </div>
        <span data-bs-container="body" data-bs-trigger="manual" data-bs-placement="top" data-bs-custom-class="error_popover" data-bs-content="Task was not found" id="popoverTaskNotFound">
            <input id="search_task_title" type="search" class="form-control mx-2" placeholder="Search for tasks by title" style="width:30vw;">
        </span>
        <button type="button" class="btn btn-secondary d-flex align-items-center" id="search_bar_button" onclick="searchBarEvent()">
            <svg id="icon-search" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
            </svg>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" id="spinner-search" style="display: none;"></span>
            <span class="visually-hidden" id="spinner-search" style="display: none;">Loading...</span>
        </button>
    </form>
</div>