<?php
    require '../Classes/produto.php';
    $produto = new Produto();
    $produto->conectar("estacio2025", "localhost", "root", "");
    $listaProdutos = $produto->listarProdutos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brasilidade</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../CSS/home.css">
    <link rel="stylesheet" href="../CSS/menu.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../JS/menu.js"></script>

</head>
<body>
    <header>
        <nav id="navbar">
            <img src="../imagem/logobrasilidade.png" alt="logo">
            <ul id="nav_list">
                <li class="nav-item">
                    <a href="#home" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#cardapio" class="nav-link">Novidades</a>
                </li>
                <li class="nav-item">
                    <a href="#depoimentos" class="nav-link">Depoimentos</a>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Login</a>
                </li>
            </ul>
        </nav>
        <button class="mobile-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="mobile-menu">
            <ul class="mobile-nav-list">
                <li class="nav-item"><a href="#home">Home</a></li>
                <li class="nav-item"><a href="#cardapio">Novidades</a></li>
                <li class="nav-item"><a href="#depoimentos">Depoimentos</a></li>
                <li class="nav-item"><a href="login.php">Login</a></li>
            </ul>
        </div>
    </header>

    <main class="content">
        <section class="home" id="home">
            <div class="cta">
            <h4 class="descricao">Sinta, viva e exale sua brasilidade.</h4>
                <h2>Ofertas extraordinaria!!</h2>
                <h1 class="title">
                    Em todos os produtos
                </h1>
                <p class="descricao">
                    Economize mais com cupons de até 70% de desconto!
                </p>
                <div class="cta-buttons">
                    <a href="#cardapio" class="btn-default">Novidades</a>
                    <a href="tel:+5567966666666" class="phone-button" id="phoneButton">
                        <button class="btn-default">
                            <i class="fa-solid fa-phone"></i>
                        </button>
                        <span id="phoneNumber">(67) 9666-6666</span>
                    </a>
                </div>

            </div>
            <div class="banner">
                <img src="../imagem/modelobanner (1).png" alt="Imagem Principal da Loja">
            </div>
        </section>
    </main>
    <section class="cardapio" id="cardapio">
        <h2 class="section-title">Super verão brasilidade</h2>
        <h3 class="section-subtitle">Nossas incríveis Novidades para você</h3>
        <div class="area-cards">
            <?php if(count($listaProdutos) > 0): ?>
                <?php foreach($listaProdutos as $prod): ?>
                    <div class="card" data-id="<?php echo $prod['id_produto']; ?>">
                        <img src="../imagem/logobrasilidade.png" alt="Imagem do Lanche" class="card-imagem" id="img-<?php echo $prod['id_produto']; ?>">
                        <h3 class="card-title"><?php echo $prod['nome']; ?></h3>
                        <span class="card-descricao">
                            <?php echo $prod['descricao']; ?>
                        </span>
                        <div class="card-rate">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                            <span>(<?php echo rand(100, 900); ?>+)</span>
                        </div>
                        <div class="card-price">
                            <h4>R$ <?php echo number_format($prod['valor'], 2, ',', '.'); ?></h4>
                            <button class="btn-default">
                                <i class="fa-solid fa-basket-shopping"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sem-produtos">Nenhum produto disponivel no momento.</p>
            <?php endif; ?>
        </div>
    </section>
    <section class="depoimentos" id="depoimentos">
        <img src="../imagem/indigena.png" alt="Imagem de uma mulher" class="imagem-chef">
        <div class="depoimentos-content">
            <h2 class="section-title">
                Depoimentos
            </h2>
            <h3 class="section-subtitle">
                O que os clientes pensam sobre a brasilidade.
            </h3>
            <div class="area-feedbacks">
                <div class="feedbacks">
                    <img src="../imagem/rafael.png" alt="" class="imagem-avatar">
                    <div class="feedback-content">
                        <p>
                            Rafael Phyton
                            <span>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </p>
                        <p>
                            As peças são modernas, confortáveis e cheias de personalidade. Recebi vários elogios quando usei minha camiseta com estampa de ariranha
                        </p>
                    </div>
                </div>
                <div class="feedbacks">
                    <img src="../imagem/will.png" alt="" class="imagem-avatar">
                    <div class="feedback-content">
                        <p>
                            Will
                            <span>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </p>
                        <p>
                            Super divei com as peças do verão brasilidade
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer-itens">
            <span class="copyright">
                &copy 2025 Ygor Ximenes
            </span>
            <div class="social-media-buttons">
                <a href="" id="whatsappFooter" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.instagram.com/ygor.ximenes.3/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.linkedin.com/in/ygor-eduardo-189238217//" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(function(card) {
                const id = card.getAttribute('data-id');
                const imagem = localStorage.getItem('produto_img_' + id);
                if (imagem) {
                    const imgElement = document.getElementById('img-' + id);
                    if (imgElement) {
                        imgElement.src = imagem;
                    }
                }
            });

            const whatsappSalvo = localStorage.getItem('whatsapp_loja');
            const numeroPadrao = '5567966666666';
            const numero = whatsappSalvo || numeroPadrao;

            const ddd = numero.substring(2, 4);
            const parte1 = numero.substring(4, 9);
            const parte2 = numero.substring(9);
            const numeroFormatado = '(' + ddd + ') ' + parte1 + '-' + parte2;

            const phoneButton = document.getElementById('phoneButton');
            const phoneNumber = document.getElementById('phoneNumber');
            if (phoneButton && phoneNumber) {
                phoneButton.href = 'tel:+' + numero;
                phoneNumber.textContent = numeroFormatado;
            }

            const whatsappFooter = document.getElementById('whatsappFooter');
            if (whatsappFooter) {
                whatsappFooter.href = 'https://wa.me/' + numero;
            }
        });
    </script>
</body>
</html>
