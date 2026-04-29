<form class="d-flex ms-auto" role="search" id="search_bar">
    <div id="spinner-search" class="spinner-border" role="status" style="display:none;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <span id="message" class="d-flex align-items-center me-2" style="display:none;"></span>
    <input id="search_task_title" type="text" class="form-control me-2" placeholder="Search for tasks by title" style="width:30vw;">
    <button type="button" class="btn btn-secondary d-flex align-items-center" id="search_bar_button" onclick="searchBarEvent()">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
        </svg>
    </button>
</form>