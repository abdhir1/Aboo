<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop – Första sidan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">
            <img src="img/log-removebg-preview.png" alt="Klädjakt Logo">
        </div>

        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Sök efter produkter...">
            <button id="searchBtn">Sök</button>
        </div>

        <button id="cartButton">
            Kundva (<span id="cartCount">0</span>)
        </button>
    </header>

    <nav>
        <ul>
            <li><a href="#" data-category="Damkläder">Damkläder</a></li>
            <li><a href="#" data-category="Herrkläder">Herrkläder</a></li>
            <li><a href="#" data-category="Barnkläder">Barnkläder</a></li>
            <li><a href="#" data-category="Alla">Alla produkter</a></li>
        </ul>
    </nav>

    <main>
     
        </aside>

        <section id="productList" class="product-list">
           
        </section>
    </main>

    <div id="cartModal" class="modal" style="display:none;">
        <div class="cart-content">
            <h2>Kundvagn</h2>
            <div id="cartList"></div>
            <p id="cartTotal">Total: 0 kr</p>
            <button id="closeCart">Stäng</button>
        </div>
    </div>

  
    <script src="script.js"></script>
</body>
</html>
