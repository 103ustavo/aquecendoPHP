const signinEmail = document.getElementById("signinEmail");
const signinName = document.getElementById("signinName");
const signinPassword = document.getElementById("signinPassword");
const formSignin = document.getElementById("formSignin");

const loginEmail = document.getElementById("loginEmail");
const loginPassword = document.getElementById("loginPassword");
const formLogin = document.getElementById("formLogin");

const messageSpan = document.getElementById("message");
const inputs = document.getElementsByTagName("input");
const logoutButton = document.getElementById("logout_button");
const searchBarButton = document.getElementById("search_bar_button");
const searchBar = document.getElementById("search_bar");
const body = document.querySelector("body");
let tasks_area = document.getElementById("tasks-area");

const signinInputs = {
  email: 0,
  name: 0,
  password: 0,
};
const loginInputs = {
  email: 0,
  password: 0,
};

let tasksToCheck = [];
let IsTasksBeenSearched = false;

async function sendRequestToPHP(url, data) {
  return await fetch(url, {
    method: "POST",
    body: new URLSearchParams(data),
    headers: new Headers({
      "Content-Type": "application/x-www-form-urlencoded",
    }),
  });
}

async function getAllTasks() {
  try {
    const response = await sendRequestToPHP("api/get_tasks.php", {
      getAllTasks: true,
    });
    if (!response.ok) throw new Error(`Response status: ${response.status}`);
    const result = await response.json();
    hideTasks();
    showSearchedTasks(result);
    IsTasksBeenSearched = false;
  } catch (error) {
    console.error(error);
  }
}

async function deleteTaskEvent() {
  const task_ID =
    document.getElementById("deleteTask").attributes["data-id"].value;
  const spinner = document.getElementById("spinner-delete-task");
  const modal = bootstrap.Modal.getOrCreateInstance("#deleteTask");
  console.log(task_ID);
  try {
    spinner.style.display = "block"; // mostra o icone de carregamento

    const response = await sendRequestToPHP("api/delete_task.php", {
      deleteTaskID: task_ID,
    });
    if (!response.ok) throw new Error(`Response status: ${response.status}`);

    modal.hide(); // esconde o modal
    spinner.style.display = "none"; // icone de carregamento é escondido
    window.location.reload(); // recarrega a página
  } catch (error) {
    console.error(error);
  }
}

async function addTaskEvent() {
  const span_message = document.createElement("span"); // cria o elemento HTML span
  const spinner = document.getElementById("spinner-add-task");
  const footer_modal = spinner.parentElement;
  const addTaskName = document.getElementById("task-name");
  const modal = bootstrap.Modal.getOrCreateInstance("#addTask");
  if (isInputEmpty(addTaskName)) {
    if (document.getElementById("error_message") != null) {
      return;
    } // se tiver a error_message, não fica exibindo denovo

    span_message.setAttribute("class", "error");
    span_message.id = "error_message";
    span_message.innerHTML = "You must type an valid task name";
    footer_modal.appendChild(span_message); // adiciona o elemento span na mesma div que os botões de 'Close' e 'Add task' estão
  } else {
    if (document.getElementById("error_message") == null) {
      // se não tiver error_message, procede com o código
    } else {
      document.getElementById("error_message").style.display = "none"; // se tiver error_message, apaga ele
    }
    try {
      spinner.style.display = "block"; // mostra o icone de carregamento

      const response = await sendRequestToPHP("api/add_task.php", {
        addTaskName: sanitizeInput(addTaskName.value),
      });
      if (!response.ok) throw new Error(`Response status: ${response.status}`);

      spinner.style.display = "none"; // icone de carregamento é escondido
      addTaskName.value = ""; // esvazia o input de addTask
      modal.hide(); // esconde o modal
      window.location.reload(); // recarrega a página
    } catch (error) {
      console.error(error);
    }
  }
}

