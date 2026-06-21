const grid = document.getElementById('roomGrid');

if (grid) {
    fetch('/coliveconnect/api/rooms.php')
        .then(res => res.json())
        .then(data => {

            grid.innerHTML = "";

            if (data.length === 0) {
                grid.innerHTML = "<p>No rooms found</p>";
                return;
            }

            data.forEach(r => {
grid.innerHTML += `
<div class="card">
    <div class="img-box">
<img src="/coliveconnect/uploads/${r.image ? r.image : 'default.jpg'}">        <span class="price">₹${r.price}</span>
    </div>

    <div class="card-body">
        <h3>${r.title}</h3>
        <p class="location">📍 ${r.location}</p>

        <button onclick="saveRoom(${r.id})" class="btn">❤️ Save</button>

        <a href="room_details.php?id=${r.id}" class="btn">View</a>
    </div>
</div>`;


            });
        })
        .catch(err => {
            console.error(err);
            grid.innerHTML = "<p>Error loading rooms</p>";
        });
}
function saveRoom(id){
    fetch('/coliveconnect/api/wishlist.php', {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `room_id=${id}`
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "added") {
            alert("Added to wishlist ❤️");
        } 
        else if (data.status === "removed") {
            alert("Removed from wishlist 💔");
        } 
        else if (data.message === "login_required") {
            window.location.href = "/coliveconnect/auth/login.php";
        } 
        else {
            alert("Something went wrong");
        }

    })
    .catch(() => {
        alert("Server error");
    });
}
/* IMAGE SLIDER */
const slides = document.querySelectorAll(".slide");
let index = 0;

function showSlide(i){
    slides.forEach(s => s.classList.remove("active"));
    slides[i].classList.add("active");
}

document.querySelector(".next")?.addEventListener("click", ()=>{
    index = (index + 1) % slides.length;
    showSlide(index);
});

document.querySelector(".prev")?.addEventListener("click", ()=>{
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
});