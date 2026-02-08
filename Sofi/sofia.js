let usu=prompt("Ingrese su nombre de ususario:");
let email=prompt("Ingrese su email");
let ide=Number(prompt("Ingrese su número de identificacion"));
if(true){
    if(email.includes("@")) {
        console.log(usu," email valido");
        if(idelenght=>5&& ide<=10){
            console.log(usu," numero de identificacion valido");
        }
        else{
            console.log(usu," el numero de identificacion no es valido");
        }
        }
        else{
            console.log(usu," el email no es valido");
        }
}
else{
    console.log(usu," email e identificacion incorrectos");
}