async function finishTasksEvent() {
  const spinner = document.getElementById("spinner-confirmChanges");
  const modal = bootstrap.Modal.getOrCreateInstance("#confirmChanges");

  try {
    spinner.style.display = "block"; // mostra o icone de carregamento

    const response = await sendRequestToPHP("api/finish_task.php", {
      tasksToCheck: JSON.stringify(tasksToCheck),
    });
    if (!response.ok) throw new Error(`Response status: ${response.status}`);
    const result = await response.json();
    if (!result) showMessage(result, "error");

    modal.hide(); // esconde o modal
    spinner.style.display = "none"; // icone de carregamento é escondido
    tasksToCheck = []; // reseta as tarefas a serem checadas
    window.location.reload(); // recarrega a página
  } catch (error) {
    console.error(error);
  }
}

async function logoutEvent() {
  return await fetch("api/logout.php", {
    method: "POST",
  });
}

async function loginEvent() {
  const data = new FormData(formLogin);
  data.append("login_button", "submitted");

  const response = await sendRequestToPHP("api/login.php", data);
  if (!response.ok) throw new Error(`Response status: ${response.status}`);

  let resultJson = await response.json();
  if (resultJson.status == 404) showMessage(resultJson.message, "error");
  if (resultJson.status == 200)
    window.location.replace(resultJson.redirect_url);
}

async function signinEvent() {
  const data = new FormData(formSignin);
  data.append("signin_button", "submitted");

  const response = await sendRequestToPHP("api/register.php", data);

  if (!response.ok) throw new Error(`Response status: ${response.status}`);
  let resultJson = await response.json();
  if (resultJson.status == 404) showMessage(resultJson.message, "error");
  if (resultJson.status == 200)
    window.location.replace(resultJson.redirect_url);
}

async function searchBarEvent() {
  // search bar, os valores são o title task e filtros
  event.preventDefault();
  const search_bar_values = searchBar.getElementsByTagName("input");
  const filters = searchBar.getElementsByClassName("form-check-input");
  const searchTaskTitle = search_bar_values["search_task_title"];
  const spinner = document.getElementById("spinner-search");
  const icon_search = document.getElementById("icon-search");
  const message = document.getElementsByClassName("needs-validation");
  const popover = bootstrap.Popover.getOrCreateInstance("#popoverTaskNotFound");
  // verificar o input do search bar, não pode ser vazio e inválido
  if (
    isInputEmpty(searchBar["search_task_title"]) ||
    isInputValid(searchBar["search_task_title"])
  ) {
    searchTaskTitle.classList.add("is-invalid"); // coloca o erro na barra de search
  } else {
    searchTaskTitle.classList.remove("is-invalid"); // tira o erro na barra de search
    icon_search.style.display = "none"; // tira o icone de search
    spinner.style.display = "block"; // mudar spinner pra dentro do botao de submit
    try {
      const response = await sendRequestToPHP("api/search_task.php", {
        searchTaskTitle: sanitizeInput(searchTaskTitle.value),
        filter: getFilter(),
      });
      if (!response.ok) throw new Error(`Response status: ${response.status}`);
      spinner.style.display = "none"; // esconde o spinner
      icon_search.style.display = "block"; // mostra o icone de search
      let result = await response.json();

      if (result.error_result) {
        if (!popover.tip) popover.show();
        else;
      } else {
        popover.hide();
        hideTasks();
        showSearchedTasks(result);
        IsTasksBeenSearched = true;
      }
    } catch (error) {
      console.error(error);
    }
  }
}

async function submitForm(form) {
  messageSpan.style.display = "none"; // limpa mensagens se houver antes

  if (form == "signin") {
    checkFormInputs(signinInputs);
    if (signinInputs.email && signinInputs.name && signinInputs.password) {
      showMessage("Please don't leave the fields blank", "error");
      return false;
    } else if (signinInputs.email) {
      showError("Please type an email");
      return false;
    } else if (!validateEmail(signinEmail.value)) {
      // regex funcionando direitinho, com exceção que ele deixa passar o email com um espaço inicial?????
      showMessage("Please type correctly an email", "error");
      return false;
    } else if (signinInputs.name) {
      showMessage("Please type an name", "error");
      return false;
    } else if (signinInputs.password) {
      showMessage("Please type an password", "error");
      return false;
    } else {
      showMessage("Sending signin data...", "info");
      signinEvent();
    }
  } else if (form == "login") {
    checkFormInputs(loginInputs);
    if (loginInputs.email && loginInputs.password) {
      showMessage("Please type your email and password", "error");
      return false;
    } else if (loginInputs.email) {
      showMessage("Please type your email", "error");
      return false;
    } else if (!validateEmail(loginEmail.value)) {
      showMessage("Please type correctly an email", "error");
      return false;
    } else if (loginInputs.password) {
      showMessage("Please type your password", "error");
      return false;
    } else {
      showMessage("Sending login data...", "info");
      loginEvent();
    }
  }
}

