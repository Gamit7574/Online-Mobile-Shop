function addToCartFromCategory(id, name, price) {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `product_id=${id}&name=${encodeURIComponent(name)}&price=${price}`
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success && data.redirect) {
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    });
}