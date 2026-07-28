<section class="add-card page">

    <form class="formPop">
            <h2>Tem que pagar jogador</h2>
        <label for="name" class="label">
            <span class="title">Nome completo</span>
            <input
                class="input-field"
                type="text"
                name="input-name"
                title="Input title"
                placeholder="Digite seu nome completo" />
        </label>

        <label for="serialCardNumber" class="label">
            <span class="title">Número do cartão</span>
            <input
                id="serialCardNumber"
                class="input-field"
                type="text"
                name="input-name"
                title="Input title"
                placeholder="0000 0000 0000 0000" />
        </label>
        <div class="split">
            <label for="ExDate" class="label">
                <span class="title">Data de expiração</span>
                <input
                    id="ExDate"
                    class="input-field"
                    type="text"
                    name="input-name"
                    title="Expiry Date"
                    placeholder="01/23" />
            </label>
            <label for="cvv" class="label">
                <span class="title"> CVV</span>
                <input
                    id="cvv"
                    class="input-field"
                    type="text"
                    name="cvv"
                    title="CVV"
                    placeholder="CVV" />
            </label>
        </div>
        <p></p>
        <input class="boton-elegante" type="button" value="Pagar" />
    </form>
</section>