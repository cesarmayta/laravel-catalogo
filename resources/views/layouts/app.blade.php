<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLAIR FOR MEN - Catálogo Online</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-content">
            <div class="logo-section">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-XgL7yYaiEp9M0a5Kf4rgNXLcDTXcOd.png" alt="YB Logo" class="logo-icon">
                <div class="brand-name">
                    <h1>BLAIR FOR MEN</h1>
                    <p>Original Brand</p>
                </div>
            </div>
            <nav class="social-nav">
                <a href="https://wa.me/" target="_blank" class="social-link" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://facebook.com" target="_blank" class="social-link" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://instagram.com" target="_blank" class="social-link" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://tiktok.com" target="_blank" class="social-link" aria-label="TikTok">
                    <i class="fab fa-tiktok"></i>
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Colección de Camisas Premium</h2>
            <p>Estilo y elegancia para el hombre moderno</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <h3>Categorías</h3>
            <div class="filter-buttons">
                <button class="filter-btn active" data-category="todas">Todas</button>
                <button class="filter-btn" data-category="casual">Casual</button>
                <button class="filter-btn" data-category="formal">Formal</button>
                <button class="filter-btn" data-category="estampado">Estampado</button>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-section">
        <div class="container">
            <div class="products-grid" id="productsGrid">
                <!-- Product 1 -->
                <div class="product-card" data-category="casual" data-id="1">
                    <div class="product-image">
                        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/foto_camisa1-Xjxh8wlvJTIrYVKt2JyMgYC2rkY0vb.png" alt="Camisa Mostaza">
                        <div class="product-badge">Nuevo</div>
                    </div>
                    <div class="product-info">
                        <h4>Camisa Casual Mostaza</h4>
                        <p class="product-description">Camisa de manga larga en tono mostaza vibrante</p>
                        <div class="product-price">S/ 89.90</div>
                        <button class="btn-primary" onclick="verProducto(1)">Ver Detalles</button>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card" data-category="formal" data-id="2">
                    <div class="product-image">
                        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/foto_camisa2-tvELw3PRGfOJzc57Hn2q2pVhGzXlT6.png" alt="Camisa Gris">
                        <div class="product-badge">Popular</div>
                    </div>
                    <div class="product-info">
                        <h4>Camisa Formal Gris</h4>
                        <p class="product-description">Elegante camisa gris para ocasiones formales</p>
                        <div class="product-price">S/ 99.90</div>
                        <button class="btn-primary" onclick="verProducto(2)">Ver Detalles</button>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card" data-category="estampado" data-id="3">
                    <div class="product-image">
                        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/foto_camisa3-qFwygYag6NshzAHpP1EDkynZWGaDUK.png" alt="Camisa Estampada">
                        <div class="product-badge">Exclusivo</div>
                    </div>
                    <div class="product-info">
                        <h4>Camisa Estampada Floral</h4>
                        <p class="product-description">Diseño único con patrón floral azul marino</p>
                        <div class="product-price">S/ 109.90</div>
                        <button class="btn-primary" onclick="verProducto(3)">Ver Detalles</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>BLAIR FOR MEN</h4>
                    <p>Original Brand</p>
                    <p>Estilo y calidad para el hombre moderno</p>
                </div>
                <div class="footer-section">
                    <h4>Ubicación</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Cercado de Lima</p>
                    <p><i class="fas fa-phone"></i> +51 999 999 999</p>
                    <p><i class="fas fa-envelope"></i> info@blairformen.com</p>
                </div>
                <div class="footer-section">
                    <h4>Síguenos</h4>
                    <div class="footer-social">
                        <a href="https://wa.me/" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 BLAIR FOR MEN. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
