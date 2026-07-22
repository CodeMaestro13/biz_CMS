<?php
$merchantKey = 'BUTZIBIU';
$salt = 'npqkuahDav';
$returnUrl = 'https://businessregistro.com/thank-you/?payment='.$txnid;
// $failureUrl = base_url();
$failureUrl = $cancerlUrl;
$service_provider = 'businessregistro';

// echo $failureUrl;
// exit;

$hashString = $merchantKey . '|' . $txnid . '|' . $amount . '|' . $productInfo . '|' . $name . '|' . $email . '|||||||||||' . $salt;
$hash = strtolower(hash('sha512', $hashString));
?>
<form id="myForm" method="post" action="https://secure.payu.in/_payment">
    <input type="hidden" name="key" value="<?php echo $merchantKey; ?>" />
    <input type="hidden" name="txnid" value="<?php echo $txnid; ?>" />
    <input type="hidden" name="amount" value="<?php echo $amount; ?>" />
    <input type="hidden" name="productinfo" value="<?php echo $productInfo; ?>" />
    <input type="hidden" name="firstname" value="<?php echo $name; ?>" />
    <input type="hidden" name="email" value="<?php echo $email; ?>" />
    <input type="hidden" name="phone" value="<?php echo $phone; ?>" />
    <input type="hidden" name="hash" value="<?php echo $hash; ?>"/>
    <input type="hidden" name="service_provider" value="<?php echo $service_provider; ?>"/>
    <input type="hidden" name="surl" value="<?php echo $returnUrl; ?>" />
    <input type="hidden" name="furl" value="<?php echo $failureUrl; ?>" />
</form>


<script>
  window.onload = function() {
    document.getElementById("myForm").submit();
  };
</script>

