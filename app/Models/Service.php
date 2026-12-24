<?php

namespace App\Models;

use App\Enums\EmailType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Service extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'template_id',
        'email_type',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_type' => EmailType::class,
        ];
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function contactGroups()
    {
        return $this->belongsToMany(ContactGroup::class);
    }

    public function contactGroupsList()
    {
        $rst = '';
        foreach ($this->contactGroups as $contactGroup) {
            $rst .= $contactGroup->name.', ';
        }

        return substr($rst, 0, strlen($rst) - 2);
    }

    public function getTemplateNameAttribute()
    {
        if ($this->template) {
            return $this->template->name;
        }

        return null;
    }

    public function getTemplateSubjectAttribute()
    {
        if ($this->template) {
            return $this->template->subject;
        }

        return null;
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