async function editTaskTitleEvent() {
  event.preventDefault();
  const spinner = document.getElementById("spinner-edit-task-title");
  const new_task_title = document.getElementById("new_task_title");
  const task_id = document.getElementById("editTaskTitle").dataset.id;
  const error_message = document.getElementById("error_message_task_title");

  if (isInputEmpty(new_task_title) || isInputValid(new_task_title)) {
    new_task_title.classList.add("is-invalid"); // coloca o erro na barra de search
    return false;
  } else {
    spinner.style.display = "block";
    new_task_title.classList.remove("is-invalid");
    try {
      const response = await sendRequestToPHP("api/edit_task_title.php", {
        newTaskTitle: sanitizeInput(new_task_title.value),
        taskID: task_id,
      });
      if (!response.ok) throw new Error(`Response status: ${response.status}`);
      spinner.style.display = "none";
      const result = await response.json();

      if (result.error_message) {
        showMessage(error_message, "error");
      }

      window.location.reload();
    } catch (error) {
      console.error("Edit task title event:", error);
    }
  }
}

function showModalEditTaskTitle(task_ID) {
  const modal = document.getElementById("editTaskTitle");
  const task = document.getElementById("card-task" + task_ID);
  const task_title = task.querySelector("h4").innerText;
  const current_task_title = modal.querySelector("span");

  current_task_title.innerText = task_title;
  modal.setAttribute("data-id", task_ID);
}

function showModalConfirmChanges() {
  const modal_body = document.getElementById("confirmChanges-modal-body");
  const tasksToVerify = document.createElement("span");
  tasksToVerify.id = "confirmChanges-tasks";
  tasksToVerify.style.fontWeight = 600;
  modal_body.append(tasksToVerify);

  tasksToCheck.forEach((i) => {
    if (
      modal_body.innerText.includes(
        document.getElementById("task-title" + i.taskID).innerText,
      )
    ) {
    }
    // se tiver a tarefa exibida no modal, não coloca no span, evitando ficar duplicando o titulo
    else {
      tasksToVerify.innerHTML +=
        document.getElementById("task-title" + i.taskID).innerText + " e ";
      // adicionar cada tarefa e um "e" no meio delas
    }
  });
  tasksToVerify.innerText = tasksToVerify.innerText.slice(0, -2); // tirar o último "e"
}

function updateModalDeleteTask(task_ID) {
  const modal = document.getElementById("deleteTask");
  const task = document.getElementById("card-task" + task_ID);
  const task_title = task.querySelector("h4").innerText;
  const delete_task_title = document.getElementById("delete_task_title");

  delete_task_title.innerText = task_title;
  modal.setAttribute("data-id", task_ID);
}

function showEditTaskTitleIcon(task_title_id) {
  const edit_icon = document.getElementById("edit-task-icon" + task_title_id);
  // edit_icon.style.display = "block";
  edit_icon.style.visibility = "visible";
}

function hideEditTaskTitleIcon(task_title_id) {
  const edit_icon = document.getElementById("edit-task-icon" + task_title_id);
  // edit_icon.style.display = "none";
  edit_icon.style.visibility = "hidden";
}

