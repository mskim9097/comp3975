<?php
$curl = curl_init();

# Set the url
curl_setopt($curl, CURLOPT_URL, "https://www.ladygaga.com");
# Set the result output to be a string.
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
# do not verify the certificate's name against host
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
# do not verify the peer's SSL certificate
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
 
$output = curl_exec($curl);

if(curl_errno($curl)){
    die("Curl error: " . curl_error($curl));
}
 
curl_close($curl);
 
echo "[$output]";
?>
