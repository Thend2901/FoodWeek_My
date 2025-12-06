// ===============================================
// JS TRANG BỮA TRƯA & TỐI - ĐÃ CẬP NHẬT (CLEAN VERSION)
// ===============================================

// ============ PHẦN 1: DỮ LIỆU CHO BÁNH XE QUAY ============
// (Dữ liệu này chỉ dùng cho bánh xe, không ảnh hưởng đến dropdown chọn món)
const wheelMeals = [
    "Cơm sườn nướng",
    "Cơm gà xối mỡ",
    "Cá kho tộ",
    "Bò lúc lắc",
    "Thịt kho tàu",
    "Gà chiên nước mắm",
    "Cá rô phi chiên",
    "Thịt ba chỉ kho",
    "Sườn xào chua ngọt",
    "Gà kho gừng",
    "Cá thu kho",
    "Tôm rang thịt",
    "Đậu hũ sốt cà",
    "Cá hồi nướng",
    "Thịt rang cháy cạnh",
    "Mực xào sa tế",
    "Sườn rim",
    "Gà sốt cay",
    "Canh chua cá",
    "Canh bí đỏ",
];

const colors = [
    "#FF6B6B",
    "#4ECDC4",
    "#45B7D1",
    "#FFA07A",
    "#98D8C8",
    "#F7DC6F",
    "#BB8FCE",
    "#85C1E9",
    "#F8B739",
    "#52B788",
    "#E63946",
    "#A8DADC",
    "#F77F00",
    "#06FFA5",
    "#D90429",
    "#8338EC",
    "#FFBE0B",
    "#3A86FF",
    "#FB5607",
    "#06D6A0",
];

// ============ PHẦN 2: GIỎ HÀNG YÊU THÍCH (CLIENT SIDE) ============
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

// Đóng menu khi click ra ngoài
document.addEventListener("click", function (e) {
    const userDropdown = document.querySelector(".user-dropdown");
    const userMenu = document.getElementById("userMenu");
    if (userMenu && userDropdown && !userDropdown.contains(e.target)) {
        userMenu.classList.remove("active");
    }
});

