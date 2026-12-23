<?php

// សារ Validation ជាភាសាខ្មែរ (ដំណើរការពេល APP_LOCALE=km ក្នុង .env)

return [
    'required' => ':attribute ត្រូវតែបំពេញ។',
    'string' => ':attribute ត្រូវតែជាអក្សរ។',
    'array' => ':attribute មិនត្រឹមត្រូវ។',
    'in' => ':attribute ដែលបានជ្រើសមិនត្រឹមត្រូវ។',
    'date' => ':attribute មិនមែនជាកាលបរិច្ឆេទត្រឹមត្រូវ។',
    'email' => ':attribute មិនមែនជាអ៊ីមែលត្រឹមត្រូវ។',
    'unique' => ':attribute នេះមានរួចហើយ។',
    'alpha_dash' => ':attribute អាចមានតែអក្សរឡាតាំង លេខ _ និង - ប៉ុណ្ណោះ។',
    'exists' => ':attribute ដែលបានជ្រើសមិនត្រឹមត្រូវ។',
    'min' => [
        'string' => ':attribute ត្រូវមានយ៉ាងតិច :min តួអក្សរ។',
    ],
    'before_or_equal' => 'មិនអាចកត់វត្តមានសម្រាប់ថ្ងៃអនាគតបានទេ។',
    'max' => [
        'string' => ':attribute មិនអាចលើសពី :max តួអក្សរ។',
    ],

    'attributes' => [
        'name' => 'ឈ្មោះ',
        'gender' => 'ភេទ',
        'phone' => 'ទូរស័ព្ទ',
        'date' => 'ថ្ងៃខែ',
        'status' => 'ស្ថានភាព',
        'email' => 'អ៊ីមែល',
        'password' => 'ពាក្យសម្ងាត់',
        'classroom_id' => 'ថ្នាក់',
        'teacher_id' => 'គ្រូបន្ទុកថ្នាក់',
        'username' => 'User name',
        'first_name' => 'នាមខ្លួន',
        'last_name' => 'នាមត្រកូល',
    ],
];
