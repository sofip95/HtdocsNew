let num = Number(prompt("Ingrese un numero"));
if (num%3==0 ){
    if(num%5==0){
        console.log("el numero",num, "es divisible por 5 y 3");
    }else{
        console.log ("el numero",num,"no se puede dividir por 5 pero si por 3");
    }
}else{
    console.log("el numero",num,"no es divisible por 3 pero si por 5") 
}