<?php

function hitungSAW($c1, $c2, $c3, $c4, $c5){

    // Bobot tiap kriteria
    $bobot = [
        0.2,
        0.2,
        0.2,
        0.2,
        0.2
    ];

    // Perhitungan SAW
    $hasil = [

        [
            "nama" => "Software Developer",
            "nilai" => ($c1 / 5) * $bobot[0]
        ],

        [
            "nama" => "Data Analyst",
            "nilai" => ($c2 / 5) * $bobot[1]
        ],

        [
            "nama" => "Network Engineer",
            "nilai" => ($c3 / 5) * $bobot[2]
        ],

        [
            "nama" => "UI/UX Designer",
            "nilai" => ($c4 / 5) * $bobot[3]
        ],

        [
            "nama" => "Cyber Security",
            "nilai" => ($c5 / 5) * $bobot[4]
        ]

    ];

    // Sorting ranking terbesar ke terkecil
    usort($hasil, function($a, $b){
        return $b['nilai'] <=> $a['nilai'];
    });

    return $hasil;
}

?>