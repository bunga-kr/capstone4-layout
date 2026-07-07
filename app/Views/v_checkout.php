<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div> 
        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'kupon_code',
                'id'          => 'kupon_code',
                'class'       => 'form-control',
                'placeholder' => 'Masukkan kode kupon (opsional)']) ?>
        </div>
        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']) ?>
        </div>

        <?= form_close() ?> 
    </div>
    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>
                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Diskon Kupon</td>
                    <td><span id="diskon_kupon_display">- IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Biaya Admin</td>
                    <td><span id="biaya_admin_display">IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Cashback</td>
                    <td><span id="cashback_display">- IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Ongkir</td>
                    <td><span id="ongkir_display"><?= number_to_currency(0, 'IDR') ?></span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td><strong>Total</strong></td>
                    <td><strong><span id="total"><?= number_to_currency($total, 'IDR') ?></span></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;

    // ✅ mirrors backend rules for live preview only
    const kuponList = { 'HEMAT': 0.15, 'SUPER': 0.20 };

    function hitungBiayaAdmin(total) {
        return total <= 20000000 ? total * 0.005 : total * 0.0075;
    }

    function hitungDiskonKupon(total, kode) {
        kode = (kode || '').trim().toUpperCase();
        return kuponList[kode] ? total * kuponList[kode] : 0;
    }

    function hitungCashback(total) {
        return total > 10000000 ? total * 0.02 : 0;
    }

    function formatIDR(num) {
        return `IDR ${Math.round(num).toLocaleString('id-ID')}`;
    }

    function hitungTotal() {
        let kuponCode   = $("#kupon_code").val();
        let diskonKupon = hitungDiskonKupon(subtotal, kuponCode);
        let biayaAdmin  = hitungBiayaAdmin(subtotal);
        let cashback    = hitungCashback(subtotal);
        let total       = (subtotal - diskonKupon + biayaAdmin) + ongkir;

        $("#ongkir").val(ongkir);
        $("#ongkir_display").text(formatIDR(ongkir));
        $("#diskon_kupon_display").text(`- ${formatIDR(diskonKupon)}`);
        $("#biaya_admin_display").text(formatIDR(biayaAdmin));
        $("#cashback_display").text(`- ${formatIDR(cashback)}`);
        $("#total").text(formatIDR(total));
        $("#total_harga").val(total);
    }

    hitungTotal();

    $("#kupon_code").on('input', function() {
        hitungTotal();
    });

	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3, 
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
	});

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: { destination: id_kelurahan },
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });
    
    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val());
        hitungTotal();
    }); 
});
</script>
<?= $this->endSection() ?>