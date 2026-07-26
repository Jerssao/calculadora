<link rel="stylesheet" href="styles.css">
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

<body>
    <form class="form" action="pagamento.php" method="post">
        <h1>Calculadora hehe</h1>
        <div class="display">
            <input type="text" id="visor" readonly>
        </div>
        <div class="calculadora">
            <button class="boton-elegante" type="button" onclick="adicionar('1')">1</button>
            <button class="boton-elegante" type="button" onclick="adicionar('2')">2</button>
            <button class="boton-elegante" type="button" onclick="adicionar('3')">3</button>
            <button class="boton-elegante" type="button" onclick="adicionar('/')">/</button>
            <button class="boton-elegante" type="button" onclick="adicionar('4')">4</button>
            <button class="boton-elegante" type="button" onclick="adicionar('5')">5</button>
            <button class="boton-elegante" type="button" onclick="adicionar('6')">6</button>
            <button class="boton-elegante" type="button" onclick="adicionar('*')">*</button>
            <button class="boton-elegante" type="button" onclick="adicionar('7')">7</button>
            <button class="boton-elegante" type="button" onclick="adicionar('8')">8</button>
            <button class="boton-elegante" type="button" onclick="adicionar('9')">9</button>
            <button class="boton-elegante" type="button" onclick="adicionar('-')">-</button>
            <button class="boton-elegante" type="button" onclick="adicionar('0')">0</button>
            <button class="boton-elegante" type="button" onclick="adicionar('.')">.</button>
            <button class="boton-elegante" type="button" onclick="adicionar('+')">+</button>
            <button class="boton-elegante" type="button" onclick="abrirPagamento()">
                =
            </button>

            <div class="button-wrapper">
                <button type="submit">
                    Sign In
                    <i class="bx bx-right-arrow-alt"></i>
                </button>
            </div>
    </form>

    <div id="modal"></div>
    </div>
    <div id="overlay"></div>

</body>