function toggleFavorite(element, event) {
    // Nếu có event thì chặn nổi bọt, nếu gọi từ Blade onclick có thể truyền vào ID
    if (event) event.stopPropagation();

    // Tìm thẻ cha chứa thông tin món ăn
    const card =
        element.closest(".recipe-card") ||
        element.closest(".filter-recipe-card");
    if (!card) return;

    // Lấy thông tin từ dataset hoặc nội dung HTML
    const mealName = card.dataset.meal || card.querySelector("h3").textContent;
    const mealCategory =
        card.dataset.category ||
        card.querySelector(".recipe-category, .filter-card-category")
            ?.textContent ||
        "Khác";
    const mealImage = card.dataset.image || card.querySelector("img").src;

    const index = favorites.findIndex((item) => item.name === mealName);

    if (index > -1) {
        // Xóa khỏi favorites
        favorites.splice(index, 1);
        element.classList.remove("active"); // Sử dụng class active thay vì liked để đồng bộ với Blade
        element.classList.remove("liked");
        // Reset style
        element.style.background = "";
        element.style.color = "";
        showNotification("Đã xóa khỏi yêu thích!", "remove");
    } else {
        // Thêm vào favorites
        favorites.push({
            name: mealName,
            category: mealCategory,
            image: mealImage,
        });
        element.classList.add("active");
        element.classList.add("liked");
        // Set style
        element.style.background = "#ff6b6b";
        element.style.color = "white";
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

    // Cập nhật lại giao diện các trái tim trên trang
    const allCards = document.querySelectorAll(
        ".recipe-card, .filter-recipe-card"
    );
    allCards.forEach((card) => {
        const cardName =
            card.dataset.meal || card.querySelector("h3")?.textContent;
        if (cardName === removedItem.name) {
            const heartIcon = card.querySelector(
                ".filter-card-heart, .heart-icon"
            );
            if (heartIcon) {
                heartIcon.classList.remove("active");
                heartIcon.classList.remove("liked");
                heartIcon.style.background = "";
                heartIcon.style.color = "";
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
        const allHearts = document.querySelectorAll(
            ".filter-card-heart, .heart-icon"
        );
        allHearts.forEach((heart) => {
            heart.classList.remove("active");
            heart.classList.remove("liked");
            heart.style.background = "";
            heart.style.color = "";
        });
        updateCartDisplay();
        saveFavorites();
        showNotification("Đã xóa tất cả!", "remove");
    }
}

function saveFavorites() {
    localStorage.setItem("lunchDinnerFavorites", JSON.stringify(favorites));
}

function loadFavorites() {
    const saved = localStorage.getItem("lunchDinnerFavorites");
    if (saved) {
        favorites = JSON.parse(saved);
        updateCartDisplay();

        // Đồng bộ trạng thái trái tim khi load trang
        favorites.forEach((fav) => {
            const allCards = document.querySelectorAll(
                ".recipe-card, .filter-recipe-card"
            );
            allCards.forEach((card) => {
                const cardName =
                    card.dataset.meal || card.querySelector("h3")?.textContent;
                if (cardName === fav.name) {
                    const heartIcon = card.querySelector(
                        ".filter-card-heart, .heart-icon"
                    );
                    if (heartIcon) {
                        heartIcon.classList.add("active");
                        heartIcon.classList.add("liked");
                        heartIcon.style.background = "#ff6b6b";
                        heartIcon.style.color = "white";
                    }
                }
            });
        });
    }
}

// ============ PHẦN 3: BÁNH XE QUAY ============
let canvas, ctx;
let currentRotation = 0;
let isSpinning = false;

function initWheel() {
    const wheel = document.getElementById("wheel");
    if (!wheel) return;

    wheel.innerHTML = "";
    canvas = document.createElement("canvas");
    canvas.width = 500;
    canvas.height = 500;
    canvas.id = "wheelCanvas";
    wheel.appendChild(canvas);

    ctx = canvas.getContext("2d");
    drawWheel();
}

function drawWheel() {
    if (!ctx || !canvas) return;

    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = 240;
    const numSectors = wheelMeals.length;
    const anglePerSector = (2 * Math.PI) / numSectors;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.save();
    ctx.translate(centerX, centerY);
    ctx.rotate(currentRotation);

    for (let i = 0; i < numSectors; i++) {
        const startAngle = i * anglePerSector;
        const endAngle = startAngle + anglePerSector;

        ctx.beginPath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.moveTo(0, 0);
        ctx.arc(0, 0, radius, startAngle, endAngle);
        ctx.lineTo(0, 0);
        ctx.fill();

        ctx.strokeStyle = "white";
        ctx.lineWidth = 3;
        ctx.stroke();

        ctx.save();
        const textAngle = startAngle + anglePerSector / 2;
        ctx.rotate(textAngle);
        ctx.textAlign = "right";
        ctx.fillStyle = "white";
        ctx.font = "bold 13px Arial";
        ctx.shadowColor = "rgba(0, 0, 0, 0.8)";
        ctx.shadowBlur = 4;
        ctx.shadowOffsetX = 2;
        ctx.shadowOffsetY = 2;

        const text = wheelMeals[i];
        ctx.fillText(text, radius - 15, 5);
        ctx.restore();
    }

    ctx.beginPath();
    ctx.fillStyle = "white";
    ctx.arc(0, 0, 35, 0, 2 * Math.PI);
    ctx.fill();
    ctx.strokeStyle = "#e74c3c";
    ctx.lineWidth = 4;
    ctx.stroke();

    ctx.restore();
}

function spinWheel() {
    if (isSpinning) return;

    isSpinning = true;
    const spinBtn = document.getElementById("spinBtn");
    const resultDiv = document.getElementById("randomResult");

    if (spinBtn) spinBtn.disabled = true;
    if (resultDiv) resultDiv.innerHTML = "Đang quay...";

    const spins = 5 + Math.random() * 5;
    const extraDegrees = Math.random() * 360;
    const totalRotation = spins * 360 + extraDegrees;

    const duration = 4000;
    const startTime = Date.now();
    const startRotation = currentRotation * (180 / Math.PI);

    function animate() {
        const now = Date.now();
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOut = 1 - Math.pow(1 - progress, 3);

        const currentDegrees = startRotation + totalRotation * easeOut;
        currentRotation = currentDegrees * (Math.PI / 180);

        drawWheel();

        if (progress < 1) {
            requestAnimationFrame(animate);
        } else {
            const numSectors = wheelMeals.length;
            const anglePerSector = (2 * Math.PI) / numSectors;

            let normalizedRotation = currentRotation % (2 * Math.PI);
            if (normalizedRotation < 0) normalizedRotation += 2 * Math.PI;

            const pointerAngle = Math.PI;
            let relativeAngle =
                (pointerAngle - normalizedRotation) % (2 * Math.PI);
            if (relativeAngle < 0) relativeAngle += 2 * Math.PI;

            const sectorIndex =
                Math.floor(relativeAngle / anglePerSector) % numSectors;
            const selectedFood = wheelMeals[sectorIndex];

            if (resultDiv) {
                resultDiv.innerHTML = `<i class="ti-check"></i> Hôm nay thử: <strong>${selectedFood}</strong>!`;
            }

            isSpinning = false;
            if (spinBtn) spinBtn.disabled = false;
        }
    }

    animate();
}

// ============ PHẦN 4: KHỞI TẠO ============
document.addEventListener("DOMContentLoaded", function () {
    // Khởi tạo bánh xe
    initWheel();
    const spinBtn = document.getElementById("spinBtn");
    if (spinBtn) {
        spinBtn.addEventListener("click", spinWheel);
    }

    // Load favorites từ LocalStorage (nếu dùng)
    loadFavorites();

    // LƯU Ý: Các hàm xử lý Lịch (saveSchedule, loadSchedule, initWeekSelector)
    // đã được chuyển sang file Blade để tương thích với Database.
    // Không thêm code xử lý lịch vào đây để tránh xung đột.
});
