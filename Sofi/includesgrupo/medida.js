let med1= parseFloat(prompt("Ingrese su unidad de medida en centimetros"));
let medida=prompt("Ingrese el tipo de medida el que desea convertir a pulgadas, kilometros, metros o pies");
switch (medida) {
    case ("pulgadas"):
        let medt = med1/2.54;
        console.log("La unidad de medidas ingresada en pulgadas es",medt);
        break;
        case("kilometros"):
        let medk = med1/100000;
        console.log("La unidad de medidas ingresada en kilometros es",medk);
        break;
        case("metros"):
        let medm = med1/100;
        console.log("La unidad de medidas ingresada en metros es",medm);
        break;
        case("pies"):
        let medpie = med1/30.48;
        console.log("La unidad de medidas ingresada en pies es",medpie);
        break;
        default:
            console.log("Ingrese datos validos");
            break;
}