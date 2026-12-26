<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'unique' => ':attribute موجود مسبقاً.',
    'exists' => ':attribute المحدد غير موجود.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صحيحاً.',
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min حرفاً.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
    ],
];
