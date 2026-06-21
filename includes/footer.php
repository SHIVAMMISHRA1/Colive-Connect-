</div>

<footer class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-gray-600">
        © 2026 Colive Connect
    </div>
</footer>
<script>
function showToast(msg) {
    const toast = document.createElement("div");
    toast.innerText = msg;
    toast.className = "fixed bottom-5 right-5 bg-black text-white px-4 py-2 rounded-lg shadow";
    document.body.appendChild(toast);

    setTimeout(() => toast.remove(), 3000);
}

function saveRoom(roomId) {

    fetch('api/wishlist.php', {   // ✅ FIXED PATH
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'room_id=' + roomId
    })
    .then(res => res.json())   // ✅ parse JSON
    .then(data => {

        // 🔐 LOGIN REQUIRED
        if (data.message === "login_required") {
            window.location.href = "auth/login.php";
            return;
        }

        // ❤️ ADDED
        if (data.status === "added") {
            showToast("Added to wishlist ❤️");
        }

        // ❌ REMOVED
        if (data.status === "removed") {
            showToast("Removed from wishlist");
        }

    })
    .catch(() => {
        showToast("Something went wrong");
    });
}
</script>
</body>
</html>