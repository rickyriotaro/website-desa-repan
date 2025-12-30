<?php

// Script untuk mengisi semua model dengan relationships dan fillable attributes

$models = [
    'NewsCategory' => [
        'fillable' => ['name', 'slug', 'description'],
        'relationships' => [
            'news' => 'hasMany(News::class)'
        ]
    ],
    'VillageStatistic' => [
        'fillable' => ['category', 'label', 'value', 'unit', 'description']
    ],
    'Gallery' => [
        'fillable' => ['title', 'description', 'file_path', 'type', 'album', 'user_id'],
        'relationships' => [
            'user' => 'belongsTo(User::class)'
        ]
    ],
    'PotentialCategory' => [
        'fillable' => ['name', 'slug', 'description', 'icon'],
        'relationships' => [
            'potentials' => 'hasMany(VillagePotential::class, "category_id")'
        ]
    ],
    'VillagePotential' => [
        'fillable' => ['title', 'slug', 'description', 'image', 'category_id', 'user_id', 'status'],
        'relationships' => [
            'category' => 'belongsTo(PotentialCategory::class)',
            'user' => 'belongsTo(User::class)'
        ]
    ],
    'LetterRequest' => [
        'fillable' => ['request_number', 'letter_type', 'applicant_name', 'applicant_nik', 'applicant_phone', 'applicant_address', 'purpose', 'additional_data', 'status', 'admin_notes', 'generated_file', 'processed_at', 'processed_by'],
        'casts' => ['additional_data' => 'array', 'processed_at' => 'datetime'],
        'relationships' => [
            'processor' => 'belongsTo(User::class, "processed_by")'
        ]
    ],
    'Agenda' => [
        'fillable' => ['title', 'description', 'start_date', 'end_date', 'location', 'organizer', 'status', 'user_id'],
        'casts' => ['start_date' => 'datetime', 'end_date' => 'datetime'],
        'relationships' => [
            'user' => 'belongsTo(User::class)'
        ]
    ],
    'Contact' => [
        'fillable' => ['name', 'email', 'phone', 'subject', 'message', 'type', 'status', 'admin_reply', 'replied_at', 'replied_by'],
        'casts' => ['replied_at' => 'datetime'],
        'relationships' => [
            'replier' => 'belongsTo(User::class, "replied_by")'
        ]
    ]
];

foreach ($models as $modelName => $config) {
    $modelPath = "app/Models/{$modelName}.php";
    
    $content = "<?php\n\nnamespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Factories\\HasFactory;\nuse Illuminate\\Database\\Eloquent\\Model;\n";
    
    if (isset($config['relationships'])) {
        $content .= "use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;\nuse Illuminate\\Database\\Eloquent\\Relations\\HasMany;\n";
    }
    
    $content .= "\nclass {$modelName} extends Model\n{\n    use HasFactory;\n\n";
    
    // Fillable
    $content .= "    protected \$fillable = [\n";
    foreach ($config['fillable'] as $field) {
        $content .= "        '{$field}',\n";
    }
    $content .= "    ];\n\n";
    
    // Casts
    if (isset($config['casts'])) {
        $content .= "    protected \$casts = [\n";
        foreach ($config['casts'] as $field => $cast) {
            $content .= "        '{$field}' => '{$cast}',\n";
        }
        $content .= "    ];\n\n";
    }
    
    // Relationships
    if (isset($config['relationships'])) {
        foreach ($config['relationships'] as $relationName => $relation) {
            $returnType = strpos($relation, 'hasMany') !== false ? 'HasMany' : 'BelongsTo';
            $content .= "    public function {$relationName}(): {$returnType}\n    {\n        return \$this->{$relation};\n    }\n\n";
        }
    }
    
    $content .= "}\n";
    
    file_put_contents($modelPath, $content);
    echo "Updated {$modelName} model\n";
}

echo "All models updated successfully!\n";

