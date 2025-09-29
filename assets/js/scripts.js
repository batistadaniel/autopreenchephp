document.addEventListener("DOMContentLoaded", () => {
    const formCad = document.getElementById('formCad');

    if (formCad) {
        formCad.innerHTML = campoAluno() + `
            <button type="submit">Salvar</button>
        `;

        const matriculaInput = document.getElementById("matriculaAluno");
        const nomeInput = document.getElementById("nomeAluno");
        const turmaInput = document.getElementById("turmaAluno");

        // Quando sair do campo matrícula
        matriculaInput.addEventListener("blur", async () => {
            const matricula = matriculaInput.value.trim();

            if (matricula !== "") {
                try {
                    const response = await fetch(`buscar_aluno.php?matricula=${matricula}`);
                    const dados = await response.json();

                    if (dados.erro) {
                        nomeInput.value = "";
                        turmaInput.value = "";
                        alert(dados.erro);
                    } else {
                        nomeInput.value = dados.nome;
                        turmaInput.value = dados.turma;
                    }
                } catch (e) {
                    console.error("Erro ao buscar aluno:", e);
                }
            }
        });
    }
});
