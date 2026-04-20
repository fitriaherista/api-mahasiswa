const API = "http://127.0.0.1:8000/api/students";

function load() {
    fetch(API)
        .then(res => res.json())
        .then(res => {
            let html = "";

            if (!res.data || res.data.length === 0) {
                html = "<p>Tidak ada data</p>";
            } else {
                res.data.forEach(d => {
                    html += `
                        <div class="card">
                            <h3>${d.name}</h3>
                            <p>${d.email}</p>
                            <p>Umur: ${d.age}</p>
                            <button class="delete-btn" onclick="del(${d.id})">Hapus</button>
                        </div>
                    `;
                });
            }

            document.getElementById("data").innerHTML = html;
        })
        .catch(err => {
            console.log(err);
            alert("Gagal ambil data API");
        });
}

function add() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const age = document.getElementById("age").value;

    fetch(API, {
        method: "POST",
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            name:name.value,
            email:email.value,
            age:age.value})
    })
    .then(res => res.json())
    .then(data => {
        console.log(data);
        alert("Berhasil tambah!");
        load();
    })
    .catch(err => {
        console.error(err);
        alert("Gagal!");
    });
}

function del(id) {
    fetch(API + "/" + id, {
        method: "DELETE"
    })
    .then(() => {
        alert("Data berhasil dihapus!");
        load();
    })
    .catch(err => {
        console.log(err);
        alert("Gagal menghapus data");
    });
}

// Load data saat pertama kali buka
load();
