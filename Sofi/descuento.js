let precio = parseFloat(prompt("Ingrese el precio"));
let desc = parseInt(prompt("Ingrese el descuento"));
switch(desc){
    case 10:
        console.log("Descuento:", precio - precio*0.1);
        break;
        case 20:
        console.log("Descuento:", precio - precio*0.2);
        break;
        case 30:
        console.log("Descuento:", precio - precio*0.3);
        break;
        case 40:
        console.log("Descuento:", precio - precio*0.4);
        break;
        case 50:
        console.log("Descuento:", precio - precio*0.5);
        break;
        case 60:
        console.log("Descuento:", precio - precio*0.6);
        break;
        case 70:
        console.log("Descuento:", precio - precio*0.7);
        break;
        case 80:
        console.log("Descuento:", precio - precio*0.8);
        break;
        case 90:
        console.log("Descuento:", precio - precio*0.9);
        break;
        default:
            console.log("Ingrese un descuento válido");
}