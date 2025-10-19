<?php

function alert($type, $message) {
    $classes = [
        'error'   => 'bg-red-100 border-red-500 text-red-800',
        'success' => 'bg-green-100 border-green-500 text-green-700',
        'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
    ];
    $styles = [
        'error'   => 'color: #d14646 !important;',
        'success' => 'bg-green-100 border-green-500 text-green-700',
        'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
    ];

    $class = isset($classes[$type]) ? $classes[$type] : 'bg-gray-100 border-gray-500 text-gray-700';
    $style = isset($styles[$type]) ? $styles[$type] : '';

    echo '<div class="border-l-4 p-4 w-full ' . $class . '" style="'.$style.'" role="alert">
            <p style="'.$style.'">' . $message . '</p>
          </div><br>';
}

function getRatingClass($ratingPercentage) {
    if ($ratingPercentage >= 80) {
        return 'bg-green'; // Зеленый цвет для рейтинга более 80%
    } elseif ($ratingPercentage >= 70) {
        return 'bg-orange'; // Желтый цвет для рейтинга от 75% до 79%
    } elseif ($ratingPercentage >= 50) {
        return 'bg-red'; // Желтый цвет для рейтинга от 75% до 79%
    } else {
        return 'bg-gray-500';
    }
}

function print_rate($rate) {
    return '<div class="bg-no-repeat w-[100px]" style="background-image: linear-gradient(#ffd700, #eec327); background-position-x: calc(calc('.$rate.' * 2) * 10px - 100px);">
                                        <div class="starsover">&nbsp;</div>
                                    </div>';
}