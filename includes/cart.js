async function updateCartCount() {

    try {

        const response = await fetch(
            "/newportal/cart_count.php",
            { cache: "no-store" }
        );

        const data = await response.json();

        const cartCount = document.getElementById("cart-count");

        if (data.success && cartCount) {

            cartCount.textContent = data.total;

        }

    } catch (error) {

        console.log(error);

    }
}


window.addEventListener("pageshow", updateCartCount);


document.addEventListener("submit", async function (event) {

    const form = event.target;

    if (!form.matches(".add-product-form")) {
        return;
    }

    event.preventDefault();

    const button = form.querySelector("button[type='submit']");

    if (!button || button.disabled) {
        return;
    }

    const formData = new FormData(form);

    formData.set("ajax", "1");

    button.disabled = true;

    try {

        const response = await fetch(form.action, {

            method: "POST",
            body: formData

        });

        const data = await response.json();

        if (data.success) {

            await updateCartCount();

        } else {

            alert(data.message);

        }

    } catch (error) {

        console.log(error);

        alert("Unable to confirm request. Check your cart.");

    } finally {

        button.disabled = false;

    }

});