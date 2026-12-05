(function () {
    var buttons = document.querySelectorAll('[data-currency]');
    var values = document.querySelectorAll('.price-value');
    var symbols = document.querySelectorAll('.price-symbol');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var currency = button.dataset.currency;

            buttons.forEach(function (item) {
                item.classList.toggle('is-active', item === button);
            });

            values.forEach(function (value) {
                value.textContent = Number(value.dataset[currency]).toLocaleString();
            });

            symbols.forEach(function (symbol) {
                symbol.textContent = currency === 'bdt' ? '৳' : '$';
            });
        });
    });
})();
