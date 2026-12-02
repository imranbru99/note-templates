<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteStencil extends Model
{
    protected $table = 'note_stencils';

    protected $fillable = ['stencil', 'prompts', 'default_on', 'used_for'];

    protected $casts = ['default_on' => 'boolean'];
}
