let n=parseInt(prompt("Ingrese un numero"));
let cont=0;
let cn = 0;

while(cont<=n){
  if(cont%2!=0 ) {
    console.log(cont,", es impar");
    cn++;
  }
  cont++;

}
console.log("La cantidad de numeros impares es:",cn);