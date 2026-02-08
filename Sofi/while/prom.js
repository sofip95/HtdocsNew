let n;
let cont=0;
let s=0;
while(true){
n = parseFloat(prompt("Digite los numeros a los que se le va a sacar el promedio ( para ver el promedio digite 0 )"))
if(n==0){
break;
}
s=s+n;
cont++
}
let promedio=s/cont;
console.log("El promedio de los numeros ingresados es:",promedio);