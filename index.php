<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color: #faf3e0;"> <!-- cor de fundo -->
    <nav class="navbar navbar-expand-lg" style="background-color: #003366;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" style="color: #faf3e0; font-family: 'Lora', serif; font-weight: 600;">EXatas</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <!-- Links da navbar -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#" style="color: #faf3e0;">Home</a>
                    </li>

                    <!-- Cadastros -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #faf3e0;">
                            Cadastros
                        </a>
                        <ul class="dropdown-menu" style="background-color: #003366;">
                            <li><a class="dropdown-item" href="#" style="color: #faf3e0;">Cadastro de Aulas</a></li>
                            <li><a class="dropdown-item" href="#" style="color: #faf3e0;">Cadastro de Professores</a></li>
                            <li><a class="dropdown-item" href="#" style="color: #faf3e0;">Aulão ENEM</a></li>
                        </ul>
                    </li>
                </ul>

                <!-- Formulário de busca -->
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Pesquisar" aria-label="Search" />
                    <button class="btn btn-outline-light" type="submit">Buscar</button>
                </form>
            </div>
        </div>
    </nav>
    <style>
        .carousel-item img {
            height: 400px;
            width: 100%;
            object-fit: cover;
            object-position: center;
        }
    </style>
    <div class="container">
        <div class="row">
            <div id="carouselExample" class="carousel slide mt-3">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/aulao_enem_propaganda.png" class="d-block w-100" alt="Aulão ENEM Propaganda">
                    </div>
                    <div class="carousel-item">
                        <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/aulas_particulares3.png" class="d-block w-100" alt="Aulas Particulares">
                    </div>
                    <div class="carousel-item">
                        <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/matematica.png" class="d-block w-100" alt="Matemática">
                    </div>
                    <div class="carousel-item">
                        <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/quimica.png" class="d-block w-100" alt="Química">
                    </div>
                    <div class="carousel-item">
                        <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/fisica (2).png" class="d-block w-100" alt="Física">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="col-4 mt-4">
                <div class="card" style="width: 20rem;">
                    <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/4vagas.png" class="card-img-top" alt="..." style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title">AULÃO ENEM</h5>
                        <p class="card-text">Exclusivo para escolas públicas</p>
                        <a href="#" class="btn" style="background-color:#003366; color:#faf3e0;">Inscreva-se</a>
                    </div>
                </div>
            </div>
            <div class="col-4 mt-4">
                <div class="card" style="width: 20rem;">
                    <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/dicas_valiosas.png" class="card-img-top" alt="..." style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title">AULAS PARTICULARES</h5>
                        <p class="card-text">Venha ser o primeiro de sua turma!</p>
                        <a href="#" class="btn" style="background-color:#003366; color:#faf3e0;">Inscreva-se</a>
                    </div>
                </div>
            </div>
            <div class="col-4 mt-4">
                <div class="card" style="width: 20rem;">
                    <img src="/Cadastro_Aulas_Particulares_Aulao_Enem/imagem/professores.png" class="card-img-top" alt="..." style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title">PROFESSORES</h5>
                        <p class="card-text">Venha fazer parte do nosso time!</p>
                        <a href="#" class="btn" style="background-color:#003366; color:#faf3e0;">Inscreva-se</a>
                    </div>
                </div>
            </div>
        </div>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <footer class="text-center mt-5 p-3" style="background-color: #003366;">
            <p style="margin: 0; font-family: 'Roboto', sans-serif; font-size: 1.1rem; color: #faf3e0;">
                <i class="fab fa-whatsapp" style="color: #25d366; font-size: 1.5rem; margin-right: 8px;"></i>
                <a href="https://wa.me/5534998263113" target="_blank" style="text-decoration: none; color: #faf3e0;">
                    (34) 99826-3113
                </a>
            </p>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>