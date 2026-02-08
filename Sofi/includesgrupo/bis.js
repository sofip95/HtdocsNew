let an = Number(prompt("Ingrese el año"));
switch(true){
case(an%4==0):
        console.log("El año",an,"el bisiesto");
    break;
    case(an%100!=0):
        console.log("el año",an,"no es bisiesto");
    break;
}