if (window.location.hash === '#product') {
    const productSection = document.querySelector('#product');
    if (productSection) {
        productSection.scrollIntoView({ behavior: 'instant' });
    }
}
const items = document.querySelectorAll(".item");

items.forEach(function (item) {
    const itemDetail = item.querySelector(".item-detail");

    item.addEventListener("mouseenter", function () {
        itemDetail.classList.add("show");
    });

    item.addEventListener("mouseleave", function () {
        itemDetail.classList.remove("show");
    });
});