function showSearchedTasks(tasks_json) {
  tasks_json.forEach((task) => {
    let task_modal = `<div class="modal fade" tabindex=-1 style="display:none;" id="deleteTask">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Delete task</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure, you want to delete <strong>${task.title}</strong>?</p>
            </div>
            <div class="modal-footer">
                <div class="me-auto">
                    <div id="spinner-modal${task.id}" class="spinner-border" role="status" style="display:none;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" name="deleteTask" onclick=deleteTaskEvent()>Delete now</button>
                </form>
            </div>
        </div>
    </div>
</div>`;
    let card = `<div class="card p-2" id="card-task${task.id}">
    <div class="card-body ps-0">
        <div id="edit-task-title" class="d-flex align-items-center" style="width: fit-content;">
            <a id="edit-title" aria-label="Delete" data-bs-toggle="modal" data-bs-target="#editTaskTitle" data-id=${task.id} onmouseenter="showEditTaskTitleIcon(this.attributes['data-id'].value)" onmouseleave="hideEditTaskTitleIcon(this.attributes['data-id'].value)">
                <svg xmlns="http://www.w3.org/2000/svg" id="edit-task-icon${task.id}" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16" style="visibility: hidden;vertical-align:unset !important;pointer-events: none;">
                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                </svg>
            </a>

            <h4 class="card-title ps-2" id="task-title${task.id}" name="${task.id}">
                ${task.title}
            </h4>
        </div>
        <div class="card-text form-check">
            <label class="form-check-label h5 m-0" id="label-task${task.id}" for="task${task.id}">${task.done == 1 ? "Concluída" : "Pendente"}</label>
            <input id="task${task.id}" class="form-check-input task" type="checkbox" ${task.done == 1 ? "checked" : ""}>
        </div>
    </div>
    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-3 bg-secondary bg-opacity-10" aria-label="Delete" data-bs-toggle="modal" data-bs-target="#deleteTask"></button>
</div>`;

    tasks_area.insertAdjacentHTML("afterbegin", card);
    tasks_area.insertAdjacentHTML("afterbegin", task_modal);
  });
}

function hideTasks() {
  document.getElementById("tasks-area").innerHTML = "";
}

function getFilter() {
  const dropdown_filters = document.getElementById("dropdown-filter");
  const filters = dropdown_filters.getElementsByTagName("input");
  for (filter of filters) {
    if (filter.checked) {
      return filter.value;
    }
  }
}

function checkFormInputs(formInput_object) {
  // percorre o objeto de inputs e verifica se tem algum valor ou nao. true|false
  Object.values(inputs).forEach(
    (value) => (formInput_object[value.name] = isInputEmpty(value)),
  );
}

function isInputEmpty(input) {
  // verifica se input é vazio/null ou tem espaços. tem que ser HTMLElement Input
  return input.value.trim().length == 0 ? true : false;
}

