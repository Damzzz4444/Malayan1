document.addEventListener('DOMContentLoaded', function () {
    const cartButtons = document.querySelectorAll('.add-to-cart');

    cartButtons.forEach(button => {
        button.addEventListener('click', function () {
            const itemId = this.dataset.id;

            fetch('index.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `item_id=${itemId}&quantity=1`
            })
            .then(response => {
                if (response.ok) {
                    showConfirmation(this);
                } else {
                    alert('Failed to add item.');
                }
            });
        });
    });

    function showConfirmation(button) {
        const msg = document.createElement('div');
        msg.innerText = "✓ Added to cart!";
        msg.style.position = 'absolute';
        msg.style.background = '#0f0';
        msg.style.color = '#000';
        msg.style.fontWeight = 'bold';
        msg.style.padding = '4px 10px';
        msg.style.borderRadius = '5px';
        msg.style.boxShadow = '0 0 10px #0f0';
        msg.style.zIndex = 999;
        msg.style.transform = 'translateY(-30px)';
        msg.style.transition = 'opacity 0.8s ease';

        const rect = button.getBoundingClientRect();
        msg.style.left = `${rect.left + window.scrollX}px`;
        msg.style.top = `${rect.top + window.scrollY - 30}px`;

        document.body.appendChild(msg);

        setTimeout(() => {
            msg.style.opacity = 0;
            setTimeout(() => msg.remove(), 800);
        }, 1000);
    }
});
