<div class="dropstart">
    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-funnel" viewBox="0 0 16 16">
            <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5zm1 .5v1.308l4.372 4.858A.5.5 0 0 1 7 8.5v5.306l2-.666V8.5a.5.5 0 0 1 .128-.334L13.5 3.308V2z" />
        </svg>
    </button>
    <ul class="dropdown-menu" id="dropdown-filter">
        <div class="form-check">
            <div class="form-check mx-2">
                <input class="form-check-input" type="radio" name="filter" value="todas" id="filterTodas" checked>
                <label class="form-check-label" for="filterTodas">
                    Todas
                </label>
            </div>
            <div class="form-check mx-2">
                <input class="form-check-input" type="radio" name="filter" value="pendentes" id="filterPendentes">
                <label class="form-check-label" for="filterPendentes">
                    Pendentes
                </label>
            </div>
            <div class="form-check mx-2">
                <input class="form-check-input" type="radio" name="filter" value="concluidas" id="filterConcluidas">
                <label class="form-check-label" for="filterConcluidas">
                    Concluídas
                </label>
            </div>
        </div>
    </ul>
</div>