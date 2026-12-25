console.log("Hostel Booking System Loaded 🚀");

// Example: Load rooms using API
function loadRooms() {
    fetch("/hostel-booking/api/room_api.php")
        .then(response => response.json())
        .then(data => {
            console.log(data);

            let container = document.getElementById("rooms");

            if (container && data.data) {
                container.innerHTML = "";

                data.data.forEach(room => {
                    container.innerHTML += `
                        <div class="card">
                            <h3>Room ${room.room_number}</h3>
                            <p>Type: ${room.type}</p>
                            <p>Price: $${room.price}</p>
                            <button onclick="bookRoom(${room.id})">Book Now</button>
                        </div>
                    `;
                });
            }
        });
}

// Example: Book room via API
function bookRoom(roomId) {
    fetch("/hostel-booking/api/booking_api.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "room_id=" + roomId
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
    });
}