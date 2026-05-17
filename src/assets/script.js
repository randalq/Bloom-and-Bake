/* Member: All Group */

// Handle admin login validation

function loginUser(event) {
    event.preventDefault();

    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    var admins = [
        { username: "Muneera", password: "12345" },
        { username: "Shaden", password: "1111" },
        { username: "Ranad", password: "1212" },
        { username: "Layan", password: "121233" },
        { username: "Reema", password: "5544212" },
        { username: "Dema", password: "667732" },
        { username: "Renad", password: "656542" },
        { username: "Rand", password: "676788" }
    ];

    var isValid = false;

    for (var i = 0; i < admins.length; i++) {
        if (username === admins[i].username && password === admins[i].password) {
            isValid = true;
            break;
        }
    }

    if (isValid) {
        localStorage.setItem("isLoggedIn", "true");
        localStorage.setItem("adminName", username);
        window.location.href = "AdminDashboard.html";
    } else {
        alert("Invalid username or password");
    }
}

// Show popup messages for wishlist and login actions

function showInfoModal(message) {
    var existing = document.getElementById('wishlist-info-modal-overlay');
    if (existing) existing.remove();

    var overlay = document.createElement('div');
    overlay.id = 'wishlist-info-modal-overlay';
    overlay.style.cssText = 'display:flex;position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:2000;align-items:center;justify-content:center;padding:1.5rem;';

    var modal = document.createElement('div');
    modal.style.cssText = 'position:relative;width:min(400px,100%);background:#ffffff;border-radius:22px;padding:2rem 1.75rem 1.5rem;box-shadow:0 24px 60px rgba(0,0,0,0.16);color:#2c2c2c;font-family:inherit;line-height:1.6;text-align:center;';

    var closeBtn = document.createElement('button');
    closeBtn.innerHTML = '&times;';
    closeBtn.setAttribute('aria-label', 'Close');
    closeBtn.style.cssText = 'position:absolute;top:0.75rem;right:0.75rem;background:none;border:none;font-size:1.4rem;color:#44423f;cursor:pointer;line-height:1;';
    closeBtn.addEventListener('click', function() { overlay.remove(); });

    var msg = document.createElement('p');
    msg.textContent = message;
    msg.style.cssText = 'margin:0;color:#4d4d4d;font-size:1rem;';

    var loginLink = document.createElement('a');
    loginLink.href = 'Login.php';
    loginLink.textContent = 'Log in';
    loginLink.style.cssText = 'display:inline-block;margin-top:1rem;color:#b07060;font-weight:600;text-decoration:underline;';

    modal.appendChild(closeBtn);
    modal.appendChild(msg);

    if (message.includes('log in')) {
        modal.appendChild(loginLink);
    }

    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) overlay.remove();
    });
}

// Add or remove products from wishlist

async function toggleWishlist(productId, button) {
    if (!productId) {
        showInfoModal('Unable to update wishlist for this item.');
        return;
    }

    try {
        const response = await fetch('../actions/Wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ product_id: productId })
        });

        const data = await response.json();
        if (!data.success) {
            if (data.error === 'not_logged_in') {
                showInfoModal('Please log in to save wishlist items.');
            } else {
                showInfoModal(data.message || 'Unable to update your wishlist.');
            }
            return;
        }

        if (data.action === 'removed') {
            if (button) {
                button.textContent = 'ADD TO WISHLIST';
                button.classList.remove('wishlist-active');
            }
            const card = button ? button.closest('.product-card') : null;
            if (card && card.parentNode && card.parentNode.classList.contains('category-grid')) {
                card.remove();
            }
        } else {
            if (button) {
                button.textContent = 'REMOVE FROM WISHLIST';
                button.classList.add('wishlist-active');
            }
        }
    } catch (error) {
        console.error(error);
        showInfoModal('Unable to update wishlist at the moment. Please try again later.');
    }
}

// Search users inside the users table

function searchUsers() {
    let input = document.getElementById("searchInput");
    if (!input) return;
    let query = input.value.toLowerCase();
    let table = document.getElementById("usersTable");
    if (!table) return;
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let rowText = rows[i].textContent.toLowerCase();
        rows[i].style.display = rowText.includes(query) ? "" : "none";
    }
}

// Search products inside the products table

function searchProducts() {
    let input = document.getElementById("productSearchInput");
    if (!input) return;
    let query = input.value.toLowerCase();
    let table = document.getElementById("productsTable");
    if (!table) return;
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let rowText = rows[i].textContent.toLowerCase();
        rows[i].style.display = rowText.includes(query) ? "" : "none";
    }
}

// Filter products based on category

function filterProducts(category) {
    let table = document.getElementById("productsTable");
    if (!table) return;
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let categoryCell = rows[i].getElementsByTagName("td")[2];
        if (!categoryCell) continue;
        let productCategory = categoryCell.textContent.trim();
        rows[i].style.display = category === "all" || productCategory === category ? "" : "none";
    }
}

// Filter orders based on order status

function filterOrders(status) {
    let table = document.getElementById("ordersTable");
    let rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

    for (let i = 0; i < rows.length; i++) {
        let statusCell = rows[i].getElementsByTagName("td")[4];

        if (!statusCell) {
            continue;
        }

        let orderStatus = statusCell.textContent.trim();

        if (status === "all" || orderStatus === status) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

// Open order details popup

function openOrderDetails(id) {
    document.getElementById(id).style.display = "block";
}

// Close order details popup

function closeOrderDetails(id) {
    document.getElementById(id).style.display = "none";
}

// Show and hide product help popup

document.querySelectorAll('.product-help-icon').forEach(button => {
    button.addEventListener('mouseenter', () => {
        button.nextElementSibling.style.display = 'block';
    });
    button.addEventListener('mouseleave', () => {
        button.nextElementSibling.style.display = 'none';
    });
});

// Handle success modal closing actions

document.addEventListener("DOMContentLoaded", function () {
const successModalOverlay = document.getElementById('success-modal-overlay');
const successModalClose = document.querySelector('#success-modal-overlay .modal-close-btn');

if (successModalClose && successModalOverlay) {
        successModalClose.addEventListener("click", function () {
            successModalOverlay.style.display = "none";
        });

 successModalOverlay.addEventListener("click", function (event) {
            if (event.target === successModalOverlay) {
                successModalOverlay.style.display = "none";
            }
        });
    }
});
 
// Validate quantity updates in checkout page

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".cart-table form").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const submitButton = event.submitter;

            if (!submitButton || !submitButton.classList.contains("update-btn")) {
                return;
            }

            const quantityInput = form.querySelector('input[name="quantity"]');

            if (!quantityInput) {
                return;
            }

            const quantity = parseInt(quantityInput.value, 10);
            const maxStock = parseInt(quantityInput.max, 10);

            if (quantity < 1) {
                event.preventDefault();
                alert("Quantity must be at least 1.");
                return;
            }

            if (!Number.isNaN(maxStock) && quantity > maxStock) {
                event.preventDefault();
                alert("You exceeded the available stock for this product.");
            }
        });
    });
});