let cont = 0;
let cant=0;
while (cont<=100) {
    if(cont%6===0){
        console.log(cont,", es multiplo de 6");
        cant++
    }
cont++;
}
console.log("La cantidad de multiplos es:",cant);