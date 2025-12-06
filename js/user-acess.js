document.getElementById("form-signin").addEventListener("submit", function(event) {
    event.preventDefault();
    
    // Coletar dados do formulário
    const formData = {
        RealName: document.getElementById("RealName").value,
        NomeUsuario: document.getElementById("Username").value,
        Email: document.getElementById("Email").value,
        Telefone: document.getElementById("Telefone").value,
        Senha: document.getElementById("Senha").value,
        step: document.querySelector('input[name="step"]:checked')?.value
    };

    // Validações do cliente
    const resultado = document.getElementById("resultadoCadastro");
    if (formData.step !== "EF" && formData.step !== "EM" && formData.step !== "Others") {
        resultado.textContent = "Por favor, selecione um nível de ensino.";
        resultado.style.color = "red";
        return;
    }

    // Enviar via AJAX
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "cadastroUsuario.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    xhr.onload = function() {
        try {
            const response = JSON.parse(xhr.responseText);
            resultado.textContent = response.message;
            resultado.style.color = response.success ? "green" : "red";
            
            if (response.success) {
                document.getElementById("form-signin").reset();
                // Redirecionar após 2 segundos
                setTimeout(() => {
                    window.location.href = "login.html";
                }, 2000);
            }
        } catch (e) {
            resultado.textContent = "Resposta inválida do servidor.";
            resultado.style.color = "red";
            console.error("Erro ao parsear JSON:", e, "Resposta:", xhr.responseText);
        }
    };
    
    xhr.onerror = function() {
        resultado.textContent = "Erro de conexão com o servidor.";
        resultado.style.color = "red";
    };
    
    // Converter objeto para parâmetros URL
    const params = Object.keys(formData)
        .map(key => `${encodeURIComponent(key)}=${encodeURIComponent(formData[key])}`)
        .join('&');
    
    xhr.send(params);
});