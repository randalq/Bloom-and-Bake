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

function searchUsers() {

    let input = document.getElementById("searchInput").value.toLowerCase();

    let table = document.getElementById("usersTable");

    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {

        let rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}
function searchProducts() {
    let input = document.getElementById("productSearchInput").value.toLowerCase();
    let table = document.getElementById("productsTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

function filterProducts(category) {
    let table = document.getElementById("productsTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let categoryCell = rows[i].getElementsByTagName("td")[2];

        if (!categoryCell) {
            continue;
        }

        let productCategory = categoryCell.textContent.trim();

        if (category === "all" || productCategory === category) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}
function searchOrders() {
    let input = document.getElementById("orderSearchInput").value.toLowerCase();
    let table = document.getElementById("ordersTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

function filterOrders(status) {
    let table = document.getElementById("ordersTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let statusCell = rows[i].getElementsByTagName("td")[5];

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