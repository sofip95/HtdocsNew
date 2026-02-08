const opciones = ["Opción 1", "Opción 2", "Opción 3", "Salir"];

console.log("Opcion 1");
console.log("Opcion 2");
console.log("Opcion 3");
console.log("Opcion 4 (Salir)");


  seleccion = parseInt(prompt("Ingrese el número de su selección:"));

 
  switch (seleccion) {
    case 0:
      console.log("Ha seleccionado la Opción 1");
      break;
    case 1:
      console.log("Ha seleccionado la Opción 2");
      break;
    case 2:
      console.log("Ha seleccionado la Opción 3");
      break;
      case 3:
      console.log("Ha seleccionado la Opción 1");
      break;
    case 4:
      console.log("Saliendo del programa...");
      break;
    default:
      console.log("Selección inválida. Intente nuevamente.");
  }