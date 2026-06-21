<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom_complet',
        'matricule',
        'cin',
        'date_naissance',
        'date_embauche',
        'fonction',
        'service',
        'grade',
        'telephone',
        'statut_administratif',
        'photo',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_embauche' => 'date',
    ];

    public function generatedCertificates()
    {
        return $this->hasMany(GeneratedCertificate::class);
    }

    public function certificateTypes()
    {
        return $this->belongsToMany(CertificateType::class, 'generated_certificates');
    }

    public function absenceRequests()
    {
        return $this->hasMany(AbsenceRequest::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
