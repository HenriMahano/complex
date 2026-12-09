echo '<pre>';
print_r($_SESSION);
echo '</pre>';




var_dump(count($lateBooks));
exit;


 @media print {

        body * {
            visibility: hidden;
        }

        #printArea,
        #printArea * {
            visibility: visible;
        }

        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .btn {
            display: none;
        }
    }


    //

    <?php
    $start = microtime(true);

    // génération du rapport
    
    $end = microtime(true);
    echo "Temps : " . round($end - $start, 2) . " sec";

    ?>




