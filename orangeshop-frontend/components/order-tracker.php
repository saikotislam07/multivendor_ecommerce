<?php
function renderTracker($status) {
    $steps = ['pending', 'confirmed', 'shipped'];

    echo '<div class="grid grid-3 text-center mt-4">';
    foreach ($steps as $step) {
        $active = array_search($step, $steps) <= array_search($status, $steps);
        echo '<div class="card ' . ($active ? 'border-orange-500' : '') . '">';
        echo ucfirst($step);
        echo '</div>';
    }
    echo '</div>';
}
