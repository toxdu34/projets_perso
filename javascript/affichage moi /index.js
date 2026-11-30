const b1 = document.getElementById("btn-1A");
const b2 = document.getElementById("btn-1B");
const b3 = document.getElementById("btn-1C");
let res=0;

const unjunf = document.getElementById("site1")
  const P1 = document.getElementById("P1J1F");
  const C1 = document.getElementById("C1J1F");
  const m1 = document.getElementById("merci1");



b1.addEventListener("mouseenter", () => {
  b1.classList.toggle("bonneRep");
 
});

b2.addEventListener("click", () => {
  b2.classList.toggle("mauvaiseRep");
  open("https://la-permaculture-au-jardin.alwaysdata.net/");
});

b3.addEventListener("click", () => {
  b3.classList.toggle("mauvaiseRep");
  open("./FILM.sqlite");
  
});
let Click1=0
unjunf.addEventListener("click",() =>{
  open("https://recherche-stream.fr/")
  if(Click1<1){
    Click1+=1    
    
    P1.style.visibility="Visible";
    C1.style.visibility= "Visible";
    console.log(Click1);
    
  }
})

let VoteSite1=5
P1.addEventListener("click",() => {
  VoteSite1+=1
  console.log("pou")
  unjunf.stopPropagation();
});

C1.addEventListener("click",() => {
  VoteSite1-=1
  console.log("conte")
});

[ P1, C1 ].forEach(function(element) {
  element.addEventListener("click",() =>{
   console.log(VoteSite1)
    C1.style.visibility = "hidden";
    P1.style.visibility = "hidden";
    m1.style.visibility="visible";
  })
});