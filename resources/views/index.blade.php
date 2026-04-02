<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Encurtador de URL</title>
</head>
<body>

    <div class="principal">
        <h1 class="title-url">ENCURTE SUA URL</h1>   
        <div class="card-input">
            <form action="{{ route('url.store') }}" method="POST">
                @csrf
                <div class="div-form">
                    <label for="url" class="subtitle-url">Insira sua URL aqui: </label><br>
                    <input type="text" placeholder="Ex: https://exmplo.com" class="input-url" name="input_url"><br>

                    <button type="submit" class="btn-enviar-input">Encurtar</button>
                </div>
            </form>
        </div>
        <div class="card-response-url">
                    <br><input type="text" id="url-gerada" class="input-response-url" placeholder="URL encurtada:" value="{{ session('url_pronta') }}" readonly>
                <div class="div-btn-copy-share-response">
                    <button type="button" id="btn-copiar" class="btn-response-input-copiar">Copiar</button>
            </div>
        </div>
    </div>

<script>
    document.getElementById('btn-copiar').addEventListener('click', function() {
        // Seleciona o elemento de input
        const inputUrl = document.getElementById('url-gerada');

        // Copia o conteúdo do input para a área de transferência
        navigator.clipboard.writeText(inputUrl.value).then(() => {
            // Opcional: Mudar o texto do botão para avisar que copiou
            const botao = document.getElementById('btn-copiar');
            const textoOriginal = botao.innerText;
            
            botao.innerText = 'Copiado!';
            botao.style.backgroundColor = '#22c55e'; // Muda para verde (sucesso)

            // Volta ao normal depois de 2 segundos
            setTimeout(() => {
                botao.innerText = textoOriginal;
                botao.style.backgroundColor = ''; // Volta à cor original do CSS
            }, 2000);
        }).catch(err => {
            console.error('Erro ao copiar: ', err);
        });
    });
</script>

</body>
</html>