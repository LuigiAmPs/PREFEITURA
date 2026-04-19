function mostrarSenha() {
  const input = document.getElementById("senha");
  const mostrar = document.getElementById("mostrar")
  if (input.type === "password") {
    input.type = "text";   // mostra senha
    mostrar.innerText = "🙈";
  } else {
    input.type = "password"; // esconde senha
    mostrar.innerText = "👁";
  }
}


