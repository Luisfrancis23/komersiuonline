document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.productId;
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            formData.append('action', 'add');

            fetch(window.BASE_URL + '/ajax/cart.php', {
                method: 'POST',
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.querySelector('.navbar .badge');
                        if (badge) {
                            badge.textContent = data.cartCount;
                        }
                        button.textContent = 'Added';
                        button.classList.remove('btn-primary');
                        button.classList.add('btn-success');
                        setTimeout(() => {
                            button.textContent = 'Add to Cart';
                            button.classList.remove('btn-success');
                            button.classList.add('btn-primary');
                        }, 1200);
                    }
                })
                .catch(error => {
                    console.error('Cart error:', error);
                });
        });
    });
});
