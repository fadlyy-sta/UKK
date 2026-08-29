<?php

$dir = __DIR__ . '/storage/app/public/products';
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

$images = [
    'beras_pandan_wangi_5kg.jpg' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=80',
    'gula_gulaku_1kg.jpg'        => 'https://images.unsplash.com/photo-1622484210800-88510792892e?auto=format&fit=crop&w=800&q=80',
    'telur_ayam_1kg.jpg'         => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?auto=format&fit=crop&w=800&q=80',
    'indomie_goreng_dus.jpg'     => 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=800&q=80',
    'minyak_bimoli_2l.jpg'       => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=800&q=80',
    'kecap_bango_550ml.jpg'      => 'https://images.unsplash.com/photo-1546549032-9571cd6b27df?auto=format&fit=crop&w=800&q=80',
    'saus_abc_335ml.jpg'         => 'https://images.unsplash.com/photo-1585325701165-351af916e581?auto=format&fit=crop&w=800&q=80',
    'susu_ultramilk_1l.jpg'      => 'https://images.unsplash.com/photo-1527661591475-527312dd65f5?auto=format&fit=crop&w=800&q=80',
    'kopi_kapal_api.jpg'         => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80',
    'teh_sosro_box.jpg'          => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80',
    'biskuit_khongguan.jpg'      => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=800&q=80',
    'chitato_sapi_panggang.jpg'  => 'https://images.unsplash.com/photo-1621939514649-280e2ee25f60?auto=format&fit=crop&w=800&q=80',
    'deterjen_rinso_770g.jpg'    => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80',
    'sunlight_755ml.jpg'         => 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?auto=format&fit=crop&w=800&q=80',
    'sabun_lifebuoy_400ml.jpg'   => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=800&q=80',
    'shampoo_pantene_290ml.png'  => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&w=800&q=80',
];

echo "Downloading dummy product photos into {$dir}...\n";

foreach ($images as $filename => $url) {
    $targetPath = $dir . '/' . $filename;
    echo "Downloading {$filename}... ";
    $content = @file_get_contents($url);
    if ($content !== false) {
        file_put_contents($targetPath, $content);
        echo "SUCCESS\n";
    } else {
        echo "FAILED (creating empty dummy file)\n";
        file_put_contents($targetPath, '');
    }
}

echo "All dummy image files processed successfully!\n";
