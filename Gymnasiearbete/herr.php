<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Klädjakt — Gymnasiearbete</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header>
    <div class="logo">
      <img src="img/log-removebg-preview.png" alt="Klädjakt logo" />
    </div>

    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Sök efter produkter..." aria-label="Sök produkter" />
      <button id="searchBtn">Sök</button>
    </div>

    <button id="cartButton" aria-controls="cartModal">Kundvagn (<span id="cartCount">0</span>)</button>
  </header>

  <nav>
    <ul>
      <li><a href="#" data-category="Damkläder">Damkläder</a></li>
      <li><a href="#" data-category="Herrkläder">Herrkläder</a></li>
      <li><a href="#" data-category="Barnkläder">Barnkläder</a></li>
      <li><a href="#" data-category="Alla">Visa alla</a></li>
    </ul>
  </nav>

  <main>
    <aside class="filters">
      <h2>Filtrera</h2>
      <label for="priceFilter">Pris:</label>
      <select id="priceFilter">
        <option value="none">Ingen sortering</option>
        <option value="low-high">Lägsta till högsta</option>
        <option value="high-low">Högsta till lägsta</option>
      </select>
    </aside>

    <section class="product-list" id="productList" aria-live="polite"></section>
  </main>

  <div id="cartModal" class="modal" aria-hidden="true" style="display:none;">
    <div class="cart-content">
      <h2>Kundvagn</h2>
      <div id="cartList"></div>
      <p id="cartTotal">Total: 0 kr</p>
      <button id="closeCart">Stäng</button>
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Klädjakt</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