function isInputValid(input) {
  let regex = /[`!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/;
  return regex.test(input.value) ? true : false;
}

function showMessage(message, type) {
  // função especifíca para os forms em Login e SignIn
  if (type == "error") {
    messageSpan.classList.add("error");
    messageSpan.innerHTML = message;
    messageSpan.style.display = "none" ? "block" : "none";
  } else if (type == "info") {
    // função específica para os forms em Login e SignIn
    messageSpan.classList.remove("error");
    messageSpan.innerHTML = message;
    messageSpan.style.display = "none" ? "block" : "none";
  } else {
  }
}

function validateEmail(email) {
  // regex encontrado-> https://regex101.com/r/SOgUIV/2
  return email.match(/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/) ==
    null
    ? false
    : true;
} // se não estiver em formato de email, retorna false, se estiver em formato de email, retorna true

function sanitizeInput(input) {
  return input
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;")
    .replace(/!/g, "&excl;")
    .replace(/\?/g, "&quest;")
    .replace(/\*/g, "&ast;");
}

/**
 * When the user click on the task he will
 *
 * change the status of the task, if he clicked
 *
 * on "Pendente", will turn to "Concluida" and vice versa
 */
function checkTask(input) {
  try {
    if (!input.checked) {
      input.labels[0].innerText = "Pendente";
      input.checked = false;
    } else {
      input.labels[0].innerText = "Concluída";
      input.checked = true;
    }
  } catch (error) {
    if (error instanceof TypeError) {
      console.error(error);
    } else console.error(error);
  }
}

/**
 * This function will pick all the tasks
 *
 * checkbox inputs and will store if they
 *
 * are checked or not. true|false
 *
 * object "tasksToCheck{}" will be modified
 */
function getCheckedTask(input_task) {
  task = {
    taskID: input_task.id.replace("task", ""),
    checked: input_task.checked,
  };

  let index = tasksToCheck.findIndex((i) => i.taskID == task.taskID);
  if (index != -1) {
    tasksToCheck[index]["checked"] = task["checked"];
  } else {
    tasksToCheck.push(task);
  }
}

function hoverTaskTitle(tasks_titles) {
  for (let task of tasks_titles) {
    task.addEventListener("mouseenter", (event) => {
      showEditTaskTitleIcon(event.target.children[1].attributes.name.value);
    });
    task.addEventListener("mouseleave", (event) => {
      hideEditTaskTitleIcon(event.target.children[1].attributes.name.value);
    });
  }
}
if (window.location.pathname.includes("dashboard.php")) {
  const buttonConfirmChanges = document.getElementById("buttonConfirmChanges"); // botão do modal de confirm changes
  const modal_confirm_changes = document.getElementById("confirmChanges");
  const modal_edit_task_title = document.getElementById("editTaskTitle");
  const modal_delete_task = document.getElementById("deleteTask");
  const task_name = document.getElementById("task-name");
  let tasks_titles = body.querySelectorAll("#edit-task-title");
  const new_task_title = document.getElementById("new_task_title");

  body.addEventListener("click", async (event) => {
    if (event.target == logoutButton) {
      if (event.pointerType === "mouse") {
        // caso seja mouse click
        event.preventDefault();
        const response = await logoutEvent();
        if (!response.ok)
          throw new Error(`Response status: ${response.status}`);
        window.location.reload(); // recarrega a página
      } else if (event.pointerType === "touch") {
        // caso seja touch click
        event.preventDefault();
        const response = await logoutEvent();
        if (!response.ok)
          throw new Error(`Response status: ${response.status}`);
        window.location.reload(); // recarrega a página
      } else {
        // se não for um dos dois, talvez seja automatizado
        console.log("logout não permitido");
        event.preventDefault();
      }
    }
    if (event.target.classList.contains("task")) {
      checkTask(event.target); // vai verificar se foi realmente no input, sendo no input ele muda o estado da tarefa
      buttonConfirmChanges.style.display = "block"; // vai mostrar o botao de confirm changes
      getCheckedTask(event.target); // todas as tarefas que o usuario interagiu/checou, vão ficar guardadas
    }
  });

  body.addEventListener("keydown", (event) => {
    if (event.target == task_name) {
      // específico pro input do addTask, detectar o Enter
      if (event.key == "Enter") {
        addTaskEvent();
      }
    }
    if (event.target == searchBar[0]) {
      // específico pro input do searchBar, detectar o Enter
      if (event.key == "Enter") {
        searchBarEvent();
      }
    }
    if (event.target == new_task_title) {
      // específico pro input do searchBar, detectar o Enter
      if (event.key == "Enter") {
        editTaskTitleEvent();
      }
    }
  });

  searchBar.addEventListener("input", (event) => {
    if (IsTasksBeenSearched) {
      if (isInputEmpty(event.target)) getAllTasks();
    }
  });

  // quando modal for ativado, Confirm changes
  modal_confirm_changes.addEventListener("show.bs.modal", () => {
    showModalConfirmChanges();
  });
  // quando modal for ativado, editar task title
  modal_edit_task_title.addEventListener("show.bs.modal", (event) => {
    // console.log(event.relatedTarget.attributes);
    showModalEditTaskTitle(event.relatedTarget.attributes["data-id"].value);
  });
  modal_delete_task.addEventListener("show.bs.modal", (event) => {
    updateModalDeleteTask(event.relatedTarget.parentElement.dataset.id);
  });
}

if (document.getElementById("form-login")) {
  // detectar a tecla Enter, enviar o submit
  formLogin.addEventListener("keydown", (event) => {
    if (event.key == "Enter") {
      submitForm("login");
    }
  });
}

// if (window.location.pathname.includes("signin.php")) {
if (document.getElementById("form-signin")) {
  // detectar a tecla Enter, enviar o submit
  formSignin.addEventListener("keydown", (event) => {
    if (event.key == "Enter") {
      submitForm("signin");
    }
  });
}
