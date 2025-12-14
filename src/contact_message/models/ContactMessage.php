<?php

class ContactMessage extends Model
{
    protected string $table = 'contact_messages';

    protected array $fillable = [
        'id',
        'name',
        'email',
        'message',
        'status',
        'created_at',
        'updated_at',
    ];

    protected array $casts = ['id' => 'int'];

    protected array $hidden = [];
}
