// script.js

document.getElementById("formCadastroJogo").addEventListener("submit", function(event) {
    event.preventDefault();  // Evita o envio do formulário para processar a validação

    const equipe1 = document.getElementById("equipe1").value.trim();
    const equipe2 = document.getElementById("equipe2").value.trim();
    const modalidade = document.getElementById("modalidade").value.trim();
    const vencedor = document.getElementById("vencedor").value.trim().toUpperCase();

    // Validar se as equipes são iguais
    if (equipe1 === equipe2) {
        alert("Erro: Não é permitido que as duas equipes sejam a mesma turma.");
        return;  // Impede o envio do formulário
    }

    // Validar se todos os campos estão preenchidos
    if (!equipe1 || !equipe2 || !modalidade || (vencedor !== "EQUIPE 1" && vencedor !== "EQUIPE 2")) {
        alert("Por favor, preencha todos os campos corretamente e escolha um vencedor válido ('Equipe 1' ou 'Equipe 2').");
        return;
    }

    // Se tudo estiver válido, o formulário pode ser enviado
    this.submit();  // Envia o formulário para processamento
});