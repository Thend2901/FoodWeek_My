// ===============================================
// JS DANH SÁCH MÓN ĂN SÁNG + BÁNH XE QUAY + LỌC CATEGORY + GIỎ HÀNG
// (PHIÊN BẢN ĐÃ LOẠI BỎ LỊCH TUẦN ĐỂ TRÁNH XUNG ĐỘT)
// ===============================================

// PHẦN 1: DỮ LIỆU MÓN ĂN (Dùng cho Bánh xe quay)
const allMeals = [
    {
        name: "Bánh mì ốp la",
        category: "TRUYỀN THỐNG",
        image: "./assets/img/an_sang/đo_an/bánh mỳ ốp la.png",
    },
    {
        name: "Phở bò",
        category: "NHANH GỌN",
        image: "./assets/img/an_sang/đo_an/Bun_Bo.png",
    },
    {
        name: "Xôi mặn",
        category: "NĂNG LƯỢNG",
        image: "./assets/img/an_sang/đo_an/xôi mặn .png",
    },
    {
        name: "Cháo yến mạch",
        category: "LÀNH MẠNH",
        image: "./assets/img/an_sang/đo_an/Chao_yen_mach.png",
    },
    {
        name: "Sinh tố chuối",
        category: "SINH TỐ",
        image: "./assets/img/an_sang/đo_an/sinh tố chuối .png",
    },
    {
        name: "Trứng luộc",
        category: "PROTEIN",
        image: "./assets/img/an_sang/đo_an/trung luộc .png",
    },
    {
        name: "Bánh cuốn",
        category: "TRUYỀN THỐNG",
        image: "https://images.unsplash.com/photo-1626804475297-41608ea09aeb?w=400",
    },
    {
        name: "Xôi đậu phộng",
        category: "NĂNG LƯỢNG",
        image: "https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400",
    },
    {
        name: "Cháo cá lóc",
        category: "LÀNH MẠNH",
        image: "https://images.unsplash.com/photo-1580650109855-c76cf0d4bf85?w=400",
    },
    {
        name: "Trứng chiên phô mai",
        category: "PROTEIN",
        image: "https://images.unsplash.com/photo-1582169296194-e4d644c48063?w=400",
    },
    {
        name: "Bún bò",
        category: "NHANH GỌN",
        image: "https://images.unsplash.com/photo-1559314809-0d155014e29e?w=400",
    },
    {
        name: "Mì Quảng",
        category: "ĐẶC SẢN",
        image: "./assets/img/an_sang/đo_an/my_quang.png",
    },
    {
        name: "Hủ tiếu",
        category: "NHANH GỌN",
        image: "https://images.unsplash.com/photo-1582878826629-29b7ad1cdc43?w=400",
    },
    {
        name: "Bánh bao",
        category: "TRUYỀN THỐNG",
        image: "https://images.unsplash.com/photo-1590845947670-c009801ffa74?w=400",
    },
    {
        name: "Cơm rang",
        category: "NĂNG LƯỢNG",
        image: "https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=400",
    },
    {
        name: "Bánh bèo",
        category: "ĐẶC SẢN",
        image: "https://images.unsplash.com/photo-1626804475297-41608ea09aeb?w=400",
    },
    {
        name: "Bánh khọt",
        category: "ĐẶC SẢN",
        image: "https://images.unsplash.com/photo-1626804475297-41608ea09aeb?w=400",
    },
    {
        name: "Bún riêu",
        category: "NHANH GỌN",
        image: "https://images.unsplash.com/photo-1569562211093-4ed0d0758f12?w=400",
    },
    {
        name: "Bánh tráng trộn",
        category: "TRUYỀN THỐNG",
        image: "https://images.unsplash.com/photo-1626804475297-41608ea09aeb?w=400",
    },
    {
        name: "Chả giò",
        category: "TRUYỀN THỐNG",
        image: "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400",
    },
    {
        name: "Bánh ướt thịt nướng",
        category: "ĐẶC SẢN",
        image: "https://images.unsplash.com/photo-1626804475297-41608ea09aeb?w=400",
    },
    {
        name: "Miến gà",
        category: "LÀNH MẠNH",
        image: "https://images.unsplash.com/photo-1582878826629-29b7ad1cdc43?w=400",
    },
    {
        name: "Phở gà",
        category: "NHANH GỌN",
        image: "https://images.unsplash.com/photo-1582878826629-29b7ad1cdc43?w=400",
    },
    {
        name: "Cháo lòng",
        category: "LÀNH MẠNH",
        image: "https://images.unsplash.com/photo-1580650109855-c76cf0d4bf85?w=400",
    },
    {
        name: "Bún ốc",
        category: "ĐẶC SẢN",
        image: "https://images.unsplash.com/photo-1569562211093-4ed0d0758f12?w=400",
    },
];

