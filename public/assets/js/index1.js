// ============ GIỎ HÀNG YÊU THÍCH INDEX ============
let favorites = [];

function toggleCart() {
    const sidebar = document.getElementById("cartSidebar");
    const overlay = document.getElementById("cartOverlay");
    if (sidebar && overlay) {
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
    }
}

function toggleUserMenu() {
    const menu = document.getElementById("userMenu");
    if (menu) {
        menu.classList.toggle("active");
    }
}

document.addEventListener("click", function (e) {
    const userDropdown = document.querySelector(".user-dropdown");
    const userMenu = document.getElementById("userMenu");
    if (userMenu && userDropdown && !userDropdown.contains(e.target)) {
        userMenu.classList.remove("active");
    }
});

function toggleFavorite(element, event) {
    event.stopPropagation();
    const card = element.closest(".recipe-card");
    if (!card) return;

    const mealName = card.dataset.meal;
    const mealCategory = card.dataset.category;
    const mealImage = card.dataset.image;

    const index = favorites.findIndex((item) => item.name === mealName);

    if (index > -1) {
        favorites.splice(index, 1);
        element.classList.remove("liked");
        showNotification("Đã xóa khỏi yêu thích!", "remove");
    } else {
        favorites.push({
            name: mealName,
            category: mealCategory,
            image: mealImage,
        });
        element.classList.add("liked");
        showNotification("Đã thêm vào yêu thích!", "add");
    }

    updateCartDisplay();
    saveFavorites();
}

function showNotification(message, type) {
    const oldNotif = document.querySelector(".cart-notification");
    if (oldNotif) oldNotif.remove();

    const notification = document.createElement("div");
    notification.className = `cart-notification ${type}`;
    notification.innerHTML = `
    <i class="ti-${type === "add" ? "check" : "close"}"></i>
    <span>${message}</span>
  `;
    document.body.appendChild(notification);

    setTimeout(() => notification.classList.add("show"), 10);
    setTimeout(() => {
        notification.classList.remove("show");
        setTimeout(() => notification.remove(), 300);
    }, 2000);
}

function updateCartDisplay() {
    const cartBadge = document.getElementById("cartBadge");
    const cartContent = document.getElementById("cartContent");

    if (cartBadge) {
        cartBadge.textContent = favorites.length;
        cartBadge.style.display = favorites.length > 0 ? "flex" : "none";
    }

    if (!cartContent) return;

    if (favorites.length === 0) {
        cartContent.innerHTML = `
      <div class="empty-cart">
        <i class="ti-heart-broken"></i>
        <p>Chưa có món yêu thích nào</p>
      </div>
    `;
    } else {
        cartContent.innerHTML = favorites
            .map(
                (item, index) => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}">
        <div class="cart-item-info">
          <h4>${item.name}</h4>
          <span class="cart-item-category">${item.category}</span>
        </div>
        <button class="remove-item-btn" onclick="removeFavorite(${index})">
          <i class="ti-close"></i>
        </button>
      </div>
    `
            )
            .join("");
    }
}

function removeFavorite(index) {
    const removedItem = favorites[index];
    favorites.splice(index, 1);

    const allCards = document.querySelectorAll(".recipe-card");
    allCards.forEach((card) => {
        if (card.dataset.meal === removedItem.name) {
            const heartIcon = card.querySelector(".heart-icon");
            if (heartIcon) {
                heartIcon.classList.remove("liked");
            }
        }
    });

    updateCartDisplay();
    saveFavorites();
    showNotification("Đã xóa khỏi yêu thích!", "remove");
}

function clearCart() {
    if (favorites.length === 0) return;

    if (confirm("Bạn có chắc muốn xóa tất cả món yêu thích?")) {
        favorites = [];
        const allHearts = document.querySelectorAll(".heart-icon");
        allHearts.forEach((heart) => {
            heart.classList.remove("liked");
        });
        updateCartDisplay();
        saveFavorites();
        showNotification("Đã xóa tất cả!", "remove");
    }
}

function saveFavorites() {
    localStorage.setItem("indexFavorites", JSON.stringify(favorites));
}

function loadFavorites() {
    const saved = localStorage.getItem("indexFavorites");
    if (saved) {
        favorites = JSON.parse(saved);
        updateCartDisplay();
        favorites.forEach((fav) => {
            const allCards = document.querySelectorAll(".recipe-card");
            allCards.forEach((card) => {
                if (card.dataset.meal === fav.name) {
                    const heartIcon = card.querySelector(".heart-icon");
                    if (heartIcon) {
                        heartIcon.classList.add("liked");
                    }
                }
            });
        });
    }
}

// Load favorites khi trang được tải
document.addEventListener("DOMContentLoaded", function () {
    loadFavorites();

    // Scroll effect header
    const header = document.querySelector(".site-header");
    window.addEventListener("scroll", function () {
        if (window.scrollY > 10) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    });
});
