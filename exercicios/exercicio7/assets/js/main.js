const signinEmail = document.getElementById("signinEmail");
const signinName = document.getElementById("signinName");
const signinPassword = document.getElementById("signinPassword");

const loginEmail = document.getElementById("loginEmail");
const loginPassword = document.getElementById("loginPassword");

const errorSpan = document.getElementById("error");
const infoSpan = document.getElementById("info");
const pError = document.querySelector("p.error");
const inputs = document.getElementsByTagName("input");

const signinInputs = {
  email: 0,
  name: 0,
  password: 0,
};
const loginInputs = {
  email: 0,
  password: 0,
};

async function deleteTaskEvent(task_ID) {
  const card_task = document.getElementById("card-task");
  const spinner = document.getElementById("spinner-modal" + task_ID);
  const modal = bootstrap.Modal.getOrCreateInstance("#deleteTask" + task_ID);

  try {
    spinner.style.display = "block"; // mostra o icone de carregamento
    const request = await fetch("delete_task.php", {
      method: "POST",
      body: new URLSearchParams({ deleteTaskID: task_ID }),
      headers: new Headers({
        "Content-Type": "application/x-www-form-urlencoded",
      }),
    });
    if (!request.ok) throw new Error(`Response status: ${request.status}`);

    modal.hide(); // esconde o modal
    spinner.style.display = "none"; // icone de carregamento é escondido
    window.location.reload(); // recarrega a página

  } catch (error) {
    console.error(error.message);
  }
}

async function addTaskEvent() {
  const span_message = document.createElement("span"); // cria o elemento HTML span
  const spinner = document.getElementById("spinner-modal");
  const footer_modal = spinner.parentElement;
  const addTaskName = document.getElementById("task_name");
  const modal = bootstrap.Modal.getOrCreateInstance("#addTask");

  if (isInputEmpty(addTaskName)) { 
    if (document.getElementById("error_message") != null) {return} // se tiver a error_message, não fica exibindo denovo 
    span_message.setAttribute("class", "error"); // <span class="error">
    span_message.id = "error_message"; // <span class="error" id="error_message">
    span_message.innerHTML = "You must type an valid task name"; // <span class="error" id="error_message">You must...</span>
    footer_modal.appendChild(span_message); // adiciona o elemento span na mesma div que os botões de 'Close' e 'Add task' estão
  } else {
    if (document.getElementById("error_message") == null) { // se não tiver error_message, procede com o código
    } else {
      document.getElementById("error_message").style.display = "none"; // se tiver error_message, apaga ele
    }
    try {
      spinner.style.display = "block"; // mostra o icone de carregamento
      const request = await fetch("add_task.php", {
        method: "POST",
        body: new URLSearchParams({ addTaskName: addTaskName.value }),
        headers: new Headers({
          "Content-Type": "application/x-www-form-urlencoded",
        }),
      });
      if (!request.ok) throw new Error(`Response status: ${request.status}`);

      spinner.style.display = "none"; // icone de carregamento é escondido
      addTaskName.value = ""; // esvazia o input de addTask
      modal.hide(); // esconde o modal
      window.location.reload(); // recarrega a página
    } catch (error) {
      console.error(error.message);
    }
  }
}

function checkFormInputs(formInput_object) { // percorre o objeto de inputs e verifica se tem algum valor ou nao. true|false
  Object.values(inputs).forEach(
    (value) => (formInput_object[value.name] = isInputEmpty(value)),
  );
}

function isInputEmpty(input) { // verifica se input é vazio/null ou tem espaços. true|false
  return input.value.trim().length == 0 ? true : false;
}

function showError(message) { // função especifíca para os forms em Login e SignIn
  errorSpan.classList.add("error");
  errorSpan.innerHTML = message;
  errorSpan.style.display = "none" ? "block" : "none";
}

function showMessage(message) { // função especifíca para os forms em Login e SignIn
  infoSpan.innerHTML = message;
  infoSpan.style.display = "none" ? "block" : "none";
}

function submitForm(form) { // verifica tipo de form, checa seus inputs e valida email, retorna true depois se tiver tudo certo
  errorSpan.style.display = "none"; // limpa mensagens se houver antes
  infoSpan.style.display = "none"; // limpa mensagens se houver antes

  if (form == "signin") {
    checkFormInputs(signinInputs);
    if (signinInputs.email && signinInputs.name && signinInputs.password) {
      showError("Please don't leave the fields blank");
      return false;
    } else if (signinInputs.email) {
      showError("Please type an email");
      return false;
    } else if (!validateEmail(signinEmail.value)) {
      // regex funcionando direitinho, com exceção que ele deixa passar o email com um espaço inicial?????
      showError("Please type correctly an email");
      return false;
    } else if (signinInputs.name) {
      showError("Please type an name");
      return false;
    } else if (signinInputs.password) {
      showError("Please type an password");
      return false;
    } else {
      errorSpan.style.display = "none";
      return true;
    }
  } else if (form == "login") {
    checkFormInputs(loginInputs);
    if (loginInputs.email && loginInputs.password) {
      showError("Please type your email and password");
      return false;
    } else if (loginInputs.email) {
      showError("Please type your email");
      return false;
    } else if (!validateEmail(loginEmail.value)) {
      showError("Please type correctly an email");
      return false;
    } else if (loginInputs.password) {
      showError("Please type your password");
      return false;
    } else {
      errorSpan.style.display = "none";
      showMessage("Sending login data...");
      return true;
    }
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
    .replace(/!/g, "&excl;");
}

document.getElementById("task_name").addEventListener("keydown", (e) => { // específico pro input do addTask, detectar o Enter
  if (e.key == "Enter") {
    addTaskEvent();
  }
});