const meals = allMeals.map((meal) => meal.name);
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

// PHẦN 2: GIỎ HÀNG YÊU THÍCH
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
    if (menu) menu.classList.toggle("active");
}

document.addEventListener("click", function (e) {
    const userDropdown = document.querySelector(".user-dropdown");
    const userMenu = document.getElementById("userMenu");
    if (userMenu && userDropdown && !userDropdown.contains(e.target)) {
        userMenu.classList.remove("active");
    }
});

function toggleFavorite(element, event) {
    // Logic của bạn đã OK, chỉ cần lưu ý hàm này có thể bị trùng nếu file Blade cũng có.
    // Nếu file Blade đã có logic toggleFavorite, hãy xóa hàm này ở đây.
    // Tuy nhiên, logic JS thuần này thường dùng cho giao diện tĩnh.
    // Để an toàn, tôi sẽ giữ lại nhưng bạn nên dùng logic trong Blade nếu muốn tương tác Database.
    event.stopPropagation();
    const card =
        element.closest(".recipe-card") ||
        element.closest(".filter-recipe-card");
    if (!card) return;

    const mealName = card.dataset.meal || card.querySelector("h3").textContent;
    const mealCategory =
        card.dataset.category ||
        card.querySelector(".recipe-category, .filter-card-category")
            .textContent;
    const mealImage = card.dataset.image || card.querySelector("img").src;

    const index = favorites.findIndex((item) => item.name === mealName);
    if (index > -1) {
        favorites.splice(index, 1);
        element.classList.remove("liked");
        element.style.background = "rgba(255, 255, 255, 0.95)";
        element.style.color = "#ff6b6b";
        showNotification("Đã xóa khỏi yêu thích!", "remove");
    } else {
        favorites.push({
            name: mealName,
            category: mealCategory,
            image: mealImage,
        });
        element.classList.add("liked");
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
    notification.innerHTML = `<i class="ti-${
        type === "add" ? "check" : "close"
    }"></i><span>${message}</span>`;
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
        cartContent.innerHTML = `<div class="empty-cart"><i class="ti-heart-broken"></i><p>Chưa có món yêu thích nào</p></div>`;
    } else {
        cartContent.innerHTML = favorites
            .map(
                (item, index) => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}">
        <div class="cart-item-info"><h4>${item.name}</h4><span class="cart-item-category">${item.category}</span></div>
        <button class="remove-item-btn" onclick="removeFavorite(${index})"><i class="ti-close"></i></button>
      </div>`
            )
            .join("");
    }
}

function removeFavorite(index) {
    const removedItem = favorites[index];
    favorites.splice(index, 1);
    const allCards = document.querySelectorAll(
        ".recipe-card, .filter-recipe-card"
    );
    allCards.forEach((card) => {
        const cardName =
            card.dataset.meal || card.querySelector("h3").textContent;
        if (cardName === removedItem.name) {
            const heartIcon = card.querySelector(
                ".heart-icon, .filter-card-heart"
            );
            if (heartIcon) {
                heartIcon.classList.remove("liked");
                heartIcon.style.background = "rgba(255, 255, 255, 0.95)";
                heartIcon.style.color = "#ff6b6b";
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
            ".heart-icon, .filter-card-heart"
        );
        allHearts.forEach((heart) => {
            heart.classList.remove("liked");
            heart.style.background = "rgba(255, 255, 255, 0.95)";
            heart.style.color = "#ff6b6b";
        });
        updateCartDisplay();
        saveFavorites();
        showNotification("Đã xóa tất cả!", "remove");
    }
}

function saveFavorites() {
    localStorage.setItem("breakfastFavorites", JSON.stringify(favorites));
}

function loadFavorites() {
    const saved = localStorage.getItem("breakfastFavorites");
    if (saved) {
        favorites = JSON.parse(saved);
        updateCartDisplay();
        favorites.forEach((fav) => {
            const allCards = document.querySelectorAll(
                ".recipe-card, .filter-recipe-card"
            );
            allCards.forEach((card) => {
                const cardName =
                    card.dataset.meal || card.querySelector("h3")?.textContent;
                if (cardName === fav.name) {
                    const heartIcon = card.querySelector(
                        ".heart-icon, .filter-card-heart"
                    );
                    if (heartIcon) {
                        heartIcon.classList.add("liked");
                        heartIcon.style.background = "#ff6b6b";
                        heartIcon.style.color = "white";
                    }
                }
            });
        });
    }
}

// PHẦN 3: LỌC THEO CATEGORY
let currentCategory = "all";
function filterByCategory(category) {
    currentCategory = category;
    const allButtons = document.querySelectorAll(".category-btn");
    allButtons.forEach((btn) => {
        btn.classList.remove("active");
        if (btn.dataset.category === category) btn.classList.add("active");
    });
    const filteredMeals =
        category === "all"
            ? allMeals
            : allMeals.filter((meal) => meal.category === category);
    renderFilteredMeals(filteredMeals);
}

function renderFilteredMeals(meals) {
    const container = document.getElementById("filteredRecipesGrid");
    const resultCount = document.getElementById("resultCount");
    if (!container) return;
    if (resultCount) resultCount.textContent = `Hiển thị ${meals.length} món`;
    if (meals.length === 0) {
        container.innerHTML = `<div class="empty-state"><i class="ti-face-sad"></i><p>Không tìm thấy món ăn nào trong danh mục này</p></div>`;
        return;
    }
    container.innerHTML = meals
        .map((meal, index) => {
            const isFavorite = favorites.some((fav) => fav.name === meal.name);
            const heartClass = isFavorite ? "liked" : "";
            const heartStyle = isFavorite
                ? "background: #ff6b6b; color: white;"
                : "background: rgba(255, 255, 255, 0.95); color: #ff6b6b;";
            return `
          <div class="filter-recipe-card" style="animation-delay: ${
              index * 0.05
          }s" data-meal="${meal.name}" data-category="${
                meal.category
            }" data-image="${meal.image}">
            <div class="filter-recipe-card-img">
              <img src="${meal.image}" alt="${meal.name}" />
              <span class="filter-card-heart ${heartClass}" style="${heartStyle}" onclick="toggleFavorite(this, event)">
                <i class="ti-heart"></i>
              </span>
            </div>
            <div class="filter-recipe-card-content">
              <p class="filter-card-category">${meal.category}</p>
              <h3>${meal.name}</h3>
            </div>
          </div>`;
        })
        .join("");
}

// PHẦN 4: BÁNH XE QUAY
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
    const numSectors = meals.length;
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
        ctx.font = "bold 14px Arial";
        ctx.shadowColor = "rgba(0, 0, 0, 0.8)";
        ctx.shadowBlur = 4;
        ctx.shadowOffsetX = 2;
        ctx.shadowOffsetY = 2;
        ctx.fillText(meals[i], radius - 15, 8);
        ctx.restore();
    }
    ctx.beginPath();
    ctx.fillStyle = "white";
    ctx.arc(0, 0, 35, 0, 2 * Math.PI);
    ctx.fill();
    ctx.strokeStyle = "#d95327";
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
            const numSectors = meals.length;
            const anglePerSector = (2 * Math.PI) / numSectors;
            let normalizedRotation = currentRotation % (2 * Math.PI);
            if (normalizedRotation < 0) normalizedRotation += 2 * Math.PI;
            const pointerAngle = Math.PI;
            let relativeAngle =
                (pointerAngle - normalizedRotation) % (2 * Math.PI);
            if (relativeAngle < 0) relativeAngle += 2 * Math.PI;
            const sectorIndex =
                Math.floor(relativeAngle / anglePerSector) % numSectors;
            const selectedFood = meals[sectorIndex];
            if (resultDiv)
                resultDiv.innerHTML = `<i class="ti-check"></i> Hôm nay thử: <strong>${selectedFood}</strong>!`;
            isSpinning = false;
            if (spinBtn) spinBtn.disabled = false;
        }
    }
    animate();
}

// PHẦN 6: KHỞI TẠO CHUNG
document.addEventListener("DOMContentLoaded", function () {
    // KHÔNG gọi initWeekSelector() ở đây nữa
    filterByCategory("all");
    const categoryButtons = document.querySelectorAll(".category-btn");
    categoryButtons.forEach((btn) => {
        btn.addEventListener("click", function () {
            const category = this.dataset.category;
            filterByCategory(category);
        });
    });
    initWheel();
    const spinBtn = document.getElementById("spinBtn");
    if (spinBtn) spinBtn.addEventListener("click", spinWheel);
    loadFavorites();
});
