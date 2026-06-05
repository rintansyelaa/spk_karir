<h2>Hasil SPK SAW</h2>

<?php foreach($hasilSAW as $item): ?>

    <p>
        <?= $item['nama']; ?> :
        <?= number_format($item['nilai'], 3); ?>
    </p>

<?php endforeach; ?>


<h2>Hasil Machine Learning KNN</h2>

<p>
    Prediksi Karir:
    <strong>
        <?= $hasilKNN['prediksi']; ?>
    </strong>
</p>