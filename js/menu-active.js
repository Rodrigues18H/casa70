/**
 * Script para destacar o link ativo no menu sidebar
 * Detecta automaticamente a página atual e adiciona classe 'active'
 */
document.addEventListener("DOMContentLoaded", function () {
  // Obter o nome do arquivo atual (ex: clientes.php)
  var currentPage = window.location.pathname.split("/").pop();

  // Se não houver página (raiz), usa index.php
  if (
    currentPage === "" ||
    currentPage === "admin" ||
    currentPage === "admin/"
  ) {
    currentPage = "index.php";
  }

  // Procurar todos os links do sidebar
  var sidebarLinks = document.querySelectorAll(".sidebar a");

  sidebarLinks.forEach(function (link) {
    // Obter o href do link
    var href = link.getAttribute("href");

    // Comparar com a página atual (ignora protocolo e domínio)
    if (
      href === currentPage ||
      href === "./" + currentPage ||
      href.endsWith(currentPage)
    ) {
      // Adicionar classe active
      link.classList.add("active");
    }
  });
});
