document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.getElementById("sidebar");
  const toggleBtn = document.getElementById("toggleBtn");

  if (toggleBtn) {
    toggleBtn.addEventListener("click", function () {
      sidebar.classList.toggle("collapsed");

      if (sidebar.classList.contains("collapsed")) {
        localStorage.setItem("sidebarCollapsed", "true");
      } else {
        localStorage.setItem("sidebarCollapsed", "false");
      }
    });
  }

  const sidebarCollapsed = localStorage.getItem("sidebarCollapsed");
  if (sidebarCollapsed === "true") {
    sidebar.classList.add("collapsed");
  }

  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0";
      setTimeout(() => {
        alert.remove();
      }, 300);
    }, 5000);
  });

  const deleteLinks = document.querySelectorAll(".btn-delete");
  deleteLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      if (!confirm("Tem certeza que deseja excluir este registro?")) {
        e.preventDefault();
      }
    });
  });
});

function maskCPF(input) {
  let value = input.value.replace(/\D/g, "");
  value = value.replace(/(\d{3})(\d)/, "$1.$2");
  value = value.replace(/(\d{3})(\d)/, "$1.$2");
  value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
  input.value = value;
}

function maskCNPJ(input) {
  let value = input.value.replace(/\D/g, "");
  value = value.replace(/^(\d{2})(\d)/, "$1.$2");
  value = value.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
  value = value.replace(/\.(\d{3})(\d)/, ".$1/$2");
  value = value.replace(/(\d{4})(\d)/, "$1-$2");
  input.value = value;
}

function maskTelefone(input) {
  let value = input.value.replace(/\D/g, "");
  if (value.length <= 10) {
    value = value.replace(/(\d{2})(\d)/, "($1) $2");
    value = value.replace(/(\d{4})(\d)/, "$1-$2");
  } else {
    value = value.replace(/(\d{2})(\d)/, "($1) $2");
    value = value.replace(/(\d{5})(\d)/, "$1-$2");
  }
  input.value = value;
}

function maskCEP(input) {
  let value = input.value.replace(/\D/g, "");
  value = value.replace(/^(\d{5})(\d)/, "$1-$2");
  input.value = value;
}

document.addEventListener("DOMContentLoaded", function () {
  const cpfInputs = document.querySelectorAll('input[name="cpf"]');
  cpfInputs.forEach((input) => {
    input.addEventListener("input", () => maskCPF(input));
  });

  const cnpjInputs = document.querySelectorAll('input[name="cnpj"]');
  cnpjInputs.forEach((input) => {
    input.addEventListener("input", () => maskCNPJ(input));
  });

  const telefoneInputs = document.querySelectorAll('input[name="telefone"]');
  telefoneInputs.forEach((input) => {
    input.addEventListener("input", () => maskTelefone(input));
  });

  const cepInputs = document.querySelectorAll('input[name="cep"]');
  cepInputs.forEach((input) => {
    input.addEventListener("input", () => maskCEP(input));
  });
});
