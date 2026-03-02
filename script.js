let qty = document.getElementById("qty");
let price = document.getElementById("price");
let total = document.getElementById("total");

function calculate(){
    total.innerText = (qty.value * price.value || 0).toFixed(2);
}

qty.addEventListener("input",calculate);
price.addEventListener("input",calculate);