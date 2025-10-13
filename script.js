document.addEventListener("DOMContentLoaded", function () {
  const searchForm = document.getElementById("car-search-form");
  const catalogGrid = document.querySelector(".catalog-grid");

  // **Fitur Pencarian Interaktif (Contoh Frontend Sederhana)**
  if (searchForm) {
    searchForm.addEventListener("submit", function (e) {
      e.preventDefault();

      // Logika Frontend: Mengumpulkan data formulir
      const location = searchForm.children[0].value;
      const dateFrom = searchForm.children[1].value;
      // ... dst

      console.log("Mencari mobil di: " + location + " mulai " + dateFrom);

      // AJAX Call ke PHP Backend akan dimasukkan di sini
      // fetch('api/search_cars.php', { method: 'POST', body: data })
      //     .then(response => response.json())
      //     .then(cars => {
      //         updateCatalog(cars); // Fungsi untuk memperbarui tampilan
      //     });

      // Untuk sementara, berikan notifikasi
      alert(
        "Pencarian sedang diproses! (Dalam implementasi nyata, ini akan memuat hasil dari server)"
      );
    });
  }

  // **Fitur Interaksi Pelanggan (WhatsApp)**
  const whatsappButtons = document.querySelectorAll(".btn-whatsapp");
  whatsappButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const carName = this.closest(".car-card").querySelector("h3").textContent;
      const message = `Halo, saya tertarik untuk menyewa mobil ${carName}. Bisakah saya mendapatkan detail lebih lanjut?`;
      const phoneNumber = "628123456789"; // Ganti dengan nomor Anda

      window.open(
        `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`,
        "_blank"
      );
    });
  });

  // **Fitur Keamanan (Validasi Formulir Pemesanan)**
  const checkoutForm = document.querySelector(".checkout-form");
  if (checkoutForm) {
    checkoutForm.addEventListener("submit", function (e) {
      const phoneNumber = checkoutForm.querySelector(
        'input[name="telepon"]'
      ).value;

      // Validasi sederhana: Nomor telepon harus mengandung angka
      if (!/^\d+$/.test(phoneNumber)) {
        e.preventDefault();
        alert("Nomor telepon hanya boleh berisi angka.");
        return;
      }

      // Tambahkan validasi sisi klien lainnya di sini
      console.log("Data Pemesanan Terkirim ke PHP.");
      // Di sini, PHP akan memproses pembayaran dan menyimpan data ke DB
    });
  }
});
