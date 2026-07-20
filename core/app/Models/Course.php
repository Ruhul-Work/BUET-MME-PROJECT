<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    // use SoftDeletes;

    protected $table = 'courses';
    protected $fillable = [
        'id',
        'title',
        'slug',
        'program_type',
        'level',
        'term',
        'is_theory',
        'is_sessional',
        'course_code',
        'credit',
        'description',
    ];

    public function getSemesterCodeAttribute()
    {
        return 'L' . $this->level . 'T' . $this->term;
    }

    // Mutator optional: set by string "L1T2" or array
    public function setSemesterCodeAttribute($value)
    {
        if (is_string($value) && preg_match('/l?(\d+)t(\d+)/i', $value, $m)) {
            $this->attributes['level'] = (int)$m[1];
            $this->attributes['term']  = (int)$m[2];
        }
    }

    // Scope to filter by level & term or by code
    public function scopeSemester($query, $level, $term = null)
    {
        $query->where('level', $level);
        if (!is_null($term)) {
            $query->where('term', $term);
        }
        return $query;
    }

    public function scopeSemesterCode($query, $code)
    {
        if (preg_match('/l?(\d+)t(\d+)/i', $code, $m)) {
            return $query->where('level', (int)$m[1])->where('term', (int)$m[2]);
        }
        return $query;
    }

    // subject_type readable label [Usage: $course->subject_type_label (shows Theory/Sessional/Both)]
    public function getSubjectTypeLabelAttribute()
    {
        if ($this->is_theory && $this->is_sessional) return 'Both';
        if ($this->is_theory) return 'Theory';
        if ($this->is_sessional) return 'Sessional';
        return 'None';
    }

    // subject_type scopes [Usage: $course->subject_type_label (shows Theory/Sessional/Both)]
    public function scopeTheory($query)
    {
        return $query->where('is_theory', true);
    }
    public function scopeSessional($query)
    {
        return $query->where('is_sessional', true);
    }
    public function scopeSubjectType($query, $type)
    {
        if ($type === 'theory') return $query->where('is_theory', true)->where('is_sessional', false);
        if ($type === 'sessional') return $query->where('is_sessional', true)->where('is_theory', false);
        if ($type === 'both') return $query->where('is_theory', true)->where('is_sessional', true);
        return $query;
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'faculty_courses', 'course_id', 'faculty_id')->withTimestamps();
    }

    public function getCourseTitlesAttribute()
    {
        // 1) যদি pivot relation ব্যবহার করে থাকো এবং relation লোড/আছে, তখন relation থেকে নাও
        if ($this->relationLoaded('courses')) {
            return $this->courses->pluck('title')->implode(', ') ?: '—';
        }

        // 2) অন্যথায় ধরো courses column এ JSON ids আছে -> fetch titles
        $ids = json_decode($this->attributes['courses'] ?? '[]', true);
        if (empty($ids)) return '—';

        $titles = Course::whereIn('id', $ids)->pluck('title')->toArray();
        return $titles ? implode(', ', $titles) : '—';
    }
    public function courseCategory()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id', 'id');
    }
}
