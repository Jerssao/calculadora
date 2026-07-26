<link rel="stylesheet" href="styles.php">
<script src="script.js"></script>
<ul class="theme-picker">
    <li data-theme="barney" class="barney"></li>
    <li data-theme="firewatch" class="firewatch"></li>
    <li data-theme="citrus" class="citrus"></li>
    <li data-theme="marsh" class="marsh"></li>
    <li data-theme="frost" class="frost"></li>
    <li data-theme="slate" class="slate"></li>
    <li data-theme="candy" class="candy"></li>
</ul>

<form class="form" action="pagamento.php" method="post">
    <h1>Calculadora Pai</h1>
    <p></p>
    <div class="input-wrapper">
        <button class="boton-elegante">1</button>
        <button class="boton-elegante">2</button>
        <button class="boton-elegante">3</button>
        <button class="boton-elegante">/</button>
        <button class="boton-elegante">4</button>
        <button class="boton-elegante">5</button>
        <button class="boton-elegante">6</button>
        <button class="boton-elegante">*</button>
        <button class="boton-elegante">7</button>
        <button class="boton-elegante">8</button>
        <button class="boton-elegante">9</button>
        <button class="boton-elegante">-</button>
        <button class="boton-elegante">0</button>
        <button class="boton-elegante">.</button>
        <button class="boton-elegante">+</button>
        <button class="boton-elegante" type="submit" onclick="abrirPagamento()">=</button>

        <div id="modal"></div>
    </div>

    <div class="button-wrapper">
        <button type="submit">
            Sign In
            <i class="bx bx-right-arrow-alt"></i>
        </button>
    </div>
</form>