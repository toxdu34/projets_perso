// Juste le fond
//document.querySelector('h4').style.background="yellow";

//const baliseHTML = document.querySelector("h4");

//console.log(baliseHTML);

//baliseHTML.style.background = "red";

// Click

const questionContainer = document.querySelector(".click-event"); //en css donc mettre le .
const btn1 = document.querySelector("#btn-1"); // #=id
const btn2 = document.getElementById("btn-2");
const response = document.querySelector("p");
console.log(response);

questionContainer.style.borderRadius = "50px";

questionContainer.addEventListener("click", () => {
  questionContainer.classList.toggle("question-click"); //direct le nom de la classe
}); // ou add

btn1.addEventListener("click", () => {
  response.classList.add("show-response");
});

btn2.addEventListener("click", () => {
  response.style.background = "red";
  response.style.visibility = "visible";
});
// #id > .classe > baliseHTML

//--------------------------------------------------------
// Key press

const keypressContainer = document.querySelector(".keypress");
const key = document.getElementById("key");

document.addEventListener("keypress", () => {
  console.log("yes");
});
