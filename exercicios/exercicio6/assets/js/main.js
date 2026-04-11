const signinEmail = document.getElementById("signinEmail");
const signinName = document.getElementById("signininputName");
const signinPassword = document.getElementById("signinPassword");
const loginName = document.getElementById("loginName");
const loginPassword = document.getElementById("loginPassword");
const errorSpan = document.getElementById("error");
const infoSpan = document.getElementById("info");
const inputs = document.getElementsByTagName("input");

const signinInputs = {
  email: 0,
  name: 0,
  password: 0,
};
const loginInputs = {
  name: 0,
  password: 0,
};

// const signinFields = {
//   email: null,
//   name: null,
//   password: null,
// };

// function checkInputs() {
//   // Object.values(signinFields).forEach((value=>console.log(isInputEmpty())));
//   Object.values(inputs).forEach(
//     (value) => (signinFields[value.name] = isInputEmpty(value)),
//   ); // pega os valores do objeto 'inputs', transforma em array, pra cada elemento do 'inputs' ele altera as chaves do 'signinFields' informando se é um input vazio ou nao
// }

function checkInputs(form) {
  Object.values(inputs).forEach(
    (value) => (form[value.name] = isInputEmpty(value)),
  );
}

function isInputEmpty(input) {
  return input.value.length == 0 ? true : false;
}

function showError(message) {
  errorSpan.classList.add("error");
  errorSpan.innerHTML = message;
  errorSpan.style.display = "none" ? "block" : "none";
}

function showMessage(message) {
  infoSpan.innerHTML = message;
  infoSpan.style.display = "none" ? "block" : "none";
}

function submitForm(form) {
  errorSpan.style.display = "none";
  infoSpan.style.display = "none";

  if (form == "signin") {
    checkInputs(signinInputs);
    if (signinInputs.email && signinInputs.name && signinInputs.password) {
      showError("Please don't leave the fields blank");
      return false;
    } else if (signinInputs.email) {
      showError("Please type an email");
      return false;
    } else if (!validateEmail(signinEmail.value)) { // regex funcionando direitinho, com exceção que ele deixa passar o email com um espaço inicial?????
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
      showMessage(
        "Calma, tá tudo certinho só falta o servidor verificar isso :)",
      );
      return false; // mudar isso aqui, pro PHP aceitar os dados
    }
  } else if (form == "login") {
    checkInputs(loginInputs);
    if (loginInputs.name && loginInputs.password) {
      showError("Please type your name and password");
      return false;
    } else if (loginInputs.name) {
      showError("Please type your name");
      return false;
    } else if (loginInputs.password) {
      showError("Please type your password");
      return false;
    } else {
      errorSpan.style.display = "none";
      showMessage("Sending login data...");
      return false; // mudar isso aqui, pro PHP aceitar os dados
    }
  }
}

function validateEmail(email) {
  // regex encontrado-> https://regex101.com/r/SOgUIV/2
  return email.match(/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/) == null ? false : true;
}

function sanitizeInput(input) {
  return input
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;")
    .replace(/!/g, "&excl;");
}
