<?php
session_start();

require_once('admin/inc/config.php');
require_once('config-razorpay.php');

if(!isset($_SESSION['customer']))
{
    header("Location: login.php");
    exit;
}

if(!isset($_SESSION['checkout_total']))
{
    header("Location: checkout.php");
    exit;
}

$total = $_SESSION['checkout_total'];

$orderData = [
    'receipt'         => 'ORD'.time(),
    'amount'          => $total * 100,
    'currency'        => 'INR',
    'payment_capture' => 1
];

$razorpayOrder = $api->order->create($orderData);

$_SESSION['razorpay_order_id'] = $razorpayOrder['id'];
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Redirecting...</title>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>

body{
    font-family:Arial;
    text-align:center;
    margin-top:120px;
}

</style>

</head>

<body>

<h3>Please wait...</h3>

<p>Redirecting to Razorpay Secure Payment Gateway</p>

<script>

var options = {

    key: "rzp_test_T8CECj7QjW2upE",

    amount: "<?php echo ($total*100); ?>",

    currency: "INR",

    name: "Softmech India Pvt. Ltd.",

    description: "Order Payment",

    image: "assets/uploads/logo.png",

    order_id: "<?php echo $razorpayOrder['id']; ?>",

    handler: function (response)
    {

        var form=document.createElement("form");

        form.method="POST";

        form.action="verify-payment.php";

        form.innerHTML=`

        <input type="hidden" name="razorpay_payment_id" value="${response.razorpay_payment_id}">

        <input type="hidden" name="razorpay_order_id" value="${response.razorpay_order_id}">

        <input type="hidden" name="razorpay_signature" value="${response.razorpay_signature}">

        `;

        document.body.appendChild(form);

        form.submit();

    },

    modal:{

        ondismiss:function(){

            window.location="checkout.php?payment=cancel";

        }

    },

    retry:{
        enabled:false
    },

    prefill:{

        name:"<?php echo $_SESSION['customer']['cust_name'];?>",

        email:"<?php echo $_SESSION['customer']['cust_email'];?>",

        contact:"<?php echo $_SESSION['customer']['cust_phone'];?>"

    },

    theme:{

        color:"#0ea5e9"

    }

};

var rzp=new Razorpay(options);

rzp.on('payment.failed',function(response){

    alert("Payment Failed");

    window.location="checkout.php?payment=failed";

});

window.onload=function(){

    rzp.open();

}

</script>

</body>

</html>