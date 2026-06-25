// Fungsi untuk menghitung ongkir berdasarkan kota yang dipilih dan ekspedisi
function calculateShipping() {
    let cityId = document.getElementById("citySelect").value;
    let courier = document.getElementById("courier").value;
  
    fetch("calculate_shipping.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        cityId: cityId,
        courier: courier,
      }),
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error("Network response was not ok " + response.statusText);
        }
        return response.json();
      })
      .then((data) => {
        if (!data.success) {
          throw new Error("Invalid data format");
        }
        let shippingCost = data.shippingCost;
        document.getElementById(
          "shipping-cost"
        ).innerText = Rp. ${shippingCost};
        document.getElementById("display-info").style.display = "flex";
        document.getElementById("simpan_value_ongkir").value = shippingCost;
        // console.log(shippingCost);
        TotalBelanjaan();
      })
      .catch((error) => {
        console.error("There was a problem with the fetch operation:", error);
      });
  }