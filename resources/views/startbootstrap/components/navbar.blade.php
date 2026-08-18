{{-- Menu superior compartilhado pelas páginas do template. --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container px-lg-5">
        {{-- Nome/marca do projeto; troque o texto e o href quando definir a identidade final. --}}
        <a class="navbar-brand" href="#!">Start Bootstrap</a>

        {{-- Botão exibido em telas pequenas para abrir/fechar os links do menu. --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
                class="navbar-toggler-icon"></span></button>

        {{-- Lista de links alinhada à direita em telas médias/grandes. --}}
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="#!">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#!">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#!">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>
