<?php

return [
    /*
     * يمكنك تحديد المسارات التي يتم تطبيق الكورس عليها
     */
    'paths' => ['api/*'],

    /*
     * الطرق (Methods) المسموح بها، مثل GET, POST, إلخ
     */
    'allowed_methods' => ['*'],

    /*
     * المصادر (Origins) المسموح لها، مثل رابط فيو جي إس
     */
    'allowed_origins' => ['http://localhost:5173'], // ضع رابط فيو جي إس هنا

    /*
     * أنماط المصادر المسموح بها (اختياري)
     */
    'allowed_origins_patterns' => [],

    /*
     * الهيدرز المسموح بها
     */
    'allowed_headers' => ['*'],

    /*
     * الهيدرز التي يمكن عرضها للعميل
     */
    'exposed_headers' => [],

    /*
     * مدة صلاحية رأس الـ Preflight (بالثواني)
     */
    'max_age' => 0,

    /*
     * السماح بإرسال الكوكيز أو بيانات اعتماد (Credentials)
     */
    'supports_credentials' => false, // غيّره إلى true لو بتستخدم توكن أو كوكيز
];