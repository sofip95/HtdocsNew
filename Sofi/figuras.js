let figura=prompt("Ingrese la figura");
let base =parseFloat(pormpt("Ingrese la base"));
let altura= parseFloat(pormpt("Ingrese la altura"));
switch(figura){
    case"triangulo":
    let areaTriangulo = base * altura/2
    console.log("Area triangulo es",areaTriangulo);
    break;
    case"rectangulo":
    let areaRectangulo = base * altura
    console.log("Area rectangulo es",areaRectangulo);
    break;
}