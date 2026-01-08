<?php
    // $Provinces = array(
    //     "Newfoundland and Labrador",
    //     "Prince Edward Island",
    //     "Nova Scotia",
    //     "New Brunswick",
    //     "Quebec",
    //     "Ontario",
    //     "Manitoba",
    //     "Saskatchewan",
    //     "Alberta",
    //     "British Columbia"
    // );

    $Provinces[] = "Newfoundland and Labrador";
    $Provinces[] = "Prince Edward Island";
    $Provinces[] = "Nova Scotia";
    $Provinces[] = "New Brunswick";
    $Provinces[] = "Quebec";
    $Provinces[] = "Ontario";
    $Provinces[] = "Manitoba";
    $Provinces[] = "Saskatchewan";
    $Provinces[] = "Alberta";
    $Provinces[] = "British Columbia";

    echo "<p>Canada's smallest province is $Provinces[1].<br />";
    echo "Canada's largest province is $Provinces[4].</p>";

    echo __LINE__ . "<br/>";
    echo __FILE__ . "<br/>";
    echo PHP_VERSION;

?>
