<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class DocumentRepository extends Model
{
    protected $table = 'document_repository';

    protected $fillable = [
        'doc_type',
        'doc_title',
        'doc_file',
        'doc_format',
        'uploaded_by',
        'upload_date',
        'status',
    ];
}
