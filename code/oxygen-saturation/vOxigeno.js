function verificar() {
  var nivelOxigeno = document.getElementById("valorSigno").value;
  var resultado = document.getElementById("resultado");
  if (nivelOxigeno < 85) {
    alert(
      "Hipoxia grave, los valores se encuentran fuera del rango, favor de consultar con su médico.",
    );
  } else if (nivelOxigeno >= 86 && nivelOxigeno <= 90) {
    alert(
      "Hipoxia moderada, los valores se encuentran fuera del rango, favor de consultar con su médico.",
    );
  } else if (nivelOxigeno >= 91 && nivelOxigeno <= 94) {
    alert(
      "Hipoxia leve, los valores se encuentran fuera del rango, favor de consultar con su médico.",
    );
  } else if (nivelOxigeno >= 95 && nivelOxigeno <= 100) {
    alert("Nivel de oxigenación normal, ¡sigue así!");
  } else {
    alert("Por favor, ingrese un valor válido.");
  }
}
