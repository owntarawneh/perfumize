document.addEventListener("DOMContentLoaded", function () {
    const scrollButton = document.createElement("button");
    scrollButton.innerText = "⬆";
    scrollButton.id = "scrollToTopBtn";
    scrollButton.style.position = "fixed";
    scrollButton.style.bottom = "20px";
    scrollButton.style.right = "20px";
    scrollButton.style.padding = "10px 15px";
    scrollButton.style.fontSize = "20px";
    scrollButton.style.border = "none";
    scrollButton.style.borderRadius = "50%";
    scrollButton.style.backgroundColor = "#007bff";
    scrollButton.style.color = "#fff";
    scrollButton.style.cursor = "pointer";
    scrollButton.style.boxShadow = "0 4px 6px rgba(0, 0, 0, 0.1)";
    scrollButton.style.display = "none";
    document.body.appendChild(scrollButton);

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            scrollButton.style.display = "block";
        } else {
            scrollButton.style.display = "none";
        }
    });

    scrollButton.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
});
