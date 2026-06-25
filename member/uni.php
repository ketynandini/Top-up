<!-- Form Pembayaran -->
<form id="payment-form" method="POST" action="process_payment.php">
            <div class="d-flex justify-content-between">
                <p class="mb-2">Harga item:</p>
                <p class="mb-2" id="total-item">Rp. <?= $total_cart ?></p>
                <input type="hidden" id="simpan_value_total-item" value="<?= $total_cart ?>">
            </div>
            <div class="d-flex justify-content-between">
                <p class="mb-2" style="display:none;" id="display-info">Ongkir:</p>
                <p class="mb-2" id="shipping-cost"></p>
                <input type="hidden" name="simpan_ongkir" id="simpan_value_ongkir" value="<?= $shipping_cost ?>">
            </div>
<hr />
            <div class="d-flex justify-content-between">
                <p class="mb-2">Total Harga:</p>
                <p class="mb-2 fw-bold" id="final-total-price"></p>
                <input type="hidden" name="final-total-price" id="hidden-final-total-price" value="">
                <input type="hidden" name="gross_amount" id="hidden-gross-amount" value="">
            </div>