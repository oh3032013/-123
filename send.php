<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // استلام البيانات من الفورم
    $name    = strip_tags(trim($_POST["customer_name"]));
    $phone   = strip_tags(trim($_POST["customer_phone"]));
    $message = strip_tags(trim($_POST["customer_msg"]));


    // --- إعدادات الإيميل ---
    $to = "oh3032013@gmail.com"; // ضع إيميلك هنا
    $subject = "طلب جديد من صفحة الهبوط: $name";
    
    $email_content = "الاسم: $name\n";
    $email_content .= "الجوال: $phone\n\n";
    $email_content .= "الرسالة:\n$message\n";


    $headers = "From: webmaster@yourdomain.com";


    // إرسال الإيميل
    if (mail($to, $subject, $email_content, $headers)) {

        echo "<script>alert('تم إرسال طلبك بنجاح، سنتواصل بك قريباً.'); window.location.href='index.html';</script>";
    } else {

        echo "عذراً، حدث خطأ أثناء الإرسال.";
    }


} else {
    header("Location: index.html");
}


?>